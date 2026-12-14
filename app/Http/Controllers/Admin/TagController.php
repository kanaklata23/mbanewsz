<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Validator;

class TagController extends Controller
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
        Config::set('global.active_tab', 'tag_list');
    }

    function list(Request $request)
    {
        $mainUrl = url('admin/tag');
        $url = [];

        $userList = Tag::orderBy('id', 'desc');

        $response['tag_name'] = $tagName = $request->tag_name ?? "";
        if ($tagName) {
            $userList->where('tag_name', 'like', '%' . $tagName . '%');
            $url[] = 'tag_name=' . $tagName;
        }

        $response['page'] = $page = $request->page ?? 1;
        $response['per_page'] = $perPage = $request->per_page ?? 50;


        $response['url'] = $mainUrl . '?' . implode('&', $url);
        $response['num_rows'] = $userList->count();
        $response['tag_list'] = $userList->limit($perPage)->offset(($page - 1) * $perPage)->get();

        return view('admin.tag.list', $response);
    }

    function form(Request $request)
    {
        $id = base64_decode($request->id) ?? null;

        $userList = new Tag();
        $response['edit'] = $userList->find($id);

        return view('admin.tag.form', $response);
    }

    function save(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'tag_name' => 'required',
            'is_active' => 'required',
        ]);

        if (!$validation->fails()) {
            $user = new Tag();
            if ($request->id) $user = Tag::find($request->id);
            $user->tag_name = $request->tag_name;
            $user->slug = createSlug($request->id, $request->tag_name, 'tags');
            $user->is_active = $request->is_active;
            $user->save();
            $this->response['status'] = 1;
            $this->response['msg'] = "Tag saved";

            if (isset($request->reload) && ($request->reload == 'no')) {
                $this->response['data']['row'] = $user;
            } else {
                $this->response['redirect_url'] = url("admin/tag");
            }
        } else {
            $this->response['error_array'] = formatErrors($validation->errors()->toArray());
        }

        echo json_encode($this->response);
    }
}
