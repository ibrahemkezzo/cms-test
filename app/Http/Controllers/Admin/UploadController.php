<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Interfaces\UploadInterface;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    protected $upload;

    public function __construct(UploadInterface $upload)
    {
        $this->upload = $upload;
    }

    public function image(Request $request)
    {
        $request->validate(['file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048']);

        $file = $request->file('file');
        $url = $this->upload->upload($file, 'articles/content', 'public');

        return response()->json(['location' => $url]);
    }
}
