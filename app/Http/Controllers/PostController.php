<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('user');

        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%$request->search%')
                ->orWhere('body', 'like', '%$request->search%');
        }

        if ($request->filter == 'latest') {
            $query->recent();
        } elseif ($request->filter == 'oldest') {
            $query->oldestFirst();
        } elseif ($request->filter == 'mine' && auth()->check()) {
            $query->byUser(auth()->id());
        }

        $posts = $query->paginate(5)->appends($request->query());

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required',
        ]);

        Post::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'body' => $request->body,
        ]);

        return redirect()->route('posts.index')->with('success', 'Post Created Successfully!!!');
    }

    public function show(Post $post)
    {
        $post->load(['comments.user', 'comments.replies.user', 'comments.likes']);
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|max:255|string',
            'body' => 'required',
        ]);

        $post->update($request->only('title', 'body'));

        return redirect()->route('posts.index')->with('success', 'Post Updated Successfully!!');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return back()->with('success', 'Post Deleted Successfully!!');
    }

    public function ToggleSave(Post $post)
    {
        $user = auth()->user();
        if ($user->savedPosts()->where('post_id', $post->id)->exists()) {
            $user->savedPosts()->detach($post->id);
            $message = 'Post removed from saved list!';
        } else {
            $user->savedPosts()->attach($post->id);
            $message = 'Post saved successfully!';
        }

        return redirect()->back()->with('success', $message);
    }

    public function savedPosts()
    {
        $savedPosts = auth()->user()->savedPosts()->with('user')->paginate(5);
        return view('posts.saved', compact('savedPosts'));
    }
}
