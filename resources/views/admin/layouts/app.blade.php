<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    @stack('styles')
</head>

<body class="bg-gray-100">
    @stack('scripts')

<button id="sidebarToggle" onclick="toggleSidebar(true)" class="md:hidden fixed top-4 left-4 z-50 inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white text-gray-800 shadow-lg transition hover:bg-gray-100">
    <span class="text-xl">☰</span>
</button>

<div class="flex">

    {{-- SIDEBAR --}}
    @include('admin.components.sidebar')

    {{-- CONTENT --}}
    <div class="flex-1 p-6 md:ml-64">

        @yield('content')

    </div>

</div>

</body>
</html>