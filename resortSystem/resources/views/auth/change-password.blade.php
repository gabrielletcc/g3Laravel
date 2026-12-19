@extends('admin.layouts.auth')

@section('title', 'Choose a new password')

@section('content')
    <h1 class="ad-title">Choose a new password</h1>
    <p class="ad-lead">You signed in with a temporary password. Pick your own to continue — at least 8 characters, with letters and numbers.</p>

    <form class="ad-login-form" method="POST" action="{{ route('password.change.update') }}" novalidate>
        @csrf
        @method('PUT')

        <label class="ad-field @error('password') has-error @enderror">
            <span class="ad-label">New password</span>
            <input type="password" name="password" autocomplete="new-password" required autofocus>
            <span class="ad-error">@error('password'){{ $message }}@enderror</span>
        </label>

        <label class="ad-field">
            <span class="ad-label">Confirm new password</span>
            <input type="password" name="password_confirmation" autocomplete="new-password" required>
        </label>

        <button type="submit" class="ad-btn ad-btn-dark ad-btn-block">Save password</button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="ad-login-help">
        @csrf
        Not you? <button type="submit" class="ad-text-btn">Sign out</button>
    </form>
@endsection
