{{-- Status label. $status --}}
@php
    $labels = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'checked_in' => 'Checked in',
        'checked_out' => 'Checked out',
        'declined' => 'Declined',
        'cancelled' => 'Cancelled',
        'available' => 'Available',
        'occupied' => 'Occupied',
        'maintenance' => 'Maintenance',
    ];
@endphp
<span class="ad-chip ad-chip-{{ $status }}">{{ $labels[$status] ?? ucfirst($status) }}</span>
