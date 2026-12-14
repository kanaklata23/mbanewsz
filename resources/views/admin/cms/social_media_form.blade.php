@include('admin.common.header')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <h4 class="mb-0"><span class="text-muted fw-light">CMS /</span> Social Media</h4>
    </div>

    <form id="ajax-form" action="{{ url('admin/cms/social-media/save') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $edit->id }}" />
        <div class="row">
            <div class="col-12 ajax-msg"></div>
            <div class="col-12 col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">Social Media Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="facebook">Facebook</label>
                            <div class="col-sm-10 ajax-field">
                                <div class="input-group input-group-merge">
                                    <span id="facebook2" class="input-group-text"><i
                                            class="fa-brands fa-facebook-f"></i></span>
                                    <input type="text" class="form-control" id="facebook" placeholder="Facebook URL"
                                        aria-label="Facebook URL" aria-describedby="facebook2" name="facebook_link" value="{{ $edit->facebook_link }}"/>
                                </div>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="twitter">Twitter</label>
                            <div class="col-sm-10 ajax-field">
                                <div class="input-group input-group-merge">
                                    <span id="twitter2" class="input-group-text"><i class="fa-brands fa-twitter"></i></span>
                                    <input type="text" class="form-control" id="twitter" placeholder="Twitter URL"
                                        aria-label="Twitter URL" aria-describedby="twitter2" name="twitter_link" value="{{ $edit->twitter_link }}"/>
                                </div>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="youtube">Youtube</label>
                            <div class="col-sm-10 ajax-field">
                                <div class="input-group input-group-merge">
                                    <span id="youtube2" class="input-group-text"><i class="fa-brands fa-youtube"></i></span>
                                    <input type="text" class="form-control" id="youtube" placeholder="Youtube URL"
                                        aria-label="Youtube URL" aria-describedby="youtube2" name="youtube_link" value="{{ $edit->youtube_link }}"/>
                                </div>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="instagram">Instagram</label>
                            <div class="col-sm-10 ajax-field">
                                <div class="input-group input-group-merge">
                                    <span id="instagram2" class="input-group-text"><i class="fa-brands fa-instagram"></i></span>
                                    <input type="text" class="form-control" id="instagram" placeholder="Instagram URL"
                                        aria-label="Instagram URL" aria-describedby="instagram2" name="instagram_link" value="{{ $edit->instagram_link }}"/>
                                </div>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="linkedin">LinkedIn</label>
                            <div class="col-sm-10 ajax-field">
                                <div class="input-group input-group-merge">
                                    <span id="linkedin2" class="input-group-text"><i class="fa-brands fa-linkedin"></i></span>
                                    <input type="text" class="form-control" id="linkedin" placeholder="LinkedIn URL"
                                        aria-label="LinkedIn URL" aria-describedby="linkedin2" name="linkedin_link" value="{{ $edit->linkedin_link }}"/>
                                </div>
                                <span class="ajax-error"></span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="pinterest">Pinterest</label>
                            <div class="col-sm-10 ajax-field">
                                <div class="input-group input-group-merge">
                                    <span id="pinterest2" class="input-group-text"><i class="fa-brands fa-pinterest"></i></span>
                                    <input type="text" class="form-control" id="pinterest" placeholder="Pinterest URL"
                                        aria-label="Pinterest URL" aria-describedby="pinterest2" name="pinterest_link" value="{{ $edit->pinterest_link }}"/>
                                </div>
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
