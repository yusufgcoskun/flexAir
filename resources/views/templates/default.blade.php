{{-- resources/views/templates/default.blade.php --}}
@extends('layouts.frontend')
@push('meta_tags')
    @include('components.page-meta', ['page' => $page])
@endpush
@section('title', ($resolvedPageTitle ?? $page->title ?? '') . ' - FlexAir Technology')
@section('content')
@php
    $sections = $page->getData('sections', []);

    $iconPaths = [
        'shield'    => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
        'lightning' => 'M13 10V3L4 14h7v7l9-11h-7z',
        'flask'     => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z',
        'heart'     => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
        'globe'     => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'star'      => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z',
        'cog'       => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
        'check'     => 'M5 13l4 4L19 7',
        'chart'     => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
        'wind'      => 'M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z',
        'eye'       => 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z',
        'chip'      => 'M9 3H7a2 2 0 00-2 2v2M9 3h6M9 3V1m6 2h2a2 2 0 012 2v2m0 6v2a2 2 0 01-2 2h-2m0 0H9m0 0H7a2 2 0 01-2-2v-2m0 0V9m0 0V7',
        'home'      => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        'recycle'   => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15',
        'plus'      => 'M12 4v16m8-8H4',
    ];

    $cardColors = [
        ['bg' => 'bg-blue-50',  'border' => 'border-blue-100',  'icon_bg' => 'bg-blue-600'],
        ['bg' => 'bg-cyan-50',  'border' => 'border-cyan-100',  'icon_bg' => 'bg-cyan-600'],
        ['bg' => 'bg-blue-50',  'border' => 'border-blue-100',  'icon_bg' => 'bg-blue-600'],
        ['bg' => 'bg-green-50', 'border' => 'border-green-100', 'icon_bg' => 'bg-green-600'],
        ['bg' => 'bg-purple-50','border' => 'border-purple-100','icon_bg' => 'bg-purple-600'],
    ];

    // Sadece enabled olan section'ları filtrele — @continue Blade'de çalışmaz
    $activeSections = array_filter($sections, fn($s) => !empty($s['enabled']));
@endphp

@foreach($activeSections as $section)
@php $d = $section['data'] ?? []; @endphp

@if($section['type'] === 'hero')
{{-- ═══ HERO ═══ --}}
<section class="py-20 bg-gradient-to-b from-blue-50 to-white relative overflow-hidden">
    <div class="pt-20 max-w-7xl mx-auto px-4 sm:px-10">
        @if(!empty($d['image']))
        <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
            <div class="flex-1" data-aos="fade-right">
        @else
        <div data-aos="fade-up">
        @endif
                @if(!empty($d['title']))
                <h1 class="text-4xl md:text-5xl font-bold text-blue-900 mb-4 tracking-tight">{{ $d['title'] }}</h1>
                @endif
                @if(!empty($d['subtitle']))
                <p class="text-xl text-blue-700 font-semibold mb-4 leading-relaxed">{{ $d['subtitle'] }}</p>
                @endif
                @if(!empty($d['description']))
                <p class="text-lg text-gray-600 leading-relaxed mb-6">{{ $d['description'] }}</p>
                @endif
                @if(!empty($d['bullets']))
                <ul class="space-y-2 mb-6">
                    @foreach($d['bullets'] as $b)
                    <li class="flex items-start gap-2 text-gray-600">
                        <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        {{ $b }}
                    </li>
                    @endforeach
                </ul>
                @endif
                @if(!empty($d['btn_text']))
                <a href="{{ $d['btn_url'] ?? '#' }}" class="inline-flex items-center gap-2 bg-blue-600 text-white font-semibold px-8 py-3 rounded-full shadow-lg hover:bg-blue-700 transition-all">
                    {{ $d['btn_text'] }}
                </a>
                @endif
        @if(!empty($d['image']))
            </div>
            <div class="flex-1 w-full" data-aos="fade-left">
                <div class="relative w-full h-64 md:h-96 bg-gray-200 rounded-3xl overflow-hidden shadow-xl">
                    <img src="{{ $d['image'] }}" alt="{{ $d['title'] ?? '' }}" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
        @else
        </div>
        @endif
    </div>
</section>

@elseif($section['type'] === 'bullets')
{{-- ═══ BULLETS ═══ --}}
<section class="py-16 px-4 sm:px-10 bg-white overflow-hidden">
    <div class="max-w-5xl mx-auto">
        @if(!empty($d['heading']))
        <h2 class="text-3xl md:text-4xl font-bold text-blue-900 mb-4 text-center" data-aos="fade-up">{{ $d['heading'] }}</h2>
        @endif
        @if(!empty($d['subtext']))
        <p class="text-gray-500 text-center mb-10 max-w-2xl mx-auto" data-aos="fade-up">{{ $d['subtext'] }}</p>
        @endif
        @if(!empty($d['items']))
        <ul class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($d['items'] as $i => $item)
            <li class="flex items-start gap-3 p-4 bg-white rounded-xl shadow-sm border border-blue-50" data-aos="zoom-in" data-aos-delay="{{ ($i+1)*80 }}">
                <svg class="w-6 h-6 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span class="text-gray-700">{{ $item }}</span>
            </li>
            @endforeach
        </ul>
        @endif
    </div>
</section>

@elseif($section['type'] === 'cards')
{{-- ═══ CARDS ═══ --}}
<section class="py-16 px-4 sm:px-10 {{ ($d['dark'] ?? false) ? 'bg-blue-900' : 'bg-white' }} overflow-hidden">
    <div class="max-w-7xl mx-auto">
        @if(!empty($d['heading']))
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold {{ ($d['dark'] ?? false) ? 'text-white' : 'text-blue-900' }} mb-4">{{ $d['heading'] }}</h2>
            @if(!empty($d['subtext']))
            <p class="{{ ($d['dark'] ?? false) ? 'text-blue-200' : 'text-gray-500' }} max-w-2xl mx-auto">{{ $d['subtext'] }}</p>
            @endif
        </div>
        @endif
        @if(!empty($d['items']))
        <div class="grid grid-cols-1 md:grid-cols-{{ min(count($d['items']), 3) }} gap-8">
            @foreach($d['items'] as $i => $card)
                @php $c = $cardColors[$i % count($cardColors)]; @endphp
                
                <div class="{{ ($d['dark'] ?? false) ? 'bg-blue-800/50 border-blue-700' : $c['bg'].' '.$c['border'] }} p-8 rounded-2xl border hover:shadow-lg transition-all" data-aos="fade-up" data-aos-delay="{{ ($i+1)*100 }}">
                    
                    @if(!empty($card['icon']))
                        <div class="w-14 h-14 {{ $c['icon_bg'] }} text-white rounded-xl flex items-center justify-center mb-6 shadow-md overflow-hidden">
                            
                            {{-- Eğer icon değeri geçerli bir URL ise resim olarak göster --}}
                            @if(filter_var($card['icon'], FILTER_VALIDATE_URL))
                                <img src="{{ $card['icon'] }}" alt="{{ $card['title'] ?? 'Icon' }}" class="w-full h-full object-cover">
                            
                            {{-- Eğer URL değilse (örn: 'check', 'qw' gibi bir metinse) SVG iconunu göster --}}
                            @else
                                @php $iconPath = $iconPaths[$card['icon']] ?? $iconPaths['check']; @endphp
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconPath }}"/>
                                </svg>
                            @endif

                        </div>
                    @endif
                    
                    <h3 class="text-xl font-bold {{ ($d['dark'] ?? false) ? 'text-white' : 'text-gray-800' }} mb-3">{{ $card['title'] ?? '' }}</h3>
                    <p class="{{ ($d['dark'] ?? false) ? 'text-blue-200' : 'text-gray-600' }} leading-relaxed">{{ $card['text'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

@elseif($section['type'] === 'images')
{{-- ═══ IMAGES ═══ --}}
<section class="py-16 px-4 sm:px-10 bg-slate-50 overflow-hidden"
         x-data="{ open: false, activeIndex: 0, images: {{ json_encode(array_values($d['items'] ?? [])) }} }">
    <div class="max-w-7xl mx-auto">
        @if(!empty($d['heading']))
        <h2 class="text-3xl font-bold text-blue-900 mb-10 text-center" data-aos="fade-up">{{ $d['heading'] }}</h2>
        @endif
        
        @if(!empty($d['items']))
        <div class="grid grid-cols-2 md:grid-cols-{{ min(count($d['items']), 4) }} gap-4">
            @foreach($d['items'] as $i => $img)
            <div class="aspect-square bg-gray-200 rounded-2xl overflow-hidden shadow-md cursor-pointer" 
                 data-aos="zoom-in" 
                 data-aos-delay="{{ ($i+1)*80 }}"
                 @click="open = true; activeIndex = {{ $i }}">
                <img src="{{ $img }}" alt="Image {{ $i+1 }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- LIGHTBOX POP-UP MODAL --}}
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @keydown.window.escape="open = false"
         @keydown.window.arrow-left="activeIndex = (activeIndex === 0) ? images.length - 1 : activeIndex - 1"
         @keydown.window.arrow-right="activeIndex = (activeIndex === images.length - 1) ? 0 : activeIndex + 1"
         class="fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-95 p-4"
         style="display: none;">
        
        {{-- Arka plan tıklama alanı (Kapatmayı tetikler) --}}
        <div class="absolute inset-0 z-0" @click="open = false"></div>

        <button @click="open = false" class="absolute top-6 right-6 text-white text-5xl hover:text-gray-300 z-50 focus:outline-none">&times;</button>

        <button @click="activeIndex = (activeIndex === 0) ? images.length - 1 : activeIndex - 1" 
                class="absolute left-4 top-1/2 -translate-y-1/2 text-white bg-white/10 hover:bg-white/20 p-3 rounded-full z-50 focus:outline-none hidden md:block">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
        </button>

        <div class="relative max-w-5xl max-h-[85vh] flex flex-col items-center justify-center z-10 pointer-events-auto">
            <img :src="images[activeIndex]" class="max-w-full max-h-[80vh] object-contain rounded shadow-2xl transition-all duration-300">
            
            <div class="text-white/80 text-sm mt-4 tracking-wider select-none">
                <span x-text="activeIndex + 1"></span> / <span x-text="images.length"></span>
            </div>
        </div>

        <button @click="activeIndex = (activeIndex === images.length - 1) ? 0 : activeIndex + 1" 
                class="absolute right-4 top-1/2 -translate-y-1/2 text-white bg-white/10 hover:bg-white/20 p-3 rounded-full z-50 focus:outline-none hidden md:block">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        </button>
    </div>
</section>

@elseif($section['type'] === 'text')
{{-- ═══ TEXT ═══ --}}
<section class="py-16 px-4 sm:px-10 bg-white overflow-hidden">
    <div class="max-w-4xl mx-auto" data-aos="fade-up">
        @if(!empty($d['heading']))
        <h2 class="text-3xl font-bold text-blue-900 mb-6">{{ $d['heading'] }}</h2>
        @endif
        @if(!empty($d['body']))
        <div class="prose prose-blue max-w-none text-gray-600 leading-relaxed">{!! nl2br(e($d['body'])) !!}</div>
        @endif
    </div>
</section>

@elseif($section['type'] === 'cta')
{{-- ═══ CTA ═══ --}}
<section class="py-20 px-4 sm:px-10 bg-blue-900 text-white overflow-hidden">
    <div class="max-w-3xl mx-auto text-center" data-aos="zoom-in">
        @if(!empty($d['heading']))
        <h2 class="text-3xl md:text-4xl font-bold mb-6">{{ $d['heading'] }}</h2>
        @endif
        @if(!empty($d['text']))
        <p class="text-blue-200 text-lg mb-8 leading-relaxed">{{ $d['text'] }}</p>
        @endif
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @if(!empty($d['btn1_text']))
            <a href="{{ $d['btn1_url'] ?? '#' }}" class="bg-white text-blue-900 font-bold px-8 py-3 rounded-full shadow hover:bg-blue-50 transition-all">{{ $d['btn1_text'] }}</a>
            @endif
            @if(!empty($d['btn2_text']))
            <a href="{{ $d['btn2_url'] ?? '#' }}" class="border-2 border-white text-white font-bold px-8 py-3 rounded-full hover:bg-white/10 transition-all">{{ $d['btn2_text'] }}</a>
            @endif
        </div>
    </div>
</section>

@elseif($section['type'] === 'team')
{{-- ═══ TEAM ═══ --}}
<section class="py-16 px-4 sm:px-10 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto">
        @if(!empty($d['heading']))
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl font-bold text-blue-900">{{ $d['heading'] }}</h2>
            @if(!empty($d['subtext']))<p class="text-gray-500 mt-2">{{ $d['subtext'] }}</p>@endif
        </div>
        @endif
        @if(!empty($d['members']))
        <div class="grid grid-cols-1 md:grid-cols-{{ min(count($d['members']), 3) }} gap-10">
            @foreach($d['members'] as $i => $member)
            <div class="bg-slate-50 rounded-3xl p-8 border border-slate-100 shadow-xl flex flex-col items-center text-center hover:shadow-2xl transition" data-aos="fade-up" data-aos-delay="{{ ($i+1)*100 }}">
                @if(!empty($member['photo']))
                <div class="w-36 h-36 rounded-full overflow-hidden border-4 border-white shadow-lg bg-gray-200 mb-6">
                    <img src="{{ $member['photo'] }}" alt="{{ $member['name'] ?? '' }}" class="w-full h-full object-cover">
                </div>
                @endif
                <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $member['name'] ?? '' }}</h3>
                <p class="text-blue-600 font-semibold text-sm mb-4">{{ $member['title'] ?? '' }}</p>
                <p class="text-gray-500 text-sm leading-relaxed">{{ $member['bio'] ?? '' }}</p>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

@endif
@endforeach

@if($page->content && strip_tags($page->content) !== '')
<section class="py-16 px-4 sm:px-10 max-w-4xl mx-auto">
    <div class="prose prose-blue max-w-none">{!! $page->content !!}</div>
</section>
@endif
@endsection

@push('scripts')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endpush