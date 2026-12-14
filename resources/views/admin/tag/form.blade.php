@include('admin.common.header')

@php
    if (isset($edit) && !empty($edit)) {
        $id = $edit['id'];
        $tag_name = $edit['tag_name'];
        $is_active = $edit['is_active'];
    } else {
        $id = '';
        $tag_name = '';
        $is_active = '';
    }
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <h4 class="mb-0"><span class="text-muted fw-light">Master /</span> {{ $id ? 'Edit' : 'Add' }} Tag</h4>
    </div>

    <form id="ajax-form" action="{{ url('admin/tag/save') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $id }}" />
        <div class="row">
            <div class="col-12 ajax-msg"></div>
            <div class="col-12 col-lg-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row customers">

                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="customer-first_name">Tag Name*</label>
                                <input type="text" class="form-control" id="customer-first_name"
                                    placeholder="Tag Name" name="tag_name" value="{{ $tag_name }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="status">Status</label>
                                <select class="selectpicker w-100" name="is_active" data-style="btn-default">
                                    <option value="1" <?= $is_active == '1' ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= $is_active == '0' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-success submit-button">Save</button>
            </div>
        </div>
    </form>
</div>

@include('admin.common.footer')

<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    })
</script>
<script>
    $(document).ready(function() {
        $(document).on('submit', '#ajax-form', function(e) {
            e.preventDefault();
            clearAjaxErrors();

            const _this = $(this);

            _this.find('.submit-button').attr('disabled', 'disabled');
            _this.find('.submit-button').text('Saving...');

            const url = _this.attr('action');
            const data = _this.serializeArray();

            $.post(url, data, function(res) {
                _this.find('.submit-button').removeAttr('disabled');
                _this.find('.submit-button').text('Save');

                processAjaxResponse(res, 1000);
            }, 'json');
        })
    })
</script>

@include('admin.common.end')
