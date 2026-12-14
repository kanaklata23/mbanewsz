@include('admin.common.header')

@php
    if (isset($edit) && !empty($edit)) {
        $id = $edit['id'];
        $title = $edit['title'];
        $magazine_date = $edit['magazine_date'] ? $edit['magazine_date']->format('d-m-Y') : '';
        $pdf_file = $edit['pdf_file'];
        $is_active = $edit['is_active'];
    } else {
        $id = '';
        $title = '';
        $magazine_date = '';
        $pdf_file = '';
        $is_active = '1';
    }
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <h4 class="mb-0"><span class="text-muted fw-light">Magazine /</span> {{ $id ? 'Edit' : 'Add' }} Magazine</h4>
    </div>

    <form id="magazine-ajax-form" class="magazine-admin-form" action="{{ url('admin/magazine/save') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $id }}" />
        <div class="row">
            <div class="col-12 ajax-msg"></div>
            <div class="col-12 col-lg-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">Magazine Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row customers">
                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="title">Title*</label>
                                <input type="text" class="form-control" id="title" placeholder="Title" name="title"
                                    value="{{ $title }}">
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-3 mb-3 ajax-field">
                                <label class="form-label" for="magazine-date">Publication Date*</label>
                                <input type="text" class="form-control datepicker" id="magazine-date"
                                    placeholder="Publication Date" name="magazine_date" value="{{ $magazine_date }}">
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
                            <div class="col-lg-6 mb-3 ajax-field file_upload">
                                <label class="form-label">PDF Attachment{{ $id ? '' : '*' }}</label>
                                <input type="hidden" name="pdf_file" value="{{ $pdf_file }}" />
                                <input type="file" class="form-control" data-upload="file_upload" id="pdf-file"
                                    name="file" accept="application/pdf,.pdf">
                                <span class="ajax-error"></span>
                                <div class="upload-progress mt-1"></div>
                                <div class="uploaded-file mt-1">
                                    @if (!empty($pdf_file))
                                        <a target="_blank"
                                            href="{{ url('storage/app/uploads/magazine/' . $pdf_file) }}">View current
                                            PDF</a>
                                    @endif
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

@include('admin.common.footer')

<script>
    $(document).ready(function() {
        const $form = $('#magazine-ajax-form');
        let pdfUploading = false;

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $form.on('input change', 'input, select', function() {
            $(this).closest('.ajax-field').find('.ajax-error').html('');
        });

        function uploadMagazinePdf(fileInput, $field) {
            return new Promise(function(resolve, reject) {
                if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                    reject('Please choose a PDF file.');
                    return;
                }

                pdfUploading = true;
                $field.find('.upload-progress').html('');
                $field.find('[name="pdf_file"]').val('');
                $field.find('.uploaded-file').html('');

                var form_data = new FormData();
                for (var index = 0; index < fileInput.files.length; index++) {
                    form_data.append('files[]', fileInput.files[index]);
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
                        xhr.upload.addEventListener('progress', function(evt) {
                            if (evt.lengthComputable) {
                                var percent = Math.round((evt.loaded / evt.total) * 100);
                                $field.find('.upload-progress').html(
                                    '<p style="color:green;margin:0;">Uploading PDF: ' + percent + '%</p>'
                                );
                            }
                        }, false);
                        return xhr;
                    },
                    success: function(response) {
                        pdfUploading = false;
                        $field.find('.upload-progress').html('');
                        if (response.data && response.data.length) {
                            var file = response.data[0];
                            $field.find('[name="pdf_file"]').val(file.fileName);
                            $field.find('.uploaded-file').html(
                                '<a target="_blank" href="' + file.filePath + '">View uploaded PDF</a>'
                            );
                            resolve(file.fileName);
                            return;
                        }
                        pdfUploading = false;
                        reject(response.error || 'PDF could not be uploaded. Try a smaller file or check PHP upload limits.');
                    },
                    error: function(xhr) {
                        pdfUploading = false;
                        $field.find('.upload-progress').html('');
                        var msg = 'PDF upload failed.';
                        if (xhr.status === 419) {
                            msg += ' Refresh the page and log in again.';
                        } else if (xhr.status === 413) {
                            msg += ' File is too large for the server.';
                        } else if (xhr.status === 0) {
                            msg += ' Network error — check your connection.';
                        } else {
                            msg += ' (HTTP ' + xhr.status + ') Check PHP upload_max_filesize and post_max_size in WAMP.';
                        }
                        reject(msg);
                    }
                });
            });
        }

        $form.on('submit', function(e) {
            e.preventDefault();
            clearAjaxErrors($form);

            const url = $form.attr('action');
            const pdfHidden = $.trim($form.find('[name="pdf_file"]').val());
            const isNew = !$.trim($form.find('[name="id"]').val());
            const $pdfField = $form.find('[name="pdf_file"]').closest('.ajax-field');

            const saveMagazine = function() {
                $.post(url, $form.serializeArray(), function(res) {
                    $form.find('.submit-button').removeAttr('disabled');
                    $form.find('.submit-button').text('Save');
                    processAjaxResponse(res, 1000, $form);
                }, 'json').fail(function() {
                    $form.find('.submit-button').removeAttr('disabled');
                    $form.find('.submit-button').text('Save');
                    $form.find('.ajax-msg').html(
                        '<div class="alert alert-danger" role="alert"><span>Save failed. Refresh the page and try again.</span></div>'
                    );
                });
            };

            if (pdfUploading) {
                $pdfField.find('.ajax-error').html('Please wait until the PDF finishes uploading.');
                return;
            }

            if (isNew && !pdfHidden) {
                $pdfField.find('.ajax-error').html('Please choose a PDF and wait for the upload to finish before saving.');
                return;
            }

            $form.find('.submit-button').attr('disabled', 'disabled');
            $form.find('.submit-button').text('Saving...');

            saveMagazine();
        });

        $form.on('change', '#pdf-file', function() {
            var el = this;
            var $field = $(el).closest('.ajax-field');
            $field.find('.ajax-error').html('');
            $field.find('.upload-progress').html('');
            uploadMagazinePdf(el, $field).catch(function(message) {
                pdfUploading = false;
                $field.find('.upload-progress').html('');
                $field.find('.ajax-error').html(message);
                $field.find('[name="pdf_file"]').val('');
                $field.find('.uploaded-file').html('');
            });
        });
    });
</script>

@include('admin.common.end')
