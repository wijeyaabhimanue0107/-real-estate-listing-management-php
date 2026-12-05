@extends('layouts.app')

@section('content')
    <div class="card auth-card">
        <h2>Register</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label for="name">Full Name</label>
            <input id="name" name="name" value="{{ old('name') }}" required>

            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>

            <div style="margin-top: 16px;">
                <button type="submit">Register</button>
                <a href="{{ route('login') }}">Already have an account?</a>
            </div>
        </form>
    </div>
@endsection
