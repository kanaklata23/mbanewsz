@include('admin.common.header')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <h4 class="mb-0"><span class="text-muted fw-light">Master /</span> Contact Details</h4>
    </div>

    <form id="ajax-form" action="{{ url('admin/cms/contact-details/save') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $edit->id }}" />
        <div class="row">
            <div class="col-12 ajax-msg"></div>
            <div class="col-12 col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">Contact Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row customers">

                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="email">Email*</label>
                                <input type="text" class="form-control" id="email"
                                    placeholder="Email" name="email" value="{{ $edit->email }}">
                                <span class="ajax-error"></span>
                            </div>

                            <div class="col-lg-6 mb-3 ajax-field">
                                <label class="form-label" for="phone">Phone*</label>
                                <input type="text" class="form-control" id="phone"
                                    placeholder="Phone" name="phone" value="{{ $edit->phone }}">
                                <span class="ajax-error"></span>
                            </div>
                            
                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="address">Address*</label>
                                <textarea type="text" class="form-control" id="address"
                                placeholder="Address" name="address">{{ $edit->address }}</textarea>
                                <span class="ajax-error"></span>
                            </div>
                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="map_link">Map Link*</label>
                                <textarea type="text" class="form-control" id="map_link"
                                placeholder="Map Link" name="map_link">{{ $edit->map_link }}</textarea>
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
