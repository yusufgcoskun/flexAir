{{-- resources/views/templates/features.blade.php --}}
@extends('layouts.frontend')
@push('meta_tags')
    @include('components.page-meta', ['page' => $page])
@endpush
@section('title', ($resolvedPageTitle ?? $page->title ?? '') . ' - FlexAir Technology')
@section('content')
@php
    $hero       = $page->getData('hero', []);
    $steps      = $page->getData('process_steps', []);
    $advantages = $page->getData('advantages', []);
    $gallery    = $page->getData('gallery', []);
@endphp

{{-- HERO --}}
<section class="bg-blue-900 py-20 text-white relative overflow-hidden flex items-center min-h-[75vh]">
    <div class="pt-20 max-w-7xl mx-auto px-4 sm:px-10 relative z-20 w-full">
        <div class="flex flex-col lg:flex-row items-center lg:items-start gap-12 lg:gap-16">
            <div class="max-w-3xl lg:max-w-none lg:w-3/5" data-aos="fade-right">
                <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">{{ $hero['title'] ?? '' }}</h1>
                @if(!empty($hero['subtitle']))
                <p class="text-xl text-blue-100 leading-relaxed">{{ $hero['subtitle'] }}</p>
                @endif
                @if(!empty($hero['description']))
                <p class="text-xl text-blue-200 leading-relaxed mt-4">{{ $hero['description'] }}</p>
                @endif
                @if(!empty($hero['bullets']))
                <ul class="mt-4 list-disc list-inside text-blue-100 space-y-2">
                    @foreach($hero['bullets'] as $bullet)
                    <li>{{ $bullet }}</li>
                    @endforeach
                </ul>
                @endif
            </div>
            <div class="w-full max-w-lg lg:w-2/5 lg:pt-12">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                    @if(!@empty($hero['images']))
                        @foreach($hero['images'] as $img)
                            <div class="rounded-lg overflow-hidden shadow-lg" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                <img src="{{ $img }}" 
                                        class="w-full h-full object-cover transform scale-101 hover:scale-110 transition-transform duration-500">                        </div>
                        @endforeach    
                    @endif
                </div>
            </div>
        </div>
        
    </div>
    <div class="absolute right-0 top-0 h-full w-1/3 bg-blue-800 skew-x-12 translate-x-20 opacity-50 z-10"></div>
</section>

{{-- 6-STAGE PROCESS --}}
@if(!empty($steps))
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-10">
        <div class="text-center mb-20" data-aos="fade-up">
            <h2 class="text-3xl font-bold text-blue-900">
                {{ __('The :count-Stage Purification Process', ['count' => count($steps)]) }}
            </h2>
            <div class="w-20 h-1 bg-blue-600 mx-auto mt-4"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($steps as $step)
            <div class="relative p-6 text-center" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="text-5xl font-black text-blue-100 absolute -top-4 left-1/2 -translate-x-1/2">
                    {{ str_pad($step['step'], 2, '0', STR_PAD_LEFT) }}
                </div>
                <h3 class="text-xl font-bold text-blue-800 mt-4 mb-2">{{ $step['title'] }}</h3>
                <p class="text-gray-600 text-sm">{{ $step['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Gallery --}}
@if (!empty($gallery))
    <section class="py-16 px-4 sm:px-10 bg-slate-50 overflow-hidden" 
             x-data="{ open: false, activeIndex: 0, images: {{ json_encode(array_values($gallery['items'] ?? [])) }} }">
        
        <div class="max-w-7xl mx-auto">
            @if(!empty($gallery['title']))
            <h2 class="text-3xl font-bold text-blue-900 mb-10 text-center" data-aos="fade-up">{{ $gallery['title'] }}</h2>
            @endif
            
            @if(!empty($gallery['items']))
            <div class="grid grid-cols-2 md:grid-cols-{{ min(count($gallery['items']), 4) }} gap-4">
                @foreach($gallery['items'] as $i => $img)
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
            
            {{-- Arka plan tıklama alanı: Resim dışındaki siyahlığa tıklanınca kapanması için --}}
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
@endif

{{-- ADVANTAGES --}}
@if(!empty($advantages))
<section class="py-24 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-10">
        <h2 class="text-3xl font-bold text-center text-blue-900 mb-12" data-aos="fade-up">
            {{ __('Key advantages we provide') }}
        </h2>
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-blue-100" data-aos="fade-up" data-aos-delay="100">
            <table class="w-full text-left border-collapse">
                <tbody>
                    @foreach($advantages as $adv)
                    <tr class="{{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                        <td class="p-5 text-gray-600">{{ $adv }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endif

@if($page->content && strip_tags($page->content) !== '')
<section class="py-16 px-4 sm:px-10 max-w-4xl mx-auto">
    <div class="prose prose-blue max-w-none">{!! $page->content !!}</div>
</section>
@endif
@endsection

@push('scripts')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endpush