{{-- Status label in guest wording. Pass 'small' => true for the list. --}}
@php
    $guestLabels = [
        'pending' => 'Awaiting confirmation',
        'approved' => 'Confirmed',
        'checked_in' => 'Checked in',
        'checked_out' => 'Completed',
        'declined' => 'Declined',
        'cancelled' => 'Cancelled',
    ];
@endphp
<span class="cl-status cl-status--{{ $reservation->status }} {{ $small ?? false ? 'cl-status--sm' : '' }}">
    {{ $guestLabels[$reservation->status] ?? $reservation->status_label }}
</span>
