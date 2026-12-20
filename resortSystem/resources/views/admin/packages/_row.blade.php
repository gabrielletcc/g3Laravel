{{-- Package table row. --}}
<tr data-item="{{ json_encode($package->only(['package_id', 'package_name', 'description', 'price']) + ['inclusions' => $package->inclusions_list]) }}"
    data-name="{{ $package->package_name }}"
    data-update-url="{{ route('admin.packages.update', $package) }}"
    data-delete-url="{{ route('admin.packages.destroy', $package) }}">
    <td class="ad-cell-key">
        <span class="ad-name">{{ $package->package_name }}</span>
        <small class="ad-desc">{{ $package->description }}</small>
    </td>
    <td>
        <span class="ad-tags">
            @foreach ($package->inclusions_list as $tag)
                <span class="ad-tag-pill">{{ $tag }}</span>
            @endforeach
        </span>
    </td>
    <td class="ad-strong">₱{{ number_format($package->price) }}</td>
    <td class="ad-actions">
        <button type="button" class="ad-btn ad-btn-sm" data-crud-edit>Edit</button>
        <button type="button" class="ad-btn ad-btn-sm ad-btn-danger-ghost" data-crud-delete>Delete</button>
    </td>
</tr>
