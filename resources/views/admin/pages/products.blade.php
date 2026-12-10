@extends('admin.layouts.app')
@section('title', 'Products')
@section('content')

<div class="flex">
    <div class="flex-1 p-6">
        <div class="p-6">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center justify-between mb-4">
                <h2 class="text-xl font-bold">Products</h2>

                <a href="/admin/products/create"
                   class="bg-blue-500 text-white px-4 py-2 rounded text-center">
                    + Add New Product
                </a>
            </div>

            <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200" id="productTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Image</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Product</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Price</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Stock</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white"></tbody>
                </table>
            </div>

        </div>
    </div>
</div>

@include('components.alert')

<script>
const API = '/api/products';

function showAlert(type, message) {
    if (Array.isArray(message)) {
        message.forEach(msg => showAlert(type, msg));
        return;
    }

    const container = document.getElementById('alertContainer');
    if (!container) return;

    const options = {
        success: { bg: 'bg-green-50', border: 'border-green-200', text: 'text-green-700', icon: '✓' },
        error: { bg: 'bg-red-50', border: 'border-red-200', text: 'text-red-700', icon: '⚠' },
        info: { bg: 'bg-blue-50', border: 'border-blue-200', text: 'text-blue-700', icon: 'ℹ' },
    };

    const selected = options[type] || options.info;
    const alertBox = document.createElement('div');
    alertBox.className = `rounded-xl border p-4 shadow-lg ${selected.bg} ${selected.border} ${selected.text} flex items-start gap-3 opacity-0 transform transition-all duration-300`;
    alertBox.innerHTML = `
        <span class="text-lg font-bold mt-0.5">${selected.icon}</span>
        <div class="text-sm leading-relaxed">${esc(message)}</div>
    `;

    container.classList.remove('hidden');
    container.appendChild(alertBox);
    requestAnimationFrame(() => alertBox.classList.remove('opacity-0'));

    const timer = setTimeout(() => {
        alertBox.classList.add('opacity-0');
        setTimeout(() => {
            alertBox.remove();
            if (!container.children.length) {
                container.classList.add('hidden');
            }
        }, 200);
    }, 4000);

    alertBox.addEventListener('mouseenter', () => clearTimeout(timer));
}

function parseApiError(result) {
    if (!result) return ['An unknown error occurred.'];
    if (typeof result === 'string') return [result];
    if (result.message && !result.errors) return [result.message];
    if (result.error && !result.errors) return [result.error];
    if (result.errors) {
        return Object.values(result.errors).flat();
    }
    return ['An unknown error occurred.'];
}

async function showConfirm({ title = 'Confirm', message = 'Are you sure you want to perform this action?', confirmText = 'Yes', cancelText = 'Cancel' } = {}) {
    const overlay = document.getElementById('confirmContainer');
    document.getElementById('confirmTitle').textContent = title;
    document.getElementById('confirmMessage').textContent = message;
    document.getElementById('confirmOk').textContent = confirmText;
    document.getElementById('confirmCancel').textContent = cancelText;

    overlay.classList.remove('hidden');

    return new Promise(resolve => {
        window.confirmResolve = resolve;
    });
}

function hideConfirm(result) {
    const overlay = document.getElementById('confirmContainer');
    overlay.classList.add('hidden');

    if (window.confirmResolve) {
        window.confirmResolve(result);
        window.confirmResolve = null;
    }
}

// Kullanıcıdan gelen metni HTML'e basmadan önce temizler
function esc(value) {
    return String(value ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[c]));
}

function money(pence) {
    return '£' + (pence / 100).toFixed(2);
}

async function getProducts() {
    const res = await fetch(API, {
        credentials: 'include',
        headers: { 'Accept': 'application/json' }
    });

    if (!res.ok) {
        showAlert('error', parseApiError(await res.json().catch(() => null)));
        return;
    }

    const products = await res.json();
    const tbody = document.querySelector('#productTable tbody');

    if (!products.length) {
        tbody.innerHTML = `<tr><td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">No products yet.</td></tr>`;
        return;
    }

    tbody.innerHTML = products.map(p => {
        const cover = p.images && p.images.length ? p.images[0] : null;
        const low   = p.low_stock_threshold !== null && p.stock_on_hand <= p.low_stock_threshold;
        const stockClass = p.stock_on_hand <= 0 ? 'text-red-600 font-semibold'
                         : low ? 'text-yellow-600 font-semibold' : 'text-gray-700';

        return `
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3">
                    ${cover
                        ? `<img src="${esc(cover.thumb_url)}" alt="${esc(cover.alt_text || p.name)}" class="h-14 w-14 rounded-lg border border-gray-200 object-cover">`
                        : `<div class="flex h-14 w-14 items-center justify-center rounded-lg border border-dashed border-gray-300 text-xs text-gray-400">No image</div>`}
                </td>
                <td class="px-4 py-3 text-sm text-gray-700">
                    <div class="font-semibold">${esc(p.name)}</div>
                    <div class="text-xs text-gray-500">${esc(p.sku)} · ${p.images_count} image(s)</div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">${money(p.price_pence)}</td>
                <td class="px-4 py-3 whitespace-nowrap text-sm ${stockClass}">${p.stock_on_hand}</td>
                <td class="px-4 py-3 whitespace-nowrap text-sm">
                    <button onclick="toggleActive(${p.id}, ${p.is_active})"
                        class="rounded-full px-3 py-1 text-xs font-semibold transition ${p.is_active ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-200 text-gray-600 hover:bg-gray-300'}">
                        ${p.is_active ? 'Active' : 'Inactive'}
                    </button>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-sm text-center">
                    <a href="/admin/products/${p.id}/edit"
                       class="inline-flex items-center justify-center rounded-md bg-yellow-500 px-3 py-1 text-sm font-medium text-white hover:bg-yellow-600 transition">
                        Edit
                    </a>
                    <button onclick="deleteProduct(${p.id})"
                        class="inline-flex items-center justify-center rounded-md bg-red-500 px-3 py-1 text-sm font-medium text-white hover:bg-red-600 transition">
                        Delete
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}

async function toggleActive(id, current) {
    const res = await fetch(`${API}/${id}`, {
        method: 'PATCH',
        credentials: 'include',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ is_active: !current })
    });
    const result = await res.json();

    if (!res.ok) {
        showAlert('error', parseApiError(result));
        return;
    }

    showAlert('success', current ? 'Product deactivated.' : 'Product activated.');
    getProducts();
}

async function deleteProduct(id) {
    const confirmed = await showConfirm({
        title: 'Silme Onayı',
        message: 'Bu ürünü silmek istediğine emin misin?',
        confirmText: 'Sil',
        cancelText: 'Vazgeç'
    });

    if (!confirmed) return;

    const res = await fetch(`${API}/${id}`, {
        method: 'DELETE',
        credentials: 'include',
        headers: { 'Accept': 'application/json' }
    });
    const result = await res.json();

    if (!res.ok) {
        showAlert('error', parseApiError(result));
        return;
    }

    showAlert('success', result.message || 'Product deleted.');
    getProducts();
}

getProducts();
</script>

@endsection