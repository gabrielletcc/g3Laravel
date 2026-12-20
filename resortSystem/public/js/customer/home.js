// Home page villa slideshow.
document.addEventListener('DOMContentLoaded', function () {
    var carousel = document.getElementById('villa-carousel');
    if (!carousel) return;

    var slides = Array.prototype.slice.call(carousel.querySelectorAll('.cl-slide'));
    var dots = Array.prototype.slice.call(document.querySelectorAll('.cl-dot'));
    var progress = carousel.querySelector('.cl-carousel-progress span');
    var current = 0;
    var pausedBy = {};

    if (slides.length < 2) {
        if (progress) progress.parentNode.hidden = true;
        return;
    }

    carousel.classList.add('is-ready');

    function restartProgress() {
        if (!progress) return;
        progress.classList.remove('is-running');
        void progress.offsetWidth; // reflow so the fill animation starts again from zero
        progress.classList.add('is-running');
    }

    function show(index) {
        current = (index + slides.length) % slides.length;

        slides.forEach(function (slide, i) {
            var active = i === current;
            slide.hidden = false;
            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', active ? 'false' : 'true');
            slide.inert = !active;
        });

        dots.forEach(function (dot, i) {
            var active = i === current;
            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-selected', active ? 'true' : 'false');
            dot.tabIndex = active ? 0 : -1;
        });

        restartProgress();
    }

    function setPaused(reason, paused) {
        if (paused) pausedBy[reason] = true;
        else delete pausedBy[reason];
        carousel.classList.toggle('is-paused', Object.keys(pausedBy).length > 0);
    }

    // next slide when the progress animation ends
    if (progress) {
        progress.addEventListener('animationend', function () {
            show(current + 1);
        });
    }

    dots.forEach(function (dot, i) {
        dot.addEventListener('click', function () { show(i); });
        dot.addEventListener('keydown', function (e) {
            var next = null;
            if (e.key === 'ArrowRight') next = current + 1;
            if (e.key === 'ArrowLeft') next = current - 1;
            if (e.key === 'Home') next = 0;
            if (e.key === 'End') next = slides.length - 1;
            if (next === null) return;
            e.preventDefault();
            show(next);
            dots[current].focus();
        });
    });

    carousel.addEventListener('mouseenter', function () { setPaused('hover', true); });
    carousel.addEventListener('mouseleave', function () { setPaused('hover', false); });
    carousel.addEventListener('focusin', function () { setPaused('focus', true); });
    carousel.addEventListener('focusout', function (e) {
        if (!carousel.contains(e.relatedTarget)) setPaused('focus', false);
    });
    document.addEventListener('visibilitychange', function () {
        setPaused('hidden-tab', document.hidden);
    });

    // swipe on phones
    var startX = null;
    carousel.addEventListener('touchstart', function (e) {
        startX = e.touches[0].clientX;
    }, { passive: true });
    carousel.addEventListener('touchend', function (e) {
        if (startX === null) return;
        var dx = e.changedTouches[0].clientX - startX;
        startX = null;
        if (Math.abs(dx) > 50) show(current + (dx < 0 ? 1 : -1));
    });

    show(0);
});
