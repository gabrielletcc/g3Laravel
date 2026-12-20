{{-- Guest site footer. --}}
<footer class="cl-footer">
    <div class="cl-footer-inner">
        <div class="cl-footer-brand">
            @include('customer.partials.logo', ['class' => 'cl-logo-mark--lg'])
            <span class="cl-footer-name">Casa de Luna</span>
            <span class="cl-footer-tag">Resort &amp; Spa &middot; Nasugbu, Batangas</span>
        </div>

        <nav class="cl-footer-nav" aria-label="Footer">
            @include('customer.partials.nav-links')
        </nav>

        <div class="cl-footer-contact">
            <a href="tel:+639175552862">+63 917 555 2862</a>
            <span aria-hidden="true">&middot;</span>
            <a href="mailto:stay@casadelunaresort.ph">stay@casadelunaresort.ph</a>
        </div>
    </div>
    <div class="cl-footer-bar">
        <p class="cl-footer-copy">Copyright &copy; {{ date('Y') }} Casa de Luna. All rights reserved.</p>
        <a href="{{ route('admin.login') }}" class="cl-footer-staff">
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="5" y="11" width="14" height="9" rx="1"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
            Staff portal
        </a>
    </div>
</footer>
