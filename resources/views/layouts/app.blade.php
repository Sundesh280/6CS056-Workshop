<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-gray-100 text-gray-800 antialiased">
    <header>
        <x-navbar />
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 py-6 sm:px-6 lg:px-8">
        @if(session('success'))
            <x-alert :message="session('success')" />
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-gray-200 py-4 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} Training Institute Management System. All rights reserved.
        </div>
    </footer>
</body>
</html>
