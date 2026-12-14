<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AuthorController extends Controller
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
        Config::set('global.active_tab', 'author_list');
    }

    function list(Request $request)
    {
        $mainUrl = url('admin/author');
        $url = [];

        $authorList = Author::orderBy('id', 'desc');

        $response['name'] = $authorName = $request->name ?? "";
        if ($authorName) {
            $authorList->where('name', 'like', '%' . $authorName . '%');
            $url[] = 'name=' . $authorName;
        }

        $response['page'] = $page = $request->page ?? 1;
        $response['per_page'] = $perPage = $request->per_page ?? 50;


        $response['url'] = $mainUrl . '?' . implode('&', $url);
        $response['num_rows'] = $authorList->count();
        $response['author_list'] = $authorList->limit($perPage)->offset(($page - 1) * $perPage)->get();

        return view('admin.author.list', $response);
    }

    function form(Request $request)
    {
        $id = base64_decode($request->id) ?? null;

        $authorList = new Author();
        $response['edit'] = $authorList->find($id);

        return view('admin.author.form', $response);
    }

    function save(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'name' => 'required',
            'is_active' => 'required',
        ]);

        if (!$validation->fails()) {
            $user = new Author();
            if ($request->id) $user = Author::find($request->id);
            $user->name = $request->name;
            $user->description = $request->description;
            $user->slug = createSlug($request->id, $request->name, 'authors');
            $user->facebook_url = $request->facebook_url;
            $user->twitter_url = $request->twitter_url;
            $user->linkedin_url = $request->linkedin_url;
            $user->instagram_url = $request->instagram_url;
            $user->youtube_url = $request->youtube_url;
            $user->is_active = $request->is_active;
            $user->image_alt_text = $request->image_alt_text;
            $user->image = $request->image;
            $user->save();
            if ($user->image) {
                if (Storage::exists('uploads/temp/' . $user->image)) {
                    Storage::move('uploads/temp/' . $user->image, 'uploads/author/' . $user->image);
                }
            }
            $this->response['status'] = 1;
            $this->response['msg'] = "Author saved";
            if (isset($request->reload) && ($request->reload == 'no')) {
                $this->response['data']['row'] = $user;
            } else {
                $this->response['redirect_url'] = url("admin/author");
            }
        } else {
            $this->response['error_array'] = formatErrors($validation->errors()->toArray());
        }

        echo json_encode($this->response);
    }
}
