{{-- resources/views/layouts/mobile-menu-item.blade.php --}}
@php
    $currentLocale = $currentLocale ?? 'en';
    $link        = menuLink($item, $currentLocale);
    $hasChildren = $item->children->where('is_active', true)->count() > 0;
    $uid         = 'mob_' . $item->id;
    $indent      = $depth * 16;
@endphp

@if($hasChildren)
<div class="mobile-submenu-wrap">
    <button type="button"
        onclick="toggleMobileSubmenu('{{ $uid }}')"
        id="btn_{{ $uid }}"
        style="padding-left: {{ 8 + $indent }}px"
        class="mobile-submenu-btn flex items-center justify-between w-full py-2.5 border-b border-gray-50 font-medium focus:outline-none
            {{ $active ? 'text-blue-600' : 'text-gray-600 hover:text-blue-600' }}">
        <span>{{ $item->title }}</span>
        <svg id="chev_{{ $uid }}" class="w-4 h-4 transition-transform duration-200 flex-shrink-0"
             fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>
    <div id="{{ $uid }}" class="mobile-sub overflow-hidden" style="max-height:0; opacity:0; transition: max-height 0.35s ease, opacity 0.3s ease;">
        @foreach($item->children->where('is_active', true)->sortBy('order') as $child)
            @php $childActive = isMenuActive($child, $currentPath); @endphp
            @include('layouts.mobile-menu-item', [
                'item'        => $child,
                'currentPath' => $currentPath,
                'active'      => $childActive,
                'depth'       => $depth + 1,
                'currentLocale' => $currentLocale,
            ])
        @endforeach
    </div>
</div>
@else
<a href="{{ $link }}"
   style="padding-left: {{ 8 + $indent }}px"
   class="mobile-nav-link block py-2.5 border-b border-gray-50 font-medium
       {{ $active ? 'mobile-active' : 'text-gray-600 hover:text-blue-600' }}">
    {{ $item->title }}
</a>
@endif