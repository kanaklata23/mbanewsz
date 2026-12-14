<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactDetail;
use App\Models\ContactEnquiry;
use App\Models\JoinUsRegistration;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class Cms extends Controller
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

    function contact_enquiry(Request $request)
    {
        Config::set('global.active_tab', 'contact_enquiry');

        $mainUrl = url('admin/cms/contact-enquiries');
        $url = [];

        $enquiryList = ContactEnquiry::orderBy('id', 'desc');
        $response['name'] = $name = $request->name ?? "";
        $response['email'] = $email = $request->email ?? "";
        $response['phone'] = $phone = $request->phone ?? "";
        if ($name) {
            $enquiryList->where('name', 'like', '%' . $name . '%');
            $url[] = 'name=' . $name;
        }
        if ($email) {
            $enquiryList->where('email', 'like', '%' . $email . '%');
            $url[] = 'email=' . $email;
        }
        if ($phone) {
            $enquiryList->where('phone', 'like', '%' . $phone . '%');
            $url[] = 'phone=' . $phone;
        }

        $response['page'] = $page = $request->page ?? 1;
        $response['per_page'] = $perPage = $request->per_page ?? 50;


        $response['url'] = $mainUrl . '?' . implode('&', $url);
        $response['num_rows'] = $enquiryList->count();
        $response['enquiry_list'] = $enquiryList->limit($perPage)->offset(($page - 1) * $perPage)->get();

        return view('admin.cms.enquiry_list', $response);
    }

    public function join_us_registrations(Request $request)
    {
        Config::set('global.active_tab', 'join_us_registration');

        $mainUrl = url('admin/cms/join-us-registrations');
        $url = [];

        $registrationList = JoinUsRegistration::orderBy('id', 'desc');
        $response['name'] = $name = $request->name ?? '';
        $response['email'] = $email = $request->email ?? '';
        $response['phone'] = $phone = $request->phone ?? '';
        if ($name) {
            $registrationList->where('full_name', 'like', '%' . $name . '%');
            $url[] = 'name=' . $name;
        }
        if ($email) {
            $registrationList->where('email', 'like', '%' . $email . '%');
            $url[] = 'email=' . $email;
        }
        if ($phone) {
            $registrationList->where('phone', 'like', '%' . $phone . '%');
            $url[] = 'phone=' . $phone;
        }

        $response['page'] = $page = $request->page ?? 1;
        $response['per_page'] = $perPage = $request->per_page ?? 50;

        $response['url'] = $mainUrl . ($url ? '?' . implode('&', $url) : '');
        $response['num_rows'] = $registrationList->count();
        $response['registration_list'] = $registrationList->limit($perPage)->offset(($page - 1) * $perPage)->get();

        return view('admin.cms.join_us_registration_list', $response);
    }

    function social_media()
    {
        Config::set('global.active_tab', 'social_media');
        $list = new ContactDetail();
        $response['edit'] = $list->find(1);

        return view('admin.cms.social_media_form', $response);
    }

    function save_social_media(Request $request)
    {
        $social = new ContactDetail();
        if ($request->id) $social = ContactDetail::find($request->id);
        $social->facebook_link = $request->facebook_link;
        $social->twitter_link = $request->twitter_link;
        $social->youtube_link = $request->youtube_link;
        $social->instagram_link = $request->instagram_link;
        $social->linkedin_link = $request->linkedin_link;
        $social->pinterest_link = $request->pinterest_link;
        $social->save();
        $this->response['status'] = 1;
        $this->response['msg'] = "social media saved";
        echo json_encode($this->response);
    }

    function contact_details()
    {
        Config::set('global.active_tab', 'contact_details');
        $list = new ContactDetail();
        $response['edit'] = $list->find(1);

        return view('admin.cms.contact_details_form', $response);
    }

    function save_contact_details(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'email' => 'required',
            'phone' => 'required',
        ]);

        if (!$validation->fails()) {
            $social = new ContactDetail();
            if ($request->id) $social = ContactDetail::find($request->id);

            $social->email = $request->email;
            $social->phone = $request->phone;
            $social->address = $request->address;
            $social->map_link = $request->map_link;
            $social->seo_title = $request->seo_title;
            $social->seo_description = $request->seo_description;
            $social->seo_keywords = $request->seo_keywords;
            $social->save();

            $this->response['status'] = 1;
            $this->response['msg'] = "contact details saved";
        } else {
            $this->response['error_array'] = formatErrors($validation->errors()->toArray());
        }
        echo json_encode($this->response);
    }

    function about_us()
    {
        Config::set('global.active_tab', 'about_us');
        $list = new Page();
        $response['edit'] = $list->find(1);

        return view('admin.cms.about_us_form', $response);
    }

    function save_about_us(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required',
        ]);

        if (!$validation->fails()) {
            $data = new Page();
            if ($request->id) $data = Page::find($request->id);

            $data->title = $request->title;
            $data->image = $request->image;
            $data->description = $request->description;
            $data->seo_title = $request->seo_title;
            $data->seo_description = $request->seo_description;
            $data->seo_keywords = $request->seo_keywords;

            $data->save();
            if ($data->image) {
                if (Storage::exists('uploads/temp/' . $data->image)) {
                    Storage::move('uploads/temp/' . $data->image, 'uploads/about/' . $data->image);
                }
            }

            $this->response['status'] = 1;
            $this->response['msg'] = "about us saved";
        } else {
            $this->response['error_array'] = formatErrors($validation->errors()->toArray());
        }
        echo json_encode($this->response);
    }

    function pages(Request $request)
    {
        Config::set('global.active_tab', 'pages');

        $pageList = Page::orderBy('id', 'asc')->where('id', '!=', 1);

        $response['page_list'] = $pageList->get()->toArray();

        return view('admin.cms.page_list', $response);
    }
    function pages_form(Request $request)
    {
        Config::set('global.active_tab', 'pages');
        $id = base64_decode($request->id) ?? null;

        $list = new Page();
        $response['edit'] = $list->find($id);
        return view('admin.cms.page_form', $response);
    }


    

    function save_pages_us(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'title' => 'required'
        ]);

        if (!$validation->fails()) {
            $data = new Page();
            if ($request->id) $data = Page::find($request->id);

            $data->title = $request->title;
            $data->description = $request->description;
            $data->seo_title = $request->seo_title;
            $data->seo_description = $request->seo_description;
            $data->seo_keywords = $request->seo_keywords;
            $data->schema_type = $request->schema_type ?: null;

            $schemaJson = trim((string) ($request->schema_json ?? ''));
            if ($schemaJson !== '') {
                $decoded = json_decode($schemaJson, true);
                if (!is_array($decoded)) {
                    $this->response['error_array'] = ['schema_json' => ['Schema JSON must be valid JSON.']];
                    echo json_encode($this->response);

                    return;
                }
            }
            $data->schema_json = $schemaJson !== '' ? $schemaJson : null;

            $data->save();
            
            $this->response['status'] = 1;
            $this->response['msg'] = "page details saved";
        } else {
            $this->response['error_array'] = formatErrors($validation->errors()->toArray());
        }
        echo json_encode($this->response);
    }
}
