@include('admin.common.header')

<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <h4 class="mb-0"><span class="text-muted fw-light">CMS / </span>Pages</h4>
    </div>

    <div class="">
        <div class="ajax-msg mt-1 mb-1"></div>
        <div class="card mb-3">
            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Page</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($page_list as $index => $val)
                            <tr id="{{ $val['id'] }}" data-id="{{ base64_encode($val['id']) }}">
                                <td>{{ $index+1 }}</td>
                                <td>{{ $val['page_name'] }}</td>
                                <td><a class="btn btn-sm btn-icon"
                                    href="{{ url('admin/cms/pages/form/' . base64_encode($val['id'])) }}"><i
                                        class="ti ti-edit text-primary"></i></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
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
