@extends('layout.app')

@section('content')
<div class="authform-container">
    <h2>Login</h2>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <label for="email">Email: *</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required>

        <label for="password">Password: *</label>
        <input type="password" name="password" id="password" required>

        <button type="submit">Login</button>
    </form>

    <a href="{{ route('auth.register') }}">Don't have an account? Register</a>
</div>
@endsection
