@if (isset($postData) && !empty($postData))
    @foreach ($postData as $p_val)
        <div class="col-lg-6 col-md-12 col-sm-12 col-12">
            <div class="primary_news_section_left">
                <a href="{{ url('news-detail/' . $p_val['slug']) }}"><img
                        src="{{ url('storage/app/uploads/post/' . $p_val['thumbnail_image']) }}" alt=""
                        class="img-fluid"></a>
            </div>
            <div class="primary_news_section_right_caption">
                <div class="item-tag post-categories news_sperate_box">
                    @if (isset($p_val['category_mapping']) && !empty($p_val['category_mapping']))
                        @foreach ($p_val['category_mapping'] as $cm_val)
                            <a href="#" rel="tag">{{ $cm_val['category']['category_name'] }}</a>
                        @endforeach
                    @endif
                </div>
                <h3 class="news_caption_heading"><a class="text-reset"
                        href="{{ url('news-detail/' . $p_val['slug']) }}">{{ limitCharacters(strip_tags($p_val['title']), 50) }}</a>
                </h3>
                <p class="news_paragraph">
                    {{ limitCharacters(strip_tags($p_val['description']), 140) }}
                </p>

                <div class="item-meta text-secondary d-flex flex-wrap fw-light">
                    @if (isset($p_val['author_mapping']))
                        @foreach ($p_val['author_mapping'] as $authorVal)
                            <small class="me-2"><img src="{{ url('public/web_theme/images/user_b.png') }}"
                                    alt="" class="img-fluid jt-icon">{{ $authorVal['authors']['name'] }}</small>
                        @endforeach
                    @endif
                    <small class="me-2"><img src="{{ url('public/web_theme/images/time_b.png') }}" alt=""
                            class="img-fluid jt-icon"><span class="date-format"
                            data-date="2019-02-14T21:42:00-08:00">{{ date('M d, Y', strtotime($p_val['post_date'])) }}</span></small>
                    <!--<small class="me-2"><img src="{{ url('public/web_theme/images/comment.png') }}" alt=""-->
                    <!--        class="img-fluid jt-icon">{{ count($p_val['review_mapping']); }}</small>-->
                    <small><img src="{{url('public/web_theme/images/view_b.png')}}" class="jt-icon" />{{ ($p_val['views']+$p_val['new_views']) }}</small>
                </div>
            </div>
        </div>
    @endforeach
@endif
