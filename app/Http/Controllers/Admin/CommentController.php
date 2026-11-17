<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Product;

class CommentController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:show-comments')->only('index');
        $this->middleware('can:approve-comment')->only('approve');
        $this->middleware('can:delete-comment')->only('destroy');
    }

    /**
     * List of all comments: filter by status (all / pending / published) and search.
     */
    public function index()
    {
        $status = request('status');
        $keyword = trim((string) request('comment_search'));

        $query = Comment::query()->with(['user:id,name,email', 'commentable']);

        if ($status === 'pending') {
            $query->where('approved', 0);
        } elseif ($status === 'published') {
            $query->where('approved', 1);
        } else {
            $status = 'all';
        }

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'LIKE', "%{$keyword}%")
                    ->orWhere('comment', 'LIKE', "%{$keyword}%")
                    ->orWhereHas('user', function ($user) use ($keyword) {
                        // users have one "name" column (first and last name are accessors)
                        $user->where('name', 'LIKE', "%{$keyword}%")
                            ->orWhere('email', 'LIKE', "%{$keyword}%");
                    })
                    ->orWhereHasMorph('commentable', [Product::class], function ($product) use ($keyword) {
                        $product->where('title', 'LIKE', "%{$keyword}%");
                    });
            });
        }

        $comments = $query->latest()->paginate(15)->withQueryString();

        $counts = [
            'all' => Comment::query()->count(),
            'pending' => Comment::query()->where('approved', 0)->count(),
            'published' => Comment::query()->where('approved', 1)->count(),
        ];

        return view('admin.comment.index', compact('comments', 'counts', 'status'));
    }

    /**
     * Publish a pending comment, or take a published one back to "pending".
     */
    public function approve(Comment $comment)
    {
        $comment->approved = $comment->approved ? 0 : 1;
        $comment->save();

        alert()->success('حله!', $comment->approved ? 'نظر منتشر شد.' : 'نظر از حالت انتشار خارج شد.');
        return back();
    }

    public function destroy(Comment $comment)
    {
        $comment->usersReaction()->detach();
        $comment->delete();

        alert()->success('حله!', 'نظر حذف شد.');
        return back();
    }
}
