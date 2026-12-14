<tr id="{{$category['id']}}" data-id="{{base64_encode($category['id'])}}">
    <td>
        @if ($level > 0)
            {!! str_repeat('&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;', $level) !!}→&nbsp; <!-- Indentation for hierarchical display -->
        @endif
        {{$category['category_name']}}
    </td>
    <td>
        @if ($category['status'] == 1)
            <span class="badge bg-label-success">Active</span>
        @else
            <span class="badge bg-label-danger">Inactive</span>
        @endif
    </td>
    <td>
        <div class="d-flex align-items-sm-center justify-content-sm-center">
            <a class="btn btn-sm btn-icon" href="{{url('admin/category/form/'.base64_encode($category['id']))}}"><i class="ti ti-edit text-warning"></i></a>
            <!-- <button class="btn btn-sm btn-icon delete-record me-2"><i class="ti ti-trash text-danger"></i></button> -->
        </div>
    </td>
</tr>
@if (!empty($category['children']))
    @foreach ($category['children'] as $child)
        @include('admin.category.partials.category-list-item', ['category' => $child, 'level' => $level + 1])
    @endforeach
@endif
