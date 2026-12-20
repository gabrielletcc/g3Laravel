// Fade in on scroll for [data-reveal].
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

    // show the #hash target right away
    if (location.hash) {
        var target = document.getElementById(location.hash.slice(1));
        if (target && target.hasAttribute('data-reveal')) reveal(target);
    }
});