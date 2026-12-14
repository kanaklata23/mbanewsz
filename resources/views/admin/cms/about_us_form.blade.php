@include('admin.common.header')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <h4 class="mb-0"><span class="text-muted fw-light">CMS /</span> About US</h4>
    </div>

    <form id="ajax-form" action="{{ url('admin/cms/about-us/save') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $edit->id }}" />
        <div class="row">
            <div class="col-12 ajax-msg"></div>
            <div class="col-12 col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">About Us Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row customers">

                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="title">Title*</label>
                                <input type="text" class="form-control" id="title"
                                    placeholder="title" name="title" value="{{ $edit->title }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-6 mb-3 ajax-field file_upload">
                                <label class="form-label">Image (600*400px)</label>
                                <input type="hidden" name="image" value="{{ $edit->image }}" />
                                <input type="file" class="form-control" data-upload="file_upload" id="file"
                                    name="file">
                                <span class="ajax-error"></span>
                                <div class="uploaded-file mt-1">
                                    @if (!empty($edit->image))
                                        <img src="{{ url('storage/app/uploads/about/' . $edit->image) }}" class="img-fluid"
                                            style="width: 200px;">
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="description">Content*</label>
                                <textarea type="text" class="form-control" id="description"
                                placeholder="description" name="description">{{ $edit->description }}</textarea>
                                <span class="ajax-error"></span>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">SEO Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="seo_title">SEO Title (Optional)</label>
                                <input type="text" class="form-control" id="seo_title" placeholder="SEO Title" name="seo_title" value="{{$edit->seo_title}}">
                            </div>

                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="seo_description">SEO Description (Optional)</label>
                                <input type="text" class="form-control" id="seo_description" placeholder="SEO Description" name="seo_description" value="{{$edit->seo_description}}">
                            </div>

                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="seo_keywords">SEO Keywords (Optional)</label>
                                <input type="text" class="form-control" id="seo_keywords" placeholder="SEO Keywords" name="seo_keywords" value="{{$edit->seo_keywords}}">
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
    initMbaCKE5('#description', 'description', { minHeight: '800px' });
</script>
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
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
                                that.closest('.' + upload_type).find(
                                    '[type="hidden"]').val(file.fileName);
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
