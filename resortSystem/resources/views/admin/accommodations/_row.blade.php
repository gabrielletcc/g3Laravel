{{-- Accommodation table row. Also returned by the server after saving. --}}
<tr data-item="{{ json_encode($accommodation->only(['accommodation_id', 'accommodation_name', 'description', 'capacity', 'price_per_night', 'availability_status'])) }}"
    data-name="{{ $accommodation->accommodation_name }}"
    data-active="{{ $accommodation->activeReservations->pluck('code')->implode(', ') }}"
    data-update-url="{{ route('admin.accommodations.update', $accommodation) }}"
    data-delete-url="{{ route('admin.accommodations.destroy', $accommodation) }}"
    data-maintenance-url="{{ route('admin.accommodations.maintenance', $accommodation) }}">
    <td class="ad-cell-key">
        <span class="ad-name">{{ $accommodation->accommodation_name }}</span>
        <small class="ad-desc">{{ $accommodation->description }}</small>
    </td>
    <td class="ad-nowrap">{{ $accommodation->capacity }} {{ Str::plural('guest', $accommodation->capacity) }}</td>
    <td>₱{{ number_format($accommodation->price_per_night) }}</td>
    <td>@include('admin.partials.status-chip', ['status' => $accommodation->availability_status])</td>
    <td class="ad-actions">
        <button type="button" class="ad-btn ad-btn-sm" data-crud-edit>Edit</button>
        <button type="button" class="ad-btn ad-btn-sm ad-btn-danger-ghost" data-crud-delete>Delete</button>
    </td>
</tr>
