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
 
  'nav.bloodbank'         => 'La shikatoohe',   // EN: Blood bank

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

    'nav.find_bed'          => 'Taomɔ saatso',   // EN: Find a bed
  'theme.toggle'          => 'Tsake duŋ gbɛ shihilɛ',   // EN: Toggle dark mode
  'pub.search.nhis_only'  => 'Nɔyeli & NHIS pɛ',   // EN: Government & NHIS only

  // --- Sign up (register.php) ---
  'reg.title'         => 'Bɔɔ akaunt',   // EN: Create an account
  'reg.intro'         => 'Maŋbii baanyɛ atsu BedLink lɛ nii amrɔ nɔŋŋ. Nitsumɔ akaunti (ambulans, ward kɛ fɔmɔ helatsamɔlɔi) lɛ, nɔkwɛlɔ baakwɛ mli klɛŋklɛŋ.',   // EN: Members of the public can use BedLink straight away. Work accounts ... are checked by an administrator first.
  'reg.name'          => 'Gbɛi fɛɛ',   // EN: Full name
  'reg.phone'         => 'Fon nɔmba',   // EN: Phone number
  'reg.role'          => 'Mibɔɔ akaunt akɛ',   // EN: I am signing up as
  'reg.role_hint'     => 'Hala "Registered user" kɛji oji helatsɛ loo bo weku mli mɔ.',   // EN: Choose "Registered user" if you are a patient or family member.
  'reg.hospital'      => 'O helatsamɔhe',   // EN: Your hospital
  'reg.hospital_pick' => 'Hala o helatsamɔhe',   // EN: Choose your hospital
  'reg.password2'     => 'Ŋmaa passwɛd lɛ ekoŋŋ',   // EN: Type the password again
  'reg.pass_hint'     => 'Ŋmaa ni ahe {min} loo ni fa nɛɛ, kɛ ŋmaa ko kɛ nɔmba ko.',   // EN: At least {min} characters, with at least one letter and one number.
  'reg.submit'        => 'Bɔɔ akaunt',   // EN: Create account
  'reg.have_account'  => 'Okɛ akaunt yɛ dã? Botemɔ mli',   // EN: Already have an account? Log in
  'reg.go_login'      => 'Ya botemɔ mli',   // EN: Go to log in
  'reg.ok.active'     => 'O akaunt lɛ ekɛ klalo. Obaanyɛ obote mli amrɔ nɛɛ.',   // EN: Your account is ready. You can log in now.
  'reg.ok.pending'    => 'Oyɛ oyiwala. Abɔ o nitsumɔ akaunt lɛ, ni emiimɛ ni nɔkwɛlɔ akpɛlɛ nɔ. Obaanyɛ obote mli beni akpɛlɛ nɔ lɛ.',   // EN: Thank you. Your work account has been created and is waiting for an administrator to approve it.
  'reg.err.fix'       => 'Ofainɛ, siesie adaka ni akɛ tsɔɔmɔ yɛ shishi nɛɛ.',   // EN: Please fix the boxes marked below.
  'reg.err.name'      => 'Ŋmaa o gbɛi fɛɛ (ŋmaa pɛ, ni ahe 2 loo ni fa).',   // EN: Enter your full name (letters only, at least 2).
  'reg.err.email'     => 'Ŋmaa email ni ja.',   // EN: Enter a valid email address.
  'reg.err.phone'     => 'Ŋmaa Ghana fon nɔmba, tamɔ 024 123 4567.',   // EN: Enter a Ghana phone number, e.g. 024 123 4567.
  'reg.err.role'      => 'Hala akaunt shishi ni ja.',   // EN: Choose a valid account type.
  'reg.err.hospital'  => 'Hala o helatsamɔhe.',   // EN: Choose your hospital.
  'reg.err.password'  => 'Esa akɛ passwɛd lɛ ahe {min} loo ni fa, ni ŋmaa kɛ nɔmba ka he.',   // EN: The password must be at least {min} characters and include a letter and a number.
  'reg.err.match'     => 'Passwɛd enyɔ lɛ atamɔɔɔ ekome.',   // EN: The two passwords are not the same.
  'reg.err.taken'     => 'Akaunt ko yɛ dã ni kɛ email nɛɛ loo fon nɔmba nɛɛ. Kwɛ botemɔ mli.',   // EN: An account with this email or phone number already exists. Try logging in.

  // --- Ambulance home (AMB-01) ---
  'amb.ward'            => 'Ward ni ahiaa',   // EN: Ward needed
  'amb.needs'           => 'Nibii ni ahiaa',   // EN: Needs
  'amb.blood'           => 'La ni ahiaa',   // EN: Blood needed
  'amb.blood_type'      => 'La gbɛ',   // EN: Blood type
  'amb.units'           => 'La yuniti',   // EN: Units of blood
  'amb.town'            => 'Maŋ loo he kadimɔ nɔ',   // EN: Town or landmark
  'amb.need_location'   => 'Wɔhiaa he ni oyɔɔ lɛ koni wɔna helatsamɔhe.',   // EN: We need your location to find a hospital.
  'amb.gps_wait'        => 'Miitao he ni oyɔɔ lɛ...',   // EN: Finding your location…
  'amb.gps_ok'          => 'GPS ± {m} m',   // EN: GPS ± {m} m
  'amb.gps_fail'        => 'GPS bɛ. Ŋmaa o maŋ loo he kadimɔ nɔ:',   // EN: No GPS. Type your town or a landmark:
  'amb.gps_town'        => 'Miitsu {town} nii',   // EN: Using {town}
  'amb.choose_town'     => 'Hala o maŋ loo he kadimɔ nɔ',   // EN: Choose your town or landmark
  'amb.title'           => 'Taomɔ helatsamɔhe ni fe fɛɛ',   // EN: Find the best hospital
  'amb.subtitle'        => 'Hala nɔ ni o helatsɛ lɛ hiaa',   // EN: Choose what your patient needs
  'amb.find'            => 'Taomɔ helatsamɔhe ni fe fɛɛ',   // EN: Find best hospital
  'amb.hero_alt'        => 'Bedlink oyaiyeli ambulans',   // EN: Bedlink emergency ambulance
  'amb.units_less'      => 'Hã la yuniti efa',   // EN: Decrease blood units
  'amb.units_more'      => 'Hã la yuniti eyɛ pii',   // EN: Increase blood units

  // --- Matches + Confirm hold (AMB-02) ---
  'amb.results_title'   => 'Helatsamɔhei ni fe fɛɛ kɛha bo',   // EN: Best hospitals for you
  'amb.eta'             => '{min} miniti kɛya',   // EN: {min} min away
  'amb.beds.one'        => 'saatso 1 ni aheee nɔ ko',   // EN: 1 free bed
  'amb.beds.other'      => '{n} saatsoi ni aheee nɔ ko',   // EN: {n} free beds
  'amb.updated'         => 'atsake {min} miniti ni eho',   // EN: updated {min} min ago
  'amb.hold'            => 'Hiɛ saatso kɛ bɔ helatsamɔhe kɔkɔ',   // EN: Hold bed & alert hospital
  'amb.confirm_hold'    => 'Shi hiɛmɔ lɛ nɔ',   // EN: Confirm hold
  'amb.blood_hold'      => 'Ohiɛ {type} la yuniti {units} hu',   // EN: Also holding {units} units of {type} blood
  'amb.no_match'        => 'Nɔ ko ni kpãa gbee bɛ kilomitai {km} mli.',   // EN: No match within {km} km.
  'amb.no_blood'        => 'La hiaaa',   // EN: No blood needed
  'amb.no_blood_nearby' => 'La ni tamɔ nakai bɛ he ni bɛŋkɛ.',   // EN: No blood of that type is available nearby.
  'amb.widen'           => 'Hã taomɔ lɛ ewaje',   // EN: Widen search
  'amb.coordinator_told'=> 'Aka region gbɛjianɔtoolɔ lɛ sane lɛ.',   // EN: The regional coordinator has been told.

  // --- Handover (AMB-03) ---
  'ho.triage'           => 'Triage',   // EN: Triage
  'ho.not_measured'     => 'Asusuuu nɔ ko tsɔ',   // EN: Nothing measured yet
  'ho.treatment'        => 'Helatsamɔ ni aha',   // EN: Treatment given
  'ho.notes'            => 'Niŋmaai',   // EN: Notes
  'ho.no_names'         => 'Helatsamɔ niŋmaai pɛ. Kaŋmaa gbɛi loo ID nɔmba ko kwraa.',   // EN: Clinical notes only. Never write a name or ID number.
  'ho.send'             => 'Maje kɛya helatsamɔhe',   // EN: Send to hospital
  'ho.skip'             => 'Kpa hamɔ lɛ',   // EN: Skip handover
  'ho.need_triage'      => 'Klɛŋklɛŋ, hala triage kulɔ.',   // EN: Choose a triage colour first.
  'ho.need_treatment'   => 'Hala helatsamɔ, loo "Nɔ ko".',   // EN: Choose a treatment, or "None".

  'triage.red'          => 'Red',   // EN: Red (kept in English for clinical safety)
  'triage.yellow'       => 'Yellow',   // EN: Yellow (kept in English for clinical safety)
  'triage.green'        => 'Green',   // EN: Green (kept in English for clinical safety)
  'triage.none'         => 'Atriageee lɛ',   // EN: Not triaged

  'vital.pulse'         => 'Pulse',   // EN: Pulse
  'vital.bp_sys'        => 'BP top',   // EN: BP top
  'vital.bp_dia'        => 'BP bottom',   // EN: BP bottom
  'vital.spo2'          => 'SpO₂ %',   // EN: SpO₂ %
  'vital.resp'          => 'Breaths/min',   // EN: Breaths/min
  'vital.gcs'           => 'GCS',   // EN: GCS

  'treat.oxygen'            => 'Oxygen',   // EN: Oxygen
  'treat.iv_fluids'         => 'IV fluids',   // EN: IV fluids
  'treat.splint'            => 'Splint',   // EN: Splint
  'treat.bleeding_control'  => 'Bleeding control',   // EN: Bleeding control
  'treat.cpr'               => 'CPR',   // EN: CPR
  'treat.medicine'          => 'Tsofa',   // EN: Medicine
  'treat.none'              => 'Nɔ ko',   // EN: None

  // --- Trip (AMB-04) ---
  'trip.held_for'       => 'Saatso ni ahiɛ kɛha',   // EN: Bed held for
  'trip.navigate'       => 'Gbɛtsɔɔmɔ',   // EN: Navigate
  'trip.start'          => 'Shishi gbɛ lɛ',   // EN: Start trip
  'trip.arrived'        => 'Wɔshɛ',   // EN: We have arrived
  'trip.cancel'         => 'Foo gbɛ lɛ mli',   // EN: Cancel trip
  'trip.confirm_cancel' => 'Foo gbɛ nɛɛ mli ni oyi saatso lɛ?',   // EN: Cancel this trip and release the bed?
  'trip.rejected'       => 'Helatsamɔhe lɛ kpɛlɛɛɛ: {reason}',   // EN: Hospital said no: {reason}
  'trip.diverting'      => 'Helatsamɔhe nɛɛ miikpa ambulans amrɔ nɛɛ.',   // EN: This hospital is now diverting.
  'trip.hold_instead'   => 'Hiɛ {name} ({min} miniti) nɔ',   // EN: Hold {name} ({min} min) instead

  'stage.pending'       => 'Atsu',   // EN: Sent
  'stage.accepted'      => 'Akpɛlɛ nɔ',   // EN: Accepted
  'stage.in_transit'    => 'Yɛ gbɛ lɛ nɔ',   // EN: On the way
  'stage.arrived'       => 'Eshɛ',   // EN: Arrived

  'tick.sent'           => 'Atsu',   // EN: Sent
  'tick.seen'           => 'Ena',   // EN: Seen
  'tick.ready'          => 'Kuu lɛ ekɛ klalo',   // EN: Team ready
  'tick.none'           => 'Atsuuu hamɔ lɛ tsɔ',   // EN: Handover not sent yet

  // --- Bed board (NUR-01) ---
  'bed.ward'            => 'Ward',   // EN: Ward
  'bed.scan'            => 'Skan saatso',   // EN: Scan bed
  'bed.free'            => 'Aheee nɔ ko',   // EN: Free
  'bed.occupied'        => 'Mɔ ko yɛ nɔ',   // EN: Occupied
  'bed.cleaning'        => 'He tsɛmɔ',   // EN: Cleaning
  'bed.held'            => 'Ahiɛ',   // EN: Held
  'bed.held_explain'    => 'Ahiɛ kɛha ambulans ni miiba. Etsakeɔ ehe nɔŋŋ beni amɛshɛ loo amɛfooɔ mli.',   // EN: Held for an incoming ambulance. It changes by itself when they arrive or cancel.
  'bed.saved'           => '{label} ji {status} amrɔ nɛɛ',   // EN: {label} is now {status}
  'bed.synced'          => 'Atsa sɛkɛndii {s} ni eho',   // EN: Synced {s} s ago

  // --- Divert (NUR-M1 / NUR-M2) ---
  'divert.title'          => 'Divert ambulansi',   // EN: Divert ambulances
  'divert.label'          => 'Miidivert',   // EN: Diverting
  'divert.on'             => 'Divert yɛ nɔ',   // EN: Diverting is ON
  'divert.turn_on'        => 'Sumɔ divert',   // EN: Turn diverting on
  'divert.confirm_off'    => 'Kpa divert lɛ?',   // EN: Turn diverting off?
  'divert.how_long'       => 'Be ni ele?',   // EN: For how long?
  'divert.until_off'      => 'Kɛyashi beni makpa',   // EN: Until I turn it off
  'divert.reason'         => 'Yiŋtoo',   // EN: Reason
  'divert.full'           => 'Helatsamɔhe lɛ eyi',   // EN: Hospital full
  'divert.no_staff'       => 'Nitsulɔi bɛ',   // EN: No staff
  'divert.equipment_down' => 'Nitsumɔ nibii etɔ̃',   // EN: Equipment down
  'divert.other'          => 'Kroko',   // EN: Other
  'divert.crews_alerted.one'   => 'Abɔ ambulans kuu 1 kɔkɔ',   // EN: 1 ambulance crew alerted
  'divert.crews_alerted.other' => 'Abɔ ambulans kuu {n} kɔkɔ',   // EN: {n} ambulance crews alerted

  // --- Incoming (NUR-03 / NUR-04) ---
  'inc.title'           => 'Helatsɛi ni miiba',   // EN: Incoming patients
  'inc.new'             => 'Helatsɛ hee miiba',   // EN: New patient coming
  'inc.tap_for_sound'   => 'Nyɛɛ he ko shi ekome koni alarm lɛ aŋmɛ gbee.',   // EN: Tap anywhere once to turn the alarm sound on.
  'inc.eta'             => '{min} miniti · {km} kilomitai',   // EN: {min} min · {km} km
  'inc.no_gps'          => 'GPS bɛ kɛjɛ ambulans lɛ ŋɔɔ',   // EN: No GPS from the ambulance
  'inc.bed'             => 'Saatso {bed}',   // EN: Bed {bed}
  'inc.five_min'        => 'Egbɛ miniti 5 shi',   // EN: less than 5 min away
  'inc.not_measured'    => 'Asusuuu nibii ni hiaa lɛ',   // EN: Vitals not measured
  'inc.treatment'       => 'Helatsamɔ: {what}',   // EN: Treatment: {what}
  'inc.accept'          => 'Kpɛlɛ nɔ',   // EN: Accept
  'inc.reject'          => 'Kpa nɔ ({s} s)',   // EN: Reject ({s} s)
  'inc.reject_why'      => 'Mɛni hewɔ okpaa nɔ?',   // EN: Why are you rejecting?
  'inc.r_no_bed'        => 'Saatso bɛ',   // EN: No bed
  'inc.r_no_staff'      => 'Nitsulɔi bɛ',   // EN: No staff
  'inc.r_equipment'     => 'Nitsumɔ nibii he ko',   // EN: Equipment problem
  'inc.got_it'          => 'Miyɛ',   // EN: I've got it
  'inc.claimed'         => 'Obo ji mɔ ni miikwɛ helatsɛ nɛɛ.',   // EN: You are handling this patient.
  'inc.claimed_by'      => '{name} miikwɛ lɛ',   // EN: Handled by {name}
  'inc.done_accept'     => 'Akpɛlɛ nɔ',   // EN: Accepted
  'inc.done_reject'     => 'Akpa nɔ',   // EN: Rejected

  // --- Shift checklist (NUR-02) ---
  'shift.title'         => 'Shift nibii ni akwɛ',   // EN: Shift checklist
  'shift.beds'          => 'Saatsoi',   // EN: Beds
  'shift.held'          => 'Anyɛɛɛ atsake saatsoi ni ahiɛ yɛ he.',   // EN: Held beds cannot be changed here.
  'shift.equipment'     => 'Nitsumɔ nibii ni tsuɔ nii',   // EN: Equipment working
  'shift.specialists'   => 'Nilelɔi ni yɛ nitsumɔ nɔ',   // EN: Specialists on duty
  'shift.summary'       => 'Tsakemɔi kuku',   // EN: Summary of changes
  'shift.nothing'       => 'Tsakemɔ ko bɛ',   // EN: No changes
  'shift.skipped'       => 'Akpa shi',   // EN: Skipped
  'shift.submit'        => 'To shift tsakemɔ',   // EN: Save shift update
  'shift.changes.one'   => 'Tsakemɔ 1',   // EN: 1 change
  'shift.changes.other' => 'Tsakemɔi {n}',   // EN: {n} changes

  'eq.ct_scan'          => 'CT scanna',   // EN: CT scanner
  'eq.xray'             => 'X-ray',   // EN: X-ray
  'eq.ventilator'       => 'Ventilator',   // EN: Ventilator
  'eq.theatre'          => 'Opireshɛn tsu',   // EN: Theatre
  'eq.oxygen_plant'     => 'Oxygen plant',   // EN: Oxygen plant

  'sp.surgeon'          => 'Opireshɛn tsulɔ',   // EN: Surgeon
  'sp.obstetrician'     => 'Fɔmɔ dɔkta',   // EN: Obstetrician
  'sp.anaesthetist'     => 'Anesthetist',   // EN: Anaesthetist
  'sp.paediatrician'    => 'Gbekɛbii dɔkta',   // EN: Paediatrician

  // --- Blood bank (BLD-01) ---
  'blood.units.one'     => 'Yuniti 1',   // EN: 1 unit
  'blood.units.other'   => 'Yuniti {n}',   // EN: {n} units
  'blood.reserve'       => 'Ni akɛto: {n}',   // EN: Reserve: {n}
  'blood.saved'         => '{type} atsake kɛya {n}',   // EN: {type} updated to {n}

  // --- Ambulance pages: results, trip, handover (Jeff) ---
  'trip.title'          => 'Gbɛ ni yaa nɔ',   // EN: Active trip
  'trip.bed_code'       => 'Saatso: {code}',   // EN: Bed: {code}
  'trip.call_hospital'  => 'Tswaa',   // EN: Call
  'trip.progress_label' => 'Hiɛmɔ be kɛ gbɛ lɛ mli saji',   // EN: Hold timer and trip stages
  'trip.handover_status'=> 'Hamɔ shihilɛ',   // EN: Handover Status
  'trip.actions_label'  => 'Gbɛ lɛ nifeemɔi',   // EN: Trip actions
  'amb.radius_km'       => '{km} kilomitai',   // EN: {km} km
  'amb.eta_label'       => 'ETA',   // EN: ETA
  'amb.beds_label'      => 'Saatsoi',   // EN: Beds
  'amb.updated_label'   => 'Atsake',   // EN: Updated
  'ho.title'            => 'Hamɔ',   // EN: Handover
  'ho.subtitle'         => 'Shi hamɔ saji ni yɔɔ shishi lɛ nɔ koni ofee lɛ naagbee.',   // EN: Confirm the handover details below to complete the transfer.
  'ho.held_title'       => 'Ahiɛ saatso lɛ jogbaŋŋ!',   // EN: Bed successfully held!
  'ho.held_sub'         => 'Abɔ helatsamɔhe lɛ kɔkɔ ni emiisiesie ehe kɛha bo ba lɛ.',   // EN: The hospital has been alerted and is preparing for your arrival.
  'ho.reference'        => 'Kadimɔ',   // EN: Reference
  'ho.transfer_details' => 'Kɛyaa saji',   // EN: Transfer details
  'ho.hospital_details' => 'Helatsamɔhe he saji',   // EN: Hospital Details
  'ho.hospital_img_alt' => 'Helatsamɔhe ni baagbɛ',   // EN: Receiving hospital building
  'ho.beds_reserved'    => 'Saatsoi ni asiesie',   // EN: Beds Reserved
  'ho.blood_reserved'   => 'La ni asiesie',   // EN: Blood Reserved
  'ho.patient_details'  => 'Helatsɛ he saji',   // EN: Patient Details
  'ho.patient_id'       => 'Helatsɛ ID',   // EN: Patient ID
  'ho.services'         => 'Nitsumɔi',   // EN: Services
  'ho.summary_status'   => 'Hamɔ saji kuku shihilɛ',   // EN: Handover summary status
  'ho.handover_time'    => 'Hamɔ be',   // EN: Handover Time
  'ho.eta_live'         => 'Yɛ gbɛ nɔ',   // EN: In transit
  'ho.status_label'     => 'Shihilɛ',   // EN: Status
  'ho.coordinator_alert'=> 'Gbɛjianɔtoolɔ kɔkɔ',   // EN: Coordinator Alert
  'ho.print_summary'    => 'Print saji kuku lɛ',   // EN: Print Summary
  'ho.return_dashboard' => 'Ya Dashboard nɔ',   // EN: Return to Dashboard
  'ho.need_complaint'   => 'Ŋmaa saji kpeteŋkpele lɛ klɛŋklɛŋ ni omaje.',   // EN: Enter the main problem before sending.
  'ho.sent_at'          => 'Atsu yɛ {time}',   // EN: Sent at {time}
  'ho.draft_saved'      => 'Eto draft yɛ he ni yɔɔ yɛ {time}. Abaagbala ekoŋŋ beni intanɛt baaba.',   // EN: Draft saved locally at {time}. Will retry when online.
  'ho.offline_saved'    => 'Netwɛk ehiii: eto sɛ draft. Gbala ekoŋŋ beni intanɛt baaba.',   // EN: Poor network: saved as draft. Retry when online.
  'ho.confirm_arrive'   => 'Shi akɛ oshɛ ni ohã hamɔ lɛ? Saatso ni ahiɛ lɛ baatsɔ nɔ ni mɔ ko yɛ nɔ.',   // EN: Confirm arrival and handover? The held bed will become occupied.
  'ho.arrived_ok'       => 'Hamɔ lɛ eba naagbee. Saatso lɛ yɛ mɔ ko nɔ amrɔ nɛɛ.',   // EN: Handover complete. Bed is now occupied.
  'ho.cancelled_ok'     => 'Afoo gbɛ lɛ mli ni ayi saatso lɛ.',   // EN: Trip cancelled and bed released.
  'trip.cancel_reason'  => 'Ambulans kuu lɛ foo mli',   // EN: Cancelled by the ambulance crew
  'trip.ended'          => 'Gbɛ nɛɛ eba naagbee. Hiɛmɔ lɛ naa loo akpa.',   // EN: This trip has ended. The hold ran out or was closed.
  'trip.no_reason'      => 'Atsɔɔɔ yiŋtoo ko',   // EN: No reason given
  'ho.none'             => 'Nɔ ko',   // EN: None
  'ho.already_sent'     => 'Atsu hamɔ lɛ dã kɛha gbɛ nɛɛ.',   // EN: Handover was already sent for this trip.
  'ho.form_title'       => 'Maje hamɔ kɛya helatsamɔhe',   // EN: Send handover to the hospital
  'ho.age'              => 'Afii ni ehe',   // EN: Approximate age
  'ho.sex'              => 'Nuu loo yoo',   // EN: Sex
  'ho.sex_unknown'      => 'Aleee',   // EN: Not known
  'ho.sex_female'       => 'Yoo',   // EN: Female
  'ho.sex_male'         => 'Nuu',   // EN: Male
  'ho.complaint'        => 'Saji kpeteŋkpele',   // EN: Main problem
  'ho.vitals'           => 'Vitals (hã he shiŋŋ kɛji asusuuu lɛ)',   // EN: Vitals (leave blank if not measured)
  'ho.pulse'            => 'Pulse (beats per minute)',   // EN: Pulse (beats per minute)
  'ho.bp'               => 'Blood pressure (e.g. 120/80)',   // EN: Blood pressure (e.g. 120/80)
  'ho.resp'             => 'Breathing rate (per minute)',   // EN: Breathing rate (per minute)
  'ho.spo2'             => 'Oxygen level SpO2 (%)',   // EN: Oxygen level SpO2 (%)
  'ho.temp'             => 'Temperature (°C)',   // EN: Temperature (°C)
  'ho.gcs'              => 'GCS (3 to 15)',   // EN: GCS (3 to 15)
  'ho.retry_send'       => 'Kwɛ maje ekoŋŋ',   // EN: Retry sending
  'ho.back_to_trip'     => 'Ya shi gbɛ lɛ nɔ',   // EN: Back to trip
  'ho.too_late'         => 'Obaanyɛ omaje hamɔ lɛ kɛkɛ beni gbɛ lɛ yaa nɔ.',   // EN: A handover can only be sent while the trip is still on its way.
  'trip.send_handover'  => 'Maje hamɔ',   // EN: Send handover

  // --- Bed Board, first set (staff/bedboard.php) ---
  'bb.title'            => 'Saatso nɔ tsɔne',   // EN: Bed Board
  'bb.subtitle'         => 'Saatso shihilɛ kɛha {hospital}',   // EN: Live bed status for {hospital}
  'bb.subtitle_default' => 'Saatso shihilɛ kɛha o helatsamɔhe',   // EN: Live bed status for your hospital
  'bb.role_badge'       => 'Nitsulɔ',   // EN: General Staff
  'bb.toolbar_label'    => 'Saatso nɔ tsɔne kudɔmɔi',   // EN: Bed board controls
  'bb.ward'             => 'Ward',   // EN: Ward
  'bb.loading'          => 'Saatsoi miiba...',   // EN: Loading beds...
  'bb.load_failed'      => 'Anyɛɛɛ ahã saatsoi aba. Kwɛ o intanɛt lɛ.',   // EN: Could not load beds. Check your connection.
  'bb.no_wards'         => 'Asiesieee ward ko kɛha helatsamɔhe nɛɛ tsɔ.',   // EN: No wards are set up for this hospital yet.
  'bb.no_beds'          => 'Saatso ko bɛ ward nɛɛ mli tsɔ.',   // EN: There are no beds in this ward yet.
  'bb.scan_qr'          => 'Skan QR',   // EN: Scan QR
  'bb.qr_title'         => 'Taomɔ saatso',   // EN: Find a bed
  'bb.qr_label'         => 'QR kood loo saatso gbɛi',   // EN: QR code or bed name
  'bb.qr_find'          => 'Taomɔ saatso',   // EN: Find bed
  'bb.qr_not_found'     => 'Saatso ko bɛ helatsamɔhe nɛɛ mli ni kɛ kood lɛ kpãa gbee.',   // EN: No bed in this hospital matches that code.
  'bb.qr_many'          => 'Saatso fe ekome yɛ gbɛi nɛɛ. Kɛ QR kood lɛ tsu nii.',   // EN: More than one bed has that name. Use the QR code.
  'bb.divert_label'     => 'Divert (Eyi)',   // EN: Divert (Full Capacity)
  'bb.divert_help_label'=> 'Mɛni divert tsuɔ?',   // EN: What does divert do?
  'bb.divert_help'      => 'Sumɔ beni helatsamɔhe nɛɛ eyi. Abaatsɔ ambulansi kɛya helatsamɔhe ni bɛŋkɛ lɛ.',   // EN: Turn on when this hospital is full. Ambulances will be sent to the next nearest hospital.
  'bb.divert_confirm'   => 'Sumɔ Divert? Ambulansi baatsɔɔ helatsamɔhe nɛɛ dɔŋŋ.',   // EN: Turn on Divert? Ambulances will stop being sent to this hospital.
  'bb.divert_on'        => 'Divert yɛ nɔ',   // EN: Divert is on
  'bb.divert_off'       => 'Divert ekpa',   // EN: Divert is off
  'bb.divert_failed'    => 'Anyɛɛɛ atsake Divert. Kwɛ ekoŋŋ.',   // EN: Could not change Divert. Try again.
  'bb.synced_at'        => 'Naagbee tsa: {time}',   // EN: Last synced: {time}
  'bb.refresh'          => 'Hã ehee',   // EN: Refresh
  'bb.free_beds'        => 'Saatsoi ni aheee nɔ ko',   // EN: Free Beds
  'bb.occupied_beds'    => 'Saatsoi ni mɛi yɛ nɔ',   // EN: Occupied Beds
  'bb.held_ambulance'   => 'Ahiɛ (Ambulans)',   // EN: Held (Ambulance)
  'bb.ward_beds'        => 'Saatsoi - {ward}',   // EN: Beds - {ward}
  'bb.free'             => 'Aheee nɔ ko',   // EN: Free
  'bb.occupied'         => 'Mɔ ko yɛ nɔ',   // EN: Occupied
  'bb.cleaning'         => 'He tsɛmɔ',   // EN: Cleaning
  'bb.held'             => 'Ahiɛ',   // EN: Held
  'bb.held_locked'      => 'Ahiɛ (Aŋa)',   // EN: Held (Locked)
  'bb.held_for'         => 'Ahiɛ kɛha {unit}',   // EN: Held for {unit}
  'bb.unit_unknown'     => 'ambulans ko',   // EN: an ambulance
  'bb.eta_min'          => 'ETA: {min} minitii',   // EN: ETA: {min} min
  'bb.hold_left'        => 'Hiɛmɔ lɛ baa naagbee yɛ miniti {min} mli',   // EN: Hold ends in {min} min
  'bb.locked_msg'       => 'Ahiɛ saatso nɛɛ kɛha ambulans ni miiba, ni anyɛŋ atsake.',   // EN: This bed is held for an incoming ambulance and cannot be changed.
  'bb.select_bed'       => 'Hala saatso koni otsake eshihilɛ.',   // EN: Select a bed to update its status.
  'bb.close'            => 'Kpa',   // EN: Close
  'bb.current_status'   => 'Shihilɛ ni yɔɔ amrɔ nɛɛ:',   // EN: Current status:
  'bb.update_status'    => 'Tsakemɔ shihilɛ',   // EN: Update status
  'bb.saves_instantly'  => '(kɛtoɔ amrɔ nɔŋŋ)',   // EN: (saves instantly)
  'bb.saved'            => 'Eto',   // EN: Saved
  'bb.undo'             => 'Ya sɛɛ',   // EN: Undo
  'bb.undone'           => 'Atsake kɛya sɛɛ',   // EN: Change undone
  'bb.save_failed'      => 'Anyɛɛɛ ato. Eyɛ mli akɛ saatso lɛ tsake dã.',   // EN: Could not save. The bed may have just changed.

  // --- Accounts and admin messages (Hariel) ---
  'admin.ok.approved'          => 'Akpɛlɛ akaunt lɛ nɔ.',   // EN: Account approved.
  'admin.ok.hospital_approved' => 'Akpɛlɛ helatsamɔhe lɛ nɔ.',   // EN: Hospital approved.
  'admin.ok.role'              => 'Atsake nitsumɔ lɛ.',   // EN: Role changed.
  'admin.ok.unlocked'          => 'Abue akaunt lɛ.',   // EN: Account unlocked.
  'admin.ok.disabled'          => 'Agbe akaunt lɛ.',   // EN: Account disabled.
  'admin.ok.enabled'           => 'Akaunt lɛ ekoŋŋ etsuɔ nii.',   // EN: Account enabled.
  'admin.err.denied'           => 'Akpɛlɛɛɛ ni ofee nɛɛ.',   // EN: You are not allowed to do this.
  'admin.err.notfound'         => 'Anaaa sane lɛ.',   // EN: That record was not found.
  'admin.err.already'          => 'Nɔ ko bɛ ni atsake: etamɔ nakai dã.',   // EN: Nothing to change: it is already like that.
  'admin.err.self'             => 'Onyɛŋ ofee nɛɛ kɛ o ankasa o akaunt.',   // EN: You cannot do this to your own account.
  'admin.err.role'             => 'Nitsumɔ lɛ bɛ.',   // EN: That role does not exist.
  'admin.err.hospital'         => 'Hala helatsamɔhe ni akpɛlɛ nɔ kɛha nitsumɔ nɛɛ.',   // EN: Choose an approved hospital for this role.
  'admin.err.region'           => 'Hala region kɛha gbɛjianɔtoolɔ.',   // EN: Choose a region for a coordinator.

  'placeholder.driver'   => 'Maŋ mli draivalɔ',   // EN: Community driver
  'placeholder.dispatch' => 'Dispatchalɔ',   // EN: Dispatcher
  'placeholder.account'  => 'Mi akaunt',   // EN: My account
  'placeholder.soon'     => 'Baafa nɛɛ baaba amrɔ ko mli.',   // EN: This page is coming soon.
  'nav.open_menu'        => 'Ŋmɛ menu',   // EN: Open menu
  'nav.close_menu'       => 'Kpa menu',   // EN: Close menu

  // --- Hospital page (Mimi) ---
  'hosp.blood_none'      => 'La shikatoohe he saji bɛ kɛha helatsamɔhe nɛɛ.',   // EN: No blood bank information for this hospital.

  // --- Admin pages (Mimi) ---
  'nav.approvals'               => 'Kpɛlɛmɔi',   // EN: Approvals
  'nav.users'                   => 'Mɛi ni kɛtsuɔ nii',   // EN: Users
  'admin.approvals.title'       => 'Kpɛlɛmɔi',   // EN: Approvals
  'admin.approvals.users'       => 'Akaunti ni emiimɛ',   // EN: Accounts waiting
  'admin.approvals.hospitals'   => 'Helatsamɔhei ni emiimɛ',   // EN: Hospitals waiting
  'admin.approvals.none_users'  => 'Akaunt ko bɛ ni emiimɛ kpɛlɛmɔ.',   // EN: No accounts are waiting for approval.
  'admin.approvals.none_hospitals' => 'Helatsamɔhe ko bɛ ni emiimɛ kpɛlɛmɔ.',   // EN: No hospitals are waiting for approval.
  'admin.col.name'              => 'Gbɛi',   // EN: Name
  'admin.col.email'             => 'Email',   // EN: Email
  'admin.col.phone'             => 'Fon nɔmba',   // EN: Phone
  'admin.col.role'              => 'Nitsumɔ',   // EN: Role
  'admin.col.workplace'         => 'Helatsamɔhe / Kuu',   // EN: Hospital / organisation
  'admin.col.requested'         => 'Abi',   // EN: Requested
  'admin.col.action'            => 'Nifeemɔ',   // EN: Action
  'admin.col.hospital'          => 'Helatsamɔhe',   // EN: Hospital
  'admin.col.town'              => 'Maŋ',   // EN: Town
  'admin.col.region'            => 'Region',   // EN: Region
  'admin.col.level'             => 'Level',   // EN: Level
  'admin.col.ownership'         => 'Mɔ ni ená he',   // EN: Ownership
  'admin.btn.approve'           => 'Kpɛlɛ nɔ',   // EN: Approve
  'role.registered_user'        => 'Mɔ ni agbɛi ato mli',   // EN: Registered user
  'role.ambulance_crew'         => 'Ambulans kuu',   // EN: Ambulance crew
  'role.dispatcher'             => 'Dispatchalɔ',   // EN: Dispatcher
  'role.community_driver'       => 'Maŋ mli draivalɔ',   // EN: Community driver
  'role.ward_nurse'             => 'Ward nɔɔs',   // EN: Ward nurse
  'role.doctor'                 => 'Dɔkta',   // EN: Doctor
  'role.blood_bank'             => 'La shikatoohe',   // EN: Blood bank
  'role.midwife'                => 'Fɔmɔ helatsamɔlɔ',   // EN: Midwife
  'role.hospital_admin'         => 'Helatsamɔhe nɔkwɛlɔ',   // EN: Hospital admin
  'role.coordinator'            => 'Gbɛjianɔtoolɔ',   // EN: Coordinator
  'role.nbs_officer'            => 'NBS ofisa',   // EN: NBS officer
  'role.analyst'                => 'Saji nɔ kwɛlɔ',   // EN: Analyst
  'role.system_admin'           => 'Sistɛm nɔkwɛlɔ',   // EN: System admin
  'admin.users.title'           => 'Mɛi ni kɛtsuɔ nii',   // EN: Users
  'admin.users.list'            => 'Akaunti',   // EN: Accounts
  'admin.users.search'          => 'Taomɔ',   // EN: Search
  'admin.users.search_ph'       => 'Gbɛi, email loo fon nɔmba',   // EN: Name, email or phone
  'admin.users.none'            => 'Akaunt ko bɛ ni kɛ osɛɛ taomɔ lɛ kpãa gbee.',   // EN: No accounts match your search.
  'admin.users.you'             => 'Bo',   // EN: You
  'admin.users.change_role'     => 'Tsake nitsumɔ: {name}',   // EN: Change role: {name}
  'admin.users.hospital_hint'   => 'kɛha nɔɔs, dɔkta, la shikatoohe kɛ helatsamɔhe nɔkwɛlɔ',   // EN: for nurse, doctor, blood bank and hospital admin
  'admin.users.region_hint'     => 'kɛha gbɛjianɔtoolɔ',   // EN: for coordinator
  'admin.col.status'            => 'Shihilɛ',   // EN: Status
  'admin.col.last_login'        => 'Naagbee botemɔ mli',   // EN: Last login
  'admin.status.active'         => 'Etsuɔ nii',   // EN: Active
  'admin.status.pending'        => 'Emiimɛ kpɛlɛmɔ',   // EN: Waiting for approval
  'admin.status.locked'         => 'Aŋa',   // EN: Locked
  'admin.status.disabled'       => 'Agbe',   // EN: Disabled
  'admin.btn.role'              => 'Tsake nitsumɔ',   // EN: Change role
  'admin.btn.save'              => 'To',   // EN: Save
  'admin.btn.unlock'            => 'Bue',   // EN: Unlock
  'admin.btn.disable'           => 'Gbe',   // EN: Disable
  'admin.btn.enable'            => 'Hã etsu nii ekoŋŋ',   // EN: Enable

  // --- Emergency room TV display ---
  'scr.eyebrow'         => 'Oshra tsu tsɔɔmɔ tsɔne',   // EN: Emergency Department Display
  'scr.title'           => 'Ambulansi ni miiba',   // EN: Inbound Ambulances
  'scr.live'            => 'Wala',   // EN: Live
  'scr.summary_label'   => 'Ni miiba lɛ akɛtsu',   // EN: Inbound transfer counts
  'scr.total_inbound'   => 'Fɛɛ ni miiba',   // EN: Total Inbound
  'scr.inbound_heading' => 'Kɛyaa ni yaa nɔ',   // EN: Active Transfers
  'scr.empty'           => 'Ambulans ko bɛ ni miiba amrɔ nɛɛ.',   // EN: No inbound ambulances at the moment.

  // --- Sign-up & account words ---
  'auth.signup_title'  => 'Bɔɔ akaunt',   // EN: Create Account
  'auth.full_name'     => 'Gbɛi fɛɛ',   // EN: Full Name
  'auth.email'         => 'Email',   // EN: Email Address
  'auth.phone'         => 'Fon nɔmba',   // EN: Phone Number
  'auth.role'          => 'Nitsumɔ',   // EN: Role
  'auth.hospital'      => 'Helatsamɔhe',   // EN: Hospital
  'auth.language'      => 'Wiemɔ ni osumɔ',   // EN: Preferred Language
  'auth.password'      => 'Passwɛd',   // EN: Password
  'auth.confirm_pass'  => 'Shi passwɛd lɛ nɔ',   // EN: Confirm Password
  'auth.submit_signup' => 'Bɔɔ akaunt',   // EN: Sign Up
  'auth.have_account'  => 'Okɛ akaunt yɛ dã? Botemɔ mli',   // EN: Already have an account? Sign in

  // --- Trip: live journey and progress ---
  'trip.live_journey'       => 'Gbɛ ni yaa nɔ amrɔ nɛɛ',   // EN: Live journey
  'trip.waiting_for_gps'    => 'Miimɛ GPS',   // EN: Waiting for GPS
  'trip.current_location'   => 'He ni oyɔɔ amrɔ nɛɛ',   // EN: Current location
  'trip.distance_remaining' => 'Gbɛ ni ekɛ',   // EN: Distance remaining
  'trip.estimated_arrival'  => 'Be ni obaashɛ',   // EN: Estimated arrival
  'trip.location_note'      => 'Gbɛ lɛ kɛ be ni obaashɛ lɛ ji nibii ni asusu.',   // EN: Distance and arrival time are approximate.
  'trip.gps_active'         => 'GPS miitsu nii',   // EN: GPS active
  'trip.gps_unavailable'    => 'GPS bɛ',   // EN: GPS unavailable
  'trip.approx_minutes'     => 'Ehe miniti {min}',   // EN: About {min} minutes
  'trip.start_trip'         => 'Shishi gbɛ lɛ',   // EN: Start trip
  'trip.started'            => 'Agbɛ lɛ shishi',   // EN: Trip started
  'trip.confirm_arrived'    => 'Shi akɛ ambulans lɛ eshɛ?',   // EN: Confirm that the ambulance has arrived?
  'trip.hospital'           => 'Helatsamɔhe',   // EN: Hospital
  'trip.loading'            => 'Miiba...',   // EN: Loading...
  'trip.progress'           => 'Gbɛ lɛ nɔ yaamɔ',   // EN: Trip progress
  'trip.stage_pending'      => 'Abi saatso',   // EN: Bed requested
  'trip.stage_accepted'     => 'Akpɛlɛ saatso lɛ nɔ',   // EN: Bed accepted
  'trip.stage_in_transit'   => 'Yɛ gbɛ nɔ',   // EN: In transit
  'trip.stage_arrived'      => 'Eshɛ',   // EN: Arrived
  'trip.tick_sent'          => 'Atsu helatsɛ lɛ he saji',   // EN: Patient details sent
  'trip.tick_seen'          => 'Helatsamɔhe lɛ ena nibimɔ lɛ',   // EN: Hospital has seen the request
  'trip.tick_ready'         => 'Helatsamɔhe kuu lɛ ekɛ klalo',   // EN: Hospital team ready
  'trip.mark_arrived'       => 'Tsɔɔ akɛ eshɛ',   // EN: Mark as arrived
  'trip.go_handover'        => 'Ya hamɔ lɛ nɔ',   // EN: Proceed to handover
  'trip.cancel_trip'        => 'Foo gbɛ lɛ mli',   // EN: Cancel trip

  // --- Incoming: accept / reject ---
  'inc.btn_accept'             => 'Kpɛlɛ nɔ',   // EN: Accept
  'inc.btn_reject'             => 'Kpa nɔ',   // EN: Reject
  'inc.reject_reason_label'    => 'Yiŋtoo ni kɛkpaa nɔ',   // EN: Reason for rejecting
  'inc.reject_reason_required' => 'Ofainɛ, tsɔɔ yiŋtoo klɛŋklɛŋ ni okpa nɔ.',   // EN: Please give a reason before rejecting.

    // --- Blood bank page (BLD-01), added Dec 2026 ---
  'blood.title'            => 'La ni yɔɔ La shikatoohe',   // EN: Blood Bank Stock  (DRAFT: speaker to check)
  'blood.eyebrow'          => 'Tsamɔhe la ni yɔɔ',   // EN: Facility Blood Stock  (DRAFT: speaker to check)
  'blood.hospital_id'      => 'Tsamɔhe ID',   // EN: Hospital ID  (DRAFT: speaker to check)
  'blood.hospital_id_ph'   => 'tamɔ 1',   // EN: e.g. 1  (DRAFT: speaker to check)
  'blood.refresh'          => 'Hã ehee',   // EN: Refresh  (DRAFT: speaker to check)
  'blood.updated_at'       => 'Atsake {time}',   // EN: Updated {time}  (DRAFT: speaker to check)
  'blood.summary_label'    => 'La ni yɔɔ shihilɛ kuku',   // EN: Blood stock summary  (DRAFT: speaker to check)
  'blood.total_units'      => 'Yuniti fɛɛ',   // EN: Total Units  (DRAFT: speaker to check)
  'blood.alert_groups'     => 'Efa waa / Efa / Eyɔɔɔ',   // EN: Very low / Low / None  (DRAFT: speaker to check)
  'blood.o_units'          => 'O- kɛ O+ yuniti',   // EN: O- & O+ Units  (DRAFT: speaker to check)
  'blood.unit_label.one'   => 'yuniti',   // EN: unit  (DRAFT: speaker to check)
  'blood.unit_label.other' => 'yuniti',   // EN: units  (DRAFT: speaker to check)
  'blood.status_only'      => 'Shihilɛ pɛ',   // EN: Status only  (DRAFT: speaker to check)
  'blood.decrease'         => 'Hã {type} efa yuniti 1',   // EN: Decrease {type} by 1  (DRAFT: speaker to check)
  'blood.increase'         => 'Hã {type} eyɛ pii yuniti 1',   // EN: Increase {type} by 1  (DRAFT: speaker to check)
  'blood.set_title'        => 'Ŋmaa la yuniti diɛŋtsɛ ni yɔɔ',   // EN: Set Exact Stock Count  (DRAFT: speaker to check)
  'blood.type'             => 'La gbɛ',   // EN: Blood Type  (DRAFT: speaker to check)
  'blood.units_range'      => 'Yuniti (0–999)',   // EN: Units (0–999)  (DRAFT: speaker to check)
  'blood.update'           => 'Tsakemɔ yuniti',   // EN: Update Count  (DRAFT: speaker to check)
  'blood.update_failed'    => 'Anyɛɛɛ la yuniti lɛ tsake.',   // EN: Failed to update blood stock  (DRAFT: speaker to check)
  'blood.units_invalid'    => 'Esa akɛ yuniti lɛ yɛ 0 kɛyashi 999.',   // EN: Units must be a whole number between 0 and 999  (DRAFT: speaker to check)

     // --- Community driver page (driver/index.php), added Dec 2026 ---
  // DRAFT: every line below must be checked by a native Ga speaker. The 112 lines are safety text: check them first.
  'nav.driver'         => 'Kɛ helatsɛ ba',   // EN: Bring a patient
  'drv.title'          => 'Kɛ helatsɛ ba helatsamɔhe',   // EN: Bring a patient to hospital
  'drv.subtitle'       => 'Taomɔ helatsamɔhe ni bɛŋkɛ bo ni saatso yɔɔ, hiɛ nɔ, ni helatsamɔhe lɛ baasaa ehe kɛha bo.',   // EN: Find the nearest hospital with a free bed, hold it, and the hospital gets ready for you.
  'drv.112_title'      => 'Tswaa 112 klɛŋklɛŋ kɛji mɔ lɛ:',   // EN: Call 112 first if the person:
  'drv.112_text'       => 'egbɔmɔ efeee, etee shi, la miije lɛ waa ni eŋmɛɛɛ, loo ekɛ eyitso, ekuɛ loo esɛɛ epiŋ. Helatsamɔ tsɔne kuu lɛ baanyɛ aye abua yɛ gbɛ lɛ nɔ.',   // EN: is not breathing, will not wake up, is bleeding a lot that will not stop, or may have hurt their head, neck or back. An ambulance team can help on the way.
  'drv.where'          => 'Nɛgbɛ oyɔɔ?',   // EN: Where are you?
  'drv.ward'           => 'Mɛɛ helatsamɔ ohiaa?',   // EN: What kind of care?
  'drv.seen'           => 'Mɛni onaa? (kɛji osumɔ)',   // EN: What can you see? (optional)
  'drv.seen_hint'      => 'Hala nɔ ni onaa. Helatsamɔhe lɛ baana enɛ dani oshɛ. Ehiaaa ni ole helatsamɔ wiemɔi.',   // EN: Tick what you can see. The hospital gets this before you arrive. You do not need to know medical words.
  'drv.find'           => 'Taomɔ helatsamɔhe',   // EN: Find a hospital
  'drv.active_trip'    => 'Okɛ helatsɛ miiya helatsamɔhe momo.',   // EN: You are already taking a patient to hospital.
  'drv.back_to_trip'   => 'Ku osɛɛ kɛya ogbɛ lɛ nɔ',   // EN: Back to your trip
  'drv.arrived_ok'     => 'Oyiwaladɔŋŋ. Helatsamɔhe lɛ le akɛ oshɛ.',   // EN: Thank you. The hospital knows you have arrived.
  'drv.unit'           => 'Maŋ lɛ kar kudɔlɔ: {name} ({phone})',   // EN: Community driver: {name} ({phone})
  'drv.nothing_ticked' => 'Kar kudɔlɔ lɛ halaaa nɔ ko',   // EN: Driver did not tick anything
  'drv.no_handover'    => 'Helatsamɔ saji ko bɛ (jeee helatsamɔ tsɔne)',   // EN: No medical handover (not an ambulance)
  'seen.bleeding'      => 'La miije',   // EN: Bleeding
  'seen.labour'        => 'Miifɔ',   // EN: In labour
  'seen.breathing'     => 'Egbɔmɔ waa',   // EN: Hard to breathe
  'seen.accident'      => 'Gbɛ nɔ oshara',   // EN: Road accident
  'seen.child'         => 'Gbekɛ',   // EN: A child
  'seen.fever'         => 'Ehe miila waa (atridii)',   // EN: Very hot (fever)
  'seen.pain'          => 'Ehe miipiŋ lɛ waa',   // EN: In a lot of pain
  'seen.very_weak'     => 'Ehe ejeee hewalɛ kwraa',   // EN: Very weak

    // --- Dispatcher: Calls page (dispatch/index.php), added Dec 2026 ---
  // DRAFT: every line below must be checked by a native Ga speaker. Check the dsp.note_112 line first.
  'nav.dispatch'            => 'Tswaai',   // EN: Calls
  'dsp.title'               => 'Tswaai',   // EN: Calls
  'dsp.subtitle'            => 'Yelikɛbuamɔ tswaai kɛ oshara he amaniɛbɔi fɛɛ ni yɔɔ Ghana. Tswaa ni klɛŋklɛŋ lɛ yɔɔ yiteŋ, koni mɔ ko akaamɛ be kplaŋŋ.',   // EN: Every Get help call and accident report in Ghana. The oldest call is at the top, so nobody waits too long.
  'dsp.loading'             => 'Ekɛ tswaai lɛ miiba…',   // EN: Loading calls…
  'dsp.updated'             => 'Atsake {time}',   // EN: Updated {time}
  'dsp.load_err'            => 'Wɔnyɛɛɛ wɔkɛ tswaai lɛ aba. Wɔmiika ekoŋŋ…',   // EN: Could not load the calls. Trying again…
  'dsp.logged_out'          => 'Ojeɔ mli. Tee krataa lɛ ekoŋŋ ni oyaa mli ekoŋŋ.',   // EN: You were logged out. Reload the page to log in again.
  'dsp.waiting'             => 'Tswaai ni miimɛ ({n})',   // EN: Open calls ({n})
  'dsp.none'                => 'Tswaa ko bɛ bianɛ. Tswaai hee baaba biɛ diɛŋtsɛ.',   // EN: No open calls right now. New calls appear here by themselves.
  'dsp.type.get_help'       => 'Na yelikɛbuamɔ',   // EN: Get help
  'dsp.type.bystander'      => 'Oshara he amaniɛbɔ',   // EN: Accident report
  'dsp.type.major'          => 'Oshara wulu',   // EN: Major incident
  'dsp.status.open'         => 'Miimɛ',   // EN: Waiting
  'dsp.status.assigned'     => 'Atsu kuu',   // EN: Crew sent
  'dsp.just_now'            => 'Bianɛ nɔŋŋ',   // EN: Just now
  'dsp.min_ago'             => 'miniti {n} ni eho',   // EN: {n} min ago
  'dsp.hours_ago'           => 'ŋmɛlɛtswai {n} kɛ miniti {m} ni eho',   // EN: {n} h {m} min ago
  'dsp.days_ago'            => 'gbii {n} ni eho',   // EN: {n} days ago
  'dsp.late'                => 'Emɛ fe miniti {n}. Ofainɛ, fee nɔ ko yɛ tswaa nɛɛ he bianɛ.',   // EN: Waiting more than {n} minutes. Please act on this call now.
  'dsp.where'               => 'Nɛgbɛ',   // EN: Where
  'dsp.near'                => 'Ebɛŋkɛ {place} ({km} km)',   // EN: Near {place} ({km} km)
  'dsp.map'                 => 'Gbele yɛ map nɔ',   // EN: Open in map
  'dsp.caller'              => 'Mɔ ni tswa',   // EN: Caller
  'dsp.unknown_caller'      => 'Eyaaa mli, no hewɔ lɛ gbɛi loo fon nɔmba ko bɛ',   // EN: Not logged in, so no name or phone number
  'dsp.reports'             => 'Mɛi {n} bɔ amaniɛ yɛ he',   // EN: {n} people reported this
  'dsp.reported'            => 'Nɔ ni amɛkɛɛ',   // EN: They said
  'dsp.hurt'                => 'Mɛi ni pila: {n}',   // EN: People hurt: {n}
  'dsp.awake'               => 'Ehiɛ kã',   // EN: Awake
  'dsp.bleeding'            => 'La miije',   // EN: Bleeding
  'dsp.yes'                 => 'Hɛɛ',   // EN: Yes
  'dsp.no'                  => 'Dabi',   // EN: No
  'dsp.close'               => 'Ŋmɛ tswaa lɛ naa',   // EN: Close call
  'dsp.reason_label'        => 'Mɛni hewɔ omiiŋmɛ tswaa nɛɛ naa?',   // EN: Why are you closing this call?
  'dsp.reason_pick'         => 'Hala yiŋtoo ko',   // EN: Choose a reason
  'dsp.reason.false_alarm'  => 'Jeee anɔkwale (amiaa yɛ tɔmɔ mli)',   // EN: False alarm (pressed by mistake)
  'dsp.reason.duplicate'    => 'Oshara kome too ni yɔɔ tswaa kroko mli',   // EN: Same emergency as another call
  'dsp.reason.nobody_there' => 'Mɔ ko bɛ jɛmɛ, ni mɔ ni tswa lɛ hereee nɔ',   // EN: Nobody there, and the caller does not answer
  'dsp.reason.other_way'    => 'Amɛtsɔ gbɛ kroko nɔ amɛya helatsamɔhe',   // EN: They got to hospital another way
  'dsp.reason.passed_112'   => 'Akɛha 112 (National Ambulance)',   // EN: Passed to 112 (National Ambulance)
  'dsp.reason.done'         => 'Agbe naa',   // EN: Done
  'dsp.close_confirm'       => 'Ŋmɛ tswaa {ref} naa? Ebaajɛ tswaai ni miimɛ lɛ ateŋ.',   // EN: Close call {ref}? It leaves the open list.
  'dsp.closed_ok'           => 'Aŋmɛ tswaa {ref} naa.',   // EN: Call {ref} closed.
  'dsp.closed_title'        => 'Tswaai ni aŋmɛ naa ŋmɛnɛ ({n})',   // EN: Closed today ({n})
  'dsp.closed_none'         => 'Aŋmɛɛɛ tswaa ko naa ŋmɛnɛ.',   // EN: No calls closed today.
  'dsp.note_112'            => 'BedLink damɔɔɔ 112 najiaŋ. Kɛji tswaa ko tamɔ wala oshara lɛ, hiɛ nɔ akɛ 112 le he.',   // EN: BedLink does not replace 112. If a call sounds life-threatening, make sure 112 knows about it.
  'dsp.err.reason'          => 'Hala yiŋtoo ko klɛŋklɛŋ.',   // EN: Choose a reason first.
  'dsp.err.gone'            => 'Aŋmɛ tswaa nɛɛ naa momo.',   // EN: This call was already closed.

    // --- Dispatcher: sending a crew, calls on the crew and driver pages (parts 4B and 4C), added Dec 2026 ---
  // DRAFT: every line below must be checked by a native Ga speaker.
  'dsp.status.accepted'       => 'Kuu lɛ miiba',   // EN: Crew on the way
  'dsp.late_noanswer'         => '{crew} hereee nɔ miniti {n}. Tsu kuu kroko.',   // EN: {crew} has not answered for {n} minutes. Send another crew.
  'dsp.crew'                  => 'Kuu',   // EN: Crew
  'dsp.crew_accepted'         => 'Amɛkpɛlɛ nɔ, amɛmiiba',   // EN: Accepted, on the way
  'dsp.crew_waiting'          => 'Miimɛ hetoo (atsu: {time})',   // EN: Waiting for an answer (sent: {time})
  'dsp.send_label'            => 'Kuui ni amɛbɛ nitsumɔ',   // EN: Free crews
  'dsp.send_other'            => 'Loo tsu',   // EN: Or send
  'dsp.no_crews'              => 'Kuu ko bɛ bianɛ. Kuu loo kar kudɔlɔ baajie ehe kpo biɛ kɛ amɛ BedLink krataa lɛ gbele ni amɛyɔɔɔ gbɛ nɔ.',   // EN: No free crews right now. A crew or driver shows here while their BedLink page is open and they are not on a trip.
  'dsp.crew_km'               => '{km} km jɛmɛ',   // EN: {km} km away
  'dsp.crew_seen'             => 'ana: {time}',   // EN: last seen: {time}
  'dsp.send'                  => 'Tsu',   // EN: Send
  'dsp.send_confirm'          => 'Tsu {crew} kɛya tswaa {ref} lɛ?',   // EN: Send {crew} to call {ref}?
  'dsp.sent_ok'               => 'Atsu tswaa {ref} aha {crew}.',   // EN: Call {ref} sent to {crew}.
  'dsp.declined_by'           => '{crew} kɛɛ dabi',   // EN: {crew} said no
  'dsp.err.taken'             => 'Kuu ko ekpɛlɛ tswaa nɛɛ nɔ momo.',   // EN: A crew has already accepted this call.
  'dsp.err.crew_busy'         => 'Kuu lɛ bɛ shi dɔŋŋ. Hala kroko.',   // EN: That crew is not free any more. Choose another one.
  'call.new'                  => 'Tswaa hee kɛjɛ dispatchalɔ lɛ ŋɔɔ',   // EN: New call from the dispatcher
  'call.yours'                => 'Otswaa',   // EN: Your call
  'call.accept'               => 'Kpɛlɛ tswaa lɛ nɔ',   // EN: Accept call
  'call.decline'              => 'Kpoo',   // EN: Decline
  'call.decline_confirm'      => 'Kpoo tswaa {ref}? Dispatchalɔ lɛ baatsu kuu kroko.',   // EN: Decline call {ref}? The dispatcher will send another crew.
  'call.next'                 => 'Yaa mɔ lɛ ŋɔɔ. Kɛ ekɛ bo yɔɔ lɛ, taomɔ helatsamɔhe yɛ shishi.',   // EN: Go to the person. When they are with you, find a hospital below.
  'call.cant_go'              => 'Minyɛŋ maya dɔŋŋ',   // EN: I can't go after all
  'call.cant_go_confirm'      => 'Kɛ tswaa {ref} aku asɛɛ aha dispatchalɔ lɛ? Ebaatsu kuu kroko.',   // EN: Give call {ref} back to the dispatcher? They will send another crew.
  'call.accepted_ok'          => 'Okpɛlɛ tswaa {ref} nɔ. Dispatchalɔ lɛ naa akɛ omiiba.',   // EN: You accepted call {ref}. The dispatcher can see you are on the way.
  'call.declined_ok'          => 'Tswaa {ref} eku esɛɛ eya dispatchalɔ lɛ ŋɔɔ.',   // EN: Call {ref} went back to the dispatcher.
  'call.err.gone'             => 'Tswaa nɛɛ jeee obo dɔŋŋ. Ekolɛ dispatchalɔ lɛ eŋmɛ naa loo etsu kuu kroko.',   // EN: This call is no longer yours. The dispatcher may have closed it or sent another crew.
  'dsp.status.trip'           => 'Amɛkɛ helatsɛ lɛ miiya helatsamɔhe',   // EN: Taking patient to hospital
  'dsp.trip_to'               => 'Amɛkɛ helatsɛ lɛ miiya {hospital}',   // EN: Taking the patient to {hospital}
  'dsp.driver_kind'           => 'Maŋ lɛ kar kudɔlɔ, helatsamɔ nibii bɛ',   // EN: Community driver, no medical kit
  'dsp.reason.arrived'        => 'Helatsɛ lɛ eshɛ helatsamɔhe',   // EN: Patient reached hospital
  'dsp.reason.crew_not_there' => 'Kuu lɛ naaa mɔ ko yɛ jɛmɛ',   // EN: Crew found nobody there
  'call.not_there'            => 'Mɔ ko bɛ jɛmɛ',   // EN: Nobody there
  'call.not_there_confirm'    => 'Ŋmɛ tswaa {ref} naa? Fee enɛ pɛ kɛ oshɛ jɛmɛ, otswa mɔ ni tswa lɛ, ni onaaa mɔ ko.',   // EN: Close call {ref}? Only do this if you are at the place, you called the caller, and you found nobody.
  'call.not_there_ok'         => 'Aŋmɛ tswaa {ref} naa: mɔ ko bɛ jɛmɛ.',   // EN: Call {ref} closed: nobody there.

    // --- Regional coordinator: board (coordinator/index.php, part 5A), added Dec 2026 ---
  // DRAFT: every line below must be checked by a native Ga speaker. "Divert", "surge" and "Newborn ICU" stay in English on purpose (staff words).
  'nav.coord_board'          => 'Kpokpaa',   // EN: Region
  'ward.nicu'                => 'Newborn ICU',   // EN: Newborn ICU
  'crd.title'                => 'Helatsamɔhei ni yɔɔ okpokpaa lɛ nɔ',   // EN: Hospitals in your region
  'crd.subtitle'             => 'Saatsei ni yɔɔ shi, Divert kɛ ambulans ni miiba, kɛha helatsamɔhe fɛɛ ni yɔɔ okpokpaa lɛ nɔ. Helatsamɔhei ni ahiaa akwɛ amɛ lɛ yɔɔ yiteŋ.',   // EN: Free beds, Divert and ambulances on the way, for every hospital in your region. Hospitals that need attention are at the top.
  'crd.loading'              => 'Ekɛ miiba…',   // EN: Loading…
  'crd.load_err'             => 'Wɔnyɛɛɛ wɔkɛ kpokpaa lɛ aba. Wɔmiika ekoŋŋ…',   // EN: Could not load the region. Trying again…
  'crd.region'               => '{region} Kpokpaa',   // EN: {region} Region
  'crd.totals_title'         => 'Saatsei ni yɔɔ shi yɛ kpokpaa lɛ nɔ',   // EN: Free beds in the region
  'crd.free_of'              => 'yɔɔ shi yɛ {total} mli',   // EN: free of {total}
  'crd.count_hospitals'      => 'Helatsamɔhei: {n}',   // EN: Hospitals: {n}
  'crd.count_divert'         => 'Yɔɔ Divert nɔ: {n}',   // EN: On Divert: {n}
  'crd.count_stale'          => 'Atsakeee ŋmɛlɛtswai 2: {n}',   // EN: Not updated for 2 hours: {n}
  'crd.count_on_way'         => 'Miiba: {n}',   // EN: On the way: {n}
  'crd.hospitals_title'      => 'Helatsamɔhei',   // EN: Hospitals
  'crd.none'                 => 'Helatsamɔhe ko ni akpɛlɛ nɔ bɛ kpokpaa nɛɛ nɔ kɛbashi bianɛ.',   // EN: No approved hospitals in this region yet.
  'crd.problem.divert'       => 'Yɔɔ Divert nɔ',   // EN: On Divert
  'crd.problem.no_emergency' => 'Oshra saatso ko bɛ',   // EN: No free Emergency bed
  'crd.problem.stale'        => 'Ekolɛ saatsei ahe saji lɛ eye be',   // EN: Bed information may be old
  'crd.divert_until'         => '(kɛyashi {time})',   // EN: (until {time})
  'crd.surge'                => '+{n} surge',   // EN: +{n} surge
  'crd.no_wards'             => 'Aŋmɛɛɛ ward ko shi kɛbashi bianɛ',   // EN: No wards set up yet
  'crd.updated'              => 'Saatsei ahe saji: {time}',   // EN: Beds updated: {time}
  'crd.never'                => 'kɔkɔɔkɔ',   // EN: never
  'crd.on_way'               => 'Miiba: {n}',   // EN: {n} on the way

    // --- Regional coordinator: alerts and other regions (part 5B), added Dec 2026 ---
  // DRAFT: every line below must be checked by a native Ga speaker. "handover" stays in English on purpose (staff word).
  'crd.title_other'              => 'Helatsamɔhei ni yɔɔ kpokpaa nɛɛ nɔ',   // EN: Hospitals in this region
  'crd.view_region'              => 'Kwɛ kpokpaa',   // EN: View region
  'crd.your_region'              => '{region} (okpokpaa)',   // EN: {region} (your region)
  'crd.view_only'                => 'Okwɛɔ {region}, ni jeee okpokpaa. Obaanyɛ okwɛ, shi ekɔkɔbɔi yaa ekoordinatɔ diɛŋtsɛ ŋɔɔ.',   // EN: You are viewing {region}, which is not your region. You can look, but its alerts go to its own coordinator.
  'crd.err.no_region'            => 'Kpokpaa ko bɛ akawnt nɛɛ he. Bi system admin ni ekɛ ko awo mli.',   // EN: This coordinator account has no region yet. Ask a system admin to set one.
  'crd.alerts_title'             => 'Kɔkɔbɔi ({n} hee)',   // EN: Alerts ({n} new)
  'crd.alerts_none'              => 'Kɔkɔbɔ ko bɛ. Amɛbaa biɛ kɛ kuu ko naaa helatsamɔhe ko, loo helatsamɔhe ko hereee handover nɔ.',   // EN: No alerts. They appear here when a crew finds no hospital, or a hospital does not answer a handover.
  'crd.seen'                     => 'Mina',   // EN: Seen
  'crd.seen_all'                 => 'Ŋma fɛɛ akɛ mina',   // EN: Mark all as seen
  'crd.alert.unmatched'          => 'Kuu ko naaa helatsamɔhe ko yɛ 50 km mli',   // EN: A crew found no hospital within 50 km
  'crd.alert.handover_unclaimed' => 'Ahereee handover nɔ miniti 5',   // EN: Handover not answered for 5 minutes
  'crd.alert.ward'               => 'Nɔ ni ahiaa: {ward}',   // EN: Needed: {ward}
  'crd.alert.call_hospital'      => 'Tswaa helatsamɔhe lɛ: {phone}',   // EN: Call the hospital: {phone}
  'crd.alert.crew'               => 'Kuu: {crew}',   // EN: Crew: {crew}

    // --- NBS officer: national blood board (nbs/index.php, part 6A), added Jan 2027 ---
  // DRAFT: every line below must be checked by a native Ga speaker. "National Blood Service" stays in English on purpose (a name).
  'nav.nbs_board'      => 'La ni yɔɔ',   // EN: Blood stock
  'nbs.kicker'         => 'National Blood Service',   // EN: National Blood Service
  'nbs.title'          => 'La ni yɔɔ Ghana fɛɛ',   // EN: Blood stock across Ghana
  'nbs.subtitle'       => 'La srɔtoi fɛɛ ayibɔ yɛ helatsamɔhe la shikatoohe fɛɛ. Shikatoohei ni la ko eta yɛ mli, ni eshɛ ni akɛto lɛ nɔ, loo atsakeee gbi kome lɛ yɔɔ yiteŋ.',   // EN: Units of each blood type at every hospital blood bank. Blood banks that are out, at their safety reserve, or not updated for a day are at the top.
  'nbs.load_err'       => 'Wɔnyɛɛɛ wɔkɛ la he saji lɛ aba. Wɔmiika ekoŋŋ…',   // EN: Could not load the blood stock. Trying again…
  'nbs.all_ghana'      => 'Ghana fɛɛ',   // EN: All of Ghana
  'nbs.totals_title'   => 'La ni abaanyɛ akɛtsu nii, yɛ la srɔtoi anaa',   // EN: Usable units by blood type
  'nbs.units_total'    => '{n} yɔɔ',   // EN: {n} in stock
  'nbs.banks_out'      => 'Eta yɛ: {n}',   // EN: Out at: {n}
  'nbs.note_usable'    => 'Ni abaanyɛ akɛtsu nii lɛ ji nɔ ni fe la shikatoohe fɛɛ ni akɛto lɛ. Atoɔ ni akɛto lɛ kɛha oshara yɛ helatsamɔhe lɛ.',   // EN: Usable means above each blood bank's safety reserve. The reserve is kept back for emergencies at that hospital.
  'nbs.count_banks'    => 'La shikatoohei: {n}',   // EN: Blood banks: {n}
  'nbs.count_problems' => 'Ahiaa akwɛ: {n}',   // EN: Need attention: {n}
  'nbs.count_stale'    => 'Atsakeee gbi kome: {n}',   // EN: Not updated for a day: {n}
  'nbs.banks_title'    => 'La shikatoohei',   // EN: Blood banks
  'nbs.none'           => 'La shikatoohe ko bɛ biɛ kɛbashi bianɛ.',   // EN: No blood banks in this area yet.
  'nbs.flag.out'       => '{types} eta',   // EN: Out of {types}
  'nbs.flag.critical'  => 'Eshɛ ni akɛto: {types}',   // EN: At reserve: {types}
  'nbs.flag.stale'     => 'Ekolɛ nɔmbai lɛ eye be',   // EN: Numbers may be old
  'nbs.reserve'        => 'ni akɛto {n}',   // EN: reserve {n}
  'nbs.updated'        => 'La he saji: {time}',   // EN: Stock updated: {time}

    // --- Blood requests: blood bank asks NBS for blood (part 6B), added Jan 2027 ---
  // DRAFT: every line below must be checked by a native Ga speaker. "NBS", "National Blood Service" (names) and "hospital admin" stay in English on purpose.
  'breq.title'              => 'Bi NBS la',   // EN: Ask NBS for blood
  'breq.subtitle'           => 'Olà miita? Bi National Blood Service ni amɛha bo ekomɛi. Kɛ la lɛ shɛ lɛ, nyɛ Eshɛ wɔ, ni wɔkɛbaafata olà ni yɔɔ lɛ he.',   // EN: Running low? Ask the National Blood Service for more. When the blood arrives, press Received and it is added to your stock.
  'breq.type'               => 'La srɔto',   // EN: Blood type
  'breq.units'              => 'Yuniti (1 kɛyashi {max})',   // EN: Units (1 to {max})
  'breq.urgency'            => 'Ohiaa lɛ oya tɛŋŋ?',   // EN: How soon?
  'breq.urgent'             => 'Oya',   // EN: Urgent
  'breq.routine'            => 'Ehiaaa oya',   // EN: Routine
  'breq.note'               => 'Sane ha NBS (kɛ osumɔ)',   // EN: Note for NBS (optional)
  'breq.note_hint'          => 'Taakɛ: hela mɛi enyɔ miimɛ operashi',   // EN: For example: two patients waiting for surgery
  'breq.submit'             => 'Ma sanebimɔ lɛ oya NBS',   // EN: Send request to NBS
  'breq.yours'              => 'Osanebimɔi',   // EN: Your requests
  'breq.none'               => 'Sanebimɔ ko bɛ kɛbashi bianɛ.',   // EN: No requests yet.
  'breq.n_units'            => 'Yuniti {n}',   // EN: {n} units
  'breq.status.open'        => 'Miimɛ NBS',   // EN: Waiting for NBS
  'breq.status.sending'     => 'NBS miiha yuniti {n}. Kɛ eshɛ lɛ, nyɛ Eshɛ wɔ.',   // EN: NBS is sending {n} units. Press Received when they arrive.
  'breq.status.received'    => 'Eshɛ wɔ: yuniti {n}',   // EN: Received {n} units
  'breq.status.cancelled'   => 'Afoo mli',   // EN: Cancelled
  'breq.status.declined'    => 'NBS nyɛɛɛ ama: {reason}',   // EN: NBS could not send: {reason}
  'breq.received'           => 'Eshɛ wɔ',   // EN: Received
  'breq.received_confirm'   => 'Okɛ {type} yuniti {n} baafata olà he? Nyɛ enɛ pɛ kɛ la lɛ yɔɔ ofridge lɛ mli.',   // EN: Add {n} units of {type} to your stock? Only press this when the blood is in your fridge.
  'breq.cancel_confirm'     => 'Ofoo {type} sanebimɔ lɛ mli?',   // EN: Cancel your request for {type}?
  'breq.ok.create'          => 'Ama sanebimɔ lɛ eya NBS: {type} yuniti {units}.',   // EN: Request sent to NBS: {units} units of {type}.
  'breq.ok.cancel'          => 'Afoo {type} sanebimɔ lɛ mli.',   // EN: Request for {type} cancelled.
  'breq.ok.received'        => 'Akɛ {type} yuniti {units} efata he. Bianɛ oyɛ {stock}.',   // EN: {units} units of {type} added. You now have {stock}.
  'breq.ok.send'            => 'Aŋma akɛ emiiba: {type} yuniti {units}.',   // EN: Marked as sending: {units} units of {type}.
  'breq.ok.decline'         => 'Akɛɛ dabi yɛ {type} sanebimɔ lɛ he.',   // EN: Request for {type} declined.
  'breq.err.type'           => 'Hala la srɔto ko.',   // EN: Choose a blood type.
  'breq.err.units'          => 'Esa akɛ yuniti lɛ aye 1 kɛyashi 50.',   // EN: Units must be between 1 and 50.
  'breq.err.urgency'        => 'Hala Oya loo Ehiaaa oya.',   // EN: Choose urgent or routine.
  'breq.err.note'           => 'Sane lɛ ekwɔ tsɔ (niŋmaa 200 pɛ).',   // EN: The note is too long (200 letters at most).
  'breq.err.reason'         => 'Kɛɛ nɔ hewɔ ni onyɛŋ oma.',   // EN: Say why you cannot send it.
  'breq.err.duplicate'      => 'Oyɛ sanebimɔ ko momo yɛ la srɔto nɛɛ he. Mɛ, loo ofoo mli klɛŋklɛŋ.',   // EN: You already have a request for this blood type. Wait for it, or cancel it first.
  'breq.err.gone'           => 'Wɔnaaa sanebimɔ nɛɛ.',   // EN: This request was not found.
  'breq.err.changed'        => 'Sanebimɔ nɛɛ etsake bianɛ nɔŋŋ. Wɔha list lɛ etsake.',   // EN: This request just changed. The list has been refreshed.
  'breq.err.no_hospital'    => 'La shikatoohe account nɛɛ bɛ helatsamɔhe. Bi ohospital admin.',   // EN: This blood bank account has no hospital. Ask your hospital admin.
  'breq.err.load'           => 'Nɔ ko ejeee jogbaŋŋ. Ofainɛ, ka ekoŋŋ.',   // EN: Something went wrong. Please try again.
  'nbs.req_title'           => 'La sanebimɔi ({n} miimɛ)',   // EN: Blood requests ({n} waiting)
  'nbs.req_none'            => 'Sanebimɔ ko bɛ. La shikatoohei biɔ yɛ biɛ be ni amɛlà miita.',   // EN: No requests. Blood banks ask here when they run low.
  'nbs.req_has'             => 'Eyɛ {type} {n} bianɛ',   // EN: Has {n} of {type} now
  'nbs.req_send_units'      => 'Yuniti ni oaama',   // EN: Units to send
  'nbs.req_send'            => 'Wɔmiiha',   // EN: Sending
  'nbs.req_send_confirm'    => 'Oŋma akɛ {type} yuniti {n} miiya {hospital}?',   // EN: Mark {n} units of {type} as on the way to {hospital}?
  'nbs.req_sent'            => 'Wɔmiiha yuniti {n}, wɔmiimɛ helatsamɔhe lɛ ni amɛkɛɛ eshɛ',   // EN: Sending {n} units, waiting for the hospital to confirm
  'nbs.req_decline'         => 'Dabi',   // EN: Decline
  'nbs.req_why'             => 'Mɛni hewɔ?',   // EN: Why?
  'nbs.req_why_hint'        => 'Taakɛ: O- bɛ yɛ biɛ',   // EN: For example: no O- in stock nearby

  ];

return array_filter($words, fn($w) => $w !== '');   // skip the ones not translated yet
