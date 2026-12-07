<?php
// includes/components/workshop_booking_modal.php
// Native <dialog> seat reservation modal for live RT Chocos Workshops
$wbPrefix = isset($pathPrefix) ? $pathPrefix : '';
$wbCssVer = file_exists(dirname(__DIR__, 2) . '/css/pages/workshop-booking.css')
    ? filemtime(dirname(__DIR__, 2) . '/css/pages/workshop-booking.css') : '1';
$wbJsVer = file_exists(dirname(__DIR__, 2) . '/js/pages/workshop-booking.js')
    ? filemtime(dirname(__DIR__, 2) . '/js/pages/workshop-booking.js') : '1';
?>
<link rel="stylesheet" href="<?php echo $wbPrefix; ?>css/pages/workshop-booking.css?v=<?php echo $wbCssVer; ?>">

<dialog id="workshop-booking-dialog" class="wb-dialog" closedby="any" aria-labelledby="wb-dialog-title">
  <div class="wb-card">
    <button type="button" class="wb-close-btn" id="wb-close-btn" aria-label="Close booking dialog">&times;</button>

    <div class="wb-header">
      <div class="wb-badge">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
          <line x1="16" y1="2" x2="16" y2="6"></line>
          <line x1="8" y1="2" x2="8" y2="6"></line>
          <line x1="3" y1="10" x2="21" y2="10"></line>
        </svg>
        <span>Workshop Seat Reservation</span>
      </div>
      <h1 id="wb-dialog-title" class="wb-title">Reserve Your Seat</h1>
      <p id="wb-subtitle" class="wb-subtitle">Complete your details below to confirm your spot with RT Chocos Academy.</p>
    </div>

    <div class="wb-summary-box">
      <div class="wb-summary-head">
        <h2 id="wb-workshop-title" class="wb-workshop-title">Workshop Title</h2>
        <span id="wb-workshop-price" class="wb-price-pill">₹4,999</span>
      </div>
      <p id="wb-workshop-desc" class="wb-workshop-desc"></p>
      <div class="wb-meta-row">
        <span id="wb-duration-pill" class="wb-tag">⏱ 1 Day</span>
        <span id="wb-level-pill" class="wb-tag">All Levels</span>
        <span id="wb-mode-pill" class="wb-tag">Online</span>
        <span id="wb-seats-pill" class="wb-tag wb-tag-seats">Open</span>
      </div>
      <p id="wb-schedule-line" class="wb-schedule-line"></p>
    </div>

    <form id="workshop-booking-form" class="wb-form" method="post" action="<?php echo $wbPrefix; ?>api/workshops.php" novalidate>
      <input type="text" name="nickname" class="visually-hidden" tabindex="-1" autocomplete="off" aria-hidden="true" />
      <?php require_once dirname(__DIR__) . '/security/form_shield.php'; echo rt_form_shield_fields('workshops', false); ?>
      <input type="hidden" id="wb-workshop-id" name="workshop_id" value="" />

      <div class="wb-field">
        <label for="wb-name" class="wb-label">Full Name <span aria-hidden="true">*</span></label>
        <input
          type="text"
          id="wb-name"
          name="attendee_name"
          class="wb-input"
          autocomplete="name"
          minlength="2"
          maxlength="120"
          enterkeyhint="next"
          placeholder="Your full name"
          data-error="wb-name-error"
          autofocus
          required
        />
        <div id="wb-name-error" class="wb-error-msg">
          <span role="img" aria-label="Error">❌</span> Please enter your full name (at least 2 characters).
        </div>
      </div>

      <div class="wb-grid-2">
        <div class="wb-field">
          <label for="wb-email" class="wb-label">Email Address <span aria-hidden="true">*</span></label>
          <span id="wb-email-hint" class="wb-hint">Format: name@example.com</span>
          <input
            type="email"
            id="wb-email"
            name="attendee_email"
            class="wb-input"
            autocomplete="email"
            autocorrect="off"
            autocapitalize="none"
            spellcheck="false"
            enterkeyhint="next"
            placeholder="name@example.com"
            aria-describedby="wb-email-hint"
            data-error="wb-email-error"
            required
          />
          <div id="wb-email-error" class="wb-error-msg">
            <span role="img" aria-label="Error">❌</span> Enter a valid email address like name@example.com.
          </div>
        </div>

        <div class="wb-field">
          <label for="wb-phone" class="wb-label">Phone / WhatsApp <span aria-hidden="true">*</span></label>
          <span id="wb-phone-hint" class="wb-hint">Used for Zoom / studio updates</span>
          <input
            type="tel"
            id="wb-phone"
            name="attendee_phone"
            class="wb-input"
            autocomplete="tel"
            inputmode="tel"
            enterkeyhint="next"
            pattern="[+0-9()\s\-]{7,20}"
            placeholder="+91 98XXXXXXXX"
            aria-describedby="wb-phone-hint"
            data-error="wb-phone-error"
            required
          />
          <div id="wb-phone-error" class="wb-error-msg">
            <span role="img" aria-label="Error">❌</span> Enter a valid 7-15 digit phone or WhatsApp number.
          </div>
        </div>
      </div>

      <div class="wb-grid-2">
        <div class="wb-field">
          <label for="wb-seats" class="wb-label">Number of Seats <span aria-hidden="true">*</span></label>
          <select id="wb-seats" name="seats" class="wb-input" data-error="wb-seats-error" required>
            <option value="1">1 Seat</option>
            <option value="2">2 Seats</option>
            <option value="3">3 Seats</option>
            <option value="4">4 Seats</option>
            <option value="5">5 Seats</option>
          </select>
          <div id="wb-seats-error" class="wb-error-msg">
            <span role="img" aria-label="Error">❌</span> Select a valid seat count.
          </div>
        </div>

        <div class="wb-total-card" aria-live="polite">
          <span class="wb-total-label">Total Workshop Fee</span>
          <strong id="wb-total-amount" class="wb-total-value">₹4,999</strong>
        </div>
      </div>

      <div class="wb-field">
        <label for="wb-notes" class="wb-label">Questions or Dietary Notes (Optional)</label>
        <textarea
          id="wb-notes"
          name="notes"
          class="wb-input wb-textarea"
          rows="2"
          maxlength="1000"
          enterkeyhint="done"
          placeholder="Skill level, equipment questions, or studio preferences..."
        ></textarea>
      </div>

      <div id="wb-form-feedback" class="wb-feedback" role="status" aria-live="polite"></div>

      <button type="submit" id="wb-submit-btn" class="wb-submit-btn">
        <span id="wb-submit-text">Confirm Seat Reservation</span>
      </button>
    </form>

    <div id="wb-success-state" class="wb-success-state" hidden>
      <div class="wb-success-icon" aria-hidden="true">✓</div>
      <h2 class="wb-success-title">Reservation Confirmed</h2>
      <p id="wb-success-message" class="wb-success-desc"></p>
      <div class="wb-ref-box">
        <span>Booking Reference</span>
        <strong id="wb-booking-ref">RTW-0000</strong>
      </div>
      <button type="button" id="wb-done-btn" class="wb-done-btn">Done</button>
    </div>
  </div>
</dialog>

<script src="<?php echo $wbPrefix; ?>js/pages/workshop-booking.js?v=<?php echo $wbJsVer; ?>"></script>
