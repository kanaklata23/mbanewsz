<?php

namespace App\Http\Controllers\Web;

use App\Models\Post;
use App\Models\Category;
use App\Models\CategoryPostMapping;
use App\Models\TagPostMapping;
use App\Http\Controllers\Controller;
use App\Models\PostReview;
use App\Models\PostsShare;
use App\Models\PostsView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class NewsController extends Controller
{
    protected $response = [
        'status' => 0,
        'msg' => "",
        'error' => "",
        'error_array' => [],
        'data' => [],
    ];

    function __construct()
    {
        Config::set('global.active_tab', 'news');
    }

    function index(Request $request)
    {
        Config::set('global.active_tab', 'news-' . (!empty($request->category) ? $request->category : ''));

        $response = [];
        $response['post'] = Post::with(['authorMapping.authors', 'categoryMapping.category', 'reviewMapping'])->where('is_active', 1)->orderBy('id', 'desc')->get()->toArray();
        $response['category'] = Category::with('parent')->where('slug', $request->category)->first();
        $response['popular_post'] = Post::with(['authorMapping.authors', 'reviewMapping'])->where('is_active', 1)->limit(3)->get()->toArray();
        
        $response['categories'] = CategoryPostMapping::select('categories_id', DB::raw('count(*) as count'))->with(['category'])->where('is_active', 1)->groupBy('categories_id')->get()->toArray();
        $response['tags'] = TagPostMapping::select('tag_id', DB::raw('count(*) as count'))->with(['tags'])->where('is_active', 1)->groupBy('tag_id')->get()->toArray();

        if (!empty($response['category'])) {
            $seoTitle = $response['category']->category_name ?? 'News';
            if (!empty($response['category']->parent?->category_name)) {
                $seoTitle = $response['category']->parent->category_name . ' - ' . $response['category']->category_name;
            }
            apply_seo_meta($response['category'], [
                'title' => $seoTitle,
            ]);
        } else {
            apply_seo_meta(null, ['title' => 'News']);
        }

        $categoryName = $response['category']->category_name ?? null;
        apply_structured_data_for_news_index($categoryName);

        return view('web.news.news', $response);
    }

    public function loadMoreData(Request $request)
    {
        $response = [];
        $offset = $request->input('offset'); // Get the offset or page number
        $category = $request->category;
        $tag = $request->tag;

        $limit = 10; // Define the number of records to load  
        // Fetch data based on offset and limit

        $postData = Post::with(['authorMapping.authors', 'categoryMapping.category', 'tagMapping.tags', 'reviewMapping'])->where('is_active', 1)->orderBy('id', 'desc')->skip($offset)->take($limit);

        if ($category) {
            $categorySlugs = categorySlugsForPostFilter($category);
            $postData->whereHas('categoryMapping.category', function ($res) use ($categorySlugs) {
                $res->whereIn('slug', $categorySlugs);
            });
        }
        if ($tag) {
            $postData->whereHas('tagMapping.tags', function ($res) use ($tag) {
                $res->where('slug', $tag);
            });
        }

        $data['postData'] = $postData->get()->toArray();

        $view = view('web.news.newsview', $data)->render();

        if ($postData->count() > $limit) {
            $response['status'] = 1;
        } else {
            $response['status'] = 0;
        }

        $response['data'] = $view;
        echo json_encode($response);
    }

    function newsDetail($newsSlug)
    {
        $response = [];
        $response['postDetail'] = $postDetail = Post::with(['authorMapping.authors', 'categoryMapping.category', 'reviewMapping'])->where('slug', $newsSlug)->first()->toArray();
        
        $response['popular_post'] = Post::with(['authorMapping.authors', 'reviewMapping'])->where('is_active', 1)->limit(3)->get()->toArray();

        $response['categories'] = CategoryPostMapping::select('categories_id', DB::raw('count(*) as count'))->with(['category'])->where('is_active', 1)->groupBy('categories_id')->get()->toArray();
        $response['tags'] = TagPostMapping::select('tag_id', DB::raw('count(*) as count'))->with(['tags'])->where('is_active', 1)->groupBy('tag_id')->get()->toArray();

        $response['nextPost'] = Post::where('id', '>', $postDetail['id'])->where('is_active', 1)->first('slug');
        $response['prevPost'] = Post::where('id', '<', $postDetail['id'])->where('is_active', 1)->first('slug');

        apply_seo_meta($postDetail, [
            'title' => $postDetail['title'] ?? '',
            'description' => limitCharacters(strip_tags($postDetail['description'] ?? ''), 160),
        ]);

        $response['og_url'] = url('news-detail/' . $postDetail['slug']);
        $response['og_title'] = config('global.seo_title');
        $response['og_description'] = config('global.seo_description');
        $response['og_image'] = url('storage/app/uploads/post/' . $postDetail['thumbnail_image']);

        apply_structured_data_for_news_article($postDetail);

        $this->viewCount($postDetail['id']);

        return view('web.news.news_details', $response);
    }

    function viewCount($posts_id = "")
    {
        if (!empty($posts_id)) {
            $ipAddress = $_SERVER['REMOTE_ADDR'];
            $userAgent = $_SERVER['HTTP_USER_AGENT'];
            $chkPost = Post::find($posts_id);
            if (!empty($chkPost)) {
                $postView = PostsView::where('posts_id', $posts_id)->where('ip_address', $ipAddress)->first();
                if (empty($postView)) {
                    $chkPost->views = ($chkPost->views + 1);
                    $chkPost->save();
                }
                if (!$postView) $postView = new PostsView();
                $postView->posts_id = $posts_id;
                $postView->ip_address = $ipAddress;
                $postView->user_agent = $userAgent;
                $postView->save();
            }
        }
        return true;
    }

    function PostShare(Request $request)
    {
        $posts_id = $request->postId;
        if (!empty($posts_id)) {
            $ipAddress = $_SERVER['REMOTE_ADDR'];
            $userAgent = $_SERVER['HTTP_USER_AGENT'];
            $chkPost = Post::find($posts_id);
            if (!empty($chkPost)) {
                $postView = PostsShare::where('posts_id', $posts_id)->where('ip_address', $ipAddress)->first();
                if (empty($postView)) {
                    $chkPost->share_counts = ($chkPost->share_counts + 1);
                    $chkPost->save();
                }
                if (!$postView) $postView = new PostsShare();
                $postView->posts_id = $posts_id;
                $postView->ip_address = $ipAddress;
                $postView->user_agent = $userAgent;
                $postView->save();
            }
        }
        echo json_encode(true);
    }

    function news_comment(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'post_id' => 'required',
            'comment' => 'required',
            'name' => 'required',
            'email' => 'required',
        ]);

        if (!$validation->fails()) {
            $chkPost = Post::where('id', $request->post_id)->where('is_active', 1)->first();
            if (!empty($chkPost)) {
                $insert = new PostReview();
                $insert->parent_id = (!empty($request->comment_id) ? $request->comment_id : 0);
                $insert->posts_id = $request->post_id;
                $insert->comment = $request->comment;
                $insert->name = $request->name;
                $insert->email = $request->email;
                $insert->save();

                $response['status'] = 1;
                $response['msg'] = 'Comment sent successfully.';
            } else {
                $response['status'] = 0;
                $response['error'] = 'unable to post comment';
            }
        } else {
            $response['status'] = 0;
            $response['error_array'] = formatErrors($validation->errors()->toArray());
        }

        echo json_encode($response);
    }

    function news_comment_section(Request $request)
    {
        $post_id = $request->post_id;
        $parent_id = !empty($request->parent_id) ? $request->parent_id : 0;
        $offset = !empty($request->offset) ? $request->offset : '';
        $limit = !empty($request->limit) ? $request->limit : '';

        $postReview = PostReview::where('posts_id', $post_id)->where('parent_id', $parent_id);
        if (!empty($limit)) {
            $postReview->limit($limit);
            $postReview->offset($offset);
        }
        $data['comment_list'] = $postReview->select('*',DB::raw('(select count(p2.id) from post_reviews As p2 where p2.parent_id = post_reviews.id) as reply_count'))->get()->toArray();
        
        $view = view('web.news._comment_thread', $data)->render();
        $response = array();
        $response['status'] = 1;
        $response['view'] = $view;
        echo json_encode($response);
    }

    function search(Request $request)
    {
        $response = [];
        $response['search_text']=(isset($request->search_tag) && !empty($request->search_tag) ? $request->search_tag : "");
        $response['popular_post'] = Post::with(['authorMapping.authors', 'reviewMapping'])->where('is_active', 1)->limit(3)->get()->toArray();
        
        $response['categories'] = CategoryPostMapping::select('categories_id', DB::raw('count(*) as count'))->with(['category'])->where('is_active', 1)->groupBy('categories_id')->get()->toArray();
        $response['tags'] = TagPostMapping::select('tag_id', DB::raw('count(*) as count'))->with(['tags'])->where('is_active', 1)->groupBy('tag_id')->get()->toArray();
        return view('web.search.search', $response);
    }

    public function loadMoreSearchData(Request $request)
    {
        $response = [];
        $offset = $request->input('offset'); // Get the offset or page number
        $search_tag = $request->search_tag;

        $limit = 10; // Define the number of records to load  
        // Fetch data based on offset and limit

        $postData = Post::with(['authorMapping.authors', 'categoryMapping.category', 'tagMapping.tags','reviewMapping'])->where('title', 'like', '%' . $search_tag . '%')->where('is_active', 1)->orderBy('id', 'desc')->skip($offset)->take($limit);


        $data['postData'] = $postData->get()->toArray();

        $view = view('web.search.searchview', $data)->render();

        if ($postData->count() > $limit) {
            $response['status'] = 1;
        } else {
            $response['status'] = 0;
        }

        $response['data'] = $view;
        echo json_encode($response);
    }
}
