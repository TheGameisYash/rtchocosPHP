/* ==========================================================================
   RT CHOCOS — ALTERNATIVE SWEETENERS 3D INTERACTIVE R&D STUDIO ENGINE
   Visual-first, low-text edition — full FSSAI citations tucked inside toggles.
   ========================================================================== */
(() => {
  const pageEl = document.getElementById('alt-sweeteners-page');
  if (!pageEl) return;

  /* =========================================================================
     DATA — CONCISE VISUAL TAGS + FULL TECHNICAL/FSSAI DETAILS ON DEMAND
     ========================================================================= */
  const JOB_INFO = {
    bulk: {
      kicker: '01 · Volume & Flow',
      stat: '30–50% of bar',
      text: '20-micron crystals suspend in cocoa butter for silky mould flow.',
      chips: [
        { cls: 'ok', txt: '✓ Best: Khandsari, Allulose' },
        { cls: 'warn', txt: '✕ Trace extracts lack bulk' }
      ]
    },
    snap: {
      kicker: '02 · Crisp Crystal Snap',
      stat: 'Beta-V Matrix',
      text: 'Hard, dry crystals lock with tempered cocoa butter for a glassy break.',
      chips: [
        { cls: 'ok', txt: '✓ Best: Khandsari, Erythritol' },
        { cls: 'warn', txt: '⚠ Soft: Allulose, Dates' }
      ]
    },
    moisture: {
      kicker: '03 · Moisture Shield',
      stat: '<2% water seizes',
      text: 'Extra moisture thickens chocolate paste & ruins shelf stability.',
      chips: [
        { cls: 'ok', txt: '✓ Safe: Erythritol, Maltitol' },
        { cls: 'blue', txt: '☁ Risk: Jaggery, Allulose' }
      ]
    },
    flavour: {
      kicker: '04 · Flavour & Browning',
      stat: 'Max 45°C (Allulose)',
      text: 'Reducing sugars trigger early Maillard browning with milk proteins.',
      chips: [
        { cls: 'gold', txt: '◆ Caramel: Coconut, Jaggery' },
        { cls: 'warn', txt: '⚠ Scorches milk >45°C' }
      ]
    }
  };

  const GOAL_EQUATIONS = {
    craft: [
      { cls: '', txt: 'Khandsari 30–45%' },
      { sep: '+' },
      { cls: 'gold', txt: 'Coconut / Jaggery (opt.)' },
      { cls: 'dark', txt: 'Pre-dry in monsoon' }
    ],
    'clean-milk': [
      { cls: '', txt: 'Allulose ~25%' },
      { sep: '+' },
      { cls: 'gold', txt: 'Monk Fruit 0.1–0.2%' },
      { cls: 'dark', txt: '<45°C · Foil Seal' }
    ],
    'crisp-dark': [
      { cls: '', txt: 'Erythritol 15–22%' },
      { sep: '+' },
      { cls: 'gold', txt: 'Allulose / Inulin' },
      { cls: 'dark', txt: '≥10% Polyol Label' }
    ],
    fruit: [
      { cls: '', txt: 'Date Sugar 20–30%' },
      { sep: '+' },
      { cls: 'gold', txt: '+4–8% Cocoa Butter' },
      { cls: 'dark', txt: 'Soft, rustic bite' }
    ]
  };

  const GROUPS = [
    { id: 'unrefined', label: '01 · Unrefined & Traditional' },
    { id: 'bulking', label: '02 · Zero & Low-Cal Bulking' },
    { id: 'intense', label: '03 · High-Intensity Extracts' }
  ];

  const SWEETENERS = [
    {
      id: 'khandsari',
      group: 'unrefined',
      name: 'Khandsari Sugar',
      sub: 'Desi Khand · Sulphurless Cane',
      tagLine: 'Closest 1:1 white-sugar swap',
      fssaiTag: 'Permitted',
      fssaiType: 'ok',
      sweetness: '~95–100%',
      gi: 'GI ~60–65',
      calories: '3.9 kcal/g',
      riskIdeal: { label: 'Mod', level: 'mod', pct: 48 },
      riskMonsoon: { label: 'High', level: 'high', pct: 74 },
      roles: { craft: 'primary', 'clean-milk': 'none', 'crisp-dark': 'none', fruit: 'none' },
      origin: 'Unrefined Indian cane sugar (~95%+ sucrose) made without sulphur bleaching.',
      fssaiShort: 'Permitted conventional cane sugar. Counts as added sugar.',
      fssaiDetail: 'Permitted conventional cane sugar under FSSAI standards. Counts as added sugar on nutrition labels.',
      snapScore: 92,
      snapType: 'crisp',
      snapText: 'Crisp break — nearly identical to white sugar.',
      curvePath: 'M 10 92 Q 70 18, 150 26 T 340 76',
      curveNote: 'Fast, clean onset with a brief warm cane tail.',
      matrix: {
        mouthfeel: 'Grinds silky (~20µm) in stone melanger.',
        snap: 'Hard sucrose crystals = glassy snap.',
        heat: 'Safe at standard 45–55°C conching.',
        climate: 'Keep bags sealed during coastal monsoon.'
      },
      myth: 'Unrefined khandsari is low-GI.',
      reality: 'Still ~95%+ sucrose — use for purity, not diabetic claims.',
      sweetSpotPct: '30–45%',
      sweetSpotNote: '1:1 swap in dark & milk bars',
      mistakes: ['Leaving bags open in coastal humidity.', 'Claiming lower sugar on the nutrition panel.'],
      voiceLabel: 'From My Bench',
      voiceNote: 'Most reliable clean-label Indian workhorse.',
      metrics: { snap: 92, clean: 90, heat: 90, monsoon: 62, sweetScore: 96, lowGiScore: 22, bulk: true }
    },
    {
      id: 'coconut',
      group: 'unrefined',
      name: 'Coconut Sugar',
      sub: 'Palm Blossom Sap',
      tagLine: 'Caramel depth · pulls moisture',
      fssaiTag: 'Permitted',
      fssaiType: 'ok',
      sweetness: '~90%',
      gi: 'GI 35–54',
      calories: '3.8 kcal/g',
      riskIdeal: { label: 'High', level: 'high', pct: 70 },
      riskMonsoon: { label: 'V.High', level: 'vhigh', pct: 90 },
      roles: { craft: 'primary', 'clean-milk': 'none', 'crisp-dark': 'none', fruit: 'co' },
      origin: 'Dehydrated coconut palm sap (70–80% sucrose + trace glucose/fructose).',
      fssaiShort: 'Permitted natural sugar. Counts as added sugar.',
      fssaiDetail: 'Permitted natural sugar. Counts as added sugar on Indian nutrition panels.',
      snapScore: 80,
      snapType: 'firm',
      snapText: 'Solid snap once pre-dried before grinding.',
      curvePath: 'M 10 94 Q 85 28, 175 30 T 340 62',
      curveNote: 'Warm butterscotch tail lingers gently.',
      matrix: {
        mouthfeel: 'Warm, rustic palate for bold cacao.',
        snap: 'Good break when moisture is removed.',
        heat: 'Speeds up Maillard browning in milk.',
        climate: 'Draws humidity fast — thickens paste.'
      },
      myth: 'Flat GI 35 — diabetic-safe sugar.',
      reality: 'Sydney GI database puts it ~54 (70–80% sucrose).',
      sweetSpotPct: '25–40%',
      sweetSpotNote: 'Bold 65–75% dark bars',
      mistakes: ['Skipping low-heat pre-drying in monsoon.', 'Masking delicate floral single-estate cacao.'],
      voiceLabel: 'From My Bench',
      voiceNote: 'A quick pre-dry saves hours of thick batch trouble.',
      metrics: { snap: 80, clean: 82, heat: 68, monsoon: 38, sweetScore: 88, lowGiScore: 42, bulk: true }
    },
    {
      id: 'jaggery',
      group: 'unrefined',
      name: 'Palm Jaggery',
      sub: 'Karupatti · Palmyra Sap',
      tagLine: 'Smoky heritage · humidity trap',
      fssaiTag: 'Permitted',
      fssaiType: 'ok',
      sweetness: '~80–90%',
      gi: 'GI ~40–55',
      calories: '3.8 kcal/g',
      riskIdeal: { label: 'V.High', level: 'vhigh', pct: 86 },
      riskMonsoon: { label: 'Critical', level: 'vhigh', pct: 98 },
      roles: { craft: 'co', 'clean-milk': 'none', 'crisp-dark': 'none', fruit: 'none' },
      origin: 'Evaporated palmyra sap with sucrose + free invert sugars (glucose/fructose).',
      fssaiShort: 'Permitted traditional sweetener. Batch moisture varies.',
      fssaiDetail: 'Permitted traditional sweetener. Counts as added sugar; batch moisture and composition vary widely by producer.',
      snapScore: 68,
      snapType: 'soft',
      snapText: 'Slightly softer, rustic break from invert sugars.',
      curvePath: 'M 10 95 Q 95 34, 190 36 T 340 54',
      curveNote: 'Deep smoky molasses finish lingers long.',
      matrix: {
        mouthfeel: 'Earthy & rich; needs extra refining.',
        snap: 'Invert sugars loosen crystal packing.',
        heat: 'Darkens fast if overheated.',
        climate: 'High seize risk & sticky bloom.'
      },
      myth: 'Swaps 1:1 with dry cane sugar.',
      reality: 'Hidden moisture & invert sugars seize chocolate unless dried.',
      sweetSpotPct: '20–35%',
      sweetSpotNote: 'Or 50:50 with Khandsari',
      mistakes: ['Skipping dehydration & fine sieving.', 'Paper-only wrap without foil barrier.'],
      voiceLabel: 'From My Bench',
      voiceNote: 'Dehydrate thoroughly and lock bars in airtight foil.',
      metrics: { snap: 68, clean: 76, heat: 58, monsoon: 22, sweetScore: 82, lowGiScore: 46, bulk: true }
    },
    {
      id: 'date',
      group: 'unrefined',
      name: 'Date Sugar',
      sub: 'Whole Dried Date Powder',
      tagLine: 'Whole fruit · 8–10% fibre sponge',
      fssaiTag: 'Permitted',
      fssaiType: 'ok',
      sweetness: '~60–70%',
      gi: 'GI ~42–55',
      calories: '3.2 kcal/g',
      riskIdeal: { label: 'High', level: 'high', pct: 72 },
      riskMonsoon: { label: 'V.High', level: 'vhigh', pct: 90 },
      roles: { craft: 'none', 'clean-milk': 'none', 'crisp-dark': 'none', fruit: 'primary' },
      origin: 'Whole dried dates ground fine — retains natural sugars + 8–10% insoluble fibre.',
      fssaiShort: 'Whole fruit ingredient. "No refined sugar" OK.',
      fssaiDetail: 'Permitted whole fruit ingredient. Allows "no refined sugar / fruit-sweetened" positioning (total natural sugars still declared).',
      snapScore: 58,
      snapType: 'soft',
      snapText: 'Soft, cushioned bite — low glassy snap.',
      curvePath: 'M 10 95 Q 105 44, 200 42 T 340 60',
      curveNote: 'Mild, rounded fruit sweetness.',
      matrix: {
        mouthfeel: 'Rustic chew — fibre does not dissolve.',
        snap: 'Fibre softens rigid crystal snap.',
        heat: 'Thick paste heats fast from friction.',
        climate: 'Fibre pulls moisture & clumps easily.'
      },
      myth: 'Melts smoothly like brown sugar.',
      reality: '8–10% fibre soaks cocoa butter — add +4–8% extra fat.',
      sweetSpotPct: '20–30%',
      sweetSpotNote: '+4–8% extra cocoa butter',
      mistakes: ['Using standard fat % (too thick to mould).', 'Expecting mirror gloss & loud snap.'],
      voiceLabel: 'From My Bench',
      voiceNote: 'Treat it like a whole fruit, not a sugar.',
      metrics: { snap: 58, clean: 80, heat: 64, monsoon: 35, sweetScore: 64, lowGiScore: 48, bulk: true }
    },
    {
      id: 'allulose',
      group: 'bulking',
      name: 'Allulose',
      sub: 'D-Psicose · Rare Sugar',
      tagLine: 'Cleanest melt · hates humidity',
      fssaiTag: 'NSF Req.',
      fssaiType: 'nsf',
      sweetness: '~70%',
      gi: 'GI 0',
      calories: '0.4 kcal/g',
      riskIdeal: { label: 'V.High', level: 'vhigh', pct: 86 },
      riskMonsoon: { label: 'Critical', level: 'vhigh', pct: 98 },
      roles: { craft: 'none', 'clean-milk': 'primary', 'crisp-dark': 'co', fruit: 'none' },
      origin: 'Rare sugar found in figs/raisins; barely metabolised (~0.4 kcal/g, GI 0).',
      fssaiShort: 'Needs supplier NSF approval covering chocolate.',
      fssaiDetail: 'Regulated under FSSAI Non-Specified Food / Food Ingredient (NSF/FI) Regulations, 2017. Approvals are applicant- and category-specific—commercial brands must source from a supplier holding a valid NSF approval covering chocolate. US FDA "added sugar" exemptions do not automatically apply in India.',
      snapScore: 62,
      snapType: 'soft',
      snapText: 'Softer snap due to low Tg (−6.5°C).',
      curvePath: 'M 10 92 Q 72 26, 155 32 T 340 78',
      curveNote: 'Zero cooling chill — closest to sucrose.',
      matrix: {
        mouthfeel: 'Silky, creamy, zero minty chill.',
        snap: 'Flexible matrix — ideal in milk/blends.',
        heat: 'Browns milk fast >45°C (ketohexose).',
        climate: 'Very tacky without barrier foil.'
      },
      myth: 'Drop-in 1:1 white-sugar swap.',
      reality: '30% less sweet, softens snap, browns milk >45°C.',
      sweetSpotPct: '22–28%',
      sweetSpotNote: '+ 0.1–0.2% Monk Fruit',
      mistakes: ['Refining milk chocolate above 45°C.', 'Thin paper wrap in coastal humidity.'],
      voiceLabel: 'From My Bench',
      voiceNote: 'Best sugar-free melt — just respect 45°C & foil.',
      metrics: { snap: 62, clean: 96, heat: 42, monsoon: 24, sweetScore: 70, lowGiScore: 98, bulk: true }
    },
    {
      id: 'erythritol',
      group: 'bulking',
      name: 'Erythritol',
      sub: 'INS 968 · Fermented Polyol',
      tagLine: 'Monsoon-safe snap · cooling chill',
      fssaiTag: 'Permitted*',
      fssaiType: 'ok',
      sweetness: '~70%',
      gi: 'GI 0',
      calories: '0.2 kcal/g',
      riskIdeal: { label: 'Low', level: 'low', pct: 20 },
      riskMonsoon: { label: 'Low', level: 'low', pct: 28 },
      roles: { craft: 'none', 'clean-milk': 'co', 'crisp-dark': 'primary', fruit: 'none' },
      origin: 'Fermented 4-carbon sugar alcohol (polyol); zero glycemic impact.',
      fssaiShort: 'Permitted (INS 968). ≥10% requires laxative label.',
      fssaiDetail: 'Permitted polyol (INS 968). Under FSSAI Labelling and Display Regulations, any product containing 10% or more polyols must carry the mandatory declaration: "Polyols may have laxative effect"—even though erythritol is clinically much gentler (~90% absorbed in the small intestine) than maltitol.',
      snapScore: 90,
      snapType: 'crisp',
      snapText: 'Dry, loud snap — rock-solid in monsoon.',
      curvePath: 'M 10 92 Q 65 28, 145 34 T 340 86',
      curveNote: 'Clean sweet with distinct cooling chill.',
      matrix: {
        mouthfeel: 'Minty chill (−42.9 cal/g heat of solution).',
        snap: 'Hard, crisp crystals resist sticking.',
        heat: 'Heat-stable; zero Maillard browning.',
        climate: 'Safest sugar-free base in India.'
      },
      myth: 'Upsets stomach as badly as maltitol.',
      reality: '~90% absorbed before colon — label is blanket ≥10% rule.',
      sweetSpotPct: '15–22%',
      sweetSpotNote: 'Blended to tame cooling',
      mistakes: ['30%+ solo = icy mint chill & grit.', 'Omitting mandatory ≥10% polyol warning.'],
      voiceLabel: 'R&D Perspective',
      voiceNote: 'Top structural partner for snap & monsoon stability.',
      metrics: { snap: 90, clean: 60, heat: 96, monsoon: 92, sweetScore: 70, lowGiScore: 98, bulk: true }
    },
    {
      id: 'maltitol',
      group: 'bulking',
      name: 'Maltitol',
      sub: 'INS 965 · Disaccharide Polyol',
      tagLine: 'Factory 1:1 snap · GI ~35 caveat',
      fssaiTag: 'Permitted*',
      fssaiType: 'ok',
      sweetness: '~75–90%',
      gi: 'GI ~35',
      calories: '2.2 kcal/g',
      riskIdeal: { label: 'Low', level: 'low', pct: 22 },
      riskMonsoon: { label: 'Low', level: 'low', pct: 32 },
      roles: { craft: 'none', 'clean-milk': 'none', 'crisp-dark': 'co', fruit: 'none' },
      origin: 'Hydrogenated maltose polyol used in most supermarket "sugar-free" bars.',
      fssaiShort: 'Permitted (INS 965). ≥10% requires laxative label.',
      fssaiDetail: 'Permitted polyol (INS 965). Mandatory FSSAI declaration "Polyols may have laxative effect" applies at ≥10% usage. Clinically ferments heavily in the large intestine above ~30–50 g/day.',
      snapScore: 94,
      snapType: 'crisp',
      snapText: 'Near-identical glassy snap to table sugar.',
      curvePath: 'M 10 92 Q 68 20, 152 24 T 340 78',
      curveNote: 'Familiar sucrose curve, low cooling.',
      matrix: {
        mouthfeel: 'Smooth melt, almost no cooling.',
        snap: '1:1 crystal replacement for sugar.',
        heat: 'Predictable on industrial lines.',
        climate: 'Long shelf life, low moisture pickup.'
      },
      myth: 'Zero glycemic impact & keto-friendly.',
      reality: 'GI ~35 (syrup ~52) + heavy gut fermentation >30g.',
      sweetSpotPct: '30–45%',
      sweetSpotNote: 'Mass-market only (declining)',
      mistakes: ['Calling maltitol bars "keto" or "zero GI".', 'Ignoring serving-size gut tolerance.'],
      voiceLabel: 'R&D Perspective',
      voiceNote: 'Easy in the factory, harder to defend on clean labels.',
      metrics: { snap: 94, clean: 86, heat: 94, monsoon: 90, sweetScore: 84, lowGiScore: 62, bulk: true }
    },
    {
      id: 'inulin',
      group: 'bulking',
      name: 'Chicory Inulin',
      sub: 'Prebiotic Fibre · DP Grade',
      tagLine: 'Structural fibre · check DP grade',
      fssaiTag: 'Permitted',
      fssaiType: 'ok',
      sweetness: '0–50%',
      gi: 'GI ~0–5',
      calories: '1.7 kcal/g',
      riskIdeal: { label: 'High', level: 'high', pct: 68 },
      riskMonsoon: { label: 'V.High', level: 'vhigh', pct: 88 },
      roles: { craft: 'none', 'clean-milk': 'none', 'crisp-dark': 'co', fruit: 'none' },
      origin: 'Soluble prebiotic chicory-root fibre used as a co-bulker.',
      fssaiShort: 'Permitted fibre. Supports fibre claims at thresholds.',
      fssaiDetail: 'Permitted dietary fibre ingredient under FSSAI. Supports "Source of Fibre" or "High Fibre" claims when threshold levels are met.',
      snapScore: 76,
      snapType: 'firm',
      snapText: 'Firms softer bases; dense at high %.',
      curvePath: 'M 10 96 Q 110 64, 210 64 T 340 84',
      curveNote: 'Mild sweetness (short-chain) to neutral (long-chain).',
      matrix: {
        mouthfeel: 'DP >23 adds cream but spikes viscosity.',
        snap: 'Adds body to soft sugar-free bases.',
        heat: 'Clumps if dumped into hot liquor.',
        climate: 'Hygroscopic — thickens if damp.'
      },
      myth: 'All inulin behaves identically.',
      reality: 'DP <10 is sweet & fluid; DP >23 is unsweet & thick.',
      sweetSpotPct: '8–18%',
      sweetSpotNote: 'Co-bulker (specify DP on CoA)',
      mistakes: ['Buying generic inulin without DP spec.', 'Exceeding 20% = bloating risk.'],
      voiceLabel: 'From My Bench',
      voiceNote: 'Always read the DP grade on the CoA first.',
      metrics: { snap: 76, clean: 84, heat: 72, monsoon: 40, sweetScore: 30, lowGiScore: 95, bulk: true }
    },
    {
      id: 'monkfruit',
      group: 'intense',
      name: 'Monk Fruit',
      sub: 'Luo Han Guo · Mogroside V',
      tagLine: 'Zero-bulk trace sweetener',
      fssaiTag: 'NSF Req.',
      fssaiType: 'nsf',
      sweetness: '150–250×',
      gi: 'GI 0',
      calories: '0 kcal/g',
      riskIdeal: { label: 'Low', level: 'low', pct: 16 },
      riskMonsoon: { label: 'Low', level: 'low', pct: 22 },
      roles: { craft: 'none', 'clean-milk': 'co', 'crisp-dark': 'co', fruit: 'none' },
      origin: 'Zero-calorie extract from Siraitia grosvenorii (Mogroside V).',
      fssaiShort: 'Needs category-valid supplier NSF approval.',
      fssaiDetail: 'Regulated under FSSAI Non-Specified Food / Food Ingredient (NSF/FI) Regulations, 2017. Commercial brands must source from a supplier holding an active, category-appropriate NSF approval.',
      snapScore: 0,
      snapType: 'nobulk',
      snapText: 'Zero bulk — <0.25% adds no snap or volume.',
      curvePath: 'M 10 95 Q 115 24, 215 22 T 340 48',
      curveNote: 'Delayed onset with clean, rounded linger.',
      matrix: {
        mouthfeel: 'High-purity Mogroside V blends cleanly.',
        snap: 'Depends 100% on its bulking partner.',
        heat: 'Stable through normal refining.',
        climate: 'Trace dose — zero humidity impact.'
      },
      myth: 'Make a 2-ingredient cacao + monk fruit bar.',
      reality: 'Only ~0.15% needed — leaves a 30–40% volume hole.',
      sweetSpotPct: '0.08–0.25%',
      sweetSpotNote: 'Pre-blend in dry powders first',
      mistakes: ['Low-purity <25% Mogroside V (melon notes).', 'Dumping straight into cocoa liquor.'],
      voiceLabel: 'From My Bench',
      voiceNote: 'High purity costs pennies per bar & finishes dead clean.',
      metrics: { snap: 0, clean: 92, heat: 96, monsoon: 95, sweetScore: 100, lowGiScore: 100, bulk: false }
    },
    {
      id: 'stevia',
      group: 'intense',
      name: 'Stevia',
      sub: 'INS 960 · Reb A vs. Reb M',
      tagLine: 'Not permitted in Indian chocolate',
      fssaiTag: 'Restricted',
      fssaiType: 'ban',
      sweetness: '200–350×',
      gi: 'GI 0',
      calories: '0 kcal/g',
      riskIdeal: { label: 'Low', level: 'low', pct: 16 },
      riskMonsoon: { label: 'Low', level: 'low', pct: 22 },
      roles: { craft: 'none', 'clean-milk': 'none', 'crisp-dark': 'none', fruit: 'none' },
      origin: 'Steviol glycosides from Stevia rebaudiana leaves (Reb M cleaner than Reb A).',
      fssaiShort: 'NOT permitted in standard Indian chocolate (FCS 5.1.3 / 5.1.4).',
      fssaiDetail: 'CRITICAL INDIA RULE: Under FSSAI’s November 23, 2023 clarification (File No. RCD-12005/1/2021-Regulatory-FSSAI), steviol glycosides (INS 960) are NOT permitted in Cocoa & Chocolate products (FCS 5.1.3) or Imitation Chocolate (FCS 5.1.4), and FBOs cannot bypass this via the NSF approval route. Why seen on shelves: outdated 2015–16 drafts, stevia leaf as herb, or Proprietary/Supplement filings — all carry delisting risk.',
      snapScore: 0,
      snapType: 'nobulk',
      snapText: 'Zero bulk — trace reference only.',
      curvePath: 'M 10 96 Q 130 26, 230 22 T 340 42',
      curveNote: 'Reb A = bitter tail; Reb M = cleaner.',
      matrix: {
        mouthfeel: 'Reb A clashes with dark bitterness.',
        snap: 'Zero structure — needs bulk partner.',
        heat: 'Stable under normal processing.',
        climate: 'Trace dose — zero humidity impact.'
      },
      myth: 'Legal across all Indian chocolates.',
      reality: 'Banned in FCS 5.1.3 / 5.1.4 per Nov 23, 2023 FSSAI note.',
      sweetSpotPct: '0.05–0.15%',
      sweetSpotNote: 'Global R&D ref only (not IN)',
      mistakes: ['Launching Indian chocolate SKU with INS 960.', 'Using cheap Reb A in dark chocolate.'],
      voiceLabel: 'R&D Perspective',
      voiceNote: 'Know Reb A vs Reb M for global labels — avoid INS 960 in India.',
      metrics: { snap: 0, clean: 64, heat: 96, monsoon: 95, sweetScore: 100, lowGiScore: 100, bulk: false }
    }
  ];

  const SUCROSE_CURVE = 'M 10 92 Q 65 18, 145 24 T 340 82';

  const MAP_MODES = {
    'snap-clean': {
      xLabel: 'Bar Snap →',
      yLabel: 'Clean Palate ↑',
      zone: { right: '2%', top: '4%', width: '28%', height: '32%', text: 'Sucrose Zone' },
      coords: {
        stevia: { x: 10, y: 24 }, monkfruit: { x: 10, y: 78 },
        khandsari: { x: 83, y: 80 }, maltitol: { x: 92, y: 58 },
        erythritol: { x: 84, y: 18 }, allulose: { x: 56, y: 88 },
        inulin: { x: 69, y: 60 }, coconut: { x: 76, y: 40 },
        jaggery: { x: 61, y: 34 }, date: { x: 48, y: 50 }
      }
    },
    'sweet-gi': {
      xLabel: 'Relative Sweetness →',
      yLabel: 'Low GI Advantage ↑',
      zone: { right: '2%', top: '4%', width: '32%', height: '34%', text: 'High Sweet + GI 0' },
      coords: {
        stevia: { x: 91, y: 78 }, monkfruit: { x: 79, y: 84 },
        allulose: { x: 58, y: 80 }, erythritol: { x: 52, y: 68 },
        inulin: { x: 24, y: 80 }, maltitol: { x: 76, y: 50 },
        date: { x: 44, y: 38 }, jaggery: { x: 64, y: 34 },
        coconut: { x: 78, y: 28 }, khandsari: { x: 88, y: 18 }
      }
    },
    'monsoon-snap': {
      xLabel: 'Bar Snap →',
      yLabel: 'Monsoon Safe ↑',
      zone: { right: '2%', top: '4%', width: '30%', height: '34%', text: 'Monsoon Heroes' },
      coords: {
        erythritol: { x: 85, y: 86 }, maltitol: { x: 92, y: 72 },
        khandsari: { x: 84, y: 52 }, inulin: { x: 68, y: 36 },
        coconut: { x: 76, y: 22 }, jaggery: { x: 56, y: 16 },
        date: { x: 42, y: 28 }, allulose: { x: 48, y: 14 },
        monkfruit: { x: 10, y: 86 }, stevia: { x: 10, y: 66 }
      }
    }
  };

  /* State */
  let activeGroup = 'unrefined';
  let activeGoal = 'none';
  let activeMapMode = 'snap-clean';
  let viewMode = 'cards';
  let isMonsoon = false;
  let currentDrawerId = null;
  let currentTab = 'basics';
  let mythFlipped = false;
  let mixSlots = [];
  let mixRatio = 60;
  const flippedIds = new Set();

  /* 1. Monsoon Falling Mist */
  const mistContainer = document.getElementById('asMonsoonFx');
  if (mistContainer) {
    for (let i = 0; i < 26; i++) {
      const drop = document.createElement('span');
      drop.className = 'as-mist-drop';
      drop.style.left = `${(i * 4.1 + Math.random() * 2.5) % 100}%`;
      drop.style.animationDuration = `${1.3 + Math.random() * 1.5}s`;
      drop.style.animationDelay = `${-Math.random() * 2.4}s`;
      mistContainer.appendChild(drop);
    }
  }

  /* 2. Interactive 3D Hero Chocolate Slab + Auto-Spin */
  const slabRig = document.getElementById('asSlabRig');
  const viewport3d = document.getElementById('as3dViewport');
  const toggleExplodeBtn = document.getElementById('asToggleExplode');
  const toggleSpinBtn = document.getElementById('asToggleSpin');
  const resetOrbitBtn = document.getElementById('asResetOrbit');
  const explainerEl = document.getElementById('asJobExplainer');
  const kickerEl = document.getElementById('asJobKicker');
  const statEl = document.getElementById('asJobStat');
  const descEl = document.getElementById('asJobDesc');
  const chipsEl = document.getElementById('asJobChips');

  let orbitX = 56, orbitZ = -28;
  let isDragging = false, dragStartX = 0, dragStartY = 0, dragMoved = false;
  let isExploded = true, activeJob = null;
  let autoSpin = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let spinPhase = 0;

  function applySlabTransform() {
    if (!slabRig) return;
    slabRig.style.transform = `rotateX(${orbitX.toFixed(1)}deg) rotateZ(${orbitZ.toFixed(1)}deg)`;
  }

  function animateSpin() {
    if (autoSpin && !isDragging && !activeJob && slabRig) {
      spinPhase += 0.008;
      orbitZ = -28 + Math.sin(spinPhase) * 14;
      orbitX = 55 + Math.cos(spinPhase * 0.7) * 5;
      applySlabTransform();
    }
    requestAnimationFrame(animateSpin);
  }
  if (!autoSpin && toggleSpinBtn) toggleSpinBtn.textContent = 'Play Spin';
  requestAnimationFrame(animateSpin);

  function focusJob(jobId) {
    if (activeJob === jobId) {
      activeJob = null;
      slabRig.classList.remove('has-focus');
      document.querySelectorAll('.as-slab-layer').forEach(l => l.classList.remove('is-active'));
      document.querySelectorAll('.as-job-pill').forEach(p => p.classList.remove('active'));
      return;
    }
    activeJob = jobId;
    isExploded = true;
    slabRig.classList.add('exploded', 'has-focus');
    toggleExplodeBtn.textContent = 'Assemble Bar';

    document.querySelectorAll('.as-slab-layer').forEach(l => l.classList.toggle('is-active', l.dataset.layer === jobId));
    document.querySelectorAll('.as-job-pill').forEach(p => p.classList.toggle('active', p.dataset.job === jobId));

    const presets = {
      bulk: { x: 64, z: -20 }, snap: { x: 54, z: -36 },
      moisture: { x: 48, z: -22 }, flavour: { x: 42, z: -16 }
    };
    const p = presets[jobId] || { x: 56, z: -28 };
    orbitX = p.x; orbitZ = p.z;
    applySlabTransform();

    const info = JOB_INFO[jobId];
    if (info && explainerEl) {
      kickerEl.textContent = info.kicker;
      statEl.textContent = info.stat;
      descEl.textContent = info.text;
      chipsEl.innerHTML = info.chips.map(c => `<span class="as-mini-tag ${c.cls}">${c.txt}</span>`).join('');
      explainerEl.classList.remove('swap');
      void explainerEl.offsetWidth;
      explainerEl.classList.add('swap');
    }
  }

  document.querySelectorAll('.as-job-pill').forEach(pill => pill.addEventListener('click', () => focusJob(pill.dataset.job)));
  document.querySelectorAll('.as-slab-layer').forEach(layer => {
    layer.addEventListener('click', e => {
      if (dragMoved) return;
      e.stopPropagation();
      focusJob(layer.dataset.layer);
    });
  });

  if (viewport3d && slabRig) {
    viewport3d.addEventListener('pointerdown', e => {
      isDragging = true; dragMoved = false;
      dragStartX = e.clientX; dragStartY = e.clientY;
      slabRig.classList.add('dragging');
      viewport3d.setPointerCapture(e.pointerId);
    });
    viewport3d.addEventListener('pointermove', e => {
      if (!isDragging) return;
      const dx = e.clientX - dragStartX, dy = e.clientY - dragStartY;
      if (Math.abs(dx) > 4 || Math.abs(dy) > 4) dragMoved = true;
      orbitZ = Math.max(-75, Math.min(45, orbitZ - dx * 0.35));
      orbitX = Math.max(22, Math.min(78, orbitX + dy * 0.30));
      dragStartX = e.clientX; dragStartY = e.clientY;
      applySlabTransform();
    });
    const endDrag = () => {
      isDragging = false;
      slabRig.classList.remove('dragging');
      setTimeout(() => { dragMoved = false; }, 20);
    };
    viewport3d.addEventListener('pointerup', endDrag);
    viewport3d.addEventListener('pointercancel', endDrag);
  }

  toggleExplodeBtn?.addEventListener('click', () => {
    isExploded = !isExploded;
    slabRig.classList.toggle('exploded', isExploded);
    toggleExplodeBtn.textContent = isExploded ? 'Assemble Bar' : 'Explode 3D';
  });

  toggleSpinBtn?.addEventListener('click', () => {
    autoSpin = !autoSpin;
    toggleSpinBtn.textContent = autoSpin ? 'Pause Spin' : 'Play Spin';
  });

  resetOrbitBtn?.addEventListener('click', () => {
    activeJob = null;
    slabRig.classList.remove('has-focus');
    document.querySelectorAll('.as-slab-layer').forEach(l => l.classList.remove('is-active'));
    document.querySelectorAll('.as-job-pill').forEach(p => p.classList.remove('active'));
    orbitX = 56; orbitZ = -28;
    applySlabTransform();
  });

  /* 3. Animated 3-Mode Interactive Landscape Map */
  function renderLandscapeMap() {
    const canvas = document.getElementById('asMapCanvas');
    const tooltip = document.getElementById('asMapTooltip');
    const modeCfg = MAP_MODES[activeMapMode];
    if (!canvas || !tooltip || !modeCfg) return;

    document.getElementById('asAxisX').textContent = modeCfg.xLabel;
    document.getElementById('asAxisY').textContent = modeCfg.yLabel;
    const zone = document.getElementById('asTargetZone');
    if (zone) {
      zone.style.right = modeCfg.zone.right;
      zone.style.top = modeCfg.zone.top;
      zone.style.width = modeCfg.zone.width;
      zone.style.height = modeCfg.zone.height;
      zone.innerHTML = `<span>${modeCfg.zone.text}</span>`;
    }

    SWEETENERS.forEach(s => {
      let orb = canvas.querySelector(`.as-map-orb[data-orb="${s.id}"]`);
      const risk = isMonsoon ? s.riskMonsoon : s.riskIdeal;
      const isCrit = risk.level === 'vhigh';
      const dimmed = activeGoal !== 'none' && s.roles[activeGoal] === 'none';
      const pos = modeCfg.coords[s.id];

      if (!orb) {
        orb = document.createElement('button');
        orb.type = 'button';
        orb.dataset.orb = s.id;
        orb.setAttribute('aria-label', `Inspect ${s.name}`);
        const shortName = s.name.replace(' Sugar', '').replace('Chicory ', '');
        orb.innerHTML = `<span class="as-orb-label">${shortName}</span>`;

        orb.addEventListener('mouseenter', () => {
          const r = isMonsoon ? s.riskMonsoon : s.riskIdeal;
          const p = MAP_MODES[activeMapMode].coords[s.id];
          tooltip.innerHTML = `
            <strong>${s.name}</strong>
            <div class="meta">${s.sweetness} &middot; ${s.gi} &middot; ${r.label} RH</div>
            <p>${s.tagLine}</p>
          `;
          tooltip.style.left = `${Math.max(2, Math.min(62, p.x - 10))}%`;
          tooltip.style.bottom = `${Math.min(72, p.y + 8)}%`;
          tooltip.classList.add('visible');
        });
        orb.addEventListener('mouseleave', () => tooltip.classList.remove('visible'));
        orb.addEventListener('click', () => openDrawer(s.id));
        canvas.appendChild(orb);
      }

      orb.className = `as-map-orb ${s.metrics.bulk ? 'bulk' : 'trace'} ${s.fssaiType} ${isCrit ? 'vhigh-risk' : ''} ${dimmed ? 'dimmed' : ''}`;
      orb.style.left = `${pos.x}%`;
      orb.style.bottom = `${pos.y}%`;
    });
  }

  /* 4. Web Audio Snap Synthesizer */
  let audioCtx = null;
  function playSnapSound(type) {
    try {
      if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
      if (audioCtx.state === 'suspended') audioCtx.resume();
      const now = audioCtx.currentTime;
      const duration = type === 'crisp' ? 0.068 : type === 'firm' ? 0.088 : 0.115;
      const bufferSize = Math.floor(audioCtx.sampleRate * duration);
      const buffer = audioCtx.createBuffer(1, bufferSize, audioCtx.sampleRate);
      const data = buffer.getChannelData(0);
      for (let i = 0; i < bufferSize; i++) {
        const decay = Math.pow(1 - i / bufferSize, type === 'crisp' ? 3.5 : type === 'firm' ? 2.4 : 1.6);
        data[i] = (Math.random() * 2 - 1) * decay;
      }
      const noise = audioCtx.createBufferSource();
      noise.buffer = buffer;
      const filter = audioCtx.createBiquadFilter();
      filter.type = 'bandpass';
      filter.frequency.value = type === 'crisp' ? 2450 : type === 'firm' ? 1480 : 620;
      filter.Q.value = type === 'crisp' ? 1.4 : 0.9;
      const gain = audioCtx.createGain();
      gain.gain.setValueAtTime(type === 'crisp' ? 0.68 : type === 'firm' ? 0.52 : 0.40, now);
      gain.gain.exponentialRampToValueAtTime(0.001, now + duration);
      noise.connect(filter); filter.connect(gain); gain.connect(audioCtx.destination);
      noise.start(now);
    } catch (e) {}
  }

  /* 5. Render Airy 3D Cards or Compare Table */
  function attach3DTilt(cardScene) {
    const inner = cardScene.querySelector('.as-card-3d');
    if (!inner || window.matchMedia('(pointer: coarse)').matches) return;

    cardScene.addEventListener('pointermove', e => {
      if (inner.classList.contains('flipped')) return;
      const rect = cardScene.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width;
      const y = (e.clientY - rect.top) / rect.height;
      const rx = (0.5 - y) * 10;
      const ry = (x - 0.5) * 11;
      inner.classList.add('tilting');
      inner.style.transform = `rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) translateZ(8px)`;
      inner.style.setProperty('--gx', `${(x * 100).toFixed(1)}%`);
      inner.style.setProperty('--gy', `${(y * 100).toFixed(1)}%`);
    });
    cardScene.addEventListener('pointerleave', () => {
      inner.classList.remove('tilting');
      if (!inner.classList.contains('flipped')) inner.style.transform = '';
    });
  }

  function renderList() {
    const root = document.getElementById('listRoot');
    if (!root) return;
    root.innerHTML = '';

    const bpEl = document.getElementById('asGoalBlueprint');
    if (bpEl) {
      if (activeGoal !== 'none' && GOAL_EQUATIONS[activeGoal]) {
        bpEl.innerHTML = GOAL_EQUATIONS[activeGoal].map(part =>
          part.sep ? `<span class="as-eq-plus">${part.sep}</span>` : `<span class="as-eq-pill ${part.cls}">${part.txt}</span>`
        ).join('');
        bpEl.classList.add('visible');
      } else {
        bpEl.classList.remove('visible');
      }
    }

    const groupsToRender = activeGroup === 'all' ? GROUPS : GROUPS.filter(g => g.id === activeGroup);

    if (viewMode === 'table') {
      const items = groupsToRender.flatMap(g => SWEETENERS.filter(s => s.group === g.id));
      const wrap = document.createElement('div');
      wrap.className = 'as-table-wrap';
      wrap.innerHTML = `
        <table class="as-compare-table">
          <thead>
            <tr>
              <th>Sweetener</th><th>FSSAI</th><th>Sweet</th><th>GI / kcal</th><th>Snap</th><th>${isMonsoon ? '85% RH' : 'Humidity'}</th><th>Mix</th>
            </tr>
          </thead>
          <tbody>
            ${items.map(s => {
              const risk = isMonsoon ? s.riskMonsoon : s.riskIdeal;
              const inMix = mixSlots.includes(s.id);
              return `
                <tr data-id="${s.id}">
                  <td><strong>${s.name}</strong><span style="font-size:11px;color:var(--as-muted);">${s.tagLine}</span></td>
                  <td><span class="as-fssai-pill ${s.fssaiType}"><span class="as-dot"></span>${s.fssaiTag}</span></td>
                  <td style="font-family:var(--as-mono);font-size:12px;">${s.sweetness}</td>
                  <td style="font-family:var(--as-mono);font-size:11.5px;">${s.gi}<br><span style="color:var(--as-muted);">${s.calories}</span></td>
                  <td style="font-family:var(--as-mono);font-weight:600;color:var(--as-forest);">${s.metrics.bulk ? `${s.snapScore}` : 'Trace'}</td>
                  <td><span class="as-risk-text-${risk.level}">${risk.label}</span></td>
                  <td><button type="button" class="as-btn-ghost ${inMix ? 'in-mix' : ''}" data-blend="${s.id}">${inMix ? '&#10003;' : '+'}</button></td>
                </tr>`;
            }).join('')}
          </tbody>
        </table>`;
      root.appendChild(wrap);
      wrap.querySelectorAll('tbody tr').forEach(tr => tr.addEventListener('click', e => {
        if (e.target.closest('[data-blend]')) return;
        openDrawer(tr.dataset.id);
      }));
      wrap.querySelectorAll('[data-blend]').forEach(btn => btn.addEventListener('click', e => {
        e.stopPropagation(); toggleMix(btn.dataset.blend);
      }));
      return;
    }

    let delayIdx = 0;
    groupsToRender.forEach(group => {
      if (activeGroup === 'all') {
        const sub = document.createElement('div');
        sub.className = 'as-group-subhead';
        sub.textContent = group.label;
        root.appendChild(sub);
      }

      const grid = document.createElement('div');
      grid.className = 'as-cards-grid';

      SWEETENERS.filter(s => s.group === group.id).forEach(s => {
        const risk = isMonsoon ? s.riskMonsoon : s.riskIdeal;
        const inMix = mixSlots.includes(s.id);
        const isFlipped = flippedIds.has(s.id);

        let roleCls = '', roleBadge = '';
        if (activeGoal !== 'none') {
          const r = s.roles[activeGoal];
          if (r === 'primary') { roleCls = 'role-primary'; roleBadge = '<span class="as-role-tag as-role-tag-primary">Primary</span>'; }
          else if (r === 'co') { roleCls = 'role-co'; roleBadge = '<span class="as-role-tag as-role-tag-co">Co-Blend</span>'; }
          else roleCls = 'role-dim';
        }

        const scene = document.createElement('div');
        scene.className = `as-card-scene ${roleCls}`;
        scene.style.animationDelay = `${Math.min(delayIdx * 55, 360)}ms`;
        delayIdx++;

        scene.innerHTML = `
          <div class="as-card-3d ${isFlipped ? 'flipped' : ''}" data-card="${s.id}">
            <!-- FRONT FACE (ULTRA-SCANNABLE, ZERO CLUTTER) -->
            <div class="as-card-face as-card-front ${risk.level === 'vhigh' ? 'is-critical' : ''}" data-open="${s.id}">
              <div class="as-card-glare"></div>

              <div class="as-card-top">
                <div>
                  <h3 class="as-sw-name">${s.name}</h3>
                  <div class="as-sw-sub">${s.sub}</div>
                </div>
                <div class="as-badge-stack">
                  <span class="as-fssai-pill ${s.fssaiType}"><span class="as-dot"></span>${s.fssaiTag}</span>
                  ${roleBadge}
                </div>
              </div>

              <div class="as-tagline-pill">${s.tagLine}</div>

              <div class="as-mini-stats">
                <div class="as-mini-stat"><span>Sweet</span><strong>${s.sweetness}</strong></div>
                <div class="as-mini-stat"><span>GI</span><strong>${s.gi.replace('GI ', '')}</strong></div>
                <div class="as-mini-stat"><span>Energy</span><strong>${s.calories}</strong></div>
              </div>

              <div class="as-tri-bars">
                <div>
                  <div class="as-bar-head"><span>Snap</span><span>${s.metrics.bulk ? s.snapScore : '—'}</span></div>
                  <div class="as-bar-track"><div class="as-bar-fill snap" style="width:${s.metrics.bulk ? s.snapScore : 4}%"></div></div>
                </div>
                <div>
                  <div class="as-bar-head"><span>Clean</span><span>${s.metrics.clean}</span></div>
                  <div class="as-bar-track"><div class="as-bar-fill clean" style="width:${s.metrics.clean}%"></div></div>
                </div>
                <div>
                  <div class="as-bar-head"><span>RH Risk</span><span class="as-risk-text-${risk.level}">${risk.label}</span></div>
                  <div class="as-bar-track"><div class="as-bar-fill ${risk.level}" style="width:${risk.pct}%"></div></div>
                </div>
              </div>

              <div class="as-card-footer">
                <div class="as-btn-group-left">
                  <button type="button" class="as-btn-ghost" data-flip="${s.id}">Flip 3D &#8635;</button>
                  <button type="button" class="as-btn-ghost ${inMix ? 'in-mix' : ''}" data-blend="${s.id}">${inMix ? '&#10003; Mixed' : '+ Mix'}</button>
                </div>
                <button type="button" class="as-open-cue" data-open="${s.id}">Open Lab &rarr;</button>
              </div>
            </div>

            <!-- BACK FACE (180° 3D FLIP) -->
            <div class="as-card-face as-card-back">
              <div class="as-back-kicker">${s.name} &middot; Quick Truth</div>

              <div class="as-back-block as-back-myth">
                <p><strong style="color:#F5CE87;">&#10007; Myth:</strong> ${s.myth}</p>
                <p style="margin-top:5px;"><strong style="color:#8CE8B5;">&#10003; Fact:</strong> ${s.reality}</p>
              </div>

              <div class="as-back-block" style="display:flex;align-items:baseline;justify-content:space-between;gap:10px;">
                <span class="as-back-kicker" style="margin:0;">Sweet Spot</span>
                <strong style="font-family:var(--as-serif);font-size:20px;color:#F0D98A;">${s.sweetSpotPct}</strong>
              </div>

              <p class="as-back-quote">“${s.voiceNote}”</p>

              <div class="as-card-footer">
                <button type="button" class="as-btn-ghost" data-flip="${s.id}">&#8634; Front</button>
                <button type="button" class="as-open-cue" data-open="${s.id}">Full 3D Lab &rarr;</button>
              </div>
            </div>
          </div>`;

        grid.appendChild(scene);
        attach3DTilt(scene);
      });

      root.appendChild(grid);
    });

    root.querySelectorAll('[data-flip]').forEach(btn => btn.addEventListener('click', e => {
      e.stopPropagation();
      const id = btn.dataset.flip;
      const inner = root.querySelector(`.as-card-3d[data-card="${id}"]`);
      if (flippedIds.has(id)) { flippedIds.delete(id); inner?.classList.remove('flipped'); }
      else { flippedIds.add(id); inner?.classList.add('flipped'); if (inner) inner.style.transform = ''; }
    }));
    root.querySelectorAll('[data-blend]').forEach(btn => btn.addEventListener('click', e => {
      e.stopPropagation(); toggleMix(btn.dataset.blend);
    }));
    root.querySelectorAll('[data-open]').forEach(el => el.addEventListener('click', e => {
      if (e.target.closest('[data-flip]') || e.target.closest('[data-blend]')) return;
      openDrawer(el.dataset.open);
    }));
  }

  /* 6. 3D Hinged Slide-Over Drawer */
  function updateTabUnderline() {
    const activeBtn = document.querySelector('.as-d-tab.active');
    const bar = document.getElementById('asTabUnderline');
    if (activeBtn && bar) { bar.style.left = `${activeBtn.offsetLeft}px`; bar.style.width = `${activeBtn.offsetWidth}px`; }
  }

  function openDrawer(id, animClass = 'tab-flip') {
    currentDrawerId = id;
    mythFlipped = false;
    renderDrawer(animClass);
    pageEl.classList.add('drawer-open');
    document.getElementById('drawerBackdrop').classList.add('open');
    document.getElementById('drawer').classList.add('open');
    document.getElementById('drawer').setAttribute('aria-hidden', 'false');
    requestAnimationFrame(updateTabUnderline);
  }

  function closeDrawer() {
    pageEl.classList.remove('drawer-open');
    document.getElementById('drawerBackdrop').classList.remove('open');
    document.getElementById('drawer').classList.remove('open');
    document.getElementById('drawer').setAttribute('aria-hidden', 'true');
  }

  function wireCurveScrubber(svgEl, activePathEl, sucrosePathEl, readoutEl, swName) {
    if (!svgEl || !activePathEl || !sucrosePathEl || !readoutEl) return;
    const lenA = activePathEl.getTotalLength(), lenS = sucrosePathEl.getTotalLength();
    const markerGroup = svgEl.querySelector('#scrubMarker'), lineEl = svgEl.querySelector('#scrubLine');
    const dotA = svgEl.querySelector('#scrubDotA'), dotS = svgEl.querySelector('#scrubDotS');

    function setScrubAt(clientX) {
      const rect = svgEl.getBoundingClientRect();
      const ratio = Math.max(0, Math.min(1, (clientX - rect.left) / rect.width));
      const sec = (ratio * 15).toFixed(1);
      const ptA = activePathEl.getPointAtLength(ratio * lenA);
      const ptS = sucrosePathEl.getPointAtLength(ratio * lenS);
      const intA = Math.max(0, Math.min(100, Math.round(((96 - ptA.y) / 76) * 100)));
      const intS = Math.max(0, Math.min(100, Math.round(((96 - ptS.y) / 76) * 100)));
      markerGroup.style.opacity = '1';
      lineEl.setAttribute('x1', ptA.x); lineEl.setAttribute('x2', ptA.x);
      dotA.setAttribute('cx', ptA.x); dotA.setAttribute('cy', ptA.y);
      dotS.setAttribute('cx', ptS.x); dotS.setAttribute('cy', ptS.y);
      readoutEl.innerHTML = `<span><strong>${sec}s</strong></span><span>${swName}: <strong>${intA}%</strong> &middot; Sugar: <strong>${intS}%</strong></span>`;
    }
    svgEl.addEventListener('pointermove', e => setScrubAt(e.clientX));
    svgEl.addEventListener('pointerdown', e => setScrubAt(e.clientX));
  }

  function spawnShards(chamber) {
    for (let i = 0; i < 14; i++) {
      const shard = document.createElement('span');
      shard.className = 'as-shard';
      const angle = (Math.PI * 2 * i) / 14 + (Math.random() - 0.5) * 0.4;
      const dist = 42 + Math.random() * 68;
      shard.style.setProperty('--dx', `${(Math.cos(angle) * dist).toFixed(0)}px`);
      shard.style.setProperty('--dy', `${(Math.sin(angle) * dist - 14).toFixed(0)}px`);
      shard.style.setProperty('--rot', `${(Math.random() * 340 - 170).toFixed(0)}deg`);
      shard.style.background = i % 3 === 0 ? '#E7CB8B' : i % 3 === 1 ? '#5B3521' : '#31190D';
      chamber.appendChild(shard);
      setTimeout(() => shard.remove(), 800);
    }
  }

  function renderFpBar(label, val, cls) {
    return `
      <div class="as-fp-card">
        <div class="as-bar-head"><span>${label}</span><strong>${val}/100</strong></div>
        <div class="as-bar-track"><div class="as-bar-fill ${cls}" style="width:${val}%"></div></div>
      </div>`;
  }

  function renderDrawer(animClass = 'tab-flip') {
    const idx = SWEETENERS.findIndex(x => x.id === currentDrawerId);
    const s = SWEETENERS[idx];
    if (!s) return;

    document.getElementById('dIndex').textContent = `${idx + 1} / ${SWEETENERS.length}`;
    document.getElementById('dTitle').textContent = s.name;
    document.getElementById('dSub').textContent = s.sub;

    const pill = document.getElementById('dFssaiPill');
    pill.className = `as-fssai-pill ${s.fssaiType}`;
    pill.innerHTML = `<span class="as-dot"></span>${s.fssaiTag}`;

    const dMixBtn = document.getElementById('dMixBtn');
    const inMix = mixSlots.includes(s.id);
    dMixBtn.className = `as-btn-ghost ${inMix ? 'in-mix' : ''}`;
    dMixBtn.innerHTML = inMix ? '&#10003; Mixed' : '+ Mix';

    document.querySelectorAll('.as-d-tab').forEach(b => b.classList.toggle('active', b.dataset.tab === currentTab));
    updateTabUnderline();

    const body = document.getElementById('drawerBody');
    body.className = 'as-drawer-body';
    void body.offsetWidth;
    if (animClass) body.classList.add(animClass);

    if (currentTab === 'basics') {
      const m = s.metrics;
      body.innerHTML = `
        <div class="as-stat-grid-3">
          <div class="as-stat-card"><div class="as-stat-card-label">Sweetness</div><div class="as-stat-card-val">${s.sweetness}</div></div>
          <div class="as-stat-card"><div class="as-stat-card-label">Glycemic</div><div class="as-stat-card-val">${s.gi}</div></div>
          <div class="as-stat-card"><div class="as-stat-card-label">Energy</div><div class="as-stat-card-val">${s.calories}</div></div>
        </div>

        <div class="as-fp-grid">
          ${renderFpBar('Bar Snap', m.bulk ? m.snap : 0, 'snap')}
          ${renderFpBar('Clean Palate', m.clean, 'clean')}
          ${renderFpBar('Heat Safe', m.heat, 'mod')}
          ${renderFpBar('Monsoon Safe', m.monsoon, m.monsoon < 45 ? 'vhigh' : 'low')}
        </div>

        <div class="as-section-block">
          <h5>At a Glance</h5>
          <p>${s.origin}</p>
        </div>

        <div class="as-fssai-card ${s.fssaiType === 'ban' ? 'restricted' : ''}">
          <h5>FSSAI (India)</h5>
          <p><strong>${s.fssaiShort}</strong></p>
          <details class="as-legal-details">
            <summary>Legal reference &#9662;</summary>
            <p>${s.fssaiDetail}</p>
          </details>
        </div>`;
    } else if (currentTab === 'matrix') {
      const specimenHtml = s.snapType === 'nobulk'
        ? `
          <div class="as-snap-chamber">
            <div class="as-hollow-cube">
              <span class="as-trace-mote" style="left:22%;top:55%;"></span>
              <span class="as-trace-mote" style="left:65%;top:32%;animation-delay:-0.9s;"></span>
              <span class="as-trace-mote" style="left:44%;top:70%;animation-delay:-1.7s;"></span>
              <span>Zero Bulk</span>
              <span style="opacity:0.65;font-size:8px;margin-top:2px;">&lt;0.25% Trace</span>
            </div>
            <div class="as-snap-meta-row"><p>${s.snapText}</p></div>
          </div>`
        : `
          <div class="as-snap-chamber" id="snapChamber">
            <div class="as-snap-rig" id="snapRig" title="Tap to snap in 3D">
              <div class="as-bar-half as-half-left">
                <div class="as-half-face as-half-top">
                  <div class="as-bar-pip"></div><div class="as-bar-pip"></div>
                  <div class="as-bar-pip"></div><div class="as-bar-pip"></div>
                </div>
                <div class="as-half-face as-half-front"></div>
                <div class="as-half-face as-half-inner"></div>
              </div>
              <div class="as-bar-half as-half-right">
                <div class="as-half-face as-half-top">
                  <div class="as-bar-pip"></div><div class="as-bar-pip"></div>
                  <div class="as-bar-pip"></div><div class="as-bar-pip"></div>
                </div>
                <div class="as-half-face as-half-front"></div>
                <div class="as-half-face as-half-inner"></div>
              </div>
            </div>
            <div class="as-snap-meta-row">
              <p><strong style="color:#F0D98A;">Snap ${s.snapScore}/100</strong> &mdash; ${s.snapText}</p>
              <button type="button" class="as-btn-mini" id="btnSnap">Snap Bar &#128266;</button>
            </div>
          </div>`;

      body.innerHTML = `
        <div class="as-lab-panel">${specimenHtml}</div>

        <div class="as-lab-panel">
          <div class="as-lab-panel-head">
            <span class="as-lab-panel-title">0s–15s Sweetness Curve</span>
            <button type="button" class="as-btn-mini dark" id="btnReplayCurve">Replay</button>
          </div>
          <div class="as-curve-wrap">
            <svg class="as-curve-svg" id="curveSvg" viewBox="0 0 360 114">
              <line x1="10" y1="96" x2="345" y2="96" stroke="rgba(18,34,23,0.16)" stroke-width="1"/>
              <path id="sucroseCurve" d="${SUCROSE_CURVE}" fill="none" stroke="rgba(18,34,23,0.32)" stroke-width="1.6" stroke-dasharray="4 4"/>
              <path id="activeCurve" d="${s.curvePath}" fill="none" stroke="#B8860B" stroke-width="2.8" stroke-linecap="round" style="stroke-dasharray:420;stroke-dashoffset:0;"/>
              <g id="scrubMarker" style="opacity:0;transition:opacity 0.15s;">
                <line id="scrubLine" x1="10" y1="14" x2="10" y2="96" stroke="rgba(184,134,11,0.45)" stroke-dasharray="2 2"/>
                <circle id="scrubDotS" cx="10" cy="92" r="4" fill="#112217"/>
                <circle id="scrubDotA" cx="10" cy="92" r="5" fill="#D4AF37" stroke="#112217" stroke-width="1.5"/>
              </g>
              <text x="12" y="109" fill="#5C6F63" font-size="9" font-family="IBM Plex Mono">0s</text>
              <text x="165" y="109" fill="#5C6F63" font-size="9" font-family="IBM Plex Mono">7s</text>
              <text x="325" y="109" fill="#5C6F63" font-size="9" font-family="IBM Plex Mono">15s</text>
            </svg>
          </div>
          <div class="as-curve-readout" id="curveReadout">
            <span>Hover/drag to scrub</span><span>${s.curveNote}</span>
          </div>
        </div>

        <div class="as-matrix-2x2">
          <div class="as-matrix-cell"><h6>Melt</h6><p>${s.matrix.mouthfeel}</p></div>
          <div class="as-matrix-cell"><h6>Snap</h6><p>${s.matrix.snap}</p></div>
          <div class="as-matrix-cell"><h6>Heat</h6><p>${s.matrix.heat}</p></div>
          <div class="as-matrix-cell"><h6>Humidity</h6><p>${s.matrix.climate}</p></div>
        </div>`;

      if (s.snapType !== 'nobulk') {
        const rig = document.getElementById('snapRig');
        const btn = document.getElementById('btnSnap');
        const chamber = document.getElementById('snapChamber');
        let isSnapped = false;
        const doSnapToggle = () => {
          if (isSnapped) {
            isSnapped = false;
            rig.classList.remove('snapped', 'bending');
            btn.innerHTML = 'Snap Bar &#128266;';
            return;
          }
          rig.classList.add('bending');
          setTimeout(() => {
            rig.classList.remove('bending');
            rig.classList.add('snapped');
            isSnapped = true;
            playSnapSound(s.snapType);
            spawnShards(chamber);
            btn.innerHTML = 'Re-fuse &#8634;';
          }, 180);
        };
        rig?.addEventListener('click', doSnapToggle);
        btn?.addEventListener('click', doSnapToggle);
      }

      wireCurveScrubber(document.getElementById('curveSvg'), document.getElementById('activeCurve'), document.getElementById('sucroseCurve'), document.getElementById('curveReadout'), s.name);
      document.getElementById('btnReplayCurve')?.addEventListener('click', () => {
        const path = document.getElementById('activeCurve');
        path.style.transition = 'none'; path.style.strokeDashoffset = '420';
        void path.getBoundingClientRect();
        path.style.transition = 'stroke-dashoffset 1.1s ease'; path.style.strokeDashoffset = '0';
      });
    } else {
      body.innerHTML = `
        <div class="as-mf-flip-scene">
          <div class="as-mf-flip-card ${mythFlipped ? 'is-fact' : ''}" id="mfFlipCard" role="button" tabindex="0" title="Tap to flip between Myth & Fact">
            <div class="as-mf-face as-mf-front">
              <div class="as-mf-badge"><span>&#10007; Common Myth</span><span>Tap to flip &#8635;</span></div>
              <p>“${s.myth}”</p>
            </div>
            <div class="as-mf-face as-mf-back">
              <div class="as-mf-badge"><span>&#10003; Lab Reality</span><span>Tap to flip &#8634;</span></div>
              <p>${s.reality}</p>
            </div>
          </div>
        </div>

        <div class="as-sweetspot-banner">
          <div>
            <div class="as-eyebrow" style="margin-bottom:2px;">Sweet Spot</div>
            <strong>${s.sweetSpotPct}</strong>
          </div>
          <span>${s.sweetSpotNote}</span>
        </div>

        <div class="as-section-block">
          <h5>Avoid</h5>
          <ul class="as-mistakes-list">${s.mistakes.map(m => `<li>${m}</li>`).join('')}</ul>
        </div>

        <div class="as-bench-quote">
          <div class="as-bench-quote-label">${s.voiceLabel}</div>
          <p>“${s.voiceNote}”</p>
        </div>`;

      const mfCard = document.getElementById('mfFlipCard');
      const flipMf = () => { mythFlipped = !mythFlipped; mfCard.classList.toggle('is-fact', mythFlipped); };
      mfCard?.addEventListener('click', flipMf);
      mfCard?.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); flipMf(); } });
    }
  }

  /* 7. Floating Bench Mixer & Synergy Lab */
  function toggleMix(id) {
    if (mixSlots.includes(id)) mixSlots = mixSlots.filter(x => x !== id);
    else { if (mixSlots.length >= 2) mixSlots.shift(); mixSlots.push(id); }
    mixRatio = 60;
    renderMixerPill(); renderList();
    if (currentDrawerId) renderDrawer('');
  }

  function renderMixerPill() {
    const pill = document.getElementById('mixerPill');
    const s1 = document.getElementById('slot1'), s2 = document.getElementById('slot2');
    const btnEval = document.getElementById('btnEval');
    pill.classList.toggle('visible', mixSlots.length > 0);
    btnEval.disabled = mixSlots.length < 2;

    if (mixSlots[0]) {
      const sw = SWEETENERS.find(x => x.id === mixSlots[0]);
      s1.className = 'as-mixer-slot';
      s1.innerHTML = `${sw.name.replace(' Sugar', '')} <span class="as-slot-x" data-rm="${sw.id}">&times;</span>`;
    } else { s1.className = 'as-mixer-slot empty'; s1.textContent = 'Pick 1'; }

    if (mixSlots[1]) {
      const sw = SWEETENERS.find(x => x.id === mixSlots[1]);
      s2.className = 'as-mixer-slot';
      s2.innerHTML = `${sw.name.replace(' Sugar', '')} <span class="as-slot-x" data-rm="${sw.id}">&times;</span>`;
    } else { s2.className = 'as-mixer-slot empty'; s2.textContent = 'Pick 2'; }

    pill.querySelectorAll('[data-rm]').forEach(x => x.addEventListener('click', () => toggleMix(x.dataset.rm)));
  }

  function buildRingHtml(label, value, color) {
    const circ = 226.2;
    const offset = circ - (circ * Math.max(0, Math.min(100, value))) / 100;
    return `
      <div class="as-ring-card">
        <svg class="as-ring-svg" viewBox="0 0 88 88">
          <circle class="as-ring-bg" cx="44" cy="44" r="36"/>
          <circle class="as-ring-fg" cx="44" cy="44" r="36" style="stroke:${color};stroke-dashoffset:${offset.toFixed(1)};"/>
        </svg>
        <div class="as-ring-val">${value}</div>
        <div class="as-ring-lbl">${label}</div>
      </div>`;
  }

  function computeSynergy(a, b, ratioPct) {
    const ids = [a.id, b.id].sort().join('+');
    const w1 = ratioPct / 100, w2 = 1 - w1;
    let snap = 0, clean = 0, monsoon = 0, badge = 'Balanced Blend', verdict = '', flag = '';

    if (!a.metrics.bulk && !b.metrics.bulk) {
      snap = 0; clean = 78; monsoon = 95; badge = 'Needs Bulk Base';
      verdict = 'Two trace extracts alone cannot form a bar — add a bulking sweetener.';
      flag = 'Zero-bulk warning: cannot mould solid chocolate.';
    } else if (a.metrics.bulk && b.metrics.bulk) {
      snap = Math.round(a.metrics.snap * w1 + b.metrics.snap * w2);
      clean = Math.round(a.metrics.clean * w1 + b.metrics.clean * w2);
      monsoon = Math.round(a.metrics.monsoon * w1 + b.metrics.monsoon * w2);
      if (isMonsoon) monsoon = Math.max(12, monsoon - 14);
      if (ids === 'allulose+erythritol') { badge = 'Smart Balance'; verdict = 'Erythritol adds snap; Allulose cuts cooling.'; }
      else if (ids === 'erythritol+inulin') { badge = 'EU Classic Dark'; verdict = 'Crisp + fibre-rich. Watch viscosity & ≥10% polyol rule.'; }
      else if (ids === 'jaggery+khandsari' || ids === 'coconut+khandsari') { badge = 'Craft Heritage'; verdict = 'Khandsari locks snap while palm/coconut adds warmth.'; }
      else verdict = `${ratioPct}% ${a.name} + ${100 - ratioPct}% ${b.name} — trial 1 kg before scaling.`;
    } else {
      const bulk = a.metrics.bulk ? a : b, trace = a.metrics.bulk ? b : a;
      snap = bulk.metrics.snap; clean = Math.round(bulk.metrics.clean * 0.65 + trace.metrics.clean * 0.35);
      monsoon = bulk.metrics.monsoon; if (isMonsoon) monsoon = Math.max(12, monsoon - 14);
      if (ids === 'allulose+monkfruit') { snap = 65; clean = 96; monsoon = isMonsoon ? 20 : 30; badge = 'Gold Standard Milk'; verdict = 'Silky melt, zero chill. Keep <45°C & foil-seal.'; }
      else { badge = 'Bulk + Boost'; verdict = `${bulk.name} builds structure; <0.25% ${trace.name} closes the gap.`; }
    }

    if (a.id === 'stevia' || b.id === 'stevia') {
      flag = 'FSSAI Alert: INS 960 is NOT permitted in standard Indian chocolate (FCS 5.1.3 / 5.1.4).';
    }
    return { snap, clean, monsoon, badge, verdict, flag };
  }

  function evaluateBlend() {
    if (mixSlots.length < 2) return;
    const a = SWEETENERS.find(x => x.id === mixSlots[0]);
    const b = SWEETENERS.find(x => x.id === mixSlots[1]);
    const bothBulk = a.metrics.bulk && b.metrics.bulk;
    document.getElementById('mTitle').textContent = `${a.name} + ${b.name}`;

    const renderBody = () => {
      const res = computeSynergy(a, b, mixRatio);
      const monColor = res.monsoon < 45 ? '#A62C24' : '#15663A';
      document.getElementById('mBody').innerHTML = `
        <div style="margin-bottom:14px;"><span class="as-eq-pill gold">${res.badge}</span></div>
        ${bothBulk ? `
          <div class="as-ratio-box">
            <div class="as-ratio-labels"><span>${a.name}: <strong>${mixRatio}%</strong></span><span>${b.name}: <strong>${100 - mixRatio}%</strong></span></div>
            <input type="range" class="as-ratio-slider" id="asRatioSlider" min="10" max="90" step="5" value="${mixRatio}" />
          </div>` : ''}
        <div class="as-rings-grid">
          ${buildRingHtml('Snap', res.snap, '#B8860B')}
          ${buildRingHtml('Clean', res.clean, '#235436')}
          ${buildRingHtml(isMonsoon ? '85% RH' : 'Humidity', res.monsoon, monColor)}
        </div>
        <p style="font-size:14px;color:var(--as-forest);font-weight:500;margin:0;">${res.verdict}</p>
        ${res.flag ? `<div class="as-modal-flag">${res.flag}</div>` : ''}`;
      document.getElementById('asRatioSlider')?.addEventListener('input', e => { mixRatio = Number(e.target.value); renderBody(); });
    };
    renderBody();
    document.getElementById('mixerModal').classList.add('open');
  }

  /* 8. Event Wiring */
  document.querySelectorAll('#asMapModeSwitch .as-switch-btn').forEach(btn => btn.addEventListener('click', () => {
    activeMapMode = btn.dataset.map;
    document.querySelectorAll('#asMapModeSwitch .as-switch-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    renderLandscapeMap();
  }));

  document.querySelectorAll('#categoryTabs .as-cat-tab').forEach(tab => tab.addEventListener('click', () => {
    activeGroup = tab.dataset.group;
    document.querySelectorAll('#categoryTabs .as-cat-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    renderList();
  }));

  document.querySelectorAll('#asGoalStrip .as-goal-chip').forEach(chip => chip.addEventListener('click', () => {
    activeGoal = chip.dataset.goal;
    document.querySelectorAll('#asGoalStrip .as-goal-chip').forEach(c => c.classList.remove('active'));
    chip.classList.add('active');
    renderLandscapeMap(); renderList();
  }));

  document.getElementById('btnIdeal')?.addEventListener('click', () => {
    isMonsoon = false; pageEl.classList.remove('monsoon-mode');
    document.getElementById('btnIdeal').classList.add('active');
    document.getElementById('btnMonsoon').classList.remove('active-monsoon');
    renderLandscapeMap(); renderList();
  });

  document.getElementById('btnMonsoon')?.addEventListener('click', () => {
    isMonsoon = true; pageEl.classList.add('monsoon-mode');
    document.getElementById('btnMonsoon').classList.add('active-monsoon');
    document.getElementById('btnIdeal').classList.remove('active');
    renderLandscapeMap(); renderList();
  });

  document.getElementById('btnViewCards')?.addEventListener('click', () => {
    viewMode = 'cards'; document.getElementById('btnViewCards').classList.add('active');
    document.getElementById('btnViewTable').classList.remove('active'); renderList();
  });

  document.getElementById('btnViewTable')?.addEventListener('click', () => {
    viewMode = 'table'; document.getElementById('btnViewTable').classList.add('active');
    document.getElementById('btnViewCards').classList.remove('active'); renderList();
  });

  document.querySelectorAll('.as-d-tab').forEach(btn => btn.addEventListener('click', () => {
    currentTab = btn.dataset.tab; renderDrawer('tab-flip');
  }));
  document.getElementById('dMixBtn')?.addEventListener('click', () => { if (currentDrawerId) toggleMix(currentDrawerId); });
  document.getElementById('btnCloseDrawer')?.addEventListener('click', closeDrawer);
  document.getElementById('drawerBackdrop')?.addEventListener('click', closeDrawer);

  document.getElementById('btnPrev')?.addEventListener('click', () => {
    const idx = SWEETENERS.findIndex(x => x.id === currentDrawerId);
    currentDrawerId = SWEETENERS[(idx - 1 + SWEETENERS.length) % SWEETENERS.length].id;
    mythFlipped = false; renderDrawer('slide-prev');
  });
  document.getElementById('btnNext')?.addEventListener('click', () => {
    const idx = SWEETENERS.findIndex(x => x.id === currentDrawerId);
    currentDrawerId = SWEETENERS[(idx + 1) % SWEETENERS.length].id;
    mythFlipped = false; renderDrawer('slide-next');
  });

  document.getElementById('btnEval')?.addEventListener('click', evaluateBlend);
  document.getElementById('btnClearMix')?.addEventListener('click', () => {
    mixSlots = []; renderMixerPill(); renderList(); if (currentDrawerId) renderDrawer('');
  });
  document.getElementById('btnCloseMixer')?.addEventListener('click', () => document.getElementById('mixerModal').classList.remove('open'));
  document.getElementById('mixerModal')?.addEventListener('click', e => {
    if (e.target === e.currentTarget) e.currentTarget.classList.remove('open');
  });

  window.addEventListener('resize', updateTabUnderline);
  document.addEventListener('keydown', e => {
    const drawerOpen = document.getElementById('drawer')?.classList.contains('open');
    if (e.key === 'Escape') { closeDrawer(); document.getElementById('mixerModal').classList.remove('open'); }
    else if (drawerOpen && e.key === 'ArrowRight') document.getElementById('btnNext')?.click();
    else if (drawerOpen && e.key === 'ArrowLeft') document.getElementById('btnPrev')?.click();
  });

  renderLandscapeMap();
  renderList();
})();
