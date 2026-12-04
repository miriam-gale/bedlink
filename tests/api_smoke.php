<?php
// tests/api_smoke.php (James, testing lead) run on a FRESH seed: php tests/api_smoke.php
$base = getenv('BEDLINK_URL') ?: 'http://localhost/bedlink';
$failures = 0;

class Phone { // one "phone" = one logged-in person with their own cookies
    public string $jar;
    public string $csrf = '';

    function __construct(public string $base) {
        $this->jar = tempnam(sys_get_temp_dir(), 'bl');
    }

    function raw(string $method, string $path, $body = null, array $headers = []): array {
        $ch = curl_init($this->base . $path);
        $h = array_merge(["X-CSRF-Token: {$this->csrf}"], $headers);
        if (is_array($body)) {
            $body = json_encode($body);
            $h[] = 'Content-Type: application/json';
        }
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_COOKIEJAR => $this->jar,
            CURLOPT_COOKIEFILE => $this->jar,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $h,
            CURLOPT_FOLLOWLOCATION => true,
        ]);
        if ($body !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        $out = (string)curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if (preg_match('/name="csrf" content="([^"]+)"/', $out, $m)) $this->csrf = $m[1];
        return [$code, json_decode($out, true), $out];
    }

    function login(string $email): self {
        $this->raw('GET', '/login.php');
        $this->raw('POST', '/login.php', http_build_query([
            'email' => $email,
            'password' => 'Test1234!',
            'csrf' => $this->csrf,
        ]), ['Content-Type: application/x-www-form-urlencoded']);
        $this->raw('GET', '/ambulance/index.php'); // any page after login prints the new token
        return $this;
    }
}

function check(string $what, int $expected, array $res): array {
    global $failures;
    $ok = $res[0] === $expected;
    if (!$ok) $failures++;
    printf("%s %-62s expected %d, got %d%s\n", $ok ? 'PASS' : 'FAIL', $what, $expected, $res[0],
        $ok ? '' : ' ' . substr($res[2], 0, 160));
    return $res;
}

$guest  = new Phone($base);
$crew   = (new Phone($base))->login('crew1@test.com');
$crew2  = (new Phone($base))->login('crew2@test.com');
$nurse  = (new Phone($base))->login('nurse1@test.com');   // Korle Bu (hospital 1)
$nurse2 = (new Phone($base))->login('nurse2@test.com');   // Ridge (hospital 2)
$bank   = (new Phone($base))->login('bloodbank@test.com');
$coord  = (new Phone($base))->login('coordinator@test.com');

$guest->raw('GET', '/login.php'); // gives the guest a CSRF token too

// public
check('search: Circle, emergency', 200, $guest->raw('GET', '/api/search.php?lat=5.57&lng=-0.2215&ward=emergency'));
check('search: outside Ghana is refused', 422, $guest->raw('GET', '/api/search.php?lat=51.5&lng=-0.12'));
check('match: guest is not logged in', 401, $guest->raw('GET', '/api/match.php?lat=5.57&lng=-0.22&ward=emergency'));
check('match: nurse has the wrong role', 403, $nurse->raw('GET', '/api/match.php?lat=5.57&lng=-0.22&ward=emergency'));
check('match: crew, emergency, 10 km', 200, $crew->raw('GET', '/api/match.php?lat=5.57&lng=-0.22&ward=emergency&radius=10'));
check('blood: public sees levels, never units', 200, $r = $guest->raw('GET', '/api/blood.php?hospital_id=1'));
if (isset($r[1]['data']['stock'][0]['units'])) { $failures++; echo "FAIL blood: units leaked to the public\n"; }

// the ambulance story: hold -> handover -> nurse sees it -> claim -> arrive
check('hold: without CSRF token is refused', 403, (function () use ($crew) {
    $t = $crew->csrf;
    $crew->csrf = 'x';
    $r = $crew->raw('POST', '/api/hold.php', ['hospital_id' => 1, 'ward_type' => 'emergency']);
    $crew->csrf = $t;
    return $r;
})());
[$c, $hold] = check('hold: crew 1 holds a Korle Bu emergency bed', 201, $crew->raw('POST', '/api/hold.php', [
    'hospital_id' => 1,
    'ward_type' => 'emergency',
    'lat' => 5.56,
    'lng' => -0.205,
]));
$tid = $hold['data']['transfer_id'] ?? 0;
check('hold: same crew again -> ALREADY_HOLDING', 409, $crew->raw('POST', '/api/hold.php', [
    'hospital_id' => 2,
    'ward_type' => 'emergency',
]));
check('trip: crew 1 sees own trip', 200, $crew->raw('GET', "/api/trip.php?transfer_id=$tid"));
check('trip: crew 2 cannot see it (404)', 404, $crew2->raw('GET', "/api/trip.php?transfer_id=$tid"));
[$c, $ho] = check('handover: crew sends it', 201, $crew->raw('POST', '/api/handover.php', [
    'transfer_id' => $tid,
    'triage' => 'red',
    'vitals' => ['pulse' => 118, 'bp_sys' => 90, 'bp_dia' => 60, 'spo2' => null],
    'treatment_given' => 'IV fluids',
]));
check('handover: sent twice -> ALREADY_SENT', 409, $crew->raw('POST', '/api/handover.php', [
    'transfer_id' => $tid,
    'triage' => 'red',
    'vitals' => [],
    'treatment_given' => 'IV fluids',
]));
check('incoming: Korle Bu nurse sees the ambulance', 200, $in = $nurse->raw('GET', '/api/incoming.php'));
if (count($in[1]['data']['incoming'] ?? []) !== 1) { $failures++; echo "FAIL incoming: expected 1 card\n"; }
check('incoming: Ridge nurse does not (0 cards)', 200, $in2 = $nurse2->raw('GET', '/api/incoming.php'));
if (count($in2[1]['data']['incoming'] ?? []) !== 0) { $failures++; echo "FAIL incoming: Ridge saw Korle Bu's ambulance\n"; }
check('accept: Ridge nurse cannot accept it (404)', 404, $nurse2->raw('POST', '/api/transfer.php', [
    'transfer_id' => $tid,
    'action' => 'accept',
]));
check('accept: Korle Bu nurse accepts', 200, $nurse->raw('POST', '/api/transfer.php', [
    'transfer_id' => $tid,
    'action' => 'accept',
]));
check('accept again -> ILLEGAL_STAGE', 409, $nurse->raw('POST', '/api/transfer.php', [
    'transfer_id' => $tid,
    'action' => 'accept',
]));
check('claim: "I\'ve got it"', 200, $nurse->raw('POST', '/api/handover.php', [
    'handover_id' => $ho['data']['handover_id'] ?? 0,
    'action' => 'claim',
]));
check('location: crew sends GPS', 200, $crew->raw('POST', '/api/location.php', [
    'lat' => 5.55,
    'lng' => -0.215,
    'accuracy' => 20,
]));
check('arrived: crew arrives, bed becomes occupied', 200, $crew->raw('POST', '/api/transfer.php', [
    'transfer_id' => $tid,
    'action' => 'arrived',
]));

// the hospital side
[$c, $board] = check('beds: Korle Bu ward 1 board', 200, $nurse->raw('GET', '/api/beds.php?ward_id=1'));
check('beds: Ridge nurse opens Korle Bu ward (IDOR 404)', 404, $nurse2->raw('GET', '/api/beds.php?ward_id=1'));
$free = current(array_filter($board['data']['beds'] ?? [], fn($b) => $b['status'] === 'free'));
if ($free) {
    check('beds: free -> occupied', 200, $nurse->raw('POST', '/api/beds.php', [
        'bed_id' => $free['bed_id'],
        'status' => 'occupied',
    ]));
    check('beds: occupied -> held is refused (ILLEGAL_STATUS)', 409, $nurse->raw('POST', '/api/beds.php', [
        'bed_id' => $free['bed_id'],
        'status' => 'held',
    ]));
    check('beds: Ridge nurse changes a Korle Bu bed (IDOR 404)', 404, $nurse2->raw('POST', '/api/beds.php', [
        'bed_id' => $free['bed_id'],
        'status' => 'free',
    ]));
}
check('shift: checklist saves', 200, $nurse->raw('POST', '/api/shift.php', [
    'ward_id' => 1,
    'beds' => [],
    'equipment' => [['item' => 'ct_scan', 'working' => 1]],
    'specialists' => [['type' => 'surgeon', 'on_duty' => 1]],
]));
check('blood: bank adds one O+ unit', 200, $bank->raw('POST', '/api/blood.php', [
    'blood_type' => 'O+',
    'change' => '+1',
]));
check('blood: nurse may not change stock', 403, $nurse->raw('POST', '/api/blood.php', [
    'blood_type' => 'O+',
    'change' => '+1',
]));
check('divert: Ridge turns Divert on', 200, $nurse2->raw('POST', '/api/divert.php', [
    'on' => 1,
    'reason' => 'full',
    'hours' => 1,
]));
$s = $guest->raw('GET', '/api/search.php?lat=5.5627&lng=-0.1983&ward=emergency');
if (in_array(2, array_column($s[1]['data']['results'] ?? [], 'hospital_id'), true)) {
    $failures++;
    echo "FAIL divert: Ridge still in search\n";
} else {
    echo "PASS divert: Ridge has disappeared from search\n";
}
check('divert: Ridge turns Divert off', 200, $nurse2->raw('POST', '/api/divert.php', ['on' => 0]));
check('coordinator: regional board', 200, $coord->raw('GET', '/api/coordinator.php'));
check('coordinator: crew may not see it', 403, $crew->raw('GET', '/api/coordinator.php'));

// emergency + simulators
check('help: Get help now (guest)', 201, $guest->raw('POST', '/api/help.php', ['lat' => 5.6, 'lng' => -0.19]));
check('incidents: first bystander report', 201, $guest->raw('POST', '/api/incidents.php', [
    'lat' => 5.6100,
    'lng' => -0.2000,
    'people_hurt' => 2,
]));
$r = check('incidents: 2nd report 50 m away is merged', 201, $guest->raw('POST', '/api/incidents.php', [
    'lat' => 5.6104,
    'lng' => -0.2000,
]));
if (($r[1]['data']['report_count'] ?? 0) !== 2) { $failures++; echo "FAIL incidents: not merged\n"; }

$u = $guest->raw('POST', '/api/ussd.php', 'sessionId=1&phoneNumber=0244000000&serviceCode=*123%23&text=1*1*1', [
    'Content-Type: application/x-www-form-urlencoded',
]);
echo (str_starts_with($u[2], 'END') ? 'PASS' : 'FAIL') . " ussd: 1*1*1 ends with a list of Greater Accra hospitals\n";

check('sms: BED TRAUMA ACCRA', 200, $guest->raw('POST', '/api/sms/inbound.php', [
    'from' => '0244000000',
    'text' => 'bed trauma accra',
]));
check('records API: right key', 200, $guest->raw('POST', '/api/v1/beds.php', [
    'ward_id' => 1,
    'beds' => [['label' => 'Bed 2', 'status' => 'occupied']],
], ['X-Api-Key: demo-ehr-key-korlebu']));
check('records API: wrong key', 401, $guest->raw('POST', '/api/v1/beds.php', [
    'ward_id' => 1,
    'beds' => [['label' => 'Bed 2', 'status' => 'free']],
], ['X-Api-Key: nope']));
check('records API: unknown label', 422, $guest->raw('POST', '/api/v1/beds.php', [
    'ward_id' => 1,
    'beds' => [['label' => 'Bed 99', 'status' => 'free']],
], ['X-Api-Key: demo-ehr-key-korlebu']));

echo $failures ? "\n$failures FAILED\n" : "\nALL PASSED\n";
exit($failures ? 1 : 0);