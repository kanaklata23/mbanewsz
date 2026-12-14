<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Magazine;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class MagazineController extends Controller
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
        Config::set('global.active_tab', 'magazine_list');
    }

    function list(Request $request)
    {
        $mainUrl = url('admin/magazine');
        $url = [];

        $magazineList = Magazine::orderBy('magazine_date', 'desc');

        $response['title'] = $title = $request->title ?? "";
        if ($title) {
            $magazineList->where('title', 'like', '%' . $title . '%');
            $url[] = 'title=' . $title;
        }

        $response['page'] = $page = $request->page ?? 1;
        $response['per_page'] = $perPage = $request->per_page ?? 50;

        $response['url'] = $mainUrl . '?' . implode('&', $url);
        $response['num_rows'] = $magazineList->count();
        $response['magazine_list'] = $magazineList->limit($perPage)->offset(($page - 1) * $perPage)->get();

        return view('admin.magazine.list', $response);
    }

    function form(Request $request)
    {
        $id = $request->id ? base64_decode($request->id) : null;

        $magazine = new Magazine();
        $response['edit'] = $id ? $magazine->find($id) : null;

        return view('admin.magazine.form', $response);
    }

    function save(Request $request)
    {
        $rules = [
            'title' => 'required',
            'magazine_date' => 'required',
            'is_active' => 'required',
        ];

        if (!$request->id) {
            $rules['pdf_file'] = 'required';
        }

        $validation = Validator::make($request->all(), $rules);

        if (!$validation->fails()) {
            $magazine = new Magazine();
            if ($request->id) {
                $magazine = Magazine::find($request->id);
                if (!$magazine) {
                    $this->response['error'] = 'Magazine not found';
                    echo json_encode($this->response);
                    return;
                }
            }

            $pdfFile = $request->pdf_file ?: $magazine->pdf_file;
            if (!$pdfFile) {
                $this->response['error_array'] = formatErrors(['pdf_file' => ['PDF attachment is required']]);
                echo json_encode($this->response);
                return;
            }

            if (!$this->isValidPdfFile($pdfFile, (bool) $request->id && $magazine->pdf_file === $pdfFile)) {
                $this->response['error_array'] = formatErrors(['pdf_file' => ['Please upload a valid PDF file']]);
                echo json_encode($this->response);
                return;
            }

            try {
                $parsedDate = Carbon::createFromFormat('d-m-Y', $request->magazine_date);
            } catch (\Exception $e) {
                $parsedDate = Carbon::parse($request->magazine_date);
            }

            $magazine->title = $request->title;
            $magazine->magazine_date = $parsedDate->format('Y-m-d');
            $magazine->pdf_file = $pdfFile;
            $magazine->is_active = $request->is_active;
            $magazine->save();

            if ($pdfFile && Storage::exists('uploads/temp/' . $pdfFile)) {
                Storage::move('uploads/temp/' . $pdfFile, 'uploads/magazine/' . $pdfFile);
            }

            $this->response['status'] = 1;
            $this->response['msg'] = "Magazine saved";
            $this->response['redirect_url'] = url("admin/magazine");
        } else {
            $this->response['error_array'] = formatErrors($validation->errors()->toArray());
        }

        echo json_encode($this->response);
    }

    function delete($enc_id = '')
    {
        $id = base64_decode($enc_id);
        if ($id) {
            $magazine = Magazine::find($id);
            if (!$magazine) {
                $this->response['error'] = 'Magazine not found';
                echo json_encode($this->response);
                return;
            }

            $magazine->delete();

            $this->response['status'] = 1;
            $this->response['msg'] = 'Magazine deleted';
        } else {
            $this->response['error'] = 'Something went wrong!';
        }

        echo json_encode($this->response);
    }

    private function isValidPdfFile(string $filename, bool $isExistingFile): bool
    {
        $basename = basename($filename);
        if (!preg_match('/\.pdf$/i', $basename)) {
            return false;
        }

        if ($isExistingFile && Storage::exists('uploads/magazine/' . $basename)) {
            return true;
        }

        if (Storage::exists('uploads/temp/' . $basename)) {
            $path = Storage::path('uploads/temp/' . $basename);
            $mime = mime_content_type($path);

            return $mime === 'application/pdf' || $mime === 'application/x-pdf';
        }

        return false;
    }
}
