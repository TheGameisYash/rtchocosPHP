<?php
  $pageTitle = "Chocolate R&D Expert & Chocolate Consultant in India | RT Chocos";
  $pageDescription = "Partner with Aarti Saluja Sahni, chocolate R&D expert and chocolate consultant in India. B2B chocolate formulation, NPD, fat bloom troubleshooting & ingredient R&D.";
  $pageKeywords = "chocolate R&D expert, chocolate consultant, chocolate consultant India, chocolate expert in India, chocolate formulation consultant, chocolate product development, chocolate NPD consultant, bean to bar consultant India, fat bloom troubleshooting, chocolate R&D Mumbai, RT Chocos";
  $pathPrefix = "";
  $canonicalUrl = "https://www.rtchocos.com/work-with-us";
  $schemaType = "WebPage";

  $breadcrumbs = [
      ['name' => 'Home', 'item' => 'https://www.rtchocos.com/'],
      ['name' => 'Work With Us', 'item' => $canonicalUrl]
  ];

  $pageSchema = [
      [
          "@type" => "ProfessionalService",
          "@id" => "https://www.rtchocos.com/work-with-us#service",
          "name" => "RT Chocos Chocolate R&D & Consulting Services",
          "url" => $canonicalUrl,
          "description" => "B2B chocolate R&D, product formulation, new product development (NPD), fat bloom & shelf-life troubleshooting, and ingredient testing led by chocolate R&D expert and chocolate consultant Aarti Saluja Sahni in India.",
          "serviceType" => [
              "Chocolate R&D Consulting",
              "Chocolate Product Formulation",
              "Chocolate New Product Development (NPD)",
              "Fat Bloom & Shelf-Life Troubleshooting",
              "Bean-to-Bar Consulting"
          ],
          "provider" => ["@id" => "https://www.rtchocos.com/#aarti-saluja-sahni"],
          "brand" => ["@id" => "https://www.rtchocos.com/#organization"],
          "areaServed" => [
              "@type" => "Country",
              "name" => "India"
          ],
          "hasOfferCatalog" => [
              "@type" => "OfferCatalog",
              "name" => "Chocolate R&D & Consulting Areas",
              "itemListElement" => [
                  [
                      "@type" => "Offer",
                      "itemOffered" => [
                          "@type" => "Service",
                          "name" => "Chocolate R&D & Product Innovation",
                          "description" => "End-to-end chocolate product architecture, formulation, sensory profiling, and pilot lab prototyping."
                      ]
                  ],
                  [
                      "@type" => "Offer",
                      "itemOffered" => [
                          "@type" => "Service",
                          "name" => "Chocolate Problem Solving & Stability",
                          "description" => "Diagnosing and resolving fat bloom, viscosity drift, tempering issues, texture defects, and shelf-life stability."
                      ]
                  ],
                  [
                      "@type" => "Offer",
                      "itemOffered" => [
                          "@type" => "Service",
                          "name" => "Ingredients & Application Lab",
                          "description" => "Testing novel fats, clean-label sweeteners, botanicals, inclusions, and raw cacao components in chocolate."
                      ]
                  ],
                  [
                      "@type" => "Offer",
                      "itemOffered" => [
                          "@type" => "Service",
                          "name" => "Knowledge & Industry Collaboration",
                          "description" => "Technical advisory, workshops, and collaborative research for chocolate brands, startups, chocolatiers, HoReCa, and academia."
                      ]
                  ]
              ]
          ]
      ]
  ];

  require_once __DIR__ . '/includes/security/form_shield.php';

  $submissionSuccess = false;
  $submissionError = "";

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      require_once 'includes/core/db.php';

      $name    = trim($_POST['name'] ?? '');
      $email   = trim($_POST['email'] ?? '');
      $phone   = trim($_POST['phone'] ?? '');
      $company = trim($_POST['company'] ?? '');
      $service = trim($_POST['service'] ?? '');
      $message = trim($_POST['message'] ?? '');
      $formTs  = trim($_POST['rt_form_ts'] ?? '');

      if (rt_has_honeypot_trip($_POST)) {
          // Silently discard bot trap triggers without saving or notifying
          $submissionSuccess = true;
      } elseif (!rt_verify_form_timing($formTs, 'work_with_us', 2, 86400)) {
          $submissionError = "Your form session expired or was submitted too quickly. Please wait a couple of seconds and submit again.";
      } elseif (!rt_check_ip_rate_limit('work_with_us', 8, 3600)) {
          $submissionError = "Too many inquiry attempts from your network. Please wait a little while or reach us on WhatsApp.";
      } elseif (empty($name) || empty($email) || empty($message)) {
          $submissionError = "Please fill out all required fields (Name, Email, Message).";
      } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
          $submissionError = "Please enter a valid email address.";
      } elseif (($spamErr = rt_is_spam_payload([
          'name' => $name,
          'email' => $email,
          'phone' => $phone,
          'company' => $company,
          'service' => $service,
          'message' => $message
      ])) !== null) {
          $submissionError = $spamErr;
      } else {
          try {
              $pdo = get_db();
              $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, subject, message, created_at) VALUES (:name, :email, :phone, :subject, :message, NOW())");
              $subjectLine = "B2B Consultation: " . ($service ?: "Work With Us") . ($company ? " ($company)" : "");
              $fullMsg = "Company/Brand: " . ($company ?: "N/A") . "\nService Interested: " . ($service ?: "General Inquiry") . "\n\nProject Details:\n" . $message;
              
              $stmt->execute([
                  ':name' => $name,
                  ':email' => $email,
                  ':phone' => $phone,
                  ':subject' => $subjectLine,
                  ':message' => $fullMsg
              ]);

              // Dispatch instant email notification to admin
              require_once __DIR__ . '/includes/core/mailer.php';
              try {
                  send_contact_notification($name, $email, $phone, $subjectLine, $fullMsg, 'Work With Us — B2B Consultation');
              } catch (Exception $mailEx) {
                  error_log("Work With Us email dispatch error: " . $mailEx->getMessage());
              }

              $submissionSuccess = true;
          } catch (Exception $e) {
              $submissionError = "An unexpected error occurred. Please try again or email us directly at hello@rtchocos.com.";
          }
      }
  }

  include $pathPrefix . 'includes/templates/header.php';
?>

<link rel="stylesheet" href="<?php echo $pathPrefix; ?>css/pages/work-with-us.css?v=<?php echo file_exists(__DIR__ . '/css/pages/work-with-us.css') ? filemtime(__DIR__ . '/css/pages/work-with-us.css') : '1'; ?>">

<!-- ================================================================
     WORK WITH US — PAGE CONTENT
     ================================================================ -->
<div id="page-wwu" class="page active" style="padding-top:76px;">

  <!-- ====== 1. HERO ====== -->
  <section class="wwu-hero">
    <!-- Full-bleed background video -->
    <video class="wwu-hero-bg-video" id="wwuHeroVideo" autoplay loop muted playsinline preload="auto" poster="assets/workwithusvid_thumb.jpg">
      <source src="assets/workwithusvid.mp4" type="video/mp4">
      Your browser does not support HTML5 video.
    </video>

    <!-- Luxury Dark Gradient Vignette for perfect text contrast -->
    <div class="wwu-hero-video-overlay" aria-hidden="true"></div>

    <!-- Decorative celestial coordinate web lines -->
    <div class="wwu-hero-bg-lines">
      <svg viewBox="0 0 700 700" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="350" cy="350" r="100" stroke="#d4af37" stroke-width="0.5" opacity="0.35"/>
        <circle cx="350" cy="350" r="200" stroke="#d4af37" stroke-width="0.5" opacity="0.25" stroke-dasharray="3 6"/>
        <circle cx="350" cy="350" r="310" stroke="#d4af37" stroke-width="0.3" opacity="0.18"/>
        <line x1="350" y1="350" x2="350" y2="40" stroke="#d4af37" stroke-width="0.4" opacity="0.25"/>
        <line x1="350" y1="350" x2="620" y2="200" stroke="#d4af37" stroke-width="0.4" opacity="0.25"/>
        <line x1="350" y1="350" x2="630" y2="450" stroke="#d4af37" stroke-width="0.4" opacity="0.25"/>
        <line x1="350" y1="350" x2="440" y2="650" stroke="#d4af37" stroke-width="0.3" opacity="0.2"/>
        <line x1="350" y1="350" x2="180" y2="620" stroke="#d4af37" stroke-width="0.3" opacity="0.2"/>
        <line x1="350" y1="350" x2="70" y2="400" stroke="#d4af37" stroke-width="0.3" opacity="0.15"/>
        <line x1="350" y1="350" x2="120" y2="160" stroke="#d4af37" stroke-width="0.3" opacity="0.15"/>
      </svg>
    </div>

    <div class="wwu-hero-inner">

      <!-- Editorial & Conversion Content -->
      <div class="wwu-hero-text">
        <div class="wwu-hero-tag-pill">
          <span class="pill-dot"></span>
          <span>Work With RT Chocos</span>
        </div>

        <h1>Bring us<br><span class="hl-hero-gold">the question.</span></h1>

        <p class="wwu-hero-sublead">From formulation challenges to new product concepts, we turn ambitious chocolate ideas into commercially viable products.</p>

        <!-- 2x2 Interactive Question Pillars Grid -->
        <div class="wwu-hero-pillars-grid">
          <!-- Card 1: PRODUCT ARCHITECTURE -->
          <div class="hero-pillar-card" onclick="selectCollabArea('R&D & Product Innovation')">
            <div class="hero-card-icon-badge badge-cacao">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 2C7.5 5 4.5 9 4.5 14c0 4.5 3 7.5 7.5 8 4.5-.5 7.5-3.5 7.5-8 0-5-3-9-7.5-12z"/>
                <path d="M12 2v20"/>
                <path d="M8.5 6.5C7 9.5 7 14 8.5 17.5"/>
                <path d="M15.5 6.5C17 9.5 17 14 15.5 17.5"/>
              </svg>
            </div>
            <div class="hero-card-body">
              <div class="hero-card-header">
                <span class="card-icon-tag">PRODUCT ARCHITECTURE</span>
                <span class="card-arrow">&rarr;</span>
              </div>
              <strong>A product to rethink.</strong>
              <p>Formulation, sensory profiling &amp; market repositioning.</p>
            </div>
          </div>

          <!-- Card 2: INGREDIENTS -->
          <div class="hero-pillar-card" onclick="selectCollabArea('Ingredients & Application Lab')">
            <div class="hero-card-icon-badge badge-ingredients">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10 2v5.5L4.4 17.6A2 2 0 0 0 6.1 20h11.8a2 2 0 0 0 1.7-2.4L14 7.5V2"/>
                <line x1="8.5" y1="2" x2="15.5" y2="2"/>
                <line x1="7" y1="15" x2="17" y2="15" stroke-dasharray="2 2"/>
              </svg>
            </div>
            <div class="hero-card-body">
              <div class="hero-card-header">
                <span class="card-icon-tag">INGREDIENTS</span>
                <span class="card-arrow">&rarr;</span>
              </div>
              <strong>An ingredient to explore.</strong>
              <p>Novel fats, clean-label sweeteners &amp; botanicals.</p>
            </div>
          </div>

          <!-- Card 3: STABILITY -->
          <div class="hero-pillar-card" onclick="selectCollabArea('Chocolate Problem Solving')">
            <div class="hero-card-icon-badge badge-stability">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 2.5l8 4.6v9.2l-8 4.6-8-4.6V7.1z"/>
                <path d="M12 2.5v18.4"/>
                <path d="M12 11.7l8-4.6"/>
                <path d="M12 11.7l-8-4.6"/>
                <circle cx="12" cy="11.7" r="1.5" fill="currentColor"/>
              </svg>
            </div>
            <div class="hero-card-body">
              <div class="hero-card-header">
                <span class="card-icon-tag">STABILITY</span>
                <span class="card-arrow">&rarr;</span>
              </div>
              <strong>A problem to solve.</strong>
              <p>Fat bloom, viscosity drift &amp; shelf-life stabilization.</p>
            </div>
          </div>

          <!-- Card 4: INNOVATION -->
          <div class="hero-pillar-card" onclick="selectCollabArea('R&D & Product Innovation')">
            <div class="hero-card-icon-badge badge-innovation">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 18h6"/>
                <path d="M10 22h4"/>
                <path d="M12 2a7 7 0 0 0-7 7c0 2.5 1.2 4.7 3 6l1 3h6l1-3c1.8-1.3 3-3.5 3-6a7 7 0 0 0-7-7z"/>
                <path d="M12 6v3"/>
              </svg>
            </div>
            <div class="hero-card-body">
              <div class="hero-card-header">
                <span class="card-icon-tag">INNOVATION</span>
                <span class="card-arrow">&rarr;</span>
              </div>
              <strong>An idea not tried yet.</strong>
              <p>Translating blue-sky concepts into pilot lab prototypes.</p>
            </div>
          </div>
        </div>

        <!-- Action Buttons & Quick Specs -->
        <div class="wwu-hero-actions-wrap">
          <div class="wwu-hero-actions">
            <button type="button" onclick="openConsultationModal()" class="wwu-hero-btn-gold">
              <span>DISCUSS YOUR IDEA</span>
              <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
            <a href="#collaboration-areas" class="wwu-hero-btn-outline">
              <span>EXPLORE WHAT WE SOLVE</span>
              <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
            </a>
          </div>
          <div class="wwu-hero-trust-strip">
            <span>IDEAS</span>
            <span class="strip-sep">&bull;</span>
            <span>INGREDIENTS</span>
            <span class="strip-sep">&bull;</span>
            <span>SCIENCE</span>
            <span class="strip-sep">&bull;</span>
            <span>REAL-WORLD SOLUTIONS</span>
          </div>
        </div>
      </div>

    </div>

    <!-- Editorial Scientific Video Annotations -->
    <div class="wwu-hero-annotations" aria-hidden="true">
      <div class="wwu-annot-pin pin-dna">
        <span class="annot-dot"></span>
        <svg class="annot-line" width="60" height="40" viewBox="0 0 60 40">
          <polyline points="0,35 25,10 60,10" fill="none" stroke="currentColor" stroke-width="1.2"/>
        </svg>
        <span class="annot-label">INGREDIENTS<br>MATTER</span>
      </div>

      <div class="wwu-annot-pin pin-pod">
        <span class="annot-dot"></span>
        <svg class="annot-line" width="50" height="30" viewBox="0 0 50 30">
          <polyline points="50,25 20,5 0,5" fill="none" stroke="currentColor" stroke-width="1.2"/>
        </svg>
        <span class="annot-label">BETTER<br>CHOCOLATE<br>POSSIBILITIES</span>
      </div>

      <div class="wwu-annot-pin pin-flask">
        <span class="annot-dot"></span>
        <svg class="annot-line" width="50" height="30" viewBox="0 0 50 30">
          <polyline points="0,25 20,5 50,5" fill="none" stroke="currentColor" stroke-width="1.2"/>
        </svg>
        <span class="annot-label">SCIENCE<br>CREATES<br>FLAVOR</span>
      </div>
    </div>

    <!-- Floating Video Controls in Bottom Right of Hero -->
    <div class="wwu-hero-video-bar">
      <div class="wwu-video-badge">
        <span class="radar-beacon"></span>
        <span>Chocolate R&amp;D Lab</span>
      </div>
      <div class="wwu-video-ctrls">
        <button type="button" class="wwu-video-ctrl-btn" id="wwuVidPlayBtn" onclick="toggleWwuVideoPlay()" title="Play / Pause" aria-label="Toggle Playback">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" id="wwuVidPauseIcon"><rect x="6" y="4" width="4" height="16" rx="1"></rect><rect x="14" y="4" width="4" height="16" rx="1"></rect></svg>
          <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" id="wwuVidPlayIcon" style="display:none;"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
        </button>
        <button type="button" class="wwu-video-ctrl-btn" id="wwuVidMuteBtn" onclick="toggleWwuVideoSound()" title="Mute / Unmute" aria-label="Toggle Audio">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="wwuVidMutedIcon"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" fill="currentColor"></polygon><line x1="23" y1="9" x2="17" y2="15"></line><line x1="17" y1="9" x2="23" y2="15"></line></svg>
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="wwuVidSoundIcon" style="display:none;"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" fill="currentColor"></polygon><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path></svg>
        </button>
      </div>
    </div>
  </section>


  <!-- ====== 3. WHERE SHOULD WE BEGIN ====== -->
  <section class="wwu-begin">
    <div class="wwu-begin-header">
      <!-- Title with horizontal rule lines -->
      <div class="wwu-heading-rule">
        <span class="rule-line"></span>
        <h2 class="rule-title">WHERE SHOULD WE BEGIN?</h2>
        <span class="rule-line"></span>
      </div>
      <p>Choose the starting point that best describes what you'd like to explore.</p>
    </div>

    <div class="wwu-begin-grid">
      <!-- Card 1 -->
      <div class="wwu-card">
        <div class="card-icon">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
        <h4>I Have a Problem</h4>
        <div class="card-desc">Something isn't working.</div>
        <div class="card-tags">
          <span>Bloom</span><span>Viscosity</span><span>Texture</span>
          <span>Shelf life</span><span>Processing</span><span>Formulation</span>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="wwu-card">
        <div class="card-icon">
          <svg viewBox="0 0 24 24"><path d="M12 2a7 7 0 0 1 7 7c0 2.5-1.3 4.7-3.5 6-.3.2-.5.5-.5.9V17H9v-1.1c0-.4-.2-.7-.5-.9C6.3 13.7 5 11.5 5 9a7 7 0 0 1 7-7z"/><line x1="9" y1="21" x2="15" y2="21"/></svg>
        </div>
        <h4>I Have an Idea</h4>
        <div class="card-desc">Something doesn't exist yet.</div>
        <div class="card-tags">
          <span>New product</span><span>New format</span>
          <span>Flavour</span><span>Concept</span><span>Experience</span>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="wwu-card">
        <div class="card-icon">
          <svg viewBox="0 0 24 24"><path d="M10 2v5.5L4.4 17.6A2 2 0 0 0 6.1 20h11.8a2 2 0 0 0 1.7-2.4L14 7.5V2"/><line x1="8.5" y1="2" x2="15.5" y2="2"/></svg>
        </div>
        <h4>I Have an Ingredient</h4>
        <div class="card-desc">Something worth testing.</div>
        <div class="card-tags">
          <span>Ingredient</span><span>Inclusion</span><span>Cocoa component</span>
          <span>Functional ingredient</span><span>Raw material</span>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="wwu-card">
        <div class="card-icon">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
        </div>
        <h4>I Have a Question</h4>
        <div class="card-desc">Something I want to understand.</div>
        <div class="card-tags">
          <span>Research</span><span>Education</span><span>Experimentation</span>
          <span>Industry knowledge</span><span>R&D thinking</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ====== 4. FIVE COLLABORATION AREAS ====== -->
  <section class="wwu-areas" id="collaboration-areas">
    <div class="wwu-areas-inner">

      <!-- Left Column: Vision & Command -->
      <div class="wwu-areas-left">
        <div class="wwu-tag-pill">
          <span class="pill-dot"></span>
          <span>COLLABORATION FRAMEWORK</span>
        </div>
        <h2>Different Needs.<br><span class="hl-gold">One Collaborative</span><br>Mindset.</h2>
        <p class="wwu-areas-desc">
          Five ways we collaborate with you.<br>
          Many outcomes we can create together.
        </p>
        
        

        <button type="button" onclick="openConsultationModal()" class="wwu-btn-areas-cta">
          <span>SEE HOW WE COLLABORATE</span>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </button>
      </div>

      <!-- Desktop Radial Orbital Hub (Rendered on >= 880px) -->
      <div class="wwu-diagram-stage">
        
        <!-- SVG Orbit Rings, Radial Glow Rays and Connection Lines -->
        <svg class="wwu-orbital-svg" viewBox="0 0 680 460" fill="none" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <linearGradient id="spokeGradGold" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#d4af37" stop-opacity="0.9"/>
              <stop offset="100%" stop-color="#8b5a2b" stop-opacity="0.35"/>
            </linearGradient>
            <radialGradient id="dockGlow" cx="50%" cy="50%" r="50%">
              <stop offset="0%" stop-color="#d4af37" stop-opacity="0.8"/>
              <stop offset="100%" stop-color="#d4af37" stop-opacity="0"/>
            </radialGradient>
          </defs>

          <!-- Outer faint guide ring -->
          <circle cx="340" cy="230" r="205" stroke="#d4af37" stroke-width="0.8" stroke-opacity="0.16" stroke-dasharray="4 6"/>
          
          <!-- Main Orbital Track (Rotating) -->
          <g class="wwu-orbit-dash">
            <circle cx="340" cy="230" r="148" stroke="#8b5a2b" stroke-width="1.2" stroke-opacity="0.22" stroke-dasharray="5 5"/>
          </g>

          <!-- Inner pulse halo ring -->
          <circle cx="340" cy="230" r="60" stroke="#d4af37" stroke-width="1" stroke-opacity="0.35" stroke-dasharray="2 4"/>

          <!-- 5 Radial Connector Spokes with Gold Gradients -->
          <!-- Top: to Card 1 (Create) -->
          <line id="spoke-1" x1="340" y1="181" x2="340" y2="98" stroke="url(#spokeGradGold)" stroke-width="1.5" stroke-dasharray="3 3"/>
          <circle cx="340" cy="98" r="7" fill="url(#dockGlow)"/>
          <circle cx="340" cy="98" r="3" fill="#d4af37"/>

          <!-- Top-Right: to Card 2 (Solve) -->
          <line id="spoke-2" x1="380" y1="201" x2="484" y2="117" stroke="url(#spokeGradGold)" stroke-width="1.5" stroke-dasharray="3 3"/>
          <circle cx="484" cy="117" r="7" fill="url(#dockGlow)"/>
          <circle cx="484" cy="117" r="3" fill="#d4af37"/>

          <!-- Bottom-Right: to Card 3 (Explore) -->
          <line id="spoke-3" x1="380" y1="259" x2="469" y2="365" stroke="url(#spokeGradGold)" stroke-width="1.5" stroke-dasharray="3 3"/>
          <circle cx="469" cy="365" r="7" fill="url(#dockGlow)"/>
          <circle cx="469" cy="365" r="3" fill="#d4af37"/>

          <!-- Bottom-Left: to Card 4 (Connect) -->
          <line id="spoke-4" x1="300" y1="259" x2="211" y2="365" stroke="url(#spokeGradGold)" stroke-width="1.5" stroke-dasharray="3 3"/>
          <circle cx="211" cy="365" r="7" fill="url(#dockGlow)"/>
          <circle cx="211" cy="365" r="3" fill="#d4af37"/>

          <!-- Top-Left: to Card 5 (Learn) -->
          <line id="spoke-5" x1="300" y1="201" x2="196" y2="117" stroke="url(#spokeGradGold)" stroke-width="1.5" stroke-dasharray="3 3"/>
          <circle cx="196" cy="117" r="7" fill="url(#dockGlow)"/>
          <circle cx="196" cy="117" r="3" fill="#d4af37"/>
        </svg>

        <!-- Center Core: THE QUESTION (Interactive Reactive Nucleus) -->
        <div class="wwu-diagram-center" id="orbital-nucleus">
          <div class="dc-pulse-ring"></div>
          
          <span class="dc-title" id="nucleus-title">THE<br>QUESTION</span>
          <span class="dc-sub" id="nucleus-sub">Curiosity starts here</span>
        </div>

        <!-- Node 1: CREATE -->
        <div class="wwu-area-card card-create" 
             onmouseenter="highlightHubNode(1, '01 • CREATE', 'R&amp;D LAB', 'Custom prototypes & trials')"
             onmouseleave="resetHubNode()"
             onclick="selectCollabArea('R&D & Product Innovation')">
          <div class="card-head">
            <div class="area-icon">
              <svg viewBox="0 0 24 24"><path d="M12 2a7 7 0 0 1 7 7c0 2.5-1.3 4.7-3.5 6V17H9v-2c-2.2-1.3-3.5-3.5-3.5-6a7 7 0 0 1 7-7z"/><line x1="9" y1="21" x2="15" y2="21"/></svg>
            </div>
            <div>
              <span class="area-label">01 • CREATE</span>
            </div>
          </div>
          <h4>R&amp;D &amp; Product Innovation</h4>
          <p>Concept to prototypes, formulation, fat matrices, flavour design &amp; sensory trials.</p>
          <span class="card-action">Select Area →</span>
        </div>

        <!-- Node 2: SOLVE -->
        <div class="wwu-area-card card-solve" 
             onmouseenter="highlightHubNode(2, '02 • SOLVE', 'DEFECT LAB', 'Root cause diagnostics')"
             onmouseleave="resetHubNode()"
             onclick="selectCollabArea('Chocolate Problem Solving')">
          <div class="card-head">
            <div class="area-icon">
              <svg viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
            </div>
            <div>
              <span class="area-label">02 • SOLVE</span>
            </div>
          </div>
          <h4>Chocolate Problem Solving</h4>
          <p>Root cause investigation for bloom, viscosity, tempering &amp; shelf-life defects.</p>
          <span class="card-action">Select Area →</span>
        </div>

        <!-- Node 3: EXPLORE -->
        <div class="wwu-area-card card-explore" 
             onmouseenter="highlightHubNode(3, '03 • EXPLORE', 'NOVEL LAB', 'Functional ingredients')"
             onmouseleave="resetHubNode()"
             onclick="selectCollabArea('Ingredients & Application Lab')">
          <div class="card-head">
            <div class="area-icon">
              <svg viewBox="0 0 24 24"><path d="M10 2v5.5L4.4 17.6A2 2 0 0 0 6.1 20h11.8a2 2 0 0 0 1.7-2.4L14 7.5V2"/><line x1="8.5" y1="2" x2="15.5" y2="2"/></svg>
            </div>
            <div>
              <span class="area-label">03 • EXPLORE</span>
            </div>
          </div>
          <h4>Ingredients &amp; Application Lab</h4>
          <p>Testing novel inclusions, fats, alternative sugars &amp; functional cacao botanicals.</p>
          <span class="card-action">Select Area →</span>
        </div>

        <!-- Node 4: CONNECT -->
        <div class="wwu-area-card card-connect" 
             onmouseenter="highlightHubNode(4, '04 • CONNECT', 'COLLAB HUB', 'Strategic partnerships')"
             onmouseleave="resetHubNode()"
             onclick="selectCollabArea('Knowledge & Industry Collaboration')">
          <div class="card-head">
            <div class="area-icon">
              <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div>
              <span class="area-label">04 • CONNECT</span>
            </div>
          </div>
          <h4>Knowledge &amp; Industry Collabs</h4>
          <p>Joint research, roundtables, technical publishing &amp; strategic brand partnerships.</p>
          <span class="card-action">Select Area →</span>
        </div>

        <!-- Node 5: LEARN -->
        <div class="wwu-area-card card-learn" 
             onmouseenter="highlightHubNode(5, '05 • LEARN', 'ACADEMY', 'Formulation & rheology')"
             onmouseleave="resetHubNode()"
             onclick="selectCollabArea('Education & Masterclasses')">
          <div class="card-head">
            <div class="area-icon">
              <svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            </div>
            <div>
              <span class="area-label">05 • LEARN</span>
            </div>
          </div>
          <h4>Education &amp; Masterclasses</h4>
          <p>Deep-dive masterclasses on chocolate rheology, crystallization &amp; formulation.</p>
          <span class="card-action">Select Area →</span>
        </div>

      </div>

      <!-- Mobile Flow & Stepper Architecture (Rendered on screens < 880px) -->
      <div class="wwu-mobile-areas-flow">
        <!-- Mobile Center Badge -->
        <div class="wwu-mob-center-badge">
          <span class="mob-badge-tag">THE NUCLEUS</span>
          <h3 class="mob-badge-title">THE QUESTION</h3>
          <span class="mob-badge-desc">Curiosity is the starting point.</span>
        </div>

        <!-- Mobile Stepper Cards -->
        <div class="wwu-mob-cards-list">
          <div class="wwu-mob-card" onclick="selectCollabArea('R&D & Product Innovation')">
            <div class="mob-card-side">
              <div class="mob-icon"><svg viewBox="0 0 24 24"><path d="M12 2a7 7 0 0 1 7 7c0 2.5-1.3 4.7-3.5 6V17H9v-2c-2.2-1.3-3.5-3.5-3.5-6a7 7 0 0 1 7-7z"/><line x1="9" y1="21" x2="15" y2="21"/></svg></div>
            </div>
            <div class="mob-card-content">
              <span class="mob-tag">01 • CREATE</span>
              <h4>R&amp;D &amp; Product Innovation</h4>
              <p>Concept to working prototypes, formulation, fat matrices, flavour design &amp; sensory trials.</p>
              <span class="mob-btn">Explore &amp; Inquire →</span>
            </div>
          </div>

          <div class="wwu-mob-card" onclick="selectCollabArea('Chocolate Problem Solving')">
            <div class="mob-card-side">
              <div class="mob-icon"><svg viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg></div>
            </div>
            <div class="mob-card-content">
              <span class="mob-tag">02 • SOLVE</span>
              <h4>Chocolate Problem Solving</h4>
              <p>Root cause investigation for bloom, viscosity, tempering &amp; shelf-life defects.</p>
              <span class="mob-btn">Explore &amp; Inquire →</span>
            </div>
          </div>

          <div class="wwu-mob-card" onclick="selectCollabArea('Ingredients & Application Lab')">
            <div class="mob-card-side">
              <div class="mob-icon"><svg viewBox="0 0 24 24"><path d="M10 2v5.5L4.4 17.6A2 2 0 0 0 6.1 20h11.8a2 2 0 0 0 1.7-2.4L14 7.5V2"/><line x1="8.5" y1="2" x2="15.5" y2="2"/></svg></div>
            </div>
            <div class="mob-card-content">
              <span class="mob-tag">03 • EXPLORE</span>
              <h4>Ingredients &amp; Application Lab</h4>
              <p>Testing novel inclusions, fats, alternative sugars &amp; functional cacao botanicals.</p>
              <span class="mob-btn">Explore &amp; Inquire →</span>
            </div>
          </div>

          <div class="wwu-mob-card" onclick="selectCollabArea('Knowledge & Industry Collaboration')">
            <div class="mob-card-side">
              <div class="mob-icon"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
            </div>
            <div class="mob-card-content">
              <span class="mob-tag">04 • CONNECT</span>
              <h4>Knowledge &amp; Industry Collabs</h4>
              <p>Joint research, roundtables, technical publishing &amp; strategic brand partnerships.</p>
              <span class="mob-btn">Explore &amp; Inquire →</span>
            </div>
          </div>

          <div class="wwu-mob-card" onclick="selectCollabArea('Education & Masterclasses')">
            <div class="mob-card-side">
              <div class="mob-icon"><svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></div>
            </div>
            <div class="mob-card-content">
              <span class="mob-tag">05 • LEARN</span>
              <h4>Education &amp; Masterclasses</h4>
              <p>Deep-dive masterclasses on chocolate rheology, crystallization &amp; formulation.</p>
              <span class="mob-btn">Explore &amp; Inquire →</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>


  <!-- ====== 5. WE COLLABORATE ACROSS THE CHOCOLATE ECOSYSTEM ====== -->
  <section class="wwu-ecosystem-section" id="who-we-work-with">
    <!-- Subtle Botanical Sketch Accents on Left & Right -->
    <img src="assets/cacao_botanical_sketch.jpg" alt="" class="wwu-eco-sketch-left" />
    <img src="assets/cacao_botanical_sketch.jpg" alt="" class="wwu-eco-sketch-right" />

    <div class="wwu-ecosystem-inner">
      <h2 class="wwu-ecosystem-heading">WE COLLABORATE ACROSS THE CHOCOLATE ECOSYSTEM</h2>

      <!-- 7-Column Enclosed Box Grid -->
      <div class="wwu-ecosystem-grid">
        
        <!-- 1. Brands & Manufacturers -->
        <div class="wwu-eco-card" onclick="openConsultationModal('Brands & Manufacturers')">
          <div class="wwu-eco-icon">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 26V13l6 4V11l7 5V7l8 6v13H5z"/>
              <path d="M9 26v-4M15 26v-4M21 26v-4"/>
            </svg>
          </div>
          <span class="wwu-eco-label">BRANDS &amp; MANUFACTURERS</span>
        </div>

        <!-- 2. Ingredient Companies -->
        <div class="wwu-eco-card" onclick="openConsultationModal('Ingredient Companies')">
          <div class="wwu-eco-icon">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M6 26C6 26 8 13 18 7c7-4 8-1 8-1s3 1 0 8c-6 10-20 12-20 12z"/>
              <path d="M6 26c4-6 10-12 16-15"/>
            </svg>
          </div>
          <span class="wwu-eco-label">INGREDIENT COMPANIES</span>
        </div>

        <!-- 3. R&D & Product Developers -->
        <div class="wwu-eco-card" onclick="openConsultationModal('R&D & Product Developers')">
          <div class="wwu-eco-icon">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 4v7L5.5 24A2 2 0 0 0 7.2 27h17.6a2 2 0 0 0 1.7-3L20 11V4"/>
              <line x1="10" y1="4" x2="22" y2="4"/>
              <path d="M9 20h14"/>
              <circle cx="16" cy="18" r="1.5"/>
              <path d="M22 6l3-2M23 10l3 1"/>
            </svg>
          </div>
          <span class="wwu-eco-label">R&amp;D &amp; PRODUCT DEVELOPERS</span>
        </div>

        <!-- 4. Chocolatiers & Chefs -->
        <div class="wwu-eco-card" onclick="openConsultationModal('Chocolatiers & Chefs')">
          <div class="wwu-eco-icon">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M8 24l7-7"/>
              <path d="M13 15c-1.5-1.5-1-4.5 1-6.5s5-2.5 6.5-1 1 4.5-1 6.5-5 2.5-6.5 1z"/>
              <path d="M16 12c-0.8-0.8-0.5-2.5 0.5-3.5s2.7-1.3 3.5-0.5 0.5 2.5-0.5 3.5-2.7 1.3-3.5 0.5z"/>
              <path d="M6 26l3-3"/>
            </svg>
          </div>
          <span class="wwu-eco-label">CHOCOLATIERS &amp; CHEFS</span>
        </div>

        <!-- 5. Startups & Founders -->
        <div class="wwu-eco-card" onclick="openConsultationModal('Startups & Founders')">
          <div class="wwu-eco-icon">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M19.5 5.5C18 7 14 11 12.5 15.5l4 4c4.5-1.5 8.5-5.5 10-7 1.5-1.5 1-4-1-6s-4.5-2.5-6-1z"/>
              <path d="M12.5 15.5L7 17l4 4-1.5 5.5 5.5-1.5 4 4 1.5-5.5"/>
              <circle cx="19" cy="13" r="1.5"/>
            </svg>
          </div>
          <span class="wwu-eco-label">STARTUPS &amp; FOUNDERS</span>
        </div>

        <!-- 6. Researchers & Academia -->
        <div class="wwu-eco-card" onclick="openConsultationModal('Researchers & Academia')">
          <div class="wwu-eco-icon">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 12l12-6 12 6-12 6-12-6z"/>
              <path d="M8 14.5v7c0 2 3.5 4.5 8 4.5s8-2.5 8-4.5v-7"/>
              <path d="M28 12v9"/>
            </svg>
          </div>
          <span class="wwu-eco-label">RESEARCHERS &amp; ACADEMIA</span>
        </div>

        <!-- 7. Hotels & Horeca -->
        <div class="wwu-eco-card" onclick="openConsultationModal('Hotels & Horeca')">
          <div class="wwu-eco-icon">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 23h22"/>
              <path d="M7 23c0-6 4-11 9-11s9 5 9 11"/>
              <circle cx="16" cy="10" r="1.5"/>
              <line x1="4" y1="26" x2="28" y2="26"/>
            </svg>
          </div>
          <span class="wwu-eco-label">HOTELS &amp; HORECA</span>
        </div>

      </div>

      <p class="wwu-ecosystem-footer-note">If your world touches chocolate, we can create value together.</p>
    </div>
  </section>

  <div id="consultation-modal" class="wwu-modal-backdrop" aria-hidden="true" onclick="handleModalBackdropClick(event)">
    <div class="wwu-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="modal-title">
      
      <!-- Close Button -->
      <button class="wwu-modal-close" onclick="closeConsultationModal()" aria-label="Close Consultation Form">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>

      <div class="wwu-form-card">
        <span class="wwu-tag">GET STARTED</span>
        <h2 id="modal-title">Start a Conversation</h2>
        <p class="wwu-form-subtitle">Tell us about your challenge, idea, or question. We'll review it and get back to you with how we can help.</p>

        <?php if ($submissionSuccess): ?>
          <div class="alert-ok">✓ Thank you! Your inquiry has been received. We will get in touch with you within 24 hours.</div>
        <?php elseif (!empty($submissionError)): ?>
          <div class="alert-err"><?php echo htmlspecialchars($submissionError); ?></div>
        <?php endif; ?>

        <form method="POST" action="work-with-us.php" id="inquiry-form">
          <?php echo rt_form_shield_fields('work_with_us'); ?>
          <div class="form-grid">
            <div class="form-row">
              <div>
                <label>Your Full Name *</label>
                <input type="text" name="name" required placeholder="e.g. Aarti Sahni" />
              </div>
              <div>
                <label>Work Email Address *</label>
                <input type="email" name="email" required placeholder="name@company.com" />
              </div>
            </div>
            <div class="form-row">
              <div>
                <label>Phone / WhatsApp</label>
                <input type="text" name="phone" placeholder="+91 98765 43210" />
              </div>
              <div>
                <label>Company / Brand Name</label>
                <input type="text" name="company" placeholder="e.g. Artisan Cacao Ltd." />
              </div>
            </div>
            <div>
              <label>Primary Area of Interest</label>
              <select name="service" id="modal-service-select">
                <option value="R&D & Product Innovation">🔬 R&D &amp; Product Innovation</option>
                <option value="Chocolate Problem Solving">🧩 Chocolate Problem Solving</option>
                <option value="Ingredients & Application Lab">⚗️ Ingredients &amp; Application Lab</option>
                <option value="Education & Masterclasses">🎓 Education &amp; Masterclasses</option>
                <option value="Knowledge & Industry Collaboration">🤝 Knowledge &amp; Industry Collaboration</option>
                <option value="General Inquiry">✨ General Inquiry</option>
              </select>
            </div>
            <div>
              <label>Describe Your Challenge or Question *</label>
              <textarea name="message" rows="4" required placeholder="What's the question you're trying to answer? Tell us about the product, formulation, or idea you're working on..."></textarea>
            </div>
            <div style="text-align:center; margin-top:8px;">
              <button type="submit" class="form-submit-btn">Submit Inquiry →</button>
            </div>
          </div>
        </form>
      </div>

    </div>
  </div>

</div>

<script>window.WORK_WITH_US_HAS_STATUS = <?php echo ($submissionSuccess || !empty($submissionError)) ? 'true' : 'false'; ?>;</script>
<script src="<?php echo $pathPrefix; ?>js/pages/work-with-us.js?v=<?php echo file_exists(__DIR__ . '/js/pages/work-with-us.js') ? filemtime(__DIR__ . '/js/pages/work-with-us.js') : '1'; ?>"></script>

<?php
  include $pathPrefix . 'includes/templates/footer.php';
?>
