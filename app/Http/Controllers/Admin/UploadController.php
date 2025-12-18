<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Interfaces\UploadInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    protected $upload;

    public function __construct(UploadInterface $upload)
    {
        $this->upload = $upload;
    }

    /**
     * Handle image upload for CKEditor 5 (content images)
     */
    public function image(Request $request,)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        try {
            $file = $request->file('file');
            $url = $this->upload->upload($file, 'articles/content', 'public');

            return response()->json([
                'uploaded' => true,
                'url' => $url,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'uploaded' => false,
                'error' => [
                    'message' => $e->getMessage() ?: 'Failed to upload image.',
                ],
            ], 400);
        }
    }

    /**
     * Delete single image (used by delete button in editor)
     */
    public function deleteSingle(Request $request)
    {
        $request->validate([
            'url' => 'required|url',
        ]);

        $url = $request->input('url');

        try {
            $this->upload->deleteIfExists($url);
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Delete unused images on save (backup method)
     */
    public function deleteUnused(Request $request)
    {
        $request->validate([
            'urls' => 'required|array',
            'urls.*' => 'url',
        ]);

        foreach ($request->urls as $url) {
            $this->upload->deleteIfExists($url);
        }

        return response()->json(['success' => true]);
    }
}
