@php
    $children = data_get($category, 'children', []);
    if ($children instanceof \Illuminate\Support\Collection) {
        $hasChildren = $children->isNotEmpty();
    } else {
        $hasChildren = !empty($children);
    }
    $id = data_get($category, 'id');
    $name = data_get($category, 'category_name');
    $selectedIds = $selectedIds ?? [];
@endphp

@if ($hasChildren)
    @foreach ($children as $child)
        @include('admin.category.partials.category-post-checkbox', [
            'category' => $child,
            'level' => ($level ?? 0) + 1,
            'selectedIds' => $selectedIds,
        ])
    @endforeach
@else
    <div class="custom-control custom-checkbox mb-1">
        <input type="checkbox" class="custom-control-input" name="category_id[]" value="{{ $id }}"
            id="cat-{{ $id }}" {{ in_array((string) $id, array_map('strval', $selectedIds)) ? 'checked' : '' }}>
        <label class="custom-control-label" for="cat-{{ $id }}">
            @if (($level ?? 0) > 0)
                {!! str_repeat('&nbsp;&nbsp;&nbsp;&nbsp;', $level ?? 0) !!}→&nbsp;
            @endif
            {{ $name }}
        </label>
    </div>
@endif
