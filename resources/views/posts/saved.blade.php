@extends('layout.app')

@section('content')
    <h2>Hi, {{ auth()->user()->name }}</h2>
    <h2>My Saved Posts</h2>

    @forelse ($savedPosts as $post)
        <div class="post-card">
            <h3>{{ $post->title }}</h3>
            <p>{{ Str::limit($post->body, 100) }}</p>
            <small>
                By {{ $post->user->name }}
                | {{ $post->created_at->format('d M Y, h:i A') }}
            </small>

            <div class="actions">
                <a href="{{ route('posts.show', $post->id) }}" class="btn-action view">
                    <i class="fas fa-eye"></i> View
                </a>

                <form action="{{ route('posts.toggleSave', $post->id) }}" method="POST" class="inline-form">
                    @csrf
                    <button type="submit" class="btn-action save">
                        <i class="fas fa-bookmark"></i> Remove Bookmark
                    </button>
                </form>
            </div>
        </div>
    @empty
        <p class="no-posts">No bookmarked posts found.</p>
    @endforelse

    {{ $savedPosts->links() }}
@endsection
