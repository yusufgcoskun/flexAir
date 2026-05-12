{{-- resources/views/templates/default.blade.php --}}
@extends('layouts.frontend')
@section('title', $page->title . ' - FlexAir Technology')
@section('content')
@php
    $hero = $page->getData('hero', []);
    $slides = $page->getData('slides', []);
    $default_section = $page->getData('default_section', []);
@endphp

{{-- HERO --}}
@if(!empty($hero))
<section class="py-20 bg-gradient-to-b from-blue-50 to-white relative overflow-hidden">
    <div class="pt-20 max-w-7xl mx-auto px-4 sm:px-10">
        <div data-aos="fade-right">
            @if(!@empty($hero['title'])?? '')
                <h1 class="text-4xl md:text-5xl font-bold text-blue-900 tracking-tight">
                    {{ $hero['title'] ?? '' }}
                </h1>
            @endif
            @if($hero['subtitle'] ?? '')
                <p class="text-xl text-blue-900 tracking-tight leading-relaxed mb-4">
                    {{ $hero['subtitle'] ?? '' }}
                </p>
            @endif
            @if(!empty($hero['description'])??'')
                <p class="text-lg text-gray-600 leading-relaxed mb-6">
                    {{ $hero['description'] ?? '' }}
                </p>
            @endif
            @if(!empty($hero['bullets'])??'')
                <ul class="list-disc list-inside text-gray-600 space-y-2">
                    @foreach($hero['bullets'] as $bullet)
                        <li>{{ $bullet }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
        <div class="mt-10" data-aos="fade-up">
            @if(!@empty($slides['images']))
                <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($slides['images'] as $img)
                        <div class="rounded-lg overflow-hidden shadow-lg" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                            <img src="{{ $img }}" 
                                    class="w-full h-full object-cover transform scale-101 hover:scale-110 transition-transform duration-500">                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    
</section>
@endif

{{-- cards --}}
@if(!empty($default_section))
<section class="flex-1 justify-items-center m-4 h-full">
    <div>
       @if(!empty($default_section['cards']))
        <div class="flex gap-10">
            @foreach($default_section['cards'] as $i => $card)
            @php
                $colors = [
                    ['bg' => 'bg-blue-50',  'border' => 'border-blue-100',  'icon_bg' => 'bg-blue-600'],
                    ['bg' => 'bg-cyan-50',  'border' => 'border-cyan-100',  'icon_bg' => 'bg-cyan-600'],
                    ['bg' => 'bg-blue-50',  'border' => 'border-blue-100',  'icon_bg' => 'bg-blue-600'],
                    ['bg' => 'bg-green-50', 'border' => 'border-green-100', 'icon_bg' => 'bg-green-600'],
                    ['bg' => 'bg-purple-50','border' => 'border-purple-100','icon_bg' => 'bg-purple-600'],
                ];
                $c = $colors[$i % count($colors)];
            @endphp
            <div class="{{ $c['bg'] }} p-8 rounded-2xl border {{ $c['border'] }} hover:shadow-lg transition-all w-50"
                 data-aos="fade-up" data-aos-delay="{{ ($i+1)*100 }}">
                <h3 class="text-xl font-bold text-gray-800 mb-3 text-center text-balance">{{ $card['title'] }}</h3>
                <p class="text-gray-600 leading-relaxed text-center text-balance">{{ $card['text'] }}</p>
            </div>
            @endforeach
        </div>
        @endif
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