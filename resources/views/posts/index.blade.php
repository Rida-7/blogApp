@extends('layout.app')

@section('content')
    <h2>Hi, {{ auth()->user()->name }}<h2>
    <h2>All Blog Posts</h2>

    <form action="{{ route('posts.index') }}" method="GET" class="search-form">
        <input type="text" name="search" placeholder="Search posts..." value="{{ request('search') }}">
        <button type="submit"><i class="fas fa-search"></i> </button>
    </form>

    <form action="{{ route('posts.index') }}" method="GET" class="filter-form">
        <select name="filter" onchange="this.form.submit()">
            <option value="">-- Filter By --</option>
            <option value="latest" {{ request('filter') == 'latest' ? 'selected' : '' }}>Latest</option>
            <option value="oldest" {{ request('filter') == 'oldest' ? 'selected' : '' }}>Oldest</option>
            <option value="mine" {{ request('filter') == 'mine' ? 'selected' : '' }}>My Posts</option>
        </select>
        <button type="submit"><i class="fas fa-filter"></i>Apply</button>
    </form>

    @forelse ($posts as $post)
        <div class="post-card">
            <h3>{{ $post->title }}</h3>
            <p>{{ Str::limit($post->body, 100) }}</p>
            <small>
                By {{ $post->user->name }}
                @if ($post->user->id == auth()->id())
                    (Me)
                @endif
                | {{ $post->created_at->format('d M Y, h:i A') }}
            </small>

            <div class="actions">
                <a href="{{ route('posts.show', $post->id) }}" class="btn-action view">
                    <i class="fas fa-eye"></i> View
                </a>

                @if ($post->user_id === auth()->id())
                    <a href="{{ route('posts.edit', $post->id) }}" class="btn-action edit">
                        <i class="fas fa-edit"></i> Edit
                    </a>

                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-action delete" onclick="return confirm('Delete this post?')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                @endif

                 @if(auth()->check())
                    <form action="{{ route('posts.toggleSave', $post->id) }}" method="POST" class="inline-form">
                        @csrf
                        <button type="submit" class="btn-action save">
                            @if(auth()->user()->savedPosts->contains($post->id))
                                <i class="fas fa-bookmark"></i> Remove Bookmark
                            @else
                                <i class="far fa-bookmark"></i> Bookmark
                            @endif
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <p class="no-posts">No posts found.</p>
    @endforelse

    {{ $posts->links() }}
@endsection
