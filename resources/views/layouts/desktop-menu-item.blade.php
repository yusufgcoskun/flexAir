{{-- resources/views/layouts/desktop-menu-item.blade.php --}}
@php
    $currentLocale = $currentLocale ?? 'en';
    $link   = menuLink($item, $currentLocale);
    $active = isMenuActive($item, $currentPath);
    $hasChildren = $item->children->where('is_active', true)->count() > 0;

    // Çevrilmiş başlık varsa onu kullan, yoksa orijinal title
    $displayTitle = $item->translations?->firstWhere('locale', $currentLocale)->title
        ?? $item->title;
@endphp

@if($hasChildren)
{{-- app.js'teki '.desktop-sub-wrap / .desktop-sub-trigger / .desktop-sub-panel'
     class'ları burada kullanılıyor — JS, mouseenter/mouseleave ile timer bazlı
     açma/kapama yapıyor ve nested (sub-of-sub) panelleri de doğru yönetiyor. --}}
<div class="desktop-sub-wrap relative">
    <button type="button" class="desktop-sub-trigger flex items-center justify-between w-full px-5 py-2.5 text-sm transition-colors
        {{ $active ? 'text-blue-600 font-semibold bg-blue-50' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
        <span>{{ $displayTitle }}</span>
        <svg class="w-3.5 h-3.5 ml-2 -mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </button>

    {{-- Nested dropdown SOLA açılır — başlangıçta 'hidden', JS mouseenter ile gösteriyor --}}
    <div class="desktop-sub-panel hidden absolute right-full top-0 -mt-2 min-w-[200px] z-50">
        <div class="bg-white border border-gray-100 rounded-xl shadow-xl py-2 mr-1">
            @foreach($item->children->where('is_active', true)->sortBy('order') as $child)
                @include('layouts.desktop-menu-item', [
                    'item'          => $child,
                    'currentPath'   => $currentPath,
                    'depth'         => $depth + 1,
                    'currentLocale' => $currentLocale,
                ])
            @endforeach
        </div>
    </div>
</div>
@else
<a href="{{ $link }}" class="block px-5 py-2.5 text-sm transition-colors
    {{ $active ? 'text-blue-600 font-semibold bg-blue-50' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
    {{ $displayTitle }}
</a>
@endif