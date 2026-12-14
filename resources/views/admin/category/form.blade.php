@include('admin.common.header')

@php
if(isset($edit) && !empty($edit)) {
$id = $edit['id'];
$category_name = $edit['category_name'];
$parent_id = $edit['parent_id'];
$description = $edit['description'];
$status = $edit['status'];
$seo_title = $edit['seo_title'];
$seo_description = $edit['seo_description'];
$seo_keywords = $edit['seo_keywords'];
$image = $edit['image'];
$images = json_decode($edit['images'], true) ?? [];
}else{
$id = "";
$category_name = "";
$parent_id = "";
$description = "";
$status = "";
$seo_title = "";
$seo_description = "";
$seo_keywords = "";
$image = "";
$images = [];
}
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <h4 class="mb-0"><span class="text-muted fw-light">Master /</span> {{$id ? 'Edit' : 'Add'}} Category</h4>
    </div>

    <form id="category-form" action="{{url('admin/category/save')}}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{$id}}" />
        <div class="row">
            <div class="col-12 ajax-msg"></div>
            <div class="col-12 col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">Category information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="category-name">Name</label>
                                <input type="text" class="form-control" id="category-name" placeholder="Category title" name="category_name" value="{{$category_name}}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="status">Status</label>
                                <select class="selectpicker w-100" name="status" data-style="btn-default">
                                    <option value="1" <?= $status == '1' ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= $status == '0' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="parent-category">Parent Category (Optional)</label>
                                <select id="parent-category" name="parent_id" class="select2 form-select">
                                    <option value="">Select Category</option>
                                    @foreach ($category_list as $category)
                                    @include('admin.category.partials.category-option', ['category' => $category, 'level' => 0])
                                    @endforeach
                                </select>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                        <div class="ajax-field">
                            <label class="form-label" for="description">Description (Optional)</label>
                            <textarea class="form-control" id="description" name="description">{{$description}}</textarea>
                            <span class="ajax-error"></span>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">Image Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label">Category Image</label>
                                <input type="file" class="form-control" id="file" name="image" multiple>
                                <span class="ajax-error"></span>

                                <progress id="progressBar" value="0" max="100" class="w-100"></progress>
                                <span id="message" class="text-danger"></span>

                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>File</th>
                                                <th>Title (Alt text)</th>
                                                <th>Is primary</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="image-preview">
                                            @if (count($images) > 0)
                                            @foreach ($images as $index => $image)
                                            <tr>
                                                <td>
                                                    <img src="{{url('storage/app/uploads/category/'.$image['file'])}}" style="max-height: 72px" class="img-thumbnail" />
                                                    <input type="hidden" name="images[{{$index}}][file]" value="{{$image['file']}}" />
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control" placeholder="Title (Alt text)" name="images[{{$index}}][alt_text]" value="{{$image['alt_text']}}" />
                                                </td>
                                                <td>
                                                    <label class="switch">
                                                        <input type="checkbox" name="images[{{$index}}][is_primary]" value="1" class="switch-input" <?= isset($image['is_primary']) && $image['is_primary'] == 1 ? 'checked' : '' ?>>
                                                        <span class="switch-toggle-slider">
                                                            <span class="switch-on"></span>
                                                            <span class="switch-off"></span>
                                                        </span>
                                                    </label>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-icon file-remove-btn"><i class="ti ti-trash text-danger"></i></button>
                                                </td>
                                            </tr>
                                            @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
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
                                <input type="text" class="form-control" id="seo_title" placeholder="SEO Title" name="seo_title" value="{{$seo_title}}">
                            </div>

                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="seo_description">SEO Description (Optional)</label>
                                <input type="text" class="form-control" id="seo_description" placeholder="SEO Description" name="seo_description" value="{{$seo_description}}">
                            </div>

                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="seo_keywords">SEO Keywords (Optional)</label>
                                <input type="text" class="form-control" id="seo_keywords" placeholder="SEO Keywords" name="seo_keywords" value="{{$seo_keywords}}">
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
        $('#parent-category').select2();

        $('#file').on('change', function() {
            var el = $(this)[0];
            var formData = new FormData();
            var totalfiles = el.files.length;

            for (var index = 0; index < totalfiles; index++) {
                formData.append("files[]", el.files[index]);
            }

            let _this = $(this);

            $.ajax({
                url: "{{url('common/upload_files')}}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                xhr: function() {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener('progress', function(evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = (evt.loaded / evt.total) * 100;
                            $('#progressBar').val(percentComplete);
                        }
                    }, false);
                    return xhr;
                },
                success: function(response) {
                    var json = $.parseJSON(response);
                    if (json) {
                        if (json.status == 1) {
                            json?.data?.map((image, index) => {
                                _this.closest('.ajax-field').find('.image-preview').append(`
                                    <tr>
                                        <td>
                                            <img src="${image.filePath}" style="max-height: 80px" class="img-thumbnail" />
                                            <input type="hidden" name="images[${index}][file]" value="${image.fileName}" />
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" placeholder="Title (Alt text)" name="images[${index}][alt_text]" value="" />
                                        </td>
                                        <td>
                                            <label class="switch">
                                                <input type="checkbox" name="images[${index}][is_primary]" value="1" class="switch-input">
                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on"></span>
                                                    <span class="switch-off"></span>
                                                </span>
                                            </label>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-icon file-remove-btn"><i class="ti ti-trash text-danger"></i></button>
                                        </td>
                                    </tr>
                                `)
                            })
                        } else {
                            $('#message').text(json.error);
                        }
                    }
                },
                error: function() {
                    $('#message').text('Error uploading file.');
                }
            });
        });

        $(document).on('click', '.file-remove-btn', function(e) {
            e.preventDefault();
            $(this).closest('tr').remove();
        })

        $(document).on('submit', '#category-form', function(e) {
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