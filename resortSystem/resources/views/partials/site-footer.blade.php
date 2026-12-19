<footer class="site-footer">
    <div class="site-footer-logo">
        <span class="site-footer-mark">C</span>
        <span class="site-footer-name">Casa de Luna</span>
    </div>
    <nav class="site-nav">
        <a href="{{ route('home') }}">home</a>
        <a href="{{ route('villas.index') }}">villas</a>
        <a href="{{ route('experiences.index') }}">experiences</a>
        <a href="{{ route('booking.search') }}">book with us</a>
    </nav>
    <p class="site-footer-copy">Copyright &copy; {{ date('Y') }} All rights reserved Casa de Luna</p>
</footer>
