{{-- Reservation table row. --}}
<tr @include('admin.partials.reservation-data') data-filter="{{ $reservation->status }}">
    <td class="ad-cell-key">{{ $reservation->code }}</td>
    <td>@include('admin.partials.guest-cell', ['name' => $reservation->guest_name, 'sub' => $reservation->guest_email ?? '—'])</td>
    <td>{{ $reservation->accommodation?->accommodation_name ?? 'Deleted accommodation' }}</td>
    <td>{{ $reservation->check_in_date->format('M j, Y') }}</td>
    <td>{{ $reservation->check_out_date->format('M j, Y') }}</td>
    <td>₱{{ number_format($reservation->total_price) }}</td>
    <td class="js-status">
        @include('admin.partials.status-chip', ['status' => $reservation->status])
        @if ($reservation->isPaid())
            <span class="ad-chip ad-chip-paid">Paid</span>
        @else
            <span class="ad-chip ad-chip-unpaid">Unpaid</span>
        @endif
    </td>
    <td class="ad-actions js-actions" data-mode="full">@include('admin.partials.reservation-actions')</td>
</tr>
