{{-- Staff reset password page. --}}
@extends('admin.layouts.auth')

@section('title', 'Reset your password')

@section('content')
    <h1 class="ad-title">Reset your password</h1>
    <p class="ad-lead">Choose a new password — at least 8 characters, with letters and numbers.</p>

    <form class="ad-login-form" method="POST" action="{{ route('password.store') }}" novalidate
          data-confirm="Save your new password?" data-confirm-text="Your old password will stop working right away." data-confirm-ok="Save password">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <label class="ad-field @error('email') has-error @enderror">
            <span class="ad-label">Email</span>
            <input type="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required>
            <span class="ad-error">@error('email'){{ $message }}@enderror</span>
        </label>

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
@endsection
