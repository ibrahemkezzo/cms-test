<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Comment;
use App\Services\CommentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
public function __construct(protected CommentService $commentService)
    {
    }

    public function store(Request $request, Article $article)
    {
        
        $result = $this->commentService->store($request, $article);

        if (!$result['success']) {
            return back()->withErrors($result['errors'])->withInput();
        }

        return back()->with('success', $result['message']);
    }
}
