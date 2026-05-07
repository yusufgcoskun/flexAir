{{-- resources/views/templates/default.blade.php --}}
@extends('layouts.frontend')
@section('title', $page->title . ' - FlexAir Technology')
@section('content')
@php
    $hero = $page->getData('hero', []);
@endphp

{{-- HERO --}}
@if(!empty($hero))
<section class="py-20 bg-gradient-to-b from-blue-50 to-white relative overflow-hidden">
    <div class="pt-20 max-w-7xl mx-auto px-4 sm:px-10">
        <div data-aos="fade-up">
            <h1 class="text-4xl md:text-5xl font-bold text-blue-900 mb-6 tracking-tight">{{ $hero['title'] ?? $page->title }}</h1>
            @if(!empty($hero['text']))
            <p class="text-lg text-gray-600 leading-relaxed max-w-2xl">{{ $hero['text'] }}</p>
            @endif
        </div>
    </div>
</section>
@endif

{{-- CONTENT --}}
@if($page->content && strip_tags($page->content) !== '')
<section class="py-16 px-4 sm:px-10 max-w-4xl mx-auto">
    <div class="prose prose-blue max-w-none">{!! $page->content !!}</div>
</section>
@endif
@endsection