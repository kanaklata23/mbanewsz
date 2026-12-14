@include('admin.common.header')

<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <h4 class="mb-0"><span class="text-muted fw-light">Master /</span> Category List</h4>
        <a href="{{url('admin/category/form')}}" class="btn btn-primary">Add Category</a>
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
                            <label for="category_name" class="form-label">Category Name</label>
                            <input type="text" class="form-control" name="category_name" id="category_name" value="<?= isset($category_name) ? $category_name : '' ?>" />
                        </div>
                        <div class="col-lg-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="">Select</option>
                                <option value="1" <?= isset($status) && $status == '1' ? 'selected' : '' ?>>Active</option>
                                <option value="0" <?= isset($status) && $status == '0' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <button type="submit" class="btn btn-primary mt-4">Search</button>
                            <a class="btn btn-warning mt-4" href="{{url('admin/categories')}}">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead class="table-light">
                        <tr>
                            <th>Category</th>
                            <th>Status</th>
                            <th class="text-lg-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($categories as $index => $category)
                        @include('admin.category.partials.category-list-item', ['category' => $category, 'level' => 0])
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
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // $(document).on('click', '.delete-record', function(e) {
        //     e.preventDefault();

        //     if (confirm("Are you sure you want to delete this record?")) {
        //         const _this = $(this)
        //         const url = "{{url('admin/category/delete')}}";

        //         $.post(url, {
        //             id: _this.closest('tr').attr("data-id")
        //         }, function(res) {
        //             processAjaxResponse(res)
        //             if (res.status == 1) {
        //                 _this.closest('tr').remove();
        //             }
        //         }, 'json')
        //     }
        // })
    })
</script>

@include('admin.common.end')