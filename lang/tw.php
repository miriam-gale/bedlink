<?php
// lang/tw.php — Twi (Akan). Public words only (Mimi's section + wards/services).
// Any key missing here falls back to English automatically (see lang/js.php and i18n.php).
// Staff/ambulance words (triage, vitals, treatments...) stay in English on purpose: clinical safety.
// DRAFT: every line must be checked by a native Twi speaker before release. Remove "// CHECK" once confirmed.
return [

  'ui.yes' => 'Yiw', 
'ui.cancel' => 'Twa mu',  
'ui.back' => 'Akyi', 
'ui.close' => 'Kɔto mu',  
'ui.call' => 'Frɛ', 
'ui.directions' => 'Akwankyerɛ', 
'ui.offline' => 'Wo nni intanɛt so. Nsɛm a etwa to a wɔakora so a wɔrekyerɛ.', 
'err.server' => 'Biribi ankɔ yiye. Mesrɛ wo, sɔ hwɛ bio.', 
'err.offline' => 'Intanɛt nkitahodi biara nni hɔ.', 
'nav.language' => 'Kasa', 
'nav.login' => 'Kɔ mu', 
'nav.logout' => 'Fi mu',  
'nav.find_bed' => 'Hwehwɛ mpa', 
'theme.toggle' => 'Sesa esum tebea',  
'nav.menu' => 'Menu titiriw', 
'nav.search' => 'Hwehwɛ mpa',  
'nav.ambulance' => 'Ambulance',  
'nav.bedboard' => 'Mpa so kyerɛwpon',  
'nav.incoming' => 'Ɛreba', 
'nav.theme' => 'Sesa hann anaa esum tebea', 
'nav.bloodbank' => 'Mogya Bank',   // EN: Blood bank

'conf.live' => 'Ntena ase', 
'conf.recent' => 'Nnansa yi ara',  
'conf.uncertain' => 'Ɛnyɛ yiye · frɛ di kan',  

'pub.search.title' => 'Hwehwɛ mpa a ɛda hɔ a ɛbɛn wo', 
'pub.search.nhis_only'=> 'Aban & NHIS nko ara', 
'pub.search.none' => 'Wɔanhu mpa a ɛda hɔ wɔ baabi a ɛbɛn hɔ. Sɔ ward foforo hwɛ anaa frɛ 112.', 
'pub.card.free.one' => '{n} mpa a ɛda hɔ', 
'pub.card.free.other' => '{n} mpa a ɛda hɔ', 
'pub.card.updated' => 'Wɔayɛ no foforo {time} simma a atwam ni', 

'pub.search.gps_wait' => 'Worehwehwɛ baabi a wowɔ...', 
'pub.search.gps_ok' => 'Wɔrekyerɛ ayaresabea ahorow a ɛbɛn wo',  
'pub.search.gps_fail' => 'Yɛantumi anhu wo beae. Type wo kurom:',  
'pub.search.gps_town' => 'Wɔrekyerɛ ayaresabea ahorow a ɛbɛn {town}',  
'pub.search.town' => 'Wo kurom', 
'pub.search.ward' => 'Ɔhwɛ bɛn?', 
'pub.search.service' => 'Ɛsɛ sɛ wonya',  
'pub.search.any' => 'Biribiara', 
'pub.search.nhis' => 'Aban ne NHIS ayaresabea nkutoo',  
'pub.card.dist' => '{km} km · bɛyɛ {min} min', 
'pub.card.soon' => '{n} betumi ada hɔ wɔ nnɔnhwerew 2 ntam', 

'help.button' => 'Nya mmoa seesei',  
'help.hold' => 'Kura mu sikani 3',  

'help.holding' => 'Kɔ so kura mu…',
'help.too_early' => 'Woagyae ntɛm dodo. Kura mu sikani 3.',
'help.sending' => 'Resoma wo beae…',
'help.sent' => 'Wɔasoma mmoa adesrɛ no.',
'help.texted.one' => 'Wɔde nkrataa akɔma wo ɔfrɛfo 1.',
'help.texted.other' => 'Wɔde nkrataa akɔma wo ɔfrɛfo {n}.',
'help.no_gps' => 'Yɛantumi anhu wo beae. Yɛsrɛ wo, frɛ 112.',
'help.outside' => 'Wo beae te sɛ nea ɛnyɛ Ghana mu. Yɛsrɛ wo, frɛ 112.',
'help.too_many' => 'Wosrɛɛ mmoa mpɛn pii dodo. Yɛsrɛ wo, frɛ 112.',
'help.fail' => 'Yɛantumi ansoma adesrɛ no. Yɛsrɛ wo, frɛ 112.',
'help.call112' => 'Frɛ 112 seesei',

'ward.general' => 'General ward', 

'footer.tagline' => 'Nnipa a wɔde bɛka ɔhwɛ a ɛwɔ hɔ ho, ntɛmntɛm.', 
'footer.sub' => 'Wɔreboa ɔhwɛ nhyehyɛe a ɛwɔ Ghana nyinaa.', 
'footer.call' => 'Frɛ', 
'footer.emergency' => 'Mmoa a egye ntɛmpɛ', 
'footer.explore' => 'Hwehwɛ BedLink', 
'footer.find_desc' => 'Hwehwɛ ɔhwɛ a ɛwɔ hɔ', 

'err.403.title' => 'Worentumi mmue krataafa yi', 
'err.403.text' => 'Kratafa yi yɛ ma ɔdefo soronko bi. Sɛ wususuw sɛ eyi yɛ mfomso a, kɔ wo ayaresabea admin nkyɛn.', 
'err.403.home' => 'Kɔ Hwehwɛ mpa', 
'err.403.login' => 'Fa akontaabu foforo kɔ mu', 


// === P2: Jeff — ambulance ne adwumayɛfo === 
// --- Ambulance fie (AMB-01) --- . 
'amb.ward' => 'Ward hia', 
'amb.needs' => 'Ahiade',  
'amb.blood' => 'Mogya ho hia',  
'amb.blood_type' => 'Mogya su',  
'amb.units' => 'Mogya akuw', 
'amb.town' => 'Kurow anaa agyiraehyɛde',  
'amb.need_location' => 'Yɛhia wo beaeɛ na yɛahwehwɛ ayaresabea.', 
'amb.gps_wait' => 'Worehwehwɛ wo beae...', 
'amb.gps_ok' => 'GPS ± {m} m', 
'amb.gps_fail' => 'GPS biara nni hɔ. Type wo kurom anaa asase agyiraehyɛde bi:', 
'amb.gps_town' => 'Wɔde {town} redi dwuma',  
'amb.choose_town' => 'Paw wo kurom anaa wo agyiraehyɛde', 
'amb.title' => 'Hwehwɛ ayaresabea a eye sen biara', 
'amb.subtitle' => 'Paw nea wo ɔyarefo hia', 
'amb.find' => 'Hwehwɛ ayaresabea a eye sen biara', 
'amb.hero_alt' => 'Bedlink ambulance a egye ntɛmpɛ',  
'amb.units_less' => 'Twe mogya units so', 
'amb.units_more' => 'Ma mogya units nkɔ soro',  

'ward.emergency' => 'Ntɛmpɛ', 
'ward.maternity' => 'Awoɔ', 
'ward.icu' => 'ICU', 
'ward.children' => "Mmofra deɛ", 

'svc.ct_scan' => 'CT scan',  
'svc.trauma_surgery' => 'Apirakuru ho oprehyɛn',  
'svc.theatre' => 'Oprehyɛn dan', 
'svc.icu' => 'ICU', 

// --- Nsɛsoɔ + Si so dua sɛ kura (AMB-02) --- . 
'amb.results_title' => 'Ayaresabea ahorow a eye sen biara ma wo', 
'amb.eta' => '{min} min akyirikyiri', 
'amb.beds.one' => 'mpa 1 a ɛda hɔ', 
'amb.beds.other' => '{n} mpa a ɛda hɔ', 
'amb.updated' => 'wɔayɛ no foforo {min} simma a atwam ni', 
'amb.hold' => 'Kura mpa & kɔkɔbɔ ayaresabea', 
'amb.confirm_hold' => 'Si so dua sɛ wobɛkura mu', 
'amb.blood_hold' => 'Asan nso kura {units} units a ɛyɛ {type} mogya',  
'amb.no_match' => 'Nhyia biara nni {km} km.', 
'amb.no_blood' => 'Mogya biara nhia', 
'amb.no_blood_nearby' => 'Mogya biara nni hɔ a ɛte saa wɔ baabi a ɛbɛn hɔ.', 
'amb.widen' => 'Trɛw hwehwɛ mu', 
'amb.coordinator_told'=> 'Wɔaka akyerɛ ɔmantam ntamgyinafo no.', 

// --- Nneɛma a wɔde ma (AMB-03) --- .
'ho.triage' => 'Triage', 
'ho.not_measured' => 'Wɔnsusuu biribiara de besi nnɛ', 
'ho.treatment' => 'Ayaresa a wɔde ama',  
'ho.notes' => 'Nsɛm a wɔakyerɛw', 
'ho.no_names' => 'Ayaresa nsɛm nkutoo. Mma nkyerɛw edin anaa ID nɔma da.', 
'ho.send' => 'Fa kɔ ayaresabea', 
'ho.skip' => 'Twaw nsa a wɔde ma',  
'ho.need_triage' => 'Di kan paw triage kɔla.', 
'ho.need_treatment' => 'Paw ayaresa, anaa "Biribiara nni hɔ".', 

'triage.red' => 'Red',       // kept in English for clinical safety
'triage.yellow' => 'Yellow', // kept in English for clinical safety
'triage.green' => 'Green',   // kept in English for clinical safety
'triage.none' => 'Wɔnnyɛ triage', 

// Vitals and treatments stay in English on purpose (clinical safety), same as Ga.
'vital.pulse' => 'Pulse',
'vital.bp_sys' => 'BP top',
'vital.bp_dia' => 'BP bottom',
'vital.spo2' => 'SpO₂ %',
'vital.resp' => 'Breaths/min',
'vital.gcs' => 'GCS',

'treat.oxygen' => 'Oxygen',
'treat.iv_fluids' => 'IV fluids',
'treat.splint' => 'Splint',
'treat.bleeding_control' => 'Bleeding control',
'treat.cpr' => 'CPR',
'treat.medicine' => 'Medicine',
'treat.none' => 'None',

// --- Akwantuo (AMB-04) --- . 
'trip.held_for' => 'Mpa a wɔde ahyɛ mu ma', 
'trip.navigate' => 'Kɔfa', 
'trip.start' => 'Fi ase akwantu',  
'trip.arrived' => 'Yɛadu hɔ', 
'trip.cancel' => 'Twa akwantuo mu',  
'trip.confirm_cancel' => 'Twa akwantu yi mu na gyae mpa no?', 
'trip.rejected' => 'Ayaresabea kae sɛ dabi: {reason}',  
'trip.diverting' => 'Ayaresabea yi reyɛ adwuma seesei.', 
'trip.hold_instead' => 'Kɔkura {name} ({min} min) mmom', 

'stage.pending' => 'Wɔsomaa', 
'stage.accepted' => 'Wɔagye atom',  
'stage.in_transit' => 'Wɔ kwan so',  
'stage.arrived' => 'Wɔadu hɔ', 

'tick.sent' => 'Wɔsomaa', 
'tick.seen' => 'Wɔahu', 
'tick.ready' => 'Akuw no ayɛ krado',  
'tick.none' => 'Wɔnnsomaa nsa a wɔde ama no de besi nnɛ',  

// --- Mpa so nnua (NUR-01) --- . 
'bed.ward' => 'Ward', 
'bed.scan' => 'Scan mpa',  
'bed.free' => 'Ɛda hɔ', 
'bed.occupied' => 'Wɔde',  
'bed.cleaning' => 'Ahotew',  
'bed.held' => 'Wɔkuraa', 
'bed.held_explain' => 'Wɔakura mu ama ambulance a ɛreba. Ɛsakra ankasa bere a wɔba anaasɛ wɔtwa mu no.', 
'bed.saved' => '{label} yɛ {status} mprempren', 
'bed.synced' => 'Wɔayɛ {s} s a atwam', 

// --- Akwantuo (NUR-M1 / NUR-M2) --- . 
'divert.title' => 'Dwen ambulance ahorow', 
'divert.label' => 'Wɔredan', 
'divert.on' => 'Akwankyerɛ no yɛ ON', 
'divert.turn_on' => 'Dane diverting no',  
'divert.confirm_off' => 'Dum kwan a wobɛfa so no?', 
'divert.how_long' => 'Bere tenten ahe?', 
'divert.until_off' => 'Kosi sɛ mɛdum no', 
'divert.reason' => 'Nteaseɛ', 
'divert.full' => 'Ayaresabea ayɛ ma',  
'divert.no_staff' => 'Adwumayɛfo biara nni hɔ',  
'divert.equipment_down' => 'Nnwinnade a ɛwɔ fam',  
'divert.other' => 'Afoforo', 
'divert.crews_alerted.one' => 'Wɔabɔ ambulance adwumayɛfo 1 kɔkɔ', 
'divert.crews_alerted.other' => '{n} ambulance adwumayɛfoɔ a wɔabɔ wɔn kɔkɔ', 

// --- Nea ɛba (NUR-03 / NUR-04) --- . 
'inc.title' => 'Ayarefo a wɔreba',  
'inc.new' => 'Ɔyarefo foforo reba',  
'inc.tap_for_sound' => 'Kɔ baabiara pɛnkoro na dane alarm nnyigyei no.', 
'inc.eta' => '{min} min · {km} kilomita',  
'inc.no_gps' => 'GPS biara nni hɔ a efi ambulance no hɔ', 
'inc.bed' => 'Mpa {bed}', 
'inc.five_min' => 'ennu simma 5 kwan', 
'inc.not_measured' => 'Wɔnnsusuw nneɛma a ɛho hia',  
'inc.treatment' => 'Ayaresa: {what}', 
'inc.accept' => 'Gye tom', 
'inc.reject' => 'Pow ({s} s)',
'inc.reject_why' => 'Adɛn nti na worepo?', 
'inc.r_no_bed' => 'Mpa biara nni hɔ',  
'inc.r_no_staff' => 'Adwumayɛfo biara nni hɔ',  
'inc.r_equipment' => 'Nnwinnade ho haw',
'inc.got_it' => 'Me deɛ',  
'inc.claimed' => 'Wo na woredi ɔyarefo yi ho dwuma.', 
'inc.claimed_by' => 'Wɔde {name} na ɛdi ho dwuma',  
'inc.done_accept' => 'Wɔagye atom',  
'inc.done_reject' => 'Wɔapow', 

// --- Nsakraeɛ nhwehwɛmu (NUR-02) --- . 
'shift.title' => 'Nsakrae nhwehwɛmu nhyehyɛe', 
'shift.beds' => 'Mpa', 
'shift.held' => 'Wɔrentumi nsakra mpa a wɔakura mu wɔ ha.', 
'shift.equipment' => 'Nnwinnade a ɛyɛ adwuma',  
'shift.specialists' => 'Abenfo a wɔreyɛ adwuma', 
'shift.summary' => 'Nsakraeɛ ho nsɛm tiawa', 
'shift.nothing' => 'Nsakrae biara nni hɔ', 
'shift.skipped' => 'Wɔahuruw', 
'shift.submit' => 'Sie shift update',  
'shift.changes.one' => '1 nsakrae', 
'shift.changes.other' => '{n} nsakraeɛ',  

'eq.ct_scan' => 'CT scanner', 
'eq.xray' => 'X-ray', 
'eq.ventilator' => 'Mframa a wɔde ma',  
'eq.theatre' => 'Oprehyɛn dan',
'eq.oxygen_plant' => 'Oxygen plant',

'sp.surgeon' => 'Oduruyɛfo a ɔyɛ oprehyɛn',  
'sp.obstetrician' => 'Awo ho ɔyaresafo', 
'sp.anaesthetist' => 'Oduruyɛfo a ɔde aduru a ɛma obi dwensɔ',  
'sp.paediatrician' => 'Mmofra oduruyɛfo',  

// --- Mogya sikakorabea (BLD-01) --- . 
'blood.saved' => '{type} wɔayɛ no foforo akɔ {n}', 

// --- Wɔde aka ho ama ambulance nkratafa: nea efii mu bae, akwantu, nsa a wɔde ma (Jeff) --- 
'trip.title' => 'Akwantuo a ɛyɛ nnam', 
'trip.bed_code' => 'Mpa: {code}', 
'trip.call_hospital' => 'Frɛ', 
'trip.progress_label' => 'Kura bere ne akwantu fã ahorow',  
'trip.handover_status'=> 'Nneɛma a Wɔde Ma Gyinabea', 
'trip.actions_label' => 'Akwantu nneyɛe', 
'amb.radius_km' => '{km} kilomita', 
 'amb.eta_label' => 'ETA',
'amb.beds_label' => 'Mpa',  
'amb.updated_label' => 'Wɔayɛ no foforo', 
'ho.title' => 'Nneɛma a wɔde ma', 
'ho.subtitle' => 'Si so dua sɛ wobɛma wo nsa aka ho nsɛm a ɛwɔ aseɛ ha no na woawie transfer no.', 
'ho.held_title' => 'Wɔakura mpa no yiye!', 
'ho.held_sub' => 'Wɔabɔ ayaresabea no kɔkɔ na wɔresiesie wɔn ho ama wo mmae.', 
'ho.reference' => 'Nkyerɛkyerɛmu',  
'ho.transfer_details' => 'Nsɛm a wɔde kɔ baabi foforo',  
'ho.hospital_details' => 'Ayaresabea Ho Nsɛm', 
'ho.hospital_img_alt' => 'Wɔregye ayaresabea dan',  
'ho.beds_reserved' => 'Mpa a Wɔde Siesie', 
'ho.blood_reserved' => 'Mogya a Wɔde Sie',  
'ho.patient_details' => 'Ɔyarefo Ho Nsɛm',  
'ho.patient_id' => 'Ɔyarefo ID', 
'ho.services' => 'Nnwuma', 
'ho.summary_status' => 'Handover nsɛm a wɔaboaboa ano tebea',  
'ho.handover_time' => 'Nneɛma a Wɔde Ma',  
'ho.eta_live' => 'Wɔde kwan so', 
'ho.status_label' => 'Gyinabea',  
'ho.coordinator_alert' => 'Nkitahodifo Kɔkɔbɔ',  
'ho.print_summary' => 'Print Nsɛm a Wɔaboaboa Ano',  
'ho.return_dashboard' => 'San kɔ Dashboard so', 
'ho.need_complaint' => 'Hyɛ ɔhaw titiriw no ansa na wode amena.', 
'ho.sent_at' => 'Wɔde kɔe wɔ {time}', 
'ho.draft_saved' => 'Wɔakora draft so wɔ mpɔtam hɔ wɔ {time} mu. Wɔbɛsan abɔ mmɔden bere a ɛwɔ intanɛt so no.', 
'ho.offline_saved' => 'Netwɛk a enye: wɔakora so sɛ draft. San bɔ mmɔden bere a wowɔ intanɛt so no.', 
'ho.confirm_arrive' => 'Si so dua sɛ woaba na wode ama? Mpa a wɔakura mu no bɛyɛ nea nnipa te.', 
'ho.arrived_ok' => 'Nneɛma a wɔde ma no awie. Mprempren wɔate mpa so.', 
'ho.cancelled_ok' => 'Wɔatwa akwantu no mu na wɔayi mpa no adi.', 
'trip.cancel_reason' => 'Ambulance adwumayɛfoɔ na wɔatwa mu', 
'trip.ended' => 'Akwantu yi aba awiei. Hol no sae anaasɛ wɔtoo mu.', 
'trip.no_reason' => 'Wɔmfa ntease biara mma', 
'ho.none' => 'Obiara nni hɔ', 
'ho.already_sent' => 'Wɔde nsa akɔma dedaw ama akwantu yi.', 
'ho.form_title' => 'Fa nsa a wode bɛma ayaresabea no kɔma ayaresabea', 
'ho.age' => 'Mfe a wɔadi bɛyɛ',  
'ho.sex' => 'Ɔbarima ne ɔbea nna',  
'ho.sex_unknown' => 'Wɔnnim', 
'ho.sex_female' => 'Ɔbea', 
'ho.sex_male' => 'Ɔbarima',  
'ho.complaint' => 'Ɔhaw titiriw',  
'ho.vitals' => 'Vitals (gyaw hɔ kwa sɛ wɔansusuw a)', 
'ho.pulse' => 'Pulse (ɛbɔ simma biara)', 
'ho.bp' => 'Mogya nhyɛsoɔ (e.g. 120/80)',  
'ho.resp' => 'Ɔhome dodow (simma biara)',  
'ho.spo2' => 'Oxygen dodow SpO2 (%)', 
'ho.temp' => 'Ɔhyew (°C)', 
'ho.gcs' => 'GCS (3 kosi 15)',  
'ho.retry_send' => 'San bɔ mmɔden sɛ wobɛsoma', 
'ho.back_to_trip' => 'San kɔ akwantuo so', 
'ho.too_late' => 'Wobetumi de nsa a wɔde bɛma bere a akwantu no da so ara rekɔ so nkutoo.', 
'trip.send_handover' => 'Fa nsa a wode bɛma',  

// --- Mpa Ho Board (adwumayɛfo/bedboard.php) (Jeff) --- . 
'bb.title' => 'Mpa a Wɔde Di Dwuma', 
'bb.subtitle' => 'Mpa a ɛte ase tebea ma {hospital}',  
'bb.subtitle_default' => "Mpa a ɛte ase tebea ma w'ayaresabea", 
'bb.role_badge' => 'Adwumayɛfo Panyin',  
'bb.toolbar_label' => 'Mpa kyerɛwpon sohwɛ',  
'bb.ward' => 'Ward', 
'bb.loading' => 'Mpa a wɔde bɛhyɛ mu...', 
'bb.load_failed' => 'Wantumi anhyɛ mpa so. Hwɛ wo nkitahodi no.', 
'bb.no_wards' => 'Wɔnnsiesie ward biara mma ayaresabea yi de besi nnɛ.', 
'bb.no_beds' => 'Mpa biara nni ward yi mu de besi nnɛ.', 
'bb.scan_qr' => 'Skan QR', 
'bb.qr_title' => 'Hwehwɛ mpa',  
'bb.qr_label' => 'QR koodu anaa mpa din',  
'bb.qr_find' => 'Hwehwɛ mpa', 
'bb.qr_not_found' => 'Mpa biara nni ayaresabea yi a ɛne saa koodu no hyia.', 
'bb.qr_many' => 'Mpa bɛboro baako na ɛwɔ saa din no. Fa QR code no di dwuma.',
'bb.divert_label' => 'Kyerɛw (Tumi a Ɛyɛ Nyinaa)',  
'bb.divert_help_label'=> 'Dɛn na divert yɛ?', 
'bb.divert_help' => 'Dane bere a ayaresabea yi ayɛ ma. Wɔde ambulance bɛkɔ ayaresabea a edi hɔ a ɛbɛn hɔ no.', 
'bb.divert_confirm' => 'Dane Divert? Wɔbɛgyae ambulance a wɔde bɛkɔ ayaresabea yi.', 
'bb.divert_on' => 'Divert no ayɛ adwuma', 
'bb.divert_off' => 'Divert no adum', 
'bb.divert_failed' => 'Wantumi ansesa Divert. Sɔ hwɛ bio.', 
'bb.synced_at' => 'Wɔde sync a etwa to: {time}', 
'bb.refresh' => 'Nyɛ foforo', 
'bb.free_beds' => 'Mpa a ɛda hɔ', 
'bb.occupied_beds' => 'Mpa a Wɔagye',  
'bb.held_ambulance' => 'Wɔakura (Ambulance)',  
'bb.ward_beds' => 'Mpa - {ward}', 
'bb.free' => 'Ɛda hɔ', 
'bb.occupied' => 'Wɔagye', 
'bb.cleaning' => 'Ahotew',  
'bb.held' => 'Wɔkuraa', 
'bb.held_locked' => 'Wɔakura (Wɔato mu)',  
'bb.held_for' => 'Wɔakura mu ma {unit}',  
'bb.unit_unknown' => 'ambulance bi', 
'bb.eta_min' => 'ETA: {min} min', 
'bb.hold_left' => 'Hold ba awiei wɔ {min} min mu',  
'bb.locked_msg' => 'Wɔde mpa yi sie ama ambulance a ɛreba na wontumi nsakra.', 
'bb.select_bed' => 'Paw mpa bi na woayɛ ne tebea foforo.', 
'bb.close' => 'Bɔ', 
'bb.current_status' => 'Mprempren tebea:', 
'bb.update_status' => 'Nsakrae tebea',  
'bb.saves_instantly' => '(ɛkora so ntɛm ara)', 
'bb.saved' => 'Wɔakora so', 
'bb.undo' => 'Twe', 
'bb.undone' => 'Nsakrae a wɔantumi anyɛ',  
'bb.save_failed' => 'Wantumi ankora. Ebia mpa no asesa nkyɛe.', 

// === P3: Hariel — login, akontaabu, admin === 
'login.title' => 'Kɔ mu', 
'login.email' => 'Email',  
'login.password' => 'Asɛmfua',  
'login.submit' => 'Kɔ mu', 
'login.register' => 'Yɛ akontaabu',  
'login.expired' => 'Wɔafiri mu ɛfiri sɛ na wonyɛ adwuma. Mesrɛ wo, kɔ mu bio.', 
'login.err.empty' => 'Hyɛ wo email ne wo password.', 
'login.err.bad' => 'Imel anaa asɛmfua a ɛnteɛ.', 
'login.err.locked' => 'Asɛmfua a ɛnteɛ pii dodo. Wɔato saa akontaabu yi mu kakra.', 
'login.err.pending' => 'Wo akonta no retwɛn sɛ ɔhwɛfoɔ bi bɛpene so.', 
'login.err.inactive' => 'Wɔagyae akonta yi. Yɛsrɛ sɛ wo ne ɔhwɛfo bi nkasa.', 
'admin.ok.approved' => 'Wɔapene akontaabu so.', 
'admin.ok.hospital_approved' => 'Ayaresabea a wɔapene so.', 
'admin.ok.role' => 'Wɔsesa dwumadie.', 
'admin.ok.unlocked' => 'Wɔabue akontaabu no.', 
'admin.ok.disabled' => 'Akontaabu no ayɛ adwuma.', 
'admin.ok.enabled' => 'Wɔama akonta no ayɛ adwuma.', 
'admin.err.denied' => 'Wɔmma wo kwan sɛ wobɛyɛ eyi.', 
'admin.err.notfound' => 'Wɔanhu saa kyerɛwtohɔ no.', 
'admin.err.already' => 'Biribiara nni hɔ a ɛbɛsesa: ɛte saa dedaw.', 
'admin.err.self' => "Worentumi nyɛ eyi mma w'ankasa wo akontaabu.", 
'admin.err.role' => 'Saa dwumadie no nni hɔ.', 
'admin.err.hospital' => 'Paw ayaresabea a wɔapene so ma saa dwumadie yi.', 
'admin.err.region' => 'Paw ɔmantam bi ma ntamgyinafo.', 

'placeholder.driver' => 'Mpɔtam hɔ draiver', 
'placeholder.dispatch' => 'Ɔdemafo', 
'placeholder.account' => 'Me akonta',  
'placeholder.soon' => 'Kratafa yi reba nnansa yi ara.', 
'nav.open_menu' => 'Bue menu', 
'nav.close_menu' => 'To menu no mu', 
 

  'pub.hero.tag'        => 'BedLink Ghana',
  'pub.hero.title_a'    => 'Hwehwɛ ayaresabea mpa',
  'pub.hero.title_free' => 'a ɛda mpan',
  'pub.hero.title_b'    => 'a ɛbɛn wo',
  'pub.hero.point_live' => 'Mpa ho nsɛm a ɛyɛ foforɔ',
  'pub.hero.point_near' => 'Ayaresabea a ɛbɛn wo',
  'pub.hero.point_nhis' => 'Aban ne NHIS ayaresabea',
  'pub.search.nhis_hint'=> 'Ayaresa a ne bo nyɛ den di kan',
  'pub.search.town_ph'  => 'Kyerɛw wo kurom din',
  'pub.results.title'   => 'Ayaresabea a ɛbɛn wo',
  'pub.results.sub'     => 'Hwehwɛ ayaresa a ɛwɔ hɔ wɔ wo nkyɛn',
  'pub.results.live'    => 'Nsɛm a ɛrekɔ so seesei',
  'pub.urgent.title'    => 'Wohia ayaresa ntɛm?',
  'pub.urgent.text'     => 'Nya mmoa na woakɔ ayaresabea ntɛm.',
  'pub.urgent.call'     => 'Frɛ 112',

    // Hospital page (Mimi)
  'hosp.title'      => 'Ayaresabea',
  'hosp.beds'       => 'Mpa a ɛda hɔ seesei',
  'hosp.blood'      => 'Mogya a ɛwɔ hɔ',
  'hosp.urgent'     => 'Wohia ayaresa ntɛm? Frɛ 112',
  'hosp.notfound'   => 'Yɛanhu ayaresabea yi.',
  'blood.good'      => 'Ɛdɔɔso',
  'blood.low'       => 'Ɛsua',
  'blood.critical'  => 'Ɛsua koraa',
  'blood.none'      => 'Ɛnni hɔ',
  'hosp.blood_none' => 'Yɛnni mogya ho nsɛm biara mma ayaresabea yi.',

    // Sign up (register.php, Mimi)
  'reg.title'         => 'Yɛ akontaabu',
  'reg.intro'         => 'Ɔmanfoɔ betumi de BedLink adi dwuma ntɛm ara. Adwumayɛfoɔ akontaabu (ambulance, ayaresabea dan ne awogyefoɔ) deɛ, ɔhwɛfo bɛhwɛ ansa.',
  'reg.name'          => 'Wo din nyinaa',
  'reg.phone'         => 'Fon nɔma',
  'reg.role'          => 'Mereyɛ akontaabu sɛ',
  'reg.role_hint'     => 'Paw "Registered user" sɛ woyɛ ayarefoɔ anaa abusuafoɔ a.',
  'reg.hospital'      => 'Wo ayaresabea',
  'reg.hospital_pick' => 'Paw wo ayaresabea',
  'reg.password2'     => 'San kyerɛw asɛmfua no bio',
  'reg.pass_hint'     => 'Nkyerɛwde {min} anaa nea ɛboro saa, na nkyerɛwde baako ne nɔma baako ka ho.',
  'reg.submit'        => 'Yɛ akontaabu',
  'reg.have_account'  => 'Wowɔ akontaabu dedaw? Kɔ mu',
  'reg.go_login'      => 'Kɔ mu',
  'reg.ok.active'     => 'Wo akontaabu ayɛ krado. Wobɛtumi akɔ mu seesei.',
  'reg.ok.pending'    => 'Yɛda wo ase. Wɔayɛ wo adwuma akontaabu no, na ɛretwɛn sɛ ɔhwɛfo bɛpene so. Sɛ ɔpene so a, wobɛtumi akɔ mu.',
  'reg.err.fix'       => 'Mesrɛ wo, siesie adaka a yɛahyɛ no agyiraeɛ wɔ ase ha no.',
  'reg.err.name'      => 'Kyerɛw wo din nyinaa (nkyerɛwde nko ara, ɛnsua sen 2).',
  'reg.err.email'     => 'Kyerɛw email a ɛteɛ.',
  'reg.err.phone'     => 'Kyerɛw Ghana fon nɔma, te sɛ 024 123 4567.',
  'reg.err.role'      => 'Paw akontaabu su a ɛteɛ.',
  'reg.err.hospital'  => 'Paw wo ayaresabea.',
  'reg.err.password'  => 'Ɛsɛ sɛ asɛmfua no nkyerɛwde yɛ {min} anaa nea ɛboro saa, na nkyerɛwde ne nɔma ka ho.',
  'reg.err.match'     => 'Asɛmfua abien no nyɛ pɛ.',
  'reg.err.taken'     => 'Akontaabu bi wɔ hɔ dedaw a ɛde saa email anaa fon nɔma yi. Sɔ hwɛ kɔ mu.',

   'blood.units.one'     => '1 unit',
  'blood.units.other'   => '{n} units',
  'blood.reserve'       => 'Reserve: {n}',

  // --- Admin pages (Mimi) ---
  'nav.approvals'               => 'Nea Wɔbɛpene So',
  'nav.users'                   => 'Adefo',
  'admin.approvals.title'       => 'Nea Wɔbɛpene So',
  'admin.approvals.users'       => 'Akontaabu a ɛretwɛn',
  'admin.approvals.hospitals'   => 'Ayaresabea a ɛretwɛn',
  'admin.approvals.none_users'  => 'Akontaabu biara nni hɔ a ɛretwɛn sɛ wɔbɛpene so.',
  'admin.approvals.none_hospitals' => 'Ayaresabea biara nni hɔ a ɛretwɛn sɛ wɔbɛpene so.',
  'admin.col.name'              => 'Din',
  'admin.col.email'             => 'Email',
  'admin.col.phone'             => 'Fon nɔma',
  'admin.col.role'              => 'Dwumadie',
  'admin.col.workplace'         => 'Ayaresabea / Ahyehyɛdeɛ',
  'admin.col.requested'         => 'Wɔsrɛɛ',
  'admin.col.action'            => 'Nneyɛe',
  'admin.col.hospital'          => 'Ayaresabea',
  'admin.col.town'              => 'Kurom',
  'admin.col.region'            => 'Ɔmantam',
  'admin.col.level'             => 'Anammɔn',
  'admin.col.ownership'         => 'Wura',
  'admin.btn.approve'           => 'Pene so',
  'role.registered_user'        => 'Ɔdefo a wakyerɛw ne din',
  'role.ambulance_crew'         => 'Ambulance adwumayɛfo',
  'role.dispatcher'             => 'Ɔdemafo',
  'role.community_driver'       => 'Mpɔtam hɔ draiver',
  'role.ward_nurse'             => 'Ward ɔyarehwɛfo',
  'role.doctor'                 => 'Dɔkota',
  'role.blood_bank'             => 'Mogya Bank',
  'role.midwife'                => 'Awogyefoɔ',
  'role.hospital_admin'         => 'Ayaresabea ɔhwɛfo',
  'role.coordinator'            => 'Nkitahodifo',
  'role.nbs_officer'            => 'NBS Ɔfisani',
  'role.analyst'                => 'Nsɛm Nhwehwɛmufo',
  'role.system_admin'           => 'Sistem ɔhwɛfo',
  'admin.users.title'           => 'Adefo',
  'admin.users.list'            => 'Akontaabu',
  'admin.users.search'          => 'Hwehwɛ',
  'admin.users.search_ph'       => 'Din, email anaa fon nɔma',
  'admin.users.none'            => 'Akontaabu biara nne wo hwehwɛ no.',
  'admin.users.you'             => 'Wo',
  'admin.users.change_role'     => 'Sesa dwumadie: {name}',
  'admin.users.hospital_hint'   => 'ma ward ɔyarehwɛfo, dɔkota, mogya bank ne ayaresabea ɔhwɛfo',
  'admin.users.region_hint'     => 'ma nkitahodifo',
  'admin.col.status'            => 'Tebea',
  'admin.col.last_login'        => 'Bere a etwa to a ɔkɔɔ mu',
  'admin.status.active'         => 'Ɛreyɛ adwuma',
  'admin.status.pending'        => 'Ɛretwɛn sɛ wɔbɛpene so',
  'admin.status.locked'         => 'Wɔato mu',
  'admin.status.disabled'       => 'Wɔagyae',
  'admin.btn.role'              => 'Sesa dwumadie',
  'admin.btn.save'              => 'Sie',
  'admin.btn.unlock'            => 'Bue',
  'admin.btn.disable'           => 'Gyae',
  'admin.btn.enable'            => 'Ma ɛnyɛ adwuma',

  // --- Bed Board, second set (staff/bedboard.php) ---
  'bb.subtitle_hospital'  => 'Mpa tebea a ɛte ase ma {name}',
  'bb.controls_label'     => 'Mpa kyerɛwpon sohwɛ',
  'bb.divert_hint'        => 'Gyae ambulance foforo a wɔbɛkura mpa ma wɔn bere a ayaresabea ayɛ ma',
  'bb.last_synced'        => 'Wɔde sync a etwa to: {time}',
  'bb.summary_label'      => 'Mpa tebea ho nsɛm tiawa',
  'bb.all_wards'          => 'Ward nyinaa ({count})',
  'bb.all_wards_name'     => 'Ward nyinaa',
  'bb.ward_option'        => '{name} ({count})',
  'bb.beds_heading'       => 'Mpa — {ward} ({count})',
  'bb.legend_label'       => 'Tebea ho nkyerɛaseɛ',
  'bb.inspector_label'    => 'Mpa a wopaw no ho nsɛm',
  'bb.select_bed_hint'    => 'Pia mpa biara so na woahunu anaa woasesa ne tebea.',
  'bb.update_status_main' => 'Sesa tebea',
  'bb.update_status_note' => '(ɛkora so ntɛm ara)',
  'bb.held_meta'          => 'Wɔakura mu ma {unit} · ETA: {min} min',
  'bb.held_locked_hint'   => 'Wɔato mu ma ambulance a ɛreba ({unit}, ETA {min} min).',
  'bb.saved_at'           => 'Wɔakora so · {time}',
  'bb.undone_ok'          => 'Wɔatwe tebea nsakrae a etwa to no.',
  'bb.confirm_divert'     => 'Dane Divert? Wɔde ambulance foforo bɛkɔ baabi foforo.',
  'bb.divert_on_ok'       => 'Ayaresabea yi ada Divert so seesei.',
  'bb.divert_off_ok'      => 'Ayaresabea yi regye ambulance bio.',
  'bb.qr_prompt'          => 'Hyɛ anaa scan mpa QR code anaa mpa din',

  // --- Incoming Transfers (staff/incoming.php) ---
  'inc.filters_label'      => 'Yi nea wɔreba no mu',
  'inc.search_placeholder' => 'Hwehwɛ ambulance/ɔyarefo din',
  'inc.status_filter_label'=> 'Yi mu denam tebea so',
  'inc.status_label'       => 'Tebea',
  'inc.status_all'         => 'Tebea nyinaa',
  'inc.all_wards'          => 'Ward nyinaa',
  'inc.beds_needed_heading'=> 'Mpa a ɛhia - {ward} ({count} reba)',
  'inc.no_transfers'       => 'Ɔyarefo biara nni hɔ a ɔne wo nhwehwɛmu hyia.',
  'inc.col_ambulance'      => 'Ambulance',
  'inc.col_patient'        => 'Ɔyarefo',
  'inc.col_condition'      => 'Ɔyare tebea',
  'inc.col_eta'            => 'ETA',
  'inc.col_bed'            => 'Mpa a wɔde ama',
  'inc.col_action'         => 'Nneyɛe',
  'inc.eta_minutes'        => '{min} min',
  'inc.btn_handover'       => 'Handover',
  'inc.btn_accept_divert'  => 'Gye tom/Dan',
  'inc.summary_line'       => 'Wɔreba nyinaa: {total} | Wɔagye atom: {accepted} | Wɔretwɛn: {pending}',
  'inc.accepted_ok'        => 'Wɔagye ɔyarefo a wɔde reba no atom.',
  'inc.handover_ready_ok'  => 'Wɔahyɛ handover no sɛ ɛyɛ krado.',

  // --- Shift & Team Management (staff/shift.php) ---
  'shf.title'                  => 'Adwuma bere ne Akuw Nhwɛsoɔ',
  'shf.subtitle'               => 'Hwɛ ward so adwumayɛfo a wɔwɔ hɔ seesei, adwuma bere a ɛreba, ne adwuma bere ho adesrɛ',
  'shf.request_time_off'       => 'Srɛ Home Bere',
  'shf.current_shift_heading'  => 'Akuw a Wɔreyɛ Adwuma Seesei ({window})',
  'shf.upcoming_shift_heading' => 'Adwuma Bere a Ɛreba ({window})',
  'shf.status_online'          => 'Ɛwɔ hɔ',
  'shf.status_on_break'        => 'Ɔrehome',
  'shf.calendar_title'         => 'Nhyehyɛe Kalɛnda',
  'shf.calendar_desc'          => 'Pia nna so na woahunu adwuma bere a wɔde ama ward, nna ne dwumadie ahorow.',
  'shf.request_shift_change'   => 'Srɛ Adwuma Bere Nsakrae',
  'shf.swap_colleague'         => 'Sesa Ne Adwumayɛ Hokafo',
  'shf.day_sun'                => 'Kwa',
  'shf.day_mon'                => 'Dwo',
  'shf.day_tue'                => 'Ben',
  'shf.day_wed'                => 'Wuk',
  'shf.day_thu'                => 'Yaw',
  'shf.field_day'              => 'Da',
  'shf.field_note'             => 'Ntease anaa nsɛm',
  'shf.submit_request'         => 'Soma Adesrɛ',
  'shf.request_submitted'      => 'Wɔasoma adwuma bere adesrɛ no.',

  // --- Emergency room TV display ---
  'scr.eyebrow'         => 'Ntɛmpɛ Dan Kyerɛwpon',
  'scr.title'           => 'Ambulance a Wɔreba',
  'scr.live'            => 'Seesei ara',
  'scr.summary_label'   => 'Wɔreba dodow',
  'scr.total_inbound'   => 'Wɔreba Nyinaa',
  'scr.inbound_heading' => 'Nea Wɔreba Seesei',
  'scr.empty'           => 'Ambulance biara nreba seesei.',

  // --- Sign-up & account words ---
  'auth.signup_title'  => 'Yɛ Akontaabu',
  'auth.full_name'     => 'Din Nyinaa',
  'auth.email'         => 'Email Address',
  'auth.phone'         => 'Fon Nɔma',
  'auth.role'          => 'Dwumadie',
  'auth.hospital'      => 'Ayaresabea',
  'auth.language'      => 'Kasa a Wopɛ',
  'auth.password'      => 'Asɛmfua',
  'auth.confirm_pass'  => 'Si Asɛmfua So Dua',
  'auth.submit_signup' => 'Yɛ Akontaabu',
  'auth.have_account'  => 'Wowɔ akontaabu dedaw? Kɔ mu',

  // --- Trip: live journey and progress ---
  'trip.live_journey'       => 'Akwantu a ɛrekɔ so seesei',
  'trip.waiting_for_gps'    => 'Retwɛn GPS',
  'trip.current_location'   => 'Beae a wowɔ seesei',
  'trip.distance_remaining' => 'Kwan a aka',
  'trip.estimated_arrival'  => 'Bere a wɔbɛduru',
  'trip.location_note'      => 'Kwan ne bere a wɔbɛduru no yɛ nsusuwii.',
  'trip.gps_active'         => 'GPS reyɛ adwuma',
  'trip.gps_unavailable'    => 'GPS nni hɔ',
  'trip.approx_minutes'     => 'Bɛyɛ simma {min}',
  'trip.start_trip'         => 'Fi ase akwantu',
  'trip.started'            => 'Akwantu no afi ase',
  'trip.confirm_arrived'    => 'Si so dua sɛ ambulance no aduru hɔ?',
  'trip.hospital'           => 'Ayaresabea',
  'trip.loading'            => 'Ɛrehyɛ so...',
  'trip.progress'           => 'Akwantu no nkɔsoɔ',
  'trip.stage_pending'      => 'Wɔasrɛ mpa',
  'trip.stage_accepted'     => 'Wɔagye mpa no atom',
  'trip.stage_in_transit'   => 'Wɔ kwan so',
  'trip.stage_arrived'      => 'Wɔadu hɔ',
  'trip.tick_sent'          => 'Wɔasoma ɔyarefo ho nsɛm',
  'trip.tick_seen'          => 'Ayaresabea no ahu adesrɛ no',
  'trip.tick_ready'         => 'Ayaresabea akuw no ayɛ krado',
  'trip.mark_arrived'       => 'Kyerɛ sɛ wɔadu hɔ',
  'trip.go_handover'        => 'Kɔ handover so',
  'trip.cancel_trip'        => 'Twa akwantu no mu',

  // --- Incoming: accept / reject ---
  'inc.btn_accept'             => 'Gye tom',
  'inc.btn_reject'             => 'Pow',
  'inc.reject_reason_label'    => 'Nteaseɛ a worepow',
  'inc.reject_reason_required' => 'Yɛsrɛ wo, ma ntease ansa na woapow.',


    // --- Blood bank page (BLD-01), added Dec 2026 ---
  // DRAFT: every line below must be checked by a native Twi speaker.
  'blood.title'            => 'Mogya a ɛwɔ Mogya Bank mu',   // EN: Blood Bank Stock
  'blood.eyebrow'          => 'Ayaresabea mogya a ɛwɔ hɔ',   // EN: Facility Blood Stock
  'blood.hospital_id'      => 'Ayaresabea ID',   // EN: Hospital ID
  'blood.hospital_id_ph'   => 'te sɛ 1',   // EN: e.g. 1
  'blood.refresh'          => 'Nyɛ foforo',   // EN: Refresh
  'blood.updated_at'       => 'Wɔayɛ no foforo {time}',   // EN: Updated {time}
  'blood.summary_label'    => 'Mogya a ɛwɔ hɔ ho nsɛm tiawa',   // EN: Blood stock summary
  'blood.total_units'      => 'Units nyinaa',   // EN: Total Units
  'blood.alert_groups'     => 'Ɛsua koraa / Ɛsua / Ɛnni hɔ',   // EN: Very low / Low / None
  'blood.o_units'          => 'O- ne O+ units',   // EN: O- & O+ Units
  'blood.unit_label.one'   => 'unit',   // EN: unit
  'blood.unit_label.other' => 'units',   // EN: units
  'blood.status_only'      => 'Tebea nko ara',   // EN: Status only
  'blood.decrease'         => 'Twe {type} so baako',   // EN: Decrease {type} by 1
  'blood.increase'         => 'Ma {type} nkɔ soro baako',   // EN: Increase {type} by 1
  'blood.set_title'        => 'Hyɛ mogya dodow pɔtee',   // EN: Set Exact Stock Count
  'blood.type'             => 'Mogya su',   // EN: Blood Type
  'blood.units_range'      => 'Units (0–999)',   // EN: Units (0–999)
  'blood.update'           => 'Sesa dodow no',   // EN: Update Count
  'blood.update_failed'    => 'Yɛantumi ansesa mogya dodow no.',   // EN: Failed to update blood stock
  'blood.units_invalid'    => 'Ɛsɛ sɛ units no yɛ nɔma a ɛwɔ 0 ne 999 ntam.',   // EN: Units must be a whole number between 0 and 999

  // --- Community driver page (driver/index.php), added Dec 2026 ---
// DRAFT: every line below must be checked by a native Twi speaker. The 112 lines are safety text: check them first.
'nav.driver'         => 'Fa ɔyarefo bra',   // EN: Bring a patient
'drv.title'          => 'Fa ɔyarefo kɔ ayaresabea',   // EN: Bring a patient to hospital
'drv.subtitle'       => 'Hwehwɛ ayaresabea a ɛbɛn wo a mpa da hɔ, kura mu, na ayaresabea no bɛsiesie ne ho ama wo.',   // EN: Find the nearest hospital with a free bed, hold it, and the hospital gets ready for you.
'drv.112_title'      => 'Frɛ 112 kane sɛ onipa no:',   // EN: Call 112 first if the person:
'drv.112_text'       => 'ɔnhome, ɔnnyane, mogya retu no bebree na ɛrennyae, anaasɛ ebia wapira ne ti, ne kɔn anaa n\'akyi. Ambulance kuw no betumi aboa wo wɔ kwan so.',   // EN: is not breathing, will not wake up, is bleeding a lot that will not stop, or may have hurt their head, neck or back. An ambulance team can help on the way.
'drv.where'          => 'Wowɔ he?',   // EN: Where are you?
'drv.ward'           => 'Ayaresa bɛn na ɛhia?',   // EN: What kind of care?
'drv.seen'           => 'Dɛn na wuhu? (sɛ wopɛ a)',   // EN: What can you see? (optional)
'drv.seen_hint'      => 'Paw deɛ wuhu no. Ayaresabea no benya eyi ansa na woadu hɔ. Ɛnhia sɛ wunim ayaresa nsɛmfua.',   // EN: Tick what you can see. The hospital gets this before you arrive. You do not need to know medical words.
'drv.find'           => 'Hwehwɛ ayaresabea',   // EN: Find a hospital
'drv.active_trip'    => 'Wode ɔyarefo rekɔ ayaresabea dedaw.',   // EN: You are already taking a patient to hospital.
'drv.back_to_trip'   => 'San kɔ w\'akwantuo so',   // EN: Back to your trip
'drv.arrived_ok'     => 'Meda wo ase. Ayaresabea no nim sɛ woadu hɔ.',   // EN: Thank you. The hospital knows you have arrived.
'drv.unit'           => 'Kurom kaa kafo: {name} ({phone})',   // EN: Community driver: {name} ({phone})
'drv.nothing_ticked' => 'Kaa kafo no mpaw hwee',   // EN: Driver did not tick anything
'drv.no_handover'    => 'Ayaresa nsɛm biara nni hɔ (ɛnyɛ ambulance)',   // EN: No medical handover (not an ambulance)
'seen.bleeding'      => 'Mogya retu',   // EN: Bleeding
'seen.labour'        => 'Ɔrewo',   // EN: In labour
'seen.breathing'     => 'Ɔhome yɛ den',   // EN: Hard to breathe
'seen.accident'      => 'Kwan so akwanhyia',   // EN: Road accident
'seen.child'         => 'Abofra',   // EN: A child
'seen.fever'         => 'Ne ho hye no yiye (atiridii)',   // EN: Very hot (fever)
'seen.pain'          => 'Ɔrete yaw yiye',   // EN: In a lot of pain
'seen.very_weak'     => 'Ne ho abrɛ yiye',   // EN: Very weak

// --- Dispatcher: Calls page (dispatch/index.php), added Dec 2026 ---
// DRAFT: every line below must be checked by a native Twi speaker. Check the dsp.note_112 line first.
'nav.dispatch'            => 'Mfrɛ',   // EN: Calls
'dsp.title'               => 'Mfrɛ',   // EN: Calls
'dsp.subtitle'            => 'Nya mmoa mfrɛ ne akwanhyia ho amanneɛbɔ biara a ɛwɔ Ghana. Nea edi kan no wɔ soro, sɛnea obiara rentwɛn nkyɛ.',   // EN: Every Get help call and accident report in Ghana. The oldest call is at the top, so nobody waits too long.
'dsp.loading'             => 'Ɛreyi mfrɛ no aba…',   // EN: Loading calls…
'dsp.updated'             => 'Wɔayɛ no foforo {time}',   // EN: Updated {time}
'dsp.load_err'            => 'Yɛantumi anyi mfrɛ no amma. Yɛresan asɔ ahwɛ…',   // EN: Could not load the calls. Trying again…
'dsp.logged_out'          => 'Wofii mu. San bue krataafa no na kɔ mu bio.',   // EN: You were logged out. Reload the page to log in again.
'dsp.waiting'             => 'Mfrɛ a ɛretwɛn ({n})',   // EN: Open calls ({n})
'dsp.none'                => 'Mfrɛ biara nni hɔ seesei. Mfrɛ foforo bɛba ha ankasa.',   // EN: No open calls right now. New calls appear here by themselves.
'dsp.type.get_help'       => 'Nya mmoa',   // EN: Get help
'dsp.type.bystander'      => 'Akwanhyia ho amanneɛbɔ',   // EN: Accident report
'dsp.type.major'          => 'Asiane kɛse',   // EN: Major incident
'dsp.status.open'         => 'Ɛretwɛn',   // EN: Waiting
'dsp.status.assigned'     => 'Wɔasoma kuw',   // EN: Crew sent
'dsp.just_now'            => 'Seesei ara',   // EN: Just now
'dsp.min_ago'             => 'simma {n} a atwam',   // EN: {n} min ago
'dsp.hours_ago'           => 'dɔnhwerew {n} ne simma {m} a atwam',   // EN: {n} h {m} min ago
'dsp.days_ago'            => 'nna {n} a atwam',   // EN: {n} days ago
'dsp.late'                => 'Ɛatwɛn boro simma {n}. Yɛsrɛ wo, yɛ biribi wɔ ho seesei.',   // EN: Waiting more than {n} minutes. Please act on this call now.
'dsp.where'               => 'Ɛhe',   // EN: Where
'dsp.near'                => 'Ɛbɛn {place} ({km} km)',   // EN: Near {place} ({km} km)
'dsp.map'                 => 'Bue wɔ map so',   // EN: Open in map
'dsp.caller'              => 'Ɔfrɛfo',   // EN: Caller
'dsp.unknown_caller'      => 'Wɔnkɔɔ mu, enti din anaa fon nɔma biara nni hɔ',   // EN: Not logged in, so no name or phone number
'dsp.reports'             => 'Nnipa {n} na wɔbɔɔ ho amanneɛ',   // EN: {n} people reported this
'dsp.reported'            => 'Deɛ wɔkaeɛ',   // EN: They said
'dsp.hurt'                => 'Nnipa a wɔapira: {n}',   // EN: People hurt: {n}
'dsp.awake'               => 'Ne ani da hɔ',   // EN: Awake
'dsp.bleeding'            => 'Mogya retu',   // EN: Bleeding
'dsp.yes'                 => 'Yiw',   // EN: Yes
'dsp.no'                  => 'Daabi',   // EN: No
'dsp.close'               => 'To frɛ no mu',   // EN: Close call
'dsp.reason_label'        => 'Adɛn nti na woreto frɛ yi mu?',   // EN: Why are you closing this call?
'dsp.reason_pick'         => 'Paw deɛ ɛma ɛte saa',   // EN: Choose a reason
'dsp.reason.false_alarm'  => 'Ɛnyɛ nokware (wɔmiaa no mfomso so)',   // EN: False alarm (pressed by mistake)
'dsp.reason.duplicate'    => 'Asiane koro no ara a ɛwɔ frɛ foforo mu',   // EN: Same emergency as another call
'dsp.reason.nobody_there' => 'Obiara nni hɔ, na ɔfrɛfo no nnye so',   // EN: Nobody there, and the caller does not answer
'dsp.reason.other_way'    => 'Wɔnam ɔkwan foforo so kɔɔ ayaresabea',   // EN: They got to hospital another way
'dsp.reason.passed_112'   => 'Wɔde ama 112 (National Ambulance)',   // EN: Passed to 112 (National Ambulance)
'dsp.reason.done'         => 'Wɔawie',   // EN: Done
'dsp.close_confirm'       => 'To frɛ {ref} mu? Ɛbɛfi mfrɛ a ɛretwɛn no mu.',   // EN: Close call {ref}? It leaves the open list.
'dsp.closed_ok'           => 'Wɔato frɛ {ref} mu.',   // EN: Call {ref} closed.
'dsp.closed_title'        => 'Mfrɛ a wɔato mu ɛnnɛ ({n})',   // EN: Closed today ({n})
'dsp.closed_none'         => 'Wɔnnto frɛ biara mu ɛnnɛ.',   // EN: No calls closed today.
'dsp.note_112'            => 'BedLink nsi 112 ananmu. Sɛ frɛ bi te sɛ nkwa asiane a, hwɛ sɛ 112 nim ho.',   // EN: BedLink does not replace 112. If a call sounds life-threatening, make sure 112 knows about it.
'dsp.err.reason'          => 'Paw deɛ ɛma ɛte saa kane.',   // EN: Choose a reason first.
'dsp.err.gone'            => 'Wɔato frɛ yi mu dedaw.',   // EN: This call was already closed.

// --- Dispatcher: sending a crew, calls on the crew and driver pages (parts 4B and 4C), added Dec 2026 ---
// DRAFT: every line below must be checked by a native Twi speaker.
'dsp.status.accepted'       => 'Kuw no reba',   // EN: Crew on the way
'dsp.late_noanswer'         => '{crew} nnyee so simma {n} ni. Soma kuw foforo.',   // EN: {crew} has not answered for {n} minutes. Send another crew.
'dsp.crew'                  => 'Kuw',   // EN: Crew
'dsp.crew_accepted'         => 'Wɔagye atom, wɔreba',   // EN: Accepted, on the way
'dsp.crew_waiting'          => 'Ɛretwɛn mmuae (wɔsomaa: {time})',   // EN: Waiting for an answer (sent: {time})
'dsp.send_label'            => 'Kuw a wɔnni adwuma',   // EN: Free crews
'dsp.send_other'            => 'Anaa soma',   // EN: Or send
'dsp.no_crews'              => 'Kuw biara nni hɔ seesei. Kuw anaa kaa kafo bɛda adi ha bere a wɔn BedLink krataafa no bue na wɔnni akwantuo so.',   // EN: No free crews right now. A crew or driver shows here while their BedLink page is open and they are not on a trip.
'dsp.crew_km'               => '{km} km akyiri',   // EN: {km} km away
'dsp.crew_seen'             => 'wɔhuu no: {time}',   // EN: last seen: {time}
'dsp.send'                  => 'Soma',   // EN: Send
'dsp.send_confirm'          => 'Soma {crew} kɔ frɛ {ref} no ho?',   // EN: Send {crew} to call {ref}?
'dsp.sent_ok'               => 'Wɔasoma frɛ {ref} akɔma {crew}.',   // EN: Call {ref} sent to {crew}.
'dsp.declined_by'           => '{crew} kaa sɛ daabi',   // EN: {crew} said no
'dsp.err.taken'             => 'Kuw bi agye frɛ yi atom dedaw.',   // EN: A crew has already accepted this call.
'dsp.err.crew_busy'         => 'Kuw no nni hɔ bio. Paw foforo.',   // EN: That crew is not free any more. Choose another one.
'call.new'                  => 'Frɛ foforo afi ɔdemafo hɔ',   // EN: New call from the dispatcher
'call.yours'                => 'Wo frɛ',   // EN: Your call
'call.accept'               => 'Gye frɛ no',   // EN: Accept call
'call.decline'              => 'Po',   // EN: Decline
'call.decline_confirm'      => 'Po frɛ {ref}? Ɔdemafo no bɛsoma kuw foforo.',   // EN: Decline call {ref}? The dispatcher will send another crew.
'call.next'                 => 'Kɔ onipa no nkyɛn. Sɛ ɔka wo ho a, hwehwɛ ayaresabea wɔ ase ha.',   // EN: Go to the person. When they are with you, find a hospital below.
'call.cant_go'              => 'Merentumi nkɔ bio',   // EN: I can't go after all
'call.cant_go_confirm'      => 'Fa frɛ {ref} san ma ɔdemafo no? Ɔbɛsoma kuw foforo.',   // EN: Give call {ref} back to the dispatcher? They will send another crew.
'call.accepted_ok'          => 'Woagye frɛ {ref}. Ɔdemafo no hu sɛ woreba.',   // EN: You accepted call {ref}. The dispatcher can see you are on the way.
'call.declined_ok'          => 'Frɛ {ref} asan akɔ ɔdemafo no hɔ.',   // EN: Call {ref} went back to the dispatcher.
'call.err.gone'             => 'Frɛ yi nyɛ wo dea bio. Ebia ɔdemafo no ato mu anaa ɔsomaa kuw foforo.',   // EN: This call is no longer yours. The dispatcher may have closed it or sent another crew.
'dsp.status.trip'           => 'Wɔde ɔyarefo rekɔ ayaresabea',   // EN: Taking patient to hospital
'dsp.trip_to'               => 'Wɔde ɔyarefo no rekɔ {hospital}',   // EN: Taking the patient to {hospital}
'dsp.driver_kind'           => 'Kurom kaa kafo, ayaresa nneɛma nni ne nkyɛn',   // EN: Community driver, no medical kit
'dsp.reason.arrived'        => 'Ɔyarefo no aduru ayaresabea',   // EN: Patient reached hospital
'dsp.reason.crew_not_there' => 'Kuw no anhu obiara wɔ hɔ',   // EN: Crew found nobody there
'call.not_there'            => 'Obiara nni hɔ',   // EN: Nobody there
'call.not_there_confirm'    => 'To frɛ {ref} mu? Yɛ eyi nkutoo sɛ woadu hɔ, wofrɛɛ ɔfrɛfo no, na woanhu obiara.',   // EN: Close call {ref}? Only do this if you are at the place, you called the caller, and you found nobody.
'call.not_there_ok'         => 'Wɔato frɛ {ref} mu: obiara nni hɔ.',   // EN: Call {ref} closed: nobody there.

// --- Regional coordinator: board (coordinator/index.php, part 5A), added Dec 2026 ---
// DRAFT: every line below must be checked by a native Twi speaker. "Divert", "surge" and "Newborn ICU" stay in English on purpose (staff words).
'nav.coord_board'          => 'Mantam',   // EN: Region
'ward.nicu'                => 'Newborn ICU',   // EN: Newborn ICU
'crd.title'                => 'Ayaresabea a ɛwɔ wo mantam mu',   // EN: Hospitals in your region
'crd.subtitle'             => 'Mpa a ɛda hɔ, Divert ne ambulance a ɛreba, ma ayaresabea biara a ɛwɔ wo mantam mu. Ayaresabea a ɛhia sɛ wohwɛ wɔn no wɔ soro.',   // EN: Free beds, Divert and ambulances on the way, for every hospital in your region. Hospitals that need attention are at the top.
'crd.loading'              => 'Ɛreyi aba…',   // EN: Loading…
'crd.load_err'             => 'Yɛantumi anyi mantam no amma. Yɛresan asɔ ahwɛ…',   // EN: Could not load the region. Trying again…
'crd.region'               => '{region} Mantam',   // EN: {region} Region
'crd.totals_title'         => 'Mpa a ɛda hɔ wɔ mantam no mu',   // EN: Free beds in the region
'crd.free_of'              => 'ɛda hɔ wɔ {total} mu',   // EN: free of {total}
'crd.count_hospitals'      => 'Ayaresabea: {n}',   // EN: Hospitals: {n}
'crd.count_divert'         => 'Wɔwɔ Divert so: {n}',   // EN: On Divert: {n}
'crd.count_stale'          => 'Wɔnyɛɛ no foforo dɔnhwerew 2: {n}',   // EN: Not updated for 2 hours: {n}
'crd.count_on_way'         => 'Ɛreba: {n}',   // EN: On the way: {n}
'crd.hospitals_title'      => 'Ayaresabea',   // EN: Hospitals
'crd.none'                 => 'Ayaresabea biara a wɔapene so nni mantam yi mu da.',   // EN: No approved hospitals in this region yet.
'crd.problem.divert'       => 'Ɛwɔ Divert so',   // EN: On Divert
'crd.problem.no_emergency' => 'Ntɛmpɛ mpa biara nni hɔ',   // EN: No free Emergency bed
'crd.problem.stale'        => 'Ebia mpa ho nsɛm no akyɛ',   // EN: Bed information may be old
'crd.divert_until'         => '(kosi {time})',   // EN: (until {time})
'crd.surge'                => '+{n} surge',   // EN: +{n} surge
'crd.no_wards'             => 'Wɔnnya nhyehyɛɛ ward biara',   // EN: No wards set up yet
'crd.updated'              => 'Mpa ho nsɛm: {time}',   // EN: Beds updated: {time}
'crd.never'                => 'da',   // EN: never
'crd.on_way'               => 'Ɛreba: {n}',   // EN: {n} on the way

// --- Regional coordinator: alerts and other regions (part 5B), added Dec 2026 ---
// DRAFT: every line below must be checked by a native Twi speaker. "handover" stays in English on purpose (staff word).
'crd.title_other'              => 'Ayaresabea a ɛwɔ mantam yi mu',   // EN: Hospitals in this region
'crd.view_region'              => 'Hwɛ mantam',   // EN: View region
'crd.your_region'              => '{region} (wo mantam)',   // EN: {region} (your region)
'crd.view_only'                => 'Worehwɛ {region}, nanso ɛnyɛ wo mantam. Wobɛtumi ahwɛ, nanso ne kɔkɔbɔ kɔ ne sohwɛfo ankasa hɔ.',   // EN: You are viewing {region}, which is not your region. You can look, but its alerts go to its own coordinator.
'crd.err.no_region'            => 'Mantam biara nni akawnt yi ho. Ka kyerɛ system admin na ɔmfa bi nhyɛ mu.',   // EN: This coordinator account has no region yet. Ask a system admin to set one.
'crd.alerts_title'             => 'Kɔkɔbɔ ({n} foforo)',   // EN: Alerts ({n} new)
'crd.alerts_none'              => 'Kɔkɔbɔ biara nni hɔ. Ɛba ha bere a kuw anhu ayaresabea biara, anaasɛ ayaresabea annye handover so.',   // EN: No alerts. They appear here when a crew finds no hospital, or a hospital does not answer a handover.
'crd.seen'                     => 'Mahu',   // EN: Seen
'crd.seen_all'                 => 'Hyɛ ne nyinaa nsow sɛ mahu',   // EN: Mark all as seen
'crd.alert.unmatched'          => 'Kuw bi anhu ayaresabea biara wɔ 50 km mu',   // EN: A crew found no hospital within 50 km
'crd.alert.handover_unclaimed' => 'Wɔnnyee handover so simma 5',   // EN: Handover not answered for 5 minutes
'crd.alert.ward'               => 'Deɛ ɛhia: {ward}',   // EN: Needed: {ward}
'crd.alert.call_hospital'      => 'Frɛ ayaresabea no: {phone}',   // EN: Call the hospital: {phone}
'crd.alert.crew'               => 'Kuw: {crew}',   // EN: Crew: {crew}


// --- NBS officer: national blood board (nbs/index.php, part 6A), added Jan 2027 ---
// DRAFT: every line below must be checked by a native Twi speaker. "National Blood Service" (a name) and "reserve" stay in English on purpose.
'nav.nbs_board'      => 'Mogya a ɛwɔ hɔ',   // EN: Blood stock
'nbs.kicker'         => 'National Blood Service',   // EN: National Blood Service
'nbs.title'          => 'Mogya a ɛwɔ Ghana nyinaa',   // EN: Blood stock across Ghana
'nbs.subtitle'       => 'Mogya ahorow biara dodoɔ wɔ ayaresabea mogya korabea biara. Korabea a mogya bi asa, aduru reserve, anaa wɔnyɛɛ no foforo da mu no wɔ soro.',   // EN: Units of each blood type at every hospital blood bank. Blood banks that are out, at their safety reserve, or not updated for a day are at the top.
'nbs.load_err'       => 'Yɛantumi anyi mogya nsɛm no amma. Yɛresan asɔ ahwɛ…',   // EN: Could not load the blood stock. Trying again…
'nbs.all_ghana'      => 'Ghana nyinaa',   // EN: All of Ghana
'nbs.totals_title'   => 'Mogya a wobetumi de adi dwuma, ne su biara',   // EN: Usable units by blood type
'nbs.units_total'    => '{n} wɔ hɔ',   // EN: {n} in stock
'nbs.banks_out'      => 'Asa wɔ: {n}',   // EN: Out at: {n}
'nbs.note_usable'    => 'Deɛ wobetumi de adi dwuma kyerɛ deɛ ɛboro korabea biara reserve so. Wɔde reserve no sie ma ntɛmpɛ wɔ saa ayaresabea no.',   // EN: Usable means above each blood bank's safety reserve. The reserve is kept back for emergencies at that hospital.
'nbs.count_banks'    => 'Mogya korabea: {n}',   // EN: Blood banks: {n}
'nbs.count_problems' => 'Ɛhia sɛ wohwɛ: {n}',   // EN: Need attention: {n}
'nbs.count_stale'    => 'Wɔnyɛɛ no foforo da mu: {n}',   // EN: Not updated for a day: {n}
'nbs.banks_title'    => 'Mogya korabea',   // EN: Blood banks
'nbs.none'           => 'Mogya korabea biara nni ha da.',   // EN: No blood banks in this area yet.
'nbs.flag.out'       => '{types} asa',   // EN: Out of {types}
'nbs.flag.critical'  => 'Aduru reserve: {types}',   // EN: At reserve: {types}
'nbs.flag.stale'     => 'Ebia nɔma no akyɛ',   // EN: Numbers may be old
'nbs.reserve'        => 'reserve {n}',   // EN: reserve {n}
'nbs.updated'        => 'Mogya nsɛm: {time}',   // EN: Stock updated: {time}

// --- Blood requests: blood bank asks NBS for blood (part 6B), added Jan 2027 ---
// DRAFT: every line below must be checked by a native Twi speaker. "NBS", "National Blood Service" (names), "units" and "hospital admin" stay in English on purpose.
'breq.title'              => 'Bisa NBS mogya',   // EN: Ask NBS for blood
'breq.subtitle'           => 'Wo mogya resa? Bisa National Blood Service ma wɔmfa bi mmrɛ wo. Sɛ mogya no du a, mia Yɛanya na yɛde bɛka wo mogya ho.',   // EN: Running low? Ask the National Blood Service for more. When the blood arrives, press Received and it is added to your stock.
'breq.type'               => 'Mogya su',   // EN: Blood type
'breq.units'              => 'Units (1 kosi {max})',   // EN: Units (1 to {max})
'breq.urgency'            => 'Ɛhia no ntɛm sɛn?',   // EN: How soon?
'breq.urgent'             => 'Ntɛm',   // EN: Urgent
'breq.routine'            => 'Ɛnhia ntɛm',   // EN: Routine
'breq.note'               => 'Nsɛm ma NBS (sɛ wopɛ a)',   // EN: Note for NBS (optional)
'breq.note_hint'          => 'Sɛ nhwɛsoɔ no: ayarefoɔ baanu retwɛn oprehyɛn',   // EN: For example: two patients waiting for surgery
'breq.submit'             => 'Soma adesrɛ no kɔ NBS',   // EN: Send request to NBS
'breq.yours'              => 'Wo adesrɛ',   // EN: Your requests
'breq.none'               => 'Adesrɛ biara nni hɔ da.',   // EN: No requests yet.
'breq.n_units'            => '{n} units',   // EN: {n} units
'breq.status.open'        => 'Ɛretwɛn NBS',   // EN: Waiting for NBS
'breq.status.sending'     => 'NBS resoma units {n}. Sɛ ɛdu a, mia Yɛanya.',   // EN: NBS is sending {n} units. Press Received when they arrive.
'breq.status.received'    => 'Yɛanya units {n}',   // EN: Received {n} units
'breq.status.cancelled'   => 'Wɔatwa mu',   // EN: Cancelled
'breq.status.declined'    => 'NBS antumi ansoma: {reason}',   // EN: NBS could not send: {reason}
'breq.received'           => 'Yɛanya',   // EN: Received
'breq.received_confirm'   => 'Fa {type} units {n} ka wo mogya ho? Mia eyi bere a mogya no wɔ wo fridge mu nkutoo.',   // EN: Add {n} units of {type} to your stock? Only press this when the blood is in your fridge.
'breq.cancel_confirm'     => 'Twa wo {type} adesrɛ no mu?',   // EN: Cancel your request for {type}?
'breq.ok.create'          => 'Wɔasoma adesrɛ no akɔ NBS: {type} units {units}.',   // EN: Request sent to NBS: {units} units of {type}.
'breq.ok.cancel'          => 'Wɔatwa {type} adesrɛ no mu.',   // EN: Request for {type} cancelled.
'breq.ok.received'        => 'Wɔde {type} units {units} aka ho. Seesei wowɔ {stock}.',   // EN: {units} units of {type} added. You now have {stock}.
'breq.ok.send'            => 'Wɔakyerɛ sɛ ɛreba: {type} units {units}.',   // EN: Marked as sending: {units} units of {type}.
'breq.ok.decline'         => 'Wɔapow {type} adesrɛ no.',   // EN: Request for {type} declined.
'breq.err.type'           => 'Yi mogya su bi.',   // EN: Choose a blood type.
'breq.err.units'          => 'Units no ɛsɛ sɛ ɛyɛ 1 kosi 50.',   // EN: Units must be between 1 and 50.
'breq.err.urgency'        => 'Yi Ntɛm anaa Ɛnhia ntɛm.',   // EN: Choose urgent or routine.
'breq.err.note'           => 'Nsɛm no asen so (nkyerɛwde 200 pɛ).',   // EN: The note is too long (200 letters at most).
'breq.err.reason'         => 'Ka deɛ enti a worentumi nsoma no.',   // EN: Say why you cannot send it.
'breq.err.duplicate'      => 'Wowɔ adesrɛ bi dada ma saa mogya su yi. Twɛn, anaa twa no mu kane.',   // EN: You already have a request for this blood type. Wait for it, or cancel it first.
'breq.err.gone'           => 'Yɛanhu saa adesrɛ yi.',   // EN: This request was not found.
'breq.err.changed'        => 'Saa adesrɛ yi asesa seesei ara. Yɛayɛ list no foforo.',   // EN: This request just changed. The list has been refreshed.
'breq.err.no_hospital'    => 'Saa mogya korabea account yi nni ayaresabea. Bisa wo hospital admin.',   // EN: This blood bank account has no hospital. Ask your hospital admin.
'breq.err.load'           => 'Biribi ankɔ yie. Yɛsrɛ wo, san sɔ hwɛ.',   // EN: Something went wrong. Please try again.
'nbs.req_title'           => 'Mogya adesrɛ ({n} retwɛn)',   // EN: Blood requests ({n} waiting)
'nbs.req_none'            => 'Adesrɛ biara nni hɔ. Mogya korabea bisa wɔ ha bere a wɔn mogya resa.',   // EN: No requests. Blood banks ask here when they run low.
'nbs.req_has'             => 'Ɔwɔ {type} {n} seesei',   // EN: Has {n} of {type} now
'nbs.req_send_units'      => 'Units a wobɛsoma',   // EN: Units to send
'nbs.req_send'            => 'Yɛresoma',   // EN: Sending
'nbs.req_send_confirm'    => 'Kyerɛ sɛ {type} units {n} rekɔ {hospital}?',   // EN: Mark {n} units of {type} as on the way to {hospital}?
'nbs.req_sent'            => 'Yɛresoma units {n}, yɛretwɛn ayaresabea no ma wɔaka sɛ aba',   // EN: Sending {n} units, waiting for the hospital to confirm
'nbs.req_decline'         => 'Pow',   // EN: Decline
'nbs.req_why'             => 'Adɛn?',   // EN: Why?
'nbs.req_why_hint'        => 'Sɛ nhwɛsoɔ no: O- nni hɔ wɔ nkyɛn',   // EN: For example: no O- in stock nearby

];