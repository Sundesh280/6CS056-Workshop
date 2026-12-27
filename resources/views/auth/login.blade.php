@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="mx-auto w-full max-w-md rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-900">Login</h1>
            <p class="mt-1 text-sm text-gray-500">Sign in to your Training Institute account.</p>
        </div>

        @include('partials.errors')

        <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
            @csrf

            <x-form-input name="email" label="Email" type="email" required autofocus />

            <x-form-input name="password" label="Password" type="password" required />

            <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between">
                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto cursor-pointer"
                >
                    Login
                </button>
                <a
                    href="{{ route('register') }}"
                    class="text-center text-sm font-medium text-blue-600 transition hover:text-blue-700 hover:underline"
                >
                    Need an account? Register
                </a>
            </div>
        </form>
    </div>
@endsection
