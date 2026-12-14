@include('admin.common.header')

@php
    if (isset($edit) && !empty($edit)) {
        $id = $edit['id'];
        $title = $edit['title'];

        $category_id = explode(',', $edit['category_ids']);
        $tagsList = $tagsList;
        $authorsList = $authorsList;
        $description = $edit['description'];
        $image = $edit['image'];
        $thumbnail_image = $edit['thumbnail_image'];
        $image_alt_text = $edit['image_alt_text'];
        $post_date = $edit['post_date'];
        $is_active = $edit['is_active'];
        $show_on = $edit['show_on'];
        $seo_title = $edit['seo_title'];
        $seo_description = $edit['seo_description'];
        $seo_keywords = $edit['seo_keywords'];
    } else {
        $id = '';
        $title = '';
        $category_id = [];
        $tagsList = [];
        $authorsList = [];
        $description = '';
        $image = '';
        $thumbnail_image = '';
        $image_alt_text = '';
        $post_date = '';
        $is_active = '';
        $show_on = '';
        $seo_title = '';
        $seo_description = '';
        $seo_keywords = '';
    }
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <h4 class="mb-0"><span class="text-muted fw-light">Post /</span> {{ $id ? 'Edit' : 'Add' }} Post</h4>
    </div>

    <form id="ajax-form" action="{{ url('admin/posts/save') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $id }}" />
        <div class="row">
            <div class="col-12 ajax-msg"></div>
            <div class="col-12 col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">Post Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="title">Title</label>
                                <input type="text" class="form-control" id="title" placeholder="Title"
                                    name="title" value="{{ $title }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="status">Show On</label>
                                <select class="selectpicker w-100" name="show_on" data-style="btn-default">
                                    <option value="">Select</option>
                                    <option value="1" <?= $show_on == '1' ? 'selected' : '' ?>>1st Post</option>
                                    <option value="2" <?= $show_on == '2' ? 'selected' : '' ?>>2nd Post</option>
                                    <option value="3" <?= $show_on == '3' ? 'selected' : '' ?>>3rd Post</option>
                                    <option value="4" <?= $show_on == '4' ? 'selected' : '' ?>>4th Post</option>
                                </select>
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
                            <div class="col-lg-6 mb-3 ajax-field file_upload">
                                <label class="form-label">Image (All Image = 600*400px & 4th image= 270*350px)</label>
                                <input type="hidden" name="image" value="{{ $image }}" />
                                <input type="file" class="form-control" data-upload="file_upload" id="file"
                                    name="file">
                                <span class="ajax-error"></span>
                                <div class="uploaded-file mt-1">
                                    @if (!empty($image))
                                        <img src="{{ url('storage/app/uploads/post/' . $image) }}" class="img-fluid"
                                            style="width: 200px;">
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-6 mb-3 ajax-field thumbnail_file_upload">
                                <label class="form-label">Thumbnail Image (300*200px)</label>
                                <input type="hidden" name="thumbnail_image" value="{{ $thumbnail_image }}" />
                                <input type="file" class="form-control" data-upload="thumbnail_file_upload"
                                    id="file" name="file">
                                <span class="ajax-error"></span>
                                <div class="uploaded-file mt-1">
                                    @if (!empty($thumbnail_image))
                                        <img src="{{ url('storage/app/uploads/post/' . $thumbnail_image) }}"
                                            class="img-fluid" style="width: 200px;">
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
                                <label class="form-label" for="image-date">Publish Date</label>
                                <input type="text" class="form-control datepicker" id="image-date"
                                    placeholder="Publish Date" name="post_date" value="{{ $post_date }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="description">Description</label>
                                <textarea class="form-control" id="description" name="description">{{ $description }}</textarea>
                                <span class="ajax-error"></span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">SEO Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="seo_title">SEO Title (Optional)</label>
                                <input type="text" class="form-control" id="seo_title" placeholder="SEO Title"
                                    name="seo_title" value="{{ $seo_title }}">
                            </div>
                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="seo_keywords">SEO Keywords (Optional)</label>
                                <textarea type="text" class="form-control" id="seo_keywords" placeholder="SEO Keywords" name="seo_keywords">{{ $seo_keywords }}</textarea>
                            </div>
                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="seo_description">SEO Description (Optional)</label>
                                <textarea type="text" class="form-control" id="seo_description" placeholder="SEO Description"
                                    name="seo_description">{{ $seo_description }}</textarea>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">Category
                            <button type="button" class="btn btn-primary btn-sm float-end category-modal"
                                data-bs-toggle="modal" data-bs-target="#category-modal">Add
                                Category</button>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <div class="category-tags-div category-div">
                                    @if (isset($categoryList) && !empty($categoryList))
                                        @foreach ($categoryList as $acl)
                                            @include('admin.category.partials.category-post-checkbox', [
                                                'category' => $acl,
                                                'level' => 0,
                                                'selectedIds' => $category_id,
                                            ])
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">Tags
                            <button type="button" class="btn btn-primary btn-sm float-end tag-modal"
                                data-bs-toggle="modal" data-bs-target="#tag-modal">Add Tags</button>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">

                            <div class="col-lg-12 col-md-12">
                                <div class="form-group ajax-field">
                                    <div class="form-group">
                                        <input type="text" id="myTagQuery" placeholder="Search for Tag"
                                            title="Type in a name" class="form-control mt-1">
                                        <ul id="myTag" style="display: none;"> </ul>
                                    </div>
                                    <div id="displaySelectedTag" class="category-tags-div">
                                        <ul id="selectedTag">
                                            <?php
                                            if(isset($tagsList) && !empty($tagsList)){
                                                foreach($tagsList as $tag){
                                                    ?>
                                            <li><?php echo $tag['tags']['tag_name']; ?> <a style="font-size: 12px;"
                                                    class="remove-tag">X</a><input type="hidden" name="tag_id[]"
                                                    value="<?php echo $tag['tags']['id']; ?>"></li>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </ul>
                                    </div>
                                    <div class="ajax-error"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">Author
                            <button type="button" class="btn btn-primary btn-sm float-end author-modal"
                                data-bs-toggle="modal" data-bs-target="#author-modal">Add Author</button>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <div class="form-group ajax-field">
                                    <div class="form-group">
                                        <input type="text" id="myAuthorQuery" placeholder="Search for Author"
                                            title="Type in a name" class="form-control mt-1">
                                        <ul id="myAuthor" style="display: none;"> </ul>
                                    </div>
                                    <div id="displaySelectedAuthor" class="category-author-div">
                                        <ul id="selectedAuthor">
                                            <?php
                                            if(isset($authorsList) && !empty($authorsList)){
                                                foreach($authorsList as $aut){
                                                    ?>
                                            <li><?php echo $aut['authors']['name']; ?> <a style="font-size: 12px;"
                                                    class="remove-author">X</a><input type="hidden"
                                                    name="author_id[]" value="<?php echo $aut['authors']['id']; ?>"></li>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </ul>
                                    </div>
                                    <div class="ajax-error"></div>
                                </div>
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

<div class="modal fade" id="category-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
        <div class="modal-content p-3 p-md-5">
            <div class="modal-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="text-center">
                    <h3 class="mb-2">Add Category</h3>
                </div>
                <form class="row g-3 ajax-form-category-modal" method="POST"
                    action="{{ url('admin/category/save') }}">
                    <div class="ajax-msg"></div>
                    <div class="col-12 ajax-field">
                        <input type="hidden" name="reload" value="no">
                        <input type="hidden" name="status" value="1">
                        <label class="form-label" for="modalAddCardName">Category Name</label>
                        <input type="text" class="form-control" name="category_name">
                        <div class="ajax-error"></div>
                    </div>
                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                        <button type="reset" class="btn btn-label-secondary btn-reset" data-bs-dismiss="modal"
                            aria-label="Close">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="tag-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
        <div class="modal-content p-3 p-md-5">
            <div class="modal-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="text-center">
                    <h3 class="mb-2">Add Tag</h3>
                </div>
                <form class="row g-3 ajax-form-tag-modal" method="POST" action="{{ url('admin/tag/save') }}">
                    <div class="ajax-msg"></div>
                    <div class="col-12 ajax-field">
                        <input type="hidden" name="reload" value="no">
                        <input type="hidden" name="is_active" value="1">
                        <label class="form-label" for="modalAddCardName">Tag Name</label>
                        <input type="text" class="form-control" name="tag_name">
                        <div class="ajax-error"></div>
                    </div>
                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                        <button type="reset" class="btn btn-label-secondary btn-reset" data-bs-dismiss="modal"
                            aria-label="Close">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="author-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
        <div class="modal-content p-3 p-md-5">
            <div class="modal-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="text-center">
                    <h3 class="mb-2">Add Author</h3>
                </div>
                <form class="row g-3 ajax-form-author-modal" method="POST" action="{{ url('admin/author/save') }}">
                    <div class="ajax-msg"></div>
                    <div class="col-12 ajax-field">
                        <input type="hidden" name="reload" value="no">
                        <input type="hidden" name="is_active" value="1">
                        <label class="form-label" for="modalAddCardName">Author Name</label>
                        <input type="text" class="form-control" name="name">
                        <div class="ajax-error"></div>
                    </div>
                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                        <button type="reset" class="btn btn-label-secondary btn-reset" data-bs-dismiss="modal"
                            aria-label="Close">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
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

        $(document).on('submit', '.ajax-form-category-modal', function(e) {
            e.preventDefault();
            clearAjaxErrors();
            var url = $(this).attr('action');
            var data = $(this).serializeArray();
            var el = $(this);
            $.post(url, data, function(res) {
                processAjaxResponse(res, '', el);
                if (res['status'] == 1) {
                    setTimeout(function() {
                        $('#category-modal').modal('hide');
                        $('#category-modal').find('[name="category_name"]').val('');
                        $('#category-modal').find('.ajax-msg').html('');
                        $('#category-modal').find('.ajax-error').html('');
                        $('.category-div').append(
                            `
                            <div class="custom-control custom-checkbox mb-1">
                                <input type="checkbox" class="custom-control-input" name="category_id[]" value="` +
                            res['data']['row']['id'] + `" id="cat-` + res['data'][
                                'row'
                            ]['id'] + `">
                                <label class="custom-control-label" for="cat-` + res['data']['row']['id'] + `">` + res[
                                'data']['row']['category_name'] + `</label>
                            </div>`);
                        $('.category-div').scrollTop($('.category-div')[0]
                            .scrollHeight);
                    }, 1500);
                }
            }, 'json');
        });

        $(document).on('submit', '.ajax-form-tag-modal', function(e) {
            e.preventDefault();
            clearAjaxErrors();
            var url = $(this).attr('action');
            var data = $(this).serializeArray();
            var el = $(this);
            $.post(url, data, function(res) {
                processAjaxResponse(res, '', el);
                if (res['status'] == 1) {
                    setTimeout(function() {
                        $('#tag-modal').modal('hide');
                        $('#tag-modal').find('[name="tag_name"]').val('');
                        $('#tag-modal').find('.ajax-msg').html('');
                        $('#tag-modal').find('.ajax-error').html('');
                    }, 1500);
                }
            }, 'json');
        });

        $(document).on('submit', '.ajax-form-author-modal', function(e) {
            e.preventDefault();
            clearAjaxErrors();
            var url = $(this).attr('action');
            var data = $(this).serializeArray();
            var el = $(this);
            $.post(url, data, function(res) {
                processAjaxResponse(res, '', el);
                if (res['status'] == 1) {
                    setTimeout(function() {
                        $('#author-modal').modal('hide');
                        $('#author-modal').find('[name="name"]').val('');
                        $('#author-modal').find('.ajax-msg').html('');
                        $('#author-modal').find('.ajax-error').html('');
                    }, 1500);
                }
            }, 'json');
        });

        $(document).on('keyup', '#myTagQuery', function() {
            var query = $(this).val();
            if (query.length >= 2) {
                $.post("{{ url('admin/posts/search_tags') }}", {
                    term: query
                }, function(res) {
                    if (res['status'] == 1) {
                        $('#myTag').css('display', 'block');
                        $('#myTag').html(res.html);
                    }
                }, 'json');
            } else {
                $('#myTag').css('display', 'none');
                $('#myTag').html('');
            }
        });

        $(document).on('click', '#myTag li', function() {
            console.log($(this).attr('value'));
            console.log($(this).html());
            var html = '<li>' + $(this).html() +
                ' <a style="font-size: 12px;" class="remove-tag">X</a>';
            html += '<input type="hidden" name="tag_id[]" value="' + $(this).attr('value') + '">';
            html += '</li>';
            $('#selectedTag').append(html);
            $('#myTag').css('display', 'none');
            $('#myTagQuery').val('');
        });

        $(document).on('click', '.remove-tag', function() {
            $(this).closest('li').remove();
        });

        $(document).on('keyup', '#myAuthorQuery', function() {
            var query = $(this).val();
            if (query.length >= 0) {
                $.post("{{ url('admin/posts/search_author') }}", {
                    term: query
                }, function(res) {
                    if (res['status'] == 1) {
                        $('#myAuthor').css('display', 'block');
                        $('#myAuthor').html(res.html);
                    }
                }, 'json');
            } else {
                $('#myAuthor').css('display', 'none');
                $('#myAuthor').html('');
            }
        });

        $(document).on('click', '#myAuthor li', function() {
            console.log($(this).attr('value'));
            console.log($(this).html());
            var html = '<li>' + $(this).html() +
                ' <a style="font-size: 12px;" class="remove-author">X</a>';
            html += '<input type="hidden" name="author_id[]" value="' + $(this).attr('value') + '">';
            html += '</li>';
            $('#selectedAuthor').append(html);
            $('#myAuthor').css('display', 'none');
            $('#myAuthorQuery').val('');
        });

        $(document).on('click', '.remove-author', function() {
            $(this).closest('li').remove();
        });
        
    })
</script>
<style>
    .remove-tag,
    .remove-author {
        font-size: 14px;
        font-weight: 600;
        padding: 5px 15px;
        cursor: pointer;
    }

    #myTag,
    #myAuthor {
        left: 25px;
        right: 25px;
        max-height: 120px;
        overflow-y: scroll;
        z-index: 999;
        position: absolute;
        background: #fff;
        padding: 0px;
        display: block;
        color: rgb(0, 109, 204);
        border: 1px solid #eee;
        padding-left: 10px;
        cursor: pointer;
    }

    #myTag li,
    #myAuthor li {
        padding: 5px 5px 5px 0px;
        border-bottom: 1px dotted #eee;
    }

    #displaySelectedTag,
    #displaySelectedAuthor {
        height: 201px;
        overflow-y: scroll;
        overflow-x: hidden;
        padding-left: 5px;
    }

    #displaySelectedTag li,
    #displaySelectedAuthor li {
        list-style: none;
        padding: 5px 5px 5px 0px;
        border-bottom: 1px dotted #eee;
    }

    #displaySelectedTag li i,
    #displaySelectedAuthor li i {
        float: right;
    }

    #displaySelectedTag #selectedTag,
    #displaySelectedAuthor #selectedAuthor {
        padding-left: 5px;
    }
</style>
@include('admin.common.end')
