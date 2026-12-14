<option value="{{$category['id']}}" <?= $parent_id == $category['id'] ? 'selected' : '' ?>>
    @if ($level > 0)
        {!! str_repeat('&nbsp;&nbsp;&nbsp;', $level) !!} <!-- Indentation for hierarchical display -->
    @endif
    {{$category['category_name']}}
</option>
@if (!empty($category['children']))
    @foreach ($category['children'] as $child)
        @include('admin.category.partials.category-option', ['category' => $child, 'level' => $level + 1])
    @endforeach
@endif
