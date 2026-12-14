<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\AuthorPostMapping;
use App\Models\CategoryPostMapping;
use App\Models\Post;
use App\Models\PostReview;
use App\Models\Tag;
use App\Models\TagPostMapping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;

class PostController extends Controller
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
        Config::set('global.active_tab', 'post_list');
    }

    function list(Request $request)
    {
        $mainUrl = url('admin/posts');
        $url = [];

        $postList = Post::with(['reviewMapping'])->withCount('reviewMapping')->orderBy('id', 'desc');

        $response['title'] = $title = $request->title ?? "";
        $response['status'] = $isActive = $request->status ?? "";
        $response['parent_id'] = $categoryId = $request->parent_id ?? "";
        if ($title) {
            $postList->where('title', 'like', '%' . $title . '%');
            $url[] = 'title=' . $title;
        }
        if ($isActive) {
            $postList->where('is_active', $isActive);
            $url[] = 'is_active=' . $isActive;
        }
        if ($categoryId) {
            $postList->whereRaw('FIND_IN_SET(?, category_ids)', [$categoryId]);
            $url[] = 'parent_id=' . $categoryId;
        }

        $response['page'] = $page = $request->page ?? 1;
        $response['per_page'] = $perPage = $request->per_page ?? 50;


        $response['url'] = $mainUrl . '?' . ($url ? implode('&', $url) . '&' : '');
        $response['num_rows'] = $postList->count();
        $response['tag_list'] = $postList->limit($perPage)->offset(($page - 1) * $perPage)->get();

        $response['categoryList'] = categoryListTree();

        return view('admin.post.list', $response);
    }
    function form(Request $request)
    {
        $id = base64_decode($request->id) ?? null;

        $userList = new Post();
        $response['edit'] = $userList->find($id);
        $response['tagsList'] = TagPostMapping::with('tags')->orderBy('id','desc')->where(['posts_id'=> $id, 'is_active'=>1])->get()->toArray();
        $response['authorsList'] = AuthorPostMapping::with('authors')->orderBy('id','desc')->where(['posts_id'=> $id, 'is_active'=>1])->get();
        $response['categoryList'] = categoryListTree();
        return view('admin.post.form', $response);
    }

    function save(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'title' => 'required',
            'category_id' => 'required',
            'description' => 'required',
            'image' => 'required',
            'thumbnail_image' => 'required',
            'post_date' => 'required',
            'is_active' => 'required',
        ]);

        if (!$validation->fails()) {
            $post = new Post();
            if ($request->id) $post = Post::find($request->id);
            $post->title = $request->title;
            $post->slug = createSlug($request->id, $request->title, 'posts');
            $post->description = $request->description;
            $post->show_on = $request->show_on;
            $post->image = $request->image;
            $post->thumbnail_image = $request->thumbnail_image;
            $post->image_alt_text = $request->image_alt_text;
            $post->category_ids = implode(',', $request->category_id);
            $post->tag_ids = (!empty($request->tag_id) ? implode(',', $request->tag_id) : '') ;
            $post->author_ids = (!empty($request->author_id) ? implode(',', $request->author_id) : '');
            $post->post_date = date('Y-m-d', strtotime($request->post_date));
            $post->is_active = $request->is_active;

            $post->seo_title = $request->seo_title;
            $post->seo_description = $request->seo_description;
            $post->seo_keywords = $request->seo_keywords;
            $post->save();
            $insetId = $post->id;
            if ($post->image) {
                if (Storage::exists('uploads/temp/' . $post->image)) {
                    Storage::move('uploads/temp/' . $post->image, 'uploads/post/' . $post->image);
                }
            }
            if ($post->thumbnail_image) {
                if (Storage::exists('uploads/temp/' . $post->thumbnail_image)) {
                    Storage::move('uploads/temp/' . $post->thumbnail_image, 'uploads/post/' . $post->thumbnail_image);
                }
            }

            CategoryPostMapping::where('posts_id', $insetId)->update(['is_active' => 0]);
            if (!empty($request->category_id)) {
                $insert = array();
                foreach ($request->category_id as $bti) {
                    $exists = CategoryPostMapping::where(['posts_id' => $insetId, 'categories_id' => $bti])->first();
                    if ($exists) {
                        $exists->is_active = 1;
                        $exists->save();
                    } else {
                        CategoryPostMapping::insert([
                            'posts_id' => $insetId,
                            'categories_id' => $bti
                        ]);
                    }
                }
            }

            TagPostMapping::where('posts_id', $insetId)->update(['is_active' => 0]);
            if (!empty($request->tag_id)) {
                $insert = array();
                foreach ($request->tag_id as $bti) {
                    $exists = TagPostMapping::where(['posts_id' => $insetId, 'tag_id' => $bti])->first();
                    if ($exists) {
                        $exists->is_active = 1;
                        $exists->save();
                    } else {
                        TagPostMapping::insert([
                            'posts_id' => $insetId,
                            'tag_id' => $bti
                        ]);
                    }
                }
            }

            AuthorPostMapping::where('posts_id', $insetId)->update(['is_active' => 0]);
            if (!empty($request->author_id)) {
                $insert = array();
                foreach ($request->author_id as $bti) {
                    $exists = AuthorPostMapping::where(['posts_id' => $insetId, 'author_id' => $bti])->first();
                    if ($exists) {
                        $exists->is_active = 1;
                        $exists->save();
                    } else {
                        AuthorPostMapping::insert([
                            'posts_id' => $insetId,
                            'author_id' => $bti
                        ]);
                    }
                }
            }

            if (!empty($request->id)){
                $post->msg = $post->title.' Post has been updated.';
                $subject = 'Update: '.$post->title;
            } else{
                $post->msg =  $post->title.' Post has been added.';
                $subject = 'Add: '.$post->title;
            }

            $this->response['status'] = 1;
            $this->response['msg'] = "Post saved";
            $this->response['redirect_url'] = url("admin/posts");
        } else {
            $this->response['error_array'] = formatErrors($validation->errors()->toArray());
        }

        echo json_encode($this->response);
    }

    function search_tags(Request $request)
    {
        if (isset($request->term) && !empty($request->term)) {
            $tagList = Tag::orderBy('id', 'desc');
            $tagList->where('tag_name', 'like', '%' . $request->term . '%');

            $list = $tagList->where('is_active', 1)->get()->toArray();

            $tag = '';
            if (!empty($list)) {
                foreach ($list as $listval) {
                    $tag .= '<li value="' . $listval['id'] . '">' . $listval['tag_name'] . '</li>';
                }
            } else {
                $tag = "<li> <em> Not found ... </em> </li>";
            }

            $this->response['status'] = 1;
            $this->response['msg']    = 'get Details';
            $this->response['html']    = $tag;
        } else {
            $this->response['status'] = 0;
            $this->response['msg']    = 'Something went wrong';
        }
        echo json_encode($this->response);
    }

    function search_author(Request $request)
    {
        if (isset($request->term) && !empty($request->term)) {
            $authorList = Author::orderBy('id', 'desc');
            $authorList->where('name', 'like', '%' . $request->term . '%');

            $list = $authorList->where('is_active', 1)->get()->toArray();

            $tag = '';
            if (!empty($list)) {
                foreach ($list as $listval) {
                    $tag .= '<li value="' . $listval['id'] . '">' . $listval['name'] . '</li>';
                }
            } else {
                $tag = "<li> <em> Not found ... </em> </li>";
            }

            $this->response['status'] = 1;
            $this->response['msg']    = 'get Details';
            $this->response['html']    = $tag;
        } else {
            $this->response['status'] = 0;
            $this->response['msg']    = 'Something went wrong';
        }
        echo json_encode($this->response);
    }

    function post_review(Request $request)
    {
        Config::set('global.active_tab', 'post_review');

        $mainUrl = url('admin/posts/post-review');
        $url = [];

        $postList = PostReview::orderBy('id', 'desc');
        
        $response['posts_id'] = $posts_id = $request->posts_id ?? "";
        $response['name'] = $name = $request->name ?? "";
        $response['email'] = $email = $request->email ?? "";
        if ($posts_id) {
            $postList->where('posts_id', $posts_id);
            $url[] = 'posts_id=' . $posts_id;
        }

        if ($name) {
            $postList->where('name', 'like', '%' . $name . '%');
            $url[] = 'name=' . $name;
        }

        if ($email) {
            $postList->where('email', 'like', '%' . $email . '%');
            $url[] = 'email=' . $email;
        }

        $response['page'] = $page = $request->page ?? 1;
        $response['per_page'] = $perPage = $request->per_page ?? 50;

        $response['url'] = $mainUrl . '?' . implode('&', $url);
        $response['num_rows'] = $postList->count();
        $response['tag_list'] = $postList->limit($perPage)->offset(($page - 1) * $perPage)->get();

        $response['postList'] = Post::orderBy('id','desc')->get();

        return view('admin.post.review_list', $response);
    }
    
    function review_delete($enc_id="")
    {
        $id = base64_decode($enc_id);
        if ($id) {
            $category = PostReview::find($id);
            $category->delete();

            $this->response['status'] = 1;
            $this->response['msg'] = "Review deleted!";
        } else {
            $this->response['error'] = "Something went wrong!";
        }

        echo json_encode($this->response);
    }
}
