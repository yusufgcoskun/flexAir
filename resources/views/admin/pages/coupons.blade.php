@extends('admin.layouts.app')
@section('title', 'Coupons')
@section('content')
@include('admin.components.pagination')

<div class="flex">
    <div class="flex-1 p-6">
        <div class="p-6">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center justify-between mb-4">
                <div>
                    <h2 class="text-xl font-bold">Shop Coupons</h2>
                    <p class="text-sm text-gray-500">Create discount codes, set expiry dates, and track customer redemptions.</p>
                </div>

                <button onclick="openCouponModal()"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-center transition">
                    + Add New Coupon
                </button>
            </div>

            {{-- Filters --}}
            <div class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-center">
                <input id="filterSearch" type="search" placeholder="Search by coupon code or description"
                    class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200 lg:flex-1" />

                <select id="filterStatus"
                    class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200 lg:w-48">
                    <option value="">All statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="expired">Expired</option>
                </select>

                <button type="button" onclick="clearFilters()"
                    class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-100">
                    Clear
                </button>
            </div>

            {{-- Coupons Table --}}
            <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200" id="couponTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Coupon</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Discount</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Usage</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Schedule</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white"></tbody>
                </table>
            </div>
            <div id="couponPagination"></div>

        </div>
    </div>
</div>

{{-- CREATE / EDIT COUPON MODAL --}}
<div id="couponModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-40">
    <div style="max-height: 88vh;" class="bg-white rounded-xl shadow-xl w-full max-w-3xl flex flex-col overflow-hidden">

        <div style="flex-shrink: 0;" class="flex items-center justify-between border-b border-gray-200 bg-white px-6 py-4">
            <h2 id="modalTitle" class="text-lg font-bold text-gray-800">Add Coupon</h2>
            <button type="button" onclick="closeCouponModal()"
                class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 text-2xl font-bold leading-none">
                &times;
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-6 space-y-4">
            <input type="hidden" id="couponId">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-sm font-semibold text-gray-700">Coupon Code <span class="text-red-500">*</span></label>
                        <button type="button" onclick="generateRandomCode()" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Generate Code</button>
                    </div>
                    <input id="code" type="text" placeholder="e.g. WELCOME15"
                        oninput="this.value = this.value.toUpperCase()"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-mono uppercase text-gray-800 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Discount Type <span class="text-red-500">*</span></label>
                    <select id="type" onchange="handleTypeChange()"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200">
                        <option value="percent">Percentage (%)</option>
                        <option value="fixed">Fixed Amount (£)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label id="valueLabel" class="block text-sm font-semibold text-gray-700 mb-1">Discount (%) <span class="text-red-500">*</span></label>
                    <input id="value" type="number" step="1" min="1" max="100" placeholder="e.g. 15"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Min Order (£) <span class="text-xs font-normal text-gray-400">(Optional)</span></label>
                    <input id="min_order" type="number" step="0.01" min="0" placeholder="0.00"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>

                <div id="maxDiscountWrapper">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Max Discount (£) <span class="text-xs font-normal text-gray-400">(Cap)</span></label>
                    <input id="max_discount" type="number" step="0.01" min="0" placeholder="No cap"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Total Usage Limit <span class="text-xs font-normal text-gray-400">(Blank = unlimited)</span></label>
                    <input id="usage_limit" type="number" min="1" placeholder="Unlimited"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Limit Per Customer</label>
                    <input id="per_user_limit" type="number" min="1" value="1" placeholder="1"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Starts At <span class="text-xs font-normal text-gray-400">(Optional)</span></label>
                    <input id="starts_at" type="datetime-local"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Expires At <span class="text-xs font-normal text-gray-400">(Optional)</span></label>
                    <input id="expires_at" type="datetime-local"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                <input id="description" type="text" placeholder="e.g. New customer welcome offer"
                    class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
            </div>

            {{-- Product Scope (All Products vs Specific Products) --}}
            <div class="space-y-3">
                <label class="block text-sm font-semibold text-gray-700">Which Products Can Use This Coupon?</label>
                <input id="applies_to_all" type="checkbox" checked class="hidden">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <button type="button" id="scopeAllBtn" onclick="setAppliesToAll(true)"
                        class="rounded-xl border-2 border-blue-600 bg-blue-50/60 p-3.5 text-left transition cursor-pointer">
                        <div class="text-sm font-bold text-blue-800">All Products</div>
                        <div class="text-xs text-gray-600 mt-0.5">Works automatically on every product in the store.</div>
                    </button>

                    <button type="button" id="scopeSpecificBtn" onclick="setAppliesToAll(false)"
                        class="rounded-xl border-2 border-gray-200 bg-white p-3.5 text-left transition hover:border-blue-300 cursor-pointer">
                        <div class="text-sm font-bold text-gray-800">Selected Products Only</div>
                        <div class="text-xs text-gray-600 mt-0.5">Choose specific products (or link from the Products page).</div>
                    </button>
                </div>

                {{-- Product Picker (Shown when Selected Products Only is active) --}}
                <div id="productSelectorWrapper" class="hidden rounded-xl border border-blue-200 bg-blue-50/20 p-4 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <label class="text-sm font-semibold text-gray-700">
                            Select Linked Products
                            <span id="selectedProductCount" class="ml-1 text-xs font-semibold text-blue-600">(0 selected)</span>
                        </label>
                        <input id="productPickerSearch" type="search" placeholder="Filter products..."
                            oninput="renderProductPicker()"
                            class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs text-gray-700 outline-none focus:border-blue-300 sm:w-56" />
                    </div>
                    <div id="productPickerList" class="max-h-44 overflow-y-auto divide-y divide-gray-100 border border-gray-200 bg-white rounded-lg"></div>
                </div>
            </div>

            {{-- Rule Checkboxes --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 rounded-xl border border-gray-100 bg-gray-50 p-4">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input id="is_active" type="checkbox" checked class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="text-sm font-medium text-gray-700">Active</span>
                </label>

                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input id="first_order_only" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="text-sm font-medium text-gray-700">First order only</span>
                </label>

                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input id="is_combinable" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="text-sm font-medium text-gray-700">Combinable</span>
                </label>
            </div>

        </div>

        <div style="flex-shrink: 0;" class="flex justify-end gap-2 border-t border-gray-200 bg-gray-50 px-6 py-4">
            <button type="button" onclick="closeCouponModal()" class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                Cancel
            </button>
            <button type="button" id="saveCouponBtn" onclick="saveCoupon()" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                Save
            </button>
        </div>

    </div>
</div>

{{-- USAGE HISTORY MODAL --}}
<div id="usagesModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50">
    <div style="max-height: 85vh;" class="bg-white rounded-xl shadow-xl w-full max-w-2xl flex flex-col overflow-hidden">
        <div class="flex items-center justify-between border-b border-gray-200 bg-white px-6 py-4">
            <h3 id="usagesModalTitle" class="text-lg font-bold text-gray-800">Coupon Redemptions</h3>
            <button type="button" onclick="closeUsagesModal()"
                class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 text-2xl font-bold leading-none">
                &times;
            </button>
        </div>
        <div id="usagesModalBody" class="flex-1 overflow-y-auto p-6"></div>
        <div class="flex justify-end border-t border-gray-200 bg-gray-50 px-6 py-3">
            <button type="button" onclick="closeUsagesModal()" class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                Close
            </button>
        </div>
    </div>
</div>

@include('components.alert')

<script>
const API = '/api/products/coupons';
const PRODUCTS_API = '/api/products';

let editMode = false;
let coupons = [];
let allProducts = [];
let selectedProductIds = new Set();
let currentPage = 1;
let searchTimer;
const filters = { search: '', status: '' };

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
        <div class="text-sm leading-relaxed">${message}</div>
    `;

    container.classList.remove('hidden');
    container.appendChild(alertBox);
    requestAnimationFrame(() => alertBox.classList.remove('opacity-0'));

    let remaining = 4000;
    let startTime = Date.now();

    const removeAlert = () => {
        alertBox.classList.add('opacity-0');
        setTimeout(() => {
            alertBox.remove();
            if (!container.children.length) {
                container.classList.add('hidden');
            }
        }, 200);
    };

    let timer = setTimeout(removeAlert, remaining);

    alertBox.addEventListener('mouseenter', () => {
        clearTimeout(timer);
        remaining -= Date.now() - startTime;
    });

    alertBox.addEventListener('mouseleave', () => {
        startTime = Date.now();
        timer = setTimeout(removeAlert, Math.max(remaining, 0));
    });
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

function esc(value) {
    return String(value ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[c]));
}

function money(pence) {
    return '£' + (pence / 100).toFixed(2);
}

function formatDateTime(iso) {
    if (!iso) return '—';
    const d = new Date(iso);
    if (isNaN(d.getTime())) return '—';
    return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
}

function toDatetimeLocalValue(iso) {
    if (!iso) return '';
    const d = new Date(iso);
    if (isNaN(d.getTime())) return '';
    const pad = n => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
}

function generateRandomCode() {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    let suffix = '';
    for (let i = 0; i < 6; i++) {
        suffix += chars[Math.floor(Math.random() * chars.length)];
    }
    document.getElementById('code').value = `FLEX-${suffix}`;
}

async function copyCode(code) {
    try {
        await navigator.clipboard.writeText(code);
        showAlert('info', `Copied "${code}" to clipboard.`);
    } catch (_) {}
}

/* ==================== PRODUCT PICKER ==================== */

async function loadProductsForPicker() {
    const res = await fetch(PRODUCTS_API, {
        credentials: 'include',
        headers: { 'Accept': 'application/json' }
    });
    if (!res.ok) return;
    allProducts = await res.json();
    renderProductPicker();
}

function setAppliesToAll(isAll) {
    document.getElementById('applies_to_all').checked = isAll;
    toggleProductSelector();
}

function toggleProductSelector() {
    const appliesToAll = document.getElementById('applies_to_all').checked;
    const allBtn  = document.getElementById('scopeAllBtn');
    const specBtn = document.getElementById('scopeSpecificBtn');

    if (allBtn && specBtn) {
        allBtn.className = appliesToAll
            ? 'rounded-xl border-2 border-blue-600 bg-blue-50/60 p-3.5 text-left transition cursor-pointer'
            : 'rounded-xl border-2 border-gray-200 bg-white p-3.5 text-left transition hover:border-blue-300 cursor-pointer';
        specBtn.className = !appliesToAll
            ? 'rounded-xl border-2 border-blue-600 bg-blue-50/60 p-3.5 text-left transition cursor-pointer'
            : 'rounded-xl border-2 border-gray-200 bg-white p-3.5 text-left transition hover:border-blue-300 cursor-pointer';
    }

    document.getElementById('productSelectorWrapper').classList.toggle('hidden', appliesToAll);
    if (!appliesToAll) {
        loadProductsForPicker();
    }
}

function togglePickedProduct(id, checked) {
    if (checked) {
        selectedProductIds.add(id);
    } else {
        selectedProductIds.delete(id);
    }
    document.getElementById('selectedProductCount').textContent = `(${selectedProductIds.size} selected)`;
}

function renderProductPicker() {
    const listEl = document.getElementById('productPickerList');
    const q = document.getElementById('productPickerSearch').value.trim().toLowerCase();
    document.getElementById('selectedProductCount').textContent = `(${selectedProductIds.size} selected)`;

    if (!allProducts.length) {
        listEl.innerHTML = `<div class="p-3 text-xs text-gray-500 text-center">No products available.</div>`;
        return;
    }

    const filtered = allProducts.filter(p =>
        q === '' || p.name.toLowerCase().includes(q) || p.sku.toLowerCase().includes(q)
    );

    if (!filtered.length) {
        listEl.innerHTML = `<div class="p-3 text-xs text-gray-500 text-center">No matching products.</div>`;
        return;
    }

    listEl.innerHTML = filtered.map(p => {
        const checked = selectedProductIds.has(p.id) ? 'checked' : '';
        return `
            <label class="flex items-center justify-between px-3 py-2 hover:bg-gray-50 cursor-pointer text-sm">
                <span class="flex items-center gap-2.5">
                    <input type="checkbox" ${checked} onchange="togglePickedProduct(${p.id}, this.checked)"
                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="font-medium text-gray-700">${esc(p.name)}</span>
                    <span class="text-xs text-gray-400 font-mono">${esc(p.sku)}</span>
                </span>
                <span class="text-xs font-semibold text-gray-600">${money(p.price_pence)}</span>
            </label>
        `;
    }).join('');
}

/* ==================== MODAL CONTROLS ==================== */

function handleTypeChange() {
    const type = document.getElementById('type').value;
    const valueInput = document.getElementById('value');
    const valueLabel = document.getElementById('valueLabel');
    const maxWrapper = document.getElementById('maxDiscountWrapper');

    if (type === 'percent') {
        valueLabel.innerHTML = 'Discount (%) <span class="text-red-500">*</span>';
        valueInput.step = '1';
        valueInput.min  = '1';
        valueInput.max  = '100';
        valueInput.placeholder = 'e.g. 15';
        maxWrapper.classList.remove('opacity-40');
        document.getElementById('max_discount').disabled = false;
    } else {
        valueLabel.innerHTML = 'Discount (£) <span class="text-red-500">*</span>';
        valueInput.step = '0.01';
        valueInput.min  = '0.01';
        valueInput.removeAttribute('max');
        valueInput.placeholder = 'e.g. 10.00';
        document.getElementById('max_discount').value = '';
        document.getElementById('max_discount').disabled = true;
        maxWrapper.classList.add('opacity-40');
    }
}

function resetCouponForm() {
    document.getElementById('couponId').value = '';
    document.getElementById('code').value = '';
    document.getElementById('type').value = 'percent';
    document.getElementById('value').value = '';
    document.getElementById('min_order').value = '';
    document.getElementById('max_discount').value = '';
    document.getElementById('usage_limit').value = '';
    document.getElementById('per_user_limit').value = '1';
    document.getElementById('starts_at').value = '';
    document.getElementById('expires_at').value = '';
    document.getElementById('description').value = '';
    document.getElementById('is_active').checked = true;
    document.getElementById('first_order_only').checked = false;
    document.getElementById('is_combinable').checked = false;
    document.getElementById('applies_to_all').checked = true;
    document.getElementById('productPickerSearch').value = '';
    selectedProductIds = new Set();
    handleTypeChange();
    toggleProductSelector();
}

function showCouponModal() {
    const modal = document.getElementById('couponModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    modal.querySelector('.overflow-y-auto').scrollTop = 0;
}

function openCouponModal() {
    editMode = false;
    resetCouponForm();
    document.getElementById('modalTitle').innerText = 'Add Coupon';
    showCouponModal();
}

function closeCouponModal() {
    const modal = document.getElementById('couponModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function closeUsagesModal() {
    const modal = document.getElementById('usagesModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.getElementById('couponModal').addEventListener('click', function (e) {
    if (e.target === this) closeCouponModal();
});
document.getElementById('usagesModal').addEventListener('click', function (e) {
    if (e.target === this) closeUsagesModal();
});
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        if (!document.getElementById('usagesModal').classList.contains('hidden')) {
            closeUsagesModal();
        } else if (!document.getElementById('couponModal').classList.contains('hidden')) {
            closeCouponModal();
        }
    }
});

function editCoupon(id) {
    const c = coupons.find(item => item.id === id);
    if (!c) return;

    editMode = true;
    resetCouponForm();

    document.getElementById('modalTitle').innerText = 'Edit Coupon';
    document.getElementById('couponId').value = c.id;
    document.getElementById('code').value = c.code ?? '';
    document.getElementById('type').value = c.type ?? 'percent';
    handleTypeChange();

    document.getElementById('value').value = c.type === 'fixed'
        ? (c.value / 100).toFixed(2)
        : c.value;

    document.getElementById('min_order').value = c.min_order_pence != null ? (c.min_order_pence / 100).toFixed(2) : '';
    document.getElementById('max_discount').value = (c.type === 'percent' && c.max_discount_pence != null)
        ? (c.max_discount_pence / 100).toFixed(2)
        : '';

    document.getElementById('usage_limit').value = c.usage_limit ?? '';
    document.getElementById('per_user_limit').value = c.per_user_limit ?? 1;
    document.getElementById('starts_at').value = toDatetimeLocalValue(c.starts_at);
    document.getElementById('expires_at').value = toDatetimeLocalValue(c.expires_at);
    document.getElementById('description').value = c.description ?? '';
    document.getElementById('is_active').checked = Boolean(c.is_active);
    document.getElementById('first_order_only').checked = Boolean(c.first_order_only);
    document.getElementById('is_combinable').checked = Boolean(c.is_combinable);
    document.getElementById('applies_to_all').checked = Boolean(c.applies_to_all);

    selectedProductIds = new Set((c.products || []).map(p => p.id));
    toggleProductSelector();
    showCouponModal();
}

/* ==================== USAGE HISTORY ==================== */

async function viewUsages(id) {
    const bodyEl  = document.getElementById('usagesModalBody');
    const titleEl = document.getElementById('usagesModalTitle');
    const modal   = document.getElementById('usagesModal');

    bodyEl.innerHTML = `<div class="py-8 text-center text-sm text-gray-500">Loading usage history...</div>`;
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    const res = await fetch(`${API}/${id}`, {
        credentials: 'include',
        headers: { 'Accept': 'application/json' }
    });
    const coupon = await res.json().catch(() => null);

    if (!res.ok || !coupon) {
        bodyEl.innerHTML = `<div class="py-6 text-center text-sm text-red-600">Failed to load usage details.</div>`;
        return;
    }

    titleEl.textContent = `Redemptions — ${coupon.code}`;
    const usages = coupon.usages || [];

    if (!usages.length) {
        bodyEl.innerHTML = `<div class="py-8 text-center text-sm text-gray-500">No customers have redeemed this coupon yet.</div>`;
        return;
    }

    bodyEl.innerHTML = `
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Customer</th>
                    <th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Saved</th>
                    <th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Order</th>
                    <th class="px-3 py-2 text-left text-xs font-semibold uppercase text-gray-500">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                ${usages.map(u => `
                    <tr>
                        <td class="px-3 py-2.5">
                            <div class="font-medium text-gray-800">${esc(u.customer?.name || 'Deleted customer')}</div>
                            <div class="text-xs text-gray-500">${esc(u.customer?.email || '')}</div>
                        </td>
                        <td class="px-3 py-2.5 font-semibold text-green-700">${money(u.discount_pence)}</td>
                        <td class="px-3 py-2.5 text-gray-600">${u.order_id ? '#' + u.order_id : '—'}</td>
                        <td class="px-3 py-2.5 text-xs text-gray-500">${formatDateTime(u.created_at)}</td>
                    </tr>
                `).join('')}
            </tbody>
        </table>
    `;
}

/* ==================== LIST, SAVE, DELETE ==================== */

function buildListUrl(page) {
    const params = new URLSearchParams({ page });
    Object.entries(filters).forEach(([k, v]) => {
        if (v !== '') params.set(k, v);
    });
    return `${API}?${params.toString()}`;
}

function hasActiveFilters() {
    return Object.values(filters).some(v => v !== '');
}

function clearFilters() {
    filters.search = '';
    filters.status = '';
    document.getElementById('filterSearch').value = '';
    document.getElementById('filterStatus').value = '';
    getCoupons(1);
}

document.getElementById('filterSearch').addEventListener('input', e => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        filters.search = e.target.value.trim();
        getCoupons(1);
    }, 350);
});

document.getElementById('filterStatus').addEventListener('change', e => {
    filters.status = e.target.value;
    getCoupons(1);
});

async function getCoupons(page = currentPage) {
    const res = await fetch(buildListUrl(page), {
        credentials: 'include',
        headers: { 'Accept': 'application/json' }
    });

    if (!res.ok) {
        showAlert('error', parseApiError(await res.json().catch(() => null)));
        return;
    }

    const result = await res.json();
    coupons = result.data || [];

    if (!coupons.length && result.current_page > 1) {
        return getCoupons(result.last_page > 0 ? result.last_page : 1);
    }

    currentPage = result.current_page || 1;
    const tbody = document.querySelector('#couponTable tbody');

    if (!coupons.length) {
        tbody.innerHTML = `<tr><td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">${hasActiveFilters() ? 'No coupons match your filters.' : 'No coupons yet. Click "+ Add New Coupon" to create one.'}</td></tr>`;
        renderPagination('couponPagination', null, getCoupons);
        return;
    }

    const now = new Date();

    tbody.innerHTML = coupons.map(c => {
        const discountLabel = c.type === 'fixed' ? money(c.value) : `${c.value}% OFF`;
        const isExpired     = c.expires_at && new Date(c.expires_at) < now;
        const isScheduled   = c.starts_at && new Date(c.starts_at) > now;
        const usedCount     = c.usages_count ?? c.used_count ?? 0;
        const limitLabel    = c.usage_limit != null ? c.usage_limit : '∞';

        const badges = [];
        if (c.first_order_only) badges.push('<span class="rounded bg-purple-50 px-1.5 py-0.5 text-[11px] font-medium text-purple-700">First order</span>');
        if (!c.applies_to_all) badges.push(`<span class="rounded bg-amber-50 px-1.5 py-0.5 text-[11px] font-medium text-amber-700">${(c.products || []).length} product(s)</span>`);
        if (c.is_combinable) badges.push('<span class="rounded bg-cyan-50 px-1.5 py-0.5 text-[11px] font-medium text-cyan-700">Combinable</span>');

        return `
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3 text-sm text-gray-700">
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="copyCode('${esc(c.code)}')" title="Click to copy"
                            class="rounded-md bg-blue-50 border border-blue-200 px-2.5 py-0.5 font-mono text-xs font-bold text-blue-700 hover:bg-blue-100 transition">
                            ${esc(c.code)}
                        </button>
                    </div>
                    ${c.description ? `<div class="text-xs text-gray-500 mt-1">${esc(c.description)}</div>` : ''}
                    ${badges.length ? `<div class="flex flex-wrap gap-1 mt-1.5">${badges.join('')}</div>` : ''}
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-sm">
                    <div class="font-bold text-gray-800">${esc(discountLabel)}</div>
                    <div class="text-xs text-gray-500">
                        ${c.min_order_pence ? `Min ${money(c.min_order_pence)}` : 'No min order'}
                        ${c.type === 'percent' && c.max_discount_pence ? ` · Max ${money(c.max_discount_pence)}` : ''}
                    </div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                    <div class="font-semibold">${usedCount} / ${limitLabel}</div>
                    <div class="text-xs text-gray-500">${c.per_user_limit ?? 1} per customer</div>
                    ${usedCount > 0 ? `<button type="button" onclick="viewUsages(${c.id})" class="mt-0.5 text-xs font-semibold text-blue-600 hover:underline">View usages</button>` : ''}
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-xs text-gray-600">
                    <div>Start: ${formatDateTime(c.starts_at)}</div>
                    <div>End: ${formatDateTime(c.expires_at)}</div>
                    ${isExpired ? `<span class="mt-1 inline-block rounded bg-red-100 px-1.5 py-0.5 text-[10px] font-semibold text-red-700">Expired</span>` : ''}
                    ${!isExpired && isScheduled ? `<span class="mt-1 inline-block rounded bg-blue-100 px-1.5 py-0.5 text-[10px] font-semibold text-blue-700">Scheduled</span>` : ''}
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-sm">
                    <button onclick="toggleActive(${c.id}, ${c.is_active})"
                        class="rounded-full px-3 py-1 text-xs font-semibold transition ${c.is_active ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-200 text-gray-600 hover:bg-gray-300'}">
                        ${c.is_active ? 'Active' : 'Inactive'}
                    </button>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-sm text-center space-x-1">
                    <button onclick="editCoupon(${c.id})"
                        class="inline-flex items-center justify-center rounded-md bg-yellow-500 px-3 py-1 text-sm font-medium text-white hover:bg-yellow-600 transition">
                        Edit
                    </button>
                    <button onclick="deleteCoupon(${c.id})"
                        class="inline-flex items-center justify-center rounded-md bg-red-500 px-3 py-1 text-sm font-medium text-white hover:bg-red-600 transition">
                        Delete
                    </button>
                </td>
            </tr>
        `;
    }).join('');

    renderPagination('couponPagination', result, getCoupons);
}

async function saveCoupon() {
    const btn = document.getElementById('saveCouponBtn');
    btn.disabled = true;

    try {
        const id       = document.getElementById('couponId').value;
        const type     = document.getElementById('type').value;
        const rawVal   = document.getElementById('value').value;
        const minOrder = document.getElementById('min_order').value;
        const maxDisc  = document.getElementById('max_discount').value;
        const usageLim = document.getElementById('usage_limit').value;
        const userLim  = document.getElementById('per_user_limit').value;
        const startsAt = document.getElementById('starts_at').value;
        const expiresAt = document.getElementById('expires_at').value;
        const appliesToAll = document.getElementById('applies_to_all').checked;

        let computedValue = null;
        if (rawVal !== '') {
            computedValue = type === 'fixed'
                ? Math.round(parseFloat(rawVal) * 100)
                : parseInt(rawVal, 10);
        }

        const payload = {
            code:               document.getElementById('code').value.trim().toUpperCase(),
            description:        document.getElementById('description').value.trim() || null,
            type,
            value:              computedValue,
            min_order_pence:    minOrder !== '' ? Math.round(parseFloat(minOrder) * 100) : null,
            max_discount_pence: (type === 'percent' && maxDisc !== '') ? Math.round(parseFloat(maxDisc) * 100) : null,
            usage_limit:        usageLim !== '' ? parseInt(usageLim, 10) : null,
            per_user_limit:     userLim !== '' ? parseInt(userLim, 10) : 1,
            starts_at:          startsAt || null,
            expires_at:         expiresAt || null,
            is_active:          document.getElementById('is_active').checked,
            first_order_only:   document.getElementById('first_order_only').checked,
            is_combinable:      document.getElementById('is_combinable').checked,
            applies_to_all:     appliesToAll,
            product_ids:        appliesToAll ? [] : [...selectedProductIds],
        };

        const res = await fetch(editMode ? `${API}/${id}` : API, {
            method: editMode ? 'PATCH' : 'POST',
            credentials: 'include',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        });

        const result = await res.json();

        if (!res.ok) {
            showAlert('error', parseApiError(result));
            return;
        }

        showAlert('success', editMode ? 'Coupon updated successfully.' : 'Coupon created successfully.');
        closeCouponModal();
        getCoupons();
    } finally {
        btn.disabled = false;
    }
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

    showAlert('success', current ? 'Coupon deactivated.' : 'Coupon activated.');
    getCoupons();
}

async function deleteCoupon(id) {
    const confirmed = await showConfirm({
        title: 'Delete Coupon',
        message: 'Are you sure you want to delete this coupon?',
        confirmText: 'Delete',
        cancelText: 'Cancel'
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

    showAlert('success', result.message || 'Coupon deleted.');
    getCoupons();
}

loadProductsForPicker();
getCoupons();
</script>

@endsection
