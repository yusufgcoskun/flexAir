{{-- resources/views/layouts/desktop-menu-item.blade.php --}}
@php
    $link   = menuLink($item);
    $active = isMenuActive($item, $currentPath);
    $hasChildren = $item->children->where('is_active', true)->count() > 0;
@endphp

@if($hasChildren)
<div class="relative group/sub">
    <button class="flex items-center justify-between w-full px-5 py-2.5 text-sm transition-colors
        {{ $active ? 'text-blue-600 font-semibold bg-blue-50' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
        <span>{{ $item->title }}</span>
        <svg class="w-3.5 h-3.5 ml-2 -mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </button>
    
    {{-- Nested dropdown SOLA açılır --}}
    <div class="absolute right-full top-0 -mt-2 min-w-[200px] opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible transition-all duration-200 -translate-x-1 group-hover/sub:translate-x-0 z-50">
        <div class="bg-white border border-gray-100 rounded-xl shadow-xl py-2 mr-1">
            @foreach($item->children->where('is_active', true)->sortBy('order') as $child)
                @include('layouts.desktop-menu-item', ['item' => $child, 'currentPath' => $currentPath, 'depth' => $depth + 1])
            @endforeach
        </div>
    </div>
</div>
@else
<a href="{{ $link }}" class="block px-5 py-2.5 text-sm transition-colors
    {{ $active ? 'text-blue-600 font-semibold bg-blue-50' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
    {{ $item->title }}
</a>
@endif