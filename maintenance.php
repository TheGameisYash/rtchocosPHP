<?php
// maintenance.php - Public Luxury Maintenance Mode Screen for RT Chocos
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/core/db.php';

// Handle email subscription during maintenance
$subscribeSuccess = false;
$subscribeError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['maint_email'])) {
    $email = filter_var(trim($_POST['maint_email'] ?? ''), FILTER_VALIDATE_EMAIL);
    if ($email) {
        try {
            $pdo = get_db();
            $check = $pdo->prepare("SELECT COUNT(*) FROM subscribers WHERE email = ?");
            $check->execute([$email]);
            if ($check->fetchColumn() == 0) {
                $ins = $pdo->prepare("INSERT INTO subscribers (email) VALUES (?)");
                $ins->execute([$email]);
            }
            $subscribeSuccess = true;
        } catch (Exception $e) {
            $subscribeError = 'Unable to save notification preference.';
        }
    } else {
        $subscribeError = 'Please enter a valid email address.';
    }
}

// Fetch maintenance configurations
$title = get_site_setting('maintenance_title', "We're Perfecting Something Delicious");
$subtitle = get_site_setting('maintenance_subtitle', 'Our chocolate laboratory is currently undergoing planned upgrades.');
$message = get_site_setting('maintenance_message', "We are fine-tuning our handcrafted recipes and upgrading our platform to bring you an even more delightful bean-to-bar experience. We will be back online shortly!");
$eta = get_site_setting('maintenance_eta', '');
$mediaType = get_site_setting('maintenance_media_type', 'both');
$imageUrl = get_site_setting('maintenance_image', 'assets/ph.png');
$videoUrl = get_site_setting('maintenance_video', 'https://www.youtube.com/watch?v=kY3Pvdq0YpY');
$notifyEnabled = (get_site_setting('maintenance_notify_enabled', '1') === '1');

// Helper to extract YouTube embed URL
function parse_video_embed($url) {
    if (empty($url)) return '';
    
    // YouTube
    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_\-]+)/', $url, $m)) {
        $id = $m[1];
        return "https://www.youtube.com/embed/{$id}?autoplay=1&mute=1&loop=1&playlist={$id}&controls=1&rel=0";
    }
    // Vimeo
    if (preg_match('/vimeo\.com\/(?:video\/)?([0-9]+)/', $url, $m)) {
        return "https://player.vimeo.com/video/{$m[1]}?autoplay=1&muted=1&loop=1";
    }
    // Direct MP4
    if (preg_match('/\.mp4(\?.*)?$/i', $url)) {
        return $url;
    }
    return $url;
}

$parsedVideo = parse_video_embed($videoUrl);
$isDirectMp4 = (bool)preg_match('/\.mp4(\?.*)?$/i', $parsedVideo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?> | RT Chocos</title>
    <!-- Luxury Brand Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/pages/maintenance.css?v=<?php echo file_exists(__DIR__ . '/css/pages/maintenance.css') ? filemtime(__DIR__ . '/css/pages/maintenance.css') : '1'; ?>">
</head>
<body>
    <!-- Floating ambient particles -->
    <div class="ambient-particles">
        <?php for ($i = 0; $i < 12; $i++): 
            $left = rand(5, 95);
            $size = rand(6, 18);
            $dur = rand(15, 30);
            $delay = rand(0, 15);
        ?>
            <div class="ambient-particle" style="left: <?php echo $left; ?>%; width: <?php echo $size; ?>px; height: <?php echo $size; ?>px; animation-duration: <?php echo $dur; ?>s; animation-delay: <?php echo $delay; ?>s;"></div>
        <?php endfor; ?>
    </div>

    <!-- Main Content Container -->
    <div class="maint-container">
        <!-- Brand Logo Header -->
        <div class="maint-logo">
            <svg class="maint-logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
            </svg>
            <h1 class="maint-logo-title">RT Chocos</h1>
            <div class="maint-logo-sub">Artisan Bean-to-Bar &bull; Cocoa Science</div>
        </div>

        <!-- Status Badge -->
        <div class="maint-badge">
            <span class="maint-badge-dot"></span>
            <span>Platform Upgrade in Progress</span>
        </div>

        <!-- Headline & Notice -->
        <h2 class="maint-headline"><?php echo htmlspecialchars($title); ?></h2>
        <?php if (!empty($subtitle)): ?>
            <div class="maint-subtitle"><?php echo htmlspecialchars($subtitle); ?></div>
        <?php endif; ?>
        <p class="maint-message"><?php echo nl2br(htmlspecialchars($message)); ?></p>

        <!-- Live Countdown Timer (if ETA is set) -->
        <?php if (!empty($eta) && strtotime($eta) > time()): ?>
            <div class="countdown-wrap" id="countdownWrap" data-target="<?php echo htmlspecialchars(date('c', strtotime($eta))); ?>">
                <div class="countdown-box">
                    <div class="countdown-num" id="cdDays">00</div>
                    <div class="countdown-label">Days</div>
                </div>
                <div class="countdown-box">
                    <div class="countdown-num" id="cdHours">00</div>
                    <div class="countdown-label">Hours</div>
                </div>
                <div class="countdown-box">
                    <div class="countdown-num" id="cdMinutes">00</div>
                    <div class="countdown-label">Minutes</div>
                </div>
                <div class="countdown-box">
                    <div class="countdown-num" id="cdSeconds">00</div>
                    <div class="countdown-label">Seconds</div>
                </div>
            </div>
            <script src="/js/pages/maintenance.js?v=<?php echo file_exists(__DIR__ . '/js/pages/maintenance.js') ? filemtime(__DIR__ . '/js/pages/maintenance.js') : '1'; ?>"></script>
        <?php endif; ?>

        <!-- Media Showcase Section (Video & Pictures) -->
        <?php if ($mediaType !== 'none'): ?>
            <div class="maint-media-section">
                <?php if ($mediaType === 'both' && !empty($imageUrl) && !empty($parsedVideo)): ?>
                    <!-- Both Picture & Video Side-by-Side -->
                    <div class="media-grid-both">
                        <div class="media-card">
                            <div class="media-image-frame">
                                <img src="/<?php echo ltrim($imageUrl, '/'); ?>" alt="RT Chocos Artisan Chocolate">
                            </div>
                        </div>
                        <div class="media-card">
                            <div class="media-video-frame">
                                <?php if ($isDirectMp4): ?>
                                    <video src="<?php echo htmlspecialchars($parsedVideo); ?>" autoplay muted loop playsinline controls></video>
                                <?php else: ?>
                                    <iframe src="<?php echo htmlspecialchars($parsedVideo); ?>" title="RT Chocos Video Showcase" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php elseif (($mediaType === 'image' || $mediaType === 'both') && !empty($imageUrl)): ?>
                    <!-- Picture Only -->
                    <div class="media-single">
                        <div class="media-card">
                            <div class="media-image-frame">
                                <img src="/<?php echo ltrim($imageUrl, '/'); ?>" alt="RT Chocos Artisan Chocolate">
                            </div>
                        </div>
                    </div>
                <?php elseif (($mediaType === 'video' || $mediaType === 'both') && !empty($parsedVideo)): ?>
                    <!-- Video Only -->
                    <div class="media-single">
                        <div class="media-card">
                            <div class="media-video-frame">
                                <?php if ($isDirectMp4): ?>
                                    <video src="<?php echo htmlspecialchars($parsedVideo); ?>" autoplay muted loop playsinline controls></video>
                                <?php else: ?>
                                    <iframe src="<?php echo htmlspecialchars($parsedVideo); ?>" title="RT Chocos Video Showcase" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Visitor Notification Box -->
        <?php if ($notifyEnabled): ?>
            <div class="maint-subscribe-card">
                <h3>Be The First To Taste</h3>
                <p>Enter your email below to be immediately notified the moment our store and tasting workshops go live.</p>

                <?php if ($subscribeSuccess): ?>
                    <div class="maint-alert-success">
                        ✨ Thank you! We've reserved your priority invitation for launch day.
                    </div>
                <?php else: ?>
                    <?php if (!empty($subscribeError)): ?>
                        <div style="color: #f87171; font-size: 13px; margin-bottom: 14px;">
                            <?php echo htmlspecialchars($subscribeError); ?>
                        </div>
                    <?php endif; ?>
                    <form action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="POST">
                        <div class="maint-form-row">
                            <input type="email" name="maint_email" class="maint-input" required placeholder="your.name@example.com">
                            <button type="submit" class="maint-btn">Notify Me</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="maint-footer">
        <div>&copy; <?php echo date('Y'); ?> RT Chocos Private Limited. All rights reserved.</div>

        <div class="maint-social-links">
            <a href="https://instagram.com/rtchocos" target="_blank" rel="noopener">Instagram</a>
            <a href="https://facebook.com/rtchocos" target="_blank" rel="noopener">Facebook</a>
            <a href="https://youtube.com/rtchocos" target="_blank" rel="noopener">YouTube</a>
        </div>

        <a href="/admin/" class="dev-secret-link" title="Authorized Staff Access">Staff &bull; Admin Portal &rarr;</a>
    </footer>
</body>
</html>
