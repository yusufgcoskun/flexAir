{{-- resources/views/templates/application.blade.php --}}
@extends('layouts.frontend')
@push('meta_tags')
    @include('components.page-meta', ['page' => $page])
@endpush
@section('title', ($resolvedPageTitle ?? $page->title ?? ''). ' - FlexAir Technology')
@section('content')
@php
    $hero         = $page->getData('hero', []);
    $applications = $page->getData('applications', []);
@endphp

{{-- HERO --}}
<section class="py-20 bg-gradient-to-b from-blue-50 to-white relative overflow-hidden">
    <div class="pt-20 max-w-7xl mx-auto px-4 sm:px-10">
        <div data-aos="fade-right">
            <h1 class="text-4xl md:text-5xl font-bold text-blue-900 mb-6 tracking-tight">{{ $hero['title'] ?? '' }}</h1>
            @if(!empty($hero['text']))
            <p class="text-lg text-gray-600 leading-relaxed mb-6">{{ $hero['text'] }}</p>
            @endif
        </div>
    </div>
</section>

{{-- APPLICATIONS --}}
@if(!empty($applications))
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-10 space-y-24 md:space-y-32">
        @foreach($applications as $app)
        <div class="flex flex-col md:flex-row items-center gap-12 lg:gap-20">
            <div class="flex-1 order-2 md:order-1" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-blue-900 mb-4">{{ $app['title'] }}</h2>
                <p class="text-gray-600 text-lg leading-relaxed">{{ $app['text'] }}</p>
            </div>
            @if(!empty($app['image']))
            <div class="flex-1 order-1 md:order-2 w-full" data-aos="zoom-in">
                <div class="aspect-video bg-slate-200 rounded-3xl overflow-hidden shadow-lg border border-slate-100">
                    <img src="{{ $app['image'] }}" alt="{{ $app['title'] }}" class="w-full h-full object-cover transform scale-101 hover:scale-110 transition-transform duration-500">
                </div>
            </div>
            @endif
        </div>
        @endforeach
    </div>
</section>
@endif

@if($page->content && strip_tags($page->content) !== '')
<section class="py-16 px-4 sm:px-10 max-w-4xl mx-auto">
    <div class="prose prose-blue max-w-none">{!! $page->content !!}</div>
</section>
@endif
@endsection