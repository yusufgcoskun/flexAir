{{-- resources/views/templates/home.blade.php --}}
@extends('layouts.frontend')
@push('meta_tags')
    @include('components.page-meta', ['page' => $page])
@endpush
@section('title', ($resolvedPageTitle ?? $page->title ?? '') . ' - FlexAir Technology')

@push('styles')
<style>
.seamless-gif {
    position: absolute; width: 100%; height: 100%;
    opacity: 0.2;
    background-image: url('{{ asset('assets/images/landpage.gif') }}');
    background-size: cover;
    background-position: center;
}
</style>
@endpush

@section('content')
@php
    //$hero     = $page->getData('hero', []);
    $slides   = $page->getData('slides', []);
    $features = $page->getData('features_section', []);
    $about    = $page->getData('about_section', []);
@endphp

{{-- HERO --}}
<section id="hero-slider" 
    @if(!empty($slides))
        {{-- Sabit h-[...px] değerlerini sildik, yerine aspect-[1920/600] ve h-auto getirdik --}}
        class="relative w-full aspect-[1920/600] h-auto mt-[80px] overflow-hidden"
    @else
        style="padding: 0px;"
        class="mt-[80px] relative w-full min-h-screen flex flex-col items-center justify-center bg-gradient-to-b from-blue-50 to-white overflow-hidden pt-24 pb-12 px-4 sm:px-10"
    @endif
>
    
    @forelse($slides as $si => $slide)
    @php
        $desktopUrl = '';
        $mobileUrl = '';
        
        if (!empty($slide['image'])) {
            if (is_array($slide['image'])) {
                foreach ($slide['image'] as $imgStr) {
                    if (str_starts_with($imgStr, 'desktop:')) {
                        $desktopUrl = str_replace('desktop:', '', $imgStr);
                    } elseif (str_starts_with($imgStr, 'mobile:')) {
                        $mobileUrl = str_replace('mobile:', '', $imgStr);
                    }
                }
            } else {
                $desktopUrl = $slide['image'];
            }
        }

        if (!empty($desktopUrl) && empty($mobileUrl)) {
            $extension = pathinfo($desktopUrl, PATHINFO_EXTENSION);
            $mobileUrl = str_replace(".$extension", "-mobile.$extension", $desktopUrl);
        }

        $hasBg   = !empty($desktopUrl);
        $hasText = !empty($slide['title']) || !empty($slide['subtitle']) || !empty($slide['description']);
        $buttons = array_filter($slide['buttons'] ?? [], fn($b) => !empty($b['text']));
    @endphp

    <div class="slide {{ $si === 0 ? 'active' : '' }} absolute inset-0 w-full h-full flex items-center"
        style="{{ $hasBg ? '' : 'background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 50%, #0369a1 100%);' }}">

        {{-- Arka plan resmi (Kırpılma tamamen engellendi) --}}
        @if($hasBg)
            <picture class="absolute inset-0 block w-full h-full pointer-events-none select-none">
                <source media="(max-width: 768px)" srcset="{{ asset($mobileUrl) }}">
                <img src="{{ asset($desktopUrl) }}" 
                    alt="{{ $slide['title'] ?? '' }}"
                    class="w-full h-full object-fill block" {{-- object-fill veya object-cover artık fark etmez, oran birebir eşitlendi --}}
                    onerror="this.style.display='none'">
            </picture>
        @endif

        {{-- İçerik Alanı (Mobil yükseklik çok daralacağı için paddingleri mobilde küçülttük) --}}
        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-10 py-2 sm:py-6 md:py-12">
            @if($hasText)
            <div class="max-w-xl md:max-w-2xl" data-aos="fade-right" data-aos-once="false">
                @if(!empty($slide['subtitle']))
                {{-- Mobilde yazı boyutunu xs yaptık --}}
                <p class="text-blue-300 font-semibold text-[10px] sm:text-sm md:text-lg mb-0.5 sm:mb-2 tracking-wide uppercase">
                    {{ $slide['subtitle'] }}
                </p>
                @endif
                
                @if(!empty($slide['title']))
                {{-- Mobilde başlığı text-base (16px) veya text-lg yaptık ki sığsın --}}
                <h1 class="text-base sm:text-3xl md:text-5xl lg:text-6xl font-bold text-white mb-1 sm:mb-4 leading-tight">
                    {{ $slide['title'] }}
                </h1>
                @endif
                
                @if(!empty($slide['description']))
                {{-- Mobilde açıklamayı çok küçülttük veya gerekirse gizleyebilirsiniz --}}
                <p class="text-[11px] sm:text-base md:text-xl text-blue-100 leading-relaxed mb-2 sm:mb-6 line-clamp-1 sm:line-clamp-none">
                    {{ $slide['description'] }}
                </p>
                @endif
                
                @if(count($buttons) > 0)
                <div class="flex flex-wrap gap-2 sm:gap-4">
                    @foreach($buttons as $bi => $btn)
                    <a href="{{ $btn['url'] ?? '#' }}"
                        class="{{ $bi === 0
                            ? 'bg-white text-blue-900 hover:bg-blue-50'
                            : 'border-2 border-white text-white hover:bg-white/10' }}
                            font-bold text-[9px] sm:text-sm md:text-base px-3 py-1 sm:px-6 sm:py-2.5 rounded-full shadow-lg transition-all transform hover:-translate-y-0.5">
                        {{ $btn['text'] }}
                    </a>
                    @endforeach
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
    @empty
    {{-- Slayt yoksa gösterilecek olan statik tasarım alanınız --}}
    <div class="sm:mt-[80px] sm:mb-1 max-w-7xl w-full z-10" style="margin:50px; padding:0 15px 0 15px;">
        <div class="absolute inset-0 overflow-hidden">
            <div class="seamless-gif"></div>
        </div>
        <div class="flex-1 text-center lg:text-left aos-init aos-animate" data-aos="fade-right">
            <h1 class="text-2xl md:text-2xl lg:text-3xl font-bold text-blue-900 tracking-tight">{{ __('FlexAir: High-Pressure Dual-Stage Air Washing &amp; Active Filtration System') }}</h1>
            <h1 class="text-2xl md:text-5xl lg:text-5xl font-bold text-blue-900 mb-6 tracking-tight">{{ __('We don’t just filter air — we wash it, separate it, purify it and return it clean.') }}</h1>
            <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                {{ __('FlexAir is a dual-stage air washing system that captures and cleans polluted indoor air using water-washing, high-pressure separation, and active filtration. Designed for hospitals, clinics, care homes, and sensitive indoor environments. Our product:') }}
            </p>
            <ul class="list-disc list-inside text-left mt-4 mb-4 inline-block lg:block">
                <li>{{ __('Will reduce airborne infection risk') }}</li>
                <li>{{ __('Provide dual-stage purification (water + filtration)') }}</li>
                <li>{{ __('Is a portable, plug-and-operate device') }}</li>
            </ul>
            <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                <a href="#features" class="bg-blue-600 text-white font-semibold px-8 py-3 rounded-full shadow-lg hover:bg-blue-700 hover:shadow-xl transition-all">{{ __('How It Works?') }}</a>
                <a href="#contact" class="bg-white text-blue-600 font-semibold px-8 py-3 rounded-full shadow-md border border-blue-100 hover:bg-blue-50 transition-all">{{ __('Contact Us') }}</a>
            </div>
        </div>
    </div>
    @endforelse

    {{-- Kontroller (Aynen korundu) --}}
    @if(count($slides) > 1)
    <div class="slider-controls hidden sm:block">
        <button type="button" class="slider-prev absolute left-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white/20 text-white flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button type="button" class="slider-next absolute right-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white/20 text-white flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>
    </div>
    <div class="slider-dots absolute bottom-4 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2"></div>
    @endif
</section>

{{-- FEATURES --}}
@if(!empty($features))
<section id="features" class="py-24 px-4 sm:px-10 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold text-blue-900 mb-6">{{ $features['heading'] ?? 'Why FlexAir?' }}</h2>
            @if(!empty($features['subtext']))
            <p class="text-gray-600 mb-10 max-w-3xl mx-auto text-lg leading-relaxed">{{ $features['subtext'] }}</p>
            @endif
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

        {{-- 3'lü Özellik Kartları --}}
        @if(!empty($features['cards']))
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @foreach($features['cards'] as $i => $card)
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
            <div class="{{ $c['bg'] }} p-8 rounded-2xl border {{ $c['border'] }} hover:shadow-lg transition-all"
                 data-aos="fade-up" data-aos-delay="{{ ($i+1)*100 }}">
                <div class="w-14 h-14 {{ $c['icon_bg'] }} text-white rounded-xl flex items-center justify-center mb-6 shadow-md">
                    @php
                    $iconPaths = [
                        'shield'    => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                        'lightning' => 'M13 10V3L4 14h7v7l9-11h-7z',
                        'flask'     => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z',
                        'heart'     => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
                        'globe'     => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                        'star'      => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z',
                        'cog'       => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
                        'wind'      => 'M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z',
                        'eye'       => 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z',
                        'chip'      => 'M9 3H7a2 2 0 00-2 2v2M9 3h6M9 3V1m6 2h2a2 2 0 012 2v2m0 6v2a2 2 0 01-2 2h-2m0 0H9m0 0H7a2 2 0 01-2-2v-2m0 0V9m0 0V7',
                        'check'     => 'M5 13l4 4L19 7',
                        'chart'     => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                        'home'      => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                        'office'    => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
                        'plus'      => 'M12 4v16m8-8H4',
                        'recycle'   => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15',
                    ];
                    $iconKey = $card['icon'] ?? 'shield';
                    $path = $iconPaths[$iconKey] ?? $iconPaths['shield'];
                    @endphp
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $path }}"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">{{ $card['title'] }}</h3>
                <p class="text-gray-600 leading-relaxed">{{ $card['text'] }}</p>
            </div>
            @endforeach
        </div>
        @endif

    </div>
</section>
@endif

{{-- TARGET AUDIENCE --}}
@php $target = $page->getData('target_section', []); @endphp
@if(!empty($target))
<section id="applications" class="py-24 bg-blue-900 text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-10">
        <div class="text-center mb-16" data-aos="fade-up">
            <p class="text-3xl md:text-4xl font-bold mb-4">{{ $target['heading'] ?? 'Our target audience are:' }}</p>
            @if(!empty($target['subtext']))
                <p class="text-lg text-blue-300">{{ $target['subtext'] ?? '' }}</p>
            @endif
        </div>
        @if(!empty($target['targets']))
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 lg:gap-10 text-center justify-items-center">
            @foreach($target['targets'] as $i => $item)
            <div class="p-6 bg-blue-800/50 rounded-2xl border border-blue-700 hover:bg-blue-700 transition max-w-xs w-full"
                 data-aos="zoom-in" data-aos-delay="{{ ($i+1)*100 }}">
                <div class="text-4xl mb-3">{{ $item['emoji'] ?? '🏢' }}</div>
                <h4 class="font-semibold">{{ $item['title'] ?? '' }}</h4>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endif

{{-- ABOUT / WHO WE ARE --}}
@if(!empty($about))
<section id="about" class="py-24 px-4 sm:px-10 max-w-7xl mx-auto overflow-hidden">
    <div class="flex flex-col md:flex-row items-center gap-10 md:gap-16">
        @if(!empty($about['image']))
        <div class="flex-1 w-full" data-aos="fade-up">
            <div class="relative w-full h-64 md:h-96 bg-gray-200 rounded-3xl overflow-hidden shadow-xl">
                <img src="{{ $about['image'] }}" alt="FlexAir" class="w-full h-full object-cover">
            </div>
        </div>
        @endif
        <div class="flex-1 space-y-6 text-center md:text-left" data-aos="fade-up" data-aos-delay="200">
            <h2 class="text-3xl md:text-4xl font-bold text-blue-900">{{ $about['heading'] ?? 'Who We Are' }}</h2>
            @if(!empty($about['text']))
            <p class="text-gray-600 text-lg leading-relaxed">{{ $about['text'] }}</p>
            @endif
        </div>
    </div>
</section>
@endif
@endsection