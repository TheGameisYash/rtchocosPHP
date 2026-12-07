/* js/pages/innovation-lab-waitlist.js - Coming soon waitlist submission */
    document.addEventListener('DOMContentLoaded', function() {
      const form = document.getElementById('labWaitlistForm');
      const emailInput = document.getElementById('waitlistEmail');
      const btn = document.getElementById('waitlistBtn');
      const feedback = document.getElementById('waitlistFeedback');

      if (form) {
        form.addEventListener('submit', function(e) {
          e.preventDefault();
          const email = emailInput.value.trim();
          if (!email) return;

          btn.disabled = true;
          const origHtml = btn.innerHTML;
          btn.innerHTML = '<span>Registering...</span>';
          feedback.className = 'lab-cs-feedback';
          feedback.style.display = 'none';

          fetch('api/subscribe.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
              email: email,
              source: 'Innovation Lab Waitlist',
              nickname: (form.querySelector('input[name="nickname"]') || {}).value || '',
              website_url_hp: (form.querySelector('input[name="website_url_hp"]') || {}).value || '',
              rt_form_ts: (form.querySelector('input[name="rt_form_ts"]') || {}).value || ''
            })
          })
          .then(res => res.json())
          .then(data => {
            btn.disabled = false;
            btn.innerHTML = origHtml;
            if (data.status === 'success') {
              feedback.className = 'lab-cs-feedback success';
              feedback.innerHTML = '✓ ' + (data.message || "You're on the early access list! We'll notify you as soon as the Innovation Lab opens.");
              feedback.style.display = 'block';
              form.reset();
            } else {
              feedback.className = 'lab-cs-feedback error';
              feedback.innerHTML = '✕ ' + (data.message || 'Something went wrong. Please try again.');
              feedback.style.display = 'block';
            }
          })
          .catch(err => {
            btn.disabled = false;
            btn.innerHTML = origHtml;
            feedback.className = 'lab-cs-feedback error';
            feedback.innerHTML = '✕ Network error. Please try again or email us directly.';
            feedback.style.display = 'block';
          });
        });
      }
    });
