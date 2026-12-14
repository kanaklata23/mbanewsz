<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CommonController extends Controller
{
    public $response = [
        'status' => 0,
        'msg' => "",
        'error' => "",
        'data' => [],
    ];

    function upload_files(Request $request)
    {
        $data = [];
        $files = $request->file('files');

        if ($files) {
            foreach ($files as $file) {
                if (!$file->isValid()) {
                    $this->response['error'] = $file->getErrorMessage()
                        . ' Increase upload_max_filesize and post_max_size in WAMP PHP settings if needed.';

                    return response()->json($this->response);
                }
                $path = $file->store('uploads/temp', 'uploads');
                $data[] = [
                    'fileName' => basename($path),
                    'filePath' => upload_asset($path),
                ];
            }

            $this->response['status'] = 1;
            $this->response['data'] = $data;
        } else {
            $this->response['error'] = 'No file was received by the server. '
                . 'Magazine PDFs are often larger than the default 2 MB PHP limit — '
                . 'in WAMP, raise upload_max_filesize and post_max_size (e.g. 64M) and restart Apache.';
        }

        return response()->json($this->response);
    }

    function upload_ckeditor_image(Request $request)
    {
        $request->validate([
            'upload' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        ]);

        $file = $request->file('upload');
        $name = Str::random(40) . '.' . $file->extension();
        Storage::disk('uploads')->putFileAs('uploads/ckeditor', $file, $name);

        $relativePath = 'uploads/ckeditor/' . $name;

        return response()->json([
            'uploaded' => 1,
            'fileName' => $name,
            'url' => upload_asset($relativePath),
        ]);
    }

    public function serve_upload(string $path)
    {
        $path = ltrim(str_replace(['..', '\\'], ['', '/'], $path), '/');
        $fullPath = uploads_disk_root() . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);

        if (!is_file($fullPath)) {
            abort(404);
        }

        return response()->file($fullPath, [
            'Content-Type' => mime_content_type($fullPath) ?: 'application/octet-stream',
        ]);
    }
}
