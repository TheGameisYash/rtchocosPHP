<?php
// admin/settings.php - Site Settings and Password Management
require_once __DIR__ . '/includes/layout.php';

$pdo = get_db();
$error = '';
$success = '';

// Handle Settings Update or Password Change
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $token = $_POST['csrf_token'] ?? '';

    if (!verify_csrf($token)) {
        $error = 'Invalid security token.';
    } else {
        try {
            if ($action === 'update_settings') {
                $settings = $_POST['settings'] ?? [];
                if (!isset($settings['show_theme_tester'])) {
                    $settings['show_theme_tester'] = '0';
                }
                if (!isset($settings['show_announcement_banner'])) {
                    $settings['show_announcement_banner'] = '0';
                }
                if (isset($settings['gtm_container_id'])) {
                    $gtmVal = strtoupper(trim((string)$settings['gtm_container_id']));
                    if ($gtmVal !== '' && !preg_match('/^GTM-[A-Z0-9]{4,16}$/', $gtmVal)) {
                        $error = 'Invalid Google Tag Manager Container ID. Use format GTM-XXXXXXX (or leave blank to disable).';
                    } else {
                        $settings['gtm_container_id'] = $gtmVal;
                    }
                }
                if ($error === '' && isset($settings['clarity_project_id'])) {
                    $clarityVal = strtolower(trim((string)$settings['clarity_project_id']));
                    if ($clarityVal !== '' && !preg_match('/^[a-z0-9]{6,20}$/', $clarityVal)) {
                        $error = 'Invalid Microsoft Clarity Project ID. Paste the short alphanumeric Project ID (or leave blank to disable).';
                    } else {
                        $settings['clarity_project_id'] = $clarityVal;
                    }
                }

                $allowedSettingKeys = [
                    'site_name', 'site_tagline', 'meta_description',
                    'contact_email', 'contact_phone', 'notification_email',
                    'social_instagram', 'social_facebook', 'social_youtube', 'social_linkedin',
                    'store_mode', 'retail_free_shipping_min', 'bulk_min_order_qty',
                    'show_announcement_banner', 'store_announcement_text',
                    'store_announcement_link_text', 'store_announcement_link_url',
                    'innovation_lab_mode', 'default_site_theme', 'show_theme_tester',
                    'gtm_container_id', 'gtm_replace_gtag', 'clarity_project_id'
                ];

                if ($error === '') {
                    $pdo->beginTransaction();
                    $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
                    foreach ($settings as $key => $val) {
                        $key = trim((string)$key);
                        if (!in_array($key, $allowedSettingKeys, true) || is_array($val)) {
                            continue;
                        }
                        $cleanVal = trim((string)$val);
                        $stmt->execute([$key, $cleanVal, $cleanVal]);
                    }
                    $pdo->commit();
                    clear_site_settings_cache();

                    $success = 'Site settings updated successfully!';
                }
            } elseif ($action === 'change_password') {
                $currentPwd = $_POST['current_password'] ?? '';
                $newPwd = $_POST['new_password'] ?? '';
                $confirmPwd = $_POST['confirm_password'] ?? '';
                
                $isDevSso = !empty($_SESSION['dev_logged_in']) && !empty($_SESSION['dev_user']);
                $username = $_SESSION['admin_user'] ?? 'admin';
                $targetTable = 'admins';
                $targetUsername = $username;

                // Fetch hash from admins first; if Dev SSO master account isn't in admins, check developers
                $stmt = $pdo->prepare("SELECT password FROM admins WHERE username = ?");
                $stmt->execute([$targetUsername]);
                $hash = $stmt->fetchColumn();

                if ($hash === false && $isDevSso) {
                    $targetTable = 'developers';
                    $targetUsername = (string)$_SESSION['dev_user'];
                    $stmt = $pdo->prepare("SELECT password FROM developers WHERE username = ?");
                    $stmt->execute([$targetUsername]);
                    $hash = $stmt->fetchColumn();
                }
                
                if (empty($currentPwd) || empty($newPwd) || empty($confirmPwd)) {
                    $error = 'Please fill out all password fields.';
                } elseif (!$hash || !password_verify($currentPwd, $hash)) {
                    $error = 'Current password is incorrect.';
                } elseif ($newPwd !== $confirmPwd) {
                    $error = 'New passwords do not match.';
                } elseif (strlen($newPwd) < 8) {
                    $error = 'New password must be at least 8 characters long.';
                } else {
                    $newHash = password_hash($newPwd, PASSWORD_BCRYPT);
                    if ($targetTable === 'admins') {
                        try {
                            $stmt = $pdo->prepare("UPDATE admins SET password = ?, password_vault = NULL WHERE username = ?");
                            $stmt->execute([$newHash, $targetUsername]);
                        } catch (Exception $e) {
                            $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
                            $stmt->execute([$newHash, $targetUsername]);
                        }
                        try {
                            $sync = $pdo->prepare("UPDATE developers SET password = ?, password_vault = NULL WHERE username = ?");
                            $sync->execute([$newHash, $targetUsername]);
                        } catch (Exception $e) {
                            try {
                                $sync = $pdo->prepare("UPDATE developers SET password = ? WHERE username = ?");
                                $sync->execute([$newHash, $targetUsername]);
                            } catch (Exception $e2) {}
                        }
                    } else {
                        try {
                            $stmt = $pdo->prepare("UPDATE developers SET password = ?, password_vault = NULL WHERE username = ?");
                            $stmt->execute([$newHash, $targetUsername]);
                        } catch (Exception $e) {
                            $stmt = $pdo->prepare("UPDATE developers SET password = ? WHERE username = ?");
                            $stmt->execute([$newHash, $targetUsername]);
                        }
                    }

                    $success = 'Password changed successfully!';
                }
            }
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Admin settings error: ' . $e->getMessage());
            $error = 'Operation failed. Please verify your input and try again.';
        }
    }
}

// Load all current settings
$settings = [];
try {
    $rows = $pdo->query("SELECT setting_key, setting_value FROM site_settings")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch (Exception $e) {
    die("Error loading configurations: " . $e->getMessage());
}

$csrfToken = generate_csrf();
render_admin_header("Site Settings", "settings");
?>

<?php if (!empty($error)): ?>
    <script>window.addEventListener('DOMContentLoaded', () => showToast(<?php echo json_encode($error); ?>, 'danger'));</script>
<?php endif; ?>
<?php if (!empty($success)): ?>
    <script>window.addEventListener('DOMContentLoaded', () => showToast(<?php echo json_encode($success); ?>, 'success'));</script>
<?php endif; ?>

<div class="editor-layout" style="align-items: start;">
    <!-- Site Settings Form Card (Left Pane) -->
    <div class="form-card" style="margin-bottom:0; flex-grow:2;">
        <div class="editor-title">General Settings</div>
        
        <form action="settings.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="hidden" name="action" value="update_settings">
            
            <div class="form-row">
                <div class="form-col form-group">
                    <label class="static-label" for="site_name">Site Name</label>
                    <input type="text" id="site_name" name="settings[site_name]" value="<?php echo htmlspecialchars($settings['site_name'] ?? 'RT Chocos'); ?>" required>
                </div>
                <div class="form-col form-group">
                    <label class="static-label" for="site_tagline">Site Tagline</label>
                    <input type="text" id="site_tagline" name="settings[site_tagline]" value="<?php echo htmlspecialchars($settings['site_tagline'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="static-label" for="meta_description">Meta Description (SEO)</label>
                <textarea id="meta_description" name="settings[meta_description]" rows="3" required placeholder="Description that appears in search engines..."><?php echo htmlspecialchars($settings['meta_description'] ?? ''); ?></textarea>
            </div>

            <div class="editor-title" style="margin-top: 32px; font-size: 18px;">Contact &amp; Notification Settings</div>
            <div class="form-row">
                <div class="form-col form-group">
                    <label class="static-label" for="contact_email">Public Contact Email (Displayed on Website)</label>
                    <input type="email" id="contact_email" name="settings[contact_email]" value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>" style="width:100%; padding:14px; border:1px solid var(--border-color); border-radius:8px; background:var(--bg-app); color:var(--text-main); font-family:var(--font-sans); outline:none;">
                </div>
                <div class="form-col form-group">
                    <label class="static-label" for="contact_phone">Phone Number</label>
                    <input type="text" id="contact_phone" name="settings[contact_phone]" value="<?php echo htmlspecialchars($settings['contact_phone'] ?? ''); ?>">
                </div>
            </div>
            <div class="form-group" style="margin-top: 14px;">
                <label class="static-label" for="notification_email">Inquiry Notification Email(s) <span style="font-weight: 400; color: var(--text-light);">(Where contact form &amp; B2B enquiries are delivered. Separate multiple emails with commas)</span></label>
                <input type="text" id="notification_email" name="settings[notification_email]" value="<?php echo htmlspecialchars($settings['notification_email'] ?? ($_ENV['NOTIFICATION_EMAIL'] ?? 'hello@rtchocos.com, Rtchocos@gmail.com, yash237yash@gmail.com')); ?>" style="width:100%; padding:14px; border:1px solid var(--border-color); border-radius:8px; background:var(--bg-app); color:var(--text-main); font-family:var(--font-sans); outline:none;" placeholder="hello@rtchocos.com, Rtchocos@gmail.com, yash237yash@gmail.com">
            </div>

            <div class="editor-title" style="margin-top: 32px; font-size: 18px;">Social Media Links</div>
            <div class="form-row">
                <div class="form-col form-group">
                    <label class="static-label" for="social_instagram">Instagram URL</label>
                    <input type="url" id="social_instagram" name="settings[social_instagram]" value="<?php echo htmlspecialchars($settings['social_instagram'] ?? ''); ?>">
                </div>
                <div class="form-col form-group">
                    <label class="static-label" for="social_facebook">Facebook URL</label>
                    <input type="url" id="social_facebook" name="settings[social_facebook]" value="<?php echo htmlspecialchars($settings['social_facebook'] ?? ''); ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-col form-group">
                    <label class="static-label" for="social_youtube">YouTube Channel</label>
                    <input type="url" id="social_youtube" name="settings[social_youtube]" value="<?php echo htmlspecialchars($settings['social_youtube'] ?? ''); ?>">
                </div>
                <div class="form-col form-group">
                    <label class="static-label" for="social_linkedin">LinkedIn Page</label>
                    <input type="url" id="social_linkedin" name="settings[social_linkedin]" value="<?php echo htmlspecialchars($settings['social_linkedin'] ?? ''); ?>">
                </div>
            </div>

            <div class="editor-title" style="margin-top: 32px; font-size: 18px; display: flex; align-items: center; justify-content: space-between;">
                <span>Store Business Focus &amp; Order Strategy</span>
                <span style="font-size: 12px; font-weight: 600; color: var(--gold-text); background: rgba(212,175,55,0.12); padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(212,175,55,0.28);">
                    Core E-Commerce Strategy
                </span>
            </div>
            <p style="font-size: 13px; color: var(--text-muted); margin-top: -6px; margin-bottom: 16px;">
                Switch the public website's primary focus between direct consumer retail sales (B2C) and corporate bulk wholesale/private labeling (B2B).
            </p>

            <?php 
                $storeMode = $settings['store_mode'] ?? 'retail'; 
            ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px; margin-bottom: 20px;">
                <!-- 1. Retail Mode Card -->
                <label style="position: relative; display: flex; flex-direction: column; padding: 18px; border-radius: 12px; border: 2px solid <?php echo $storeMode === 'retail' ? 'var(--gold)' : 'var(--border-color)'; ?>; background: <?php echo $storeMode === 'retail' ? 'rgba(212,175,55,0.06)' : 'var(--bg-app)'; ?>; cursor: pointer; transition: all 0.2s ease;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                        <span style="font-size: 26px;">🛒</span>
                        <input type="radio" name="settings[store_mode]" value="retail" <?php echo $storeMode === 'retail' ? 'checked' : ''; ?> style="accent-color: var(--gold); width: 18px; height: 18px;">
                    </div>
                    <div style="font-weight: 700; font-size: 15px; color: var(--text-main); margin-bottom: 4px;">Retail Mode (B2C)</div>
                    <div style="font-size: 11px; font-weight: 600; color: var(--status-active); margin-bottom: 8px;">CONSUMER SHOPPING</div>
                    <p style="font-size: 12px; color: var(--text-muted); line-height: 1.45; margin: 0;">
                        Focuses the store on consumer purchases. Promotes fresh jar spreads, chocolate bars, prices, Add to Cart, Buy Now checkout, and chilled pan-India delivery.
                    </p>
                </label>

                <!-- 2. Bulk / B2B Mode Card -->
                <label style="position: relative; display: flex; flex-direction: column; padding: 18px; border-radius: 12px; border: 2px solid <?php echo $storeMode === 'bulk' ? 'var(--gold)' : 'var(--border-color)'; ?>; background: <?php echo $storeMode === 'bulk' ? 'rgba(212,175,55,0.06)' : 'var(--bg-app)'; ?>; cursor: pointer; transition: all 0.2s ease;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                        <span style="font-size: 26px;">📦</span>
                        <input type="radio" name="settings[store_mode]" value="bulk" <?php echo $storeMode === 'bulk' ? 'checked' : ''; ?> style="accent-color: var(--gold); width: 18px; height: 18px;">
                    </div>
                    <div style="font-weight: 700; font-size: 15px; color: var(--text-main); margin-bottom: 4px;">Bulk &amp; B2B Mode</div>
                    <div style="font-size: 11px; font-weight: 600; color: #2563EB; margin-bottom: 8px;">WHOLESALE &amp; GIFTING</div>
                    <p style="font-size: 12px; color: var(--text-muted); line-height: 1.45; margin: 0;">
                        Focuses the store on B2B clients, corporate gifting, custom jar branding, private label chocolate manufacturing, MOQs, and quotation enquiry forms.
                    </p>
                </label>

                <!-- 3. Hybrid Mode Card -->
                <label style="position: relative; display: flex; flex-direction: column; padding: 18px; border-radius: 12px; border: 2px solid <?php echo $storeMode === 'hybrid' ? 'var(--gold)' : 'var(--border-color)'; ?>; background: <?php echo $storeMode === 'hybrid' ? 'rgba(212,175,55,0.06)' : 'var(--bg-app)'; ?>; cursor: pointer; transition: all 0.2s ease;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                        <span style="font-size: 26px;">🔄</span>
                        <input type="radio" name="settings[store_mode]" value="hybrid" <?php echo $storeMode === 'hybrid' ? 'checked' : ''; ?> style="accent-color: var(--gold); width: 18px; height: 18px;">
                    </div>
                    <div style="font-weight: 700; font-size: 15px; color: var(--text-main); margin-bottom: 4px;">Hybrid Mode (Dual)</div>
                    <div style="font-size: 11px; font-weight: 600; color: var(--gold-text); margin-bottom: 8px;">RETAIL + BULK TOGGLE</div>
                    <p style="font-size: 12px; color: var(--text-muted); line-height: 1.45; margin: 0;">
                        Public storefront offers both! Displays an interactive switcher pill allowing visitors to toggle between consumer shopping and corporate bulk gifting on the fly.
                    </p>
                </label>
            </div>

            <!-- Additional Store Mode Tuning Parameters -->
            <div class="form-row" style="margin-bottom: 24px;">
                <div class="form-col form-group">
                    <label class="static-label" for="retail_free_shipping_min">Retail Free Shipping Minimum (₹)</label>
                    <input type="number" id="retail_free_shipping_min" name="settings[retail_free_shipping_min]" value="<?php echo htmlspecialchars($settings['retail_free_shipping_min'] ?? '999'); ?>" placeholder="999">
                    <span style="font-size: 11px; color: var(--text-muted); margin-top: 4px; display: block;">Orders above this value receive free pan-India shipping banner.</span>
                </div>
                <div class="form-col form-group">
                    <label class="static-label" for="bulk_min_order_qty">Bulk Default MOQ Display</label>
                    <input type="text" id="bulk_min_order_qty" name="settings[bulk_min_order_qty]" value="<?php echo htmlspecialchars($settings['bulk_min_order_qty'] ?? '50 Units'); ?>" placeholder="50 Units">
                    <span style="font-size: 11px; color: var(--text-muted); margin-top: 4px; display: block;">Minimum order quantity displayed when in Bulk or Corporate mode.</span>
                </div>
            </div>

            <!-- Storefront Announcement Banner Card -->
            <div style="background: var(--bg-app); border: 1px solid var(--border-color); border-radius: 12px; padding: 20px; margin-bottom: 28px;">
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
                    <div>
                        <h4 style="font-size: 15px; font-weight: 700; color: var(--text-main); margin: 0 0 4px 0;">Storefront Announcement Banner</h4>
                        <p style="font-size: 12.5px; color: var(--text-muted); margin: 0;">Configure the top ticker banner across the public website. You can customize the message, change the action link &amp; destination URL ("where to visit"), or remove it entirely.</p>
                    </div>
                    <?php $bannerEnabled = ($settings['show_announcement_banner'] ?? '1') !== '0'; ?>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <label for="show_announcement_banner" style="font-size: 13px; font-weight: 600; color: var(--text-main);">Banner Status:</label>
                        <select id="show_announcement_banner" name="settings[show_announcement_banner]" style="padding: 8px 14px; border-radius: 8px; border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-main); font-weight: 600; cursor: pointer;" onchange="updateBannerPreview()">
                            <option value="1" <?php echo $bannerEnabled ? 'selected' : ''; ?>>🟢 Enabled (Visible)</option>
                            <option value="0" <?php echo !$bannerEnabled ? 'selected' : ''; ?>>🔴 Disabled (Hidden / Removed)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="static-label" for="store_announcement_text">Banner Announcement Message</label>
                    <input type="text" id="store_announcement_text" name="settings[store_announcement_text]" value="<?php echo htmlspecialchars($settings['store_announcement_text'] ?? ''); ?>" placeholder="e.g. 🍫 Artisanal Chocolates & Spreads — Free Chilled Pan-India Delivery on Orders Above ₹999!" oninput="updateBannerPreview()">
                    <span style="font-size: 11px; color: var(--text-muted); margin-top: 4px; display: block;">Leave blank while enabled to use the automatic default message based on your active Store Mode (Retail vs. Bulk).</span>
                </div>

                <div class="form-row" style="margin-bottom: 14px;">
                    <div class="form-col form-group">
                        <label class="static-label" for="store_announcement_link_text">Action Button / Link Label</label>
                        <input type="text" id="store_announcement_link_text" name="settings[store_announcement_link_text]" value="<?php echo htmlspecialchars($settings['store_announcement_link_text'] ?? ''); ?>" placeholder="e.g. Bulk Inquiry → or Shop Now →" oninput="updateBannerPreview()">
                        <span style="font-size: 11px; color: var(--text-muted); margin-top: 4px; display: block;">Text for the clickable link in the banner. Leave empty if you want message only without a button.</span>
                    </div>
                    <div class="form-col form-group">
                        <label class="static-label" for="store_announcement_link_url">Action Destination URL ("Where to Visit")</label>
                        <input type="text" id="store_announcement_link_url" name="settings[store_announcement_link_url]" value="<?php echo htmlspecialchars($settings['store_announcement_link_url'] ?? ''); ?>" placeholder="e.g. /shop.php, #bulk-enquiry, /contact.php, or https://wa.me/919140238741" oninput="updateBannerPreview()">
                        <span style="font-size: 11px; color: var(--text-muted); margin-top: 4px; display: block;">Where visitors are redirected. Tip: Use <code>#bulk-enquiry</code> to instantly pop up the requirement form on the shop page!</span>
                    </div>
                </div>

                <!-- Real-time Live Preview -->
                <div style="margin-top: 14px; padding: 12px 16px; background: rgba(0,0,0,0.25); border-radius: 8px; border: 1px dashed var(--border-color);">
                    <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 8px;">Live Storefront Preview:</div>
                    <div id="bannerPreviewBox" style="background: linear-gradient(90deg, #07150E, #11281A, #07150E); color: #E5B358; font-size: 11.5px; font-weight: 600; text-align: center; padding: 8px 16px; letter-spacing: 0.4px; border-radius: 6px; border: 1px solid rgba(229,179,88,0.25); display: flex; align-items: center; justify-content: center; gap: 8px; flex-wrap: wrap;">
                        <span id="previewText"></span>
                        <a id="previewLink" href="#" style="color: #FFFFFF; text-decoration: underline; font-size: 11px; margin-left: 6px; font-weight: 700;"></a>
                    </div>
                    <div id="bannerDisabledNotice" style="display: none; color: #e74c3c; font-size: 12px; font-weight: 600; text-align: center; padding: 6px 0;">
                        ⛔ Announcement banner is currently DISABLED and will not appear on the storefront.
                    </div>
                </div>
            </div>

            <script>
            function updateBannerPreview() {
                const status = document.getElementById('show_announcement_banner').value;
                const textInput = document.getElementById('store_announcement_text').value.trim();
                const linkTextInput = document.getElementById('store_announcement_link_text').value.trim();
                const previewBox = document.getElementById('bannerPreviewBox');
                const disabledNotice = document.getElementById('bannerDisabledNotice');
                const previewText = document.getElementById('previewText');
                const previewLink = document.getElementById('previewLink');

                if (status === '0') {
                    previewBox.style.display = 'none';
                    disabledNotice.style.display = 'block';
                } else {
                    previewBox.style.display = 'flex';
                    disabledNotice.style.display = 'none';
                    
                    const storeMode = document.querySelector('input[name="settings[store_mode]"]:checked')?.value || 'retail';
                    const defaultMsg = storeMode === 'bulk' 
                        ? '📦 B2B Bulk Supplies, Private Labeling & Corporate Gifting Solutions | Pan-India Delivery'
                        : '🍫 Handcrafted Artisanal Chocolates & Spreads — Free Pan-India Delivery on Orders Above ₹' + (document.getElementById('retail_free_shipping_min')?.value || '999') + '!';
                    
                    previewText.textContent = textInput ? textInput : defaultMsg;

                    const defaultLinkText = storeMode === 'bulk' ? 'Bulk Inquiry →' : 'Shop Now →';
                    if (linkTextInput) {
                        previewLink.textContent = linkTextInput;
                        previewLink.style.display = 'inline';
                    } else if (textInput === '') {
                        previewLink.textContent = defaultLinkText;
                        previewLink.style.display = 'inline';
                    } else {
                        previewLink.style.display = 'none';
                    }
                }
            }
            document.addEventListener('DOMContentLoaded', updateBannerPreview);
            </script>

            <div class="editor-title" style="margin-top: 32px; font-size: 18px; display: flex; align-items: center; justify-content: space-between;">
                <span>Innovation Lab Page Status &amp; Visibility</span>
                <span style="font-size: 12px; font-weight: 600; color: var(--gold-text); background: rgba(212,175,55,0.12); padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(212,175,55,0.28);">
                    Public vs. Coming Soon
                </span>
            </div>
            <p style="font-size: 13px; color: var(--text-muted); margin-top: -6px; margin-bottom: 16px;">
                Toggle whether the public website displays the Innovation Lab as <strong>"Coming Soon"</strong> (with an email waitlist) or publishes it <strong>Live</strong>. As an admin, you can always view, edit, and work on the live page in preview mode.
            </p>

            <?php 
                $labMode = $settings['innovation_lab_mode'] ?? 'coming_soon'; 
            ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px; margin-bottom: 16px;">
                <!-- 1. Coming Soon Mode Card -->
                <label id="labCardComingSoon" style="position: relative; display: flex; flex-direction: column; padding: 18px; border-radius: 12px; border: 2px solid <?php echo $labMode === 'coming_soon' ? 'var(--gold)' : 'var(--border-color)'; ?>; background: <?php echo $labMode === 'coming_soon' ? 'rgba(212,175,55,0.06)' : 'var(--bg-app)'; ?>; cursor: pointer; transition: all 0.2s ease;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                        <span style="font-size: 26px;">⏳</span>
                        <input type="radio" name="settings[innovation_lab_mode]" value="coming_soon" <?php echo $labMode === 'coming_soon' ? 'checked' : ''; ?> onchange="updateLabModeCards()" style="accent-color: var(--gold); width: 18px; height: 18px;">
                    </div>
                    <div style="font-weight: 700; font-size: 15px; color: var(--text-main); margin-bottom: 4px;">Coming Soon (Preview Only)</div>
                    <div style="font-size: 11px; font-weight: 600; color: var(--status-warning); margin-bottom: 8px;">PUBLIC WAITLIST ACTIVE</div>
                    <p style="font-size: 12px; color: var(--text-muted); line-height: 1.45; margin: 0;">
                        Public visitors see an on-brand luxury Coming Soon showcase with waitlist notification signup. Logged-in Admins &amp; Developers can view, test, and work on the live page without showing it to the public.
                    </p>
                </label>

                <!-- 2. Live on Frontend Card -->
                <label id="labCardLive" style="position: relative; display: flex; flex-direction: column; padding: 18px; border-radius: 12px; border: 2px solid <?php echo $labMode === 'live' ? 'var(--gold)' : 'var(--border-color)'; ?>; background: <?php echo $labMode === 'live' ? 'rgba(212,175,55,0.06)' : 'var(--bg-app)'; ?>; cursor: pointer; transition: all 0.2s ease;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                        <span style="font-size: 26px;">🚀</span>
                        <input type="radio" name="settings[innovation_lab_mode]" value="live" <?php echo $labMode === 'live' ? 'checked' : ''; ?> onchange="updateLabModeCards()" style="accent-color: var(--gold); width: 18px; height: 18px;">
                    </div>
                    <div style="font-weight: 700; font-size: 15px; color: var(--text-main); margin-bottom: 4px;">Live on Frontend (Open to Public)</div>
                    <div style="font-size: 11px; font-weight: 600; color: var(--status-active); margin-bottom: 8px;">FULLY ACCESSIBLE</div>
                    <p style="font-size: 12px; color: var(--text-muted); line-height: 1.45; margin: 0;">
                        The full Innovation Lab is published and visible to all site visitors and search engines. All interactive reports, experiments, and failed batch stories are live.
                    </p>
                </label>
            </div>

            <!-- Quick Action Links for Admin -->
            <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 24px;">
                <a href="../innovation-lab.php?preview=1" target="_blank" class="btn btn-outline btn-sm" style="display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; padding: 7px 14px;">
                    <span>🧪 Open Live Lab in Preview Mode</span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6M15 3h6v6M10 14L21 3"/></svg>
                </a>
                <a href="../innovation-lab.php?view_as=public" target="_blank" class="btn btn-outline btn-sm" style="display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; padding: 7px 14px;">
                    <span>👁️ Test Public Coming Soon Screen</span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6M15 3h6v6M10 14L21 3"/></svg>
                </a>
                <a href="innovation-lab.php" class="btn btn-outline btn-sm" style="display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; padding: 7px 14px;">
                    <span>🔬 Innovation Lab CMS</span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>

            <script>
            function updateLabModeCards() {
                const val = document.querySelector('input[name="settings[innovation_lab_mode]"]:checked')?.value || 'coming_soon';
                const cardSoon = document.getElementById('labCardComingSoon');
                const cardLive = document.getElementById('labCardLive');
                if (cardSoon && cardLive) {
                    if (val === 'coming_soon') {
                        cardSoon.style.borderColor = 'var(--gold)';
                        cardSoon.style.background = 'rgba(212,175,55,0.06)';
                        cardLive.style.borderColor = 'var(--border-color)';
                        cardLive.style.background = 'var(--bg-app)';
                    } else {
                        cardLive.style.borderColor = 'var(--gold)';
                        cardLive.style.background = 'rgba(212,175,55,0.06)';
                        cardSoon.style.borderColor = 'var(--border-color)';
                        cardSoon.style.background = 'var(--bg-app)';
                    }
                }
            }
            </script>

            <div class="editor-title" style="margin-top: 32px; font-size: 18px;">Theme & Appearance Settings</div>
            
            <div class="form-group" style="background: var(--bg-app); border: 1px solid var(--border-color); padding: 18px; border-radius: 12px; margin-bottom: 16px;">
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                    <div>
                        <label for="default_site_theme" style="font-weight: 600; font-size: 15px; color: var(--text-main); display: block; margin-bottom: 4px;">Active Website Theme Palette</label>
                        <p style="font-size: 13px; color: var(--text-muted); margin: 0;">Choose the default color theme applied across the entire public website.</p>
                    </div>
                    <?php $activeTheme = $settings['default_site_theme'] ?? 'theme-cream-forest'; ?>
                    <select id="default_site_theme" name="settings[default_site_theme]" style="padding: 10px 16px; border-radius: 8px; border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-main); font-weight: 600; min-width: 220px; cursor: pointer;">
                        <option value="theme-cream-forest" <?php echo $activeTheme === 'theme-cream-forest' ? 'selected' : ''; ?>>🌿 Forest Green &amp; Ivory (Default)</option>
                        <option value="theme-teal-sage" <?php echo $activeTheme === 'theme-teal-sage' ? 'selected' : ''; ?>>🌊 Teal Green &amp; Sage</option>
                        <option value="theme-lavender-mint" <?php echo $activeTheme === 'theme-lavender-mint' ? 'selected' : ''; ?>>🪻 Lavender &amp; Mint</option>
                        <option value="theme-peach-mint" <?php echo $activeTheme === 'theme-peach-mint' ? 'selected' : ''; ?>>🍑 Peach Orange &amp; Mint</option>
                        <option value="theme-original" <?php echo $activeTheme === 'theme-original' ? 'selected' : ''; ?>>🍃 Eucalyptus Sage</option>
                        <option value="theme-midnight-gold" <?php echo $activeTheme === 'theme-midnight-gold' ? 'selected' : ''; ?>>🌙 Midnight Obsidian &amp; Gold (Dark)</option>
                        <option value="theme-royal-ruby" <?php echo $activeTheme === 'theme-royal-ruby' ? 'selected' : ''; ?>>🍷 Royal Ruby &amp; Champagne</option>
                        <option value="theme-sapphire-gold" <?php echo $activeTheme === 'theme-sapphire-gold' ? 'selected' : ''; ?>>💎 Sapphire Blue &amp; Gold</option>
                    </select>
                </div>
            </div>

            <div class="form-group" style="background: var(--bg-app); border: 1px solid var(--border-color); padding: 18px; border-radius: 12px; margin-bottom: 20px;">
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                    <div>
                        <label for="show_theme_tester" style="font-weight: 600; font-size: 15px; color: var(--text-main); display: block; margin-bottom: 4px;">Frontend Theme Tester Widget</label>
                        <p style="font-size: 13px; color: var(--text-muted); margin: 0;">Enable or disable the floating color palette switcher widget on the public website.</p>
                    </div>
                    <select id="show_theme_tester" name="settings[show_theme_tester]" style="padding: 10px 16px; border-radius: 8px; border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-main); font-weight: 600; min-width: 150px; cursor: pointer;">
                        <option value="0" <?php echo ($settings['show_theme_tester'] ?? '0') === '0' ? 'selected' : ''; ?>>OFF (Disabled)</option>
                        <option value="1" <?php echo ($settings['show_theme_tester'] ?? '0') === '1' ? 'selected' : ''; ?>>ON (Enabled)</option>
                    </select>
                </div>
            </div>

            <div class="editor-title" style="margin-top: 32px; font-size: 18px; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                <span>Google Tag Manager &amp; Click Analytics</span>
                <span style="font-size: 11.5px; font-weight: 600; color: var(--status-active); background: var(--status-active-bg); padding: 4px 10px; border-radius: 20px; border: 1px solid var(--status-active-border);">
                    Page + Click dataLayer Active
                </span>
            </div>
            <p style="font-size: 13px; color: var(--text-muted); margin-top: -6px; margin-bottom: 16px;">
                Connect your Google Tag Manager container to automatically see which page each visitor is on (<code>page_path</code>, <code>page_type</code>) and where they clicked (<code>click_section</code>, <code>click_text</code>, <code>click_url</code>).
            </p>

            <div class="form-row" style="margin-bottom: 16px;">
                <div class="form-col form-group">
                    <label class="static-label" for="gtm_container_id">GTM Container ID</label>
                    <input type="text" id="gtm_container_id" name="settings[gtm_container_id]" value="<?php echo htmlspecialchars($settings['gtm_container_id'] ?? ($_ENV['GTM_CONTAINER_ID'] ?? '')); ?>" placeholder="GTM-XXXXXXX" style="text-transform: uppercase;">
                    <span style="font-size: 11px; color: var(--text-muted); margin-top: 4px; display: block;">Leave blank if not configured yet. Once saved, GTM automatically injects into <code>&lt;head&gt;</code> and <code>&lt;body&gt;</code>.</span>
                </div>
                <div class="form-col form-group">
                    <label class="static-label" for="gtm_replace_gtag">Direct GA4 Script (G-6W5XE5DRJG)</label>
                    <select id="gtm_replace_gtag" name="settings[gtm_replace_gtag]" style="width: 100%; padding: 14px; border-radius: 8px; border: 1px solid var(--border-color); background: var(--bg-app); color: var(--text-main); font-weight: 600; cursor: pointer;">
                        <option value="0" <?php echo ($settings['gtm_replace_gtag'] ?? '0') === '0' ? 'selected' : ''; ?>>Keep direct GA4 tag active alongside GTM</option>
                        <option value="1" <?php echo ($settings['gtm_replace_gtag'] ?? '0') === '1' ? 'selected' : ''; ?>>Disable direct GA4 (avoid duplicate hits when GA4 is inside GTM)</option>
                    </select>
                </div>
            </div>
            <div class="form-group" style="margin-bottom: 20px;">
                <label class="static-label" for="clarity_project_id">Microsoft Clarity Project ID <span style="font-weight: 400; color: var(--text-muted);">(Free Cursor Movement Replays, Click Heatmaps &amp; Time-Spent Recordings)</span></label>
                <input type="text" id="clarity_project_id" name="settings[clarity_project_id]" value="<?php echo htmlspecialchars($settings['clarity_project_id'] ?? ($_ENV['CLARITY_PROJECT_ID'] ?? 'zody5v2vf0')); ?>" placeholder="e.g. zody5v2vf0">
                <span style="font-size: 11px; color: var(--text-muted); margin-top: 4px; display: block;">Get your free Project ID from <a href="https://clarity.microsoft.com/" target="_blank" rel="noopener">clarity.microsoft.com</a> (or deploy Clarity directly inside GTM). Shows exact cursor path replays, heatmaps, and time spent.</span>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 12px; padding: 12px 24px; min-width: 180px;">Save Settings</button>
        </form>
    </div>

    <!-- Security & Password Change Card (Right Pane) -->
    <div class="form-card" style="margin-bottom:0; flex-grow:1; min-width: 320px;">
        <div class="editor-title">Security & Password</div>
        
        <form action="settings.php" method="POST" id="pwdForm">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="hidden" name="action" value="change_password">
            
            <div class="form-group">
                <label class="static-label" for="current_password">Current Password</label>
                <div class="password-input-wrapper">
                    <input type="password" id="current_password" name="current_password" required>
                    <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('current_password', this)">
                        <svg class="eye-open" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        <svg class="eye-closed" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none;"><path d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88L3 3m12 12l6 6M21 12a9 9 0 01-3.35 5.646m-2.298-1.424A9 9 0 0021 12c-1.274-4.057-5.064-7-9.542-7-1.298 0-2.522.25-3.645.703"></path></svg>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label class="static-label" for="new_password">New Password</label>
                <div class="password-input-wrapper">
                    <input type="password" id="new_password" name="new_password" required>
                    <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('new_password', this)">
                        <svg class="eye-open" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        <svg class="eye-closed" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none;"><path d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88L3 3m12 12l6 6M21 12a9 9 0 01-3.35 5.646m-2.298-1.424A9 9 0 0021 12c-1.274-4.057-5.064-7-9.542-7-1.298 0-2.522.25-3.645.703"></path></svg>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label class="static-label" for="confirm_password">Confirm New Password</label>
                <div class="password-input-wrapper">
                    <input type="password" id="confirm_password" name="confirm_password" required>
                    <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('confirm_password', this)">
                        <svg class="eye-open" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        <svg class="eye-closed" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none;"><path d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88L3 3m12 12l6 6M21 12a9 9 0 01-3.35 5.646m-2.298-1.424A9 9 0 0021 12c-1.274-4.057-5.064-7-9.542-7-1.298 0-2.522.25-3.645.703"></path></svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-secondary" style="width: 100%; justify-content: center; padding: 12px; margin-top: 12px;">Change Password</button>
        </form>
    </div>
</div>

<script>
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        const eyeOpen = btn.querySelector('.eye-open');
        const eyeClosed = btn.querySelector('.eye-closed');
        
        if (input.type === 'password') {
            input.type = 'text';
            eyeOpen.style.display = 'none';
            eyeClosed.style.display = 'block';
        } else {
            input.type = 'password';
            eyeOpen.style.display = 'block';
            eyeClosed.style.display = 'none';
        }
    }
</script>

<?php render_admin_footer(); ?>
