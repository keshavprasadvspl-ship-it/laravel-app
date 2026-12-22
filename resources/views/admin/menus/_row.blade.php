<tr>
    <form action="{{ route('admin.menus.update', $node->id) }}" method="POST">
        @csrf
        @method('PUT')
        <td>
            <div style="display:flex; align-items:center; gap:6px; padding-left: {{ $depth * 18 }}px;">
                @if($depth > 0)<span style="color:#94a3b8;">↳</span>@endif
                <input type="text" name="label" value="{{ $node->label }}" class="form-input" style="padding: 5px 8px; font-size: 13px; min-width: 140px;" required>
            </div>
            @if($node->icon_class)
                <input type="text" name="icon_class" value="{{ $node->icon_class }}" class="form-input" style="margin-top:4px; padding:3px 6px; font-size:11px;" placeholder="Icon class">
            @endif
        </td>
        <td>
            <input type="text" name="url" value="{{ $node->url }}" class="form-input" style="padding: 5px 8px; font-size: 12.5px; min-width: 150px;" required>
            <input type="hidden" name="parent_id" value="{{ $node->parent_id }}">
            <input type="hidden" name="target" value="{{ $node->target }}">
        </td>
        <td>
            <input type="number" name="sort_order" value="{{ $node->sort_order }}" class="form-input" style="padding: 5px 8px; font-size: 12.5px; width: 65px;">
        </td>
        <td style="text-align: center;">
            <input type="checkbox" name="is_active" value="1" {{ $node->is_active ? 'checked' : '' }}>
        </td>
        <td style="white-space: nowrap;">
            <button type="submit" class="btn btn-primary btn-sm">Save</button>
            <button type="button" class="btn btn-danger btn-sm" onclick="if(confirm('Delete {{ addslashes($node->label) }} and any sub-items?')) document.getElementById('del-nav-{{ $node->id }}').submit();">Delete</button>
        </td>
    </form>
</tr>
<form id="del-nav-{{ $node->id }}" action="{{ route('admin.menus.destroy', $node->id) }}" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>
