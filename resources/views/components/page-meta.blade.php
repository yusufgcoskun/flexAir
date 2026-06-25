@php
    use Illuminate\Support\Facades\View;
    $tData = [];
    if (!empty($pageTranslation->data)) {
        $tData = is_string($pageTranslation->data)
            ? json_decode($pageTranslation->data, true)
            : (array)$pageTranslation->data;
    }
    $srcData = is_array($page->data) 
        ? $page->data 
        : json_decode($page->data ?? '{}', true);

    $mt = $tData['meta']['title']       ?? $srcData['meta']['title']       ?? $page->title ?? '';
    $md = $tData['meta']['description'] ?? $srcData['meta']['description'] ?? '';
    $mk = $tData['meta']['keywords']    ?? $srcData['meta']['keywords']    ?? '';
    $ot = $tData['og']['title']         ?? $srcData['og']['title']         ?? $mt;
    $od = $tData['og']['description']   ?? $srcData['og']['description']   ?? $md;
    $oi = $srcData['og']['image'] ?? '';

    // Dışarıdan erişilebilsin diye View'a share et
    View::share('resolvedPageTitle', $mt);
@endphp
@if($md)<meta name="description"        content="{{ $md }}">
@endif
@if($mk)<meta name="keywords"           content="{{ $mk }}">
@endif
<meta property="og:type"               content="website">
<meta property="og:url"                content="{{ url()->current() }}">
@if($ot)<meta property="og:title"       content="{{ $ot }}">
@endif
@if($od)<meta property="og:description" content="{{ $od }}">
@endif
@if($oi)<meta property="og:image"       content="{{ url($oi) }}">
@endif