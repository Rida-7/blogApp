@extends('layout.app')

@section('content')

    <a href="{{ route('posts.index') }}" class="btn-back">Back to All Posts</a>
    <div class="post-details">
        <h2>{{ $post->title }}</h2>
        <p>{{ $post->body }}</p>
        <small>
            By {{ $post->user->name }}
            @if ($post->user->id == auth()->id())
                (Me)
            @endif
            | {{ $post->created_at->format('d M Y, h:i A') }}
        </small>
    </div>

    <h3>Comments</h3>

    <form action="{{ route('comments.store', $post->id) }}" method="POST">
        @csrf
        <textarea name="body" rows="3" placeholder="Write your comment..." required></textarea>
        <button type="submit">
            <i class="fa-solid fa-comment"></i> Add Comment
        </button>
    </form>

    @forelse($post->comments as $comment)
        <div class="comment">
            <p>
                <b>
                    {{ $comment->user->name }}
                    @if ($comment->user->id == auth()->id())
                        (Me)
                    @endif
                </b>: 
                {{ $comment->body }}
            </p>
            <small>{{ $comment->created_at->format('d M Y, h:i A') }}</small>

            {{-- Like Comment --}}
            <form action="{{ route('comments.like', $comment->id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="like-btn">
                    <i class="fa-solid fa-thumbs-up"></i> ({{ $comment->likes->count() }})
                </button>
            </form>

            <form action="{{ route('comments.reply', $comment->id) }}" method="POST">
                @csrf
                <input type="text" name="body" placeholder="Reply..." required>
                <button type="submit" class="reply-btn">
                    <i class="fa-solid fa-reply"></i> Reply
                </button>
            </form>

            @if ($comment->replies->count() > 0)
                <div class="replies">
                    @foreach($comment->replies as $reply)
                        <p>
                            <b>
                                {{ $reply->user->name }}
                                @if ($reply->user->id == auth()->id())
                                    (Me)
                                @endif
                            </b>: 
                            {{ $reply->body }}
                        </p>
                        <small>{{ $reply->created_at->format('d M Y, h:i A') }}</small>

                        {{-- Like Reply --}}
                        <form action="{{ route('comments.like', $reply->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="like-btn">
                                <i class="fa-solid fa-thumbs-up"></i> ({{ $reply->likes->count() }})
                            </button>
                        </form>
                    @endforeach
                </div>
            @endif
        </div>
    @empty
        <p style="color: gray;">No comments yet. Be the first to comment!</p>
    @endforelse
@endsection
