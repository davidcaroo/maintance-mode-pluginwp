// Efecto typewriter y countdown para Custom Maintenance Mode Pro
(function () {
    // Typewriter effect
    function typeWriter(text, element, speed, callback) {
        let i = 0;
        function typing() {
            if (i < text.length) {
                element.textContent += text.charAt(i);
                i++;
                setTimeout(typing, speed);
            } else if (callback) {
                callback();
            }
        }
        typing();
    }
    document.addEventListener('DOMContentLoaded', function () {
        if (window.cmmData && cmmData.showTypewriter && cmmData.customMessage) {
            var el = document.querySelector('.typed-message');
            if (el) {
                el.textContent = '';
                typeWriter(cmmData.customMessage, el, 70);
            }
        }
        // Countdown
        if (window.cmmData && cmmData.countdownEnabled && cmmData.countdownDate && cmmData.countdownTime) {
            var endDate = new Date(cmmData.countdownDate + 'T' + cmmData.countdownTime);
            var daysEl = document.getElementById('days');
            var hoursEl = document.getElementById('hours');
            var minutesEl = document.getElementById('minutes');
            var secondsEl = document.getElementById('seconds');
            function pad(n) { return n < 10 ? '0' + n : n; }
            function updateCountdown() {
                var now = new Date();
                var diff = endDate - now;
                if (diff <= 0) {
                    daysEl.textContent = hoursEl.textContent = minutesEl.textContent = secondsEl.textContent = '00';
                    var section = document.querySelector('.countdown-section');
                    if (section && cmmData.endMessage) {
                        section.innerHTML = '<div class="cmm-end-message">' + cmmData.endMessage + '</div>';
                    }
                    return;
                }
                var days = Math.floor(diff / (1000 * 60 * 60 * 24));
                var hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
                var minutes = Math.floor((diff / (1000 * 60)) % 60);
                var seconds = Math.floor((diff / 1000) % 60);
                daysEl.textContent = pad(days);
                hoursEl.textContent = pad(hours);
                minutesEl.textContent = pad(minutes);
                secondsEl.textContent = pad(seconds);
            }
            updateCountdown();
            setInterval(updateCountdown, 1000);
        }
    });
})();
