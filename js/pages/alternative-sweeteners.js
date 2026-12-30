/* ==========================================================================
   RT CHOCOS — BEYOND SUGAR (EXACT ARTWORK + LIVE DROPLET & HOTSPOT STAGE)
   LAYERS a DPR-scaled real-time physics golden nectar drop, internal teardrop
   shimmer, dewdrop glints, and drifting sunlit motes directly onto the exact
   unstretched 1600x901 leaf & droplet artwork, plus 6 pixel-locked left
   category hotspots, right-side Category Panel, quiet 16-sweetener explorer,
   4-tab Knowledge Drawer, and Compare Modal.
   ========================================================================== */
(() => {
  const pageEl = document.getElementById('alt-sweeteners-page');
  if (!pageEl) return;

  const prefix = pageEl.dataset.pathPrefix || '';
  const IMG_BASE = `${prefix}assets/sweeteners/`;
  const SUCROSE_CURVE = 'M 10 92 Q 65 18, 145 24 T 340 82';

  /* 6 Categories — 5 live right-side orbital nodes + Traditional & Unrefined chip */
  const CATEGORIES = [
    {
      id: 'traditional',
      num: '01',
      label: 'Traditional & Unrefined',
      shortLabel: '01 Traditional',
      desc: 'Minimally processed Indian heritage sugars bringing warm cane, palm, and fruit notes — manage moisture before grinding.',
      rgb: '238, 162, 58',
      orb: null,
      items: ['khandsari', 'jaggery', 'coconut', 'date'],
      metrics: { sweetness: '0.6 – 1.0×', calories: '3.2 – 3.9 kcal/g', role: 'Full Bulk' }
    },
    {
      id: 'intense',
      num: '02',
      label: 'High-Intensity Sweeteners',
      shortLabel: '02 High-Intensity',
      desc: 'Trace zero-calorie sweetness (150–600× sugar). Always paired with a bulking base to replace missing chocolate volume.',
      rgb: '255, 214, 112',
      orb: { xPct: 30, yPct: 11, labelHtml: 'High-Intensity<br>Sweeteners', icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>' },
      items: ['stevia', 'sucralose', 'monkfruit'],
      metrics: { sweetness: '150 – 600×', calories: '0 kcal/g', role: 'Trace Only' }
    },
    {
      id: 'bulk',
      num: '03',
      label: 'Bulk Sweeteners',
      shortLabel: '03 Bulk',
      desc: 'Crystalline and rare-sugar bases supplying physical volume, flow, and snap in reduced-sugar and sugar-free bars.',
      rgb: '234, 174, 78',
      orb: { xPct: 14, yPct: 30.5, labelHtml: 'Bulk<br>Sweeteners', icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"><path d="m12 3 4.5 2.6v5.2L12 13.4 7.5 10.8V5.6Z"/><path d="M12 8.2 16.5 5.6M12 8.2 7.5 5.6M12 8.2v5.2"/><path d="m7.5 10.8 4.5 2.6v5.2l-4.5 2.6L3 18.6v-5.2Z"/><path d="M7.5 16 12 13.4M7.5 16 3 13.4M7.5 16v5.2"/><path d="m16.5 10.8 4.5 2.6v5.2l-4.5 2.6-4.5-2.6v-5.2Z"/><path d="M16.5 16 21 13.4M16.5 16 12 13.4M16.5 16v5.2"/></svg>' },
      items: ['allulose', 'erythritol', 'isomalt'],
      metrics: { sweetness: '0.45 – 0.7×', calories: '0.2 – 2.0 kcal/g', role: '1:1 Bulk' }
    },
    {
      id: 'rare',
      num: '04',
      label: 'Rare Sugars',
      shortLabel: '04 Rare Sugars',
      desc: 'Low-impact natural rare monosaccharides like Allulose (D-Psicose) — cleanest sucrose-like melt; keep refining below 45°C.',
      rgb: '255, 232, 168',
      orb: { xPct: 6, yPct: 50, labelHtml: 'Rare<br>Sugars', icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"><polygon points="8,7 13,9.5 13,15 8,17.5 3,15 3,9.5"/><polygon points="17.5,11 21.5,13 21.5,17.5 17.5,19.5 13.5,17.5 13.5,13"/><line x1="13" y1="9.5" x2="17" y2="6.5"/><line x1="3" y1="9.5" x2="1" y2="7"/><line x1="8" y1="17.5" x2="8" y2="21"/></svg>' },
      items: ['allulose'],
      metrics: { sweetness: '~0.7×', calories: '~0.4 kcal/g', role: 'Clean Melt' }
    },
    {
      id: 'polyols',
      num: '05',
      label: 'Polyols',
      shortLabel: '05 Polyols',
      desc: 'Sugar alcohols offering snap and moisture stability (or soft ganache humectancy). ≥10% requires FSSAI laxative advisory.',
      rgb: '182, 224, 198',
      orb: { xPct: 14, yPct: 69.5, labelHtml: 'Polyols', icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.8S6 10.2 6 14.7a6 6 0 0 0 12 0C18 10.2 12 2.8 12 2.8Z"/><path d="M9.6 15.2a2.6 2.6 0 0 0 2.2 2.1" opacity="0.65"/></svg>' },
      items: ['xylitol', 'maltitol', 'sorbitol', 'erythritol'],
      metrics: { sweetness: '0.5 – 1.0×', calories: '0.2 – 2.6 kcal/g', role: 'Bars / Fillings' }
    },
    {
      id: 'functional',
      num: '06',
      label: 'Functional Sweeteners',
      shortLabel: '06 Functional',
      desc: 'Soluble prebiotic dietary fibres that enrich fibre claims and build co-bulk structure — check DP grade and gut tolerance.',
      rgb: '198, 220, 128',
      orb: { xPct: 30, yPct: 89, labelHtml: 'Functional<br>Sweeteners', icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg>' },
      items: ['inulin', 'fos', 'dextrin'],
      metrics: { sweetness: '0 – 0.5×', calories: '1.5 – 2.0 kcal/g', role: 'Prebiotic Bulk' }
    }
  ];

  /* All 16 Verified Chocolate Sweeteners (Single Source of Truth) */
  const SWEETENERS = [
    {
      id: 'khandsari',
      primaryCat: 'traditional',
      kicker: '01 · Traditional & Unrefined',
      shortName: 'Khandsari',
      name: 'Khandsari Sugar',
      sub: 'Desi Khand  |  Unrefined Cane Sugar',
      summary: 'Closest 1:1 sulphurless swap for white sugar with crisp snap and warm cane depth.',
      img: 'hero-khandsari.jpg',
      fssaiTag: 'Permitted',
      fssaiType: 'ok',
      sweetness: '~95–100%',
      gi: 'GI ~60–65',
      calories: '3.9 kcal/g',
      cooling: 'None',
      tempCeiling: '45–55°C',
      tempNote: 'Standard refining & conching',
      sweetSpotPct: '30–45%',
      sweetSpotNote: '1:1 swap in dark or milk bars',
      riskIdeal: { label: 'Moderate', level: 'mod', pct: 46 },
      riskMonsoon: { label: 'High', level: 'high', pct: 74 },
      specs: {
        origin: 'Traditional, minimally processed sulphurless cane sugar from India (~95%+ sucrose).',
        sensory: 'Clean sweetness with gentle, warm caramel–molasses notes.',
        bulkRole: '1:1 bulk to white sugar; contributes full body and structure.',
        texture: 'Supports smoothness, crisp snap, and a rounded mouthfeel.',
        moisture: 'Mildly hygroscopic; holds trace moisture—keep sealed in monsoon.',
        processing: 'Mill fine (~20µm), ensure low starting moisture, and refine patiently for silkiness.'
      },
      insightTitle: 'RT Chocos Insight',
      insight: 'A natural choice when you want clean sweetness with Indian character in bean-to-bar chocolate. Manage starting moisture and particle size for the best snap and stability.',
      snapScore: 92,
      snapType: 'crisp',
      snapText: 'Crisp, clean break—virtually identical to refined white sucrose.',
      curvePath: 'M 10 92 Q 70 18, 150 26 T 340 76',
      curveNote: 'Fast, clean onset with a brief warm cane tail.',
      mistakes: ['Leaving bags open in coastal humidity before grinding.', 'Expecting unrefined khandsari to lower total sugar on the nutrition panel.'],
      fssaiDetail: 'Permitted conventional cane sugar under FSSAI standards. Counts as added sugar on Indian nutrition labels—valued for sulphurless purity, not low-GI claims.',
      myth: 'Unrefined khandsari is low-GI and works for sugar-free claims.',
      reality: 'It remains ~95%+ sucrose with a GI close to table sugar. Use it for clean-label Indian terroir, not diabetic claims.',
      metrics: { snap: 92, clean: 90, heat: 90, monsoon: 62, bulk: true }
    },
    {
      id: 'coconut',
      primaryCat: 'traditional',
      kicker: '01 · Traditional & Unrefined',
      shortName: 'Coconut Sugar',
      name: 'Coconut Sugar',
      sub: 'Dehydrated Palm Blossom Sap',
      summary: 'Warm caramel–butterscotch depth for dark bars; pre-dry before grinding in humid weather.',
      img: 'hero-coconut.jpg',
      fssaiTag: 'Permitted',
      fssaiType: 'ok',
      sweetness: '~90%',
      gi: 'GI 35–54',
      calories: '3.8 kcal/g',
      cooling: 'None',
      tempCeiling: '45–50°C',
      tempNote: 'Watch browning in milk bars',
      sweetSpotPct: '25–40%',
      sweetSpotNote: 'Bold 65–75% dark origins',
      riskIdeal: { label: 'High', level: 'high', pct: 70 },
      riskMonsoon: { label: 'V.High', level: 'vhigh', pct: 90 },
      specs: {
        origin: 'Dehydrated sap tapped from coconut palm flower buds (70–80% sucrose + trace glucose/fructose).',
        sensory: 'Warm butterscotch, brown-sugar, and roasted caramel depth.',
        bulkRole: 'Near 1:1 bulk replacer; carries full bar structure.',
        texture: 'Solid snap once pre-dried; slightly rustic warm palate.',
        moisture: 'Hygroscopic—pulls ambient humidity fast and thickens melanger paste.',
        processing: 'Pre-dry briefly at low heat before refining to prevent seizing and dull gloss.'
      },
      insightTitle: 'RT Chocos Insight',
      insight: 'Use coconut sugar for flavour synergy with earthy or nutty cacao—not diabetic positioning. A quick pre-dry before grinding saves hours of fighting a thick, stubborn batch.',
      snapScore: 80,
      snapType: 'firm',
      snapText: 'Good structural snap when properly pre-dried and refined.',
      curvePath: 'M 10 94 Q 85 28, 175 30 T 340 62',
      curveNote: 'Slightly slower onset with a lingering caramel–toffee finish.',
      mistakes: ['Adding straight from the bag during monsoon without low-heat pre-drying.', 'Pairing with delicate floral single-estate beans where caramel notes overpower fruitiness.'],
      fssaiDetail: 'Permitted natural sugar under FSSAI regulations. Counts as added sugar on nutrition panels. University of Sydney GI testing measured ~54 (not a flat 35).',
      myth: 'Coconut sugar has a flat GI of 35 and is a diabetic-safe sugar swap.',
      reality: 'It is still 70–80% sucrose; GI varies 35–54 across studies because of batch and botanical differences.',
      metrics: { snap: 80, clean: 82, heat: 68, monsoon: 38, bulk: true }
    },
    {
      id: 'jaggery',
      primaryCat: 'traditional',
      kicker: '01 · Traditional & Unrefined',
      shortName: 'Jaggery',
      name: 'Palm Jaggery',
      sub: 'Karupatti  |  Palmyra Palm Sap',
      summary: 'Deep smoky South Indian heritage flavour; dehydrate thoroughly and foil-seal bars.',
      img: 'hero-jaggery.jpg',
      fssaiTag: 'Permitted',
      fssaiType: 'ok',
      sweetness: '~80–90%',
      gi: 'GI ~40–55',
      calories: '3.8 kcal/g',
      cooling: 'None',
      tempCeiling: '42–48°C',
      tempNote: 'Darkens rapidly if overheated',
      sweetSpotPct: '20–35%',
      sweetSpotNote: 'Or blend 50:50 with Khandsari',
      riskIdeal: { label: 'V.High', level: 'vhigh', pct: 86 },
      riskMonsoon: { label: 'Critical', level: 'vhigh', pct: 98 },
      specs: {
        origin: 'Evaporated palmyra palm sap rooted in South Indian heritage; holds sucrose plus free invert sugars.',
        sensory: 'Deep smoky molasses, toasted spice, and earthy regional complexity.',
        bulkRole: 'Full bulk contributor, though moisture and invert sugars vary per producer.',
        texture: 'Slightly softer rustic break; requires extended refining to remove grit.',
        moisture: 'Very hygroscopic—high risk of melanger seizing and sticky surface bloom.',
        processing: 'Dehydrate thoroughly, sieve fine before grinding, and lock bars in barrier foil.'
      },
      insightTitle: 'RT Chocos Insight',
      insight: 'Extraordinary for distinctive South Indian origin bars when treated with respect: always measure batch-to-batch moisture, dehydrate thoroughly, and seal inside airtight foil.',
      snapScore: 68,
      snapType: 'soft',
      snapText: 'Slightly softer, rustic break due to natural invert sugar content.',
      curvePath: 'M 10 95 Q 95 34, 190 36 T 340 54',
      curveNote: 'Deep smoky molasses curve that lingers well after melting.',
      mistakes: ['Skipping dehydration and fine sieving before refining.', 'Packing in paper-only wrappers without a moisture-barrier foil inner layer.'],
      fssaiDetail: 'Permitted traditional sweetener under FSSAI standards. Counts as added sugar; batch moisture and composition fluctuate widely between artisanal suppliers.',
      myth: 'Powdered palm jaggery swaps 1:1 for dry cane sugar in any craft bar.',
      reality: 'Even “dry” jaggery powder traps hidden moisture and invert sugars that thicken chocolate fast unless dehydrated first.',
      metrics: { snap: 68, clean: 76, heat: 58, monsoon: 22, bulk: true }
    },
    {
      id: 'date',
      primaryCat: 'traditional',
      kicker: '01 · Traditional & Unrefined',
      shortName: 'Date Sugar',
      name: 'Date Sugar',
      sub: 'Whole Dehydrated Date Powder',
      summary: 'Whole-fruit powder with 8–10% fibre that soaks up cocoa butter—raise fat +4–8%.',
      img: 'hero-date.jpg',
      fssaiTag: 'Permitted',
      fssaiType: 'ok',
      sweetness: '~60–70%',
      gi: 'GI ~42–55',
      calories: '3.2 kcal/g',
      cooling: 'None',
      tempCeiling: '44–50°C',
      tempNote: 'Monitor friction heat closely',
      sweetSpotPct: '20–30%',
      sweetSpotNote: 'Add +4–8% extra cocoa butter',
      riskIdeal: { label: 'High', level: 'high', pct: 72 },
      riskMonsoon: { label: 'V.High', level: 'vhigh', pct: 90 },
      specs: {
        origin: 'Whole dried dates finely milled into powder—retaining natural fruit sugars plus 8–10% insoluble fibre.',
        sensory: 'Mild, rounded caramel–toffee fruit sweetness with low bite.',
        bulkRole: 'Whole-fruit bulk ingredient rather than an extracted crystalline sugar.',
        texture: 'Soft, cushioned, slightly chewy bite—insoluble fibre does not dissolve in saliva.',
        moisture: 'Fruit solids and plant fibre absorb ambient humidity and clump quickly if unsealed.',
        processing: 'Raise cocoa butter by +4–8% to compensate for fibre oil-absorption and keep flow pourable.'
      },
      insightTitle: 'RT Chocos Insight',
      insight: 'Think of date powder as a whole fruit ingredient, not a sugar. Adjust your fat percentage upward to restore moulding flow and embrace the softer, fruit-forward bite.',
      snapScore: 58,
      snapType: 'soft',
      snapText: 'Soft, cushioned break rather than a glassy snap.',
      curvePath: 'M 10 95 Q 105 44, 200 42 T 340 60',
      curveNote: 'Mild, rounded fruit sweetness with soft body on the finish.',
      mistakes: ['Using standard fat percentages—the melted chocolate turns too thick to mould cleanly.', 'Expecting mirror gloss and a glassy snap from fibrous fruit powder.'],
      fssaiDetail: 'Permitted whole fruit ingredient under FSSAI. Supports “no refined sugar / fruit-sweetened” positioning; total natural sugars must still be declared.',
      myth: 'Date powder melts smoothly just like brown sugar once refined in a melanger.',
      reality: 'Its 8–10% insoluble plant fibre behaves like a sponge, soaking up cocoa butter and spiking viscosity sharply.',
      metrics: { snap: 58, clean: 80, heat: 64, monsoon: 35, bulk: true }
    },
    {
      id: 'allulose',
      primaryCat: 'rare',
      kicker: '03 Bulk  ·  04 Rare Sugars',
      shortName: 'Allulose',
      name: 'Allulose',
      sub: 'D-Psicose  |  Rare Sugar',
      summary: 'Cleanest sucrose-like sugar-free melt; keep refining below 45°C and seal from humidity.',
      img: 'hero-bulk.jpg',
      fssaiTag: 'NSF Req.',
      fssaiType: 'nsf',
      sweetness: '~70%',
      gi: 'GI 0',
      calories: '0.4 kcal/g',
      cooling: 'None',
      tempCeiling: '< 45°C',
      tempNote: 'Early Maillard browning w/ milk',
      sweetSpotPct: '22–28%',
      sweetSpotNote: '+ 0.08–0.25% Monk Fruit',
      riskIdeal: { label: 'V.High', level: 'vhigh', pct: 86 },
      riskMonsoon: { label: 'Critical', level: 'vhigh', pct: 98 },
      specs: {
        origin: 'Rare sugar found naturally in figs and raisins; commercially produced via enzymatic conversion of fructose.',
        sensory: 'Closest clean sweetness to sucrose with zero minty cooling and zero bitter aftertaste.',
        bulkRole: 'Low-calorie bulk base (~0.4 kcal/g, GI 0); ~30% less sweet than sucrose so best paired.',
        texture: 'Silky, creamy melt; noticeably softer snap due to low glass transition (Tg ≈ −6.5°C).',
        moisture: 'Highly hygroscopic—bars turn tacky quickly in coastal Indian monsoon without foil.',
        processing: 'Keep milk chocolate refining strictly below 45°C to prevent rapid ketohexose Maillard browning.'
      },
      insightTitle: 'RT Chocos Insight',
      insight: 'At ~25% in a clean-label milk bar with a trace touch of monk fruit, allulose delivers the most natural sugar-free melt—just respect the 45°C ceiling and airtight foil.',
      snapScore: 62,
      snapType: 'soft',
      snapText: 'Noticeably softer snap due to sub-zero glass transition (Tg ≈ −6.5°C).',
      curvePath: 'M 10 92 Q 72 26, 155 32 T 340 78',
      curveNote: 'Remarkably close to sucrose—clean onset, zero cooling chill.',
      mistakes: ['Refining milk chocolate above 45°C—triggers rapid browning and thickening.', 'Using weak paper packaging in Mumbai or coastal humidity.'],
      fssaiDetail: 'Regulated under FSSAI Non-Specified Food / Food Ingredient (NSF/FI) Regulations, 2017. Approvals are applicant- and category-specific—commercial brands must source from a supplier holding valid NSF approval covering chocolate. US FDA “added sugar” exemptions do not automatically apply in India.',
      myth: 'Allulose is a 1:1 drop-in swap for white sugar that caramelises safely above 45°C.',
      reality: 'Maillard browning with milk proteins begins early above 45°C, and the 30% sweetness gap makes solo allulose taste flat.',
      metrics: { snap: 62, clean: 96, heat: 42, monsoon: 24, bulk: true }
    },
    {
      id: 'erythritol',
      primaryCat: 'bulk',
      kicker: '03 Bulk  ·  05 Polyols',
      shortName: 'Erythritol',
      name: 'Erythritol',
      sub: 'INS 968  |  Fermented Polyol',
      summary: 'Crisp monsoon-stable snap at 15–22% blends; strong cooling chill at high solo dosage.',
      img: 'hero-bulk.jpg',
      fssaiTag: 'Permitted*',
      fssaiType: 'ok',
      sweetness: '~70%',
      gi: 'GI 0',
      calories: '0.2 kcal/g',
      cooling: 'Strong',
      tempCeiling: '50–60°C',
      tempNote: 'Heat-stable; zero browning',
      sweetSpotPct: '15–22%',
      sweetSpotNote: 'Blended to soften cooling chill',
      riskIdeal: { label: 'Low', level: 'low', pct: 20 },
      riskMonsoon: { label: 'Low', level: 'low', pct: 28 },
      specs: {
        origin: '4-carbon sugar alcohol (polyol) produced via natural fermentation of glucose.',
        sensory: 'Clean sweetness accompanied by a pronounced minty cooling effect (−42.9 cal/g).',
        bulkRole: 'High-stability bulking polyol (~0.2 kcal/g, GI 0) often blended at 15–22%.',
        texture: 'Firm, dry, crisp snap; prone to gritty recrystallisation above 25–30% solo.',
        moisture: 'Very low hygroscopicity—one of the safest sugar-free bases for Indian monsoon.',
        processing: 'Heat-stable with zero Maillard browning; micro-mill well to avoid cooling grit.'
      },
      insightTitle: 'R&D Perspective',
      insight: 'Rarely ideal at 100% replacement, but as a 15–20% structural partner alongside allulose or fibre, erythritol solves both snap and monsoon stickiness.',
      snapScore: 90,
      snapType: 'crisp',
      snapText: 'Firm, dry, crisp snap—holds structure reliably in humid climates.',
      curvePath: 'M 10 92 Q 65 28, 145 34 T 340 86',
      curveNote: 'Clean sweetness paired with a distinct cooling finish on the tongue.',
      mistakes: ['Using 30%+ solo erythritol—causes overpowering cooling and gritty crystals.', 'Forgetting the mandatory FSSAI ≥10% polyol laxative declaration on pack.'],
      fssaiDetail: 'Permitted polyol (INS 968). Under FSSAI Labelling and Display Regulations, products containing ≥10% polyols must state: “Polyols may have laxative effect”—even though ~90% of erythritol is absorbed in the small intestine.',
      myth: 'Erythritol causes the same severe stomach upset as maltitol because both carry the warning.',
      reality: 'The laxative text is a blanket FSSAI threshold rule for ≥10% polyols; erythritol is clinically far gentler than maltitol.',
      metrics: { snap: 90, clean: 60, heat: 96, monsoon: 92, bulk: true }
    },
    {
      id: 'isomalt',
      primaryCat: 'bulk',
      kicker: '03 · Bulk Sweeteners',
      shortName: 'Isomalt',
      name: 'Isomalt',
      sub: 'INS 953  |  Disaccharide Polyol',
      summary: 'Neutral, non-cooling glassy snap for sugar-free moulded bars—boost its mild 50% sweetness.',
      img: 'hero-bulk.jpg',
      fssaiTag: 'Permitted*',
      fssaiType: 'ok',
      sweetness: '~45–65%',
      gi: 'GI ~2–9',
      calories: '2.0 kcal/g',
      cooling: 'Very Low',
      tempCeiling: '50–65°C',
      tempNote: 'Very stable; resists browning',
      sweetSpotPct: '25–40%',
      sweetSpotNote: 'Pair w/ intense boost for full sweet',
      riskIdeal: { label: 'Low', level: 'low', pct: 22 },
      riskMonsoon: { label: 'Low', level: 'low', pct: 32 },
      specs: {
        origin: 'Equimolar mixture of two sugar alcohols derived from enzymatic rearrangement and hydrogenation of sucrose.',
        sensory: 'Neutral, clean mild sweetness (~50% of sucrose) with virtually no cooling effect.',
        bulkRole: 'Structural 1:1 bulk replacer ideal for glossy shells and sugar-free moulded bars.',
        texture: 'Crisp snap and smooth melt; requires intense co-sweetener if full sweetness is needed.',
        moisture: 'Low hygroscopicity—resists surface stickiness and sugar bloom well in storage.',
        processing: 'Very heat-stable during conching; verify particle fineness so melt never feels sandy.'
      },
      insightTitle: 'R&D Perspective',
      insight: 'A favourite among European chocolatiers for neutral flavour and rock-solid snap without minty chill—just boost its gentle sweetness thoughtfully and watch total polyol dose.',
      snapScore: 88,
      snapType: 'crisp',
      snapText: 'Clean, glassy snap with excellent dimensional stability.',
      curvePath: 'M 10 94 Q 82 40, 170 42 T 340 84',
      curveNote: 'Mild, steady sweetness with almost zero cooling tail.',
      mistakes: ['Using solo isomalt and wondering why the bar tastes noticeably less sweet.', 'Overlooking the mandatory FSSAI ≥10% polyol laxative declaration.'],
      fssaiDetail: 'Permitted polyol (INS 953) under FSSAI Appendix A (GMP). Products with ≥10% polyols must carry the statutory warning: “Polyols may have laxative effect.”',
      myth: 'Isomalt is a zero-calorie, zero-sweetener sugar replacement.',
      reality: 'It delivers ~2.0 kcal/g with mild (~50%) sweetness—its strength is structural bulk and low hygroscopicity.',
      metrics: { snap: 88, clean: 86, heat: 96, monsoon: 88, bulk: true }
    },
    {
      id: 'xylitol',
      primaryCat: 'polyols',
      kicker: '05 · Polyols',
      shortName: 'Xylitol',
      name: 'Xylitol',
      sub: 'INS 967  |  5-Carbon Polyol',
      summary: 'Matches sugar sweetness 1:1 with a sharp icy chill—best suited to mint or citrus bars.',
      img: 'hero-bulk.jpg',
      fssaiTag: 'Permitted*',
      fssaiType: 'ok',
      sweetness: '~95–100%',
      gi: 'GI ~7–13',
      calories: '2.4 kcal/g',
      cooling: 'Very Strong',
      tempCeiling: '50–55°C',
      tempNote: 'No Maillard browning',
      sweetSpotPct: '15–30%',
      sweetSpotNote: 'Watch cooling & pet-safety label',
      riskIdeal: { label: 'Moderate', level: 'mod', pct: 48 },
      riskMonsoon: { label: 'High', level: 'high', pct: 68 },
      specs: {
        origin: '5-carbon sugar alcohol naturally present in birch wood, corn cobs, and berries.',
        sensory: 'Full 1:1 sucrose sweetness paired with the strongest icy cooling sensation of common polyols.',
        bulkRole: '1:1 crystalline bulk replacement; prized in dental/low-GI confectionery.',
        texture: 'Crisp bite and smooth melt; cooling chill suits mint or peppermint chocolate best.',
        moisture: 'Moderately hygroscopic—more moisture-sensitive than erythritol or maltitol.',
        processing: 'Refines easily; keep finished chocolate sealed from humidity to preserve gloss.'
      },
      insightTitle: 'R&D Perspective',
      insight: 'Matches sugar sweetness gram-for-gram—making it tempting in prototypes—but its icy chill dominates subtle single-origin cacao unless paired with mint or citrus.',
      snapScore: 86,
      snapType: 'crisp',
      snapText: 'Good crisp snap with a pronounced icy cooling melt.',
      curvePath: 'M 10 92 Q 62 18, 142 26 T 340 84',
      curveNote: 'Fast 1:1 sweet onset shadowed by strong minty cooling.',
      mistakes: ['Using solo xylitol in delicate floral dark bars—the chill masks origin aromatics.', 'Ignoring extreme toxicity to dogs in household warning copy and digestive limits.'],
      fssaiDetail: 'Permitted polyol (INS 967) under FSSAI Appendix A. Mandatory declaration “Polyols may have laxative effect” applies at ≥10% usage. Note: extremely toxic to dogs—clear advisory labelling is good practice.',
      myth: 'Xylitol tastes completely indistinguishable from table sugar in chocolate.',
      reality: 'Sweetness matches sucrose, but its high negative heat of solution creates a sharp cooling sensation on the tongue.',
      metrics: { snap: 86, clean: 56, heat: 90, monsoon: 54, bulk: true }
    },
    {
      id: 'maltitol',
      primaryCat: 'polyols',
      kicker: '05 · Polyols',
      shortName: 'Maltitol',
      name: 'Maltitol',
      sub: 'INS 965  |  Disaccharide Polyol',
      summary: 'Supermarket sugar-free workhorse with 1:1 snap, but carries GI ~35 and gut distress.',
      img: 'hero-bulk.jpg',
      fssaiTag: 'Permitted*',
      fssaiType: 'ok',
      sweetness: '~75–90%',
      gi: 'GI ~35',
      calories: '2.2 kcal/g',
      cooling: 'Minimal',
      tempCeiling: '50–60°C',
      tempNote: 'Predictable on factory lines',
      sweetSpotPct: '30–45%',
      sweetSpotNote: 'Mass-market only (declining in craft)',
      riskIdeal: { label: 'Low', level: 'low', pct: 22 },
      riskMonsoon: { label: 'Low', level: 'low', pct: 32 },
      specs: {
        origin: 'Disaccharide polyol produced by hydrogenating maltose from corn or wheat starch.',
        sensory: 'Familiar sucrose-like sweetness with minimal cooling effect.',
        bulkRole: 'Classic industrial 1:1 bulk replacer found in most supermarket “sugar-free” bars.',
        texture: 'Near-identical glassy snap, gloss, and smooth melt to white sugar.',
        moisture: 'Low moisture pickup—delivers long commercial shelf life across climates.',
        processing: 'Tempers and runs predictably on standard industrial chocolate moulding lines.'
      },
      insightTitle: 'R&D Perspective',
      insight: 'Technically effortless in chocolate, which explains its supermarket dominance—but clean-label brands increasingly phase it out over GI ~35 impact and digestive backlash.',
      snapScore: 94,
      snapType: 'crisp',
      snapText: 'Near-identical glassy snap and sheen to regular white sugar.',
      curvePath: 'M 10 92 Q 68 20, 152 24 T 340 78',
      curveNote: 'Very close to table sugar with almost no cooling sensation.',
      mistakes: ['Marketing maltitol bars as “keto” or “zero glycemic impact”.', 'Ignoring serving-size gut tolerance limits (~30–50 g/day ferments strongly).'],
      fssaiDetail: 'Permitted polyol (INS 965). Mandatory FSSAI declaration “Polyols may have laxative effect” applies at ≥10% usage. Clinically ferments heavily in the large intestine above ~30–50 g/day.',
      myth: 'Maltitol chocolate is zero-impact and keto-friendly because it says “No Added Sugar”.',
      reality: 'Crystalline maltitol carries a GI of ~35 (maltitol syrup up to ~52) and ~2.1–2.4 kcal/g, with notable digestive distress at high servings.',
      metrics: { snap: 94, clean: 86, heat: 94, monsoon: 90, bulk: true }
    },
    {
      id: 'sorbitol',
      primaryCat: 'polyols',
      kicker: '05 · Polyols',
      shortName: 'Sorbitol',
      name: 'Sorbitol',
      sub: 'INS 420  |  Polyol Humectant',
      summary: 'Water-binding humectant built for soft ganache & truffle centres, not solid bars.',
      img: 'hero-bulk.jpg',
      fssaiTag: 'Permitted*',
      fssaiType: 'ok',
      sweetness: '~50–60%',
      gi: 'GI ~9',
      calories: '2.6 kcal/g',
      cooling: 'Moderate',
      tempCeiling: '48–55°C',
      tempNote: 'Humectant — shines in fillings',
      sweetSpotPct: '3–8%',
      sweetSpotNote: 'Ganache & truffle fillings, not solid bars',
      riskIdeal: { label: 'High', level: 'high', pct: 74 },
      riskMonsoon: { label: 'Critical', level: 'vhigh', pct: 95 },
      specs: {
        origin: '6-carbon sugar alcohol produced by hydrogenating glucose; classic confectionery humectant.',
        sensory: 'Cool, gentle sweetness (~55% of sucrose) with smooth mouth-coating feel.',
        bulkRole: 'Water-binding humectant used in soft centres & ganaches—poor solo bar bulk.',
        texture: 'Keeps truffles soft and extends ganache shelf life by locking free water activity.',
        moisture: 'Strongly hygroscopic—pulls humidity fast and causes tacky bloom on moulded bars.',
        processing: 'Best deployed in ganache/water-based fillings at 3–8%; avoid high doses in tempered shells.'
      },
      insightTitle: 'R&D Perspective',
      insight: 'Save sorbitol for soft ganache centres where water-binding prevents drying and crystallisation—keep it out of solid snap-focused chocolate bars in humid Indian climates.',
      snapScore: 44,
      snapType: 'soft',
      snapText: 'Soft, plastic feel—weak snap when used as a primary bar sweetener.',
      curvePath: 'M 10 95 Q 88 38, 178 40 T 340 82',
      curveNote: 'Mild sweetness with gentle cooling and slow fade.',
      mistakes: ['Replacing sugar 1:1 in solid bars—results in dull, tacky, bloom-prone bars.', 'Ignoring sorbitol-specific digestive sensitivity and FSSAI ≥10% polyol warning.'],
      fssaiDetail: 'Permitted polyol (INS 420) under FSSAI Appendix A. Mandatory statutory warning “Polyols may have laxative effect” applies at ≥10% usage; check specific product-category advisories for sorbitol.',
      myth: 'Sorbitol behaves like maltitol in moulded sugar-free chocolate bars.',
      reality: 'Sorbitol is far more hygroscopic and lower melting—it belongs in ganache/fillings, not solid bars.',
      metrics: { snap: 44, clean: 72, heat: 78, monsoon: 20, bulk: true }
    },
    {
      id: 'inulin',
      primaryCat: 'functional',
      kicker: '06 · Functional & Specialty',
      shortName: 'Inulin',
      name: 'Chicory Inulin',
      sub: 'Prebiotic Dietary Fibre  |  DP Grade',
      summary: 'Structural prebiotic fibre—always specify chain length (DP) for sweetness & viscosity.',
      img: 'hero-fibre.jpg',
      fssaiTag: 'Permitted',
      fssaiType: 'ok',
      sweetness: '0–50%',
      gi: 'GI ~0–5',
      calories: '1.7 kcal/g',
      cooling: 'None',
      tempCeiling: '45–52°C',
      tempNote: 'Clumps if added to hot liquor',
      sweetSpotPct: '8–18%',
      sweetSpotNote: 'Co-bulker (verify DP grade on CoA)',
      riskIdeal: { label: 'High', level: 'high', pct: 68 },
      riskMonsoon: { label: 'V.High', level: 'vhigh', pct: 88 },
      specs: {
        origin: 'Soluble prebiotic fructan fibre extracted from chicory root.',
        sensory: 'Neutral (long-chain DP >23) to mildly sweet (short-chain DP <10); zero cooling.',
        bulkRole: 'Structural co-bulker and fibre-enrichment ingredient—not a standalone sweetener.',
        texture: 'Long-chain adds creamy body but can spike viscosity and feel pasty at high doses.',
        moisture: 'Hygroscopic—absorbs ambient humidity rapidly and thickens chocolate paste if damp.',
        processing: 'Specify chain length (DP) on CoA; disperse gradually with cocoa butter & lecithin.'
      },
      insightTitle: 'RT Chocos Insight',
      insight: 'Always read the DP grade on the CoA first. Short-chain is mildly sweet and fluid; long-chain is unsweet and dramatically thickens chocolate viscosity.',
      snapScore: 76,
      snapType: 'firm',
      snapText: 'Adds structural body and firms softer bases; dense at high dosages.',
      curvePath: 'M 10 96 Q 110 64, 210 64 T 340 84',
      curveNote: 'Short-chain offers mild sweetness; long-chain stays nearly neutral.',
      mistakes: ['Ordering generic “inulin” without specifying chain length (DP) on the spec sheet.', 'Overloading >20% per bar—triggers noticeable bloating in sensitive consumers.'],
      fssaiDetail: 'Permitted dietary fibre ingredient under FSSAI standards. Supports “Source of Fibre” or “High Fibre” claims when statutory thresholds are met.',
      myth: 'All chicory root inulin behaves identically inside a chocolate recipe.',
      reality: 'Performance shifts completely with Degree of Polymerisation (DP): short-chain sweetens and flows, long-chain thickens heavily.',
      metrics: { snap: 76, clean: 84, heat: 72, monsoon: 40, bulk: true }
    },
    {
      id: 'fos',
      primaryCat: 'functional',
      kicker: '06 · Functional & Specialty',
      shortName: 'FOS',
      name: 'FOS',
      sub: 'Fructo-oligosaccharides  |  Short-Chain Prebiotic',
      summary: 'Light, sugar-like short-chain prebiotic fibre with friendlier flow than long-chain inulin.',
      img: 'hero-fibre.jpg',
      fssaiTag: 'Permitted',
      fssaiType: 'ok',
      sweetness: '~30–50%',
      gi: 'GI ~0–5',
      calories: '1.5 kcal/g',
      cooling: 'None',
      tempCeiling: '45–52°C',
      tempNote: 'Lower viscosity than long inulin',
      sweetSpotPct: '8–15%',
      sweetSpotNote: 'Co-bulker w/ erythritol or allulose',
      riskIdeal: { label: 'High', level: 'high', pct: 72 },
      riskMonsoon: { label: 'V.High', level: 'vhigh', pct: 90 },
      specs: {
        origin: 'Short-chain soluble prebiotic fructans (DP 2–8) produced from chicory inulin or enzymatic sucrose conversion.',
        sensory: 'Pleasant, rounded sugar-like sweetness (~30–50% of sucrose) with no off-notes.',
        bulkRole: 'Functional low-calorie fibre co-bulker supporting prebiotic and sugar-reduction claims.',
        texture: 'More fluid than long-chain inulin; blends smoothly into dark or milk chocolate matrices.',
        moisture: 'Quite hygroscopic—dry storage and moisture-barrier wrappers are essential in India.',
        processing: 'Keep dry powders sealed until batching; verify digestive tolerance per serving size.'
      },
      insightTitle: 'R&D Perspective',
      insight: 'FOS delivers friendlier flow and gentler sweetness than long-chain inulin—just cap total prebiotic load per serving so your bar stays kind to the gut.',
      snapScore: 70,
      snapType: 'firm',
      snapText: 'Moderate firming support; softer than sucrose when used alone.',
      curvePath: 'M 10 95 Q 92 50, 188 52 T 340 82',
      curveNote: 'Light, clean, sugar-like sweetness without cooling or bitterness.',
      mistakes: ['Treating FOS syrup like FOS powder—added water immediately seizes chocolate.', 'Stacking FOS + inulin above 15–20% per serving (gas/bloating risk).'],
      fssaiDetail: 'Recognized under Schedule IV (Prebiotic Compounds) of FSSAI Health Supplements / Nutraceuticals / Prebiotic & Probiotic Regulations. Functional or prebiotic claims require strict labelling compliance.',
      myth: 'FOS syrup can be dripped directly into melted tempered chocolate.',
      reality: 'Only thoroughly dried powder forms work in moulded chocolate; liquid syrups contain free water that seizes the paste.',
      metrics: { snap: 70, clean: 86, heat: 74, monsoon: 36, bulk: true }
    },
    {
      id: 'dextrin',
      primaryCat: 'functional',
      kicker: '06 · Functional & Specialty',
      shortName: 'Resistant Dextrin',
      name: 'Resistant Dextrin',
      sub: 'Soluble Prebiotic Fibre  |  Low-Sweet Bulker',
      summary: 'Neutral, gut-friendly prebiotic co-bulker with calmer Indian monsoon handling.',
      img: 'hero-fibre.jpg',
      fssaiTag: 'Permitted',
      fssaiType: 'ok',
      sweetness: '~0–10%',
      gi: 'GI ~0–10',
      calories: '1.5–2.0 kcal/g',
      cooling: 'None',
      tempCeiling: '50–60°C',
      tempNote: 'Highly stable across conching',
      sweetSpotPct: '10–20%',
      sweetSpotNote: 'Gentler gut tolerance than inulin',
      riskIdeal: { label: 'Moderate', level: 'mod', pct: 44 },
      riskMonsoon: { label: 'Moderate', level: 'mod', pct: 56 },
      specs: {
        origin: 'Non-digestible soluble dietary fibre made via controlled heat/enzyme modification of corn or wheat starch.',
        sensory: 'Virtually neutral taste (0–10% sweetness) with no cooling or metallic notes.',
        bulkRole: 'Low-calorie structural bulking fibre with notably higher gut tolerance than inulin.',
        texture: 'Maintains cleaner viscosity than long-chain inulin; firms bars softly without waxiness.',
        moisture: 'Better ambient stability than FOS or allulose; still benefits from sealed foil packs.',
        processing: 'Heat-stable through normal conching; pair with monk fruit or allulose for sweetness.'
      },
      insightTitle: 'R&D Perspective',
      insight: 'One of the smartest “invisible” co-bulkers for Indian functional bars: higher digestive tolerance than chicory inulin and calmer monsoon handling—just bring your sweetness separately.',
      snapScore: 78,
      snapType: 'firm',
      snapText: 'Clean structural firmness without dense pastiness.',
      curvePath: 'M 10 96 Q 120 82, 230 82 T 340 90',
      curveNote: 'Nearly flat, neutral profile—stays out of the cacao’s way.',
      mistakes: ['Using resistant dextrin expecting sweetness—it acts purely as clean bulk and fibre.', 'Skipping allergen verification if sourced from wheat rather than corn starch.'],
      fssaiDetail: 'Recognized under Schedule IV (Prebiotic Compounds) of FSSAI Prebiotic/Nutraceutical Regulations. Permitted as soluble dietary fibre in functional and sugar-reduced formulations.',
      myth: 'All bulking fibres cause the same intense bloating as chicory inulin.',
      reality: 'Resistant dextrin is fermented more slowly in the colon, offering meaningfully gentler digestive tolerance.',
      metrics: { snap: 78, clean: 88, heat: 90, monsoon: 64, bulk: true }
    },
    {
      id: 'monkfruit',
      primaryCat: 'intense',
      kicker: '02 · High-Intensity',
      shortName: 'Monk Fruit',
      name: 'Monk Fruit Extract',
      sub: 'Luo Han Guo  |  Mogroside V',
      summary: 'Clean zero-calorie trace booster (<0.25%) that closes the sweetness gap of bulk bases.',
      img: 'hero-intense.jpg',
      fssaiTag: 'NSF Req.',
      fssaiType: 'nsf',
      sweetness: '150–250×',
      gi: 'GI 0',
      calories: '0 kcal/g',
      cooling: 'None',
      tempCeiling: '55–65°C',
      tempNote: 'Heat-stable at trace dosage',
      sweetSpotPct: '0.08–0.25%',
      sweetSpotNote: 'Pre-blend in dry powders first',
      riskIdeal: { label: 'Low', level: 'low', pct: 16 },
      riskMonsoon: { label: 'Low', level: 'low', pct: 22 },
      specs: {
        origin: 'Zero-calorie extract from Siraitia grosvenorii fruit; sweetness comes from Mogroside V antioxidants.',
        sensory: 'Clean, rounded fruit sweetness with slightly delayed onset and gentle linger.',
        bulkRole: 'Zero-bulk trace co-sweetener—closes the 30% sweetness gap of allulose or erythritol.',
        texture: 'Zero structural or snap contribution; depends 100% on its bulking partner.',
        moisture: 'Used under 0.25%—negligible impact on bar humidity or bloom risk.',
        processing: 'Always pre-disperse into dry powders before refining to prevent uneven sweet spots.'
      },
      insightTitle: 'RT Chocos Insight',
      insight: 'Always verify the Mogroside V % on the CoA. High-purity extract looks expensive per kg, yet at 0.1–0.2% dosage it costs pennies per bar and finishes dead clean.',
      snapScore: 0,
      snapType: 'nobulk',
      snapText: 'Zero bulk — used under 0.25%, so it adds no physical snap or volume.',
      curvePath: 'M 10 95 Q 115 24, 215 22 T 340 48',
      curveNote: 'Delayed onset with a clean, rounded linger.',
      mistakes: ['Buying cheap low-purity (<25% Mogroside V) extract that brings melon off-notes.', 'Dumping trace extract straight into cocoa liquor without pre-dispersing.'],
      fssaiDetail: 'Regulated under FSSAI Non-Specified Food / Food Ingredient (NSF/FI) Regulations, 2017. Commercial brands must source from a supplier holding an active, category-appropriate NSF approval.',
      myth: 'You can craft a 2-ingredient chocolate bar using only cacao and pure monk fruit.',
      reality: 'At 200× sweetness you only need ~0.15%, leaving a 30–40% missing volume hole that requires a bulking base.',
      metrics: { snap: 0, clean: 92, heat: 96, monsoon: 95, bulk: false }
    },
    {
      id: 'stevia',
      primaryCat: 'intense',
      kicker: '02 · High-Intensity  ·  Global Ref. Only',
      shortName: 'Stevia',
      name: 'Stevia',
      sub: 'INS 960  |  Reb A vs. Reb M',
      summary: 'Global label reference (Reb M > Reb A) — NOT permitted in Indian chocolate (FCS 5.1.3).',
      img: 'hero-intense.jpg',
      fssaiTag: 'Restricted IN',
      fssaiType: 'ban',
      sweetness: '200–350×',
      gi: 'GI 0',
      calories: '0 kcal/g',
      cooling: 'None',
      tempCeiling: '55–65°C',
      tempNote: 'Stable — NOT permitted in IN choco',
      sweetSpotPct: '0.05–0.15%',
      sweetSpotNote: 'Global R&D ref. only (Reb M > Reb A)',
      riskIdeal: { label: 'Low', level: 'low', pct: 16 },
      riskMonsoon: { label: 'Low', level: 'low', pct: 22 },
      specs: {
        origin: 'Steviol glycosides extracted from Stevia rebaudiana leaves (Reb M is far cleaner than Reb A).',
        sensory: 'Delayed onset; Reb A carries bitter/licorice notes, whereas Reb M finishes cleaner.',
        bulkRole: 'Zero-bulk intense sweetener—requires a bulking base in global formulations.',
        texture: 'Zero structural contribution; completely governed by its bulking partner.',
        moisture: 'Trace dosage (<0.2%) has no effect on bar moisture absorption.',
        processing: 'For Indian label literacy only—NOT permitted in standard Indian chocolate (FCS 5.1.3 / 5.1.4).'
      },
      insightTitle: 'R&D Perspective',
      insight: 'Every Indian food technologist should understand Reb A vs. Reb M for decoding imported labels—while steering commercial Indian chocolate SKUs clear of INS 960 to avoid compliance risk.',
      snapScore: 0,
      snapType: 'nobulk',
      snapText: 'Zero bulk — trace reference only; contributes no snap or volume.',
      curvePath: 'M 10 96 Q 130 26, 230 22 T 340 42',
      curveNote: 'Delayed onset; Reb A lingers bitter/licorice while Reb M stays cleaner.',
      mistakes: ['Formulating a new Indian commercial chocolate SKU with INS 960.', 'Using cheap Reb A in high-% dark chocolate—amplifies astringent bitterness.'],
      fssaiDetail: 'CRITICAL INDIA RULE: Under FSSAI’s Nov 23, 2023 clarification (File No. RCD-12005/1/2021-Regulatory-FSSAI), steviol glycosides (INS 960) are NOT permitted in Cocoa & Chocolate products (FCS 5.1.3) or Imitation Chocolate (FCS 5.1.4), and FBOs cannot bypass this via NSF approval. Shelf sightings stem from outdated drafts, herb filings, or supplement registrations—all carrying delisting risk.',
      myth: 'Stevia is approved across India, so any Indian chocolate brand can legally use INS 960.',
      reality: 'It is approved for drinks and tabletop sachets—NOT standard chocolate (FCS 5.1.3 / 5.1.4).',
      metrics: { snap: 0, clean: 64, heat: 96, monsoon: 95, bulk: false }
    },
    {
      id: 'sucralose',
      primaryCat: 'intense',
      kicker: '02 · High-Intensity',
      shortName: 'Sucralose',
      name: 'Sucralose',
      sub: 'INS 955  |  Intense Sweetener',
      summary: 'Permitted under FSSAI FCS 5.1.3 at GMP (~600× sweetness); requires label declarations.',
      img: 'hero-intense.jpg',
      fssaiTag: 'Permitted*',
      fssaiType: 'ok',
      sweetness: '~600×',
      gi: 'GI 0',
      calories: '0 kcal/g',
      cooling: 'None',
      tempCeiling: '55–65°C',
      tempNote: 'Heat-stable during conching',
      sweetSpotPct: '0.03–0.08%',
      sweetSpotNote: 'Requires artificial sweetener label',
      riskIdeal: { label: 'Low', level: 'low', pct: 16 },
      riskMonsoon: { label: 'Low', level: 'low', pct: 22 },
      specs: {
        origin: 'Selective chlorination of sucrose; delivers intense zero-calorie sweetness without metabolising.',
        sensory: 'Very clean sugar-like sweetness (~600×) with a slight lingering tail at high doses.',
        bulkRole: 'Zero-bulk intense sweetener—always paired with polyols (e.g., maltitol) or fibres.',
        texture: 'No structural impact; finish depends fully on its bulking carrier.',
        moisture: 'Trace usage (<0.1%) has zero impact on moisture pickup.',
        processing: 'Pre-blend meticulously for uniform distribution; requires mandatory artificial sweetener declarations.'
      },
      insightTitle: 'R&D Perspective',
      insight: 'Technically precise and permitted under FSSAI FCS 5.1.3 at GMP, though craft and clean-label chocolate audiences generally prefer natural botanical or rare-sugar positioning.',
      snapScore: 0,
      snapType: 'nobulk',
      snapText: 'Zero bulk — ultra-trace usage (<0.08%) contributes no physical structure.',
      curvePath: 'M 10 93 Q 84 20, 178 22 T 340 50',
      curveNote: 'Fast, clean sugar-like onset with a slightly extended tail.',
      mistakes: ['Forgetting mandatory FSSAI artificial sweetener labelling declarations on pack.', 'Overdosing above 0.08%—turns sweetness cloying and persistent.'],
      fssaiDetail: 'Permitted in Cocoa & Chocolate products (FCS 5.1.3) under FSSAI Appendix A at GMP. Must comply with FSSAI (Labelling and Display) Regulations declarations for artificial sweeteners and advertising/claims thresholds.',
      myth: 'Sucralose is banned in chocolate in India just like stevia.',
      reality: 'Unlike INS 960 (stevia), INS 955 (sucralose) is permitted under FCS 5.1.3 at GMP, subject to mandatory label declarations.',
      metrics: { snap: 0, clean: 76, heat: 96, monsoon: 95, bulk: false }
    }
  ];

  // Preload banner photos
  [...new Set(SWEETENERS.map(s => s.img))].forEach(file => { const i = new Image(); i.src = IMG_BASE + file; });

  /* State */
  let activeHeroCat = null;
  let activeCatFilter = 'all';
  let drawerId = 'khandsari';
  let drawerTab = 'glance';
  let isMonsoon = false;
  let mythView = 'myth';
  let cmpA = 'khandsari';
  let cmpB = 'allulose';
  let cmpRatio = 60;
  let soundEnabled = false;
  let audioCtx = null;

  const getSw = (id) => SWEETENERS.find(s => s.id === id) || SWEETENERS[0];
  const getCat = (id) => CATEGORIES.find(c => c.id === id) || CATEGORIES[0];

  /* =========================================================================
     1. LIVING CANVAS: REAL FALLING LEAF DROPLETS, CROWN SPRAY & RIPPLES
     Coordinates measured directly from beyond-sugar-splash-clean.jpg (1344x756)
     ========================================================================= */
  const LEAF_DEWS = [
    { x: 0.276, y: 0.109, phase: 0.2, speed: 1.9 },
    { x: 0.410, y: 0.080, phase: 1.6, speed: 2.3 },
    { x: 0.598, y: 0.153, phase: 3.1, speed: 1.7 },
    { x: 0.691, y: 0.036, phase: 5.0, speed: 2.5 }
  ];

  const splashFx = {
    canvas: null,
    ctx: null,
    w: 0,
    h: 0,
    dpr: 1,
    raf: null,
    lastTime: 0,
    elapsed: 0,
    nextAutoDrop: 0.55,
    inView: true,
    pageVisible: true,
    reduced: window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches,
    targetRgb: '255, 210, 108',
    flash: 0,
    drops: [],
    ripples: [],
    sprays: [],
    motes: []
  };

  function playDripPlink() {
    if (!soundEnabled) return;
    try {
      if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
      if (audioCtx.state === 'suspended') audioCtx.resume();
      const now = audioCtx.currentTime;
      const osc = audioCtx.createOscillator();
      const gain = audioCtx.createGain();
      osc.type = 'sine';
      osc.frequency.setValueAtTime(420, now);
      osc.frequency.exponentialRampToValueAtTime(1120, now + 0.095);
      osc.frequency.exponentialRampToValueAtTime(860, now + 0.16);
      gain.gain.setValueAtTime(0.0001, now);
      gain.gain.linearRampToValueAtTime(0.11, now + 0.012);
      gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.24);
      osc.connect(gain);
      gain.connect(audioCtx.destination);
      osc.start(now);
      osc.stop(now + 0.26);
    } catch (e) {}
  }

  function initMotes() {
    splashFx.motes = Array.from({ length: 14 }, (_, i) => ({
      x: 0.30 + Math.random() * 0.44,
      y: 0.10 + Math.random() * 0.72,
      vx: (Math.random() - 0.5) * 0.006,
      vy: -0.009 - Math.random() * 0.011,
      r: 0.8 + Math.random() * 1.6,
      phase: i * 0.7
    }));
  }

  function triggerDrop(isUser = false) {
    splashFx.drops.push({
      age: 0,
      swellDur: isUser ? 0.14 : 0.62,
      fallDur: isUser ? 0.54 : 0.68,
      scale: isUser ? 1.24 : 1.0,
      userTriggered: isUser,
      impacted: false
    });
    if (isUser) splashFx.flash = Math.max(splashFx.flash, 0.35);
  }

  function spawnImpact(xNorm, yNorm, boost = 1) {
    splashFx.flash = Math.min(1, splashFx.flash + 0.78 * boost);
    for (let r = 0; r < (boost > 1.1 ? 3 : 2); r++) {
      splashFx.ripples.push({
        cx: 0.476,
        cy: 0.858,
        rx: 0.135 + r * 0.032,
        maxRx: (0.40 + r * 0.065) * (boost > 1.1 ? 1.10 : 1),
        age: -r * 0.24,
        dur: 2.45 + r * 0.35,
        alpha: 0.46 - r * 0.10
      });
    }
    const count = boost > 1.1 ? 18 : 11;
    for (let i = 0; i < count; i++) {
      const side = i % 2 === 0 ? -1 : 1;
      splashFx.sprays.push({
        x: xNorm + side * (0.008 + Math.random() * 0.015),
        y: yNorm - Math.random() * 0.02,
        vx: side * (0.06 + Math.random() * 0.13) * boost,
        vy: -(0.16 + Math.random() * 0.19) * boost,
        size: 1.4 + Math.random() * 2.4,
        age: 0,
        dur: 0.65 + Math.random() * 0.42
      });
    }
    if (boost > 1.1 || soundEnabled) playDripPlink();
  }

  function resizeCanvas() {
    const stage = document.getElementById('swSplashStage');
    const c = splashFx.canvas;
    if (!stage || !c) return;
    const rect = stage.getBoundingClientRect();
    if (rect.width < 10 || rect.height < 10) return;
    splashFx.dpr = Math.min(window.devicePixelRatio || 1, 2);
    splashFx.w = rect.width;
    splashFx.h = rect.height;
    c.width = Math.round(rect.width * splashFx.dpr);
    c.height = Math.round(rect.height * splashFx.dpr);
    splashFx.ctx = c.getContext('2d');
    if (splashFx.ctx) {
      splashFx.ctx.setTransform(splashFx.dpr, 0, 0, splashFx.dpr, 0, 0);
    }
  }

  function drawStar(ctx, x, y, r, alpha, rgb) {
    if (alpha <= 0.01) return;
    ctx.save();
    ctx.translate(x, y);
    const g = ctx.createRadialGradient(0, 0, 0, 0, 0, r * 2.4);
    g.addColorStop(0, `rgba(255, 250, 224, ${alpha})`);
    g.addColorStop(0.35, `rgba(${rgb}, ${alpha * 0.65})`);
    g.addColorStop(1, `rgba(${rgb}, 0)`);
    ctx.fillStyle = g;
    ctx.beginPath();
    ctx.arc(0, 0, r * 2.4, 0, Math.PI * 2);
    ctx.fill();

    ctx.strokeStyle = `rgba(255, 248, 214, ${alpha * 0.85})`;
    ctx.lineWidth = 1;
    ctx.beginPath();
    ctx.moveTo(-r * 1.4, 0); ctx.lineTo(r * 1.4, 0);
    ctx.moveTo(0, -r * 1.4); ctx.lineTo(0, r * 1.4);
    ctx.stroke();
    ctx.restore();
  }

  function drawLiquidDrop(ctx, x, y, rx, ry, alpha, rgb) {
    ctx.save();
    ctx.translate(x, y);
    // Warm luminous tail halo
    const glow = ctx.createRadialGradient(0, ry * 0.1, 0, 0, 0, Math.max(rx, ry) * 2.4);
    glow.addColorStop(0, `rgba(255, 246, 204, ${alpha * 0.72})`);
    glow.addColorStop(0.45, `rgba(${rgb}, ${alpha * 0.36})`);
    glow.addColorStop(1, `rgba(${rgb}, 0)`);
    ctx.fillStyle = glow;
    ctx.beginPath();
    ctx.ellipse(0, -ry * 0.1, rx * 2.4, ry * 2.1, 0, 0, Math.PI * 2);
    ctx.fill();

    // Teardrop silhouette
    ctx.beginPath();
    ctx.moveTo(0, -ry * 1.55);
    ctx.bezierCurveTo(rx * 0.35, -ry * 0.5, rx * 1.15, ry * 0.12, rx, ry * 0.65);
    ctx.bezierCurveTo(rx * 0.88, ry * 1.18, -rx * 0.88, ry * 1.18, -rx, ry * 0.65);
    ctx.bezierCurveTo(-rx * 1.15, ry * 0.12, -rx * 0.35, -ry * 0.5, 0, -ry * 1.55);
    ctx.closePath();

    const fill = ctx.createRadialGradient(-rx * 0.12, ry * 0.48, rx * 0.08, 0, ry * 0.15, ry * 1.4);
    fill.addColorStop(0, `rgba(255, 240, 192, ${alpha * 0.92})`);
    fill.addColorStop(0.42, `rgba(232, 148, 42, ${alpha * 0.88})`);
    fill.addColorStop(0.78, `rgba(148, 62, 12, ${alpha * 0.72})`);
    fill.addColorStop(1, `rgba(68, 22, 4, ${alpha * 0.42})`);
    ctx.fillStyle = fill;
    ctx.fill();

    // Crisp right-side specular glint facing upper-right sun flare
    ctx.fillStyle = `rgba(255, 255, 245, ${alpha * 0.92})`;
    ctx.beginPath();
    ctx.ellipse(rx * 0.34, ry * 0.38, rx * 0.18, ry * 0.34, -0.22, 0, Math.PI * 2);
    ctx.fill();
    ctx.restore();
  }

  function renderSplashFrame(dt) {
    const ctx = splashFx.ctx;
    const w = splashFx.w, h = splashFx.h;
    if (!ctx || w < 10) return;

    splashFx.elapsed += dt;
    ctx.clearRect(0, 0, w, h);
    ctx.globalCompositeOperation = 'screen';

    const rgb = splashFx.targetRgb;

    // 1. Leaf tip steady luminous bead waiting to condense
    const tipX = 0.478 * w;
    const tipY = 0.390 * h;
    const breath = 0.5 + 0.5 * Math.sin(splashFx.elapsed * 2.1);
    const tipG = ctx.createRadialGradient(tipX, tipY, 0, tipX, tipY, w * 0.036);
    tipG.addColorStop(0, `rgba(255, 246, 198, ${0.32 + breath * 0.22})`);
    tipG.addColorStop(0.45, `rgba(${rgb}, ${0.14 + breath * 0.10})`);
    tipG.addColorStop(1, `rgba(${rgb}, 0)`);
    ctx.fillStyle = tipG;
    ctx.beginPath();
    ctx.arc(tipX, tipY, w * 0.036, 0, Math.PI * 2);
    ctx.fill();

    // 2. Twinkling water dewdrop glints on the leaf
    LEAF_DEWS.forEach(d => {
      const tw = Math.pow(0.5 + 0.5 * Math.sin(splashFx.elapsed * d.speed + d.phase), 4);
      drawStar(ctx, d.x * w, d.y * h, Math.max(4, w * 0.0055), tw * 0.72, '255, 242, 168');
    });

    // 3. Drifting warm sunlit mist motes around the central leaf & molten chocolate
    splashFx.motes.forEach(m => {
      m.x += m.vx * dt;
      m.y += m.vy * dt;
      if (m.y < 0.22) { m.y = 0.82; m.x = 0.30 + Math.random() * 0.36; }
      const alpha = (0.12 + 0.18 * Math.sin(splashFx.elapsed * 2 + m.phase));
      ctx.fillStyle = `rgba(${rgb}, ${Math.max(0, alpha)})`;
      ctx.beginPath();
      ctx.arc(m.x * w, m.y * h, m.r * (w / 1280 + 0.35), 0, Math.PI * 2);
      ctx.fill();
    });

    // 4. Auto-spawn continuous calm drops from the leaf tip into the chocolate crown
    if (!splashFx.reduced) {
      splashFx.nextAutoDrop -= dt;
      if (splashFx.nextAutoDrop <= 0) {
        triggerDrop(false);
        splashFx.nextAutoDrop = 2.65;
      }
    }

    // 5. Active falling droplets following exact leaf-tip -> teardrop -> crown path
    const nextDrops = [];
    splashFx.drops.forEach(drop => {
      drop.age += dt;
      if (drop.age < drop.swellDur) {
        const p = drop.age / drop.swellDur;
        const ease = p * p * (3 - 2 * p);
        const rx = w * (0.0038 + 0.0046 * ease) * drop.scale;
        const ry = w * (0.0050 + 0.0074 * ease) * drop.scale;
        drawLiquidDrop(ctx, tipX, tipY + ry * 0.85, rx, ry, 0.55 + 0.42 * ease, rgb);
        nextDrops.push(drop);
      } else {
        const fallT = (drop.age - drop.swellDur) / drop.fallDur;
        if (fallT < 1) {
          const g = Math.pow(fallT, 2.05);
          const xNorm = 0.478 - 0.003 * g;
          const yNorm = 0.398 + (0.825 - 0.398) * g;
          const x = xNorm * w;
          const y = yNorm * h;

          const tailLen = Math.min(h * 0.14, h * (0.03 + 0.13 * fallT));
          const tg = ctx.createLinearGradient(x, y - tailLen, x, y);
          tg.addColorStop(0, `rgba(${rgb}, 0)`);
          tg.addColorStop(1, `rgba(255, 240, 178, ${0.42 + 0.35 * (1 - fallT * 0.3)})`);
          ctx.strokeStyle = tg;
          ctx.lineWidth = Math.max(1.5, w * 0.0030 * drop.scale);
          ctx.lineCap = 'round';
          ctx.beginPath();
          ctx.moveTo(x, y - tailLen);
          ctx.lineTo(x, y);
          ctx.stroke();

          if (yNorm > 0.54 && yNorm < 0.72) {
            const pGlow = ctx.createRadialGradient(0.476 * w, 0.625 * h, 0, 0.476 * w, 0.625 * h, w * 0.055);
            pGlow.addColorStop(0, `rgba(255, 232, 148, ${0.34 * drop.scale})`);
            pGlow.addColorStop(1, `rgba(${rgb}, 0)`);
            ctx.fillStyle = pGlow;
            ctx.beginPath();
            ctx.arc(0.476 * w, 0.625 * h, w * 0.055, 0, Math.PI * 2);
            ctx.fill();
          }

          const stretch = 1 + fallT * 0.52;
          const rx = w * 0.0062 * drop.scale * (1 - fallT * 0.16);
          const ry = w * 0.0096 * drop.scale * stretch;
          drawLiquidDrop(ctx, x, y, rx, ry, 0.94, rgb);
          nextDrops.push(drop);
        } else if (!drop.impacted) {
          drop.impacted = true;
          spawnImpact(0.475, 0.825, drop.userTriggered ? 1.32 : 1.0);
        }
      }
    });
    splashFx.drops = nextDrops;

    // 6. Impact core flash glow at the molten chocolate crown base
    if (splashFx.flash > 0.01) {
      splashFx.flash = Math.max(0, splashFx.flash - dt * 2.1);
      const ix = 0.475 * w, iy = 0.825 * h;
      const fg = ctx.createRadialGradient(ix, iy, 0, ix, iy, w * (0.055 + (1 - splashFx.flash) * 0.04));
      fg.addColorStop(0, `rgba(255, 250, 214, ${splashFx.flash * 0.85})`);
      fg.addColorStop(0.4, `rgba(${rgb}, ${splashFx.flash * 0.42})`);
      fg.addColorStop(1, `rgba(${rgb}, 0)`);
      ctx.fillStyle = fg;
      ctx.beginPath();
      ctx.arc(ix, iy, w * (0.055 + (1 - splashFx.flash) * 0.04), 0, Math.PI * 2);
      ctx.fill();
    }

    // 7. Expanding perspective wave arcs gliding outward across the outer glossy chocolate ripples
    const nextRipples = [];
    splashFx.ripples.forEach(rp => {
      rp.age += dt;
      if (rp.age < 0) { nextRipples.push(rp); return; }
      const p = rp.age / rp.dur;
      if (p < 1) {
        const ease = 1 - Math.pow(1 - p, 2.3);
        const rx = (rp.rx + (rp.maxRx - rp.rx) * ease) * w;
        const ry = rx * 0.22;
        const a = rp.alpha * Math.sin(Math.min(1, p * 4.5) * Math.PI * 0.5) * (1 - p);
        const cx = rp.cx * w, cy = rp.cy * h;
        ctx.strokeStyle = `rgba(255, 224, 146, ${a})`;
        ctx.lineWidth = Math.max(1.0, (2.4 - p * 1.2) * (w / 1280 + 0.32));
        ctx.lineCap = 'round';
        ctx.beginPath();
        ctx.ellipse(cx, cy, rx, ry, 0, Math.PI * 0.08, Math.PI * 0.92);
        ctx.stroke();
        ctx.strokeStyle = `rgba(255, 212, 128, ${a * 0.45})`;
        ctx.beginPath();
        ctx.ellipse(cx, cy, rx, ry, 0, Math.PI * 1.06, Math.PI * 1.32);
        ctx.stroke();
        ctx.beginPath();
        ctx.ellipse(cx, cy, rx, ry, 0, Math.PI * 1.68, Math.PI * 1.94);
        ctx.stroke();
        nextRipples.push(rp);
      }
    });
    splashFx.ripples = nextRipples;

    // 8. Flying parabolic golden crown spray droplets
    const nextSprays = [];
    splashFx.sprays.forEach(sp => {
      sp.age += dt;
      if (sp.age < sp.dur) {
        sp.x += sp.vx * dt;
        sp.vy += 0.56 * dt;
        sp.y += sp.vy * dt;
        const p = sp.age / sp.dur;
        const a = (1 - p) * 0.92;
        ctx.fillStyle = `rgba(255, 236, 168, ${a})`;
        ctx.beginPath();
        ctx.arc(sp.x * w, sp.y * h, Math.max(0.8, sp.size * (w / 1280 + 0.45) * (1 - p * 0.3)), 0, Math.PI * 2);
        ctx.fill();
        nextSprays.push(sp);
      }
    });
    splashFx.sprays = nextSprays;

    ctx.globalCompositeOperation = 'source-over';
  }

  function tickSplash(ts) {
    if (!splashFx.inView || !splashFx.pageVisible) { splashFx.raf = null; return; }
    if (!splashFx.lastTime) splashFx.lastTime = ts;
    const dt = Math.min(0.05, (ts - splashFx.lastTime) / 1000);
    splashFx.lastTime = ts;
    renderSplashFrame(dt);
    if (!splashFx.reduced) {
      splashFx.raf = requestAnimationFrame(tickSplash);
    } else {
      splashFx.raf = null;
    }
  }

  function startSplashLoop() {
    if (splashFx.raf || !splashFx.inView || !splashFx.pageVisible) return;
    splashFx.lastTime = 0;
    if (splashFx.reduced) {
      renderSplashFrame(0.016);
      return;
    }
    splashFx.raf = requestAnimationFrame(tickSplash);
  }

  function initSplashCanvas() {
    splashFx.canvas = document.getElementById('swSplashCanvas');
    if (!splashFx.canvas) return;
    initMotes();
    resizeCanvas();
    if (!splashFx.reduced) triggerDrop(false);
    startSplashLoop();

    window.addEventListener('resize', () => {
      resizeCanvas();
      if (splashFx.reduced) renderSplashFrame(0);
    }, { passive: true });

    if (typeof ResizeObserver !== 'undefined') {
      const stageEl = document.getElementById('swSplashStage');
      if (stageEl) {
        const stageRo = new ResizeObserver(() => {
          resizeCanvas();
          if (splashFx.reduced) renderSplashFrame(0);
        });
        stageRo.observe(stageEl);
      }
      const heroEl = document.getElementById('swHero');
      if (heroEl && typeof IntersectionObserver !== 'undefined') {
        const io = new IntersectionObserver(entries => {
          splashFx.inView = entries[0]?.isIntersecting ?? true;
          if (splashFx.inView) startSplashLoop();
        }, { threshold: 0.05 });
        io.observe(heroEl);
      }
    } else if (typeof IntersectionObserver !== 'undefined') {
      const heroEl = document.getElementById('swHero');
      if (heroEl) {
        const io = new IntersectionObserver(entries => {
          splashFx.inView = entries[0]?.isIntersecting ?? true;
          if (splashFx.inView) startSplashLoop();
        }, { threshold: 0.05 });
        io.observe(heroEl);
      }
    }

    document.addEventListener('visibilitychange', () => {
      splashFx.pageVisible = !document.hidden;
      if (splashFx.pageVisible) startSplashLoop();
    });
  }

  /* =========================================================================
     2. PIXEL-LOCKED HOTSPOTS & SLIDE-IN RIGHT CATEGORY PANEL (SHIFTS STAGE LEFT)
     ========================================================================= */
  function openCategoryPanel(catId, autoDrip = false) {
    const cat = getCat(catId);
    activeHeroCat = cat.id;
    splashFx.targetRgb = cat.rgb;

    document.getElementById('swHero')?.classList.add('has-panel');
    document.querySelectorAll('#swOrbitalNav .sw-orb-btn').forEach(btn => {
      const match = btn.dataset.orbCat === cat.id;
      btn.classList.toggle('active', match);
      btn.setAttribute('aria-pressed', match ? 'true' : 'false');
    });
    document.querySelectorAll('#swMobileCats .sw-mcat-btn').forEach(btn => {
      btn.classList.toggle('active', btn.dataset.mobileCat === cat.id);
    });
    document.getElementById('swTradQuickBtn')?.classList.toggle('active', cat.id === 'traditional');

    document.getElementById('swCpKicker').textContent = `${cat.num} · ${cat.items.length} ${cat.items.length === 1 ? 'Sweetener' : 'Sweeteners'}`;
    document.getElementById('swCpTitle').textContent = cat.label;
    document.getElementById('swCpDesc').textContent = cat.desc;
    document.getElementById('swCpMetrics').innerHTML = `
      <div><span>Sweetness</span><strong>${cat.metrics.sweetness}</strong></div>
      <div><span>Calories</span><strong>${cat.metrics.calories}</strong></div>
      <div><span>Role</span><strong>${cat.metrics.role}</strong></div>`;

    const listEl = document.getElementById('swCpList');
    listEl.innerHTML = cat.items.map((swId, i) => {
      const sw = getSw(swId);
      const risk = isMonsoon ? sw.riskMonsoon : sw.riskIdeal;
      return `
        <button type="button" class="sw-cp-card" style="animation-delay:${i * 45}ms" data-open-sw="${sw.id}">
          <div class="sw-cp-thumb"><img src="${IMG_BASE}${sw.img}" alt="${sw.name}" loading="eager" decoding="sync"></div>
          <div class="sw-cp-card-body">
            <div class="sw-cp-card-head">
              <h3 class="sw-cp-card-name">${sw.name}</h3>
              <span class="sw-cp-dotpill ${sw.fssaiType}"><i></i>${sw.fssaiTag}</span>
            </div>
            <p class="sw-cp-card-sub">${sw.sub}</p>
            <p class="sw-cp-card-sum">${sw.summary}</p>
            <div class="sw-cp-card-foot">
              <span>${sw.sweetness} &middot; ${sw.gi} &middot; <strong>${risk.label}</strong></span>
              <span>Inspect &rarr;</span>
            </div>
          </div>
        </button>`;
    }).join('');

    listEl.querySelectorAll('[data-open-sw]').forEach(btn => {
      btn.addEventListener('click', () => openDrawer(btn.dataset.openSw));
    });
    listEl.scrollTop = 0;

    const panel = document.getElementById('swCatPanel');
    const backdrop = document.getElementById('swPanelBackdrop');
    panel?.classList.add('open');
    panel?.setAttribute('aria-hidden', 'false');
    if (window.innerWidth <= 1024) {
      backdrop?.classList.add('open');
      backdrop?.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    }

    if (autoDrip && !splashFx.reduced) triggerDrop(true);
  }

  function closeCategoryPanel() {
    activeHeroCat = null;
    splashFx.targetRgb = '255, 210, 108';
    document.getElementById('swHero')?.classList.remove('has-panel');
    document.getElementById('swCatPanel')?.classList.remove('open');
    document.getElementById('swCatPanel')?.setAttribute('aria-hidden', 'true');
    document.getElementById('swPanelBackdrop')?.classList.remove('open');
    document.getElementById('swPanelBackdrop')?.setAttribute('aria-hidden', 'true');
    if (!document.getElementById('swDrawer')?.classList.contains('open') && !document.getElementById('swCompareModal')?.classList.contains('open')) {
      document.body.style.overflow = '';
    }
    document.querySelectorAll('#swOrbitalNav .sw-orb-btn').forEach(btn => {
      btn.classList.remove('active');
      btn.setAttribute('aria-pressed', 'false');
    });
    document.querySelectorAll('#swMobileCats .sw-mcat-btn').forEach(btn => btn.classList.remove('active'));
    document.getElementById('swTradQuickBtn')?.classList.remove('active');
  }

  function stepCategoryPanel(delta) {
    const idx = Math.max(0, CATEGORIES.findIndex(c => c.id === activeHeroCat));
    const next = CATEGORIES[(idx + delta + CATEGORIES.length) % CATEGORIES.length];
    openCategoryPanel(next.id, true);
  }

  function buildHotspots() {
    const orbNav = document.getElementById('swOrbitalNav');
    const mobileWrap = document.getElementById('swMobileCats');

    if (orbNav) {
      const orbCats = CATEGORIES.filter(c => c.orb);
      // Delicate golden curved SVG arc + perfectly round HTML glowing sparkle dots
      const arcSvg = `
        <svg class="sw-orbital-arc-svg" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
          <defs>
            <linearGradient id="swArcGrad" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0%" stop-color="#FFE7A2" stop-opacity="0.18"/>
              <stop offset="18%" stop-color="#E7C67A" stop-opacity="0.82"/>
              <stop offset="50%" stop-color="#FFF0BC" stop-opacity="0.95"/>
              <stop offset="82%" stop-color="#E7C67A" stop-opacity="0.82"/>
              <stop offset="100%" stop-color="#FFE7A2" stop-opacity="0.18"/>
            </linearGradient>
          </defs>
          <path d="M 30 9 C -4 34, -4 66, 30 91" fill="none" stroke="url(#swArcGrad)" stroke-width="0.9" vector-effect="non-scaling-stroke"/>
        </svg>
        <span class="sw-orb-spark-dot" style="left:17.0%;top:21.3%;" aria-hidden="true"></span>
        <span class="sw-orb-spark-dot" style="left:6.2%;top:38.9%;" aria-hidden="true"></span>
        <span class="sw-orb-spark-dot" style="left:6.2%;top:61.1%;" aria-hidden="true"></span>
        <span class="sw-orb-spark-dot" style="left:17.0%;top:78.7%;" aria-hidden="true"></span>`;

      orbNav.innerHTML = arcSvg + orbCats.map(cat => {
        const isActive = activeHeroCat === cat.id;
        return `
          <button
            type="button"
            class="sw-orb-btn ${isActive ? 'active' : ''}"
            data-orb-cat="${cat.id}"
            aria-label="${cat.label} — inspect ${cat.items.length} sweeteners"
            aria-pressed="${isActive ? 'true' : 'false'}"
            style="left:${cat.orb.xPct}%;top:${cat.orb.yPct}%;"
          >
            <span class="sw-orb-circle" aria-hidden="true">${cat.orb.icon}</span>
            <span class="sw-orb-label">${cat.orb.labelHtml}</span>
          </button>`;
      }).join('');

      orbNav.querySelectorAll('[data-orb-cat]').forEach(btn => {
        const id = btn.dataset.orbCat;
        btn.addEventListener('pointerenter', () => {
          if (window.matchMedia('(hover: hover)').matches) splashFx.targetRgb = getCat(id).rgb;
        });
        btn.addEventListener('pointerleave', () => {
          if (window.matchMedia('(hover: hover)').matches && !activeHeroCat) splashFx.targetRgb = '255, 210, 108';
        });
        btn.addEventListener('click', () => {
          if (activeHeroCat === id) closeCategoryPanel();
          else openCategoryPanel(id, true);
        });
      });
    }

    if (mobileWrap) {
      mobileWrap.innerHTML = CATEGORIES.map(cat => `
        <button type="button" class="sw-mcat-btn" data-mobile-cat="${cat.id}">
          <span class="sw-mcat-num">${cat.num} &middot; ${cat.items.length}</span>
          <span class="sw-mcat-name">${cat.label.replace(' Sweeteners', '')}</span>
          <span class="sw-mcat-items">${cat.items.map(id => getSw(id).shortName).join(' · ')}</span>
        </button>`).join('');
      mobileWrap.querySelectorAll('[data-mobile-cat]').forEach(btn => {
        btn.addEventListener('click', () => openCategoryPanel(btn.dataset.mobileCat, true));
      });
    }
  }

  function jumpToCategory(catId) {
    activeCatFilter = catId || 'all';
    renderCategoryTabs();
    renderGrid();
    document.getElementById('swExplorer')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  /* =========================================================================
     2. SECTION 2: INGREDIENT EXPLORER TABS & CARDS
     ========================================================================= */
  function renderCategoryTabs() {
    const wrap = document.getElementById('swCatTabs');
    if (!wrap) return;
    const tabs = [
      { id: 'all', label: 'All Sweeteners', count: SWEETENERS.length },
      ...CATEGORIES.map(c => ({ id: c.id, label: c.shortLabel, count: c.items.length }))
    ];
    wrap.innerHTML = tabs.map(t => `
      <button type="button" class="sw-cat-pill ${activeCatFilter === t.id ? 'active' : ''}" data-cat-filter="${t.id}" role="tab" aria-selected="${activeCatFilter === t.id}">
        ${t.label} <em>${t.count}</em>
      </button>`).join('');
    wrap.querySelectorAll('[data-cat-filter]').forEach(btn => {
      btn.addEventListener('click', () => {
        activeCatFilter = btn.dataset.catFilter;
        renderCategoryTabs();
        renderGrid();
      });
    });
  }

  /* Museum-Specimen Card Metadata (keeps clean minimal layout & bespoke flat-lays) */
  const SPECIMEN_META = {
    khandsari: { num: '01', title: 'Khandsari<br>Sugar',  tagline: 'Sulphurless unrefined cane sugar',    specImg: 'spec-khandsari.jpg' },
    coconut:   { num: '02', title: 'Coconut<br>Sugar',    tagline: 'Caramelized palm blossom sap',        specImg: 'spec-coconut.jpg' },
    jaggery:   { num: '03', title: 'Palm<br>Jaggery',     tagline: 'Heritage smoky palmyra sap',          specImg: 'spec-jaggery.jpg' },
    date:      { num: '04', title: 'Date<br>Sugar',       tagline: 'Unrefined whole fruit sweetener',     specImg: 'spec-date.jpg' },
    allulose:  { num: '05', title: 'Allulose',            tagline: 'Clean rare-sugar chocolate melt',     specImg: 'spec-allulose.jpg' },
    erythritol:{ num: '06', title: 'Erythritol',          tagline: 'Calorie-free cooling polyol',         specImg: 'spec-erythritol.jpg' },
    isomalt:   { num: '07', title: 'Isomalt',             tagline: 'Neutral glassy-snap sugar polyol',    specImg: 'spec-isomalt.jpg' },
    xylitol:   { num: '08', title: 'Birch<br>Xylitol',    tagline: 'Wood-derived crystalline polyol',     specImg: 'spec-xylitol.jpg' },
    maltitol:  { num: '09', title: 'Maltitol',            tagline: 'Classic sugar-free moulding base',    specImg: 'spec-maltitol.jpg' },
    sorbitol:  { num: '10', title: 'Sorbitol',            tagline: 'Water-binding truffle humectant',     specImg: 'spec-sorbitol.jpg' },
    inulin:    { num: '11', title: 'Chicory<br>Inulin',   tagline: 'Prebiotic structural root fibre',     specImg: 'spec-inulin.jpg' },
    fos:       { num: '12', title: 'FOS<br>Powder',       tagline: 'Short-chain prebiotic sweetener',     specImg: 'spec-fos.jpg' },
    dextrin:   { num: '13', title: 'Resistant<br>Dextrin',tagline: 'Gentle neutral soluble bulk fibre',   specImg: 'spec-dextrin.jpg' },
    monkfruit: { num: '14', title: 'Monk<br>Fruit',       tagline: 'Natural zero-calorie intense sweetener', specImg: 'spec-monkfruit.jpg' },
    stevia:    { num: '15', title: 'Stevia<br>Extract',   tagline: 'Global leaf extract · Restricted IN', specImg: 'spec-stevia.jpg' },
    sucralose: { num: '16', title: 'Sucralose',           tagline: 'High-potency trace sweetener',        specImg: 'spec-sucralose.jpg' }
  };

  function renderGrid() {
    const grid = document.getElementById('swGrid');
    if (!grid) return;
    const items = activeCatFilter === 'all'
      ? SWEETENERS
      : getCat(activeCatFilter).items.map(id => getSw(id));

    grid.innerHTML = items.map(sw => {
      const meta = SPECIMEN_META[sw.id] || { num: '00', title: sw.name, tagline: sw.sub, specImg: sw.img };
      const risk = isMonsoon ? sw.riskMonsoon : sw.riskIdeal;
      const riskChip = isMonsoon ? ` &middot; <em class="${risk.level}">85% ${risk.label}</em>` : '';
      return `
        <button type="button" class="sw-card" data-card-open="${sw.id}" aria-label="Inspect ${sw.name}">
          <img class="sw-card-bg" src="${IMG_BASE}${meta.specImg}" alt="" loading="lazy" decoding="async">
          <div class="sw-card-spec">
            <span class="sw-spec-num">SPECIMEN ${meta.num}</span>
            <span class="sw-spec-rule" aria-hidden="true"></span>
            <h3 class="sw-card-name">${meta.title}</h3>
            <p class="sw-card-tagline">${meta.tagline}</p>
            <span class="sw-card-status ${sw.fssaiType}"><i></i>${sw.fssaiTag}${riskChip}</span>
          </div>
        </button>`;
    }).join('');

    grid.querySelectorAll('[data-card-open]').forEach(btn => {
      btn.addEventListener('click', () => openDrawer(btn.dataset.cardOpen));
    });
  }

  /* =========================================================================
     3. SLIDE-OVER 4-TAB KNOWLEDGE SHEET DRAWER
     ========================================================================= */
  function playSnapSound(type) {
    try {
      if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
      if (audioCtx.state === 'suspended') audioCtx.resume();
      const now = audioCtx.currentTime;
      const dur = type === 'crisp' ? 0.068 : type === 'firm' ? 0.088 : 0.115;
      const bufSize = Math.floor(audioCtx.sampleRate * dur);
      const buf = audioCtx.createBuffer(1, bufSize, audioCtx.sampleRate);
      const d = buf.getChannelData(0);
      for (let i = 0; i < bufSize; i++) d[i] = (Math.random() * 2 - 1) * Math.pow(1 - i / bufSize, type === 'crisp' ? 3.5 : type === 'firm' ? 2.4 : 1.6);
      const src = audioCtx.createBufferSource();
      src.buffer = buf;
      const flt = audioCtx.createBiquadFilter();
      flt.type = 'bandpass';
      flt.frequency.value = type === 'crisp' ? 2450 : type === 'firm' ? 1480 : 620;
      flt.Q.value = type === 'crisp' ? 1.4 : 0.9;
      const g = audioCtx.createGain();
      g.gain.setValueAtTime(type === 'crisp' ? 0.65 : type === 'firm' ? 0.5 : 0.36, now);
      g.gain.exponentialRampToValueAtTime(0.001, now + dur);
      src.connect(flt); flt.connect(g); g.connect(audioCtx.destination);
      src.start(now);
    } catch (e) {}
  }

  function wireCurveScrubber(svgNode, activePath, sucrosePath, readout, name) {
    if (!svgNode || !activePath || !sucrosePath || !readout) return;
    const lenA = activePath.getTotalLength(), lenS = sucrosePath.getTotalLength();
    const marker = svgNode.querySelector('#swScrubMarker');
    const line = svgNode.querySelector('#swScrubLine');
    const dotA = svgNode.querySelector('#swScrubDotA');
    const dotS = svgNode.querySelector('#swScrubDotS');

    const updateAt = (clientX) => {
      const rect = svgNode.getBoundingClientRect();
      const ratio = Math.max(0, Math.min(1, (clientX - rect.left) / rect.width));
      const sec = (ratio * 15).toFixed(1);
      const ptA = activePath.getPointAtLength(ratio * lenA);
      const ptS = sucrosePath.getPointAtLength(ratio * lenS);
      const intA = Math.max(0, Math.min(100, Math.round(((96 - ptA.y) / 76) * 100)));
      const intS = Math.max(0, Math.min(100, Math.round(((96 - ptS.y) / 76) * 100)));
      marker.style.opacity = '1';
      line.setAttribute('x1', ptA.x); line.setAttribute('x2', ptA.x);
      dotA.setAttribute('cx', ptA.x); dotA.setAttribute('cy', ptA.y);
      dotS.setAttribute('cx', ptS.x); dotS.setAttribute('cy', ptS.y);
      readout.innerHTML = `<span><strong>${sec}s</strong></span><span>${name}: <strong>${intA}%</strong> &middot; Sugar: <strong>${intS}%</strong></span>`;
    };
    svgNode.addEventListener('pointermove', e => updateAt(e.clientX));
    svgNode.addEventListener('pointerdown', e => updateAt(e.clientX));
  }

  function renderDrawer() {
    const idx = SWEETENERS.findIndex(s => s.id === drawerId);
    const sw = SWEETENERS[idx] || SWEETENERS[0];

    const imgEl = document.getElementById('swDrawerImg');
    if (imgEl && !imgEl.getAttribute('src')?.endsWith(sw.img)) {
      imgEl.classList.add('swapping');
      setTimeout(() => {
        imgEl.src = IMG_BASE + sw.img;
        imgEl.alt = sw.name;
        imgEl.onload = () => imgEl.classList.remove('swapping');
        if (imgEl.complete) imgEl.classList.remove('swapping');
      }, 95);
    }

    document.getElementById('swDrawerCounter').textContent = `${String(idx + 1).padStart(2, '0')} / ${SWEETENERS.length}`;
    document.getElementById('swDrawerKicker').textContent = sw.kicker;
    document.getElementById('swDrawerTitle').textContent = sw.name;
    document.getElementById('swDrawerSub').textContent = sw.sub;
    const badge = document.getElementById('swDrawerBadge');
    badge.className = `sw-fssai-badge ${sw.fssaiType}`;
    badge.innerHTML = `<i class="sw-dot"></i>${sw.fssaiTag}`;

    document.querySelectorAll('#swTabsBar .sw-tab').forEach(btn => {
      const active = btn.dataset.tab === drawerTab;
      btn.classList.toggle('active', active);
      btn.setAttribute('aria-selected', active ? 'true' : 'false');
    });

    const panel = document.getElementById('swTabPanel');
    panel.style.animation = 'none';
    void panel.offsetWidth;
    panel.style.animation = '';

    if (drawerTab === 'glance') {
      const rows = [
        ['Origin', sw.specs.origin],
        ['Sensory Profile', sw.specs.sensory],
        ['Bulk Role', sw.specs.bulkRole],
        ['Texture Effect', sw.specs.texture],
        ['Moisture Behaviour', sw.specs.moisture],
        ['Processing Notes', sw.specs.processing]
      ];
      panel.innerHTML = `
        <div class="sw-spec-list">
          ${rows.map(([k, v]) => `<div class="sw-spec-row"><span class="sw-spec-key">${k}</span><span class="sw-spec-val">${v}</span></div>`).join('')}
        </div>
        <div class="sw-insight-box">
          <div class="sw-insight-head"><span class="sw-insight-q" aria-hidden="true">&ldquo;</span><span class="sw-insight-title">${sw.insightTitle}</span></div>
          <p>${sw.insight}</p>
        </div>`;
    } else if (drawerTab === 'chocolate') {
      const snapVisual = sw.snapType === 'nobulk'
        ? `<div class="sw-snap-hollow"><span>Zero Bulk</span><span style="opacity:.72;font-size:7.5px;margin-top:2px;">Trace Dose</span></div>`
        : `<div class="sw-snap-bar" id="swSnapBar" role="button" tabindex="0" title="Tap to test snap">
             <div class="sw-snap-half left"><span class="sw-snap-pip"></span><span class="sw-snap-pip"></span><span class="sw-snap-pip"></span><span class="sw-snap-pip"></span></div>
             <div class="sw-snap-half right"><span class="sw-snap-pip"></span><span class="sw-snap-pip"></span><span class="sw-snap-pip"></span><span class="sw-snap-pip"></span></div>
           </div>`;
      panel.innerHTML = `
        <div class="sw-qm-grid">
          <div class="sw-qm-cell"><span>Sweet</span><strong>${sw.sweetness}</strong></div>
          <div class="sw-qm-cell"><span>GI</span><strong>${sw.gi.replace('GI ', '')}</strong></div>
          <div class="sw-qm-cell"><span>Energy</span><strong>${sw.calories}</strong></div>
          <div class="sw-qm-cell"><span>Snap</span><strong>${sw.metrics.bulk ? `${sw.snapScore}/100` : 'Trace'}</strong></div>
        </div>
        <div class="sw-snap-box">
          ${snapVisual}
          <div class="sw-snap-copy">
            <p>${sw.snapText}</p>
            ${sw.snapType !== 'nobulk' ? `<button type="button" class="sw-btn-gold" id="swSnapBtn">Test Snap &#128266;</button>` : ''}
          </div>
        </div>
        <div class="sw-curve-box">
          <div class="sw-curve-head">
            <span>0s–15s Sweetness Curve vs Sucrose</span>
            <button type="button" class="sw-btn-tiny" id="swReplayCurve">Replay</button>
          </div>
          <svg class="sw-curve-svg" id="swCurveSvg" viewBox="0 0 360 112">
            <line x1="10" y1="96" x2="345" y2="96" stroke="rgba(43,27,17,0.16)" stroke-width="1"/>
            <path id="swSucroseCurve" d="${SUCROSE_CURVE}" fill="none" stroke="rgba(43,27,17,0.3)" stroke-width="1.6" stroke-dasharray="4 4"/>
            <path id="swActiveCurve" d="${sw.curvePath}" fill="none" stroke="#A98131" stroke-width="2.6" stroke-linecap="round" style="stroke-dasharray:420;stroke-dashoffset:0;"/>
            <g id="swScrubMarker" style="opacity:0;transition:opacity .15s;">
              <line id="swScrubLine" x1="10" y1="14" x2="10" y2="96" stroke="rgba(169,129,49,0.45)" stroke-dasharray="2 2"/>
              <circle id="swScrubDotS" cx="10" cy="92" r="4" fill="#2B1B11"/>
              <circle id="swScrubDotA" cx="10" cy="92" r="5" fill="#C89B3C" stroke="#2B1B11" stroke-width="1.5"/>
            </g>
            <text x="12" y="109" fill="#766D62" font-size="9" font-family="IBM Plex Mono">0s</text>
            <text x="165" y="109" fill="#766D62" font-size="9" font-family="IBM Plex Mono">7s</text>
            <text x="325" y="109" fill="#766D62" font-size="9" font-family="IBM Plex Mono">15s</text>
          </svg>
          <div class="sw-curve-readout" id="swCurveReadout"><span>Hover or drag curve</span><span>${sw.curveNote}</span></div>
        </div>`;

      if (sw.snapType !== 'nobulk') {
        const bar = document.getElementById('swSnapBar');
        const btn = document.getElementById('swSnapBtn');
        let snapped = false;
        const flip = () => {
          snapped = !snapped;
          bar.classList.toggle('snapped', snapped);
          if (snapped) { playSnapSound(sw.snapType); btn.innerHTML = 'Re-fuse &#8634;'; }
          else btn.innerHTML = 'Test Snap &#128266;';
        };
        bar?.addEventListener('click', flip);
        btn?.addEventListener('click', flip);
        bar?.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); flip(); } });
      }
      wireCurveScrubber(document.getElementById('swCurveSvg'), document.getElementById('swActiveCurve'), document.getElementById('swSucroseCurve'), document.getElementById('swCurveReadout'), sw.name);
      document.getElementById('swReplayCurve')?.addEventListener('click', () => {
        const p = document.getElementById('swActiveCurve');
        if (!p) return;
        p.style.transition = 'none'; p.style.strokeDashoffset = '420';
        void p.getBoundingClientRect();
        p.style.transition = 'stroke-dashoffset 1s ease'; p.style.strokeDashoffset = '0';
      });
    } else if (drawerTab === 'processing') {
      const risk = isMonsoon ? sw.riskMonsoon : sw.riskIdeal;
      const heat = sw.metrics.heat < 55 ? { lbl: 'Sensitive', cls: 'high', pct: 80 } : sw.metrics.heat < 78 ? { lbl: 'Moderate', cls: 'mod', pct: 52 } : { lbl: 'Stable', cls: 'low', pct: 24 };
      const coolPct = sw.cooling === 'None' ? 6 : sw.cooling === 'Very Low' ? 16 : sw.cooling === 'Minimal' ? 20 : sw.cooling === 'Moderate' ? 54 : sw.cooling === 'Strong' ? 82 : 96;
      const coolCls = coolPct <= 25 ? 'low' : coolPct <= 60 ? 'mod' : 'high';
      panel.innerHTML = `
        <div class="sw-proc-grid">
          <div class="sw-proc-card"><span>Sweet Spot Usage</span><strong>${sw.sweetSpotPct}</strong><small>${sw.sweetSpotNote}</small></div>
          <div class="sw-proc-card gold"><span>Refining Ceiling</span><strong>${sw.tempCeiling}</strong><small>${sw.tempNote}</small></div>
        </div>
        <div class="sw-clim-row">
          <h5>Climate &amp; Process Risk</h5>
          <div class="sw-climate-switch">
            <button type="button" class="sw-clim-btn ${!isMonsoon ? 'active' : ''}" data-dclim="ideal">Ideal Lab</button>
            <button type="button" class="sw-clim-btn ${isMonsoon ? 'active-monsoon' : ''}" data-dclim="monsoon">Monsoon 85%</button>
          </div>
        </div>
        <div class="sw-meters">
          <div><div class="sw-meter-head"><span>Moisture Pickup (${isMonsoon ? '85% RH Coastal' : 'Dry Lab'})</span><strong>${risk.label}</strong></div><div class="sw-meter-track"><div class="sw-meter-fill ${risk.level}" style="width:${risk.pct}%"></div></div></div>
          <div><div class="sw-meter-head"><span>Thermal / Browning Sensitivity</span><strong>${heat.lbl}</strong></div><div class="sw-meter-track"><div class="sw-meter-fill ${heat.cls}" style="width:${heat.pct}%"></div></div></div>
          <div><div class="sw-meter-head"><span>Palate Cooling Effect</span><strong>${sw.cooling}</strong></div><div class="sw-meter-track"><div class="sw-meter-fill ${coolCls}" style="width:${coolPct}%"></div></div></div>
        </div>
        <h5 style="font-family:var(--sw-mono);font-size:9.5px;letter-spacing:.1em;text-transform:uppercase;color:var(--sw-muted);margin:0 0 8px;">Mistakes to Avoid</h5>
        <ul class="sw-mistakes">${sw.mistakes.map(m => `<li>${m}</li>`).join('')}</ul>`;

      panel.querySelectorAll('[data-dclim]').forEach(btn => {
        btn.addEventListener('click', () => {
          setClimate(btn.dataset.dclim === 'monsoon');
        });
      });
    } else {
      panel.innerHTML = `
        <div class="sw-fssai-box ${sw.fssaiType === 'ban' ? 'restricted' : ''}">
          <h5>India (FSSAI) Regulatory Reality</h5>
          <p>${sw.fssaiDetail}</p>
        </div>
        <div class="sw-myth-card">
          <div class="sw-myth-toggle">
            <button type="button" class="sw-mt-btn ${mythView === 'myth' ? 'active' : ''}" data-mv="myth">Common Myth</button>
            <button type="button" class="sw-mt-btn ${mythView === 'reality' ? 'active' : ''}" data-mv="reality">Lab Reality</button>
          </div>
          <p>${mythView === 'myth' ? `&ldquo;${sw.myth}&rdquo;` : sw.reality}</p>
        </div>
        <button type="button" class="sw-expert-cta" id="swCompareFromDrawer">Compare ${sw.name} with another sweetener &rarr;</button>`;

      panel.querySelectorAll('[data-mv]').forEach(btn => {
        btn.addEventListener('click', () => { mythView = btn.dataset.mv; renderDrawer(); });
      });
      document.getElementById('swCompareFromDrawer')?.addEventListener('click', () => {
        cmpA = sw.id;
        cmpB = sw.id === 'allulose' ? 'erythritol' : sw.id === 'khandsari' ? 'allulose' : 'khandsari';
        closeDrawer();
        openCompareModal();
      });
    }
  }

  function openDrawer(id) {
    drawerId = id;
    mythView = 'myth';
    renderDrawer();
    document.getElementById('swDrawerBackdrop').classList.add('open');
    document.getElementById('swDrawer').classList.add('open');
    document.getElementById('swDrawer').setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }

  function closeDrawer() {
    document.getElementById('swDrawerBackdrop').classList.remove('open');
    document.getElementById('swDrawer').classList.remove('open');
    document.getElementById('swDrawer').setAttribute('aria-hidden', 'true');
    const panelOverlay = document.getElementById('swPanelBackdrop')?.classList.contains('open');
    const modalOpen = document.getElementById('swCompareModal')?.classList.contains('open');
    if (!panelOverlay && !modalOpen) document.body.style.overflow = '';
  }

  /* =========================================================================
     4. SIDE-BY-SIDE COMPARE & SYNERGY MODAL
     ========================================================================= */
  function buildRing(label, value, color) {
    const offset = 226.2 - (226.2 * Math.max(0, Math.min(100, value))) / 100;
    return `
      <div class="sw-ring-card">
        <div class="sw-ring-gauge">
          <svg class="sw-ring-svg" viewBox="0 0 88 88">
            <circle class="sw-ring-bg" cx="44" cy="44" r="36"/>
            <circle class="sw-ring-fg" cx="44" cy="44" r="36" style="stroke:${color};stroke-dashoffset:${offset.toFixed(1)};"/>
          </svg>
          <span class="sw-ring-val">${value}</span>
        </div>
        <div class="sw-ring-lbl">${label}</div>
      </div>`;
  }

  function computeSynergy(a, b, ratio) {
    const pair = [a.id, b.id].sort().join('+');
    const w1 = ratio / 100, w2 = 1 - w1;
    let snap = 0, clean = 0, stability = 0, badge = 'Balanced Trial', verdict = '', flag = '';
    if (a.id === b.id) {
      snap = a.metrics.bulk ? a.metrics.snap : 0; clean = a.metrics.clean;
      stability = isMonsoon ? Math.max(12, a.metrics.monsoon - 12) : a.metrics.monsoon;
      badge = 'Single Sweetener'; verdict = 'Select two different sweeteners to evaluate a blend.';
    } else if (!a.metrics.bulk && !b.metrics.bulk) {
      snap = 0; clean = Math.round((a.metrics.clean + b.metrics.clean) / 2); stability = 95;
      badge = 'Zero-Bulk Warning'; verdict = 'Two high-intensity extracts leave a 30–40% volume hole in solid chocolate.';
      flag = 'Missing bulk: pair intense sweeteners with a bulk sugar, rare sugar, polyol, or fibre.';
    } else if (a.metrics.bulk && b.metrics.bulk) {
      snap = Math.round(a.metrics.snap * w1 + b.metrics.snap * w2);
      clean = Math.round(a.metrics.clean * w1 + b.metrics.clean * w2);
      stability = Math.round(a.metrics.monsoon * w1 + b.metrics.monsoon * w2);
      if (isMonsoon) stability = Math.max(10, stability - 14);
      if (pair === 'allulose+erythritol') { badge = 'Smart Balance'; verdict = 'Erythritol delivers crisp snap and monsoon safety; allulose softens icy cooling.'; }
      else if (pair === 'erythritol+inulin' || pair === 'dextrin+erythritol') { badge = 'Crisp Fibre Bar'; verdict = 'Solid snap with reduced cooling. Watch viscosity and ≥10% polyol declaration.'; }
      else if (pair === 'jaggery+khandsari' || pair === 'coconut+khandsari') { badge = 'Indian Heritage Blend'; verdict = 'Khandsari locks crisp snap while coconut/palm jaggery adds warm Indian terroir.'; }
      else verdict = `${ratio}% ${a.name} + ${100 - ratio}% ${b.name} — validate particle size and viscosity with a 1 kg bench trial.`;
    } else {
      const bulk = a.metrics.bulk ? a : b, trace = a.metrics.bulk ? b : a;
      snap = bulk.metrics.snap; clean = Math.round(bulk.metrics.clean * 0.65 + trace.metrics.clean * 0.35);
      stability = isMonsoon ? Math.max(12, bulk.metrics.monsoon - 14) : bulk.metrics.monsoon;
      if (pair === 'allulose+monkfruit') { badge = 'Gold-Standard Clean Milk'; verdict = 'Silky melt and zero cooling chill. Keep refining <45°C and seal in airtight foil.'; }
      else { badge = 'Bulk + Trace Boost'; verdict = `${bulk.name} builds structure while trace ${trace.name} (<0.25%) tops up sweetness.`; }
    }
    if (a.id === 'stevia' || b.id === 'stevia') flag = 'FSSAI Alert: Steviol glycosides (INS 960) are NOT permitted in standard Indian chocolate (FCS 5.1.3 / 5.1.4).';
    return { snap, clean, stability, badge, verdict, flag };
  }

  function renderCompareBody() {
    const a = getSw(cmpA), b = getSw(cmpB);
    const bothBulk = a.id !== b.id && a.metrics.bulk && b.metrics.bulk;
    const res = computeSynergy(a, b, cmpRatio);
    const rA = isMonsoon ? a.riskMonsoon : a.riskIdeal;
    const rB = isMonsoon ? b.riskMonsoon : b.riskIdeal;
    document.getElementById('swCompareBody').innerHTML = `
      ${bothBulk ? `<div class="sw-ratio-panel"><div class="sw-ratio-labels"><span>${a.name}: <strong>${cmpRatio}%</strong></span><span>${b.name}: <strong>${100 - cmpRatio}%</strong></span></div><input type="range" class="sw-ratio-slider" id="swRatioSlider" min="10" max="90" step="5" value="${cmpRatio}" aria-label="Blend ratio"></div>` : ''}
      <div class="sw-rings-grid">
        ${buildRing('Snap Score', res.snap, '#A98131')}
        ${buildRing('Clean Palate', res.clean, '#2B1B11')}
        ${buildRing(isMonsoon ? '85% RH Safe' : 'Stability', res.stability, res.stability < 45 ? '#A62C24' : '#15663A')}
      </div>
      <div class="sw-verdict-box"><span class="sw-verdict-badge">${res.badge}</span><div>${res.verdict}</div></div>
      ${res.flag ? `<div class="sw-compare-flag">${res.flag}</div>` : ''}
      <div class="sw-cmp-table-wrap">
        <table class="sw-cmp-table">
          <thead><tr><th>Metric</th><th>${a.name}</th><th>${b.name}</th></tr></thead>
          <tbody>
            <tr><td>FSSAI (IN)</td><td><span class="sw-fssai-badge ${a.fssaiType}"><i class="sw-dot"></i>${a.fssaiTag}</span></td><td><span class="sw-fssai-badge ${b.fssaiType}"><i class="sw-dot"></i>${b.fssaiTag}</span></td></tr>
            <tr><td>Sweetness</td><td>${a.sweetness}</td><td>${b.sweetness}</td></tr>
            <tr><td>GI / Energy</td><td>${a.gi} &middot; ${a.calories}</td><td>${b.gi} &middot; ${b.calories}</td></tr>
            <tr><td>Cooling</td><td>${a.cooling}</td><td>${b.cooling}</td></tr>
            <tr><td>Snap Score</td><td>${a.metrics.bulk ? `${a.snapScore}/100` : 'Zero Bulk'}</td><td>${b.metrics.bulk ? `${b.snapScore}/100` : 'Zero Bulk'}</td></tr>
            <tr><td>${isMonsoon ? '85% RH Risk' : 'Humidity Risk'}</td><td>${rA.label}</td><td>${rB.label}</td></tr>
            <tr><td>Sweet Spot</td><td>${a.sweetSpotPct}</td><td>${b.sweetSpotPct}</td></tr>
          </tbody>
        </table>
      </div>`;
    document.getElementById('swRatioSlider')?.addEventListener('input', e => { cmpRatio = Number(e.target.value); renderCompareBody(); });
  }

  function openCompareModal() {
    const opts = SWEETENERS.map(s => `<option value="${s.id}">${s.name}</option>`).join('');
    const selA = document.getElementById('swSelectA'), selB = document.getElementById('swSelectB');
    selA.innerHTML = opts; selB.innerHTML = opts;
    selA.value = cmpA; selB.value = cmpB;
    syncClimateButtons();
    renderCompareBody();
    const modal = document.getElementById('swCompareModal');
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }

  function closeCompareModal() {
    const modal = document.getElementById('swCompareModal');
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    const panelOverlay = document.getElementById('swPanelBackdrop')?.classList.contains('open');
    if (!document.getElementById('swDrawer')?.classList.contains('open') && !panelOverlay) document.body.style.overflow = '';
  }

  function syncClimateButtons() {
    document.querySelectorAll('[data-clim-btn], [data-modal-clim]').forEach(btn => {
      const target = btn.dataset.climBtn || btn.dataset.modalClim;
      btn.classList.toggle('active', target === 'ideal' && !isMonsoon);
      btn.classList.toggle('active-monsoon', target === 'monsoon' && isMonsoon);
    });
  }

  function setClimate(monsoon) {
    isMonsoon = monsoon;
    syncClimateButtons();
    renderGrid();
    if (document.getElementById('swDrawer')?.classList.contains('open')) renderDrawer();
    if (document.getElementById('swCompareModal')?.classList.contains('open')) renderCompareBody();
  }

  /* =========================================================================
     5. EVENT WIRING
     ========================================================================= */
  document.getElementById('swExploreBtn')?.addEventListener('click', () => {
    jumpToCategory('all');
  });

  document.getElementById('swTradQuickBtn')?.addEventListener('click', () => {
    if (activeHeroCat === 'traditional') closeCategoryPanel();
    else openCategoryPanel('traditional', true);
  });

  document.getElementById('swCpClose')?.addEventListener('click', closeCategoryPanel);
  document.getElementById('swPanelBackdrop')?.addEventListener('click', closeCategoryPanel);
  document.getElementById('swCpPrev')?.addEventListener('click', () => stepCategoryPanel(-1));
  document.getElementById('swCpNext')?.addEventListener('click', () => stepCategoryPanel(1));
  document.getElementById('swCpCompare')?.addEventListener('click', openCompareModal);

  document.getElementById('swCpCta')?.addEventListener('click', () => {
    const cat = activeHeroCat || 'all';
    closeCategoryPanel();
    jumpToCategory(cat);
  });

  const handleDripClick = () => {
    if (splashFx.reduced) return;
    triggerDrop(true);
    startSplashLoop();
  };
  document.getElementById('swDripTrigger')?.addEventListener('click', handleDripClick);
  document.getElementById('swBarDripBtn')?.addEventListener('click', handleDripClick);

  document.getElementById('swSoundToggle')?.addEventListener('click', () => {
    soundEnabled = !soundEnabled;
    const btn = document.getElementById('swSoundToggle');
    const lbl = document.getElementById('swSoundLabel');
    const icon = document.getElementById('swSoundIcon');
    btn?.setAttribute('aria-pressed', soundEnabled ? 'true' : 'false');
    if (lbl) lbl.textContent = soundEnabled ? 'Sound On' : 'Sound Off';
    if (icon) {
      icon.innerHTML = soundEnabled
        ? '<path d="M11 5 6 9H2v6h4l5 4V5Z"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/>'
        : '<path d="M11 5 6 9H2v6h4l5 4V5Z"/><line x1="23" y1="9" x2="17" y2="15"/><line x1="17" y1="9" x2="23" y2="15"/>';
    }
    if (soundEnabled) playDripPlink();
  });

  document.getElementById('swBarCompareBtn')?.addEventListener('click', openCompareModal);

  document.querySelectorAll('[data-clim-btn], [data-modal-clim]').forEach(btn => {
    btn.addEventListener('click', () => setClimate((btn.dataset.climBtn || btn.dataset.modalClim) === 'monsoon'));
  });

  document.querySelectorAll('#swTabsBar .sw-tab').forEach(btn => {
    btn.addEventListener('click', () => { drawerTab = btn.dataset.tab; renderDrawer(); });
  });

  document.getElementById('swPrevBtn')?.addEventListener('click', () => {
    const idx = SWEETENERS.findIndex(s => s.id === drawerId);
    drawerId = SWEETENERS[(idx - 1 + SWEETENERS.length) % SWEETENERS.length].id;
    mythView = 'myth'; renderDrawer();
  });

  document.getElementById('swNextBtn')?.addEventListener('click', () => {
    const idx = SWEETENERS.findIndex(s => s.id === drawerId);
    drawerId = SWEETENERS[(idx + 1) % SWEETENERS.length].id;
    mythView = 'myth'; renderDrawer();
  });

  document.getElementById('swCloseDrawer')?.addEventListener('click', closeDrawer);
  document.getElementById('swDrawerBackdrop')?.addEventListener('click', closeDrawer);
  document.getElementById('swOpenCompare')?.addEventListener('click', openCompareModal);
  document.getElementById('swCloseCompare')?.addEventListener('click', closeCompareModal);
  document.getElementById('swCompareModal')?.addEventListener('click', e => { if (e.target === e.currentTarget) closeCompareModal(); });
  document.getElementById('swSelectA')?.addEventListener('change', e => { cmpA = e.target.value; renderCompareBody(); });
  document.getElementById('swSelectB')?.addEventListener('change', e => { cmpB = e.target.value; renderCompareBody(); });

  document.addEventListener('keydown', e => {
    const drawerOpen = document.getElementById('swDrawer')?.classList.contains('open');
    const modalOpen = document.getElementById('swCompareModal')?.classList.contains('open');
    if (e.key === 'Escape') { closeCompareModal(); closeDrawer(); closeCategoryPanel(); }
    else if (drawerOpen && !modalOpen && e.key === 'ArrowRight') document.getElementById('swNextBtn')?.click();
    else if (drawerOpen && !modalOpen && e.key === 'ArrowLeft') document.getElementById('swPrevBtn')?.click();
  });

  // Sync mobile/tablet overlay backdrop if window resizes across 1024px
  window.addEventListener('resize', () => {
    if (!activeHeroCat) return;
    const backdrop = document.getElementById('swPanelBackdrop');
    if (window.innerWidth <= 1024) {
      backdrop?.classList.add('open');
      backdrop?.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    } else {
      backdrop?.classList.remove('open');
      backdrop?.setAttribute('aria-hidden', 'true');
      if (!document.getElementById('swDrawer')?.classList.contains('open') && !document.getElementById('swCompareModal')?.classList.contains('open')) {
        document.body.style.overflow = '';
      }
    }
  }, { passive: true });

  // Keep desktop hero cleanly below fixed navbar / announcement strip / beta banner
  function syncHeaderOffset() {
    if (window.innerWidth <= 780) {
      pageEl.style.removeProperty('--sw-header-h');
      return;
    }
    const betaBanner = document.getElementById('beta-staging-banner');
    const siteHeader = document.getElementById('site-header') || document.querySelector('body > header');
    let totalH = 0;

    if (betaBanner) {
      const bcs = getComputedStyle(betaBanner);
      if (bcs.display !== 'none' && bcs.visibility !== 'hidden') {
        totalH += Math.ceil(betaBanner.getBoundingClientRect().height);
      }
    }
    if (siteHeader) {
      const hcs = getComputedStyle(siteHeader);
      if (hcs.display !== 'none' && hcs.visibility !== 'hidden' && (hcs.position === 'fixed' || hcs.position === 'sticky')) {
        totalH += Math.ceil(siteHeader.getBoundingClientRect().height);
      }
    }
    // Fallback check for any separate fixed top announcement strip outside #site-header
    if (!siteHeader) {
      document.querySelectorAll('body > nav, body > .site-announcement-strip, body > .announcement-bar').forEach(el => {
        if (pageEl.contains(el)) return;
        const cs = getComputedStyle(el);
        if (cs.display !== 'none' && (cs.position === 'fixed' || cs.position === 'sticky')) {
          totalH += Math.ceil(el.getBoundingClientRect().height);
        }
      });
    }
    if (totalH > 40 && totalH < 240) {
      pageEl.style.setProperty('--sw-header-h', `${totalH}px`);
    }
  }

  let headerResizeRaf = null;
  const scheduleHeaderSync = () => {
    if (headerResizeRaf) cancelAnimationFrame(headerResizeRaf);
    headerResizeRaf = requestAnimationFrame(syncHeaderOffset);
  };
  window.addEventListener('resize', scheduleHeaderSync, { passive: true });
  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(scheduleHeaderSync);
  }
  if (typeof ResizeObserver !== 'undefined') {
    const headerRo = new ResizeObserver(scheduleHeaderSync);
    document.querySelectorAll('#beta-staging-banner, #site-header, .site-announcement-strip, body > header').forEach(el => {
      if (!pageEl.contains(el)) headerRo.observe(el);
    });
  }

  // Initial render
  syncHeaderOffset();
  buildHotspots();
  initSplashCanvas();
  renderCategoryTabs();
  renderGrid();
})();
