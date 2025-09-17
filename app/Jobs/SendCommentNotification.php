<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Comment;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\CommentNotificationMail;


class SendCommentNotification implements ShouldQueue
{
    use Queueable;

    public Comment $comment;

    /**
     * Create a new job instance.
     */
    public function __construct(Comment $comment)
    {
        $this->comment = $comment;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $postOwner = $this->comment->post->user;

        if ($postOwner->id !== $this->comment->user->id) {
            Mail::to($postOwner->email)->send(new CommentNotificationMail($this->comment));
        }
    }
}
