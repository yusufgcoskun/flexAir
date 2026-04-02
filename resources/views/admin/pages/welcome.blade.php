<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100">

<div class="flex">

    {{-- SIDEBAR --}}
    @include('admin.components.sidebar')

    {{-- CONTENT --}}
    <div class="flex-1 p-6">

        <div class="bg-white p-6 rounded shadow">
            <h1 class="text-xl font-bold">Dashboard</h1>

            <p class="mt-2 text-gray-600">
                Hoşgeldin {{ $user->email }}
            </p>
        </div>

    </div>

</div>

</body>
</html>