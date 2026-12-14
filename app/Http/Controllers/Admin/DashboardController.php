<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use App\Models\Post;
use App\Models\PostsView;
use App\Models\PostsShare;
use App\Models\PostReview;

class DashboardController extends Controller
{
    function __construct()
    {
        Config::set('global.active_tab', 'dashboard');
    }

    function index()
    {
        $response = [];
        
        $postList = Post::with(['reviewMapping'])->withCount('reviewMapping')->orderBy('id', 'desc');
        $response['totalViews'] = PostsView::get()->count();
        $response['totalComments'] = PostReview::get()->count();
        $response['totalShares'] = PostsShare::get()->count();
        $response['totalPost'] = $postList->count();
        $response['postList'] = $postList->limit(10)->get()->toArray();
        // dd($response['postList']);
        return view('admin.dashboard',$response);
    }

    function logout()
    {
        session()->forget('admin');
        return redirect('admin/login');
    }
}
