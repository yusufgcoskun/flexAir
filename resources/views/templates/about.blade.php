{{-- resources/views/templates/about.blade.php --}}
@extends('layouts.frontend')
@push('meta_tags')
    @include('components.page-meta', ['page' => $page])
@endpush
@section('title', ($resolvedPageTitle ?? $page->title ?? '') . ' - FlexAir Technology')
@section('content')
@php
    $hero    = $page->getData('hero', []);
    $mission = $page->getData('mission', []);
    $team    = $page->getData('team', []);
    $about_images = $page->getData('about_images', []);
    $member  = $team['member'] ?? [];
@endphp

{{-- HERO --}}
<section class="py-20 bg-gradient-to-b from-blue-50 to-white relative overflow-hidden">
    <div class="pt-20 max-w-7xl mx-auto px-4 sm:px-10">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            <div class="flex-1" data-aos="fade-right">
                <h1 class="text-4xl md:text-5xl font-bold text-blue-900 mb-6">{{ $hero['heading'] ?? 'What is FlexAir' }}</h1>
                <p class="text-lg text-gray-600 leading-relaxed mb-6">{{ $hero['text'] ?? '' }}</p>
            </div>
            @if(!empty($hero['image']))
            <div class="flex-1 w-full" data-aos="fade-left">
                <div class="relative w-full h-64 md:h-96 bg-gray-200 rounded-3xl overflow-hidden shadow-xl">
                    <img src="{{ $hero['image'] }}" alt="FlexAir" class="w-full h-full object-cover">
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

{{-- MISSION --}}
@if(!empty($mission))
<section class="py-24 bg-blue-900 text-white relative overflow-hidden">
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-blue-800 rounded-full blur-3xl opacity-50"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-blue-950 rounded-full blur-3xl opacity-50"></div>
    <div class="max-w-5xl mx-auto px-4 sm:px-10 text-center relative z-10" data-aos="zoom-in">
        <h2 class="text-4xl md:text-5xl font-bold mb-10">{{ $mission['heading'] ?? 'Our mission' }}</h2>
        @if(!empty($mission['quote']))
        <p class="text-xl md:text-2xl font-light text-blue-50 leading-relaxed mb-8">{{ $mission['quote'] }}</p>
        @endif
        <div class="w-16 h-1 bg-blue-500 mx-auto mb-8"></div>
        @if(!empty($mission['text']))
        <p class="text-lg text-blue-200 leading-relaxed max-w-3xl mx-auto">{{ $mission['text'] }}</p>
        @endif
       @if(!empty($about_images))
        <section class="py-16 px-4 sm:px-10 overflow-hidden">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-2 md:grid-cols-{{ min(count($about_images), 4) }} gap-4">
                    @foreach($about_images as $i => $img)
                    <div class="aspect-square bg-gray-200 rounded-2xl overflow-hidden shadow-md" data-aos="zoom-in" data-aos-delay="{{ ($i+1)*80 }}">
                        <img src="{{ $img }}" alt="Image {{ $i+1 }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif
        @if(!empty($mission['targets']))
        <div class="w-full mx-auto my-8">
            <ul class="grid grid-cols-1 lg:grid-cols-{{ min(count($mission['targets']),4) }} gap-4 text-left">
                @foreach($mission['targets'] as $i => $target)
                <li class="flex items-center bg-white p-3 rounded-xl shadow-sm border border-blue-50" data-aos="zoom-in" data-aos-delay="{{ ($i+1)*100 }}">
                    <svg class="w-6 h-6 text-blue-600 mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-gray-700"><strong>{{ $target }}</strong></span>
                </li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</section>
@endif

{{-- TEAM --}}
@if(!empty($team))
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-10">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold text-blue-900 mb-4">{{ $team['heading'] ?? 'Our team' }}</h2>
            @if(!empty($team['subtext']))
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">{{ $team['subtext'] }}</p>
            @endif
        </div>
        @if(!empty($member))
        <div class="max-w-4xl mx-auto">
            <div class="bg-slate-50 rounded-3xl p-8 md:p-12 border border-slate-100 shadow-xl flex flex-col md:flex-row items-center gap-10 hover:shadow-2xl transition-shadow duration-300" data-aos="fade-up" data-aos-delay="100">
                @if(!empty($member['photo']))
                <div class="w-48 h-48 md:w-56 md:h-56 flex-shrink-0 rounded-full overflow-hidden border-4 border-white shadow-lg bg-gray-200">
                    <img src="{{ $member['photo'] }}" alt="{{ $member['name'] ?? '' }}" class="w-full h-full object-cover transition-all duration-500">
                </div>
                @endif
                <div class="text-center md:text-left">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $member['name'] ?? '' }}</h3>
                    <p class="text-blue-600 font-semibold mb-6">{{ $member['title'] ?? '' }}</p>
                    <p class="text-gray-600 leading-relaxed">{{ $member['bio'] ?? '' }}</p>
                </div>
            </div>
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