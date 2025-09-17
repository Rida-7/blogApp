<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Day 34: Deployment and Environment Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav>
    <span class="brand">Blogger World</span>

    <div class="nav-links">
        @auth
            <a href="{{ route('posts.index') }}">All Blog</a>
            <a href="{{ route('posts.create') }}">Create New Blog</a>
            <a href="{{ route('posts.saved') }}">Bookmarked Blogs</a>
            <a href="{{ route('logout') }}">Logout</a>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </div>
</nav>

    @if (session('success'))
        <div class="msg">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="content">
        @yield('content')
    </div>

</body>
</html>