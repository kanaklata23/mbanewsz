@include('web.common.header')
<div class="primary_section_main news_inner_primary">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12 col-sm-12 col-12">
                <div class="position-sticky  js-sticky section is-sticky padding_right" id="sidebar-sticky">
                    <div class="widget HTML position-relative " data-version="2" id="HTML20">
                        <div class="widget-content text-break">
                            <hr class="example-ads">
                        </div>
                    </div>
                </div>

                <div class="breadcrub_section">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{$pageDetails->page_name}}</li>
                        </ol>
                    </nav>
                </div>

                <div class="main_news_section about_news">
                    <h2 class="main_news_title">{{ $pageDetails->title }}</h2>
                    <div class="main_news_caption_inner">
                        <div class="news_paragraph">{!! $pageDetails->description !!}</div>
                    </div>
                </div>
            </div>
            @include('web.subview')
        </div>
    </div>
</div>
<!-- @include('web.common.newsletter') -->
@include('web.common.footer')
@include('web.common.end')
