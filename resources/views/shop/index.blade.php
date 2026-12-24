@extends('layouts.frontend')

@section('title', 'Shop - FlexAir Technology')

@section('content')
<main class="min-h-[70vh] bg-slate-50 px-4 py-12 sm:py-16">
    <div class="mx-auto max-w-7xl">
        <div class="mb-10 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="font-semibold uppercase tracking-widest text-blue-600">FlexAir Technology</p>
                <h1 class="mt-2 text-4xl font-bold tracking-tight text-slate-900">Shop</h1>
                <p class="mt-2 text-slate-600">Browse our products, {{ $customer->name }}.</p>
            </div>
            <button id="logout-button" type="button" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 font-semibold text-slate-700 transition hover:bg-slate-100">Sign out</button>
        </div>

        <p id="shop-message" class="mb-6 hidden rounded-xl px-4 py-3 text-sm" role="status" aria-live="polite"></p>
        <div id="product-list" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3"></div>
    </div>
</main>

<div id="product-dialog" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true" aria-labelledby="detail-name">
    <div class="relative max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl sm:p-8">
        <button id="close-dialog" type="button" class="absolute right-4 top-4 rounded-full px-3 py-1 text-2xl text-slate-500 hover:bg-slate-100" aria-label="Close">&times;</button>
        <img id="detail-image" class="mb-6 hidden max-h-80 w-full rounded-2xl bg-slate-100 object-contain" alt="">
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
    const productList = document.getElementById('product-list');
    const message = document.getElementById('shop-message');
    const dialog = document.getElementById('product-dialog');

    function showMessage(text, isError = true) {
        message.textContent = text;
        message.className = `mb-6 rounded-xl px-4 py-3 text-sm ${isError ? 'bg-red-50 text-red-700' : 'bg-blue-50 text-blue-700'}`;
    }

    function textElement(tag, text, className) {
        const element = document.createElement(tag);
        element.textContent = text || '';
        element.className = className;
        return element;
    }

    function productCard(product) {
        const card = document.createElement('article');
        card.className = 'overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg';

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
            placeholder.textContent = 'No product image';
            card.append(placeholder);
        }

        const content = document.createElement('div');
        content.className = 'p-5';
        content.append(textElement('h2', product.name, 'text-xl font-bold text-slate-900'));
        content.append(textElement('p', product.short_description, 'mt-2 min-h-12 text-sm leading-relaxed text-slate-600'));

        const footer = document.createElement('div');
        footer.className = 'mt-5 flex items-center justify-between gap-3';
        footer.append(textElement('span', product.price_formatted, 'text-lg font-bold text-blue-700'));
        const button = textElement('button', 'View details', 'rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700');
        button.type = 'button';
        button.addEventListener('click', () => loadDetails(product.slug));
        footer.append(button);
        content.append(footer);
        content.append(textElement('p', product.in_stock ? 'In stock' : 'Out of stock', `mt-3 text-xs font-semibold ${product.in_stock ? 'text-green-700' : 'text-slate-500'}`));
        card.append(content);
        return card;
    }

    async function loadDetails(slug) {
        try {
            const response = await fetch(`/api/shop/products/${encodeURIComponent(slug)}?locale=${encodeURIComponent(currentLocale)}`, {
                headers: {'Accept': 'application/json'}
            })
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
            document.getElementById('detail-name').textContent = product.name;
            document.getElementById('detail-price').textContent = product.price_formatted;
            document.getElementById('detail-stock').textContent = product.in_stock ? 'In stock' : 'Out of stock';
            document.getElementById('detail-stock').className = `mt-2 text-sm font-semibold ${product.in_stock ? 'text-green-700' : 'text-slate-500'}`;
            document.getElementById('detail-description').textContent = product.description || product.short_description || '';

            const specifications = document.getElementById('detail-specifications');
            specifications.replaceChildren();
            if (product.specifications && Object.keys(product.specifications).length) {
                specifications.append(textElement('h3', 'Specifications', 'mb-2 font-semibold text-slate-900'));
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

    document.getElementById('logout-button').addEventListener('click', async () => {
        try {
            const response = await fetch('/api/customer/logout', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {'Accept': 'application/json'}
            });
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Sign out could not be completed.');
            }
            window.location.assign(@json($currentLocale === 'en' ? '/shop/login' : '/' . $currentLocale . '/shop/login'));
        } catch (error) {
            showMessage(error.message);
        }
    });

    fetch(`/api/shop/products?locale=${encodeURIComponent(currentLocale)}`, {headers: {'Accept': 'application/json'}})
        .then(async response => {
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Products could not be loaded.');
            }
            if (!data.products.length) {
                showMessage('There are no products available right now.', false);
                return;
            }
            productList.replaceChildren(...data.products.map(productCard));
        })
        .catch(error => showMessage(error.message));
});
</script>
@endpush
