{{-- Amenity table row. --}}
<tr data-item="{{ json_encode($amenity->only(['amenity_id', 'amenity_name', 'description', 'price_per_use'])) }}"
    data-name="{{ $amenity->amenity_name }}"
    data-update-url="{{ route('admin.amenities.update', $amenity) }}"
    data-delete-url="{{ route('admin.amenities.destroy', $amenity) }}">
    <td class="ad-muted">AM-{{ str_pad($amenity->amenity_id, 2, '0', STR_PAD_LEFT) }}</td>
    <td class="ad-cell-key"><span class="ad-name">{{ $amenity->amenity_name }}</span></td>
    <td class="ad-muted">{{ $amenity->description }}</td>
    <td>₱{{ number_format($amenity->price_per_use) }}</td>
    <td class="ad-actions">
        <button type="button" class="ad-btn ad-btn-sm" data-crud-edit>Edit</button>
        <button type="button" class="ad-btn ad-btn-sm ad-btn-danger-ghost" data-crud-delete>Delete</button>
    </td>
</tr>
