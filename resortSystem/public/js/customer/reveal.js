/*
 * Scroll reveal: anything marked data-reveal fades in when it scrolls into
 * view. By default it happens once. Elements marked data-reveal="repeat"
 * hide again when they leave the screen and fade in again on the next
 * scroll. Styling lives in customer.css under "Scroll reveal".
 * Elements stay visible if this script never runs: the layout only hides them
 * once <html> has the "cl-js" class.
 */
document.addEventListener('DOMContentLoaded', function () {
    var items = document.querySelectorAll('[data-reveal]');
    if (!items.length) return;

    function reveal(el) {
        el.classList.add('is-revealed');
    }

    function repeats(el) {
        return el.getAttribute('data-reveal') === 'repeat';
    }

    if (!('IntersectionObserver' in window)) {
        items.forEach(reveal);
        return;
    }

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            var el = entry.target;

            if (entry.isIntersecting) {
                reveal(el);
                if (!repeats(el)) observer.unobserve(el);
            } else if (repeats(el)) {
                el.classList.remove('is-revealed');
            }
        });
    }, {
        threshold: 0.18,
        rootMargin: '0px 0px -8% 0px'
    });

    items.forEach(function (el) { observer.observe(el); });

    // Linking to #villa-3 from the home page jumps straight there, so show it right away.
    if (location.hash) {
        var target = document.getElementById(location.hash.slice(1));
        if (target && target.hasAttribute('data-reveal')) reveal(target);
    }
});