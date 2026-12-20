{{-- User table row. $me = logged in admin. --}}
<tr data-item="{{ json_encode($user->only(['user_id', 'name', 'username', 'email', 'role'])) }}"
    data-filter="{{ $user->role }}"
    data-name="{{ $user->name }}"
    data-self="{{ $user->is($me) ? '1' : '0' }}"
    data-update-url="{{ route('admin.users.update', $user) }}"
    data-reset-url="{{ route('admin.users.reset-password', $user) }}">
    <td class="ad-cell-key">
        <span class="ad-user-cell">
            <span class="ad-avatar ad-avatar-{{ $user->role }}">{{ $user->initials }}</span>
            <span class="ad-name">{{ $user->name }}@if ($user->is($me)) <small class="ad-muted">(you)</small>@endif</span>
        </span>
    </td>
    <td>{{ $user->username ?? '—' }}</td>
    <td>{{ $user->email }}</td>
    <td><span class="ad-role ad-role-{{ $user->role }}">{{ $user->role_label }}</span></td>
    <td class="ad-actions">
        <button type="button" class="ad-btn ad-btn-sm" data-user-edit>Edit</button>
        <button type="button" class="ad-btn ad-btn-sm" data-user-reset>Reset password</button>
    </td>
</tr>
