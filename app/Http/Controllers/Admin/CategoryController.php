<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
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
        Config::set('global.active_tab', 'category');
    }

    function list(Request $request)
    {
        $mainUrl = url('admin/categories');
        $url = [];

        $categories = Category::orderBy('id', 'desc');

        $response['category_name'] = $categoryName = $request->category_name ?? "";
        $response['status'] = $status = $request->status ?? "";

        if ($categoryName) {
            $categories->where('category_name', 'like', '%' . $categoryName . '%');
            $url[] = 'category_name=' . $categoryName;
        }

        if ($status != '') {
            $categories->where('status', $status);
            $url[] = 'status=' . $status;
        }

        $response['page'] = $page = $request->page ?? 1;
        $response['per_page'] = $perPage = $request->per_page ?? 50;
        $response['url'] = $mainUrl . '?' . implode('&', $url);
        $response['num_rows'] = $categories->count();
        $categoriesList = $categories->where('parent_id', 0)->limit($perPage)->offset(($page - 1) * $perPage)->get();
        $response['categories'] = $this->buildCategoryTree($categoriesList);

        return view('admin.category.list', $response);
    }

    function form(Request $request)
    {
        $id = base64_decode($request->id) ?? null;

        $response['category_list'] = $this->categoryListTree($id);

        $response['edit'] = Category::find($id);

        return view('admin.category.form', $response);
    }

    function save(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'category_name' => 'required',
            // 'images' => 'required',
        ]);

        if (!$validation->fails()) {
            $category = new Category();
            if ($request->id) $category = Category::find($request->id);

            $category->category_name = $request->category_name;
            $category->slug = createSlug($request->id, $request->category_name, 'categories');
            $category->status = $request->status;
            $category->description = $request->description;
            $category->images = json_encode($request->images ?? []);
            if (!empty($request->images)) {
                foreach ($request->images as $image) {
                    if (isset($image['is_primary']) && $image['is_primary'] == 1) $category->image = json_encode($image);
                }
            }

            $category->seo_title = $request->seo_title;
            $category->seo_description = $request->seo_description;
            $category->seo_keywords = $request->seo_keywords;
            $category->parent_id = $request->parent_id ?? 0;
            $category->save();

            $category->child_id = $category->id;
            $category->save();

            if (!empty($request->images)) {
                $images = $request->images;
                if (count($images) > 0) {
                    foreach ($images as $image) {
                        if ($image['file']) {
                            if (Storage::exists('uploads/temp/' . $image['file'])) {
                                Storage::move('uploads/temp/' . $image['file'], 'uploads/category/' . $image['file']);
                            }
                        }
                    }
                }
            }

            $this->response['status'] = 1;
            $this->response['msg'] = "Category saved";
            if(isset($request->reload) && ($request->reload == 'no')){

            $this->response['data']['row'] = $category;

            }else{
                $this->response['redirect_url'] = url("admin/categories");
            }
        } else {
            $this->response['error_array'] = formatErrors($validation->errors()->toArray());
        }

        echo json_encode($this->response);
    }

    // function delete(Request $request)
    // {
    //     $id = base64_decode($request->id);

    //     if ($id) {
    //         $category = Category::find($id);
    //         $category->delete();

    //         $this->response['status'] = 1;
    //         $this->response['msg'] = "Category deleted!";
    //     } else {
    //         $this->response['error'] = "Something went wrong!";
    //     }

    //     echo json_encode($this->response);
    // }

    function categoryListTree($id = '')
    {
        $categories = Category::with('children')->where('parent_id', 0)->when($id, function ($query) use ($id) {
            return $query->where('id', '!=', $id);
        })->orderBy('id', 'desc')->get();

        $categoryTree = $this->buildCategoryTree($categories);

        return $categoryTree;
    }

    protected function buildCategoryTree($categories, $parent = null)
    {
        $tree = [];

        foreach ($categories as $category) {
            $node = $category;

            if ($category->children->count() && ($parent === null || $parent == $category->parent_id)) {
                $node['children'] = $this->buildCategoryTree($category->children, $category->id);
            }

            $tree[] = $node;
        }

        return $tree;
    }
}
