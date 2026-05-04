@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('content')

<div class="bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold">Dashboard</h1>

    <p class="mt-2 text-gray-600">
        Welcome, {{ $user->email }}
    </p>
</div>

@endsection
