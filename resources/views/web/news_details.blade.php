@include('web.common.header')
<div class="primary_section_main news_inner_primary">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12 col-sm-12 col-12">
                <div class="ad_section_x">
                    <div class="position-sticky  js-sticky section is-sticky padding_right" id="sidebar-sticky">
                        <div class="widget HTML position-relative " data-version="2" id="HTML20">
                            <div class="widget-content text-break">
                                <hr class="example-ads">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="breadcrub_section">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">News</li>
                        </ol>
                    </nav>
                </div>

                <div class="main_news_section">
                    <h2 class="main_news_title">{{$postDetail['title']}}</h2>
                    <div class="item-meta text-secondary d-flex flex-wrap fw-light">
                        <small class="me-2"><img src="{{url('public/web_theme/images/user_b.png')}}" alt="" class="img-fluid jt-icon">Karla Doe</small>
                        <small class="me-2"><img src="{{url('public/web_theme/images/time_b.png')}}" alt="" class="img-fluid jt-icon"><span class="date-format" data-date="2019-02-14T21:42:00-08:00">15 Feb, 2019</span></small>
                        <small><img src="{{url('public/web_theme/images/comment.png')}}" alt="" class="img-fluid jt-icon">16</small>
                    </div>

                    <div class="social_main_news_section">
                        <ul>
                            <li><a href="#"><i class="fa fa-facebook-square" aria-hidden="true" style="color: #3b5998;"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter-square" aria-hidden="true" style="color: #55acee;"></i></a></li>
                            <li><a href="#"><i class="fa fa-pinterest-square" aria-hidden="true" style="color: #cb2027;"></i></a></li>
                            <li><a href="#"><i class="fa fa-linkedin-square" aria-hidden="true" style="color: #2554bf;"></i></a></li>
                            <li><a href="#"><i class="fa fa-tumblr-square" aria-hidden="true" style="color: #314358;"></i></a></li>
                            <li><a href="#"><i class="fa fa-whatsapp" aria-hidden="true" style="color: #25d366;"></i></a></li>
                            <li><a href="#"><i class="fa fa-telegram" aria-hidden="true" style="color: #0088cc;"></i></a></li>
                        </ul>
                    </div>

                    <div class="news_image_section_main">
                        <img src="{{url('storage/app/uploads/post/'.$postDetail['image'])}}" alt="" class="img-fluid">
                    </div>
                    <div class="main_news_caption_inner">
                        
                        <div class="news_paragraph"><?= $postDetail['description']; ?></div>
                    </div>

                    <div class="social_main_news_section">
                        <ul>
                            <li><a href="#"><i class="fa fa-facebook-square" aria-hidden="true" style="color: #3b5998;"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter-square" aria-hidden="true" style="color: #55acee;"></i></a></li>
                            <li><a href="#"><i class="fa fa-pinterest-square" aria-hidden="true" style="color: #cb2027;"></i></a></li>
                            <li><a href="#"><i class="fa fa-linkedin-square" aria-hidden="true" style="color: #2554bf;"></i></a></li>
                            <li><a href="#"><i class="fa fa-tumblr-square" aria-hidden="true" style="color: #314358;"></i></a></li>
                            <li><a href="#"><i class="fa fa-whatsapp" aria-hidden="true" style="color: #25d366;"></i></a></li>
                            <li><a href="#"><i class="fa fa-telegram" aria-hidden="true" style="color: #0088cc;"></i></a></li>
                        </ul>
                    </div>


                    @if (isset($postDetail['author_mapping']) && !empty($postDetail['author_mapping']))
                    @foreach($postDetail['author_mapping'] as $am_val)
                    <div class="profile_section_box">
                        <div class="profile_square_image_section">
                            <img src="{{url('storage/app/uploads/author/'.$am_val['authors']['image'])}}" alt="" class="img-fluid">
                        </div>
                        <div class="profile_caption_right">
                            <h4>{{$am_val['authors']['name']}}
                                <div class="social_main_news_section">
                                    <ul>
                                        @if (!empty($am_val['authors']['facebook_url']))
                                        <li><a href="#"><i class="fa fa-facebook-square" aria-hidden="true" style="color: #3b5998;"></i></a></li>
                                        @endif
                                        @if (!empty($am_val['authors']['twitter_url']))
                                        <li><a href="#"><i class="fa fa-twitter-square" aria-hidden="true" style="color: #55acee;"></i></a></li>
                                        @endif
                                        @if (!empty($am_val['authors']['linkedin_url']))
                                        <li><a href="#"><i class="fa fa-linkedin-square" aria-hidden="true" style="color: #2554bf;"></i></a></li>
                                        @endif
                                    </ul>
                                </div>
                            </h4>
                            <p class="news_paragraph">{{$am_val['authors']['description']}}</p>
                        </div>
                    </div>
                    @endforeach
                    @endif



                    <div class="next_pre_btn_section">
                        <a href="#"><i class="fa fa-chevron-left" aria-hidden="true"></i> Previous Post</a>
                        <a href="#">Next Post <i class="fa fa-chevron-right" aria-hidden="true"></i></a>
                    </div>


                    <div class="comment_section_news">
                        <h3 class="small_title_main">16 comments</h3>

                        <div class="comment_box_section">
                            <div class="comment_image_section"></div>
                            <div class="comment_image_caption">
                                <h5 class="commentr_name">Sia Clarson</h5>
                                <h6 class="date">June 29, 2016 at 10:00 PM</h6>
                            </div>
                            <div class="comment_caption">
                                <p class="news_paragraph">She graceful shy believed distance use nay. Lively is people so basket ladies window expect. Supply as so period it enough income he genius. Themselves acceptance bed sympathize get dissimilar way admiration son. Design for are edward regret met lovers. This are calm case roof and.</p>
                                <a href="#">Reply</a>
                            </div>
                            <div class="reply_box">
                                <div class="comment_image_section"></div>
                                <div class="comment_image_caption">
                                    <h5 class="commentr_name">Sia Clarson</h5>
                                    <h6 class="date">June 29, 2016 at 10:00 PM</h6>
                                </div>
                                <div class="comment_caption">
                                    <p class="news_paragraph">You are beatiful</p>

                                </div>
                            </div>
                        </div>
                        <div class="comment_box_section">
                            <div class="comment_image_section"></div>
                            <div class="comment_image_caption">
                                <h5 class="commentr_name">Monika Spector</h5>
                                <h6 class="date">June 29, 2016 at 10:00 PM</h6>
                            </div>
                            <div class="comment_caption">
                                <p class="news_paragraph">Um tema muito lindo!</p>
                                <a href="#">Reply</a>
                            </div>

                        </div>
                        <div class="comment_box_section">
                            <div class="comment_image_section"></div>
                            <div class="comment_image_caption">
                                <h5 class="commentr_name">António Chiuna</h5>
                                <h6 class="date">June 29, 2016 at 10:00 PM</h6>
                            </div>
                            <div class="comment_caption">
                                <p class="news_paragraph">A very special template. I hope to see it in an Arabic version</p>
                                <a href="#">Reply</a>
                            </div>

                        </div>
                    </div>


                    <div class="related_post_section">
                        <div class="popular_post_section">
                            <h2 class="widget-title position-relative fs-6 mb-3"><span>Popular posts</span></h2>
                        </div>

                        <div class="news_section_inner_box">
                            <div class="row">
                            @if(isset($popular_post) && !empty($popular_post))
                            @foreach($popular_post as $pp_key => $pp_val)
                                <div class="col-lg-4 col-md-12 col-sm-12 col-12">
                                    <div class="primary_news_section_left">
                                        <a href="#"><img src="{{url('storage/app/uploads/post/'.$pp_val['thumbnail_image'])}}" alt="" class="img-fluid"></a>
                                    </div>
                                    <div class="primary_news_section_right_caption">

                                        <h3 class="news_caption_heading"><a class="text-reset" href="#">{{limitCharacters($pp_val['title'],40)}}</a></h3>

                                        <div class="item-meta text-secondary d-flex flex-wrap fw-light">
                                            <small class="me-2"><img src="{{url('public/web_theme/images/user_b.png')}}" alt="" class="img-fluid jt-icon">{{$pp_val['author_name']}}</small>
                                            <small class="me-2"><img src="{{url('public/web_theme/images/time_b.png')}}" alt="" class="img-fluid jt-icon"><span class="date-format" data-date="2019-02-14T21:42:00-08:00">{{date('d M, Y',strtotime($pp_val['post_date']))}}</span></small>
                                            <small><img src="{{url('public/web_theme/images/comment.png')}}" alt="" class="img-fluid jt-icon">16</small>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                                @endif    
                                <!-- <div class="col-lg-4 col-md-12 col-sm-12 col-12">
                                    <div class="primary_news_section_left">
                                        <a href="#"><img src="images/primary-7.jpg" alt="" class="img-fluid"></a>
                                    </div>
                                    <div class="primary_news_section_right_caption">

                                        <h3 class="news_caption_heading"><a class="text-reset" href="#">Unforgettable Fizzy Pink Girl Fashion Style</a></h3>

                                        <div class="item-meta text-secondary d-flex flex-wrap fw-light">
                                            <small class="me-2"><img src="images/user_b.png" alt="" class="img-fluid jt-icon">Karla Doe</small>
                                            <small class="me-2"><img src="images/time_b.png" alt="" class="img-fluid jt-icon"><span class="date-format" data-date="2019-02-14T21:42:00-08:00">15 Feb, 2019</span></small>
                                            <small><img src="images/comment.png" alt="" class="img-fluid jt-icon">16</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-12 col-sm-12 col-12">
                                    <div class="primary_news_section_left">
                                        <a href="#"><img src="images/primary-7.jpg" alt="" class="img-fluid"></a>
                                    </div>
                                    <div class="primary_news_section_right_caption">

                                        <h3 class="news_caption_heading"><a class="text-reset" href="#">Unforgettable Fizzy Pink Girl Fashion Style</a></h3>

                                        <div class="item-meta text-secondary d-flex flex-wrap fw-light">
                                            <small class="me-2"><img src="images/user_b.png" alt="" class="img-fluid jt-icon">Karla Doe</small>
                                            <small class="me-2"><img src="images/time_b.png" alt="" class="img-fluid jt-icon"><span class="date-format" data-date="2019-02-14T21:42:00-08:00">15 Feb, 2019</span></small>
                                            <small><img src="images/comment.png" alt="" class="img-fluid jt-icon">16</small>
                                        </div>
                                    </div>
                                </div> -->

                            </div>
                        </div>
                    </div>



                </div>

            </div>







            <!-- <div class="col-lg-4 col-md-12 col-sm-12 col-12 sidebar_border padding_right_primary">
                <div class="news_sider_bar_section">
                    <div class="popular_post_section">
                        <h2 class="widget-title position-relative fs-6 mb-3"><span>Popular posts</span></h2>
                    </div>
                    <div class="main_boxes_siderbar_news">
                        <div class="item_news">
                            <div class="item_contect_section">
                                <div class="number_section">
                                    <h4>1</h4>
                                </div>
                                <div class="item_news_title_section">
                                    <h3>Efficiently deploy performance based innovation for standards</h3>
                                    <div class="item-meta text-secondary d-flex flex-wrap fw-light">
                                        <small class="me-2"><img src="images/user_b.png" alt="" class="img-fluid jt-icon">Karla Doe</small>
                                        <small><img src="images/comment.png" alt="" class="img-fluid jt-icon">16</small>
                                    </div>
                                </div>
                                <div class="news_silder_bar_image">
                                    <img src="images/side_nes.jpg" alt="" class="img-fluid">
                                </div>
                            </div>

                        </div>
                        <div class="item_news">
                            <div class="item_contect_section">
                                <div class="number_section">
                                    <h4>2</h4>
                                </div>
                                <div class="item_news_title_section">
                                    <h3>Unforgettable Fizzy Pink Girl Fashion Style</h3>
                                    <div class="item-meta text-secondary d-flex flex-wrap fw-light">
                                        <small class="me-2"><img src="images/user_b.png" alt="" class="img-fluid jt-icon">Karla Doe</small>
                                        <small><img src="images/comment.png" alt="" class="img-fluid jt-icon">16</small>
                                    </div>
                                </div>
                                <div class="news_silder_bar_image">
                                    <img src="images/side_nes_2.jpg" alt="" class="img-fluid">
                                </div>
                            </div>

                        </div>
                        <div class="item_news">
                            <div class="item_contect_section">
                                <div class="number_section">
                                    <h4>3</h4>
                                </div>
                                <div class="item_news_title_section">
                                    <h3>Seitan High Life reprehenderit consectetur</h3>
                                    <div class="item-meta text-secondary d-flex flex-wrap fw-light">
                                        <small class="me-2"><img src="images/user_b.png" alt="" class="img-fluid jt-icon">Karla Doe</small>
                                        <small><img src="images/comment.png" alt="" class="img-fluid jt-icon">16</small>
                                    </div>
                                </div>
                                <div class="news_silder_bar_image">
                                    <img src="images/side_nes_3.jpg" alt="" class="img-fluid">
                                </div>
                            </div>

                        </div>
                    </div>


                    <div class="lebel_news_section margin_top_side">
                        <div class="popular_post_section ">
                            <h2 class="widget-title position-relative fs-6 mb-3"><span>LABELS</span></h2>
                        </div>
                        <ul class="lebels">
                            <li><a href="#">business [3]</a></li>
                            <li><a href="#">entertainment [1]</a></li>
                            <li><a href="#">fashion [2]</a></li>
                        </ul>
                    </div>

                    <div class="lebel_news_section margin_top_side">
                        <div class="popular_post_section">
                            <h2 class="widget-title position-relative fs-6 mb-3"><span>ARCHIVE</span></h2>
                        </div>
                        <div class="widget-content">
                            <select class="wg-archive-menu custom-select" onchange="if (this.value) window.location.href = this.value">
                                <option selected="" value="">Archive</option>
                                <option value="https://newsriver-template.blogspot.com/2019/02/">February (10)</option>
                                <option value="https://newsriver-template.blogspot.com/2016/01/">January (1)</option>
                            </select>
                        </div>
                    </div>
                    <div class="lebel_news_section margin_top_side">
                        <div class="popular_post_section ">
                            <h2 class="widget-title position-relative fs-6 mb-3"><span>CATEGORIES</span></h2>
                        </div>
                        <div class="widget-content categories">
                            <ul class="list d-flex flex-wrap list-unstyled">
                                <li class="mb-2 pe-2 col-12"><a class="text-reset fw-bold hover-text-primary" href=""><span class="align-middle">business</span><span class="number">[3]</span></a></li>
                                <li class="mb-2 pe-2 col-12"><a class="text-reset fw-bold hover-text-primary" href=""><span class="align-middle">entertainment</span><span class="number">[2]</span></a></li>
                                <li class="mb-2 pe-2 col-12"><a class="text-reset fw-bold hover-text-primary" href=""><span class="align-middle">fashion</span><span class="number">[5]</span></a></li>
                                <li class="mb-2 pe-2 col-12"><a class="text-reset fw-bold hover-text-primary" href=""><span class="align-middle">Food</span><span class="number">[3]</span></a></li>
                                <li class="mb-2 pe-2 col-12"><a class="text-reset fw-bold hover-text-primary" href=""><span class="align-middle">Girls</span><span class="number">[1]</span></a></li>
                                <li class="mb-2 pe-2 col-12"><a class="text-reset fw-bold hover-text-primary" href=""><span class="align-middle">Holiday</span><span class="number">[2]</span></a></li>
                                <li class="mb-2 pe-2 col-12"><a class="text-reset fw-bold hover-text-primary" href=""><span class="align-middle">Inspiration</span><span class="number">[1]</span></a></li>
                                <li class="mb-2 pe-2 col-12"><a class="text-reset fw-bold hover-text-primary" href=""><span class="align-middle">Life Style</span><span class="number">[5]</span></a></li>
                                <li class="mb-2 pe-2 col-12"><a class="text-reset fw-bold hover-text-primary" href=""><span class="align-middle">Summer</span><span class="number">[2]</span></a></li>
                                <li class="mb-2 pe-2 col-12"><a class="text-reset fw-bold hover-text-primary" href=""><span class="align-middle">tech</span><span class="number">[2]</span></a></li>
                                <li class="mb-2 pe-2 col-12"><a class="text-reset fw-bold hover-text-primary" href=""><span class="align-middle">Travel</span><span class="number">[2]</span></a></li>
                                <li class="mb-2 pe-2 col-12"><a class="text-reset fw-bold hover-text-primary" href=""><span class="align-middle">world</span><span class="number">[4]</span></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class=" ad">
                        <hr class="example-ads">
                    </div>
                </div>
            </div> -->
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
@include('web.common.end')
<style>
    .news_paragraph {
        text-align: justify;
    }
</style>