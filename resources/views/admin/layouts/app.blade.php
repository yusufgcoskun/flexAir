<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin')</title>

    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100">

<div class="flex">

    {{-- SIDEBAR --}}
    @include('admin.components.sidebar')

    {{-- CONTENT --}}
    <div class="flex-1 p-6">

        @yield('content')

    </div>

</div>

</body>
</html>