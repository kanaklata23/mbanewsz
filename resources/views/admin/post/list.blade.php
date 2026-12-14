@include('admin.common.header')

<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <h4 class="mb-0"><span class="text-muted fw-light">Post /</span> List</h4>
        <a href="{{ url('admin/posts/form') }}" class="btn btn-primary">Add Post</a>
    </div>

    <div class="">
        <!-- Category List Table -->
        <div class="ajax-msg mt-1 mb-1"></div>
        <div class="card mb-3">
            <div class="card-header border-bottom">
                <h5 class="card-title mb-3">Search Filter</h5>
                <form>
                    <div class="row">
                        <div class="col-lg-3">
                            <label for="title" class="form-label">Category</label>
                            <select class="selectpicker w-100" name="parent_id" data-style="btn-default">
                                <option value="">Select Category</option>
                                @foreach ($categoryList as $category)
                                @include('admin.category.partials.category-option', ['category' => $category, 'level' => 0])
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" value="{{ $title }}">
                        </div>
                        <div class="col-lg-3">
                            <label for="title" class="form-label">Status</label>
                            <select class="selectpicker w-100" name="status" data-style="btn-default">
                                <option value="">Select Status</option>
                                <option value="1" <?= $status == '1' ? 'selected' : '' ?>>Active</option>
                                <option value="0" <?= $status == '0' ? 'selected' : '' ?>>In-Active</option>
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <button type="submit" class="btn btn-primary mt-4">Search</button>
                            <a class="btn btn-warning mt-4" href="{{ url('admin/posts') }}">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
            @php
                $starts_from = $per_page * ($page - 1) + 1;
                $end_to = $starts_from + $per_page - 1;
                if ($end_to > $num_rows) {
                    $end_to = $num_rows;
                }
                $entries_text = 'Showing ' . $starts_from . ' to ' . $end_to . ' of ' . $num_rows . ' entries';
            @endphp
            <p class="card-title m-2">{{ $entries_text }}</p>
            <div class="table-responsive">
                <table class="table">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th class="text-lg-center">Actions</th>
                            <th>Views</th>
                            <th>Title</th>
                            <th>Comments</th>
                            <th>Shares</th>	
                            <th>Publish Date</th>
                            <th>Status</th>
                            
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($tag_list as $index => $val)
                            <tr id="{{ $val['id'] }}" data-id="{{ base64_encode($val['id']) }}">
                                <td>{{ $starts_from++ }}</td>
                                <td>
                                    <div class="d-flex align-items-sm-center justify-content-sm-center">
                                        <a class="btn btn-sm btn-icon"
                                            href="{{ url('admin/posts/form/' . base64_encode($val['id'])) }}"><i
                                                class="ti ti-edit text-primary"></i></a>
                                    </div>
                                </td>
                                <td>{{ $val['views'] }}</td>
                                <td>{{ $val['title'] }}</td>
				                
                                <td><a href="{{ url('admin/posts/post-review?posts_id='. $val['id']) }}">{{ $val['review_mapping_count'] }}</a></td>
                                <td>{{ $val['share_counts'] }}</td>
                                <td>{{ date('d-M-Y', strtotime($val['post_date'])) }}</td>
                                <td>{!! $val['is_active'] == 1 ? successBadge('Active') : warningBadge('In-Active') !!}</td>
                                
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {!! pagination($num_rows, $per_page, $page, $url) !!}
        </div>
    </div>
</div>
<!-- / Content -->

@include('admin.common.footer')

<script>
    $(document).ready(function() {
        $('.select2').select2();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    })
</script>

@include('admin.common.end')
