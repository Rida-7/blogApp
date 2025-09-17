@extends('layout.app')

@section('content')
    <div class="form-container">
        <h2>Create New Blog Post</h2>

        <form action="{{ route('posts.store') }}" method="POST" class="blog-form">
            @csrf

            <div class="form-group">
                <label for="title">Title: *</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" required>
            </div>

            <div class="form-group">
                <label for="body">Body: *</label>
                <textarea name="body" id="body" rows="6" required>{{ old('body') }}</textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Post</button>
                <a href="{{ route('posts.index') }}" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
@endsection
