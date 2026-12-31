@extends('layouts.shop')
@section('title', __('Shop') . ' - FlexAir Technology')

@section('content')
<main class="px-4 py-10 sm:py-12">
    <div class="mx-auto max-w-7xl">
        <div class="mb-8">
            <h1 id="shop-heading" class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">{{ __('All Products') }}</h1>
        </div>

        <p id="shop-message" class="mb-6 hidden rounded-xl px-4 py-3 text-sm" role="status" aria-live="polite"></p>
        <div id="product-list" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3"></div>
    </div>
</main>

<div id="product-dialog" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true" aria-labelledby="detail-name">
    <div class="relative max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl sm:p-8">
        <button id="close-dialog" type="button" class="absolute right-3 top-3 rounded-full px-2.5 py-0.5 text-2xl text-slate-500 hover:bg-slate-100 cursor-pointer" aria-label="Close">&times;</button>
        <img id="detail-image" class="mb-6 hidden max-h-80 w-full rounded-2xl bg-slate-100 object-contain" alt="">
        <p id="detail-category" class="mb-1 hidden text-xs font-semibold uppercase tracking-wider text-blue-600"></p>
        <h2 id="detail-name" class="pr-10 text-2xl font-bold text-slate-900"></h2>
        <p id="detail-price" class="mt-2 text-xl font-bold text-blue-700"></p>
        <p id="detail-stock" class="mt-2 text-sm font-semibold"></p>
        <p id="detail-description" class="mt-5 whitespace-pre-line leading-relaxed text-slate-600"></p>
        <div id="detail-specifications" class="mt-5"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const currentLocale = @json($currentLocale ?? 'en');

document.addEventListener('DOMContentLoaded', () => {
    const productList  = document.getElementById('product-list');
    const message      = document.getElementById('shop-message');
    const dialog       = document.getElementById('product-dialog');
    const headingEl    = document.getElementById('shop-heading');

    // Navbar arama elemanları
    const desktopInput = document.getElementById('shop-search-input');
    const mobileInput  = document.getElementById('shop-mobile-search-input');
    const desktopClear = document.getElementById('shop-search-clear');
    const mobileClear  = document.getElementById('shop-mobile-search-clear');
    const desktopForm  = document.getElementById('shop-desktop-search-form');
    const mobileForm   = document.getElementById('shop-mobile-search-form');

    const initialParams    = new URLSearchParams(window.location.search);
    let allProducts        = [];
    let allCategories      = [];
    let activeCategorySlug = initialParams.get('category') || 'all';
    let activeSearchQuery  = (initialParams.get('search') || '').trim();

    function showMessage(text, isError = true) {
        if (isError) {
            showAlert('error', text);
            return;
        }
        message.textContent = text;
        message.className = 'mb-6 rounded-xl px-4 py-3 text-sm bg-blue-50 text-blue-700';
    }

    function hideMessage() {
        message.classList.add('hidden');
    }

    function textElement(tag, text, className) {
        const element = document.createElement(tag);
        element.textContent = text || '';
        element.className = className;
        return element;
    }

    function findCategoryLabel(slug) {
        for (const cat of allCategories) {
            if (cat.slug === slug) return cat.name;
            for (const sub of (cat.children || [])) {
                if (sub.slug === slug) return `${cat.name} › ${sub.name}`;
            }
        }
        return @json(__('All Products'));
    }

    function syncUrlParams() {
        const url = new URL(window.location.href);
        if (activeCategorySlug === 'all') {
            url.searchParams.delete('category');
        } else {
            url.searchParams.set('category', activeCategorySlug);
        }

        if (activeSearchQuery === '') {
            url.searchParams.delete('search');
        } else {
            url.searchParams.set('search', activeSearchQuery);
        }
        window.history.replaceState({}, '', url.toString());
    }

    function updateNavbarActiveCategory(slug) {
        document.querySelectorAll('[data-nav-pill]').forEach(pill => {
            const pillSlug   = pill.dataset.navPill;
            const childSlugs = pill.dataset.childSlugs ? pill.dataset.childSlugs.split(',') : [];
            const isActive   = pillSlug === slug || childSlugs.includes(slug);

            if (pillSlug === 'all') {
                pill.className = `shop-cat-link flex-shrink-0 rounded-lg px-3 py-1.5 text-sm font-semibold transition ${
                    isActive ? 'bg-blue-100/80 text-blue-700' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-600'
                }`;
            } else {
                pill.className = `shop-cat-link inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-sm transition ${
                    isActive ? 'bg-blue-100/80 text-blue-700 font-semibold' : 'font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-600'
                }`;
            }
        });

        headingEl.textContent = slug === 'all' ? @json(__('All Products')) : findCategoryLabel(slug);
    }

    function renderProducts() {
        hideMessage();

        const needle = activeSearchQuery.toLocaleLowerCase(currentLocale);

        const filtered = allProducts.filter(p => {
            const matchesCategory = activeCategorySlug === 'all' ||
                (p.category && (p.category.slug === activeCategorySlug || p.category.parent_slug === activeCategorySlug));

            if (!matchesCategory) return false;
            if (!needle) return true;

            const haystack = [
                p.name || '',
                p.short_description || '',
                p.category?.name || '',
                p.category?.parent_name || ''
            ].join(' ').toLocaleLowerCase(currentLocale);

            return haystack.includes(needle);
        });

        productList.replaceChildren();

        if (!filtered.length) {
            const emptyText = activeSearchQuery
                ? @json(__('No matching products found.'))
                : @json(__('There are no products available right now.'));
            showMessage(emptyText, false);
            return;
        }

        productList.replaceChildren(...filtered.map(productCard));
    }

    // Yazdıkça anlık arama (Masaüstü + Mobil senkronize)
    function handleSearchInput(rawVal, sourceEl) {
        activeSearchQuery = (rawVal || '').trim();

        if (desktopInput && sourceEl !== desktopInput) desktopInput.value = rawVal;
        if (mobileInput && sourceEl !== mobileInput)   mobileInput.value  = rawVal;

        desktopClear?.classList.toggle('hidden', activeSearchQuery === '');
        mobileClear?.classList.toggle('hidden', activeSearchQuery === '');

        syncUrlParams();
        renderProducts();
    }

    [desktopForm, mobileForm].forEach(form => {
        form?.addEventListener('submit', e => {
            e.preventDefault();
            document.getElementById('shop-mobile-menu')?.classList.add('hidden');
        });
    });

    [desktopInput, mobileInput].forEach(inp => {
        inp?.addEventListener('input', function () {
            handleSearchInput(this.value, this);
        });
    });

    [desktopClear, mobileClear].forEach(btn => {
        btn?.addEventListener('click', () => {
            handleSearchInput('', null);
            if (desktopInput && desktopInput.offsetParent !== null) desktopInput.focus();
        });
    });

    // Kategori tıklamaları (Arama metni varsa koruyarak anında filtreler)
    document.querySelectorAll('.shop-cat-link').forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();
            activeCategorySlug = link.dataset.categorySlug || 'all';

            syncUrlParams();

            document.getElementById('all-cats-panel')?.classList.add('hidden');
            document.getElementById('shop-mobile-menu')?.classList.add('hidden');

            updateNavbarActiveCategory(activeCategorySlug);
            renderProducts();
        });
    });

    function productCard(product) {
        const card = document.createElement('article');
        card.className = 'overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg flex flex-col';

        if (product.cover && product.cover.thumb_url) {
            const image = document.createElement('img');
            image.src = product.cover.thumb_url;
            image.alt = product.cover.alt_text || product.name;
            image.loading = 'lazy';
            image.className = 'h-56 w-full bg-slate-100 object-cover';
            card.append(image);
        } else {
            const placeholder = document.createElement('div');
            placeholder.className = 'flex h-56 items-center justify-center bg-slate-100 text-slate-400';
            placeholder.textContent = @json(__('No product image'));
            card.append(placeholder);
        }

        const content = document.createElement('div');
        content.className = 'p-5 flex-1 flex flex-col justify-between';

        const top = document.createElement('div');
        if (product.category && product.category.name) {
            const catLabel = product.category.parent_name
                ? `${product.category.parent_name} › ${product.category.name}`
                : product.category.name;
            top.append(textElement('span', catLabel, 'mb-1.5 inline-block text-xs font-semibold uppercase tracking-wider text-blue-600'));
        }
        top.append(textElement('h2', product.name, 'text-xl font-bold text-slate-900'));
        top.append(textElement('p', product.short_description, 'mt-2 min-h-12 text-sm leading-relaxed text-slate-600'));
        content.append(top);

        const bottom = document.createElement('div');
        const footer = document.createElement('div');
        footer.className = 'mt-5 flex items-center justify-between gap-3';
        footer.append(textElement('span', product.price_formatted, 'text-lg font-bold text-blue-700'));
        const button = textElement('button', @json(__('View details')), 'rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 cursor-pointer');
        button.type = 'button';
        button.addEventListener('click', () => loadDetails(product.slug));
        footer.append(button);
        bottom.append(footer);
        bottom.append(textElement('p', product.in_stock ? @json(__('In stock')) : @json(__('Out of stock')), `mt-3 text-xs font-semibold ${product.in_stock ? 'text-green-700' : 'text-slate-500'}`));
        content.append(bottom);

        card.append(content);
        return card;
    }

    async function loadDetails(slug) {
        try {
            const response = await fetch(`/api/shop/products/${encodeURIComponent(slug)}?locale=${encodeURIComponent(currentLocale)}`, {
                headers: {'Accept': 'application/json'}
            });
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Product details could not be loaded.');
            }

            const product = data.product;
            const image = document.getElementById('detail-image');
            const detailImage = product.images && product.images[0] ? product.images[0].medium_url : null;
            image.classList.toggle('hidden', !detailImage);
            image.src = detailImage || '';
            image.alt = product.images && product.images[0] ? product.images[0].alt_text || product.name : product.name;

            const catEl = document.getElementById('detail-category');
            if (product.category && product.category.name) {
                catEl.textContent = product.category.parent_name
                    ? `${product.category.parent_name} › ${product.category.name}`
                    : product.category.name;
                catEl.classList.remove('hidden');
            } else {
                catEl.classList.add('hidden');
            }

            document.getElementById('detail-name').textContent = product.name;
            document.getElementById('detail-price').textContent = product.price_formatted;
            document.getElementById('detail-stock').textContent = product.in_stock ? @json(__('In stock')) : @json(__('Out of stock'));
            document.getElementById('detail-stock').className = `mt-2 text-sm font-semibold ${product.in_stock ? 'text-green-700' : 'text-slate-500'}`;
            document.getElementById('detail-description').textContent = product.description || product.short_description || '';

            const specifications = document.getElementById('detail-specifications');
            specifications.replaceChildren();
            if (product.specifications && Object.keys(product.specifications).length) {
                specifications.append(textElement('h3', @json(__('Specifications')), 'mb-2 font-semibold text-slate-900'));
                const list = document.createElement('dl');
                list.className = 'divide-y divide-slate-100 rounded-xl border border-slate-200 px-4';
                Object.entries(product.specifications).forEach(([name, value]) => {
                    const row = document.createElement('div');
                    row.className = 'grid grid-cols-2 gap-4 py-3 text-sm';
                    row.append(textElement('dt', name, 'font-medium text-slate-600'));
                    row.append(textElement('dd', String(value), 'text-slate-900'));
                    list.append(row);
                });
                specifications.append(list);
            }
            dialog.classList.remove('hidden');
            dialog.classList.add('flex');
        } catch (error) {
            showMessage(error.message);
        }
    }

    document.getElementById('close-dialog').addEventListener('click', () => {
        dialog.classList.add('hidden');
        dialog.classList.remove('flex');
    });
    dialog.addEventListener('click', event => {
        if (event.target === dialog) {
            dialog.classList.add('hidden');
            dialog.classList.remove('flex');
        }
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            dialog.classList.add('hidden');
            dialog.classList.remove('flex');
        }
    });

    fetch(`/api/shop/products?locale=${encodeURIComponent(currentLocale)}`, {headers: {'Accept': 'application/json'}})
        .then(async response => {
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Products could not be loaded.');
            }
            allProducts   = Array.isArray(data.products) ? data.products : [];
            allCategories = Array.isArray(data.categories) ? data.categories : [];
            updateNavbarActiveCategory(activeCategorySlug);
            renderProducts();
        })
        .catch(error => showMessage(error.message));
});
</script>
@endpush