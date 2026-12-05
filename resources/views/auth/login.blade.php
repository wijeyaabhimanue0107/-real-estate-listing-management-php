@extends('layouts.app')

@section('content')
    <div class="card auth-card">
        <h2>Login</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <label>
                <input type="checkbox" name="remember" value="1" style="width:auto;"> Remember me
            </label>

            <div style="margin-top: 16px;">
                <button type="submit">Login</button>
                <a href="{{ route('register') }}">Create an account</a>
            </div>
        </form>
    </div>
@endsection
