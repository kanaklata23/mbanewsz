@include('admin.common.header')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <h4 class="mb-0"><span class="text-muted fw-light">CMS /</span> Pages</h4>
    </div>

    <form id="ajax-form" action="{{ url('admin/cms/pages/save') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $edit->id }}" />
        <div class="row">
            <div class="col-12 ajax-msg"></div>
            <div class="col-12 col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">{{ $edit->page_name }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row customers">

                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="title">Title*</label>
                                <input type="text" class="form-control" id="title"
                                    placeholder="title" name="title" value="{{ $edit->title }}">
                                <span class="ajax-error"></span>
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

                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="schema_type">Schema.org page type</label>
                                @php
                                    $schemaType = $edit->schema_type ?? 'auto';
                                @endphp
                                <select class="form-select" id="schema_type" name="schema_type">
                                    <option value="auto" {{ $schemaType === 'auto' || $schemaType === '' ? 'selected' : '' }}>Auto (from page slug)</option>
                                    <option value="WebPage" {{ $schemaType === 'WebPage' ? 'selected' : '' }}>WebPage</option>
                                    <option value="AboutPage" {{ $schemaType === 'AboutPage' ? 'selected' : '' }}>AboutPage</option>
                                    <option value="ContactPage" {{ $schemaType === 'ContactPage' ? 'selected' : '' }}>ContactPage</option>
                                    <option value="FAQPage" {{ $schemaType === 'FAQPage' ? 'selected' : '' }}>FAQPage</option>
                                </select>
                            </div>

                            <div class="col-lg-12 mb-3 ajax-field">
                                <label class="form-label" for="schema_json">Extra Schema JSON (optional)</label>
                                <textarea class="form-control" id="schema_json" name="schema_json" rows="8" placeholder='{"@type":"FAQPage","mainEntity":[]}' >{{ $edit->schema_json ?? '' }}</textarea>
                                <small class="text-muted">Merged into JSON-LD on the public page. Use a single object or {"@graph":[...]}.</small>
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
