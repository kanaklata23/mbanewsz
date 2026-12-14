<?php

namespace App\Http\Controllers\Web;

use App\Models\Post;
use App\Models\Category;
use App\Models\CategoryPostMapping;
use App\Models\TagPostMapping;
use App\Http\Controllers\Controller;
use App\Models\ContactDetail;
use App\Models\ContactEnquiry;
use App\Models\JoinUsRegistration;
use App\Models\subscribeNewsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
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
    }

    private function sidebarData(): array
    {
        return [
            'popular_post' => Post::with(['authorMapping.authors', 'reviewMapping'])
                ->where('is_active', 1)
                ->orderByRaw('(COALESCE(views, 0) + COALESCE(new_views, 0)) DESC')
                ->limit(3)
                ->get()
                ->toArray(),
            'categories' => CategoryPostMapping::select('categories_id', DB::raw('count(*) as count'))->with(['category'])->where('is_active', 1)->groupBy('categories_id')->get()->toArray(),
            'tags' => TagPostMapping::select('tag_id', DB::raw('count(*) as count'))->with(['tags'])->where('is_active', 1)->groupBy('tag_id')->get()->toArray(),
        ];
    }

    private function renderCmsPage(string $slug, string $activeTab, string $view = 'web.pages')
    {
        Config::set('global.active_tab', $activeTab);

        $pageDetails = find_cms_page($slug);
        if (empty($pageDetails)) {
            abort(404);
        }

        apply_seo_meta($pageDetails, [
            'title' => $pageDetails->title ?: $pageDetails->page_name,
        ]);

        $slug = cms_page_slug($pageDetails->page_name);
        apply_structured_data_for_cms_page($pageDetails, url($slug));

        $response = $this->sidebarData();
        if ($view === 'web.about') {
            $response['aboutDetails'] = $pageDetails;
        } else {
            $response['pageDetails'] = $pageDetails;
        }

        return view($view, $response);
    }

    function index()
    {
        Config::set('global.active_tab', 'home');
        apply_seo_meta(find_cms_page('home'), [
            'title' => 'MBA News',
        ]);
        apply_structured_data_for_home();

        $response = [];
        $response['home_page'] = find_cms_page('home');
        $response['daily_news_subcategories'] = dailyNewsHomeSubcategories();
        $response['post'] = $post = Post::with(['authorMapping.authors', 'categoryMapping.category', 'reviewMapping'])
            ->where('is_active', 1)
            ->orderByDesc('post_date')
            ->orderByDesc('id')
            ->get();
        $response['interview_posts'] = postsForCategoryTree('interviews', 4);
        $response['blog_posts'] = postsForCategoryTree('blogs-articles', 3);

        $first_post = Post::with(['authorMapping.authors', 'categoryMapping.category'])->where('is_active', 1)->where('show_on', 1)->orderBy('id', 'desc')->first();
        if (!empty($first_post)) {
            $response['first_post'] = $first_post;
        } else {
            $response['first_post'] = (isset($post[0]) ? $post[0] : []);
        }

        $second_post = Post::with(['authorMapping.authors', 'categoryMapping.category'])->where('is_active', 1)->where('show_on', 2)->first();
        if (!empty($second_post)) {
            $response['second_post'] = $second_post;
        } else {
            $response['second_post'] = (isset($post[1]) ? $post[1] : []);
        }
        $third_post = Post::with(['authorMapping.authors', 'categoryMapping.category'])->where('is_active', 1)->where('show_on', 3)->first();
        if (!empty($third_post)) {
            $response['third_post'] = $third_post;
        } else {
            $response['third_post'] = (isset($post[2]) ? $post[2] : []);
        }
        $forth_post = Post::with(['authorMapping.authors', 'categoryMapping.category'])->where('is_active', 1)->where('show_on', 4)->first();
        if (!empty($forth_post)) {
            $response['forth_post'] = $forth_post;
        } else {
            $response['forth_post'] = (isset($post[3]) ? $post[3] : []);
        }

        $response = array_merge($response, $this->sidebarData());
        return view('web.home', $response);
    }

    function about_us()
    {
        return $this->renderCmsPage('about-us', 'about', 'web.about');
    }

    function contact_us()
    {
        Config::set('global.active_tab', 'contact');
        $response = $this->sidebarData();
        $response['contact_details'] = ContactDetail::get()->first();
        apply_seo_meta($response['contact_details'], [
            'title' => 'Contact Us',
        ]);
        apply_structured_data_for_contact_page();

        return view('web.contact', $response);
    }

    function contact_register()
    {
        Config::set('global.active_tab', 'contact_register');
        $contactDetails = ContactDetail::get()->first();
        apply_seo_meta($contactDetails, [
            'title' => 'Join Us',
        ]);

        return view('web.contact-register', [
            'contact_details' => $contactDetails,
            'register_email' => optional($contactDetails)->email ?? 'info@mbanewsz.com',
        ]);
    }

    function privacy_policy()
    {
        return $this->renderCmsPage('privacy-policy', 'privacy_policy', 'web.privacy-policy');
    }

    function terms_condition()
    {
        return $this->renderCmsPage('terms-condition', 'terms_condition', 'web.terms-condition');
    }

    function editorial_policy()
    {
        return $this->renderCmsPage('editorial-policy', 'editorial_policy', 'web.editorial-policy');
    }

    function corrections()
    {
        return $this->renderCmsPage('corrections', 'corrections', 'web.corrections');
    }

    function advertise_with_us()
    {
        return $this->renderCmsPage('advertise-with-us', 'advertise_with_us', 'web.advertise-with-us');
    }

    function subscribe_newsletter(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'email' => 'required',
        ]);

        if (!$validation->fails()) {
            $chkPost = subscribeNewsletter::where('email', $request->email)->first();
            if (empty($chkPost)) {
                $insert = new subscribeNewsletter();
                $insert->email = $request->email;
                $insert->save();

                $response['status'] = 1;
                $response['msg'] = 'Newsletter subscribed successfully.';
            } else {
                $response['status'] = 0;
                $response['error'] = 'already subscribed.';
            }
        } else {
            $response['status'] = 0;
            $response['error'] = 'email is required.';
        }

        echo json_encode($response);
    }

    function contact_form_submit(Request $request)
    {
        $response = $this->response;

        $validation = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|digits:10',
            'message' => 'required|string|max:5000',
        ]);

        if ($validation->fails()) {
            $response['status'] = 0;
            $response['error'] = 'Please correct the highlighted fields.';
            $response['error_array'] = formatErrors($validation->errors()->toArray());

            return response()->json($response);
        }

        $insert = new ContactEnquiry();
        $insert->name = $request->name;
        $insert->email = $request->email;
        $insert->phone = $request->phone;
        $insert->message = $request->message;
        $insert->save();

        $response['status'] = 1;
        $response['msg'] = 'Thank you. Your enquiry has been submitted successfully.';

        return response()->json($response);
    }

    public function contact_register_submit(Request $request)
    {
        $response = $this->response;

        $input = $request->all();
        foreach (['state', 'organisation', 'experience', 'portfolio'] as $key) {
            if (array_key_exists($key, $input) && $input[$key] === '') {
                $input[$key] = null;
            }
        }

        $validation = Validator::make($input, [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|digits:10',
            'city' => 'required|string|max:255',
            'state' => 'nullable|string|max:255',
            'organisation' => 'nullable|string|max:255',
            'experience' => 'nullable|integer|min:0|max:80',
            'portfolio' => 'nullable|url|max:500',
            'role' => 'required|string|max:100',
            'message' => 'required|string|max:5000',
            'consent' => 'required|in:yes',
        ]);

        if ($validation->fails()) {
            $response['status'] = 0;
            $response['error'] = 'Please correct the highlighted fields.';
            $response['error_array'] = formatErrors($validation->errors()->toArray());

            return response()->json($response);
        }

        $insert = new JoinUsRegistration();
        $insert->full_name = $input['full_name'];
        $insert->email = $input['email'];
        $insert->phone = $input['phone'];
        $insert->city = $input['city'];
        $insert->state = $input['state'] ?? null;
        $insert->organisation = $input['organisation'] ?? null;
        $insert->experience = isset($input['experience']) ? (int) $input['experience'] : null;
        $insert->portfolio = $input['portfolio'] ?? null;
        $insert->role = $input['role'];
        $insert->message = $input['message'];
        $insert->consent = true;
        $insert->save();

        $response['status'] = 1;
        $response['msg'] = 'Thank you. Your registration has been submitted successfully.';

        return response()->json($response);
    }
    
    function update_views(Request $request){
        $post = Post::orderBy('id', 'desc')->where('is_active', 1)->get()->toArray();
        if(!empty($post)){
            foreach($post as $val){
                $random_number = mt_rand(1, 100);
                $update = Post::find($val['id']);
                $update->new_views = ($val['new_views']+$random_number);
                $update->save();
            }
        }
        return true;
    }
}
