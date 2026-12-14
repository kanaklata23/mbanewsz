@include('web.common.header')
<div class="primary_section_main news_inner_primary">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12 col-sm-12 col-12">
                <input type="hidden" id="limit" value="5">
                <input type="hidden" name="search_tag" id="search_tag" value="{{ isset($search_text) ? $search_text : '' }}">

                <div class="primary_news_left_section news_cateroy_section">
                    <h2 class="title"><span>Search Results</span></h2>

                    <div class="news_section_inner_box">
                        <div class="row" id="existing-content">
                           

                        </div>
                    </div>
                    <div class="btn_bottom d-flex justify-content-center" id="load-more-button">
                        <a href="javascript:;">Load More</a>
                    </div>
                </div>
            </div>
            @include('web.subview')
        </div>
    </div>
</div>
<!-- @include('web.common.newsletter') -->
@include('web.common.footer')
<script>
    $(document).ready(function() {
        var offset = 0;
        var check = true;

        function search_post() {
            var limit = $('#limit').val();
            var search_tag = $('#search_tag').val();
            if (check) {
                check = false;
                url = "{{ url('load-more-search-data') }}";
                $.get(url, {
                    'offset': offset,
                    'search_tag': search_tag
                }, function(res) {
                    check = true;
                    $('#existing-content').append(res.data);
                        offset += parseInt(limit);
                    if (res.status == 0) {
                        $('#load-more-button').attr('style', 'display: none !important');
                    }
                }, 'json');
            }
        }

        search_post();

        $(document).on('click', '#load-more-button', function(e) {
            e.preventDefault();
            search_post();
        });
    });
</script>
@include('web.common.end')
