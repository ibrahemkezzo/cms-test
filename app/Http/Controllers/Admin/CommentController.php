<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Services\CommentService;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __construct(protected CommentService $commentService)
    {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Comment::class);

        $comments = $this->commentService->getPaginatedForDashboard($request);

        $articles = \App\Models\Article::orderBy('title')->pluck('title', 'id');

        return view('admin.comments.index', compact('comments', 'articles'));
    }
    // New: Show single comment details
    public function show(Comment $comment)
    {
        $this->authorize('view', $comment);

        // Load article with necessary relations for display
        $comment->load('article');

        return view('admin.comments.show', compact('comment'));
    }

    public function approve(Comment $comment)
    {
        $this->authorize('approve', $comment);

        $this->commentService->approve($comment);

        return back()->with('message', [
            'type'    => 'success',
            'content' => __('Comment approved successfully.'),
        ]);
    }

    public function reject(Comment $comment)
    {
        $this->authorize('reject', $comment);

        $this->commentService->reject($comment);

        return back()->with('message', [
            'type'    => 'success',
            'content' => __('Comment rejected.'),
        ]);
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $this->commentService->delete($comment);

        return back()->with('message', [
            'type'    => 'success',
            'content' => __('Comment deleted successfully.'),
        ]);
    }
}
