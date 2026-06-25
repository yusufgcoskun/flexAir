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