/* ==========================================================================
   RT CHOCOS — THE CHOCOLATE INGREDIENT CONSTELLATION
   Interactive radial knowledge system for 16 chocolate sweeteners across
   6 functional clusters, with Indian (FSSAI) regulatory notes, snap audio,
   scrubbable sweetness curves, processing guides, and synergy comparison.
   ========================================================================== */
(() => {
  const pageEl = document.getElementById('alt-sweeteners-page');
  if (!pageEl) return;

  const prefix = pageEl.dataset.pathPrefix || '';
  const IMG_BASE = `${prefix}assets/sweeteners/`;
  const CENTER = { x: 410, y: 320 };
  const SUCROSE_CURVE = 'M 10 92 Q 65 18, 145 24 T 340 82';

  /* =========================================================================
     CONSTELLATION GEOMETRY (viewBox 820 x 640 — zero overlaps, crisp margins)
     ========================================================================= */
  const CATEGORIES = [
    {
      id: 'traditional',
      label: 'Traditional & Unrefined',
      htmlLabel: 'Traditional<br>&amp; Unrefined',
      shortLabel: 'Traditional',
      orbShort: 'Traditional',
      sub: '',
      x: 410,
      y: 118,
      jointAngle: -90,
      leaves: [
        { id: 'khandsari', short: 'Khandsari', x: 476, y: 34, align: 'right' },
        { id: 'coconut', short: 'Coconut Sugar', x: 498, y: 72, align: 'right' },
        { id: 'jaggery', short: 'Palm Jaggery', x: 508, y: 112, align: 'right' },
        { id: 'date', short: 'Date Sugar', x: 496, y: 150, align: 'right' }
      ]
    },
    {
      id: 'bulk',
      label: 'Bulk Sweeteners',
      htmlLabel: 'Bulk<br>Sweeteners',
      shortLabel: 'Bulk',
      orbShort: 'Bulk',
      sub: '',
      x: 590,
      y: 224,
      jointAngle: -28,
      leaves: [
        { id: 'allulose', short: 'Allulose', x: 660, y: 162, align: 'right' },
        { id: 'erythritol', short: 'Erythritol', x: 678, y: 214, align: 'right' },
        { id: 'isomalt', short: 'Isomalt', x: 664, y: 266, align: 'right' }
      ]
    },
    {
      id: 'polyols',
      label: 'Polyols',
      htmlLabel: 'Polyols',
      shortLabel: 'Polyols',
      orbShort: 'Polyols',
      sub: '(Sugar Alcohols)',
      x: 590,
      y: 422,
      jointAngle: 28,
      leaves: [
        { id: 'xylitol', short: 'Xylitol', x: 664, y: 378, align: 'right' },
        { id: 'maltitol', short: 'Maltitol', x: 678, y: 426, align: 'right' },
        { id: 'sorbitol', short: 'Sorbitol', x: 658, y: 474, align: 'right' }
      ]
    },
    {
      id: 'functional',
      label: 'Functional & Speciality',
      htmlLabel: 'Functional<br>&amp; Speciality',
      shortLabel: 'Functional',
      orbShort: 'Functional',
      sub: '',
      x: 410,
      y: 526,
      jointAngle: 90,
      leaves: [
        { id: 'inulin', short: 'Inulin', x: 492, y: 500, align: 'right' },
        { id: 'fos', short: 'FOS', x: 496, y: 538, align: 'right' },
        { id: 'dextrin', short: 'Resistant Dextrin', x: 476, y: 578, align: 'right' }
      ]
    },
    {
      id: 'intense',
      label: 'High-Intensity',
      htmlLabel: 'High-<br>Intensity',
      shortLabel: 'High-Intensity',
      orbShort: 'Intense',
      sub: '',
      x: 230,
      y: 422,
      jointAngle: 152,
      leaves: [
        { id: 'monkfruit', short: 'Monk Fruit', x: 154, y: 378, align: 'left' },
        { id: 'stevia', short: 'Stevia', x: 142, y: 426, align: 'left' },
        { id: 'sucralose', short: 'Sucralose', x: 162, y: 474, align: 'left' }
      ]
    },
    {
      id: 'lowcal',
      label: 'Low / Zero-Calorie',
      htmlLabel: 'Low / Zero-<br>Calorie',
      shortLabel: 'Low / Zero-Cal',
      orbShort: 'Zero-Cal',
      sub: '',
      x: 230,
      y: 224,
      jointAngle: -152,
      leaves: [
        { id: 'allulose', short: 'Allulose', x: 160, y: 162, align: 'left' },
        { id: 'erythritol', short: 'Erythritol', x: 142, y: 214, align: 'left' },
        { id: 'monkfruit', short: 'Monk Fruit', x: 162, y: 266, align: 'left' }
      ]
    }
  ];

  /* =========================================================================
     DATA — 16 VERIFIED CHOCOLATE SWEETENERS (Single Source of Truth)
     ========================================================================= */
  const SWEETENERS = [
    {
      id: 'khandsari',
      primaryCat: 'traditional',
      kicker: 'Traditional & Unrefined',
      name: 'Khandsari Sugar',
      sub: 'Desi Khand  |  Unrefined Cane Sugar',
      img: 'hero-khandsari.jpg',
      fns: ['bulk-snap', 'fssai-ok', 'craft'],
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
      kicker: 'Traditional & Unrefined',
      name: 'Coconut Sugar',
      sub: 'Dehydrated Palm Blossom Sap',
      img: 'hero-coconut.jpg',
      fns: ['bulk-snap', 'fssai-ok', 'craft'],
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
      kicker: 'Traditional & Unrefined',
      name: 'Palm Jaggery',
      sub: 'Karupatti  |  Palmyra Palm Sap',
      img: 'hero-jaggery.jpg',
      fns: ['fssai-ok', 'craft'],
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
      kicker: 'Traditional & Unrefined',
      name: 'Date Sugar',
      sub: 'Whole Dehydrated Date Powder',
      img: 'hero-date.jpg',
      fns: ['fssai-ok', 'craft'],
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
      primaryCat: 'bulk',
      kicker: 'Bulk Sweeteners  ·  Low / Zero-Cal',
      name: 'Allulose',
      sub: 'D-Psicose  |  Rare Sugar',
      img: 'hero-bulk.jpg',
      fns: ['low-cal'],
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
      kicker: 'Bulk Sweeteners  ·  Low / Zero-Cal',
      name: 'Erythritol',
      sub: 'INS 968  |  Fermented Polyol',
      img: 'hero-bulk.jpg',
      fns: ['bulk-snap', 'low-cal', 'monsoon-safe', 'fssai-ok'],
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
      kicker: 'Bulk Sweeteners',
      name: 'Isomalt',
      sub: 'INS 953  |  Disaccharide Polyol',
      img: 'hero-bulk.jpg',
      fns: ['bulk-snap', 'monsoon-safe', 'fssai-ok'],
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
      kicker: 'Polyols  (Sugar Alcohols)',
      name: 'Xylitol',
      sub: 'INS 967  |  5-Carbon Polyol',
      img: 'hero-bulk.jpg',
      fns: ['bulk-snap', 'fssai-ok'],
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
      kicker: 'Polyols  (Sugar Alcohols)',
      name: 'Maltitol',
      sub: 'INS 965  |  Disaccharide Polyol',
      img: 'hero-bulk.jpg',
      fns: ['bulk-snap', 'monsoon-safe', 'fssai-ok'],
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
      kicker: 'Polyols  (Sugar Alcohols)',
      name: 'Sorbitol',
      sub: 'INS 420  |  6-Carbon Polyol / Humectant',
      img: 'hero-bulk.jpg',
      fns: ['fssai-ok'],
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
      kicker: 'Functional & Speciality',
      name: 'Chicory Inulin',
      sub: 'Prebiotic Dietary Fibre  |  DP Grade',
      img: 'hero-fibre.jpg',
      fns: ['low-cal', 'fssai-ok'],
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
      kicker: 'Functional & Speciality',
      name: 'FOS',
      sub: 'Fructo-oligosaccharides  |  Short-Chain Prebiotic',
      img: 'hero-fibre.jpg',
      fns: ['low-cal', 'fssai-ok'],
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
      kicker: 'Functional & Speciality',
      name: 'Resistant Dextrin',
      sub: 'Soluble Prebiotic Fibre  |  Low-Sweet Bulker',
      img: 'hero-fibre.jpg',
      fns: ['low-cal', 'monsoon-safe', 'fssai-ok'],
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
      kicker: 'High-Intensity  ·  Low / Zero-Cal',
      name: 'Monk Fruit Extract',
      sub: 'Luo Han Guo  |  Mogroside V',
      img: 'hero-intense.jpg',
      fns: ['low-cal', 'monsoon-safe', 'trace'],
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
      kicker: 'High-Intensity  ·  Global Ref. Only',
      name: 'Stevia',
      sub: 'INS 960  |  Reb A vs. Reb M',
      img: 'hero-intense.jpg',
      fns: ['low-cal', 'monsoon-safe', 'trace'],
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
      kicker: 'High-Intensity',
      name: 'Sucralose',
      sub: 'INS 955  |  Intense Sweetener',
      img: 'hero-intense.jpg',
      fns: ['low-cal', 'monsoon-safe', 'fssai-ok', 'trace'],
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

  const FUNCTION_LABELS = {
    all: 'Explore by Function',
    'bulk-snap': '1:1 Bulk & Snap',
    'low-cal': 'Low / Zero-Cal',
    'monsoon-safe': 'Monsoon-Safe',
    'fssai-ok': 'FSSAI Permitted',
    craft: 'Clean-Label Craft',
    trace: 'Trace Extracts'
  };

  /* Preload studio photos for zero-lag card switching */
  const uniqueImgs = [...new Set(SWEETENERS.map(s => s.img))];
  uniqueImgs.forEach(file => { const img = new Image(); img.src = IMG_BASE + file; });

  /* State */
  let activeId = 'khandsari';
  let activeCat = 'traditional';
  let expandedCat = 'traditional';
  let activeTab = 'glance';
  let activeFn = 'all';
  let isMonsoon = false;
  let mythView = 'myth';
  let cmpA = 'khandsari';
  let cmpB = 'allulose';
  let cmpRatio = 60;
  let audioCtx = null;

  /* Helper lookups */
  const getSw = (id) => SWEETENERS.find(s => s.id === id) || SWEETENERS[0];
  const getCat = (id) => CATEGORIES.find(c => c.id === id) || CATEGORIES[0];
  const matchesFn = (sw) => activeFn === 'all' || sw.fns.includes(activeFn);

  /* =========================================================================
     1. BUILD SVG CONSTELLATION & INTERACTIVE NODES
     ========================================================================= */
  const svgEl = document.getElementById('csSvg');
  const nodesLayer = document.getElementById('csNodesLayer');

  function svgElCreate(tag, attrs = {}) {
    const el = document.createElementNS('http://www.w3.org/2000/svg', tag);
    Object.entries(attrs).forEach(([k, v]) => el.setAttribute(k, v));
    return el;
  }

  function starPathSvg() {
    return `<svg class="cs-cat-star" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="M12 1.5c.3 5.2 2 7.3 7.5 10.5-5.5 3.2-7.2 5.3-7.5 10.5-.3-5.2-2-7.3-7.5-10.5 5.5-3.2 7.2-5.3 7.5-10.5Z"/>
      <path d="M12 5.2c1.1 3.6 2.8 5.3 6.2 6.8-3.4 1.5-5.1 3.2-6.2 6.8-1.1-3.6-2.8-5.3-6.2-6.8 3.4-1.5 5.1-3.2 6.2-6.8Z" opacity=".45" transform="rotate(45 12 12)"/>
    </svg>`;
  }

  function buildConstellation() {
    if (!svgEl || !nodesLayer) return;
    svgEl.innerHTML = '';
    nodesLayer.innerHTML = '';

    // Concentric orbital rings
    [122, 186, 224].forEach((r, idx) => {
      svgEl.appendChild(svgElCreate('circle', {
        cx: CENTER.x,
        cy: CENTER.y,
        r,
        class: idx === 1 ? 'cs-orbit-ring dashed' : 'cs-orbit-ring'
      }));
    });

    // Subtle golden sparkle dust dots matching reference concept
    const sparkles = [
      [286, 134, 2.2], [312, 178, 1.5], [204, 108, 1.4], [520, 146, 1.8], [556, 118, 1.2],
      [626, 314, 1.9], [608, 342, 1.3], [190, 312, 1.7], [206, 344, 1.3], [308, 496, 1.8],
      [272, 474, 1.2], [534, 488, 1.7], [558, 522, 1.3], [346, 62, 1.5], [448, 608, 1.5],
      [112, 290, 1.2], [708, 326, 1.4], [336, 232, 1.3], [486, 236, 1.3], [342, 412, 1.4],
      [482, 410, 1.2], [250, 294, 1.1], [568, 296, 1.1]
    ];
    sparkles.forEach(([x, y, r], i) => {
      const sp = svgElCreate('circle', { cx: x, cy: y, r, class: 'cs-sparkle' });
      sp.style.animationDelay = `${(-i * 0.45).toFixed(2)}s`;
      svgEl.appendChild(sp);
    });

    // Category branches, twigs, dots & HTML interactive orbs/leaf nodes
    CATEGORIES.forEach(cat => {
      // Radial branch from center medallion edge to category orb
      const rad = (cat.jointAngle * Math.PI) / 180;
      const sx = CENTER.x + Math.cos(rad) * 86;
      const sy = CENTER.y + Math.sin(rad) * 86;
      const midX = (sx + cat.x) / 2;
      const midY = (sy + cat.y) / 2;

      svgEl.appendChild(svgElCreate('line', {
        x1: sx, y1: sy, x2: cat.x, y2: cat.y,
        class: 'cs-branch-line',
        'data-branch-cat': cat.id
      }));

      // Golden junction node on mid-ring
      const jx = CENTER.x + Math.cos(rad) * 122;
      const jy = CENTER.y + Math.sin(rad) * 122;
      svgEl.appendChild(svgElCreate('circle', {
        cx: jx || midX, cy: jy || midY, r: 4,
        class: 'cs-joint-dot',
        'data-joint-cat': cat.id
      }));

      // Curved twigs & dots to each leaf sweetener
      cat.leaves.forEach((leaf, leafIdx) => {
        const sw = getSw(leaf.id);
        const dir = leaf.align === 'right' ? 1 : -1;
        const startX = cat.x + dir * 44;
        const startY = cat.y + (leaf.y - cat.y) * 0.34;
        const c1x = startX + dir * 24;
        const c1y = startY + (leaf.y - startY) * 0.15;
        const c2x = leaf.x - dir * 18;
        const c2y = leaf.y;

        const twigEl = svgElCreate('path', {
          d: `M ${startX.toFixed(1)} ${startY.toFixed(1)} C ${c1x.toFixed(1)} ${c1y.toFixed(1)}, ${c2x.toFixed(1)} ${c2y.toFixed(1)}, ${leaf.x} ${leaf.y}`,
          class: 'cs-twig-line',
          'data-twig-cat': cat.id,
          'data-twig-id': leaf.id
        });
        twigEl.setAttribute('pathLength', '1');
        twigEl.style.transitionDelay = `${leafIdx * 45}ms`;
        svgEl.appendChild(twigEl);

        const dotEl = svgElCreate('circle', {
          cx: leaf.x, cy: leaf.y, r: 4.5,
          class: `cs-leaf-dot status-${sw.fssaiType}`,
          'data-dot-cat': cat.id,
          'data-dot-id': leaf.id
        });
        dotEl.style.transitionDelay = `${leafIdx * 45 + 35}ms`;
        svgEl.appendChild(dotEl);

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = `cs-leaf-node align-${leaf.align}`;
        btn.dataset.leafId = leaf.id;
        btn.dataset.leafCat = cat.id;
        btn.style.left = `${((leaf.x / 820) * 100).toFixed(2)}%`;
        btn.style.top = `${((leaf.y / 640) * 100).toFixed(2)}%`;
        btn.style.transitionDelay = `${leafIdx * 45 + 45}ms`;
        btn.setAttribute('aria-label', `${sw.name} (${sw.fssaiTag})`);
        btn.textContent = leaf.short;

        btn.addEventListener('click', () => selectSweetener(leaf.id, cat.id));
        nodesLayer.appendChild(btn);
      });

      // Category Orb HTML button (click to toggle/expand this orb's branch)
      const orb = document.createElement('button');
      orb.type = 'button';
      orb.className = 'cs-cat-orb';
      orb.dataset.catOrb = cat.id;
      orb.style.left = `${((cat.x / 820) * 100).toFixed(2)}%`;
      orb.style.top = `${((cat.y / 640) * 100).toFixed(2)}%`;
      orb.setAttribute('aria-label', `Toggle ${cat.label} branch`);
      orb.setAttribute('aria-expanded', 'false');
      orb.innerHTML = `${starPathSvg()}<span class="cs-cat-title cs-cat-title-full">${cat.htmlLabel}</span><span class="cs-cat-title cs-cat-title-short">${cat.orbShort}</span>${cat.sub ? `<span class="cs-cat-sub">${cat.sub}</span>` : ''}<span class="cs-orb-count" hidden></span>`;
      orb.addEventListener('click', () => {
        if (expandedCat === cat.id) {
          expandedCat = null;
          syncConstellationStates();
          return;
        }
        expandedCat = cat.id;
        activeCat = cat.id;
        const firstMatch = cat.leaves.find(l => matchesFn(getSw(l.id))) || cat.leaves[0];
        if (firstMatch) selectSweetener(firstMatch.id, cat.id, true);
        else syncConstellationStates();
      });
      nodesLayer.appendChild(orb);
    });
  }

  /* Update active, expanded-branch & filter highlight states across SVG, Orbs, Leaves, and Mobile Nav */
  function syncConstellationStates() {
    // Only the clicked/expanded category's leaves, dots & twigs bloom open
    document.querySelectorAll('.cs-leaf-node').forEach(btn => {
      const sw = getSw(btn.dataset.leafId);
      const isExpanded = btn.dataset.leafCat === expandedCat;
      const isActive = isExpanded && btn.dataset.leafId === activeId;
      btn.classList.toggle('is-expanded', isExpanded);
      btn.classList.toggle('active', isActive);
      btn.classList.toggle('dimmed', !matchesFn(sw));
      btn.tabIndex = isExpanded ? 0 : -1;
      btn.setAttribute('aria-hidden', isExpanded ? 'false' : 'true');
      btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
    });

    document.querySelectorAll('.cs-leaf-dot').forEach(dot => {
      const sw = getSw(dot.dataset.dotId);
      const isExpanded = dot.dataset.dotCat === expandedCat;
      dot.classList.toggle('is-expanded', isExpanded);
      dot.classList.toggle('active', isExpanded && dot.dataset.dotId === activeId);
      dot.classList.toggle('dimmed', !matchesFn(sw));
    });

    document.querySelectorAll('.cs-twig-line').forEach(twig => {
      const sw = getSw(twig.dataset.twigId);
      const isExpanded = twig.dataset.twigCat === expandedCat;
      twig.classList.toggle('is-expanded', isExpanded);
      twig.classList.toggle('active', isExpanded && twig.dataset.twigId === activeId);
      twig.classList.toggle('dimmed', !matchesFn(sw));
    });

    // Category orbs & radial branches
    CATEGORIES.forEach(cat => {
      const matchCount = cat.leaves.filter(l => matchesFn(getSw(l.id))).length;
      const hasMatch = matchCount > 0;
      const isExpanded = cat.id === expandedCat;
      const isActive = isExpanded || (expandedCat === null && cat.id === activeCat);
      const orb = document.querySelector(`.cs-cat-orb[data-cat-orb="${cat.id}"]`);
      const br = document.querySelector(`.cs-branch-line[data-branch-cat="${cat.id}"]`);
      const jd = document.querySelector(`.cs-joint-dot[data-joint-cat="${cat.id}"]`);
      const badge = orb?.querySelector('.cs-orb-count');
      orb?.classList.toggle('active', isActive);
      orb?.classList.toggle('is-expanded', isExpanded);
      orb?.classList.toggle('dimmed', !hasMatch);
      orb?.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');
      br?.classList.toggle('active', isActive);
      br?.classList.toggle('dimmed', !hasMatch);
      jd?.classList.toggle('active', isActive);
      jd?.classList.toggle('dimmed', !hasMatch);
      if (badge) {
        if (activeFn !== 'all' && !isExpanded && hasMatch) {
          badge.textContent = String(matchCount);
          badge.hidden = false;
        } else {
          badge.hidden = true;
        }
      }
    });

    // Filter reset badge
    const resetBtn = document.getElementById('csFilterReset');
    const countEl = document.getElementById('csFilterCount');
    const labelEl = document.getElementById('csFuncLabel');
    if (labelEl) labelEl.textContent = FUNCTION_LABELS[activeFn] || 'Explore by Function';
    if (resetBtn && countEl) {
      if (activeFn === 'all') {
        resetBtn.hidden = true;
      } else {
        const matchCount = SWEETENERS.filter(matchesFn).length;
        countEl.textContent = `${matchCount} match${matchCount === 1 ? '' : 'es'}`;
        resetBtn.hidden = false;
      }
    }

    renderMobileNav();
  }

  /* =========================================================================
     2. MOBILE TOUCH NAVIGATOR (<= 680px clean pill browsing)
     ========================================================================= */
  function renderMobileNav() {
    const catsWrap = document.getElementById('csMobileCats');
    const itemsWrap = document.getElementById('csMobileItems');
    if (!catsWrap || !itemsWrap) return;

    catsWrap.innerHTML = CATEGORIES.map(cat => {
      const matchCount = cat.leaves.filter(l => matchesFn(getSw(l.id))).length;
      const isExpanded = cat.id === expandedCat;
      const countBadge = (activeFn !== 'all' && matchCount > 0) ? ` <span class="cs-mcat-count">${matchCount}</span>` : '';
      return `<button type="button" class="cs-mcat-btn ${isExpanded ? 'active' : ''} ${matchCount === 0 ? 'dimmed' : ''}" data-mcat="${cat.id}" role="tab" aria-selected="${isExpanded}">${cat.shortLabel}${countBadge}</button>`;
    }).join('');

    if (!expandedCat) {
      itemsWrap.innerHTML = '<span class="cs-mobile-hint">Tap a category or orb above to open its sweeteners.</span>';
    } else {
      const currentCat = getCat(expandedCat);
      itemsWrap.innerHTML = currentCat.leaves.map(leaf => {
        const sw = getSw(leaf.id);
        const flag = sw.fssaiType === 'ban' ? '<span class="cs-leaf-flag" aria-hidden="true"></span>' : '';
        return `<button type="button" class="cs-mitem-btn ${leaf.id === activeId ? 'active' : ''} ${!matchesFn(sw) ? 'dimmed' : ''}" data-mitem="${leaf.id}">${flag}${leaf.short}</button>`;
      }).join('');
    }

    catsWrap.querySelectorAll('[data-mcat]').forEach(btn => {
      btn.addEventListener('click', () => {
        const targetCat = btn.dataset.mcat;
        if (expandedCat === targetCat) {
          expandedCat = null;
          syncConstellationStates();
          return;
        }
        expandedCat = targetCat;
        activeCat = targetCat;
        const c = getCat(targetCat);
        const first = c.leaves.find(l => matchesFn(getSw(l.id))) || c.leaves[0];
        if (first) selectSweetener(first.id, targetCat, true);
        else syncConstellationStates();
      });
    });

    itemsWrap.querySelectorAll('[data-mitem]').forEach(btn => {
      btn.addEventListener('click', () => selectSweetener(btn.dataset.mitem, expandedCat || activeCat, true));
    });
  }

  /* =========================================================================
     3. WEB AUDIO SNAP SYNTHESIS & CURVE SCRUBBER
     ========================================================================= */
  function playSnapSound(type) {
    try {
      if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
      if (audioCtx.state === 'suspended') audioCtx.resume();
      const now = audioCtx.currentTime;
      const duration = type === 'crisp' ? 0.068 : type === 'firm' ? 0.088 : 0.115;
      const bufSize = Math.floor(audioCtx.sampleRate * duration);
      const buf = audioCtx.createBuffer(1, bufSize, audioCtx.sampleRate);
      const data = buf.getChannelData(0);
      for (let i = 0; i < bufSize; i++) {
        const decay = Math.pow(1 - i / bufSize, type === 'crisp' ? 3.5 : type === 'firm' ? 2.4 : 1.6);
        data[i] = (Math.random() * 2 - 1) * decay;
      }
      const src = audioCtx.createBufferSource();
      src.buffer = buf;
      const filter = audioCtx.createBiquadFilter();
      filter.type = 'bandpass';
      filter.frequency.value = type === 'crisp' ? 2450 : type === 'firm' ? 1480 : 620;
      filter.Q.value = type === 'crisp' ? 1.4 : 0.9;
      const gain = audioCtx.createGain();
      gain.gain.setValueAtTime(type === 'crisp' ? 0.65 : type === 'firm' ? 0.50 : 0.36, now);
      gain.gain.exponentialRampToValueAtTime(0.001, now + duration);
      src.connect(filter); filter.connect(gain); gain.connect(audioCtx.destination);
      src.start(now);
    } catch (e) {}
  }

  function wireCurveScrubber(svgNode, activePath, sucrosePath, readout, name) {
    if (!svgNode || !activePath || !sucrosePath || !readout) return;
    const lenA = activePath.getTotalLength();
    const lenS = sucrosePath.getTotalLength();
    const marker = svgNode.querySelector('#csScrubMarker');
    const line = svgNode.querySelector('#csScrubLine');
    const dotA = svgNode.querySelector('#csScrubDotA');
    const dotS = svgNode.querySelector('#csScrubDotS');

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

  /* =========================================================================
     4. RENDER RIGHT KNOWLEDGE CARD (4 TABS)
     ========================================================================= */
  function renderCardHeader(sw) {
    const idx = SWEETENERS.findIndex(x => x.id === sw.id);
    const heroImg = document.getElementById('csHeroImg');
    const targetSrc = IMG_BASE + sw.img;
    if (heroImg && !heroImg.getAttribute('src')?.endsWith(sw.img)) {
      heroImg.classList.add('swapping');
      setTimeout(() => {
        heroImg.src = targetSrc;
        heroImg.alt = sw.name;
        heroImg.onload = () => heroImg.classList.remove('swapping');
        if (heroImg.complete) heroImg.classList.remove('swapping');
      }, 110);
    } else if (heroImg) {
      heroImg.alt = sw.name;
    }

    document.getElementById('csCounter').textContent = `${String(idx + 1).padStart(2, '0')} / ${SWEETENERS.length}`;
    document.getElementById('csKicker').textContent = sw.kicker;
    document.getElementById('csTitle').textContent = sw.name;
    document.getElementById('csSub').textContent = sw.sub;

    const badge = document.getElementById('csFssaiBadge');
    badge.className = `cs-fssai-badge ${sw.fssaiType}`;
    badge.innerHTML = `<i class="cs-status-dot"></i>${sw.fssaiTag}`;

    document.querySelectorAll('#csTabsBar .cs-tab').forEach(btn => {
      const active = btn.dataset.tab === activeTab;
      btn.classList.toggle('active', active);
      btn.setAttribute('aria-selected', active ? 'true' : 'false');
    });
  }

  function renderTabPanel(sw) {
    const panel = document.getElementById('csTabPanel');
    if (!panel) return;

    // Retrigger subtle fade-slide animation
    panel.style.animation = 'none';
    void panel.offsetWidth;
    panel.style.animation = '';

    if (activeTab === 'glance') {
      const rows = [
        ['Origin', sw.specs.origin],
        ['Sensory Profile', sw.specs.sensory],
        ['Bulk Role', sw.specs.bulkRole],
        ['Texture Effect', sw.specs.texture],
        ['Moisture Behaviour', sw.specs.moisture],
        ['Processing Notes', sw.specs.processing]
      ];
      panel.innerHTML = `
        <div class="cs-spec-list">
          ${rows.map(([k, v]) => `
            <div class="cs-spec-row">
              <span class="cs-spec-key">${k}</span>
              <span class="cs-spec-val">${v}</span>
            </div>`).join('')}
        </div>
        <div class="cs-insight-box">
          <div class="cs-insight-head">
            <span class="cs-insight-quote-mark" aria-hidden="true">&ldquo;</span>
            <span class="cs-insight-title">${sw.insightTitle}</span>
          </div>
          <p>${sw.insight}</p>
        </div>`;
    } else if (activeTab === 'chocolate') {
      const snapVisual = sw.snapType === 'nobulk'
        ? `<div class="cs-snap-hollow"><span>Zero Bulk</span><span style="opacity:.7;font-size:7.5px;margin-top:2px;">Trace Dose</span></div>`
        : `<div class="cs-snap-bar" id="csSnapBar" role="button" tabindex="0" title="Tap to snap chocolate bar">
             <div class="cs-snap-half left"><span class="cs-snap-pip"></span><span class="cs-snap-pip"></span><span class="cs-snap-pip"></span><span class="cs-snap-pip"></span></div>
             <div class="cs-snap-half right"><span class="cs-snap-pip"></span><span class="cs-snap-pip"></span><span class="cs-snap-pip"></span><span class="cs-snap-pip"></span></div>
           </div>`;

      panel.innerHTML = `
        <div class="cs-quick-metrics">
          <div class="cs-qm-cell"><span>Sweet</span><strong>${sw.sweetness}</strong></div>
          <div class="cs-qm-cell"><span>GI</span><strong>${sw.gi.replace('GI ', '')}</strong></div>
          <div class="cs-qm-cell"><span>Energy</span><strong>${sw.calories}</strong></div>
          <div class="cs-qm-cell"><span>Snap</span><strong>${sw.metrics.bulk ? `${sw.snapScore}/100` : 'Trace'}</strong></div>
        </div>

        <div class="cs-snap-box">
          ${snapVisual}
          <div class="cs-snap-copy">
            <p>${sw.snapText}</p>
            ${sw.snapType !== 'nobulk' ? `<button type="button" class="cs-btn-gold" id="csSnapBtn">Test Snap &#128266;</button>` : ''}
          </div>
        </div>

        <div class="cs-curve-box">
          <div class="cs-curve-head">
            <span>0s–15s Sweetness Curve vs Sucrose</span>
            <button type="button" class="cs-btn-tiny" id="csReplayCurve">Replay</button>
          </div>
          <svg class="cs-curve-svg" id="csCurveSvg" viewBox="0 0 360 112">
            <line x1="10" y1="96" x2="345" y2="96" stroke="rgba(23,35,28,0.16)" stroke-width="1"/>
            <path id="csSucroseCurve" d="${SUCROSE_CURVE}" fill="none" stroke="rgba(23,35,28,0.32)" stroke-width="1.6" stroke-dasharray="4 4"/>
            <path id="csActiveCurve" d="${sw.curvePath}" fill="none" stroke="#B8860B" stroke-width="2.6" stroke-linecap="round" style="stroke-dasharray:420;stroke-dashoffset:0;"/>
            <g id="csScrubMarker" style="opacity:0;transition:opacity .15s;">
              <line id="csScrubLine" x1="10" y1="14" x2="10" y2="96" stroke="rgba(184,134,11,0.45)" stroke-dasharray="2 2"/>
              <circle id="csScrubDotS" cx="10" cy="92" r="4" fill="#17231C"/>
              <circle id="csScrubDotA" cx="10" cy="92" r="5" fill="#D4AF37" stroke="#112F1E" stroke-width="1.5"/>
            </g>
            <text x="12" y="109" fill="#6C776F" font-size="9" font-family="IBM Plex Mono">0s</text>
            <text x="165" y="109" fill="#6C776F" font-size="9" font-family="IBM Plex Mono">7s</text>
            <text x="325" y="109" fill="#6C776F" font-size="9" font-family="IBM Plex Mono">15s</text>
          </svg>
          <div class="cs-curve-readout" id="csCurveReadout">
            <span>Hover or drag curve</span>
            <span>${sw.curveNote}</span>
          </div>
        </div>`;

      if (sw.snapType !== 'nobulk') {
        const bar = document.getElementById('csSnapBar');
        const btn = document.getElementById('csSnapBtn');
        let snapped = false;
        const toggleSnap = () => {
          snapped = !snapped;
          bar.classList.toggle('snapped', snapped);
          if (snapped) { playSnapSound(sw.snapType); btn.innerHTML = 'Re-fuse &#8634;'; }
          else { btn.innerHTML = 'Test Snap &#128266;'; }
        };
        bar?.addEventListener('click', toggleSnap);
        btn?.addEventListener('click', toggleSnap);
        bar?.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggleSnap(); } });
      }

      wireCurveScrubber(document.getElementById('csCurveSvg'), document.getElementById('csActiveCurve'), document.getElementById('csSucroseCurve'), document.getElementById('csCurveReadout'), sw.name);
      document.getElementById('csReplayCurve')?.addEventListener('click', () => {
        const p = document.getElementById('csActiveCurve');
        if (!p) return;
        p.style.transition = 'none'; p.style.strokeDashoffset = '420';
        void p.getBoundingClientRect();
        p.style.transition = 'stroke-dashoffset 1.05s ease'; p.style.strokeDashoffset = '0';
      });
    } else if (activeTab === 'processing') {
      const risk = isMonsoon ? sw.riskMonsoon : sw.riskIdeal;
      const heatRisk = sw.metrics.heat < 55 ? { lbl: 'Sensitive', cls: 'high', pct: 80 } : sw.metrics.heat < 78 ? { lbl: 'Moderate', cls: 'mod', pct: 52 } : { lbl: 'Stable', cls: 'low', pct: 24 };
      panel.innerHTML = `
        <div class="cs-proc-top">
          <div class="cs-proc-card">
            <span>Sweet Spot Usage</span>
            <strong>${sw.sweetSpotPct}</strong>
            <small>${sw.sweetSpotNote}</small>
          </div>
          <div class="cs-proc-card gold">
            <span>Refining Ceiling</span>
            <strong>${sw.tempCeiling}</strong>
            <small>${sw.tempNote}</small>
          </div>
        </div>

        <div class="cs-climate-row">
          <h5>Climate &amp; Process Risk</h5>
          <div class="cs-mini-switch">
            <button type="button" class="cs-mini-sw ${!isMonsoon ? 'active' : ''}" data-pclim="ideal">Ideal Lab</button>
            <button type="button" class="cs-mini-sw ${isMonsoon ? 'active-monsoon' : ''}" data-pclim="monsoon">Monsoon 85%</button>
          </div>
        </div>

        <div class="cs-meter-stack">
          <div>
            <div class="cs-meter-head"><span>Moisture Pickup (${isMonsoon ? '85% RH Coastal' : 'Dry Lab'})</span><strong>${risk.label}</strong></div>
            <div class="cs-meter-track"><div class="cs-meter-fill ${risk.level}" style="width:${risk.pct}%"></div></div>
          </div>
          <div>
            <div class="cs-meter-head"><span>Thermal / Browning Sensitivity</span><strong>${heatRisk.lbl}</strong></div>
            <div class="cs-meter-track"><div class="cs-meter-fill ${heatRisk.cls}" style="width:${heatRisk.pct}%"></div></div>
          </div>
          <div>
            <div class="cs-meter-head"><span>Palate Cooling Effect</span><strong>${sw.cooling}</strong></div>
            <div class="cs-meter-track"><div class="cs-meter-fill ${sw.cooling === 'None' || sw.cooling === 'Minimal' || sw.cooling === 'Very Low' ? 'low' : sw.cooling === 'Moderate' ? 'mod' : 'high'}" style="width:${sw.cooling === 'None' ? 6 : sw.cooling === 'Very Low' ? 16 : sw.cooling === 'Minimal' ? 20 : sw.cooling === 'Moderate' ? 54 : sw.cooling === 'Strong' ? 82 : 96}%"></div></div>
          </div>
        </div>

        <h5 style="font-family:var(--cs-mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--cs-muted);margin:0 0 8px;">Mistakes to Avoid</h5>
        <ul class="cs-mistakes">
          ${sw.mistakes.map(m => `<li>${m}</li>`).join('')}
        </ul>`;

      panel.querySelectorAll('[data-pclim]').forEach(btn => {
        btn.addEventListener('click', () => {
          isMonsoon = btn.dataset.pclim === 'monsoon';
          renderTabPanel(sw);
        });
      });
    } else {
      panel.innerHTML = `
        <div class="cs-fssai-box ${sw.fssaiType === 'ban' ? 'restricted' : ''}">
          <h5>India (FSSAI) Regulatory Reality</h5>
          <p>${sw.fssaiDetail}</p>
        </div>

        <div class="cs-myth-card">
          <div class="cs-myth-toggle">
            <button type="button" class="cs-mt-btn ${mythView === 'myth' ? 'active' : ''}" data-mv="myth">Common Myth</button>
            <button type="button" class="cs-mt-btn ${mythView === 'reality' ? 'active' : ''}" data-mv="reality">Lab Reality</button>
          </div>
          <p>${mythView === 'myth' ? `&ldquo;${sw.myth}&rdquo;` : sw.reality}</p>
        </div>

        <button type="button" class="cs-expert-cta" id="csCompareCurrentBtn">
          Compare ${sw.name} with another sweetener &rarr;
        </button>`;

      panel.querySelectorAll('[data-mv]').forEach(btn => {
        btn.addEventListener('click', () => {
          mythView = btn.dataset.mv;
          renderTabPanel(sw);
        });
      });

      document.getElementById('csCompareCurrentBtn')?.addEventListener('click', () => {
        cmpA = sw.id;
        cmpB = sw.id === 'allulose' ? 'erythritol' : sw.id === 'khandsari' ? 'coconut' : 'khandsari';
        openCompareModal();
      });
    }
  }

  function selectSweetener(id, catHint, keepExpanded = true) {
    const sw = getSw(id);
    activeId = sw.id;
    activeCat = catHint || sw.primaryCat;
    if (keepExpanded) expandedCat = activeCat;
    mythView = 'myth';
    renderCardHeader(sw);
    renderTabPanel(sw);
    syncConstellationStates();
  }

  /* =========================================================================
     5. SIDE-BY-SIDE COMPARE & BLEND SIMULATOR MODAL
     ========================================================================= */
  function buildRing(label, value, color) {
    const circ = 226.2;
    const offset = circ - (circ * Math.max(0, Math.min(100, value))) / 100;
    return `
      <div class="cs-ring-card">
        <div class="cs-ring-gauge">
          <svg class="cs-ring-svg" viewBox="0 0 88 88">
            <circle class="cs-ring-bg" cx="44" cy="44" r="36"/>
            <circle class="cs-ring-fg" cx="44" cy="44" r="36" style="stroke:${color};stroke-dashoffset:${offset.toFixed(1)};"/>
          </svg>
          <span class="cs-ring-val">${value}</span>
        </div>
        <div class="cs-ring-lbl">${label}</div>
      </div>`;
  }

  function computeSynergy(a, b, ratio) {
    const pair = [a.id, b.id].sort().join('+');
    const w1 = ratio / 100, w2 = 1 - w1;
    let snap = 0, clean = 0, stability = 0, badge = 'Balanced Trial', verdict = '', flag = '';

    if (a.id === b.id) {
      snap = a.metrics.bulk ? a.metrics.snap : 0;
      clean = a.metrics.clean;
      stability = isMonsoon ? Math.max(12, a.metrics.monsoon - 12) : a.metrics.monsoon;
      badge = 'Single Sweetener';
      verdict = 'Pick two different sweeteners to evaluate a synergistic blend.';
    } else if (!a.metrics.bulk && !b.metrics.bulk) {
      snap = 0; clean = Math.round((a.metrics.clean + b.metrics.clean) / 2); stability = 95;
      badge = 'Zero-Bulk Warning';
      verdict = 'Two high-intensity extracts alone leave a 30–40% volume hole in solid chocolate.';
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
      const bulk = a.metrics.bulk ? a : b;
      const trace = a.metrics.bulk ? b : a;
      snap = bulk.metrics.snap;
      clean = Math.round(bulk.metrics.clean * 0.65 + trace.metrics.clean * 0.35);
      stability = isMonsoon ? Math.max(12, bulk.metrics.monsoon - 14) : bulk.metrics.monsoon;
      if (pair === 'allulose+monkfruit') { badge = 'Gold-Standard Clean Milk'; verdict = 'Silky melt and zero cooling chill. Keep refining <45°C and seal in airtight foil.'; }
      else { badge = 'Bulk + Trace Boost'; verdict = `${bulk.name} provides full structure while trace ${trace.name} (<0.25%) tops up sweetness.`; }
    }

    if (a.id === 'stevia' || b.id === 'stevia') {
      flag = 'FSSAI Alert: Steviol glycosides (INS 960) are NOT permitted in standard Indian chocolate (FCS 5.1.3 / 5.1.4).';
    }
    return { snap, clean, stability, badge, verdict, flag };
  }

  function renderCompareBody() {
    const a = getSw(cmpA);
    const b = getSw(cmpB);
    const bothBulk = a.id !== b.id && a.metrics.bulk && b.metrics.bulk;
    const res = computeSynergy(a, b, cmpRatio);
    const stabColor = res.stability < 45 ? '#A62C24' : '#15663A';

    const rA = isMonsoon ? a.riskMonsoon : a.riskIdeal;
    const rB = isMonsoon ? b.riskMonsoon : b.riskIdeal;

    document.getElementById('csCompareBody').innerHTML = `
      ${bothBulk ? `
        <div class="cs-ratio-panel">
          <div class="cs-ratio-labels">
            <span>${a.name}: <strong>${cmpRatio}%</strong></span>
            <span>${b.name}: <strong>${100 - cmpRatio}%</strong></span>
          </div>
          <input type="range" class="cs-ratio-slider" id="csRatioSlider" min="10" max="90" step="5" value="${cmpRatio}" aria-label="Blend ratio">
        </div>` : ''}

      <div class="cs-rings-grid">
        ${buildRing('Snap Score', res.snap, '#B8860B')}
        ${buildRing('Clean Palate', res.clean, '#112F1E')}
        ${buildRing(isMonsoon ? '85% RH Safe' : 'Stability', res.stability, stabColor)}
      </div>

      <div class="cs-verdict-box">
        <span class="cs-verdict-badge">${res.badge}</span>
        <div>${res.verdict}</div>
      </div>

      ${res.flag ? `<div class="cs-compare-flag">${res.flag}</div>` : ''}

      <div class="cs-cmp-table-wrap">
        <table class="cs-cmp-table">
          <thead>
            <tr><th>Metric</th><th>${a.name}</th><th>${b.name}</th></tr>
          </thead>
          <tbody>
            <tr><td>FSSAI (IN)</td><td><span class="cs-fssai-badge ${a.fssaiType}"><i class="cs-status-dot"></i>${a.fssaiTag}</span></td><td><span class="cs-fssai-badge ${b.fssaiType}"><i class="cs-status-dot"></i>${b.fssaiTag}</span></td></tr>
            <tr><td>Sweetness</td><td>${a.sweetness}</td><td>${b.sweetness}</td></tr>
            <tr><td>Glycemic / Energy</td><td>${a.gi} &middot; ${a.calories}</td><td>${b.gi} &middot; ${b.calories}</td></tr>
            <tr><td>Cooling Effect</td><td>${a.cooling}</td><td>${b.cooling}</td></tr>
            <tr><td>Snap Score</td><td>${a.metrics.bulk ? `${a.snapScore}/100` : 'Zero Bulk'}</td><td>${b.metrics.bulk ? `${b.snapScore}/100` : 'Zero Bulk'}</td></tr>
            <tr><td>${isMonsoon ? '85% RH Risk' : 'Humidity Risk'}</td><td>${rA.label}</td><td>${rB.label}</td></tr>
            <tr><td>Sweet Spot</td><td>${a.sweetSpotPct}</td><td>${b.sweetSpotPct}</td></tr>
          </tbody>
        </table>
      </div>`;

    document.getElementById('csRatioSlider')?.addEventListener('input', e => {
      cmpRatio = Number(e.target.value);
      renderCompareBody();
    });
  }

  function openCompareModal() {
    const selA = document.getElementById('csSelectA');
    const selB = document.getElementById('csSelectB');
    const opts = SWEETENERS.map(s => `<option value="${s.id}">${s.name}</option>`).join('');
    selA.innerHTML = opts;
    selB.innerHTML = opts;
    selA.value = cmpA;
    selB.value = cmpB;
    document.querySelectorAll('.cs-modal-climate .cs-mini-sw').forEach(b => {
      b.classList.toggle('active', b.dataset.clim === 'ideal' && !isMonsoon);
      b.classList.toggle('active-monsoon', b.dataset.clim === 'monsoon' && isMonsoon);
    });
    renderCompareBody();
    const modal = document.getElementById('csCompareModal');
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
  }

  function closeCompareModal() {
    const modal = document.getElementById('csCompareModal');
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
  }

  /* =========================================================================
     6. EVENT WIRING
     ========================================================================= */
  document.querySelectorAll('#csTabsBar .cs-tab').forEach(tab => {
    tab.addEventListener('click', () => {
      activeTab = tab.dataset.tab;
      renderCardHeader(getSw(activeId));
      renderTabPanel(getSw(activeId));
    });
  });

  document.getElementById('csPrevBtn')?.addEventListener('click', () => {
    const idx = SWEETENERS.findIndex(s => s.id === activeId);
    const next = SWEETENERS[(idx - 1 + SWEETENERS.length) % SWEETENERS.length];
    selectSweetener(next.id, next.primaryCat);
  });

  document.getElementById('csNextBtn')?.addEventListener('click', () => {
    const idx = SWEETENERS.findIndex(s => s.id === activeId);
    const next = SWEETENERS[(idx + 1) % SWEETENERS.length];
    selectSweetener(next.id, next.primaryCat);
  });

  document.getElementById('csCenterOrb')?.addEventListener('click', () => {
    expandedCat = null;
    activeFn = 'all';
    document.querySelectorAll('#csFuncMenu .cs-func-item').forEach(item => {
      const isAll = item.dataset.fn === 'all';
      item.classList.toggle('active', isAll);
      item.setAttribute('aria-checked', isAll ? 'true' : 'false');
    });
    syncConstellationStates();
  });

  // Explore by Function dropdown
  const funcToggle = document.getElementById('csFuncToggle');
  const funcMenu = document.getElementById('csFuncMenu');
  funcToggle?.addEventListener('click', e => {
    e.stopPropagation();
    const isOpen = funcMenu.classList.toggle('open');
    funcToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  });

  document.querySelectorAll('#csFuncMenu .cs-func-item').forEach(item => {
    item.addEventListener('click', () => {
      activeFn = item.dataset.fn;
      document.querySelectorAll('#csFuncMenu .cs-func-item').forEach(b => {
        const active = b === item;
        b.classList.toggle('active', active);
        b.setAttribute('aria-checked', active ? 'true' : 'false');
      });
      funcMenu.classList.remove('open');
      funcToggle.setAttribute('aria-expanded', 'false');

      // Jump to and expand the first matching sweetener's cluster
      if (!matchesFn(getSw(activeId))) {
        const first = SWEETENERS.find(matchesFn);
        if (first) selectSweetener(first.id, first.primaryCat, true);
        else syncConstellationStates();
      } else {
        expandedCat = activeCat;
        syncConstellationStates();
      }
    });
  });

  document.getElementById('csFilterReset')?.addEventListener('click', () => {
    activeFn = 'all';
    document.querySelectorAll('#csFuncMenu .cs-func-item').forEach(b => {
      const isAll = b.dataset.fn === 'all';
      b.classList.toggle('active', isAll);
      b.setAttribute('aria-checked', isAll ? 'true' : 'false');
    });
    syncConstellationStates();
  });

  document.addEventListener('click', e => {
    if (!e.target.closest('.cs-func-wrap')) {
      funcMenu?.classList.remove('open');
      funcToggle?.setAttribute('aria-expanded', 'false');
    }
  });

  // Compare Modal wiring
  document.getElementById('csOpenCompare')?.addEventListener('click', openCompareModal);
  document.getElementById('csCloseCompare')?.addEventListener('click', closeCompareModal);
  document.getElementById('csCompareModal')?.addEventListener('click', e => {
    if (e.target === e.currentTarget) closeCompareModal();
  });
  document.getElementById('csSelectA')?.addEventListener('change', e => { cmpA = e.target.value; renderCompareBody(); });
  document.getElementById('csSelectB')?.addEventListener('change', e => { cmpB = e.target.value; renderCompareBody(); });
  document.querySelectorAll('.cs-modal-climate .cs-mini-sw').forEach(btn => {
    btn.addEventListener('click', () => {
      isMonsoon = btn.dataset.clim === 'monsoon';
      document.querySelectorAll('.cs-modal-climate .cs-mini-sw').forEach(b => {
        b.classList.toggle('active', b.dataset.clim === 'ideal' && !isMonsoon);
        b.classList.toggle('active-monsoon', b.dataset.clim === 'monsoon' && isMonsoon);
      });
      renderCompareBody();
      if (activeTab === 'processing') renderTabPanel(getSw(activeId));
    });
  });

  document.addEventListener('keydown', e => {
    const modalOpen = document.getElementById('csCompareModal')?.classList.contains('open');
    if (e.key === 'Escape') {
      closeCompareModal();
      funcMenu?.classList.remove('open');
      funcToggle?.setAttribute('aria-expanded', 'false');
    } else if (!modalOpen && !['INPUT', 'SELECT', 'TEXTAREA'].includes(document.activeElement?.tagName)) {
      if (e.key === 'ArrowRight') document.getElementById('csNextBtn')?.click();
      else if (e.key === 'ArrowLeft') document.getElementById('csPrevBtn')?.click();
    }
  });

  // Initial render
  buildConstellation();
  selectSweetener('khandsari', 'traditional');
})();
