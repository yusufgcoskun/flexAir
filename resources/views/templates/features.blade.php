{{-- resources/views/templates/features.blade.php --}}
@extends('layouts.frontend')
@section('title', $page->title . ' - FlexAir Technology')
@section('content')
@php
    $hero     = $page->getData('hero', []);
    $features = $page->getData('features', []);
@endphp

{{-- HERO --}}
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

{{-- FEATURES --}}
@if(!empty($features))
<section class="py-24 px-4 sm:px-10 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold text-blue-900 mb-6">{{ $features['heading'] ?? 'Features' }}</h2>
            @if(!empty($features['subtext']))
            <p class="text-gray-600 mb-10 max-w-3xl mx-auto text-lg leading-relaxed">{{ $features['subtext'] }}</p>
            @endif
        </div>
        @if(!empty($features['bullets']))
        <div class="max-w-4xl mx-auto">
            <ul class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left">
                @foreach($features['bullets'] as $i => $bullet)
                <li class="flex items-center bg-white p-4 rounded-xl shadow-sm border border-blue-50" data-aos="zoom-in" data-aos-delay="{{ ($i+1)*100 }}">
                    <svg class="w-6 h-6 text-blue-600 mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-gray-700"><strong>{{ $bullet['title'] }}:</strong> {{ $bullet['text'] }}</span>
                </li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</section>
@endif

@if($page->content && strip_tags($page->content) !== '')
<section class="py-16 px-4 sm:px-10 max-w-4xl mx-auto">
    <div class="prose prose-blue max-w-none">{!! $page->content !!}</div>
</section>
@endif
@endsection