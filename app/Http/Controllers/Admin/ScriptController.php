<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Script;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Validator;

class ScriptController extends Controller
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
        Config::set('global.active_tab', 'script_list');
    }

    function list(Request $request)
    {
        $mainUrl = url('admin/script');
        $url = [];

        $scriptList = Script::orderBy('id', 'asc');

        $response['title'] = $title = $request->title ?? "";
        if ($title) {
            $scriptList->where('title', 'like', '%' . $title . '%');
            $url[] = 'title=' . $title;
        }

        $response['page'] = $page = $request->page ?? 1;
        $response['per_page'] = $perPage = $request->per_page ?? 50;


        $response['url'] = $mainUrl . '?' . implode('&', $url);
        $response['num_rows'] = $scriptList->count();
        $response['script_list'] = $scriptList->limit($perPage)->offset(($page - 1) * $perPage)->get();

        return view('admin.script.list', $response);
    }

    function form(Request $request)
    {
        $id = base64_decode($request->id) ?? null;

        $scriptList = new Script();
        $response['edit'] = $scriptList->find($id);

        return view('admin.script.form', $response);
    }

    function save(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'script_type' => 'required',
            'title' => 'required',
            'content' => 'required',
            'is_active' => 'required',
        ]);

        if (!$validation->fails()) {
            $user = new Script();
            if ($request->id) $user = Script::find($request->id);
            $user->script_type = $request->script_type;
            $user->title = $request->title;
            $user->content = $request->content;
            $user->is_active = $request->is_active;
            $user->save();
            $this->response['status'] = 1;
            $this->response['msg'] = "Script saved";
            $this->response['redirect_url'] = url("admin/script");
        } else {
            $this->response['error_array'] = formatErrors($validation->errors()->toArray());
        }

        echo json_encode($this->response);
    }
}
