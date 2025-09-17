<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\CommentLike;

class CommentLikeController extends Controller
{
    public function toggle(Comment $comment)
    {
        $like = CommentLike::where('comment_id', $comment->id)
                                ->where('user_id', auth()->id())
                                ->first();

        if ($like)
        {
            $like->delete();
            return back()->with('success', 'Unliked the comment');
        }

        CommentLike::create([
            'comment_id' => $comment->id,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Liked the comment');
    }
}
