@if (session('success'))
    <div class="ad-alert ad-alert-success" role="status">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="ad-alert ad-alert-error" role="alert">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="ad-alert ad-alert-error" role="alert">
        Please fix the following:
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
