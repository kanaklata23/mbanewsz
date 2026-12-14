<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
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
        Config::set('global.active_tab', 'profile');
    }

    function index()
    {
        $data = [];
        $data['details'] = User::find(1);
        return view('admin/profile', $data);
    }

    function security()
    {
        return view('admin.security');
    }

    function save_profile(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email:rfc,dns',
            'phone' => 'required',
        ]);
        if (!$validation->fails()) {
            $user = new User();
            if ($request->id) $user = User::find($request->id);

            $user->first_name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->save();

            $this->response['status'] = 1;
            $this->response['msg'] = "Profile updated";
            $this->response['redirect_url'] = url("admin/profile");
        } else {
            $this->response['error_array'] = formatErrors($validation->errors()->toArray());
        }

        echo json_encode($this->response);
    }

    function save_change_password(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'current_password' => 'required',
            'password_confirmation' => 'required|min:6',
            'password' => 'required|confirmed|min:6',
        ]);

        if (!$validation->fails()) {
            $user = new User();
            $user = User::find(1);
            $chk = $user->where('id', 1)->where('p', $request->current_password)->count();
            if ($chk == 1) {

                $user->password = md5($request->password);
                $user->p = $request->password;
                $user->save();

                $this->response['status'] = 1;
                $this->response['msg'] = "Password changed";
                $this->response['redirect_url'] = url("admin/security");
            }else{
                $this->response['error'] = 'Current Password is Invalid';
            }
        } else {
            $this->response['error_array'] = formatErrors($validation->errors()->toArray());
        }

        echo json_encode($this->response);
    }
}
