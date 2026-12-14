@include('admin.common.header')

@php
    if (isset($edit) && !empty($edit)) {
        $id = $edit['id'];
        $script_type = $edit['script_type'];
        $title = $edit['title'];
        $content = $edit['content'];
        $is_active = $edit['is_active'];
    } else {
        $id = '';
        $script_type = '';
        $title = '';
        $content = '';
        $is_active = '';
    }
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <h4 class="mb-0"><span class="text-muted fw-light">Master /</span> {{ $id ? 'Edit' : 'Add' }} Script</h4>
    </div>

    <form id="ajax-form" action="{{ url('admin/script/save') }}" method="POST">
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
                            <div class="col-lg-3 mb-3 ajax-field">
                                <label class="form-label" for="status">Script Type*</label>
                                <select class="selectpicker w-100" name="script_type" data-style="btn-default">
                                    <option value="">Select Script Type</option>
                                    <option value="1" <?= $script_type == '1' ? 'selected' : '' ?>>Head Script</option>
                                    <option value="2" <?= $script_type == '2' ? 'selected' : '' ?>>Body Script</option>
                                    <option value="3" <?= $script_type == '3' ? 'selected' : '' ?>>Footer Script</option>
				    <option value="4" <?= $script_type == '4' ? 'selected' : '' ?>>Blog Detail Advertisement</option>
                                    <option value="5" <?= $script_type == '5' ? 'selected' : '' ?>>Side Panel Advertisement</option>	
                                </select>
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-3 mb-3 ajax-field">
                                <label class="form-label" for="status">Status*</label>
                                <select class="selectpicker w-100" name="is_active" data-style="btn-default">
                                    <option value="1" <?= $is_active == '1' ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= $is_active == '0' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="title">Title*</label>
                                <input type="text" class="form-control" id="title" placeholder="Title" name="title" value="{{ $title }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="script">Script*</label>
                                <textarea type="text" class="form-control" placeholder="script" name="content">{{ $content }}</textarea>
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

@include('admin.common.ckeditor5')
<script>
    initMbaCKE5('#script', 'script', { minHeight: '400px' });
</script>
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).on('submit', '#ajax-form', function(e) {
            e.preventDefault();
            clearAjaxErrors();

            const _this = $(this);

            syncMbaCKE5Editors();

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
