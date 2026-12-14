@include('admin.common.header')

<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <h4 class="mb-0"><span class="text-muted fw-light">Author /</span> List</h4>
        <a href="{{ url('admin/author/form') }}" class="btn btn-primary">Add Author</a>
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
                            <label for="author_name" class="form-label">Author Name</label>
                            <input type="text" class="form-control" name="name" value="{{ $name }}">
                        </div>

                        <div class="col-lg-3">
                            <button type="submit" class="btn btn-primary mt-4">Search</button>
                            <a class="btn btn-warning mt-4" href="{{ url('admin/author') }}">Reset</a>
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
            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Author Name</th>
                            <th>Status</th>
                            <th class="text-lg-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($author_list as $index => $val)
                            <tr id="{{ $val['id'] }}" data-id="{{ base64_encode($val['id']) }}">
                                <td>{{ $starts_from++ }}</td>
                                <td>{{ $val['name'] }}</td>
                                <td>{!! $val['is_active'] == 1 ? successBadge('Active') : warningBadge('In-Active') !!}</td>
                                <td>
                                    <div class="d-flex align-items-sm-center justify-content-sm-center">
                                        <a class="btn btn-sm btn-icon"
                                            href="{{ url('admin/author/form/' . base64_encode($val['id'])) }}"><i
                                                class="ti ti-edit text-primary"></i></a>
                                    </div>
                                </td>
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
