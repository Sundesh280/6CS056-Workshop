@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Register</h1>

    @include('partials.errors')

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Register</button>
            <a class="btn btn-secondary" href="{{ route('login') }}">Login</a>
        </div>
    </form>
@endsection
