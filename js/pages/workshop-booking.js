/* js/pages/workshop-booking.js - Accessible <dialog> controller, live validation, & booking AJAX */
(function () {
  var activeWorkshop = {
    id: 0,
    title: '',
    price: 0,
    priceLabel: '₹0',
    maxSeats: 0,
    availableSeats: 99
  };

  function getPrefix() {
    return (typeof pathPrefix !== 'undefined' && pathPrefix) ? pathPrefix : '';
  }

  function formatINR(amount) {
    var num = Number(amount) || 0;
    if (num <= 0) return 'Free / RSVP';
    return '₹' + Math.round(num).toLocaleString('en-IN');
  }

  function updateTotalDisplay() {
    var seatsSelect = document.getElementById('wb-seats');
    var totalEl = document.getElementById('wb-total-amount');
    if (!seatsSelect || !totalEl) return;
    var count = parseInt(seatsSelect.value, 10) || 1;
    var unit = Number(activeWorkshop.price) || 0;
    totalEl.textContent = unit > 0 ? formatINR(unit * count) : (activeWorkshop.priceLabel || 'Free');
  }

  function populateSeatOptions(maxAllowed) {
    var seatsSelect = document.getElementById('wb-seats');
    if (!seatsSelect) return;
    var limit = Math.max(1, Math.min(10, Number(maxAllowed) || 10));
    seatsSelect.innerHTML = '';
    for (var i = 1; i <= limit; i++) {
      var opt = document.createElement('option');
      opt.value = String(i);
      opt.textContent = i === 1 ? '1 Seat' : (i + ' Seats');
      seatsSelect.appendChild(opt);
    }
    updateTotalDisplay();
  }

  function resetFormUI(form) {
    if (!form) return;
    form.reset();
    form.hidden = false;
    form.style.display = 'flex';
    form.querySelectorAll('input, select, textarea').forEach(function (el) {
      el.classList.remove('user-invalid-fallback', 'user-valid-fallback');
      el.setAttribute('aria-invalid', 'false');
    });
    var feedback = document.getElementById('wb-form-feedback');
    if (feedback) {
      feedback.className = 'wb-feedback';
      feedback.style.display = 'none';
      feedback.textContent = '';
    }
    var successState = document.getElementById('wb-success-state');
    if (successState) {
      successState.hidden = true;
    }
  }

  window.openWorkshopBookingModalFromButton = function (btn) {
    var dialog = document.getElementById('workshop-booking-dialog');
    if (!dialog || !btn) return;

    var ds = btn.dataset || {};
    activeWorkshop = {
      id: parseInt(ds.workshopId || '0', 10),
      title: ds.workshopTitle || 'RT Chocos Workshop',
      price: parseFloat(ds.workshopPrice || '0'),
      priceLabel: ds.workshopPriceLabel || 'Open',
      maxSeats: parseInt(ds.workshopMaxSeats || '0', 10),
      availableSeats: parseInt(ds.workshopAvailableSeats || '99', 10)
    };

    var idInput = document.getElementById('wb-workshop-id');
    var titleEl = document.getElementById('wb-workshop-title');
    var priceEl = document.getElementById('wb-workshop-price');
    var descEl = document.getElementById('wb-workshop-desc');
    var durEl = document.getElementById('wb-duration-pill');
    var lvlEl = document.getElementById('wb-level-pill');
    var modeEl = document.getElementById('wb-mode-pill');
    var seatsEl = document.getElementById('wb-seats-pill');
    var schedEl = document.getElementById('wb-schedule-line');

    if (idInput) idInput.value = String(activeWorkshop.id);
    if (titleEl) titleEl.textContent = activeWorkshop.title;
    if (priceEl) priceEl.textContent = activeWorkshop.price > 0 ? formatINR(activeWorkshop.price) : activeWorkshop.priceLabel;
    if (descEl) {
      descEl.textContent = ds.workshopDescription || '';
      descEl.style.display = ds.workshopDescription ? 'block' : 'none';
    }
    if (durEl) durEl.textContent = '⏱ ' + (ds.workshopDuration || '1 Day');
    if (lvlEl) lvlEl.textContent = ds.workshopLevel || 'All Levels';
    if (modeEl) modeEl.textContent = '📍 ' + (ds.workshopMode || 'Live Session');
    if (seatsEl) {
      seatsEl.textContent = activeWorkshop.maxSeats > 0
        ? (activeWorkshop.availableSeats + ' seats open')
        : 'Open Registration';
    }
    if (schedEl) {
      var info = [ds.workshopSchedule, ds.workshopLocation].filter(Boolean).join(' · ');
      schedEl.textContent = info ? ('📅 ' + info) : '';
      schedEl.style.display = info ? 'block' : 'none';
    }

    var form = document.getElementById('workshop-booking-form');
    resetFormUI(form);
    populateSeatOptions(activeWorkshop.maxSeats > 0 ? activeWorkshop.availableSeats : 10);

    dialog.returnValue = '';
    if (typeof dialog.showModal === 'function') {
      dialog.showModal();
    } else {
      dialog.setAttribute('open', 'open');
    }
  };

  function setupDialogAndValidation() {
    var dialog = document.getElementById('workshop-booking-dialog');
    if (!dialog) return;

    var closeBtn = document.getElementById('wb-close-btn');
    var doneBtn = document.getElementById('wb-done-btn');
    var form = document.getElementById('workshop-booking-form');
    var seatsSelect = document.getElementById('wb-seats');

    if (closeBtn) closeBtn.addEventListener('click', function () { dialog.close(); });
    if (doneBtn) doneBtn.addEventListener('click', function () { dialog.close(); });

    dialog.addEventListener('close', function () {
      dialog.returnValue = '';
    });

    // Progressive enhancement light-dismiss fallback when closedBy is unsupported
    if (!('closedBy' in HTMLDialogElement.prototype)) {
      var isOutside = function (e) {
        var r = dialog.getBoundingClientRect();
        return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
      };
      var pressedOutside = false;
      dialog.addEventListener('pointerdown', function (e) { pressedOutside = isOutside(e); });
      dialog.addEventListener('pointerup', function (e) {
        if (pressedOutside && isOutside(e)) dialog.close();
      });
    }

    if (seatsSelect) {
      seatsSelect.addEventListener('change', updateTotalDisplay);
    }

    // Accessible validation syncing + fallback for browsers lacking :user-invalid
    var linkError = function (el, shown) {
      var errorId = el.dataset ? el.dataset.error : '';
      if (!errorId) return;
      var ids = (el.getAttribute('aria-describedby') || '').split(/\s+/).filter(function (id) {
        return id && id !== errorId;
      });
      if (shown) ids.push(errorId);
      if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
      else el.removeAttribute('aria-describedby');
    };

    var announcer = document.createElement('div');
    announcer.setAttribute('aria-live', 'polite');
    announcer.className = 'visually-hidden';
    dialog.appendChild(announcer);

    var dirty = new WeakMap();
    var supportsUserInvalid = typeof CSS !== 'undefined' && CSS.supports && CSS.supports('selector(:user-invalid)');

    if (form) {
      var syncControl = function (el, announce) {
        if (!el || !el.matches || !el.matches('input, select, textarea') || el.name === 'nickname') return;
        var invalid = supportsUserInvalid ? el.matches(':user-invalid') : !el.validity.valid;
        if (!supportsUserInvalid) {
          el.classList.toggle('user-invalid-fallback', invalid);
          el.classList.toggle('user-valid-fallback', !invalid);
        }
        el.setAttribute('aria-invalid', invalid ? 'true' : 'false');
        linkError(el, invalid);
        if (announce && invalid && el.dataset.error) {
          var errNode = document.getElementById(el.dataset.error);
          if (errNode) announcer.textContent = errNode.textContent.trim();
        }
      };

      form.querySelectorAll('input, select, textarea').forEach(function (el) {
        if (el.name !== 'nickname') el.setAttribute('aria-invalid', 'false');
      });

      form.addEventListener('blur', function (e) {
        var st = dirty.get(e.target) || { interacted: false, blurred: false };
        st.blurred = true;
        dirty.set(e.target, st);
        if (supportsUserInvalid || st.interacted) syncControl(e.target, true);
      }, true);

      form.addEventListener('input', function (e) {
        var st = dirty.get(e.target) || { interacted: false, blurred: false };
        st.interacted = true;
        dirty.set(e.target, st);
        if (e.target.getAttribute('aria-invalid') === 'true' || st.blurred) {
          syncControl(e.target, false);
        }
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var controls = Array.prototype.slice.call(form.querySelectorAll('input, select, textarea')).filter(function (el) {
          return el.type !== 'hidden' && el.name !== 'nickname';
        });

        var firstInvalid = null;
        controls.forEach(function (el) {
          dirty.set(el, { interacted: true, blurred: true });
          if (!el.validity.valid) {
            if (!firstInvalid) firstInvalid = el;
            if (!supportsUserInvalid) {
              el.classList.add('user-invalid-fallback');
            }
            el.setAttribute('aria-invalid', 'true');
            linkError(el, true);
          } else {
            syncControl(el, false);
          }
        });

        if (firstInvalid) {
          firstInvalid.focus();
          return;
        }

        var submitBtn = document.getElementById('wb-submit-btn');
        var submitText = document.getElementById('wb-submit-text');
        var feedback = document.getElementById('wb-form-feedback');
        if (feedback) {
          feedback.className = 'wb-feedback';
          feedback.style.display = 'none';
          feedback.textContent = '';
        }

        var origText = submitText ? submitText.textContent : 'Confirm Seat Reservation';
        if (submitBtn) submitBtn.disabled = true;
        if (submitText) submitText.textContent = 'Reserving Seat...';

        var payload = {
          workshop_id: activeWorkshop.id,
          attendee_name: (document.getElementById('wb-name') || {}).value || '',
          attendee_email: (document.getElementById('wb-email') || {}).value || '',
          attendee_phone: (document.getElementById('wb-phone') || {}).value || '',
          seats: parseInt((document.getElementById('wb-seats') || {}).value || '1', 10),
          notes: (document.getElementById('wb-notes') || {}).value || '',
          nickname: (form.querySelector('input[name="nickname"]') || {}).value || '',
          website_url_hp: (form.querySelector('input[name="website_url_hp"]') || {}).value || '',
          rt_form_ts: (form.querySelector('input[name="rt_form_ts"]') || {}).value || ''
        };

        fetch(getPrefix() + 'api/workshops.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        })
          .then(function (res) {
            return res.json().then(function (data) {
              return { ok: res.ok, data: data };
            });
          })
          .then(function (result) {
            if (submitBtn) submitBtn.disabled = false;
            if (submitText) submitText.textContent = origText;

            var data = result.data || {};
            if (result.ok && data.success) {
              form.hidden = true;
              form.style.display = 'none';
              var successEl = document.getElementById('wb-success-state');
              var msgEl = document.getElementById('wb-success-message');
              var refEl = document.getElementById('wb-booking-ref');
              if (successEl) successEl.hidden = false;
              if (msgEl) {
                msgEl.textContent = 'Reserved ' + data.seats + ' seat(s) for "' + data.workshop_title + '". Confirmation details will be shared with ' + payload.attendee_email + '.';
              }
              if (refEl) refEl.textContent = data.booking_ref || 'CONFIRMED';

              // Live-update matching workshop card(s) on the page
              document.querySelectorAll('.workshop-card[data-workshop-id="' + activeWorkshop.id + '"]').forEach(function (card) {
                var btn = card.querySelector('button[data-workshop-id]');
                var badge = card.querySelector('[data-seats-badge]');
                if (data.max_seats > 0 && btn) {
                  btn.dataset.workshopAvailableSeats = String(data.remaining_seats);
                  if (badge) {
                    if (data.remaining_seats <= 0) {
                      badge.className = 'workshop-status-pill full';
                      badge.textContent = 'Sold Out';
                      card.dataset.status = 'full';
                      btn.textContent = 'Batch Full · Join Waitlist';
                      btn.setAttribute('onclick', "openWorkshopNotifyModal(this.dataset.workshopTitle, this.dataset.workshopDuration, this.dataset.workshopLevel, this.dataset.workshopId)");
                    } else {
                      badge.className = data.remaining_seats <= 5 ? 'workshop-status-pill low' : 'workshop-status-pill open';
                      badge.textContent = data.remaining_seats <= 5
                        ? ('Only ' + data.remaining_seats + ' seats left')
                        : (data.remaining_seats + ' seats open');
                    }
                  }
                }
              });
            } else {
              if (feedback) {
                feedback.className = 'wb-feedback error';
                feedback.style.display = 'block';
                feedback.textContent = data.message || 'Unable to complete booking. Please review your details.';
              }
              if (data.field) {
                var badField = form.querySelector('[name="' + data.field + '"]');
                if (badField) badField.focus();
              }
            }
          })
          .catch(function () {
            if (submitBtn) submitBtn.disabled = false;
            if (submitText) submitText.textContent = origText;
            if (feedback) {
              feedback.className = 'wb-feedback error';
              feedback.style.display = 'block';
              feedback.textContent = 'Network error while reserving your seat. Please try again.';
            }
          });
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setupDialogAndValidation);
  } else {
    setupDialogAndValidation();
  }
})();
