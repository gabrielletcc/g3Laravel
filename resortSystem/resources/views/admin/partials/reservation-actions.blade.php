{{--
    Row buttons for a reservation. admin.js renders the same markup
    (actionsHtml) after a status change, so keep the two in step.
    $mode: full | view | approval | arrival
--}}
@php($mode = $mode ?? 'full')
@if ($mode === 'view')
    <button type="button" class="ad-btn ad-btn-sm" data-action="view">View</button>
@elseif ($mode === 'arrival')
    @if ($reservation->status === 'approved')
        <button type="button" class="ad-btn ad-btn-dark" data-action="checkin">Check in</button>
    @elseif ($reservation->status === 'checked_in')
        <button type="button" class="ad-btn" data-action="checkout">Check out</button>
    @else
        @include('admin.partials.status-chip', ['status' => $reservation->status])
    @endif
@else
    @switch($reservation->status)
        @case('pending')
            <button type="button" class="ad-btn ad-btn-sm ad-btn-dark" data-action="approve">Approve</button>
            <button type="button" class="ad-btn ad-btn-sm" data-action="decline">Decline</button>
            @break
        @case('approved')
            <button type="button" class="ad-btn ad-btn-sm" data-action="checkin">Check in</button>
            <button type="button" class="ad-btn ad-btn-sm" data-action="view">View</button>
            @break
        @case('checked_in')
            <button type="button" class="ad-btn ad-btn-sm" data-action="checkout">Check out</button>
            <button type="button" class="ad-btn ad-btn-sm" data-action="view">View</button>
            @break
        @default
            <button type="button" class="ad-btn ad-btn-sm" data-action="view">View</button>
    @endswitch
@endif
