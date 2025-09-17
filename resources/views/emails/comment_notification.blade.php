<x-mail::message>

Hi {{ $comment->post->user->name }},

{{ $comment->user->name }} commented on your post: **"{{ $comment->post->title }}"**

**Comment:**  
{{ $comment->body }}

<x-mail::button :url="route('posts.show', $comment->post->id)">
View Post
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
