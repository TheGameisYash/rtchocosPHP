/* js/pages/maintenance.js - Maintenance countdown timer */
                (function() {
                    const wrap = document.getElementById('countdownWrap');
                    const targetTime = new Date(wrap.getAttribute('data-target')).getTime();
                    function updateCountdown() {
                        const now = new Date().getTime();
                        const diff = targetTime - now;
                        if (diff <= 0) {
                            wrap.style.display = 'none';
                            return;
                        }
                        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        const mins = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                        const secs = Math.floor((diff % (1000 * 60)) / 1000);
                        document.getElementById('cdDays').textContent = String(days).padStart(2, '0');
                        document.getElementById('cdHours').textContent = String(hours).padStart(2, '0');
                        document.getElementById('cdMinutes').textContent = String(mins).padStart(2, '0');
                        document.getElementById('cdSeconds').textContent = String(secs).padStart(2, '0');
                    }
                    updateCountdown();
                    setInterval(updateCountdown, 1000);
                })();
