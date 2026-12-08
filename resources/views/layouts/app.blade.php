<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    <meta name="description" content="@yield('description', 'Dedicated offshore staffing for UK businesses.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Global CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    {{-- Page-specific CSS --}}
    @stack('styles')
</head>
<body>

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    {{-- @include('partials.footer') --}}

    {{-- Global JS (enable when we reach the interactive sections) --}}
    {{-- <script src="{{ asset('js/app.js') }}"></script> --}}

    {{-- Page-specific JS --}}
    @stack('scripts')
</body>
</html>