<?php
// lang/ee.php — Ewe. Public words only (Mimi's section + wards).
// TEMPLATE for a native speaker to fill in: replace each '' with the translation.
// Empty lines are skipped, so the English word shows until it is filled in (nothing breaks).
// Keep {n}, {time} etc. exactly as they are. Staff/ambulance words stay in English on purpose.
$words = [

  // --- Shared buttons and messages ---
  'ui.yes' => 'Ẽ',
  'ui.cancel' => 'Te fli ɖe eme',
  'ui.back' => 'Trɔ yi megbe',
  'ui.close' => 'Tsɔ',
  'ui.call' => 'Yɔyɔ',
  'ui.directions' => 'Mɔfiamewo',
  'ui.offline' => 'Mèle internet dzi o. Nyatakaka mamlɛtɔ siwo wodzra ɖo la ɖeɖefia.',
  'err.server' => 'Nane gblẽ. Taflatse gadze agbagba ake.',
  'err.offline' => 'Internet kadodo aɖeke meli o.',
  'nav.language' => 'Gbegbɔgblɔ',
  'nav.login' => 'Ge ɖe eme',
  'nav.logout' => 'Do le eme',
  'nav.find_bed' => 'Di aba',
  'theme.toggle' => 'Trɔ viviti ƒe nɔnɔme',
  'nav.menu' => 'Menu vevitɔ',
  'nav.search' => 'Di aba',
  'nav.ambulance' => 'Ambulance',
  'nav.bedboard' => 'Abati ƒe ʋuƒo',
  'nav.incoming' => 'Ele vavam',
  'nav.theme' => 'Trɔ kekeli alo viviti ƒe nɔnɔme',
    'nav.bloodbank' => 'Ʋudzraɖoƒe',   // EN: Blood bank

  'conf.live' => 'Agbe',
  'conf.recent' => 'Nyitsɔ laa',
  'conf.uncertain' => 'Kakaɖedzi mele eŋu o · yɔ do ŋgɔ',

  'pub.search.title' => 'Di aba femaxee si te ɖe ŋuwò',
  'pub.search.nhis_only' => 'Dziɖuɖu & NHIS ɖeɖeko',
  'pub.search.none' => 'Womekpɔ aba femaxee aɖeke le teƒe si te ɖe afima ŋu o. Te ward bubu kpɔ alo nàƒo ka na 112.',
  'pub.card.free.one' => '{n} aba femaxee',
  'pub.card.free.other' => '{n} abatiwo femaxee',
  'pub.card.updated' => 'Wowɔ yeye {time} min va yi',

  'pub.search.gps_wait' => 'Afisi nèle didi...',
  'pub.search.gps_ok' => 'Mele kɔdzi siwo te ɖe ŋuwò fiam',
  'pub.search.gps_fail' => 'Míete ŋu ke ɖe afi si nèle ŋu o. Ŋlɔ wò du:',
  'pub.search.gps_town' => 'Wole kɔdzi siwo te ɖe {town} ŋu fiam',
  'pub.search.town' => 'Wò du',
  'pub.search.ward' => 'Beléle ka ƒomevie?',
  'pub.search.service' => 'Ele be wòanɔ esi',
  'pub.search.any' => 'Nusianu',
  'pub.search.nhis' => 'Dziɖuɖu kple NHIS kɔdziwo ɖeɖeko',
  'pub.card.dist' => '{km} km · abe {min} min',
  'pub.card.soon' => '{n} ateŋu anye femaxee le gaƒoƒo 2 me',

  'pub.hero.tag' => 'Mlɔƒe ƒe Kadodo Ghana',
  'pub.hero.title_a' => 'Di a',
  'pub.hero.title_free' => 'femaxee',
  'pub.hero.title_b' => 'kɔdzi ƒe aba si te ɖe ŋuwò',
  'pub.hero.point_live' => 'Mlɔƒe yeyewo le ɣeyiɣi ŋutɔŋutɔ me',
  'pub.hero.point_near' => 'Kɔdzi siwo te ɖe afima ŋu',
  'pub.hero.point_nhis' => 'Dziɖuɖu & NHIS ƒe tiatiawɔblɔɖe',
  'pub.search.nhis_hint' => 'Beléle na ame si ƒe asi bɔbɔ gbã',
  'pub.search.town_ph' => 'Ge ɖe wò du me',
  'pub.results.title' => 'Kɔdzi siwo te ɖe afima ŋu',
  'pub.results.sub' => 'Di beléle si li si te ɖe ŋuwò',
  'pub.results.live' => 'Agbe me tsonu',
  'pub.urgent.title' => 'Èhiã beléle kpata?',
  'pub.urgent.text' => 'Xɔ kpekpeɖeŋu le beléle kpata gbɔ ɖoɖo me.',
  'pub.urgent.call' => 'Ƒo ka na ame 112',

  'help.button' => 'Xɔ kpekpeɖeŋu fifia',
  'help.hold' => 'Lée ɖe asi sɛkɛnd 3',

    'help.holding' => 'Ganɔ lée ɖe asi...',   // EN: Keep holding…  (DRAFT: speaker to check)
  'help.too_early' => 'Cɔ asi ɖa kaba akpa. Lée ɖe asi sɛkɛnd 3.',   // EN: Released too early. Hold for 3 seconds.  (DRAFT: speaker to check)
  'help.sending' => 'Wole afi si nèle ɖom ɖa...',   // EN: Sending your location…  (DRAFT: speaker to check)
    'help.sent' => 'Woɖo wò kpekpeɖeŋu ƒe biabia ɖa.',   // EN: Help request sent.  (DRAFT: speaker to check)
  'help.texted.one' => 'Woɖo nyatakaka ɖa na ame 1.',   // EN: 1 emergency contact was texted.  (DRAFT: speaker to check)
  'help.texted.other' => 'Woɖo nyatakaka ɖa na ame {n}.',   // EN: {n} emergency contacts were texted.  (DRAFT: speaker to check)
  'help.no_gps' => 'Míete ŋu ke ɖe afi si nèle ŋu o. Taflatse, yɔ 112.',   // EN: We could not get your location. Please call 112.
  'help.outside' => 'Afi si nèle la mele Ghana me o. Taflatse, yɔ 112.',   // EN: Your location looks outside Ghana. Please call 112.  (DRAFT: speaker to check)
  'help.too_many' => 'Èbia kpekpeɖeŋu zi geɖe akpa. Taflatse, yɔ 112.',   // EN: Too many requests. Please call 112.  (DRAFT: speaker to check)
  'help.fail' => 'Míete ŋu ɖo biabia la ɖa o. Taflatse, yɔ 112.',   // EN: We could not send the request. Please call 112.  (DRAFT: speaker to check)
  'help.call112' => 'Yɔ 112 fifia',   // EN: Call 112 now

  'ward.general' => 'Amegã',

  'footer.tagline' => 'Amewo ƒe kadodo kple beléle si li, kabakaba wu.',
  'footer.sub' => 'Kpe asi ɖe belélename ƒe ɖoɖowɔwɔ ŋu le Ghana katã.',
  'footer.call' => 'Yɔyɔ',
  'footer.emergency' => 'Kpekpeɖeŋunana kpata',
  'footer.explore' => 'Dzro BedLink me',
  'footer.find_desc' => 'Di beléle si li',

  'err.403.title' => 'Màteŋu aʋu axa sia o',
  'err.403.text' => 'Axa sia nye zãla ƒomevi bubu tɔ. Ne èsusu be vodadae nye esia la, te ɖe wò kɔdzidzikpɔla ŋu.',
  'err.403.home' => 'Yi ɖadi aba',
  'err.403.login' => 'Ge ɖe eme kple akɔnta bubu',


  // === P2: Jeff — dɔnɔdzikpɔʋu kple dɔwɔlawo === 
// --- Dɔnɔdzikpɔƒe ƒe aƒeme (AMB-01) --- . 
  'amb.ward' => 'Dɔwɔƒe hiã',
  'amb.needs' => 'Hiahiãwo',
  'amb.blood' => 'Ʋu hiã',
  'amb.blood_type' => 'Ʋu ƒe ƒomevi',
  'amb.units' => 'Ʋu ƒe akpawo',
  'amb.town' => 'Du alo dzesi',
  'amb.need_location' => 'Míehiã wò teƒe be míadi kɔdzi.',
  'amb.gps_wait' => 'Wò teƒe didi...',
  'amb.gps_ok' => 'GPS ± {m} m',
  'amb.gps_fail' => 'GPS aɖeke meli o. Ŋlɔ wò du alo dzesi aɖe:',
  'amb.gps_town' => '{town} zazã',
  'amb.choose_town' => 'Tia wò du alo dzesi',
  'amb.title' => 'Di kɔdzi nyuitɔ kekeake',
  'amb.subtitle' => 'Tia nusi wò dɔnɔa hiã',
  'amb.find' => 'Di kɔdzi nyuitɔ kekeake',
  'amb.hero_alt' => 'Bedlink ƒe dɔnɔdzikpɔʋu kpata',
  'amb.units_less' => 'Ðe ʋu ƒe akpawo dzi kpɔtɔ',
  'amb.units_more' => 'Dzi ʋu ƒe xexlẽme ɖe edzi',

  'ward.emergency' => 'Nudzɔdzɔ kpata',
  'ward.maternity' => 'Vidzidzi',
  'ward.icu' => 'ICU',
  'ward.children' => "Ðeviwo tɔ",

  'svc.ct_scan' => 'CT-dɔdamɔnu',
  'svc.trauma_surgery' => 'Afɔku ƒe ʋuʋu.',

  'svc.icu' => 'ICU',

  // --- Nusiwo sɔ + Ðo kpe edzi be wolé ɖe asi (AMB-02) --- 
  'amb.results_title' => 'Kɔdzi nyuitɔwo kekeake na wò',
  'amb.eta' => '{min} min ƒe didime',
  'amb.beds.one' => 'Abati 1 femaxee',
  'amb.beds.other' => '{n} aba femaxee',
  'amb.updated' => 'wowɔ asitɔtrɔ le {min} min va yi',
  'amb.hold' => 'Lé aba & xlɔ̃ nu kɔdzi',
  'amb.confirm_hold' => 'Ðo kpe asiléle dzi',
  'amb.blood_hold' => 'Azɔ hã léle {units} units ƒe {type} ʋu',
  'amb.no_match' => 'Womewɔ ɖeka le {km} km. me o.',
  'amb.no_blood' => 'Ʋu aɖeke mehiã o',
  'amb.no_blood_nearby' => 'Ʋu ma ƒomevi aɖeke mele teƒe si te ɖe afima ŋu o.',
  'amb.widen' => 'Kkeke didi ɖe enu',
  'amb.coordinator_told' => 'Wogblɔe na nutome ƒe ɖoɖowɔla.',

  // --- Nuwo tsɔtsɔ de asi na ame (AMB-03) --- . 
  'ho.triage' => 'Tɔtrɔ',
  'ho.not_measured' => 'Womedzidze naneke haɖe o',
  'ho.treatment' => 'Atikewɔwɔ si wona',
  'ho.notes' => 'Nyatakakawo',
  'ho.no_names' => 'Dɔdaƒe ŋuti nuŋlɔɖiwo ɖeɖeko. Mègaŋlɔ ŋkɔ alo ID xexlẽdzesi gbeɖe o.',
  'ho.send' => 'Dɔ ɖe kɔdzi',
  'ho.skip' => 'Trɔ asi le asiɖeɖe le eŋu',
  'ho.need_triage' => 'Tia vovototodedeameme ƒe amadede gbã.',
  'ho.need_treatment' => 'Tia atikewɔwɔ, alo "Aɖeke meli o".',

   'triage.red' => 'Red',       // kept in English for clinical safety
  'triage.yellow' => 'Yellow', // kept in English for clinical safety
  'triage.green' => 'Green',   // kept in English for clinical safety
  'triage.none' => 'Womewɔ triage o',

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

  // --- Mɔzɔzɔ (AMB-04) --- . 
  'trip.held_for' => 'Abati si wolé na',
  'trip.navigate' => 'Tsɔe',
  'trip.start' => 'Dze mɔzɔzɔ gɔme',
  'trip.arrived' => 'Míeɖo',
  'trip.cancel' => 'Te fli ɖe mɔzɔzɔa me',
  'trip.confirm_cancel' => 'Te fli ɖe mɔzɔzɔ sia me eye nàɖe asi le aba la ŋua?',
  'trip.rejected' => 'Kɔdzi gblɔ be ao: {reason}',
  'trip.diverting' => 'Kɔdzi sia le mɔ trɔm fifia.',
  'trip.hold_instead' => 'Lé {name} ({min} min) ɖe eteƒe',

  'stage.pending' => 'Wodɔ ɖa',
  'stage.accepted' => 'Woxɔe',
  'stage.in_transit' => 'Le mɔ dzi',
  'stage.arrived' => 'Eva ɖo',

  'tick.sent' => 'Woɖoe ɖa',
  'tick.seen' => 'Ekpɔe',
  'tick.ready' => 'Team dzra ɖo',
  'tick.none' => 'Womeɖo asiɖeɖe le ame ŋu haɖe o',

  // --- Abatidzivɔ (NUR-01) --- . 
  'bed.ward' => 'Awuƒe',
  'bed.scan' => 'Skan aba',
  'bed.free' => 'Femaxee',
  'bed.occupied' => 'Woxɔe',
  'bed.cleaning' => 'Dzadzɛnyenye',
  'bed.held' => 'Wolée',
  'bed.held_explain' => 'Wolée na dɔnɔdzikpɔʋu si gbɔna. Etrɔna le eɖokui si ne wova ɖo alo te fli ɖe eme.',
  'bed.saved' => '{label} nye {status} fifia',
  'bed.synced' => 'Wowɔ ɖeka kple {s} s va yi',

  // --- Mɔɖeɖe ɖe nu ŋu (NUR-M1 / NUR-M2) --- . 
  'divert.title' => 'Trɔ mɔ na dɔnɔdzikpɔʋuwo',
  'divert.label' => 'Tɔtrɔ',
  'divert.on' => 'Tɔtrɔ yi teƒe bubu le ON',
  'divert.turn_on' => 'Trɔ mɔɖeɖe ɖe nu ŋu',
  'divert.confirm_off' => 'Tsi mɔɖeɖe ɖe nu ŋua?',
  'divert.how_long' => 'Ɣeyiɣi didi kae?',
  'divert.until_off' => 'Va se ɖe esime matsie',
  'divert.reason' => 'Susu',
  'divert.full' => 'Kɔdzi yɔ fũ',
  'divert.no_staff' => 'Ati aɖeke meli o',
  'divert.equipment_down' => 'Dɔwɔnuwo le anyigba',
  'divert.other' => 'Ame bubu',
  'divert.crews_alerted.one' => 'Woxlɔ̃ nu dɔnɔdzikpɔʋu ƒe dɔwɔlawo 1',
  'divert.crews_alerted.other' => '{n} dɔnɔdzikpɔlawo xlɔ̃ nu',

  // --- Ame si va (NUR-03 / NUR-04) --- . 
  'inc.title' => 'Dɔnɔ siwo gbɔna',
  'inc.new' => 'Dɔnɔ yeye gbɔna',
  'inc.tap_for_sound' => 'Zi afi sia afi zi ɖeka be nàʋu ɣlidodoa.',
  'inc.eta' => '{min} min · {km} km',
  'inc.no_gps' => 'GPS aɖeke metso dɔnɔdzikpɔʋua gbɔ o',
  'inc.bed' => 'Abati {bed}',
  'inc.five_min' => 'medidi wu miniti 5 o',
  'inc.not_measured' => 'Womedzidze nu veviwo o',
  'inc.treatment' => 'Atikewɔwɔ: {what}',
  'inc.accept' => 'Lɔ̃ ɖe edzi',
  'inc.reject' => 'Gbe ({s} s)',
  'inc.reject_why' => 'Nukatae nèle gbegbem?',
  'inc.r_no_bed' => 'Abati aɖeke meli o',
  'inc.r_no_staff' => 'Ati aɖeke meli o',
  'inc.r_equipment' => 'Dɔwɔnuwo ƒe kuxi',
  'inc.got_it' => "Mexɔe",
  'inc.claimed' => 'Èle dɔnɔ sia gbɔ kpɔm.',
  'inc.claimed_by' => '{name} ye kpɔ egbɔ',
  'inc.done_accept' => 'Woxɔe',
  'inc.done_reject' => 'Wogbe',

  'shift.title' => 'Trɔ tɔtrɔ ƒe ɖaseɖigbalẽ',
  'shift.beds' => 'Abatiwo',
  'shift.held' => 'Womateŋu atrɔ aba siwo wolé ɖe asi le afisia o.',
  'shift.equipment' => 'Dɔwɔnuwo ƒe dɔwɔwɔ',
  'shift.specialists' => 'Eŋutinunyala siwo le dɔ wɔm',
  'shift.summary' => 'Tɔtrɔwo ƒe kpukpui',
  'shift.nothing' => 'Tɔtrɔ aɖeke meli o',
  'shift.skipped' => 'Wodzo',
  'shift.submit' => 'Dzra tɔtrɔ yeye ɖo',
  'shift.changes.one' => 'Tɔtrɔ 1',
  'shift.changes.other' => '{n} tɔtrɔwo',

  'eq.ct_scan' => 'CT-mɔ̃',
  'eq.xray' => 'X-ray',
  'eq.ventilator' => 'Yagbɔgbɔmɔ̃',
  'eq.fefewɔƒe' => 'Fefewɔƒe',
  'eq.oxygen_plant' => 'Oxygen numiemie',

  'sp.surgeon' => 'Amekola',
  'sp.obstetrician' => 'Vidzidziŋutinunyala',
  'sp.anaesthetist' => 'Alɔ̃dɔdɔ ƒe atikewɔla',
  'sp.paediatrician' => 'Ðeviwo ƒe dɔdala',

  // --- Ʋudzraɖoƒe (BLD-01) --- . 
  'blood.saved' => '{type} wowɔ yeyee ɖe {n}',

  // --- Wotsɔe kpe ɖe eŋu na ambulance ƒe axawo: emetsonuwo, mɔzɔzɔ, asiɖeɖe le ame ŋu (Jeff) --- 
  'trip.title' => 'Mɔzɔzɔ si le dɔ dzi',
  'trip.bed_code' => 'Mlɔƒe: {code}',
  'trip.call_hospital' => 'Yɔyɔ',
  'trip.progress_label' => 'Lé ɣeyiɣidzidzenu kple mɔzɔzɔ ƒe afɔɖeɖewo',
  'trip.handover_status' => 'Adzɔxexe ƒe Nɔnɔme',
  'trip.actions_label' => 'Mɔzɔzɔ ƒe nuwɔnawo',
 'amb.radius_km' => '{km} km',
  'amb.eta_label' => 'ETA',
  'amb.beds_label' => 'Abatiwo',
  'amb.updated_label' => 'Wowɔ asitɔtrɔ',
  'ho.title' => 'Adzɔxexe',
  'ho.subtitle' => 'Ðo kpe asiɖeɖe le nu ŋu ŋuti nyatakakawo le ete be nàwu asitɔtrɔa nu.',
  'ho.held_title' => 'Wolé aba dzidzedzetɔe!',
  'ho.held_sub' => 'Woxlɔ̃ nu kɔdzia eye wole dzadzram ɖo ɖe wò vava ŋu.',
  'ho.reference' => 'Nufiame',
  'ho.transfer_details' => 'Tɔtrɔ ŋuti nyatakakawo',
  'ho.hospital_details' => 'Dɔdzikpɔƒe Ŋuti Nyatakakawo',
  'ho.hospital_img_alt' => 'Kɔdzixɔ xɔm',
  'ho.beds_reserved' => 'Wodzra abawo ɖo',
  'ho.blood_reserved' => 'Ʋu si wodzra ɖo',
  'ho.patient_details' => 'Dɔnɔ Ŋuti Nyatakakawo',
  'ho.patient_id' => 'Dɔnɔ ƒe ID',
  'ho.services' => 'Dɔwɔƒewo',
  'ho.summary_status' => 'Nɔnɔme si wotsɔ na amewo ƒe kpukpui',
  'ho.handover_time' => 'Ɣeyiɣi si wotsɔ de asi na ame',
  'ho.eta_live' => 'Le mɔzɔzɔ me',
  'ho.status_label' => 'Nɔnɔme',
  'ho.coordinator_alert' => 'Dɔwɔƒe ƒe Nuxlɔ̃ame',
  'ho.print_summary' => 'Ta Kpuie',
  'ho.return_dashboard' => 'Trɔ yi Dashboard gbɔ',
  'ho.need_complaint' => 'Ŋlɔ kuxi vevitɔa hafi nàɖoe ɖa.',
  'ho.sent_at' => 'Wodɔe le {time}',
  'ho.draft_saved' => 'Wodzra nuŋɔŋlɔa ɖo ɖe teƒea le {time} me. Agate kpɔ ake ne ele Internet dzi.',
  'ho.offline_saved' => 'Network madeamedzi: wodzrae ɖo abe draft ene. Gbugbɔ dze agbagba ne èle Internet dzi.',
  'ho.confirm_arrive' => 'Ðo kpe vava kple asiɖeɖe le eŋu dzi? Abati si wolé ɖe asi la ava zu ame si me amewo le.',
  'ho.arrived_ok' => 'Nutsɔtsɔ na amewo wu enu. Amewo le aba dzi fifia.',
  'ho.cancelled_ok' => 'Woɖe asi le mɔzɔzɔa ŋu eye woɖe asi le aba ŋu.',
  'trip.cancel_reason' => 'Ambulance dɔwɔlawo te fli ɖe eme',
  'trip.ended' => 'Mɔzɔzɔ sia wu enu. Nuléƒea vɔ alo wotu.',
  'trip.no_reason' => 'Wometsɔ susu aɖeke na o',
  'ho.none' => 'Ame aɖeke meli o',
  'ho.already_sent' => 'Woɖo asiɖeɖe le nu ŋu xoxo ɖe mɔzɔzɔ sia ta.',
  'ho.form_title' => 'Dɔ asiɖeɖe le dɔ ŋu ɖe kɔdzi',
  'ho.age' => 'Ƒe si wotsɔ ƒo ƒui',
  'ho.sex' => 'Gbɔdɔdɔ',
  'ho.sex_unknown' => 'Womenya o',
  'ho.sex_female' => 'Nyɔnu',
  'ho.sex_male' => 'Ŋutsu',
  'ho.complaint' => 'Kuxi vevitɔ',
  'ho.vitals' => 'Vitals (gblẽe ɖi ƒuƒlu ne womedzidzee o)',
  'ho.pulse' => 'Pulse (ƒoƒo le miniti ɖeka me)',
  'ho.bp' => 'Ʋu ƒe sisi (e.g. 120/80)',
  'ho.resp' => 'Yagbɔgbɔ ƒe agbɔsɔsɔme (le miniti ɖeka me)',
  'ho.spo2' => 'Oxygen ƒe agbɔsɔsɔ SpO2 (%)',
  'ho.temp' => 'Dzoxɔxɔ (°C)',
  'ho.gcs' => 'GCS (3 vaseɖe 15)',
  'ho.retry_send' => 'Gbugbɔ dze agbagba be yeaɖoe ɖa',
  'ho.back_to_trip' => 'Trɔ yi mɔzɔzɔ gbɔ',
  'ho.too_late' => 'Ne mɔzɔzɔa gakpɔtɔ le mɔ dzi ko hafi woateŋu aɖo asiɖeɖe le eŋu.',
  'trip.send_handover' => 'Dɔ asiɖeɖe le ame ŋu',

  // --- Abatidzikpɔƒe (dɔwɔlawo/abadzivɔ.php) (Jeff) --- 
  'bb.title' => 'Abatidzikpɔƒe',
  'bb.subtitle' => 'Abati gbagbe ƒe nɔnɔme na {hospital}',
  'bb.subtitle_default' => 'Abati gbagbe ƒe nɔnɔme na wò kɔdzi',
  'bb.role_badge' => 'Dɔwɔla Gãwo',
  'bb.toolbar_label' => 'Abatidzikpɔmɔ̃wo',
  'bb.ward' => 'Dɔwɔƒe',
  'bb.loading' => 'Wole abawo tsɔm...',
  'bb.load_failed' => 'Mete ŋu tsɔ abawo o. Kpɔ wò kadodoa ɖa.',
  'bb.no_wards' => 'Womeɖo dɔnɔdzikpɔƒe aɖeke na kɔdzi sia haɖe o.',
  'bb.no_beds' => 'Abati aɖeke mele xɔ sia me haɖe o.',
  'bb.scan_qr' => 'Kpɔ QR',

  'bb.qr_title' => 'Di aba',
  'bb.qr_label' => 'QR ƒe kɔda alo aba ƒe ŋkɔ',
  'bb.qr_find' => 'Di aba',
  'bb.qr_not_found' => 'Abati aɖeke mele kɔdzi sia si sɔ kple kɔda ma o.',
  'bb.qr_many' => 'Ŋkɔ ma le aba siwo wu ɖeka ŋu. Zã QR-dzesi la.',
  'bb.divert_label' => 'Trɔ asi le nu ŋu (Ŋutete Blibo)',
  'bb.divert_help_label' => 'Nukae divert wɔna?',
  'bb.divert_help' => 'Trɔ ne kɔdzi sia yɔ fũ. Woaɖo dɔnɔdzikpɔʋuwo ɖe kɔdzi si kplɔe ɖo si te ɖe wo ŋu wu.',
  'bb.divert_confirm' => 'Trɔ asi le Mɔɖeɖea ŋu? Woadzudzɔ dɔnɔdzikpɔʋuwo ɖoɖo ɖe kɔdzi sia.',
  'bb.divert_on' => 'Divert le dɔ wɔm',
  'bb.divert_off' => 'Tɔtrɔ le mɔ bubu nu',
  'bb.divert_failed' => 'Mete ŋu trɔ Mɔɖeɖe o. Gate kpɔ ake.',
  'bb.synced_at' => 'Wowɔ ɖeka mamlɛtɔ: {time}',
  'bb.refresh' => 'Gbugbɔ yeye',
  'bb.free_beds' => 'Abati Femaxee',
  'bb.occupied_beds' => 'Abati siwo woxɔna',
  'bb.held_ambulance' => 'Wolé (Ambulance)',
  'bb.ward_beds' => 'Abatiwo - {ward}',
  'bb.free' => 'Femaxee',
  'bb.occupied' => 'Woxɔe',
  'bb.cleaning' => 'Dzadzɛnyenye',
  'bb.held' => 'Wolée',
  'bb.held_locked' => 'Wolée (Wotue)',
  'bb.held_for' => 'Wolée na {unit}',
  'bb.unit_unknown' => 'ambulance',
  'bb.eta_min' => 'ETA: {min} min',
  'bb.hold_left' => 'Hold wu enu le {min} min me',
  'bb.locked_msg' => 'Wolé aba sia na dɔnɔdzikpɔʋu si gbɔna eye womateŋu atrɔe o.',
  'bb.select_bed' => 'Tia aba aɖe be nàwɔ eƒe nɔnɔme yeyee.',
  'bb.close' => 'Tsɔ',
  'bb.current_status' => 'Nɔnɔme si li fifia:',
  'bb.update_status' => 'Tsɔ nɔnɔme yeye',
  'bb.saves_instantly' => '(dzra ɖo enumake)',
  'bb.saved' => 'Wodzrae ɖo',
  'bb.undo' => 'Trɔ asi le eŋu',
  'bb.undone' => 'Tɔtrɔ si womewɔ o',
  'bb.save_failed' => 'Mete ŋu dzrae ɖo o. Ðewohĩ aba la trɔ teti koe nye ema.',

  // === P3: Hariel — gege ɖe eme, akɔntabubuwo, dzikpɔla === 
  'login.title' => 'Ge ɖe eme',
  'login.email' => 'Email',
  'login.password' => 'Nyagbegbɔgblɔ',
  'login.submit' => 'Ge ɖe eme',
  'login.register' => 'Wɔ akɔnta',
  'login.expired' => 'Wodo le eme elabena mèle dɔ wɔm o. Taflatse gage ɖe eme ake.',
  'login.err.empty' => 'Ŋlɔ wò e-mail kple nyagbe ɣaɣla.',
  'login.err.bad' => 'Email alo nyagbe si mesɔ o.',
  'login.err.locked' => 'Nyagbe ɣaɣla siwo mesɔ o sɔ gbɔ akpa. Wotu akɔnta sia hena ɣeyiɣi aɖe.',
  'login.err.pending' => 'Wò akɔnta le lalam be dɔdzikpɔla nada asi ɖe edzi.',
  'login.err.inactive' => 'Wotɔ te akɔnta sia. Taflatse te ɖe dɔdzikpɔla aɖe ŋu.',
  'admin.ok.approved' => 'Woda asi ɖe akɔntabubu dzi.',
  'admin.ok.hospital_approved' => 'Woda asi ɖe kɔdzi dzi.',
  'admin.ok.role' => 'Akpa si wowɔ la trɔ.',
  'admin.ok.unlocked' => 'Woʋu akɔnta.',
  'admin.ok.disabled' => 'Akɔntabubu nuwɔametɔ.',
  'admin.ok.enabled' => 'Wowɔ akɔntabubu ŋudɔ.',
  'admin.err.denied' => 'Womeɖe mɔ na wò be nàwɔ esia o.',
  'admin.err.notfound' => 'Womeke ɖe nuŋlɔɖi ma ŋu o.',
  'admin.err.already' => 'Naneke meli woatrɔ o: ele nenema xoxo.',
  'admin.err.self' => 'Màte ŋu awɔ esia na wò ŋutɔ wò akɔnta o.',
  'admin.err.role' => 'Akpa ma meli o.',
  'admin.err.hospital' => 'Tia kɔdzi si dzi woda asi ɖo na akpa sia.',
  'admin.err.region' => 'Tia nuto aɖe na ɖoɖowɔla.',

  'placeholder.driver' => 'Nutoa me ʋukula',
  'placeholder.dispatch' => 'Dɔɖola',
  'placeholder.account' => 'Nye akɔnta',
  'placeholder.soon' => 'Axa sia gbɔna kpuie.',
  'nav.open_menu' => 'vu menu la',
  'nav.close_menu' => 'menu si wotu',

  // Hospital page (Mimi)
  'hosp.title' => 'Kɔdzi',
  'hosp.beds' => 'Aba siwo li fifia',
  'hosp.blood' => 'Ʋu si li',
  'hosp.urgent' => 'Èhiã kpekpeɖeŋu kaba? Yɔ 112',
  'hosp.notfound' => 'Míekpɔ kɔdzi sia o.',
  'blood.good' => 'Esɔ gbɔ',
  'blood.low' => 'Mesɔ gbɔ o',
  'blood.critical' => 'Mesɔ gbɔ kura o',
  'blood.none' => 'Meli o',

   'svc.theatre'         => 'Operation xɔ',   // EN: Theatre
  'eq.theatre'          => 'Operation xɔ',   // EN: Theatre

  // --- Blood bank (BLD-01): correct keys (ee.php has these under wrong key names) ---
  'blood.units.one'     => '1 unit',   // EN: 1 unit
  'blood.units.other'   => '{n} units',   // EN: {n} units
  'blood.reserve'       => 'Dzraɖoƒe: {n}',   // EN: Reserve: {n}

  // --- Hospital page (Mimi) ---
  'hosp.blood_none'     => 'Ʋudzraɖoƒe ŋuti nyatakaka aɖeke meli na kɔdzi sia o.',   // EN: No blood bank information for this hospital.

  // --- Sign up (register.php) ---
  'reg.title'         => 'Wɔ akɔnta',   // EN: Create an account
  'reg.intro'         => 'Dukɔmeviwo ate ŋu azã BedLink enumake. Dɔwɔ ƒe akɔntawo (ambulance, ward kple vidzidzidzikpɔlawo) la, dɔdzikpɔla nakpɔ wo me gbã.',   // EN: Members of the public can use BedLink straight away. Work accounts ... are checked by an administrator first.
  'reg.name'          => 'Ŋkɔ blibo',   // EN: Full name
  'reg.phone'         => 'Telefon xexlẽdzesi',   // EN: Phone number
  'reg.role'          => 'Mele akɔnta wɔm abe',   // EN: I am signing up as
  'reg.role_hint'     => 'Tia "Registered user" ne èle dɔnɔ alo ƒomea me ame.',   // EN: Choose "Registered user" if you are a patient or family member.
  'reg.hospital'      => 'Wò kɔdzi',   // EN: Your hospital
  'reg.hospital_pick' => 'Tia wò kɔdzi',   // EN: Choose your hospital
  'reg.password2'     => 'Gbugbɔ ŋlɔ nyagbe ɣaɣla la ake',   // EN: Type the password again
  'reg.pass_hint'     => 'Dzesi {min} alo wu, eye nyagbɔ ɖeka kple xexlẽdzesi ɖeka nɔ eme.',   // EN: At least {min} characters, with at least one letter and one number.
  'reg.submit'        => 'Wɔ akɔnta',   // EN: Create account
  'reg.have_account'  => 'Akɔnta le asiwò xoxo? Ge ɖe eme',   // EN: Already have an account? Log in
  'reg.go_login'      => 'Yi ge ɖe eme',   // EN: Go to log in
  'reg.ok.active'     => 'Wò akɔnta ɖo. Àteŋu age ɖe eme fifia.',   // EN: Your account is ready. You can log in now.
  'reg.ok.pending'    => 'Akpe. Wowɔ wò dɔwɔ ƒe akɔnta, eye wòle lalam be dɔdzikpɔla nada asi ɖe edzi. Àteŋu age ɖe eme ne woda asi ɖe edzi.',   // EN: Thank you. Your work account has been created and is waiting for an administrator to approve it.
  'reg.err.fix'       => 'Taflatse, ɖɔ nɔnɔme siwo wowɔ dzesi le ete la ɖo.',   // EN: Please fix the boxes marked below.
  'reg.err.name'      => 'Ŋlɔ wò ŋkɔ blibo (nyagbɔwo ɖeɖeko, 2 alo wu).',   // EN: Enter your full name (letters only, at least 2).
  'reg.err.email'     => 'Ŋlɔ email si sɔ.',   // EN: Enter a valid email address.
  'reg.err.phone'     => 'Ŋlɔ Ghana telefon xexlẽdzesi, abe 024 123 4567 ene.',   // EN: Enter a Ghana phone number, e.g. 024 123 4567.
  'reg.err.role'      => 'Tia akɔnta ƒe ƒomevi si sɔ.',   // EN: Choose a valid account type.
  'reg.err.hospital'  => 'Tia wò kɔdzi.',   // EN: Choose your hospital.
  'reg.err.password'  => 'Ele be nyagbe ɣaɣla nanye dzesi {min} alo wu, eye nyagbɔ kple xexlẽdzesi nanɔ eme.',   // EN: The password must be at least {min} characters and include a letter and a number.
  'reg.err.match'     => 'Nyagbe ɣaɣla eveawo mesɔ o.',   // EN: The two passwords are not the same.
  'reg.err.taken'     => 'Akɔnta le email alo telefon xexlẽdzesi sia ŋu xoxo. Ge ɖe eme kpɔ.',   // EN: An account with this email or phone number already exists. Try logging in.

  // --- Admin pages (Mimi) ---
  'nav.approvals'               => 'Asidada ɖe edzi',   // EN: Approvals
  'nav.users'                   => 'Zãlawo',   // EN: Users
  'admin.approvals.title'       => 'Asidada ɖe edzi',   // EN: Approvals
  'admin.approvals.users'       => 'Akɔntawo le lalam',   // EN: Accounts waiting
  'admin.approvals.hospitals'   => 'Kɔdziwo le lalam',   // EN: Hospitals waiting
  'admin.approvals.none_users'  => 'Akɔnta aɖeke mele lalam be woada asi ɖe edzi o.',   // EN: No accounts are waiting for approval.
  'admin.approvals.none_hospitals' => 'Kɔdzi aɖeke mele lalam be woada asi ɖe edzi o.',   // EN: No hospitals are waiting for approval.
  'admin.col.name'              => 'Ŋkɔ',   // EN: Name
  'admin.col.email'             => 'Email',   // EN: Email
  'admin.col.phone'             => 'Telefon',   // EN: Phone
  'admin.col.role'              => 'Akpa',   // EN: Role
  'admin.col.workplace'         => 'Kɔdzi / Habɔbɔ',   // EN: Hospital / organisation
  'admin.col.requested'         => 'Wobia',   // EN: Requested
  'admin.col.action'            => 'Nuwɔna',   // EN: Action
  'admin.col.hospital'          => 'Kɔdzi',   // EN: Hospital
  'admin.col.town'              => 'Du',   // EN: Town
  'admin.col.region'            => 'Nutome',   // EN: Region
  'admin.col.level'             => 'Ðoɖo',   // EN: Level
  'admin.col.ownership'         => 'Tɔnyenye',   // EN: Ownership
  'admin.btn.approve'           => 'Da asi ɖe edzi',   // EN: Approve
  'role.registered_user'        => 'Zãla si wode ŋkɔ ɖe eme',   // EN: Registered user
  'role.ambulance_crew'         => 'Ambulance dɔwɔlawo',   // EN: Ambulance crew
  'role.dispatcher'             => 'Dɔɖola',   // EN: Dispatcher
  'role.community_driver'       => 'Nutoa me ʋukula',   // EN: Community driver
  'role.ward_nurse'             => 'Ward nɔɔs',   // EN: Ward nurse
  'role.doctor'                 => 'Dɔkta',   // EN: Doctor
  'role.blood_bank'             => 'Ʋudzraɖoƒe',   // EN: Blood bank
  'role.midwife'                => 'Vidzidzidzikpɔla',   // EN: Midwife
  'role.hospital_admin'         => 'Kɔdzidzikpɔla',   // EN: Hospital admin
  'role.coordinator'            => 'Ðoɖowɔla',   // EN: Coordinator
  'role.nbs_officer'            => 'NBS ƒe dɔwɔla',   // EN: NBS officer
  'role.analyst'                => 'Nudzrodzrola',   // EN: Analyst
  'role.system_admin'           => 'Sistem ƒe dɔdzikpɔla',   // EN: System admin
  'admin.users.title'           => 'Zãlawo',   // EN: Users
  'admin.users.list'            => 'Akɔntawo',   // EN: Accounts
  'admin.users.search'          => 'Di',   // EN: Search
  'admin.users.search_ph'       => 'Ŋkɔ, email alo telefon',   // EN: Name, email or phone
  'admin.users.none'            => 'Akɔnta aɖeke mesɔ kple wò didi o.',   // EN: No accounts match your search.
  'admin.users.you'             => 'Wò',   // EN: You
  'admin.users.change_role'     => 'Trɔ akpa: {name}',   // EN: Change role: {name}
  'admin.users.hospital_hint'   => 'na nɔɔs, dɔkta, ʋudzraɖoƒe kple kɔdzidzikpɔla',   // EN: for nurse, doctor, blood bank and hospital admin
  'admin.users.region_hint'     => 'na ɖoɖowɔla',   // EN: for coordinator
  'admin.col.status'            => 'Nɔnɔme',   // EN: Status
  'admin.col.last_login'        => 'Ge ɖe eme mamlɛtɔ',   // EN: Last login
  'admin.status.active'         => 'Le dɔ wɔm',   // EN: Active
  'admin.status.pending'        => 'Le lalam be woada asi ɖe edzi',   // EN: Waiting for approval
  'admin.status.locked'         => 'Wotue',   // EN: Locked
  'admin.status.disabled'       => 'Wotɔ te',   // EN: Disabled
  'admin.btn.role'              => 'Trɔ akpa',   // EN: Change role
  'admin.btn.save'              => 'Dzra ɖo',   // EN: Save
  'admin.btn.unlock'            => 'Ʋu',   // EN: Unlock
  'admin.btn.disable'           => 'Tɔ te',   // EN: Disable
  'admin.btn.enable'            => 'Ma wòawɔ dɔ',   // EN: Enable

  // --- Bed Board, second set (staff/bedboard.php) ---
  'bb.subtitle_hospital'  => 'Abati gbagbe ƒe nɔnɔme na {name}',   // EN: Live bed status for {name}
  'bb.controls_label'     => 'Abatidzikpɔmɔ̃wo',   // EN: Bed board controls
  'bb.divert_hint'        => 'Dzudzɔ dɔnɔdzikpɔʋu yeyewo ƒe aba léle ɣeyiɣi si kɔdzi yɔ fũ',   // EN: Pause new incoming ambulance holds while full
  'bb.last_synced'        => 'Wowɔ ɖeka mamlɛtɔ: {time}',   // EN: Last synced: {time}
  'bb.summary_label'      => 'Aba ƒe nɔnɔme ƒe kpukpui',   // EN: Bed status summary
  'bb.all_wards'          => 'Ward katã ({count})',   // EN: All Wards ({count})
  'bb.all_wards_name'     => 'Ward katã',   // EN: All Wards
  'bb.ward_option'        => '{name} ({count})',   // EN: {name} ({count})
  'bb.beds_heading'       => 'Abatiwo — {ward} ({count})',   // EN: Beds — {ward} ({count})
  'bb.legend_label'       => 'Nɔnɔme ƒe nyameɖeɖe',   // EN: Status legend
  'bb.inspector_label'    => 'Aba si wotia ŋuti nyatakakawo',   // EN: Selected bed details
  'bb.select_bed_hint'    => 'Ðo asi aba sia aba dzi be nàkpɔ alo nàtrɔ eƒe nɔnɔme.',   // EN: Tap any bed to view or update its status.
  'bb.update_status_main' => 'Tsɔ nɔnɔme yeye',   // EN: Update status
  'bb.update_status_note' => '(dzra ɖo enumake)',   // EN: (saves instantly)
  'bb.held_meta'          => 'Wolée na {unit} · ETA: {min} min',   // EN: Held for {unit} · ETA: {min} min
  'bb.held_locked_hint'   => 'Wotue na dɔnɔdzikpɔʋu si gbɔna ({unit}, ETA {min} min).',   // EN: Locked for incoming ambulance ({unit}, ETA {min} min).
  'bb.saved_at'           => 'Wodzrae ɖo · {time}',   // EN: Saved · {time}
  'bb.undone_ok'          => 'Wotrɔ nɔnɔme tɔtrɔ mamlɛtɔ la gbɔe.',   // EN: Last status change undone.
  'bb.confirm_divert'     => 'Trɔ Divert dzi? Woaɖo dɔnɔdzikpɔʋu yeyewo ɖe teƒe bubu.',   // EN: Turn on Divert? New ambulances will be routed elsewhere.
  'bb.divert_on_ok'       => 'Kɔdzi sia le Divert dzi fifia.',   // EN: Hospital is now on Divert.
  'bb.divert_off_ok'      => 'Kɔdzi la gaxɔ dɔnɔdzikpɔʋuwo azɔ.',   // EN: Hospital is accepting ambulances again.
  'bb.qr_prompt'          => 'Ŋlɔ alo skan aba ƒe QR kɔda alo aba ƒe ŋkɔ',   // EN: Enter or scan bed QR code or bed label

  // --- Incoming Transfers (staff/incoming.php) ---
  'inc.filters_label'      => 'Tia nuwo si gbɔna',   // EN: Filter incoming transfers
  'inc.search_placeholder' => 'Di ambulance/dɔnɔ ƒe ŋkɔ',   // EN: Search ambulance/patient names
  'inc.status_filter_label'=> 'Tia le nɔnɔme nu',   // EN: Filter by transfer status
  'inc.status_label'       => 'Nɔnɔme',   // EN: Status
  'inc.status_all'         => 'Nɔnɔme katã',   // EN: All Statuses
  'inc.all_wards'          => 'Ward katã',   // EN: All Wards
  'inc.beds_needed_heading'=> 'Aba siwo hiã - {ward} ({count} gbɔna)',   // EN: Beds needed - {ward} ({count} incoming)
  'inc.no_transfers'       => 'Dɔnɔ aɖeke mesɔ kple wò tiatia o.',   // EN: No incoming transfers match your filters.
  'inc.col_ambulance'      => 'Ambulance',   // EN: Ambulance
  'inc.col_patient'        => 'Dɔnɔ',   // EN: Patient
  'inc.col_condition'      => 'Dɔlélé ƒe nɔnɔme',   // EN: Condition
  'inc.col_eta'            => 'ETA',   // EN: ETA
  'inc.col_bed'            => 'Aba si wotsɔ nɛ',   // EN: Assigned Bed
  'inc.col_action'         => 'Nuwɔna',   // EN: Action
  'inc.eta_minutes'        => '{min} min',   // EN: {min} min
  'inc.btn_handover'       => 'Adzɔxexe',   // EN: Handover
  'inc.btn_accept_divert'  => 'Lɔ̃/Trɔ',   // EN: Accept/Divert
  'inc.summary_line'       => 'Wo katã gbɔna: {total} | Woxɔe: {accepted} | Le lalam: {pending}',   // EN: Total Incoming: {total} | Accepted: {accepted} | Pending: {pending}
  'inc.accepted_ok'        => 'Woxɔ dɔnɔ si gbɔna la.',   // EN: Transfer accepted.
  'inc.handover_ready_ok'  => 'Wotia adzɔxexe la be wòɖo.',   // EN: Handover marked ready.

  // --- Shift & Team Management (staff/shift.php) ---
  'shf.title'                  => 'Dɔwɔɣi kple Ƒuƒoƒo Dzikpɔkpɔ',   // EN: Shift & Team Management
  'shf.subtitle'               => 'Dzikpɔ ward ƒe dɔwɔlawo si le afi sia fifia, dɔwɔɣi si gbɔna, kple dɔwɔɣi trɔtrɔ ŋuti biabiawo.',   // EN: Manage active ward coverage, upcoming shifts, and schedule requests
  'shf.request_time_off'       => 'Bia dzudzɔdɔ ɣeyiɣi',   // EN: Request Time Off
  'shf.current_shift_heading'  => 'Dɔwɔɣi Fifia ƒe Ƒuƒoƒo ({window})',   // EN: Current Shift Team ({window})
  'shf.upcoming_shift_heading' => 'Dɔwɔɣi si Gbɔna ({window})',   // EN: Upcoming Shift ({window})
  'shf.status_online'          => 'Le afi sia',   // EN: Online
  'shf.status_on_break'        => 'Le dzudzɔdɔ me',   // EN: On Break
  'shf.calendar_title'         => 'Kalenda',   // EN: Schedule Calendar
  'shf.calendar_desc'          => 'Ðo asi ŋkekewo dzi be nàkpɔ dɔwɔɣi ŋuti nyatakaka tsitsitsi na ward vovovowo, ŋkekewo kple akpawo.',   // EN: Click on days to view detailed shift assignments for different ward, days and roles.
  'shf.request_shift_change'   => 'Bia dɔwɔɣi ƒe tɔtrɔ',   // EN: Request Shift Change
  'shf.swap_colleague'         => 'Trɔ kple dɔwɔhatɔ',   // EN: Swap with Colleague
  'shf.day_sun'                => 'Kɔs',   // EN: Sun
  'shf.day_mon'                => 'Dzo',   // EN: Mon
  'shf.day_tue'                => 'Bla',   // EN: Tue
  'shf.day_wed'                => 'Kuɖ',   // EN: Wed
  'shf.day_thu'                => 'Yaw',   // EN: Thu
  'shf.field_day'              => 'Ŋkeke',   // EN: Day
  'shf.field_note'             => 'Susu alo nyatakaka',   // EN: Reason or note
  'shf.submit_request'         => 'Ðo biabia ɖa',   // EN: Submit Request
  'shf.request_submitted'      => 'Woɖo dɔwɔɣi ƒe biabia ɖa.',   // EN: Shift request submitted.

  // --- Emergency room TV display ---
  'scr.eyebrow'         => 'Nudzɔdzɔ kpata ƒe Xɔ ƒe Ðeɖefia',   // EN: Emergency Department Display
  'scr.title'           => 'Dɔnɔdzikpɔʋu siwo Gbɔna',   // EN: Inbound Ambulances
  'scr.live'            => 'Fifia',   // EN: Live
  'scr.summary_label'   => 'Siwo gbɔna ƒe xexlẽme',   // EN: Inbound transfer counts
  'scr.total_inbound'   => 'Wo Katã Gbɔna',   // EN: Total Inbound
  'scr.inbound_heading' => 'Dɔnɔ siwo le tsɔtsɔm',   // EN: Active Transfers
  'scr.empty'           => 'Dɔnɔdzikpɔʋu aɖeke megbɔna fifia o.',   // EN: No inbound ambulances at the moment.

  // --- Sign-up & account words ---
  'auth.signup_title'  => 'Wɔ akɔnta',   // EN: Create Account
  'auth.full_name'     => 'Ŋkɔ blibo',   // EN: Full Name
  'auth.email'         => 'Email ƒe ɖoƒe',   // EN: Email Address
  'auth.phone'         => 'Telefon xexlẽdzesi',   // EN: Phone Number
  'auth.role'          => 'Akpa',   // EN: Role
  'auth.hospital'      => 'Kɔdzi',   // EN: Hospital
  'auth.language'      => 'Gbe si nèdi',   // EN: Preferred Language
  'auth.password'      => 'Nyagbe ɣaɣla',   // EN: Password
  'auth.confirm_pass'  => 'Ðo kpe nyagbe ɣaɣla dzi',   // EN: Confirm Password
  'auth.submit_signup' => 'Wɔ akɔnta',   // EN: Sign Up
  'auth.have_account'  => 'Akɔnta le asiwò xoxo? Ge ɖe eme',   // EN: Already have an account? Sign in

  // --- Trip: live journey and progress ---
  'trip.live_journey'       => 'Mɔzɔzɔ si le edzi fifia',   // EN: Live journey
  'trip.waiting_for_gps'    => 'Le GPS lalam',   // EN: Waiting for GPS
  'trip.current_location'   => 'Afi si nèle fifia',   // EN: Current location
  'trip.distance_remaining' => 'Mɔ si susɔ',   // EN: Distance remaining
  'trip.estimated_arrival'  => 'Ɣeyiɣi si woaɖo',   // EN: Estimated arrival
  'trip.location_note'      => 'Mɔ ƒe didime kple ɣeyiɣi si woaɖo la nye susudzedze koe.',   // EN: Distance and arrival time are approximate.
  'trip.gps_active'         => 'GPS le dɔ wɔm',   // EN: GPS active
  'trip.gps_unavailable'    => 'GPS meli o',   // EN: GPS unavailable
  'trip.approx_minutes'     => 'Abe miniti {min} ene',   // EN: About {min} minutes
  'trip.start_trip'         => 'Dze mɔzɔzɔ gɔme',   // EN: Start trip
  'trip.started'            => 'Mɔzɔzɔ la dze egɔme',   // EN: Trip started
  'trip.confirm_arrived'    => 'Ðo kpe edzi be ambulance la eɖo?',   // EN: Confirm that the ambulance has arrived?
  'trip.hospital'           => 'Kɔdzi',   // EN: Hospital
  'trip.loading'            => 'Le tsɔtsɔm...',   // EN: Loading...
  'trip.progress'           => 'Mɔzɔzɔ la ƒe ŋgɔyiyi',   // EN: Trip progress
  'trip.stage_pending'      => 'Wobia aba',   // EN: Bed requested
  'trip.stage_accepted'     => 'Woxɔ aba la',   // EN: Bed accepted
  'trip.stage_in_transit'   => 'Le mɔ dzi',   // EN: In transit
  'trip.stage_arrived'      => 'Eva ɖo',   // EN: Arrived
  'trip.tick_sent'          => 'Woɖo dɔnɔ ŋuti nyatakaka ɖa',   // EN: Patient details sent
  'trip.tick_seen'          => 'Kɔdzi la kpɔ biabia la',   // EN: Hospital has seen the request
  'trip.tick_ready'         => 'Kɔdzi ƒe ƒuƒoƒo la dzra ɖo',   // EN: Hospital team ready
  'trip.mark_arrived'       => 'Dzesi be eɖo',   // EN: Mark as arrived
  'trip.go_handover'        => 'Yi adzɔxexe gbɔ',   // EN: Proceed to handover
  'trip.cancel_trip'        => 'Te fli ɖe mɔzɔzɔa me',   // EN: Cancel trip

  // --- Incoming: accept / reject ---
  'inc.btn_accept'             => 'Lɔ̃ ɖe edzi',   // EN: Accept
  'inc.btn_reject'             => 'Gbe',   // EN: Reject
  'inc.reject_reason_label'    => 'Susu si tae nègbee',   // EN: Reason for rejecting
  'inc.reject_reason_required' => 'Taflatse, na susu gbã hafi nàgbe.',   // EN: Please give a reason before rejecting.

    // --- Blood bank page (BLD-01), added Dec 2026 ---
  'blood.title'            => 'Ʋu si li le Ʋudzraɖoƒe',   // EN: Blood Bank Stock  (DRAFT: speaker to check)
  'blood.eyebrow'          => 'Kɔdzi ƒe ʋu si li',   // EN: Facility Blood Stock  (DRAFT: speaker to check)
  'blood.hospital_id'      => 'Kɔdzi ƒe ID',   // EN: Hospital ID  (DRAFT: speaker to check)
  'blood.hospital_id_ph'   => 'abe 1 ene',   // EN: e.g. 1  (DRAFT: speaker to check)
  'blood.refresh'          => 'Gbugbɔ yeye',   // EN: Refresh  (DRAFT: speaker to check)
  'blood.updated_at'       => 'Wowɔ asitɔtrɔ {time}',   // EN: Updated {time}  (DRAFT: speaker to check)
  'blood.summary_label'    => 'Ʋu si li ƒe kpukpui',   // EN: Blood stock summary  (DRAFT: speaker to check)
  'blood.total_units'      => 'Akpawo katã',   // EN: Total Units  (DRAFT: speaker to check)
  'blood.alert_groups'     => 'Mesɔ gbɔ kura o / Mesɔ gbɔ o / Meli o',   // EN: Very low / Low / None  (DRAFT: speaker to check)
  'blood.o_units'          => 'O- kple O+ ƒe akpawo',   // EN: O- & O+ Units  (DRAFT: speaker to check)
  'blood.unit_label.one'   => 'akpa',   // EN: unit  (DRAFT: speaker to check)
  'blood.unit_label.other' => 'akpawo',   // EN: units  (DRAFT: speaker to check)
  'blood.status_only'      => 'Nɔnɔme ɖeɖeko',   // EN: Status only  (DRAFT: speaker to check)
  'blood.decrease'         => 'Ðe {type} dzi kpɔtɔ ɖeka',   // EN: Decrease {type} by 1  (DRAFT: speaker to check)
  'blood.increase'         => 'Dzi {type} ɖe edzi ɖeka',   // EN: Increase {type} by 1  (DRAFT: speaker to check)
  'blood.set_title'        => 'Ðo ʋu ƒe xexlẽme ŋutɔŋutɔ',   // EN: Set Exact Stock Count  (DRAFT: speaker to check)
  'blood.type'             => 'Ʋu ƒe ƒomevi',   // EN: Blood Type  (DRAFT: speaker to check)
  'blood.units_range'      => 'Akpawo (0–999)',   // EN: Units (0–999)  (DRAFT: speaker to check)
  'blood.update'           => 'Trɔ xexlẽmea',   // EN: Update Count  (DRAFT: speaker to check)
  'blood.update_failed'    => 'Mete ŋu trɔ ʋu ƒe xexlẽme o.',   // EN: Failed to update blood stock  (DRAFT: speaker to check)
  'blood.units_invalid'    => 'Ele be akpawo nanye xexlẽdzesi blibo si le 0 kple 999 dome.',   // EN: Units must be a whole number between 0 and 999  (DRAFT: speaker to check)


    // --- Community driver page (driver/index.php), added Dec 2026 ---
  // DRAFT: every line below must be checked by a native Ewe speaker. The 112 lines are safety text: check them first.
  'nav.driver'         => 'Kplɔ dɔnɔ vɛ',   // EN: Bring a patient
  'drv.title'          => 'Kplɔ dɔnɔ yi kɔdzi',   // EN: Bring a patient to hospital
  'drv.subtitle'       => 'Di kɔdzi si te ɖe ŋuwò si aba le, lé eɖe asi, eye kɔdzi la adzra ɖo ɖe ŋuwò.',   // EN: Find the nearest hospital with a free bed, hold it, and the hospital gets ready for you.
  'drv.112_title'      => 'Yɔ 112 gbã ne ame la:',   // EN: Call 112 first if the person:
  'drv.112_text'       => 'mele gbɔ ɖem o, mele nyɔnyɔm o, ʋu le dodom ŋutɔ eye metɔ o, alo ɖewohĩ wòxɔ abi le ta, kɔ alo megbe. Kɔdzivu ƒe ha ate ŋu akpe ɖe eŋu le mɔ dzi.',   // EN: is not breathing, will not wake up, is bleeding a lot that will not stop, or may have hurt their head, neck or back. An ambulance team can help on the way.
  'drv.where'          => 'Afi ka nèle?',   // EN: Where are you?
  'drv.ward'           => 'Dɔyɔyɔ ka hiã?',   // EN: What kind of care?
  'drv.seen'           => 'Nu ka nèkpɔ? (ne èlɔ̃)',   // EN: What can you see? (optional)
  'drv.seen_hint'      => 'Tia nu si nèkpɔ. Kɔdzi la axɔe hafi nàɖo. Mehiã be nànya atikewɔwɔ ƒe nyawo o.',   // EN: Tick what you can see. The hospital gets this before you arrive. You do not need to know medical words.
  'drv.find'           => 'Di kɔdzi',   // EN: Find a hospital
  'drv.active_trip'    => 'Èle dɔnɔ kplɔm yi kɔdzi xoxo.',   // EN: You are already taking a patient to hospital.
  'drv.back_to_trip'   => 'Trɔ yi wò mɔzɔzɔ dzi',   // EN: Back to your trip
  'drv.arrived_ok'     => 'Akpe. Kɔdzi la nya be èɖo.',   // EN: Thank you. The hospital knows you have arrived.
  'drv.unit'           => 'Du me ʋukulá: {name} ({phone})',   // EN: Community driver: {name} ({phone})
  'drv.nothing_ticked' => 'Ʋukulá la metia naneke o',   // EN: Driver did not tick anything
  'drv.no_handover'    => 'Dɔyɔyɔ ŋuti nyatakaka meli o (menye kɔdzivu o)',   // EN: No medical handover (not an ambulance)
  'seen.bleeding'      => 'Ʋu le dodom',   // EN: Bleeding
  'seen.labour'        => 'Le vi dzim',   // EN: In labour
  'seen.breathing'     => 'Gbɔ ɖeɖe sesẽ',   // EN: Hard to breathe
  'seen.accident'      => 'Mɔ dzi ʋugbagba',   // EN: Road accident
  'seen.child'         => 'Ðevi',   // EN: A child
  'seen.fever'         => 'Eƒe lãme xɔ dzo ŋutɔ (asrã)',   // EN: Very hot (fever)
  'seen.pain'          => 'Le vevesese ŋutɔ',   // EN: In a lot of pain
  'seen.very_weak'     => 'Ŋusẽ mele eŋu kura o',   // EN: Very weak

    // --- Dispatcher: Calls page (dispatch/index.php), added Dec 2026 ---
  // DRAFT: every line below must be checked by a native Ewe speaker. Check the dsp.note_112 line first.
  'nav.dispatch'            => 'Yɔyɔwo',   // EN: Calls
  'dsp.title'               => 'Yɔyɔwo',   // EN: Calls
  'dsp.subtitle'            => 'Kpekpeɖeŋu ƒe yɔyɔ kple ʋugbagba ŋuti nyatakaka ɖesiaɖe le Ghana. Yɔyɔ si va gbã la le etame, ale be ame aɖeke malala didi o.',   // EN: Every Get help call and accident report in Ghana. The oldest call is at the top, so nobody waits too long.
  'dsp.loading'             => 'Yɔyɔwo le vavam…',   // EN: Loading calls…
  'dsp.updated'             => 'Wowɔe yeye {time}',   // EN: Updated {time}
  'dsp.load_err'            => 'Míete ŋu kplɔ yɔyɔwo vɛ o. Míegale agbagba dzem…',   // EN: Could not load the calls. Trying again…
  'dsp.logged_out'          => 'Èdo go. Gbugbɔ ʋu axa la nàge ɖe eme ake.',   // EN: You were logged out. Reload the page to log in again.
  'dsp.waiting'             => 'Yɔyɔ siwo le lalam ({n})',   // EN: Open calls ({n})
  'dsp.none'                => 'Yɔyɔ aɖeke meli fifia o. Yɔyɔ yeyewo ava afi sia le wo ɖokui si.',   // EN: No open calls right now. New calls appear here by themselves.
  'dsp.type.get_help'       => 'Xɔ kpekpeɖeŋu',   // EN: Get help
  'dsp.type.bystander'      => 'Ʋugbagba ŋuti nyatakaka',   // EN: Accident report
  'dsp.type.major'          => 'Afɔku gã',   // EN: Major incident
  'dsp.status.open'         => 'Le lalam',   // EN: Waiting
  'dsp.status.assigned'     => 'Wodɔ ha ɖa',   // EN: Crew sent
  'dsp.just_now'            => 'Fifi laa',   // EN: Just now
  'dsp.min_ago'             => 'min {n} va yi',   // EN: {n} min ago
  'dsp.hours_ago'           => 'gaƒoƒo {n} kple min {m} va yi',   // EN: {n} h {m} min ago
  'dsp.days_ago'            => 'ŋkeke {n} va yi',   // EN: {n} days ago
  'dsp.late'                => 'Elala wu min {n}. Meɖe kuku, wɔ nane le yɔyɔ sia ŋu fifia.',   // EN: Waiting more than {n} minutes. Please act on this call now.
  'dsp.where'               => 'Afi ka',   // EN: Where
  'dsp.near'                => 'Te ɖe {place} ŋu ({km} km)',   // EN: Near {place} ({km} km)
  'dsp.map'                 => 'Ʋu le anyigbatata dzi',   // EN: Open in map
  'dsp.caller'              => 'Yɔla',   // EN: Caller
  'dsp.unknown_caller'      => 'Mege ɖe eme o, eya ta ŋkɔ alo fon xexlẽdzesi aɖeke meli o',   // EN: Not logged in, so no name or phone number
  'dsp.reports'             => 'Ame {n} ye gblɔ nya sia',   // EN: {n} people reported this
  'dsp.reported'            => 'Nu si wogblɔ',   // EN: They said
  'dsp.hurt'                => 'Ame siwo xɔ abi: {n}',   // EN: People hurt: {n}
  'dsp.awake'               => 'Le nyɔnyɔ',   // EN: Awake
  'dsp.bleeding'            => 'Ʋu le dodom',   // EN: Bleeding
  'dsp.yes'                 => 'Ẽ',   // EN: Yes
  'dsp.no'                  => 'Ao',   // EN: No
  'dsp.close'               => 'Tu yɔyɔ la',   // EN: Close call
  'dsp.reason_label'        => 'Nu ka ta nèle yɔyɔ sia tum?',   // EN: Why are you closing this call?
  'dsp.reason_pick'         => 'Tia susu aɖe',   // EN: Choose a reason
  'dsp.reason.false_alarm'  => 'Menye nyateƒe o (wozii le vodada me)',   // EN: False alarm (pressed by mistake)
  'dsp.reason.duplicate'    => 'Afɔku ɖeka ma ke le yɔyɔ bubu me',   // EN: Same emergency as another call
  'dsp.reason.nobody_there' => 'Ame aɖeke mele afi ma o, eye yɔla la mexɔe o',   // EN: Nobody there, and the caller does not answer
  'dsp.reason.other_way'    => 'Wozɔ mɔ bubu dzi yi kɔdzi',   // EN: They got to hospital another way
  'dsp.reason.passed_112'   => 'Wotsɔe na 112 (National Ambulance)',   // EN: Passed to 112 (National Ambulance)
  'dsp.reason.done'         => 'Wowu enu',   // EN: Done
  'dsp.close_confirm'       => 'Tu yɔyɔ {ref}? Adzo le yɔyɔ siwo le lalam la me.',   // EN: Close call {ref}? It leaves the open list.
  'dsp.closed_ok'           => 'Wotu yɔyɔ {ref}.',   // EN: Call {ref} closed.
  'dsp.closed_title'        => 'Yɔyɔ siwo wotu egbe ({n})',   // EN: Closed today ({n})
  'dsp.closed_none'         => 'Womtu yɔyɔ aɖeke egbe o.',   // EN: No calls closed today.
  'dsp.note_112'            => 'BedLink mexɔ 112 ƒe teƒe o. Ne yɔyɔ aɖe ɖi agbe ŋuti afɔku la, kpɔ egbɔ be 112 nya eŋu.',   // EN: BedLink does not replace 112. If a call sounds life-threatening, make sure 112 knows about it.
  'dsp.err.reason'          => 'Tia susu aɖe gbã.',   // EN: Choose a reason first.
  'dsp.err.gone'            => 'Wotu yɔyɔ sia xoxo.',   // EN: This call was already closed.

    // --- Dispatcher: sending a crew, calls on the crew and driver pages (parts 4B and 4C), added Dec 2026 ---
  // DRAFT: every line below must be checked by a native Ewe speaker.
  'dsp.status.accepted'       => 'Ha la le vavam',   // EN: Crew on the way
  'dsp.late_noanswer'         => '{crew} meɖo eŋu o le min {n} me. Dɔ ha bubu ɖa.',   // EN: {crew} has not answered for {n} minutes. Send another crew.
  'dsp.crew'                  => 'Ha',   // EN: Crew
  'dsp.crew_accepted'         => 'Wolɔ̃ ɖe edzi, wole vavam',   // EN: Accepted, on the way
  'dsp.crew_waiting'          => 'Le lalam na ŋuɖoɖo (wodɔe: {time})',   // EN: Waiting for an answer (sent: {time})
  'dsp.send_label'            => 'Ha siwo mele dɔ me o',   // EN: Free crews
  'dsp.send_other'            => 'Alo dɔ',   // EN: Or send
  'dsp.no_crews'              => 'Ha aɖeke meli fifia o. Ha alo ʋukulá aɖe dzena le afi sia ne woƒe BedLink axa le ʋuʋu eye womele mɔzɔzɔ aɖeke dzi o.',   // EN: No free crews right now. A crew or driver shows here while their BedLink page is open and they are not on a trip.
  'dsp.crew_km'               => '{km} km didi',   // EN: {km} km away
  'dsp.crew_seen'             => 'wokpɔe: {time}',   // EN: last seen: {time}
  'dsp.send'                  => 'Dɔ ɖa',   // EN: Send
  'dsp.send_confirm'          => 'Dɔ {crew} ɖe yɔyɔ {ref} ŋu?',   // EN: Send {crew} to call {ref}?
  'dsp.sent_ok'               => 'Wodɔ yɔyɔ {ref} ɖe {crew} gbɔ.',   // EN: Call {ref} sent to {crew}.
  'dsp.declined_by'           => '{crew} gbe',   // EN: {crew} said no
  'dsp.err.taken'             => 'Ha aɖe lɔ̃ ɖe yɔyɔ sia dzi xoxo.',   // EN: A crew has already accepted this call.
  'dsp.err.crew_busy'         => 'Ha ma ŋu mevɔ o fifia. Tia bubu.',   // EN: That crew is not free any more. Choose another one.
  'call.new'                  => 'Yɔyɔ yeye tso dɔɖola gbɔ',   // EN: New call from the dispatcher
  'call.yours'                => 'Wò yɔyɔ',   // EN: Your call
  'call.accept'               => 'Lɔ̃ ɖe yɔyɔ la dzi',   // EN: Accept call
  'call.decline'              => 'Gbe',   // EN: Decline
  'call.decline_confirm'      => 'Gbe yɔyɔ {ref}? Dɔɖola la adɔ ha bubu ɖa.',   // EN: Decline call {ref}? The dispatcher will send another crew.
  'call.next'                 => 'Yi ame la gbɔ. Ne ele gbɔwò la, di kɔdzi le ete.',   // EN: Go to the person. When they are with you, find a hospital below.
  'call.cant_go'              => 'Nyemate ŋu ayi o',   // EN: I can't go after all
  'call.cant_go_confirm'      => 'Gbugbɔ yɔyɔ {ref} na dɔɖola la? Adɔ ha bubu ɖa.',   // EN: Give call {ref} back to the dispatcher? They will send another crew.
  'call.accepted_ok'          => 'Èlɔ̃ ɖe yɔyɔ {ref} dzi. Dɔɖola la kpɔe be èle mɔ dzi.',   // EN: You accepted call {ref}. The dispatcher can see you are on the way.
  'call.declined_ok'          => 'Yɔyɔ {ref} trɔ yi dɔɖola la gbɔ.',   // EN: Call {ref} went back to the dispatcher.
  'call.err.gone'             => 'Yɔyɔ sia menye tawò azɔ o. Ɖewohĩ dɔɖola la tui alo edɔ ha bubu ɖa.',   // EN: This call is no longer yours. The dispatcher may have closed it or sent another crew.
  'dsp.status.trip'           => 'Wole dɔnɔ kplɔm yi kɔdzi',   // EN: Taking patient to hospital
  'dsp.trip_to'               => 'Wole dɔnɔ la kplɔm yi {hospital}',   // EN: Taking the patient to {hospital}
  'dsp.driver_kind'           => 'Du me ʋukulá, atikewɔnu aɖeke mele esi o',   // EN: Community driver, no medical kit
  'dsp.reason.arrived'        => 'Dɔnɔ la ɖo kɔdzi',   // EN: Patient reached hospital
  'dsp.reason.crew_not_there' => 'Ha la mekpɔ ame aɖeke le afi ma o',   // EN: Crew found nobody there
  'call.not_there'            => 'Ame aɖeke mele afi ma o',   // EN: Nobody there
  'call.not_there_confirm'    => 'Tu yɔyɔ {ref}? Wɔe ko ne èɖo afi ma, èyɔ yɔla la, eye mèkpɔ ame aɖeke o.',   // EN: Close call {ref}? Only do this if you are at the place, you called the caller, and you found nobody.
  'call.not_there_ok'         => 'Wotu yɔyɔ {ref}: ame aɖeke mele afi ma o.',   // EN: Call {ref} closed: nobody there.

    // --- Regional coordinator: board (coordinator/index.php, part 5A), added Dec 2026 ---
  // DRAFT: every line below must be checked by a native Ewe speaker. "Divert", "surge" and "Newborn ICU" stay in English on purpose (staff words).
  'nav.coord_board'          => 'Nutome',   // EN: Region
  'ward.nicu'                => 'Newborn ICU',   // EN: Newborn ICU
  'crd.title'                => 'Kɔdzi siwo le wò nutome',   // EN: Hospitals in your region
  'crd.subtitle'             => 'Aba siwo li, Divert kple kɔdzivu siwo le vavam, na kɔdzi ɖesiaɖe le wò nutome. Kɔdzi siwo hiã be nàkpɔ wo dzi la le etame.',   // EN: Free beds, Divert and ambulances on the way, for every hospital in your region. Hospitals that need attention are at the top.
  'crd.loading'              => 'Ele vavam…',   // EN: Loading…
  'crd.load_err'             => 'Míete ŋu kplɔ nutome la vɛ o. Míegale agbagba dzem…',   // EN: Could not load the region. Trying again…
  'crd.region'               => '{region} Nutome',   // EN: {region} Region
  'crd.totals_title'         => 'Aba siwo li le nutome la me',   // EN: Free beds in the region
  'crd.free_of'              => 'li le {total} me',   // EN: free of {total}
  'crd.count_hospitals'      => 'Kɔdziwo: {n}',   // EN: Hospitals: {n}
  'crd.count_divert'         => 'Le Divert dzi: {n}',   // EN: On Divert: {n}
  'crd.count_stale'          => 'Womewɔe yeye le gaƒoƒo 2 me o: {n}',   // EN: Not updated for 2 hours: {n}
  'crd.count_on_way'         => 'Le vavam: {n}',   // EN: On the way: {n}
  'crd.hospitals_title'      => 'Kɔdziwo',   // EN: Hospitals
  'crd.none'                 => 'Kɔdzi aɖeke si woda asi ɖe edzi meli le nutome sia me haɖe o.',   // EN: No approved hospitals in this region yet.
  'crd.problem.divert'       => 'Le Divert dzi',   // EN: On Divert
  'crd.problem.no_emergency' => 'Nudzɔdzɔ kpata ƒe aba aɖeke meli o',   // EN: No free Emergency bed
  'crd.problem.stale'        => 'Ɖewohĩ aba ŋuti nyatakakawo xo',   // EN: Bed information may be old
  'crd.divert_until'         => '(va se ɖe {time})',   // EN: (until {time})
  'crd.surge'                => '+{n} surge',   // EN: +{n} surge
  'crd.no_wards'             => 'Woɖo ward aɖeke haɖe o',   // EN: No wards set up yet
  'crd.updated'              => 'Aba ŋuti nyatakaka: {time}',   // EN: Beds updated: {time}
  'crd.never'                => 'gbeɖe',   // EN: never
  'crd.on_way'               => 'Le vavam: {n}',   // EN: {n} on the way

    // --- Regional coordinator: alerts and other regions (part 5B), added Dec 2026 ---
  // DRAFT: every line below must be checked by a native Ewe speaker. "handover" stays in English on purpose (staff word).
  'crd.title_other'              => 'Kɔdzi siwo le nutome sia me',   // EN: Hospitals in this region
  'crd.view_region'              => 'Kpɔ nutome',   // EN: View region
  'crd.your_region'              => '{region} (wò nutome)',   // EN: {region} (your region)
  'crd.view_only'                => 'Èle {region} kpɔm, si menye wò nutome o. Àte ŋu akpɔe, gake eƒe nuxlɔ̃amewo yina eya ŋutɔ ƒe dzikpɔla gbɔ.',   // EN: You are viewing {region}, which is not your region. You can look, but its alerts go to its own coordinator.
  'crd.err.no_region'            => 'Nutome aɖeke mele akɔnta sia ŋu o. Bia system admin be wòatsɔ ɖeka ade eme.',   // EN: This coordinator account has no region yet. Ask a system admin to set one.
  'crd.alerts_title'             => 'Nuxlɔ̃amewo ({n} yeye)',   // EN: Alerts ({n} new)
  'crd.alerts_none'              => 'Nuxlɔ̃ame aɖeke meli o. Wodzena le afi sia ne ha aɖe mekpɔ kɔdzi aɖeke o, alo kɔdzi aɖe meɖo handover ŋu o.',   // EN: No alerts. They appear here when a crew finds no hospital, or a hospital does not answer a handover.
  'crd.seen'                     => 'Mekpɔe',   // EN: Seen
  'crd.seen_all'                 => 'De dzesi wo katã be mekpɔe',   // EN: Mark all as seen
  'crd.alert.unmatched'          => 'Ha aɖe mekpɔ kɔdzi aɖeke le 50 km me o',   // EN: A crew found no hospital within 50 km
  'crd.alert.handover_unclaimed' => 'Womeɖo handover ŋu le min 5 me o',   // EN: Handover not answered for 5 minutes
  'crd.alert.ward'               => 'Nu si hiã: {ward}',   // EN: Needed: {ward}
  'crd.alert.call_hospital'      => 'Yɔ kɔdzi la: {phone}',   // EN: Call the hospital: {phone}
  'crd.alert.crew'               => 'Ha: {crew}',   // EN: Crew: {crew}

    // --- NBS officer: national blood board (nbs/index.php, part 6A), added Jan 2027 ---
  // DRAFT: every line below must be checked by a native Ewe speaker. "National Blood Service" stays in English on purpose (a name).
  'nav.nbs_board'      => 'Ʋu si li',   // EN: Blood stock
  'nbs.kicker'         => 'National Blood Service',   // EN: National Blood Service
  'nbs.title'          => 'Ʋu si li le Ghana katã',   // EN: Blood stock across Ghana
  'nbs.subtitle'       => 'Ʋu ƒomevi ɖesiaɖe ƒe agbɔsɔsɔ le kɔdzi ʋudzraɖoƒe ɖesiaɖe. Ʋudzraɖoƒe siwo me ʋu aɖe vɔ, siwo ɖo woƒe dzraɖonu gbɔ, alo siwo womewɔ yeye le ŋkeke ɖeka me o la le etame.',   // EN: Units of each blood type at every hospital blood bank. Blood banks that are out, at their safety reserve, or not updated for a day are at the top.
  'nbs.load_err'       => 'Míete ŋu kplɔ ʋu ŋuti nyatakakawo vɛ o. Míegale agbagba dzem…',   // EN: Could not load the blood stock. Trying again…
  'nbs.all_ghana'      => 'Ghana katã',   // EN: All of Ghana
  'nbs.totals_title'   => 'Ʋu si woate ŋu azã, le ƒomevi me',   // EN: Usable units by blood type
  'nbs.units_total'    => '{n} li',   // EN: {n} in stock
  'nbs.banks_out'      => 'Vɔ le: {n}',   // EN: Out at: {n}
  'nbs.note_usable'    => 'Nu si woate ŋu azã fia nu si ƒo dzraɖonu si ʋudzraɖoƒe ɖesiaɖe dzra ɖo la ta. Wodzra dzraɖonu la ɖo na nudzɔdzɔ kpata le kɔdzi ma.',   // EN: Usable means above each blood bank's safety reserve. The reserve is kept back for emergencies at that hospital.
  'nbs.count_banks'    => 'Ʋudzraɖoƒewo: {n}',   // EN: Blood banks: {n}
  'nbs.count_problems' => 'Hiã be woakpɔ edzi: {n}',   // EN: Need attention: {n}
  'nbs.count_stale'    => 'Womewɔe yeye le ŋkeke ɖeka me o: {n}',   // EN: Not updated for a day: {n}
  'nbs.banks_title'    => 'Ʋudzraɖoƒewo',   // EN: Blood banks
  'nbs.none'           => 'Ʋudzraɖoƒe aɖeke meli le afi sia haɖe o.',   // EN: No blood banks in this area yet.
  'nbs.flag.out'       => '{types} vɔ',   // EN: Out of {types}
  'nbs.flag.critical'  => 'Ɖo dzraɖonu gbɔ: {types}',   // EN: At reserve: {types}
  'nbs.flag.stale'     => 'Ɖewohĩ xexlẽdzesiawo xo',   // EN: Numbers may be old
  'nbs.reserve'        => 'dzraɖonu {n}',   // EN: reserve {n}
  'nbs.updated'        => 'Ʋu ŋuti nyatakaka: {time}',   // EN: Stock updated: {time}

    // --- Blood requests: blood bank asks NBS for blood (part 6B), added Jan 2027 ---
  // DRAFT: every line below must be checked by a native Ewe speaker. "NBS", "National Blood Service" (names), "units" and "hospital admin" stay in English on purpose.
  'breq.title'              => 'Bia ʋu tso NBS gbɔ',   // EN: Ask NBS for blood
  'breq.subtitle'           => 'Wò ʋu le vɔvɔm? Bia National Blood Service be woaɖo bubu ɖe wò. Ne ʋu la va ɖo la, zi Exɔe dzi eye míatsɔe akpe ɖe wò ʋu si li ŋu.',   // EN: Running low? Ask the National Blood Service for more. When the blood arrives, press Received and it is added to your stock.
  'breq.type'               => 'Ʋu ƒomevi',   // EN: Blood type
  'breq.units'              => 'Units (1 va ɖo {max})',   // EN: Units (1 to {max})
  'breq.urgency'            => 'Ehiã kaba ka?',   // EN: How soon?
  'breq.urgent'             => 'Kpata',   // EN: Urgent
  'breq.routine'            => 'Mehiã kaba o',   // EN: Routine
  'breq.note'               => 'Nya na NBS (ne èdi)',   // EN: Note for NBS (optional)
  'breq.note_hint'          => 'Kpɔɖeŋu: dɔnɔ eve le lalam na operasiɔn',   // EN: For example: two patients waiting for surgery
  'breq.submit'             => 'Ɖo biabia la ɖe NBS',   // EN: Send request to NBS
  'breq.yours'              => 'Wò biabiawo',   // EN: Your requests
  'breq.none'               => 'Biabia aɖeke meli haɖe o.',   // EN: No requests yet.
  'breq.n_units'            => '{n} units',   // EN: {n} units
  'breq.status.open'        => 'Le lalam na NBS',   // EN: Waiting for NBS
  'breq.status.sending'     => 'NBS le units {n} ɖom ɖa. Ne wova ɖo la, zi Exɔe dzi.',   // EN: NBS is sending {n} units. Press Received when they arrive.
  'breq.status.received'    => 'Exɔ units {n}',   // EN: Received {n} units
  'breq.status.cancelled'   => 'Wote fli ɖe eme',   // EN: Cancelled
  'breq.status.declined'    => 'NBS mete ŋu ɖoe ɖa o: {reason}',   // EN: NBS could not send: {reason}
  'breq.received'           => 'Exɔe',   // EN: Received
  'breq.received_confirm'   => 'Tsɔ {type} units {n} kpe ɖe wò ʋu ŋu? Zi esia dzi ɖeko ne ʋu la le wò fridge me.',   // EN: Add {n} units of {type} to your stock? Only press this when the blood is in your fridge.
  'breq.cancel_confirm'     => 'Te fli ɖe wò {type} biabia la me?',   // EN: Cancel your request for {type}?
  'breq.ok.create'          => 'Woɖo biabia la ɖe NBS: {type} units {units}.',   // EN: Request sent to NBS: {units} units of {type}.
  'breq.ok.cancel'          => 'Wote fli ɖe {type} biabia la me.',   // EN: Request for {type} cancelled.
  'breq.ok.received'        => 'Wotsɔ {type} units {units} kpe ɖe eŋu. Fifia èle {stock}.',   // EN: {units} units of {type} added. You now have {stock}.
  'breq.ok.send'            => 'Woŋlɔe be ele ɖoɖom ɖa: {type} units {units}.',   // EN: Marked as sending: {units} units of {type}.
  'breq.ok.decline'         => 'Wogbe {type} biabia la.',   // EN: Request for {type} declined.
  'breq.err.type'           => 'Tia ʋu ƒomevi aɖe.',   // EN: Choose a blood type.
  'breq.err.units'          => 'Ele be units la nanɔ 1 va ɖo 50.',   // EN: Units must be between 1 and 50.
  'breq.err.urgency'        => 'Tia Kpata alo Mehiã kaba o.',   // EN: Choose urgent or routine.
  'breq.err.note'           => 'Nya la didi akpa (nuŋɔŋlɔ 200 ko).',   // EN: The note is too long (200 letters at most).
  'breq.err.reason'         => 'Gblɔ nu si ta màte ŋu aɖoe ɖa o.',   // EN: Say why you cannot send it.
  'breq.err.duplicate'      => 'Biabia aɖe li na ʋu ƒomevi sia xoxo. Lala, alo te fli ɖe eme gbã.',   // EN: You already have a request for this blood type. Wait for it, or cancel it first.
  'breq.err.gone'           => 'Míekpɔ biabia sia o.',   // EN: This request was not found.
  'breq.err.changed'        => 'Biabia sia trɔ fifia. Míewɔ list la yeye.',   // EN: This request just changed. The list has been refreshed.
  'breq.err.no_hospital'    => 'Ʋudzraɖoƒe account sia menɔ kɔdzi aɖeke te o. Bia wò hospital admin.',   // EN: This blood bank account has no hospital. Ask your hospital admin.
  'breq.err.load'           => 'Nane medze o. Meɖe kuku, gagbugbɔ dze agbagba.',   // EN: Something went wrong. Please try again.
  'nbs.req_title'           => 'Ʋu biabiawo ({n} le lalam)',   // EN: Blood requests ({n} waiting)
  'nbs.req_none'            => 'Biabia aɖeke meli o. Ʋudzraɖoƒewo biana le afi sia ne woƒe ʋu le vɔvɔm.',   // EN: No requests. Blood banks ask here when they run low.
  'nbs.req_has'             => '{type} {n} le esi fifia',   // EN: Has {n} of {type} now
  'nbs.req_send_units'      => 'Units si nàɖo ɖa',   // EN: Units to send
  'nbs.req_send'            => 'Míele eɖom ɖa',   // EN: Sending
  'nbs.req_send_confirm'    => 'Ŋlɔe be {type} units {n} le mɔ dzi yina {hospital}?',   // EN: Mark {n} units of {type} as on the way to {hospital}?
  'nbs.req_sent'            => 'Míele units {n} ɖom ɖa, míele lalam na kɔdzi la be wòaɖo kpe edzi',   // EN: Sending {n} units, waiting for the hospital to confirm
  'nbs.req_decline'         => 'Gbe',   // EN: Decline
  'nbs.req_why'             => 'Nu ka ta?',   // EN: Why?
  'nbs.req_why_hint'        => 'Kpɔɖeŋu: O- meli le afi sia gbɔ o',   // EN: For example: no O- in stock nearby

];
return array_filter($words, fn($w) => $w !== '');   // skip the ones not translated yet