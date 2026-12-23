/* ==========================================================================
   RT CHOCOS — ALTERNATIVE SWEETENERS (EDITORIAL FORMULATION VIEW)
   Powers the interactive 01–06 overhead petri-dish diagram, live bottom
   metric readout, quiet 16-sweetener explorer, 4-tab Knowledge Sheet drawer
   (with Web Audio snap test & scrubbable sweetness curve), and Compare Modal.
   ========================================================================== */
(() => {
  const pageEl = document.getElementById('alt-sweeteners-page');
  if (!pageEl) return;

  const prefix = pageEl.dataset.pathPrefix || '';
  const IMG_BASE = `${prefix}assets/sweeteners/`;
  const CENTER = { x: 460, y: 260 };
  const SUCROSE_CURVE = 'M 10 92 Q 65 18, 145 24 T 340 82';

  const DEFAULT_METRICS = {
    sweetness: '0.8 – 300×',
    bulking: 'Yes / No',
    calories: '0 – 4 kcal/g',
    compat: 'High / Moderate / Low'
  };

  /* 6 Editorial Categories (01–06 matching the formulation diagram) */
  const CATEGORIES = [
    {
      id: 'traditional',
      num: '01',
      label: 'Traditional & Unrefined',
      htmlTitle: 'Traditional &<br>Unrefined',
      shortLabel: '01 Traditional',
      leftPct: 5.5,
      topPct: 6.5,
      anchor: { x: 311, y: 135 },
      linePath: 'M 244 82 L 260 82 Q 268 82, 274 88 L 311 135',
      items: ['khandsari', 'jaggery', 'coconut', 'date'],
      metrics: {
        sweetness: '0.6 – 1.0×',
        bulking: 'Yes (Full)',
        calories: '3.2 – 3.9 kcal/g',
        compat: 'High (Pre-Dry)'
      }
    },
    {
      id: 'lowcal',
      num: '02',
      label: 'Low / Zero-Calorie',
      htmlTitle: 'Low /<br>Zero-Calorie',
      shortLabel: '02 Low / Zero-Cal',
      leftPct: 1.5,
      topPct: 40.5,
      anchor: { x: 266, y: 260 },
      linePath: 'M 206 260 L 266 260',
      items: ['allulose', 'erythritol', 'monkfruit'],
      metrics: {
        sweetness: '0.7 – 250×',
        bulking: 'Blend Needed',
        calories: '0 – 0.4 kcal/g',
        compat: 'Moderate – High'
      }
    },
    {
      id: 'intense',
      num: '03',
      label: 'High-Intensity',
      htmlTitle: 'High-Intensity',
      shortLabel: '03 High-Intensity',
      leftPct: 5.2,
      topPct: 74.5,
      anchor: { x: 311, y: 385 },
      linePath: 'M 232 422 L 256 422 Q 266 422, 273 416 L 311 385',
      items: ['stevia', 'sucralose', 'monkfruit'],
      metrics: {
        sweetness: '150 – 600×',
        bulking: 'No (Trace Only)',
        calories: '0 kcal/g',
        compat: 'Partner-Dependent'
      }
    },
    {
      id: 'bulk',
      num: '04',
      label: 'Bulk Sweeteners',
      htmlTitle: 'Bulk<br>Sweeteners',
      shortLabel: '04 Bulk',
      leftPct: 74.8,
      topPct: 6.5,
      anchor: { x: 609, y: 135 },
      linePath: 'M 678 82 L 660 82 Q 652 82, 646 88 L 609 135',
      items: ['allulose', 'erythritol', 'isomalt'],
      metrics: {
        sweetness: '0.45 – 0.7×',
        bulking: 'Yes (1:1)',
        calories: '0.2 – 2.0 kcal/g',
        compat: 'High (Check RH)'
      }
    },
    {
      id: 'polyols',
      num: '05',
      label: 'Polyols',
      htmlTitle: 'Polyols',
      shortLabel: '05 Polyols',
      leftPct: 78.2,
      topPct: 40.5,
      anchor: { x: 654, y: 260 },
      linePath: 'M 712 260 L 654 260',
      items: ['xylitol', 'maltitol', 'sorbitol'],
      metrics: {
        sweetness: '0.5 – 1.0×',
        bulking: 'Yes (Bars/Fillings)',
        calories: '2.2 – 2.6 kcal/g',
        compat: 'High (Bars) · Low (Sorbitol)'
      }
    },
    {
      id: 'functional',
      num: '06',
      label: 'Functional & Specialty',
      htmlTitle: 'Functional &<br>Specialty',
      shortLabel: '06 Functional',
      leftPct: 74.8,
      topPct: 74.5,
      anchor: { x: 609, y: 385 },
      linePath: 'M 678 422 L 660 422 Q 652 422, 646 416 L 609 385',
      items: ['inulin', 'fos', 'dextrin'],
      metrics: {
        sweetness: '0 – 0.5×',
        bulking: 'Yes (Co-Bulker)',
        calories: '1.5 – 2.0 kcal/g',
        compat: 'Moderate (Viscosity)'
      }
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
      primaryCat: 'bulk',
      kicker: '02 Low-Cal  ·  04 Bulk',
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
      kicker: '02 Low-Cal  ·  04 Bulk',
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
      kicker: '04 · Bulk Sweeteners',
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
      kicker: '02 Low-Cal  ·  03 High-Intensity',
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
      kicker: '03 · High-Intensity  ·  Global Ref. Only',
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
      kicker: '03 · High-Intensity',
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
  let hoveredCat = null;
  let activeCatFilter = 'all';
  let drawerId = 'khandsari';
  let drawerTab = 'glance';
  let isMonsoon = false;
  let mythView = 'myth';
  let cmpA = 'khandsari';
  let cmpB = 'allulose';
  let cmpRatio = 60;
  let audioCtx = null;

  const getSw = (id) => SWEETENERS.find(s => s.id === id) || SWEETENERS[0];
  const getCat = (id) => CATEGORIES.find(c => c.id === id) || CATEGORIES[0];

  function createSvg(tag, attrs = {}) {
    const el = document.createElementNS('http://www.w3.org/2000/svg', tag);
    Object.entries(attrs).forEach(([k, v]) => el.setAttribute(k, v));
    return el;
  }

  function arcPath(cx, cy, r, startDeg, endDeg) {
    const s = (startDeg * Math.PI) / 180;
    const e = (endDeg * Math.PI) / 180;
    const x1 = cx + r * Math.cos(s), y1 = cy + r * Math.sin(s);
    const x2 = cx + r * Math.cos(e), y2 = cy + r * Math.sin(e);
    const large = Math.abs(endDeg - startDeg) > 180 ? 1 : 0;
    return `M ${x1.toFixed(1)} ${y1.toFixed(1)} A ${r} ${r} 0 ${large} 1 ${x2.toFixed(1)} ${y2.toFixed(1)}`;
  }

  /* =========================================================================
     1. BUILD HERO PETRI-DISH DIAGRAM (SVG + 01–06 CALLOUTS + MOBILE GRID)
     ========================================================================= */
  function updateMetricsStrip(catId) {
    const strip = document.getElementById('swMetricsStrip');
    const m = catId ? getCat(catId).metrics : DEFAULT_METRICS;
    document.getElementById('swMetricSweet').textContent = m.sweetness;
    document.getElementById('swMetricBulk').textContent = m.bulking;
    document.getElementById('swMetricCal').textContent = m.calories;
    document.getElementById('swMetricCompat').textContent = m.compat;
    strip?.classList.toggle('is-hovered', Boolean(catId));
  }

  function applyHoverState(catId) {
    hoveredCat = catId;
    document.getElementById('swDishWrap')?.classList.toggle('has-focus', Boolean(catId));
    document.querySelectorAll('.sw-callout').forEach(el => {
      el.classList.toggle('active', el.dataset.callout === catId);
      el.classList.toggle('dimmed', Boolean(catId && el.dataset.callout !== catId));
    });
    document.querySelectorAll('.sw-connector').forEach(el => {
      el.classList.toggle('active', el.dataset.conn === catId);
      el.classList.toggle('dimmed', Boolean(catId && el.dataset.conn !== catId));
    });
    document.querySelectorAll('.sw-anchor-dot').forEach(el => {
      el.classList.toggle('active', el.dataset.anchor === catId);
      el.classList.toggle('dimmed', Boolean(catId && el.dataset.anchor !== catId));
    });
    document.querySelectorAll('.sw-rim-arc').forEach(el => {
      const side = el.dataset.arcSide;
      const isLeft = catId && ['traditional', 'lowcal', 'intense'].includes(catId);
      const isRight = catId && ['bulk', 'polyols', 'functional'].includes(catId);
      el.classList.toggle('active', (side === 'left' && isLeft) || (side === 'right' && isRight));
    });
    updateMetricsStrip(catId);
  }

  function buildDiagram() {
    const svg = document.getElementById('swDiagramSvg');
    const layer = document.getElementById('swCalloutsLayer');
    const mobileIdx = document.getElementById('swMobileIndex');
    if (!svg || !layer) return;

    svg.innerHTML = '';
    layer.innerHTML = '';

    // Vertical centerline segments above and below glass petri dish
    svg.appendChild(createSvg('line', { x1: CENTER.x, y1: 0, x2: CENTER.x, y2: 72, class: 'sw-axis-line' }));
    svg.appendChild(createSvg('line', { x1: CENTER.x, y1: 448, x2: CENTER.x, y2: 520, class: 'sw-axis-line' }));

    // Delicate partial golden arcs around rim
    svg.appendChild(createSvg('path', { d: arcPath(CENTER.x, CENTER.y, 206, -158, -90), class: 'sw-rim-arc', 'data-arc-side': 'left' }));
    svg.appendChild(createSvg('path', { d: arcPath(CENTER.x, CENTER.y, 206, 90, 158), class: 'sw-rim-arc', 'data-arc-side': 'left' }));
    svg.appendChild(createSvg('path', { d: arcPath(CENTER.x, CENTER.y, 206, -54, 54), class: 'sw-rim-arc', 'data-arc-side': 'right' }));

    CATEGORIES.forEach(cat => {
      svg.appendChild(createSvg('path', { d: cat.linePath, class: 'sw-connector', 'data-conn': cat.id }));
      svg.appendChild(createSvg('circle', { cx: cat.anchor.x, cy: cat.anchor.y, r: 4.5, class: 'sw-anchor-dot', 'data-anchor': cat.id }));

      const card = document.createElement('div');
      card.className = 'sw-callout';
      card.dataset.callout = cat.id;
      card.style.left = `${cat.leftPct}%`;
      card.style.top = `${cat.topPct}%`;

      const linksHtml = cat.items.map((swId, idx) => {
        const sw = getSw(swId);
        const sep = idx < cat.items.length - 1 ? '<span class="sw-callout-sep" aria-hidden="true">&middot;</span>' : '';
        return `<span class="sw-callout-token"><button type="button" class="sw-callout-link ${sw.fssaiType === 'ban' ? 'is-restricted' : ''}" data-open-sw="${sw.id}">${sw.shortName}</button>${sep}</span>`;
      }).join('');

      card.innerHTML = `
        <button type="button" class="sw-callout-head" data-jump-cat="${cat.id}" aria-label="Explore ${cat.label}">
          <span class="sw-callout-num">${cat.num}</span>
          <span class="sw-callout-title">${cat.htmlTitle}</span>
        </button>
        <div class="sw-callout-links">${linksHtml}</div>`;

      card.addEventListener('pointerenter', () => applyHoverState(cat.id));
      card.addEventListener('pointerleave', () => applyHoverState(null));
      card.querySelector('[data-jump-cat]')?.addEventListener('click', () => jumpToCategory(cat.id));
      card.querySelectorAll('[data-open-sw]').forEach(btn => {
        btn.addEventListener('click', e => {
          e.stopPropagation();
          openDrawer(btn.dataset.openSw);
        });
      });

      layer.appendChild(card);
    });

    // Clean 2x3 Mobile Index Cards
    if (mobileIdx) {
      mobileIdx.innerHTML = CATEGORIES.map(cat => `
        <button type="button" class="sw-mcat-card" data-mobile-cat="${cat.id}">
          <span class="sw-mcat-num">${cat.num}</span>
          <span class="sw-mcat-title">${cat.label}</span>
          <span class="sw-mcat-names">${cat.items.map(id => getSw(id).shortName).join(' · ')}</span>
        </button>`).join('');
      mobileIdx.querySelectorAll('[data-mobile-cat]').forEach(btn => {
        btn.addEventListener('click', () => jumpToCategory(btn.dataset.mobileCat));
      });
    }
  }

  function jumpToCategory(catId) {
    activeCatFilter = catId;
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

  function renderGrid() {
    const grid = document.getElementById('swGrid');
    if (!grid) return;
    const items = activeCatFilter === 'all'
      ? SWEETENERS
      : getCat(activeCatFilter).items.map(id => getSw(id));

    grid.innerHTML = items.map(sw => {
      const risk = isMonsoon ? sw.riskMonsoon : sw.riskIdeal;
      return `
        <button type="button" class="sw-card" data-card-open="${sw.id}" aria-label="Inspect ${sw.name}">
          <div class="sw-card-media">
            <img src="${IMG_BASE}${sw.img}" alt="${sw.name}" loading="lazy" decoding="async">
            <span class="sw-fssai-badge ${sw.fssaiType} sw-card-media-badge"><i class="sw-dot"></i>${sw.fssaiTag}</span>
          </div>
          <div class="sw-card-content">
            <div class="sw-card-kicker">${sw.kicker}</div>
            <h3 class="sw-card-name">${sw.name}</h3>
            <p class="sw-card-sub">${sw.sub}</p>
            <div class="sw-card-stats">
              <div><span>Sweet</span><strong>${sw.sweetness}</strong></div>
              <div><span>GI</span><strong>${sw.gi.replace('GI ', '')}</strong></div>
              <div><span>Energy</span><strong>${sw.calories}</strong></div>
            </div>
            <p class="sw-card-desc">${sw.summary}</p>
            <div class="sw-card-foot">
              <span class="sw-risk-${risk.level === 'low' ? 'ok' : risk.level}">${isMonsoon ? '85% RH' : 'Humidity'}: ${risk.label}</span>
              <span class="sw-inspect-cue">Inspect Sheet &rarr;</span>
            </div>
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
    document.body.style.overflow = '';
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
    if (!document.getElementById('swDrawer')?.classList.contains('open')) document.body.style.overflow = '';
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
    document.getElementById('swExplorer')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });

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
    if (e.key === 'Escape') { closeCompareModal(); closeDrawer(); }
    else if (drawerOpen && !modalOpen && e.key === 'ArrowRight') document.getElementById('swNextBtn')?.click();
    else if (drawerOpen && !modalOpen && e.key === 'ArrowLeft') document.getElementById('swPrevBtn')?.click();
  });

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
  buildDiagram();
  renderCategoryTabs();
  renderGrid();
})();
