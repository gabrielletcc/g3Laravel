{{-- Admin > Users. --}}
@extends('admin.layouts.app')

@section('title', 'Users')

@section('content')
    <header class="ad-page-head">
        <div>
            <p class="ad-eyebrow">Admin only</p>
            <h1 class="ad-title">Users</h1>
            <p class="ad-lead">Admin, employee and customer accounts. Hidden from the employee sidebar.</p>
        </div>
        <div class="ad-page-actions">
            @include('admin.partials.search', ['target' => '#user-table', 'placeholder' => 'Search name, username, email'])
            <button type="button" class="ad-btn ad-btn-dark ad-btn-lg" data-user-add>+ Add user</button>
        </div>
    </header>

    <div class="ad-chips" role="group" aria-label="Filter by role" data-chips-for="#user-table">
        <button type="button" class="ad-filter is-active" data-chip="all" aria-pressed="true">All · <span data-count>{{ $users->count() }}</span></button>
        @foreach (\App\Models\User::ROLES as $key => $label)
            <button type="button" class="ad-filter" data-chip="{{ $key }}" aria-pressed="false">{{ $label }} · <span data-count>{{ $counts[$key] ?? 0 }}</span></button>
        @endforeach
    </div>

    <div class="ad-card ad-table-wrap">
        <table class="ad-table" id="user-table" data-noun="users">
            <thead>
                <tr><th>Full name</th><th>Username</th><th>Email</th><th>Role</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    @include('admin.users._row', ['me' => auth()->user()])
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="ad-footnote">Passwords are stored hashed, so they never appear in this table. Admins can only reset them.</p>
@endsection

@section('dialogs')
    {{-- Add user / Edit user --}}
    <dialog class="ad-modal" id="dlg-user" aria-labelledby="user-form-title">
        <form class="ad-modal-body" data-form="user" action="{{ route('admin.users.store') }}" novalidate>
            <h2 class="ad-modal-title" id="user-form-title" data-form-title>Add user</h2>
            <label class="ad-field">
                <span class="ad-label">Full name</span>
                <input type="text" name="name" placeholder="e.g. Carla Ramos" maxlength="100">
                <span class="ad-error" data-error="name"></span>
            </label>
            <div class="ad-field-row">
                <label class="ad-field">
                    <span class="ad-label">Username</span>
                    <input type="text" name="username" placeholder="e.g. carla.r" autocomplete="off" maxlength="50">
                    <span class="ad-error" data-error="username"></span>
                </label>
                <label class="ad-field">
                    <span class="ad-label">Email</span>
                    <input type="email" name="email" placeholder="e.g. carla.r@casadeluna.ph" autocomplete="off" maxlength="100">
                    <span class="ad-error" data-error="email"></span>
                </label>
            </div>
            <fieldset class="ad-field ad-role-picker" data-role-picker>
                <legend class="ad-label">Role</legend>
                <div class="ad-role-options">
                    @foreach (\App\Models\User::ROLES as $key => $label)
                        <label class="ad-role-option">
                            <input type="radio" name="role" value="{{ $key }}" @checked($key === 'employee')>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                <span class="ad-error" data-error="role"></span>
            </fieldset>
            <div class="ad-field" data-role-locked hidden>
                <label class="ad-label" for="role-locked">Role</label>
                <select id="role-locked" disabled><option>Admin</option></select>
                <span class="ad-hint">You can’t change your own role.</span>
            </div>
            <p class="ad-hint" data-new-only>A temporary password is generated. The user changes it on first sign-in.</p>
            <div class="ad-modal-actions">
                <button type="button" class="ad-btn" data-close>Cancel</button>
                <button type="submit" class="ad-btn ad-btn-dark" data-submit-label>Create user</button>
            </div>
        </form>
    </dialog>

    {{-- Reset password · step 1 --}}
    <dialog class="ad-modal ad-modal-sm" id="dlg-reset" aria-labelledby="reset-title">
        <div class="ad-modal-body">
            <h2 class="ad-modal-title" id="reset-title">Reset password for <span data-fill="name"></span>?</h2>
            <p class="ad-muted">Their current password stops working right away, and they’ll set a new one at their next sign-in.</p>
            <div class="ad-modal-actions">
                <button type="button" class="ad-btn" data-close>Cancel</button>
                <button type="button" class="ad-btn ad-btn-dark" data-confirm-reset>Reset password</button>
            </div>
        </div>
    </dialog>

    {{-- Reset password · step 2 (also shown after Create user) --}}
    <dialog class="ad-modal ad-modal-sm" id="dlg-temp" aria-labelledby="temp-title">
        <div class="ad-modal-body">
            <h2 class="ad-modal-title" id="temp-title">Temporary password</h2>
            <p class="ad-muted ad-mt-0" data-fill="tempFor"></p>
            <div class="ad-temp-row">
                <code class="ad-temp" data-fill="temp"></code>
                <button type="button" class="ad-btn" data-copy-temp>Copy</button>
            </div>
            <p class="ad-muted ad-small">This won’t be shown again.</p>
            <div class="ad-modal-actions">
                <button type="button" class="ad-btn ad-btn-dark" data-close>Done</button>
            </div>
        </div>
    </dialog>
@endsection
