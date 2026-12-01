<?php
// includes/data/workshops_data.php - Dynamic DB-backed workshops helper + static offline fallback

$defaultWorkshops = [
    [
        'id' => 1,
        'slug' => 'artisan-chocolate-truffles-ganache',
        'title' => "Artisan Chocolate Truffles & Ganache",
        'subtitle' => "Master silky chocolate emulsions, botanical infusions, and classic hand-rolled finishes.",
        'level' => "Beginner to Intermediate",
        'category' => "Practical",
        'mode' => "Online (Live Zoom)",
        'duration' => "1 Day",
        'schedule_date' => "",
        'location' => "Live Interactive Zoom + Toolkit Guide",
        'price' => 4999.00,
        'price_label' => "Coming Soon",
        'status' => "coming-soon",
        'max_seats' => 20,
        'booked_seats' => 0,
        'waitlist_count' => 0,
        'image' => "assets/truffle_workshop.png",
        'description' => "Learn how fat, water, and cacao solids behave inside ganache emulsions so your truffles stay shelf-stable, glossy, and velvety without splitting.",
        'outcomes' => [
            "Hand-rolling & coating classic truffles",
            "Infusing ganache with spices, herbs & citrus",
            "Controlling fat & water emulsion in fillings",
            "Piping & decoration techniques for an artisan finish"
        ],
        'is_featured' => 1,
        'sort_order' => 1,
        'is_active' => 1
    ],
    [
        'id' => 2,
        'slug' => 'science-of-tempering-cocoa-crystallization',
        'title' => "The Science of Tempering & Cocoa Crystallization",
        'subtitle' => "Dial in Form V beta crystals for mirror snap, glossy sheen, and zero fat bloom.",
        'level' => "Intermediate to Advanced",
        'category' => "Science",
        'mode' => "Hybrid (Studio + Live Stream)",
        'duration' => "1 Day (Masterclass)",
        'schedule_date' => "",
        'location' => "RT Chocos Studio, Mumbai & Live Zoom",
        'price' => 6499.00,
        'price_label' => "Coming Soon",
        'status' => "coming-soon",
        'max_seats' => 15,
        'booked_seats' => 0,
        'waitlist_count' => 0,
        'image' => "assets/tempering_workshop.png",
        'description' => "Deep dive into cocoa butter polymorphism, time-temperature crystallization curves, and practical troubleshooting for seeding, tabling, and moulding.",
        'outcomes' => [
            "Cocoa butter crystal polymorphism (Forms I-VI)",
            "Reading & controlling seed tempering curves",
            "Water activity (aw) & shelf-life thermodynamics",
            "Emulsification ratio math for silky ganache"
        ],
        'is_featured' => 1,
        'sort_order' => 2,
        'is_active' => 1
    ],
    [
        'id' => 3,
        'slug' => 'mastering-artisan-bonbons-cocoa-painting',
        'title' => "Mastering Artisan Bonbons & Cocoa Painting",
        'subtitle' => "Build thin polycarbonate shells, multi-layered cores, and vibrant colored cocoa butter finishes.",
        'level' => "Advanced Masterclass",
        'category' => "Artisan",
        'mode' => "In-Studio (Mumbai)",
        'duration' => "3 Days",
        'schedule_date' => "",
        'location' => "RT Chocos Academy Studio, Mumbai",
        'price' => 14999.00,
        'price_label' => "Coming Soon",
        'status' => "coming-soon",
        'max_seats' => 12,
        'booked_seats' => 0,
        'waitlist_count' => 0,
        'image' => "assets/bonbon_workshop.png",
        'description' => "Three days of intensive confectionery artistry covering polycarbonate mould prep, colored cocoa butter spraying, layered caramels and fruit gelées, and crisp capping.",
        'outcomes' => [
            "Colored cocoa butter & airbrushing basics",
            "Moulding & achieving flawless glossy shells",
            "Layered fillings: caramels, gelées & duos",
            "Troubleshooting cracks, dullness & defects"
        ],
        'is_featured' => 1,
        'sort_order' => 3,
        'is_active' => 1
    ]
];

/**
 * Ensures the `workshops` and `workshop_bookings` tables exist and seeds initial defaults if empty.
 */
function ensure_workshops_schema(PDO $pdo) {
    static $initialized = false;
    if ($initialized) {
        return;
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS workshops (
        id INT AUTO_INCREMENT PRIMARY KEY,
        slug VARCHAR(255) NOT NULL UNIQUE,
        title VARCHAR(255) NOT NULL,
        subtitle VARCHAR(350) DEFAULT '',
        level VARCHAR(120) NOT NULL DEFAULT 'All Levels',
        category VARCHAR(100) NOT NULL DEFAULT 'Practical',
        mode VARCHAR(80) NOT NULL DEFAULT 'Online (Live Zoom)',
        duration VARCHAR(100) NOT NULL DEFAULT '1 Day',
        schedule_date VARCHAR(180) DEFAULT '',
        location VARCHAR(255) DEFAULT 'Live Interactive Zoom',
        price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        price_label VARCHAR(100) DEFAULT 'Coming Soon',
        status ENUM('open','coming-soon','full','archived') NOT NULL DEFAULT 'coming-soon',
        max_seats INT NOT NULL DEFAULT 20,
        image VARCHAR(500) DEFAULT 'assets/truffle_workshop.png',
        description TEXT NULL,
        outcomes_json TEXT NULL,
        is_featured TINYINT(1) NOT NULL DEFAULT 1,
        sort_order INT NOT NULL DEFAULT 0,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_workshop_active_status (is_active, status, sort_order)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS workshop_bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        booking_ref VARCHAR(50) NOT NULL UNIQUE,
        workshop_id INT NOT NULL,
        workshop_title VARCHAR(255) NOT NULL,
        booking_type ENUM('booking','waitlist') NOT NULL DEFAULT 'booking',
        attendee_name VARCHAR(150) DEFAULT '',
        attendee_email VARCHAR(255) NOT NULL,
        attendee_phone VARCHAR(40) DEFAULT '',
        seats INT NOT NULL DEFAULT 1,
        amount_total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        status ENUM('pending','confirmed','cancelled','waitlist') NOT NULL DEFAULT 'confirmed',
        notes TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_wb_workshop_status (workshop_id, booking_type, status),
        INDEX idx_wb_email (attendee_email),
        INDEX idx_wb_created (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    $count = (int)$pdo->query("SELECT COUNT(*) FROM workshops")->fetchColumn();
    if ($count === 0) {
        global $defaultWorkshops;
        $stmt = $pdo->prepare("INSERT INTO workshops (
            slug, title, subtitle, level, category, mode, duration, schedule_date, location,
            price, price_label, status, max_seats, image, description, outcomes_json,
            is_featured, sort_order, is_active
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        foreach ($defaultWorkshops as $w) {
            $stmt->execute([
                $w['slug'],
                $w['title'],
                $w['subtitle'],
                $w['level'],
                $w['category'],
                $w['mode'],
                $w['duration'],
                $w['schedule_date'],
                $w['location'],
                $w['price'],
                $w['price_label'],
                $w['status'],
                $w['max_seats'],
                $w['image'],
                $w['description'],
                json_encode($w['outcomes'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                $w['is_featured'],
                $w['sort_order'],
                $w['is_active']
            ]);
        }
    }

    $initialized = true;
}

/**
 * Normalizes a database row from `workshops` into the card/API shape.
 */
function normalize_workshop_row(array $row) {
    $outcomes = [];
    if (!empty($row['outcomes']) && is_array($row['outcomes'])) {
        $outcomes = $row['outcomes'];
    } elseif (!empty($row['outcomes_json'])) {
        $decoded = json_decode($row['outcomes_json'], true);
        if (is_array($decoded)) {
            $outcomes = array_values(array_filter(array_map('trim', $decoded), function($v) {
                return $v !== '';
            }));
        }
    }

    $maxSeats = (int)($row['max_seats'] ?? 0);
    $bookedSeats = (int)($row['booked_seats'] ?? 0);
    $availableSeats = $maxSeats > 0 ? max(0, $maxSeats - $bookedSeats) : 99;

    $row['id'] = (int)$row['id'];
    $row['price'] = (float)($row['price'] ?? 0);
    $row['max_seats'] = $maxSeats;
    $row['booked_seats'] = $bookedSeats;
    $row['available_seats'] = $availableSeats;
    $row['waitlist_count'] = (int)($row['waitlist_count'] ?? 0);
    $row['is_featured'] = (int)($row['is_featured'] ?? 0);
    $row['sort_order'] = (int)($row['sort_order'] ?? 0);
    $row['is_active'] = (int)($row['is_active'] ?? 1);
    $row['outcomes'] = $outcomes;
    $row['effective_status'] = get_effective_workshop_status($row);
    $row['formatted_price'] = format_workshop_price($row);

    return $row;
}

/**
 * Resolves effective public status (automatically marks 'full' when limited seats run out).
 */
function get_effective_workshop_status(array $w) {
    $status = $w['status'] ?? 'coming-soon';
    if ($status === 'open') {
        $maxSeats = (int)($w['max_seats'] ?? 0);
        $bookedSeats = (int)($w['booked_seats'] ?? 0);
        if ($maxSeats > 0 && $bookedSeats >= $maxSeats) {
            return 'full';
        }
    }
    return $status;
}

/**
 * Formats workshop price label cleanly in INR or custom Coming Soon label.
 */
function format_workshop_price(array $w) {
    $effStatus = get_effective_workshop_status($w);
    $customLabel = trim((string)($w['price_label'] ?? ''));
    if ($effStatus === 'coming-soon') {
        return $customLabel !== '' ? $customLabel : 'Coming Soon';
    }
    $price = (float)($w['price'] ?? 0);
    if ($price > 0) {
        $formatted = (fmod($price, 1.0) == 0.0) ? number_format($price, 0) : number_format($price, 2);
        return '₹' . $formatted;
    }
    return $customLabel !== '' && strtolower($customLabel) !== 'coming soon' ? $customLabel : 'Free / RSVP';
}

/**
 * Fetches active workshops for the public storefront / homepage with JSON caching & aggregated booking counts.
 */
function get_public_workshops($pdo = null, $featuredOnly = false) {
    global $defaultWorkshops;
    require_once dirname(__DIR__) . '/storage/blog-cache.php';
    $cacheKey = $featuredOnly ? 'featured' : 'all';

    // 1. Check disk cache first (avoids DB connection and DDL overhead on public traffic)
    $cached = get_cached_public_workshops($cacheKey, 1800);
    if (is_array($cached) && !empty($cached)) {
        return $cached;
    }

    try {
        if (!$pdo instanceof PDO) {
            if (!function_exists('get_db')) {
                require_once dirname(__DIR__) . '/core/db.php';
            }
            $pdo = get_db();
        }

        $where = "w.is_active = 1 AND w.status != 'archived'";
        if ($featuredOnly) {
            $where .= " AND w.is_featured = 1";
        }

        $sql = "SELECT w.*,
                COALESCE(SUM(CASE WHEN wb.booking_type = 'booking' AND wb.status IN ('pending', 'confirmed') THEN wb.seats ELSE 0 END), 0) AS booked_seats,
                COALESCE(SUM(CASE WHEN wb.booking_type = 'waitlist' THEN 1 ELSE 0 END), 0) AS waitlist_count
            FROM workshops w
            LEFT JOIN workshop_bookings wb ON wb.workshop_id = w.id
            WHERE {$where}
            GROUP BY w.id
            ORDER BY w.is_featured DESC, w.sort_order ASC, w.id ASC";

        try {
            $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $sqlEx) {
            // Only create/seed schema automatically if tables are missing (SQLSTATE 42S02)
            if ($sqlEx->getCode() === '42S02' || strpos($sqlEx->getMessage(), '1146') !== false) {
                ensure_workshops_schema($pdo);
                $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
            } else {
                throw $sqlEx;
            }
        }

        if (empty($rows) && $featuredOnly) {
            return get_public_workshops($pdo, false);
        }

        $result = [];
        foreach ($rows as $row) {
            $result[] = normalize_workshop_row($row);
        }
        if (!empty($result)) {
            cache_public_workshops($cacheKey, $result);
            return $result;
        }
    } catch (Throwable $e) {
        error_log("get_public_workshops DB fallback: " . $e->getMessage());
        $stale = get_cached_public_workshops($cacheKey, PHP_INT_MAX);
        if (is_array($stale) && !empty($stale)) {
            return $stale;
        }
    }

    $fallback = [];
    foreach ($defaultWorkshops as $w) {
        $fallback[] = normalize_workshop_row($w);
    }
    return $fallback;
}

/**
 * Fetches a single workshop by ID or slug with current seat availability.
 */
function get_workshop_by_id_or_slug(PDO $pdo, $idOrSlug) {
    ensure_workshops_schema($pdo);
    $isId = is_numeric($idOrSlug) && (int)$idOrSlug > 0;
    $col = $isId ? 'w.id = ?' : 'w.slug = ?';
    $param = $isId ? (int)$idOrSlug : (string)$idOrSlug;

    $stmt = $pdo->prepare("SELECT w.*,
            COALESCE(SUM(CASE WHEN wb.booking_type = 'booking' AND wb.status IN ('pending', 'confirmed') THEN wb.seats ELSE 0 END), 0) AS booked_seats,
            COALESCE(SUM(CASE WHEN wb.booking_type = 'waitlist' THEN 1 ELSE 0 END), 0) AS waitlist_count
        FROM workshops w
        LEFT JOIN workshop_bookings wb ON wb.workshop_id = w.id
        WHERE {$col}
        GROUP BY w.id
        LIMIT 1");
    $stmt->execute([$param]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ? normalize_workshop_row($row) : null;
}

/**
 * Resolves a workshop image URL with optional $pathPrefix and filemtime cache busting.
 */
function get_workshop_image_url($imagePath, $pathPrefix = "") {
    $img = trim((string)$imagePath);
    if ($img === '') {
        $img = 'assets/truffle_workshop.png';
    }
    if (preg_match('#^https?://#i', $img) || strpos($img, 'data:') === 0) {
        return $img;
    }
    $clean = ltrim($img, '/');
    $localFile = dirname(__DIR__, 2) . '/' . $clean;
    $cacheBust = file_exists($localFile) ? ('?v=' . filemtime($localFile)) : '';
    return $pathPrefix . $clean . $cacheBust;
}

/**
 * Renders an individual luxury workshop card matching RT Chocos frontend CSS.
 */
function renderWorkshopCard($w, $pathPrefix = "") {
    if (!isset($w['effective_status'])) {
        $w = normalize_workshop_row($w);
    }

    $effStatus = $w['effective_status'];
    $safeTitle = htmlspecialchars($w['title'], ENT_QUOTES, 'UTF-8');
    $safeSlug = htmlspecialchars($w['slug'] ?? '', ENT_QUOTES, 'UTF-8');
    $safeCategory = htmlspecialchars($w['category'] ?? 'Practical', ENT_QUOTES, 'UTF-8');
    $safeDuration = htmlspecialchars($w['duration'] ?? '1 Day', ENT_QUOTES, 'UTF-8');
    $safeLevel = htmlspecialchars($w['level'] ?? 'All Levels', ENT_QUOTES, 'UTF-8');
    $safeMode = htmlspecialchars($w['mode'] ?? 'Online (Live Zoom)', ENT_QUOTES, 'UTF-8');
    $safeSchedule = htmlspecialchars($w['schedule_date'] ?? '', ENT_QUOTES, 'UTF-8');
    $safeLocation = htmlspecialchars($w['location'] ?? '', ENT_QUOTES, 'UTF-8');
    $safeDesc = htmlspecialchars($w['description'] ?? ($w['subtitle'] ?? ''), ENT_QUOTES, 'UTF-8');
    $priceText = htmlspecialchars($w['formatted_price'], ENT_QUOTES, 'UTF-8');
    $workshopId = (int)($w['id'] ?? 0);
    $rawPrice = number_format((float)($w['price'] ?? 0), 2, '.', '');
    $maxSeats = (int)($w['max_seats'] ?? 0);
    $availSeats = (int)($w['available_seats'] ?? 99);

    if ($effStatus === 'open') {
        $buttonLabel = (float)($w['price'] ?? 0) > 0 ? "Reserve Seat · {$priceText}" : "Reserve Free Seat";
        $buttonAttrs = "onclick=\"openWorkshopBookingModalFromButton(this)\"";
    } elseif ($effStatus === 'full') {
        $buttonLabel = "Batch Full · Join Waitlist";
        $buttonAttrs = "onclick=\"openWorkshopNotifyModal(this.dataset.workshopTitle, this.dataset.workshopDuration, this.dataset.workshopLevel, this.dataset.workshopId)\"";
    } else {
        $buttonLabel = "Notify Me When Open";
        $buttonAttrs = "onclick=\"openWorkshopNotifyModal(this.dataset.workshopTitle, this.dataset.workshopDuration, this.dataset.workshopLevel, this.dataset.workshopId)\"";
    }

    $imageSrc = htmlspecialchars(get_workshop_image_url($w['image'] ?? '', $pathPrefix), ENT_QUOTES, 'UTF-8');
    $imageTag = "<img src=\"{$imageSrc}\" alt=\"{$safeTitle}\" loading=\"lazy\">";

    // Live seats / status badge on top-right when open or full
    $statusBadgeHtml = '';
    if ($effStatus === 'open') {
        if ($maxSeats > 0) {
            $seatText = $availSeats <= 5 ? "Only {$availSeats} seats left" : "{$availSeats} seats open";
            $badgeClass = $availSeats <= 5 ? 'workshop-status-pill low' : 'workshop-status-pill open';
            $statusBadgeHtml = "<span class=\"{$badgeClass}\" data-seats-badge>{$seatText}</span>";
        } else {
            $statusBadgeHtml = "<span class=\"workshop-status-pill open\" data-seats-badge>Registration Open</span>";
        }
    } elseif ($effStatus === 'full') {
        $statusBadgeHtml = "<span class=\"workshop-status-pill full\" data-seats-badge>Sold Out</span>";
    }

    $scheduleHtml = '';
    if ($safeSchedule !== '' || ($effStatus === 'open' && $safeMode !== '')) {
        $metaLine = $safeSchedule !== '' ? "📅 {$safeSchedule}" : "📍 {$safeMode}";
        $scheduleHtml = "<div class=\"workshop-schedule-pill\">{$metaLine}" . ($safeSchedule !== '' && $safeMode !== '' ? " · {$safeMode}" : '') . "</div>";
    }

    $outcomesHtml = "";
    foreach (($w['outcomes'] ?? []) as $o) {
        $outcomesHtml .= "<li>" . htmlspecialchars($o, ENT_QUOTES, 'UTF-8') . "</li>";
    }

    return "
    <div class=\"card workshop-card\" data-workshop-id=\"{$workshopId}\" data-category=\"{$safeCategory}\" data-status=\"{$effStatus}\">
      <div class=\"workshop-card-img\">
        {$imageTag}
        <span class=\"tag workshop-card-tag\">{$safeLevel}</span>
        {$statusBadgeHtml}
      </div>
      <div class=\"workshop-card-body\">
        <h3>{$safeTitle}</h3>
        <div class=\"workshop-meta\">
          <span>🕒 {$safeDuration}</span>
          <span class=\"price\">{$priceText}</span>
        </div>
        {$scheduleHtml}
        <ul class=\"workshop-outcomes\">
          {$outcomesHtml}
        </ul>
        <button type=\"button\" class=\"btn-primary\"
          data-workshop-id=\"{$workshopId}\"
          data-workshop-slug=\"{$safeSlug}\"
          data-workshop-title=\"{$safeTitle}\"
          data-workshop-duration=\"{$safeDuration}\"
          data-workshop-level=\"{$safeLevel}\"
          data-workshop-mode=\"{$safeMode}\"
          data-workshop-schedule=\"{$safeSchedule}\"
          data-workshop-location=\"{$safeLocation}\"
          data-workshop-description=\"{$safeDesc}\"
          data-workshop-price=\"{$rawPrice}\"
          data-workshop-price-label=\"{$priceText}\"
          data-workshop-max-seats=\"{$maxSeats}\"
          data-workshop-available-seats=\"{$availSeats}\"
          {$buttonAttrs}
          style=\"width:100%;justify-content:center;margin-top:auto;\">{$buttonLabel}</button>
      </div>
    </div>";
}

// Keep $workshops variable populated for any legacy include expecting it directly
$workshops = get_public_workshops(null, false);
