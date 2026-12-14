@include('web.common.header')
<div class="primary_section_main news_inner_primary">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12 col-sm-12 col-12">
                <div class="primary_news_left_section news_cateroy_section">
                    <h2 class="title"><span>Latest News</span></h2>
                    
                    <div class="news_section_inner_box" id="existing-content">
                    <div class="row">
    @if (isset($post) && !empty($post))
    @foreach($post as $p_val)
    <div class="col-lg-6 col-md-12 col-sm-12 col-12">
        <div class="primary_news_section_left">
            <a href="{{url('news-detail/'.$p_val['slug'])}}"><img src="{{url('storage/app/uploads/post/'.$p_val['thumbnail_image'])}}" alt="" class="img-fluid"></a>
        </div>
        <div class="primary_news_section_right_caption">
            <div class="item-tag post-categories news_sperate_box">
                @if (isset($p_val['category_mapping']) && !empty($p_val['category_mapping']))
                @foreach($p_val['category_mapping'] as $cm_val)
                <a href="#" rel="tag">{{$cm_val['category']['category_name']}}</a>
                @endforeach
                @endif
            </div>
            <h3 class="news_caption_heading"><a class="text-reset" href="{{url('news-detail/'.$p_val['slug'])}}"><?= limitCharacters($p_val['title'],50); ?></a></h3>
            <p class="news_paragraph">
                <?= strip_tags(limitCharacters($p_val['description'],140)) ?>
            </p>

            <div class="item-meta text-secondary d-flex flex-wrap fw-light">
                <small class="me-2"><img src="{{url('public/web_theme/images/user_b.png')}}" alt="" class="img-fluid jt-icon">{{$p_val['author_name']}}</small>
                <small class="me-2"><img src="{{url('public/web_theme/images/time_b.png')}}" alt="" class="img-fluid jt-icon"><span class="date-format" data-date="2019-02-14T21:42:00-08:00">{{date('M d, Y',strtotime($p_val['post_date']))}}</span></small>
                <small><img src="{{url('public/web_theme/images/comment.png')}}" alt="" class="img-fluid jt-icon">16</small>
            </div>
        </div>
    </div>
    @endforeach
    @endif

</div>
                    </div>
                    <div class="btn_bottom d-flex justify-content-center">
                        <a href="#">Load More</a>
                    </div>
                </div>
            </div>
            @include('web.subview')
        </div>
    </div>
</div>


<!--<div class="news_letter_section_red">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="newsletter_left_section">
                    <p>SUBSCRIBE TO OUR NEWSLETTERS!</p>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="newsletter_right_section">
                    <form action="" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" method="post" class="footer-form subscribe validate" target="_blank" novalidate="">
                        <label class="is-vishidden">Search the site</label>
                        <input type="email" value="" name="EMAIL" class="follow-by-email-address email" id="mce-EMAIL" placeholder="Email Address" required="">
                        <label>
                            <input type="submit" value="Subscribe" name="subscribe" id="mc-embedded-subscribe" class="btn search-submit">
                            <svg xmlns="https://www.w3.org/2000/svg" width="31" height="31" viewBox="0 0 31 31">
                                <g transform="translate(-1731.5 -5283.5)">
                                    <path d="M15,30A15,15,0,0,1,4.393,4.393,15,15,0,1,1,25.606,25.606,14.9,14.9,0,0,1,15,30ZM8,14v2H18.636l-2.643,2.75,1.2,1.25,3.6-3.751L22,15l-4.806-5-1.2,1.25L18.636,14Z" transform="translate(1732 5284)" fill="#b70b19" stroke="rgba(0,0,0,0)" stroke-miterlimit="10" stroke-width="1"></path>
                                </g>
                            </svg>
                        </label>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>-->
@include('web.common.footer')
<!-- <script>
    var offset = 0;
    var check = true;
    function search_post() {
        var limit = $('#limit').val();
        if (check) {
            check = false;
            $.ajax({
                url: 'load-more-data',
                method: 'GET',
                data: {
                    offset: offset
                },
                success: function(data) {
                    check = true;
                    if (data) {
                        // Append the additional data to your existing content
                        $('#existing-content').append(data);
                        offset += limit;
                    } else {
                        // Disable the "Load More" button or hide it when no more data is available
                        $('#load-more-button').prop('disabled', true);
                        // Optionally, display a message indicating that there's no more data to load
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }
    }

    search_post();
    $(document).ready(function() {
        $(document).on('click', '#load-more-button', function(e) {
            search_post();
        });
    });
</script> -->
@include('web.common.end')