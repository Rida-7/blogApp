<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comment;
use App\Jobs\SendCommentNotification;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $request->validate([
            'body' => 'required|string',
        ]);

        $comment = $post->comments()->create([
            'body' => $request->body,
            'user_id' => auth()->id(),
        ]);

        SendCommentNotification::dispatch($comment);

        return back()->with('success', 'Comment Added Successfully!!');
    }

    public function reply(Request $request, Comment $comment)
    {
        $request->validate([
            'body' => 'required|string',
        ]);

        $reply = Comment::create([
            'body' => $request->body,
            'user_id' => auth()->id(),
            'post_id' => $comment->post_id,
            'parent_id' => $comment->id,
        ]);

        SendCommentNotification::dispatch($reply);

        return back()->with('success', 'Reply added Successfully!!');
    }

    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== auth()-id())
        {
            abort(403, 'Unauthorized action!');
        }

        $comment->delete();
        return back()->with('success', 'Comment Deleted Successfully!!!');
    }
}
