/*
 * Scroll reveal: anything marked data-reveal fades in when it scrolls into
 * view, once. Styling lives in customer.css under "Scroll reveal".
 * Elements stay visible if this script never runs: the layout only hides them
 * once <html> has the "cl-js" class.
 */
document.addEventListener('DOMContentLoaded', function () {
    var items = document.querySelectorAll('[data-reveal]');
    if (!items.length) return;

    function reveal(el) {
        el.classList.add('is-revealed');
    }

    if (!('IntersectionObserver' in window)) {
        items.forEach(reveal);
        return;
    }

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            reveal(entry.target);
            observer.unobserve(entry.target);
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
