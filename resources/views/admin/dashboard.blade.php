@include('admin.common.header')

<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="content-wrapper">
        <div class="content-header row">
        </div>
        <div class="content-body">
            <!-- Dashboard Ecommerce Starts -->
            <section id="dashboard-ecommerce">
                <div class="row match-height mb-5">
                    <!-- Medal Card -->
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="card card-congratulation-medal">
                            <div class="card-body">
                                <h5>Total Post</h5>
                                <h3 class="mb-75 mt-2 pt-50">
                                    <a href="{{url('admin/posts')}}" >{{$totalPost}}</a>
                                </h3>
    
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="card card-congratulation-medal">
                            <div class="card-body">
                                <h5>Total Views</h5>
                                <h3 class="mb-75 mt-2 pt-50">
                                    <a href="javascript:void(0);">{{$totalViews}}</a>
                                </h3>
    
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="card card-congratulation-medal">
                            <div class="card-body">
                                <h5>Total Comments</h5>
                                <h3 class="mb-75 mt-2 pt-50">
                                    <a href="{{url('admin/posts/post-review')}}">{{$totalComments}}</a>
                                </h3>
    
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="card card-congratulation-medal">
                            <div class="card-body">
                                <h5>Total Shares</h5>
                                <h3 class="mb-75 mt-2 pt-50">
                                    <a href="javascript:void(0);">{{$totalShares}}</a>
                                </h3>
    
                            </div>
                        </div>
                    </div>
                    <!--/ Medal Card -->

                    
                </div>
                <div class="row match-height">
                <!-- Company Table Card -->
                    <div class="col-lg-12 col-12">
                        <div class="card card-company-table">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Views</th>
                                                <th>Comments</th>
                                                <th>Shares</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @if (isset($postList) && !empty($postList))  
                                            @foreach ($postList as $p_key => $p_val)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                    <a href="{{ url('admin/posts?title='. $p_val['title']) }}"> {{$p_val['title']}}</a>
                                                        </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                    {{$p_val['views']}}
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                    <a href="{{ url('admin/posts/post-review?posts_id='. $p_val['id']) }}">{{$p_val['review_mapping_count']}}</a>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                    {{$p_val['share_counts']}}
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach    
                                        @endif    
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                <!--/ Company Table Card -->
                </div>
            </section>    
            <!-- Dashboard Ecommerce ends -->
            
            
        </div>
    </div>
</div>
<!-- / Content -->

@include('admin.common.footer')
@include('admin.common.end')