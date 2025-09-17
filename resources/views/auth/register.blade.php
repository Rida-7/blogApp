@extends('layout.app')

@section('content')
<div class="authform-container">
    <h2>Register</h2>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <label for="name">Name: *</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" required>

        <label for="email">Email: *</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required>

        <label for="password">Password: *</label>
        <input type="password" name="password" id="password" required>

        <label for="password_confirmation">Confirm Password: *</label>
        <input type="password" name="password_confirmation" id="password_confirmation" required>

        <button type="submit">Register</button>
    </form>

    <a href="{{ route('auth.login') }}">Already have an account? Login</a>
</div>
@endsection
