<?php

// app/Services/CommentService.php
namespace App\Services;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CommentService
{
    /**
     * Store a new comment (public submission - pending by default)
     */
    public function store(Request $request, Article $article): array
    {
        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'content' => 'required|string|min:10',
            // 'g-recaptcha-response' => 'required|captcha', // Uncomment if reCAPTCHA enabled
        ]);

        if ($validator->fails()) {
            return ['success' => false, 'errors' => $validator->errors()];
        }

        Comment::create([
            'article_id'  => $article->id,
            'user_id'     => Auth::user()->id, // Nullable for guests
            'name'        => $request->name,
            'email'       => $request->email,
            'content'     => $request->content,
            'is_approved' => false, // Always pending
        ]);

        return ['success' => true, 'message' => __('Your comment has been submitted and is awaiting approval.')];
    }

    /**
     * Get paginated comments for dashboard (with filters)
     */
    public function getPaginatedForDashboard(Request $request): LengthAwarePaginator
    {
        $query = Comment::with(['article', 'user'])->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('is_approved', $request->status === 'approved');
        }

        if ($request->filled('article_id')) {
            $query->where('article_id', $request->article_id);
        }

        return $query->paginate($request->get('per_page', 25));
    }

    /**
     * Approve a comment
     */
    public function approve(Comment $comment): void
    {
        $comment->update(['is_approved' => true]);
    }

    /**
     * Reject a comment
     */
    public function reject(Comment $comment): void
    {
        $comment->update(['is_approved' => false]);
    }

    /**
     * Delete a comment
     */
    public function delete(Comment $comment): void
    {
        $comment->delete();
    }
}
