<div class="col-lg-4 col-md-12 col-sm-12 col-12 sidebar_border padding_right_primary">
    <div class="news_sider_bar_section">
        <div class="popular_post_section">
            <h2 class="widget-title position-relative fs-6 mb-3">
                <span>Popular posts</span>
            </h2>
        </div>
        <div class="main_boxes_siderbar_news">
            @if (isset($popular_post) && !empty($popular_post))
                @foreach ($popular_post as $pp_key => $pp_val)
                    <div class="item_news">
                        <div class="item_contect_section">
                            <div class="number_section">
                                <h4>{{ $pp_key + 1 }}</h4>
                            </div>

                            <div class="item_news_title_section">
                                <a class="title_a" href="{{ url('news-detail/' . $pp_val['slug']) }}">
                                    <h3>
                                        {{ $pp_val['title'] }}
                                    </h3>
                                    <div class="item-meta text-secondary d-flex flex-wrap fw-light">

                                        @if (isset($pp_val['author_mapping']))
                                            @foreach ($pp_val['author_mapping'] as $authorVal)
                                                <small class="me-2"><img
                                                        src="{{ url('public/web_theme/images/user_b.png') }}"
                                                        alt=""
                                                        class="img-fluid jt-icon">{{ $authorVal['authors']['name'] }}</small>
                                            @endforeach
                                        @endif

                                        <!--<small class="me-2"><img src="{{ url('public/web_theme/images/comment.png') }}"-->
                                        <!--        alt="" class="img-fluid jt-icon" />{{ count($pp_val['review_mapping']); }}</small>-->
                                        <small><img style="width: 18px !important;" src="{{url('public/web_theme/images/view_b.png')}}" class="jt-icon" />{{ ($pp_val['views']+$pp_val['new_views']) }}</small>
                                    </div>
                                </a>
                            </div>

                            <div class="news_silder_bar_image">
                                <img src="{{ url('storage/app/uploads/post/' . $pp_val['thumbnail_image']) }}"
                                    alt="" class="img-fluid" />
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <div class="lebel_news_section margin_top_side">
            <div class="popular_post_section">
                <h2 class="widget-title position-relative fs-6 mb-3">
                    <span>LABELS</span>
                </h2>
            </div>
            <ul class="lebels">
                @if (isset($tags) && !empty($tags))
                    @foreach ($tags as $t_val)
                        <li><a href="{{url('news?tag='.$t_val['tags']['slug'])}}">{{ $t_val['tags']['tag_name'] }} [{{ $t_val['count'] }}]</a></li>
                    @endforeach
                @endif
            </ul>
        </div>

        <div class="lebel_news_section margin_top_side">
            <div class="popular_post_section">
                <h2 class="widget-title position-relative fs-6 mb-3">
                    <span>CATEGORIES</span>
                </h2>
            </div>
            <div class="widget-content categories">
                <ul class="list d-flex flex-wrap list-unstyled">
                    @if (isset($categories) && !empty($categories))
                        @foreach ($categories as $c_val)
                            <li class="mb-2 pe-2 col-12">
                                <a class="text-reset fw-bold hover-text-primary" href="{{url('news?category='.$c_val['category']['slug'])}}">
                                    <span class="align-middle">{{ $c_val['category']['category_name'] }}</span>
                                    <!-- <span class="number">[{{ $c_val['count'] }}]</span> -->
				</a>
                            </li>
                        @endforeach
                    @endif
                </ul>
            </div>
        </div>

        <div class="ad">
            <?= side_panel_advertisement_script() ?>
            <!-- <hr class="example-ads" /> -->
        </div>
    </div>
</div>
