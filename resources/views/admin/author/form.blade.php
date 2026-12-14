@include('admin.common.header')

@php
    if (isset($edit) && !empty($edit)) {
        $id = $edit['id'];
        $name = $edit['name'];
        $description = $edit['description'];
        $image = $edit['image'];
        $image_alt_text = $edit['image_alt_text'];
        $facebook_url = $edit['facebook_url'];
        $twitter_url = $edit['twitter_url'];
        $linkedin_url = $edit['linkedin_url'];
        $instagram_url = $edit['instagram_url'];
        $youtube_url = $edit['youtube_url'];
        $is_active = $edit['is_active'];
    } else {
        $id = '';
        $name = '';
        $description = '';
        $image = '';
        $image_alt_text = '';
        $facebook_url = '';
        $twitter_url = '';
        $linkedin_url = '';
        $instagram_url = '';
        $youtube_url = '';
        $is_active = '';
    }
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <h4 class="mb-0"><span class="text-muted fw-light">Master /</span> {{ $id ? 'Edit' : 'Add' }} Author</h4>
    </div>

    <form id="ajax-form" action="{{ url('admin/author/save') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $id }}" />
        <div class="row">
            <div class="col-12 ajax-msg"></div>
            <div class="col-12 col-lg-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">Author Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row customers">
                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="author-name">Author Name*</label>
                                <input type="text" class="form-control" id="author-name" placeholder="Author Name"
                                    name="name" value="{{ $name }}">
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
                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="description">Description (Optional)</label>
                                <textarea class="form-control" id="description" name="description">{{ $description }}</textarea>
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-6 mb-3 ajax-field file_upload">
                                <label class="form-label">Profile Picture (Optional)</label>
                                <input type="hidden" name="image" value="{{ $image }}" />
                                <input type="file" class="form-control" data-upload="file_upload" id="file"
                                    name="file">
                                <span class="ajax-error"></span>
                                <div class="uploaded-file mt-1">
                                    @if (!empty($image))
                                        <img src="{{ url('storage/app/uploads/author/' . $image) }}" class="img-fluid" style="width: 200px;">
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="image-alt">Image Alt text (Optional)</label>
                                <input type="text" class="form-control" id="image-alt" placeholder="Image Alt text"
                                    name="image_alt_text" value="{{ $image_alt_text }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="facebook-url">Facebook URL (Optional)</label>
                                <input type="text" class="form-control" id="facebook-url" placeholder="Facebook URL"
                                    name="facebook_url" value="{{ $facebook_url }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="twitter-url">Twitter URL (Optional)</label>
                                <input type="text" class="form-control" id="twitter-url" placeholder="Twitter URL"
                                    name="twitter_url" value="{{$twitter_url}}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="linkedin-url">LinkedIn URL (Optional)</label>
                                <input type="text" class="form-control" id="linkedin-url" placeholder="LinkedIn URL"
                                    name="linkedin_url" value="{{$linkedin_url}}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="Instagram-url">Instagram URL (Optional)</label>
                                <input type="text" class="form-control" id="Instagram-url" placeholder="Instagram URL"
                                    name="instagram_url" value="{{$instagram_url}}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="Youtube-url">Youtube URL (Optional)</label>
                                <input type="text" class="form-control" id="Youtube-url" placeholder="Youtube URL"
                                    name="youtube_url" value="{{$youtube_url}}">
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
    initMbaCKE5('#description', 'description', { minHeight: '400px' });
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

        $(document).on('change', '[name="file"]', function() {
            var el = $(this)[0];
            var that = $(this);
            var form_data = new FormData();
            var totalfiles = el.files.length;
            var upload_type = $(this).data('upload');
            for (var index = 0; index < totalfiles; index++) {
                form_data.append("files[]", el.files[index]);
            }

            $.ajax({
                url: "{{ url('common/upload_files') }}",
                type: 'POST',
                data: form_data,
                dataType: 'json',
                cache: false,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                xhr: function() {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function(evt) {
                        if (evt.lengthComputable) {
                            var percent = Math.round((evt.loaded / evt.total) *
                                100);
                            $(el).closest('.ajax-field').find('.ajax-error').html(
                                '<p style="color:green;">Upload progress : ' +
                                percent + '%');
                            if (percent == 100) {
                                $(el).closest('.ajax-field').find('.ajax-error')
                                    .html('');
                            }
                        }
                    }, false);
                    return xhr;
                },
                success: function(response) {
                    console.log(response)
                    if (response['data'].length != 0) {
                        if (response['data']) {
                            var view = '';
                            response['data'].map(function(file) {
                                that.closest('.' + upload_type).find('[type="hidden"]').val(file.fileName);
                                view +=
                                    `<a target="_blank" href="${file.filePath}">File</a>`;
                            });
                            that.closest('.' + upload_type).find('.uploaded-file').html(
                                view);
                        }
                    } else {
                        var error = response['error'];
                        that.closest('.ajax-field').find('.ajax-error').html(error);
                    }
                }
            });
        });
    })
</script>

@include('admin.common.end')
