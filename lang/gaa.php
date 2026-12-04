<?php
// lang/gaa.php — Ga. Public words only (Mimi's section + wards).
// TEMPLATE for a native speaker to fill in: replace each '' with the translation.
// Empty lines are skipped, so the English word shows until it is filled in (nothing breaks).
// Keep {n}, {time} etc. exactly as they are. Staff/ambulance words stay in English on purpose.
// Drafted with Google Translate. Needs review by a native Ga speaker.
$words = [

  // --- Shared buttons and messages ---
  'ui.yes'                => 'Hɛɛ',   // EN: Yes
  'ui.cancel'             => 'Foo mli',   // EN: Cancel
  'ui.back'               => 'Sɛɛ',   // EN: Back
  'ui.close'              => 'Kpa',   // EN: Close
  'ui.call'               => 'Tswaa',   // EN: Call
  'ui.directions'         => 'Gbɛtsɔɔmɔi',   // EN: Directions
  'ui.offline'            => 'Obɛ intanɛt lɛ nɔ. Naagbee saji ni akɛto lɛ tsɔɔmɔ.',   // EN: You are offline. Showing the last saved information.
  'err.server'            => 'Nɔ ko eyaaa nɔ jogbaŋŋ. Ofainɛ kaa ekoŋŋ.',   // EN: Something went wrong. Please try again.
  'err.offline'           => 'Intanɛt bɛ.',   // EN: No internet connection.

  // --- Menu ---
  'nav.language'          => 'Wiemɔ',   // EN: Language
  'nav.login'             => 'Botemɔ mli',   // EN: Log in
  'nav.logout'            => 'Je kpo',   // EN: Log out
  'nav.menu'              => 'Menu titri',   // EN: Main menu
  'nav.search'            => 'Taomɔ saatso',   // EN: Find a bed
  'nav.ambulance'         => 'Helatsamɔ tsɔne',   // EN: Ambulance
  'nav.bedboard'          => 'Saatso nɔ tsɔne',   // EN: Bed board
  'nav.incoming'          => 'Nɔ ni baa',   // EN: Incoming
  'nav.theme'             => 'Tsakemɔ kane loo duŋ gbɛ',   // EN: Switch light or dark mode

  // --- How fresh the information is ---
  'conf.live'             => 'Wala',   // EN: Live
  'conf.recent'           => 'Etsɛko tsɔ',   // EN: Recent
  'conf.uncertain'        => 'Nɔ ni bɛ faŋŋ · tswaa hiɛ',   // EN: Uncertain · call ahead

  // --- Public search page ---
  'pub.search.title'      => 'Taomɔ saatso ni aheee nɔ ko yɛ he ko ni bɛŋkɛ bo',   // EN: Find a free bed near you

  'pub.search.gps_wait'   => 'He ni oyɔɔ lɛ taomɔ...',   // EN: Finding where you are...
  'pub.search.gps_ok'     => 'Helatsamɔhei ni bɛŋkɛ bo lɛ miitsɔɔ',   // EN: Showing hospitals near you
  'pub.search.gps_fail'   => 'Wɔ nyɛɛɛ wɔ na he ni oyɔɔ lɛ. ŋmaa omaŋ lɛ:',   // EN: We could not find your location. Type your town:
  'pub.search.gps_town'   => 'Atsɔɔ helatsamɔhei ni bɛŋkɛ {town}',   // EN: Showing hospitals near {town}
  'pub.search.town'       => 'Omaŋ lɛ',   // EN: Your town
  'pub.search.ward'       => 'Mɛɛ kwɛmɔ nɛkɛ?',   // EN: What kind of care?
  'pub.search.service'    => 'Esa akɛ ená',   // EN: Must have
  'pub.search.any'        => ' Anything',   // EN: Anything

  'pub.search.nhis'  => 'Nɔyeli & NHIS pɛ',   // EN: Government & NHIS only

  'pub.search.none'       => 'Anaaa saatsoi ni aheee nɔ ko yɛ he ko ni bɛŋkɛ. Kaa ward kroko okwɛ loo tswaa 112.',   // EN: No free beds found nearby. Try another ward or call 112.

  'pub.card.free.one'     => '{n} saatso ni aheee nɔ ko',   // EN: {n} free bed
  'pub.card.free.other'   => '{n} saatsoi ni aheee nɔ ko',   // EN: {n} free beds
    'pub.card.dist'         => ' {km} kilomitai . ehe {min} miniti',   // EN: {km} km · about {min} min
  'pub.card.soon'         => ' {n} baanyɛ afee yaka yɛ ŋmɛlɛtswai 2 mli',   // EN: {n} may be free within 2 hours
  'pub.card.updated'      => 'Atsake {time} etsɛɛ',   // EN: Updated {time} ago

  // --- Get help ---
  'help.button'           => 'Na yelikɛbuamɔ bianɛ',   // EN: Get help now
  'help.hold'             => 'Hiɛ sɛkɛndii 3 mli',   // EN: Hold for 3 seconds

    'help.holding'          => 'Kɛ hiɛ nɔ...',   // EN: Keep holding…  (DRAFT: speaker to check)
  'help.too_early'        => 'Ojie shi shii. Hiɛ sɛkɛndii 3 mli.',   // EN: Released too early. Hold for 3 seconds.  (DRAFT: speaker to check)
  'help.sending'          => 'Miitsu he ni oyɔɔ lɛ...',   // EN: Sending your location…  (DRAFT: speaker to check)
  'help.sent'             => 'Atsu yelikɛbuamɔ saji lɛ.',   // EN: Help request sent.  (DRAFT: speaker to check)
  'help.texted.one'       => 'Atsu sane kɛya mɔ 1.',   // EN: 1 emergency contact was texted.  (DRAFT: speaker to check)
  'help.texted.other'     => 'Atsu sane kɛya mɛi {n}.',   // EN: {n} emergency contacts were texted.  (DRAFT: speaker to check)
  'help.no_gps'           => 'Wɔ nyɛɛɛ wɔ na he ni oyɔɔ lɛ. Tswaa 112.',   // EN: We could not get your location. Please call 112.
  'help.outside'          => 'He ni oyɔɔ lɛ jeɔ Ghana kpo. Ofainɛ, tswaa 112.',   // EN: Your location looks outside Ghana. Please call 112.  (DRAFT: speaker to check)
  'help.too_many'         => 'Obisɔ pii waa. Ofainɛ, tswaa 112.',   // EN: Too many requests. Please call 112.  (DRAFT: speaker to check)
  'help.fail'             => 'Nɔ ko eyaaa nɔ jogbaŋŋ. Ofainɛ, tswaa 112.',   // EN: We could not send the request. Please call 112.
  'help.call112'          => 'Tswaa 112 bianɛ',   // EN: Call 112 now

  // --- Wards ---
  'ward.emergency'        => 'Oshra',   // EN: Emergency
  'ward.maternity'        => 'Fɔmɔ',   // EN: Maternity
  'ward.children'         => 'Gbekɛbii anɔ̃',   // EN: Children's
  'ward.general'          => 'Hefee he',   // EN: General
    'ward.icu'              => 'ICU',   // EN: ICU

  // --- Services ---
  'svc.ct_scan'           => 'CT scan',   // EN: CT scan
  'svc.icu'               => 'ICU',       // EN: ICU
  'svc.trauma_surgery'    => 'Trauma opireshɛŋ',   // EN: Trauma surgery
  'svc.theatre'           => 'Sini jiemɔhe (opireshɛn tsu)',   // EN: Theatre (operating room)
  'svc.blood_bank'        => 'La shikatoohe',   // EN: Blood bank
  'svc.obstetrics'        => 'fɔmɔ he helatsamɔ (hɔ kɛ fɔmɔ hekwɛmɔ)',   // EN: Obstetrics (pregnancy and birth care)

  // --- Footer ---
  'footer.tagline'        => 'Ni akɛ gbɔmɛi atsa helatsamɔ ni yɔɔ lɛ nɔ, oya.',   // EN: Connecting people to available care, faster.

  'footer.sub'            => 'Fiɔ helatsamɔ he gbɛjianɔtoo sɛɛ yɛ Ghana fɛɛ.',   // EN: Supporting care coordination across Ghana.

  'footer.call'           => 'Tswaa',   // EN: Call
  'footer.emergency'      => 'Oyaiyeli yelikɛbuamɔ',   // EN: Emergency assistance

  'footer.explore'        => 'Kwɛmɔ BedLink lɛ',   // EN: Explore BedLink
  'footer.find_desc'      => 'Taomɔ helatsamɔ ni yɔɔ',   // EN: Search for available care

  // --- Not allowed page ---
  'err.403.title'         => 'Onyɛŋ ogbele baafa nɛɛ',   // EN: You can't open this page

  'err.403.text'          => 'Baafa nɛɛ ji kɛha mɔ kroko ni kɛtsuɔ nii. Kɛji osusuɔ akɛ enɛ ji tɔmɔ lɛ, na ohelatsamɔhe nɔkwɛlɔ lɛ.',   // EN: This page is for a different kind of user. If you think this is a mistake, contact your hospital admin.

  'err.403.home'          => 'Yaa Taomɔ saatso',   // EN: Go to Find a bed
    'err.403.login'         => 'Kɛ akawnt kroko botemɔ mli',   // EN: Log in with another account

  'login.title'        => 'Botemɔ mli',
  'login.email'        => 'Email',
  'login.password'     => 'Passwɛd',
  'login.submit'       => 'Botemɔ mli',
  'login.register'     => 'Bɔɔ akaunt',
  'login.expired'      => 'Ajie bo kɛjɛ mli ejaakɛ otsuuu nii. Ofainɛ, botemɔ mli ekoŋŋ.',
  'login.err.empty'    => 'Ŋmaa o-email kɛ paswɛd.',
  'login.err.bad'      => 'Email loo paswɛd ejaaa.',
  'login.err.locked'   => 'Passwords pii ni ejaaa tsɔ. Aŋa akaunt nɛɛ be fioo.',
  'login.err.pending'  => 'O akaunt lɛ miimɛ ni nɔkwɛlɔ lɛ akpɛlɛ nɔ.',
  'login.err.inactive' => 'Agbe akaunt nɛɛ. Ofainɛ, na nɔkwɛlɔ lɛ.',

    'pub.hero.tag'        => 'BedLink Ghana',
  'pub.hero.title_a'    => 'Taomɔ',
  'pub.hero.title_free' => 'saatso ni yɔɔ',
  'pub.hero.title_b'    => 'yɛ helatsamɔhe ni bɛŋkɛ bo',
  'pub.hero.point_live' => 'Saatsoi ahe sanegbaa ni hee',
  'pub.hero.point_near' => 'Helatsamɔhei ni bɛŋkɛ bo',
  'pub.hero.point_nhis' => 'Maŋ kɛ NHIS helatsamɔhei',
  'pub.search.nhis_hint'=> 'Helatsamɔ ni jara wa',
  'pub.search.town_ph'  => 'Ŋmaa o maŋ gbɛi',
  'pub.results.title'   => 'Helatsamɔhei ni bɛŋkɛ bo',
  'pub.results.sub'     => 'Taomɔ helatsamɔ ni yɔɔ ni bɛŋkɛ bo',
  'pub.results.live'    => 'Sanegbaa ni yaa nɔ',
  'pub.urgent.title'    => 'Ohiaa helatsamɔ oya?',
  'pub.urgent.text'     => 'Na yelikɛbuamɔ koni oya helatsamɔhe oya.',
  'pub.urgent.call'     => 'Tswaa 112',
    // Hospital page (Mimi)
  'hosp.title'      => 'Tsamɔhe',
  'hosp.beds'       => 'Saji ni yɔɔ amrɔ nɛɛ',
  'hosp.blood'      => 'La ni yɔɔ',
  'hosp.urgent'     => 'Ohiaa yelikɛbuamɔ oya? Tsɛ 112',
  'hosp.notfound'   => 'Wɔnaaa tsamɔhe nɛɛ.',
  'blood.good'      => 'Ehi',
  'blood.low'       => 'Efa',
  'blood.critical'  => 'Efa waa',
  'blood.none'      => 'Eyɔɔɔ',

  'bb.subtitle_hospital'  => 'Saatso shihilɛ kɛha {name}',
  'bb.controls_label'     => 'Saatso nɔ tsɔne kudɔmɔi',
  'bb.divert_hint'        => 'Kpa helatsamɔ tsɔne hee ni miiba lɛ be mli ni eyi obɔ',
  'bb.last_synced'        => 'Naagbee tsa: {time}',
  'bb.summary_label'      => 'Saa shihilɛ kuku',
  'bb.all_wards'          => 'Wards fɛɛ ({count})',
  'bb.all_wards_name'     => 'Wards fɛɛ',
  'bb.ward_option'        => '{name} ({count})',
  'bb.beds_heading'       => 'Saji — {ward} ({count})',
  'bb.legend_label'       => 'Shihilɛ abɛbua',
  'bb.inspector_label'    => 'Saa ni ahala',
  'bb.select_bed_hint'    => 'Nyɛɛ saatso fɛɛ saatso nɔ ni okwɛ loo otsake eshihilɛ.',
  'bb.update_status_main' => 'Tsakemɔ shihilɛ',
  'bb.update_status_note' => '(kɛtoɔ amrɔ nɔŋŋ)',
  'bb.held_meta'          => 'Hiɛ kɛha {unit} · ETA: {min} minitii',
  'bb.held_locked_hint'   => 'Aŋmɛ kɛha helatsamɔ tsɔne ni miiba ({unit}, ETA {min} minitii).',
  'bb.saved_at'           => 'Eto · {time}',
  'bb.undone_ok'          => 'Naagbee shihilɛ tsakemɔ ni afee.',
  'bb.confirm_divert'     => 'Sumɔ Divert? Abaatsɔ helatsamɔ tsɔnei heei anɔ kɛya hei krokomɛi.',
  'bb.divert_on_ok'       => 'Amrɔ nɛɛ helatsamɔhe lɛ yɛ Divert nɔ.',
  'bb.divert_off_ok'      => 'Helatsamɔhe lɛ miikpɛlɛ ambulans nɔ ekoŋŋ.',
  'bb.qr_prompt'          => 'Ŋmaa loo skan saatso QR kood loo saatso kadimɔ',

// Incoming Transfers (staff/incoming.php)
  'inc.filters_label'     => 'Tsɔɔmɔ nibii ni baa',
  'inc.search_placeholder'=> 'Taomɔ helatsamɔ tsɔne/helatsɛ gbɛi',
  'inc.status_filter_label'=> 'Tsɔɔmɔ kɛtsɔ shihilɛ ni akɛyaa',
  'inc.status_label'      => 'Shihilɛ',
  'inc.status_all'        => 'Shihilɛi fɛɛ',
  'inc.all_wards'         => 'Kpoji fɛɛ',
  'inc.beds_needed_heading'=> 'Saji ahe hia - {ward} ({count} ni baa)',
  'inc.no_transfers'      => 'Nibii ni baa lɛ bɛ ni kɛ osɛɛgbɛtsɔɔmɔi lɛ kpãaa gbee.',
  'inc.col_ambulance'     => 'Helatsamɔ tsɔne',
  'inc.col_patient'       => 'Helatsɛ',
  'inc.col_condition'     => 'Shihilɛ',
  'inc.col_eta'           => 'ETA',
  'inc.col_bed'           => 'Sa ni aha',
  'inc.col_action'        => 'Nifeemɔ',
  'inc.eta_minutes'       => '{min} minitii',
  'inc.btn_handover'      => 'Hamɔ',
  'inc.btn_accept_divert' => 'Kpɛlɛmɔ/Tsɔɔmɔ',
  'inc.summary_line'      => 'Nibii fɛɛ ni baa: {total} | Akpɛlɛ nɔ: {accepted} | Emɛɔ: {pending}',
  'inc.accepted_ok'       => 'Akpɛlɛ tsakemɔ nɔ.',
  'inc.handover_ready_ok' => 'Akadi akɛhamɔ efee klalo.',

// Shift & Team Management (staff/shift.php)
  'shf.title'                 => 'Shift kɛ Kuu Nɔkwɛmɔ',
  'shf.subtitle'              => 'Kwɛmɔ ward nitsumɔ, shifts ni baa, kɛ be he nibimɔi',
  'shf.request_time_off'      => 'Bimɔ Be',
  'shf.current_shift_heading' => 'Shift Kuu ({window})',
  'shf.upcoming_shift_heading'=> 'Shift ni miiba ({window})',
  'shf.status_online'         => 'Intanɛt nɔ',
  'shf.status_on_break'       => 'Yɛ Hejɔɔmɔ',
  'shf.calendar_title'        => 'Kalanda he gbɛjianɔtoo',
  'shf.calendar_desc'         => 'Nyɛɛ gbii anɔ koni ona shift nitsumɔi fitsofitso kɛha ward srɔtoi, gbii kɛ nitsumɔi.',
  'shf.request_shift_change'  => 'Bimɔ tsakemɔ',
  'shf.swap_colleague'        => 'Tsakemɔ kɛ nitsumɔ hefatalɔ',
  'shf.day_sun'               => 'Hɔgbaa',
  'shf.day_mon'               => 'Ju',
  'shf.day_tue'               => 'Jufɔ',
  'shf.day_wed'               => 'Shɔɔ',
  'shf.day_thu'               => 'Soo',
  'shf.day_fri'               => 'Sohaa',
  'shf.day_sat'               => 'Hɔɔ',
  'shf.field_day'             => 'Gbi',
  'shf.field_note'            => 'Yiŋtoo loo niŋmaa',
  'shf.submit_request'        => 'Maje Nibimɔ',
  'shf.request_submitted'     => 'Shift nibimɔ ni akɛmaje.',
];

return array_filter($words, fn($w) => $w !== '');   // skip the ones not translated yet
