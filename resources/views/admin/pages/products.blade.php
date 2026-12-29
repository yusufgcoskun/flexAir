@extends('admin.layouts.app')
@include('admin.components.pagination')
@section('title', 'Products')
@section('content')

<div class="flex">
    <div class="flex-1 p-6">
        <div class="p-6">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center justify-between mb-4">
                <h2 class="text-xl font-bold">Products</h2>

                <button onclick="openProductModal()"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-center transition">
                    + Add New Product
                </button>
            </div>
            <div class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-center">
                <input id="filterSearch" type="search" placeholder="Search by name or SKU"
                    class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200 lg:flex-1" />

                <select id="filterCategory"
                    class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200 lg:w-56">
                    <option value="">All categories</option>
                    <option value="none">Uncategorized</option>
                </select>

                <select id="filterStatus"
                    class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200 lg:w-40">
                    <option value="">All statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>

                <button type="button" onclick="clearFilters()"
                    class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-100">
                    Clear
                </button>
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
            <div id="productPagination"></div>

        </div>
    </div>
</div>

{{-- CREATE / EDIT PRODUCT MODAL --}}
<div id="productModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4">
    <div style="max-height: 85vh;" class="bg-white rounded-xl shadow-xl w-full max-w-3xl flex flex-col overflow-hidden">
        
        {{-- Modal Header (Sabit) --}}
        <div style="flex-shrink: 0;" class="flex items-center justify-between border-b border-gray-200 bg-white px-6 py-4">
            <h2 id="modalTitle" class="text-lg font-bold text-gray-800">Add Product</h2>
            <button type="button" onclick="closeProductModal()" 
                class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 text-2xl font-bold leading-none">
                &times;
            </button>
        </div>

        {{-- Modal Body (İçeride kayar) --}}
        <div class="flex-1 overflow-y-auto p-6 space-y-4">
            <input type="hidden" id="productId">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Product Name <span class="text-red-500">*</span></label>
                    <input id="name" type="text" placeholder="e.g. FlexAir Pro Valve"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">SKU <span class="text-red-500">*</span></label>
                    <input id="sku" type="text" placeholder="e.g. FA-PRO-001"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Category</label>
                    <select id="category_id"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200">
                        <option value="">— No category —</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Price (£) <span class="text-red-500">*</span></label>
                    <input id="price" type="number" step="0.01" min="0" placeholder="0.00"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">VAT Rate (%)</label>
                    <input id="vat_rate" type="number" step="0.01" min="0" max="99.99" placeholder="20.00"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Weight (grams)</label>
                    <input id="weight_grams" type="number" min="0" placeholder="0"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Stock on Hand</label>
                    <input id="stock_on_hand" type="number" min="0" placeholder="0"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Low Stock Threshold</label>
                    <input id="low_stock_threshold" type="number" min="0" placeholder="Optional"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Sort Order</label>
                    <input id="sort_order" type="number" min="0" placeholder="0"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Slug <span class="text-xs font-normal text-gray-400">(Leave blank to auto-generate)</span></label>
                    <input id="slug" type="text" placeholder="flexair-pro-valve"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>

                <div class="pt-5">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input id="is_active" type="checkbox" checked class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm font-semibold text-gray-700">Active (Visible in store)</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Short Description</label>
                <input id="short_description" type="text" placeholder="Brief summary of the product"
                    class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                <textarea id="description" rows="3" placeholder="Detailed product description..."
                    class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200"></textarea>
            </div>

            {{-- Specifications (Key - Value) --}}
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-sm font-semibold text-gray-700">Specifications</label>
                    <button type="button" onclick="addSpecRow()" class="text-xs font-semibold text-blue-600 hover:text-blue-700">+ Add Spec</button>
                </div>
                <div id="specsContainer" class="space-y-2"></div>
            </div>

            {{-- SEO Meta --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Meta Title</label>
                    <input id="meta_title" type="text" placeholder="SEO Title"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Meta Description</label>
                    <input id="meta_description" type="text" placeholder="SEO Description"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>
            </div>

            {{-- Linked Coupons --}}
            <div class="border-t border-gray-100 pt-4 space-y-2">
                <div class="flex items-center justify-between">
                    <label class="block text-sm font-semibold text-gray-700">
                        Product-Specific Coupons
                        <span id="selectedCouponCount" class="ml-1 text-xs font-normal text-blue-600"></span>
                    </label>
                    <a href="/admin/shop-coupons" class="text-xs font-semibold text-blue-600 hover:text-blue-700">+ Manage Coupons</a>
                </div>
                <div id="globalCouponsNote" class="hidden rounded-lg bg-blue-50/70 border border-blue-100 px-3 py-2 text-xs text-blue-800"></div>
                <div id="productCouponsList" class="max-h-36 overflow-y-auto divide-y divide-gray-100 rounded-lg border border-gray-200 bg-white"></div>
            </div>

            {{-- Product Images --}}
            <div class="border-t border-gray-100 pt-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Product Images <span class="text-xs font-normal text-gray-400">(Max 10, jpeg/png/webp, up to 10MB)</span></label>
                
                {{-- Existing Images (Visible in Edit Mode) --}}
                <div id="existingImagesWrapper" class="hidden mb-3">
                    <div class="text-xs font-medium text-gray-500 mb-2">Current Images:</div>
                    <div id="existingImagesList" class="flex flex-wrap gap-3"></div>
                </div>

                {{-- Newly Selected Images Preview (Before Save) --}}
                <div id="selectedImagesWrapper" class="hidden mb-3">
                    <div class="text-xs font-medium text-blue-600 mb-2">Selected to Upload:</div>
                    <div id="selectedImagesList" class="flex flex-wrap gap-3"></div>
                </div>

                <div class="flex items-center gap-4">
                    <input id="productImagesInput" type="file" multiple accept="image/jpeg,image/png,image/jpg,image/webp" class="hidden" />
                    
                    <label for="productImagesInput" 
                        class="cursor-pointer rounded-lg bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-600 hover:bg-blue-100 transition-colors">
                        + Choose Files
                    </label>
                    
                    <span id="productImagesLabel" class="text-sm text-gray-600">No file chosen</span>
                </div>
            </div>
        </div>

        {{-- Modal Footer (Sabit) --}}
        <div style="flex-shrink: 0;" class="flex justify-end gap-2 border-t border-gray-200 bg-gray-50 px-6 py-4">
            <button type="button" onclick="closeProductModal()" class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                Cancel
            </button>
            <button type="button" id="saveProductBtn" onclick="saveProduct()" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                Save
            </button>
        </div>

    </div>
</div>

{{-- Translation Info Modal --}}
<div id="translationInfoModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">
    <div class="w-full max-w-md p-6 bg-white rounded-xl shadow-2xl mx-4 transform transition-all border border-gray-100">
        <div class="flex items-center space-x-3 text-blue-600 mb-4">
            <svg class="w-7 h-7 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5A2.5 2.5 0 0019 9.5V8a2.5 2.5 0 00-2.5-2.5H14"></path>
            </svg>
            <h3 class="text-lg font-bold text-gray-900">Translation Submitted</h3>
        </div>

        <p class="text-sm text-gray-600 leading-relaxed">
            Changes saved successfully! An automatic translation process has been initiated for <strong>15 different languages</strong>. Depending on the content size, it may take approximately <strong>1-2 minutes</strong> for all translations to be applied.
        </p>

        <div class="mt-6 flex justify-end">
            <button type="button" id="closeTranslationModalBtn" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition duration-200 shadow-md hover:shadow-lg">
                Understood
            </button>
        </div>
    </div>
</div>

@include('components.alert')

<script>
const API = '/api/products';
let editMode = false;

let categories = [];
let availableCoupons = [];
let selectedCouponIds = new Set();
let pendingImageFiles = []; // [{ file, previewUrl }]

async function loadCouponsForProduct() {
    const res = await fetch('/api/products/coupons', {
        credentials: 'include',
        headers: { 'Accept': 'application/json' }
    });
    if (!res.ok) return;
    availableCoupons = await res.json();
    renderProductCoupons();
}

function toggleProductCoupon(couponId, checked) {
    if (checked) {
        selectedCouponIds.add(couponId);
    } else {
        selectedCouponIds.delete(couponId);
    }
    updateSelectedCouponCount();
}

function updateSelectedCouponCount() {
    const el = document.getElementById('selectedCouponCount');
    if (el) {
        el.textContent = selectedCouponIds.size ? `(${selectedCouponIds.size} linked)` : '';
    }
}

function renderProductCoupons() {
    const listEl = document.getElementById('productCouponsList');
    const noteEl = document.getElementById('globalCouponsListNote') || document.getElementById('globalCouponsNote');
    if (!listEl) return;

    const globalCoupons   = availableCoupons.filter(c => c.applies_to_all && c.is_active);
    const specificCoupons = availableCoupons.filter(c => !c.applies_to_all);

    if (noteEl) {
        if (globalCoupons.length) {
            const codes = globalCoupons.map(c => `<span class="font-mono font-bold">${esc(c.code)}</span>`).join(', ');
            noteEl.innerHTML = `Automatically eligible for storewide coupon(s): ${codes}`;
            noteEl.classList.remove('hidden');
        } else {
            noteEl.classList.add('hidden');
        }
    }

    updateSelectedCouponCount();

    if (!specificCoupons.length) {
        listEl.innerHTML = `<div class="p-3 text-xs text-gray-500">No product-specific coupons yet. Create a coupon with <strong>"Selected Products Only"</strong> in <a href="/admin/shop-coupons" class="text-blue-600 underline">Shop Coupons</a> to link it here.</div>`;
        return;
    }

    listEl.innerHTML = specificCoupons.map(c => {
        const checked = selectedCouponIds.has(c.id) ? 'checked' : '';
        const discountText = c.type === 'fixed' ? money(c.value) : `${c.value}% OFF`;
        return `
            <label class="flex items-center justify-between px-3 py-2 hover:bg-gray-50 cursor-pointer text-sm">
                <span class="flex items-center gap-2.5">
                    <input type="checkbox" ${checked} onchange="toggleProductCoupon(${c.id}, this.checked)"
                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="font-mono text-xs font-bold rounded bg-blue-50 px-2 py-0.5 text-blue-700">${esc(c.code)}</span>
                    ${c.description ? `<span class="text-xs text-gray-500 truncate max-w-[180px]">${esc(c.description)}</span>` : ''}
                    ${!c.is_active ? `<span class="text-[11px] text-gray-400">(inactive)</span>` : ''}
                </span>
                <span class="text-xs font-semibold text-gray-700">${esc(discountText)}</span>
            </label>
        `;
    }).join('');
}

async function loadCategories() {
    const res = await fetch('/api/products/categories', {
        credentials: 'include',
        headers: { 'Accept': 'application/json' }
    });

    if (!res.ok) {
        showAlert('error', parseApiError(await res.json().catch(() => null)));
        return;
    }

    categories = await res.json();

    const options = categories
        .map(c => {
            const prefix = c.parent_id ? '&nbsp;&nbsp;&nbsp;↳ ' : '';
            return `<option value="${c.id}">${prefix}${esc(c.name)}${c.is_active ? '' : ' (inactive)'}</option>`;
        })
        .join('');

    // Ürün formundaki seçim kutusu
    document.getElementById('category_id').innerHTML = '<option value="">— No category —</option>' + options;

    // Liste filtresi (seçili değeri koru)
    const filterSelect = document.getElementById('filterCategory');
    const selected = filterSelect.value;
    filterSelect.innerHTML = '<option value="">All categories</option><option value="none">Uncategorized</option>' + options;
    filterSelect.value = selected;
}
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
        const errors = result.errors;
        return Object.values(errors).flat();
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

/* ==================== SPECIFICATIONS HELPERS ==================== */

function addSpecRow(key = '', value = '') {
    const container = document.getElementById('specsContainer');
    const row = document.createElement('div');
    row.className = 'flex gap-2 spec-row';
    row.innerHTML = `
        <input type="text" placeholder="Key (e.g. Material)" value="${esc(key)}"
            class="spec-key w-1/2 rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-700 outline-none focus:border-blue-300" />
        <input type="text" placeholder="Value (e.g. Aluminum)" value="${esc(value)}"
            class="spec-val w-1/2 rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-700 outline-none focus:border-blue-300" />
        <button type="button" onclick="this.parentElement.remove()" class="px-2 text-red-500 hover:text-red-700 font-bold">&times;</button>
    `;
    container.appendChild(row);
}

function getSpecifications() {
    const rows = document.querySelectorAll('#specsContainer .spec-row');
    const specs = {};
    let hasAny = false;

    rows.forEach(row => {
        const k = row.querySelector('.spec-key').value.trim();
        const v = row.querySelector('.spec-val').value.trim();
        if (k !== '') {
            specs[k] = v;
            hasAny = true;
        }
    });

    return hasAny ? specs : null;
}

/* ==================== MODAL CONTROLS ==================== */

function clearPendingImages() {
    pendingImageFiles.forEach(item => URL.revokeObjectURL(item.previewUrl));
    pendingImageFiles = [];
    renderPendingImages();
}

function removePendingImage(index) {
    const removed = pendingImageFiles.splice(index, 1)[0];
    if (removed) URL.revokeObjectURL(removed.previewUrl);
    renderPendingImages();
}

function renderPendingImages() {
    const wrapper = document.getElementById('selectedImagesWrapper');
    const list    = document.getElementById('selectedImagesList');
    const label   = document.getElementById('productImagesLabel');

    if (label) {
        label.textContent = pendingImageFiles.length
            ? `${pendingImageFiles.length} file(s) selected`
            : 'No file chosen';
    }

    if (!pendingImageFiles.length) {
        wrapper.classList.add('hidden');
        list.innerHTML = '';
        return;
    }

    wrapper.classList.remove('hidden');
    list.innerHTML = pendingImageFiles.map((item, idx) => `
        <div class="relative group h-20 w-20 rounded-lg border-2 border-blue-300 bg-blue-50/30 overflow-hidden shadow-xs" title="${esc(item.file.name)}">
            <img src="${esc(item.previewUrl)}" alt="${esc(item.file.name)}" class="h-full w-full object-cover">
            <span class="absolute bottom-0 inset-x-0 bg-blue-600/85 text-[10px] font-semibold text-white text-center py-0.5">New</span>
            <button type="button" onclick="removePendingImage(${idx})"
                title="Remove selected image"
                class="absolute top-1 right-1 h-5 w-5 rounded-full bg-gray-900/80 text-white text-xs flex items-center justify-center hover:bg-red-600 cursor-pointer">
                &times;
            </button>
        </div>
    `).join('');
}

document.getElementById('productImagesInput').addEventListener('change', function () {
    const chosen = Array.from(this.files || []);
    if (!chosen.length) return;

    const existingCount = document.getElementById('existingImagesList')?.children.length || 0;

    chosen.forEach(file => {
        if (existingCount + pendingImageFiles.length >= 10) {
            showAlert('error', 'A product can have at most 10 images in total.');
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            showAlert('error', `${file.name}: File size cannot exceed 10MB.`);
            return;
        }

        const isDuplicate = pendingImageFiles.some(
            p => p.file.name === file.name && p.file.size === file.size && p.file.lastModified === file.lastModified
        );
        if (isDuplicate) return;

        pendingImageFiles.push({
            file,
            previewUrl: URL.createObjectURL(file),
        });
    });

    // Aynı dosyayı silip tekrar seçebilmek için input değerini sıfırla
    this.value = '';
    renderPendingImages();
});

function resetProductForm() {
    document.getElementById('productId').value = '';
    document.getElementById('name').value = '';
    document.getElementById('sku').value = '';
    document.getElementById('category_id').value = '';
    document.getElementById('price').value = '';
    document.getElementById('vat_rate').value = '';
    document.getElementById('weight_grams').value = '';
    document.getElementById('stock_on_hand').value = '0';
    document.getElementById('low_stock_threshold').value = '';
    document.getElementById('sort_order').value = '0';
    document.getElementById('slug').value = '';
    document.getElementById('is_active').checked = true;
    document.getElementById('short_description').value = '';
    document.getElementById('description').value = '';
    document.getElementById('meta_title').value = '';
    document.getElementById('meta_description').value = '';
    document.getElementById('specsContainer').innerHTML = '';
    selectedCouponIds = new Set();
    renderProductCoupons();
    document.getElementById('productImagesInput').value = '';
    clearPendingImages();
    document.getElementById('existingImagesWrapper').classList.add('hidden');
    document.getElementById('existingImagesList').innerHTML = '';
}

function openProductModal() {
    editMode = false;
    resetProductForm();
    loadCouponsForProduct();
    document.getElementById('modalTitle').innerText = 'Add Product';

    const modal = document.getElementById('productModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    modal.querySelector('.overflow-y-auto').scrollTop = 0;
}

function closeProductModal() {
    document.getElementById('productModal').classList.add('hidden');
}

// Dış alana ve ESC tuşuna basınca kapatma (sayfa yüklendiğinde 1 kez tanımlanır)
document.getElementById('productModal').addEventListener('click', function (e) {
    if (e.target === this) {
        closeProductModal();
    }
});

function closeTranslationModal() {
    const modal = document.getElementById('translationInfoModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.getElementById('closeTranslationModalBtn').addEventListener('click', closeTranslationModal);
document.getElementById('translationInfoModal').addEventListener('click', function (e) {
    if (e.target === this) {
        closeTranslationModal();
    }
});

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        if (!document.getElementById('translationInfoModal').classList.contains('hidden')) {
            closeTranslationModal();
        } else if (!document.getElementById('productModal').classList.contains('hidden')) {
            closeProductModal();
        }
    }
});

async function editProduct(id) {
    const res = await fetch(`${API}/${id}`, {
        credentials: 'include',
        headers: { 'Accept': 'application/json' }
    });
    const product = await res.json().catch(() => null);

    if (!res.ok || !product) {
        showAlert('error', parseApiError(product));
        return;
    }

    editMode = true;
    resetProductForm();

    document.getElementById('modalTitle').innerText = 'Edit Product';
    document.getElementById('productId').value = product.id;
    document.getElementById('name').value = product.name ?? '';
    document.getElementById('sku').value = product.sku ?? '';
    document.getElementById('category_id').value = product.category_id ?? '';
    document.getElementById('price').value = product.price_pence != null ? (product.price_pence / 100).toFixed(2) : '';
    document.getElementById('vat_rate').value = product.vat_rate ?? '';
    document.getElementById('weight_grams').value = product.weight_grams ?? '';
    document.getElementById('stock_on_hand').value = product.stock_on_hand ?? 0;
    document.getElementById('low_stock_threshold').value = product.low_stock_threshold ?? '';
    document.getElementById('sort_order').value = product.sort_order ?? 0;
    document.getElementById('slug').value = product.slug ?? '';
    document.getElementById('is_active').checked = Boolean(product.is_active);
    document.getElementById('short_description').value = product.short_description ?? '';
    document.getElementById('description').value = product.description ?? '';
    document.getElementById('meta_title').value = product.meta_title ?? '';
    document.getElementById('meta_description').value = product.meta_description ?? '';

    if (product.specifications && typeof product.specifications === 'object') {
        Object.entries(product.specifications).forEach(([k, v]) => addSpecRow(k, v));
    }

    selectedCouponIds = new Set((product.coupons || []).map(c => c.id));
    await loadCouponsForProduct();

    renderExistingImages(product.id, product.images || []);

    const modal = document.getElementById('productModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    modal.querySelector('.overflow-y-auto').scrollTop = 0;
}

function renderExistingImages(productId, images) {
    const wrapper = document.getElementById('existingImagesWrapper');
    const list = document.getElementById('existingImagesList');

    if (!images.length) {
        wrapper.classList.add('hidden');
        list.innerHTML = '';
        return;
    }

    wrapper.classList.remove('hidden');
    list.innerHTML = images.map(img => `
        <div id="prod-img-${img.id}" class="relative group h-20 w-20 rounded-lg border border-gray-200 overflow-hidden">
            <img src="${esc(img.thumb_url)}" alt="${esc(img.alt_text || '')}" class="h-full w-full object-cover">
            <button type="button" onclick="deleteProductImage(${productId}, ${img.id})"
                title="Delete image"
                class="absolute top-1 right-1 h-5 w-5 rounded-full bg-red-600 text-white text-xs flex items-center justify-center opacity-90 hover:bg-red-700">
                &times;
            </button>
        </div>
    `).join('');
}

async function deleteProductImage(productId, imageId) {
    const confirmed = await showConfirm({
        title: 'Görsel Silme Onayı',
        message: 'Bu ürün görselini silmek istediğine emin misin?',
        confirmText: 'Sil',
        cancelText: 'Vazgeç'
    });

    if (!confirmed) return;

    const res = await fetch(`${API}/${productId}/images/${imageId}`, {
        method: 'DELETE',
        credentials: 'include',
        headers: { 'Accept': 'application/json' }
    });
    const result = await res.json().catch(() => null);

    if (!res.ok) {
        showAlert('error', parseApiError(result));
        return;
    }

    document.getElementById(`prod-img-${imageId}`)?.remove();
    if (!document.getElementById('existingImagesList').children.length) {
        document.getElementById('existingImagesWrapper').classList.add('hidden');
    }

    showAlert('success', result?.message || 'Product image deleted.');
    getProducts();
}

/* ==================== CRUD OPERATIONS ==================== */
const filters = { search: '', category: '', status: '' };
let searchTimer;

function buildListUrl(page) {
    const params = new URLSearchParams({ page });
    Object.entries(filters).forEach(([key, value]) => {
        if (value !== '') params.set(key, value);
    });
    return `${API}?${params.toString()}`;
}

function hasActiveFilters() {
    return Object.values(filters).some(value => value !== '');
}

function clearFilters() {
    filters.search = '';
    filters.category = '';
    filters.status = '';
    document.getElementById('filterSearch').value = '';
    document.getElementById('filterCategory').value = '';
    document.getElementById('filterStatus').value = '';
    getProducts(1);
}

document.getElementById('filterSearch').addEventListener('input', e => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        filters.search = e.target.value.trim();
        getProducts(1);
    }, 350);
});

document.getElementById('filterCategory').addEventListener('change', e => {
    filters.category = e.target.value;
    getProducts(1);
});

document.getElementById('filterStatus').addEventListener('change', e => {
    filters.status = e.target.value;
    getProducts(1);
});
let currentPage = 1;

async function getProducts(page = currentPage) {
    const res = await fetch(buildListUrl(page), {
        credentials: 'include',
        headers: { 'Accept': 'application/json' }
    });

    if (!res.ok) {
        showAlert('error', parseApiError(await res.json().catch(() => null)));
        return;
    }

    const result = await res.json();
    const products = result.data;

    // Son sayfadaki son kayıt silindiyse bir önceki sayfaya dön
    if (!products.length && result.current_page > 1) {
        return getProducts(result.last_page > 0 ? result.last_page : 1);
    }

    currentPage = result.current_page;

    const tbody = document.querySelector('#productTable tbody');

    if (!products.length) {
        tbody.innerHTML = `<tr><td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">${hasActiveFilters() ? 'No products match your filters.' : 'No products yet.'}</td></tr>`;
        renderPagination('productPagination', null, getProducts);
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
                    <div class="text-xs text-gray-500">${esc(p.sku)} · ${p.images_count} image(s) · ${p.category ? `${p.category.parent ? esc(p.category.parent.name) + ' › ' : ''}${esc(p.category.name)}` : '<span class="font-medium text-amber-600">Uncategorized</span>'}</div>
                    ${(p.coupons && p.coupons.length) ? `<div class="flex flex-wrap gap-1 mt-1">${p.coupons.map(c => `<span class="rounded bg-blue-50 border border-blue-100 px-1.5 py-0.5 font-mono text-[11px] font-semibold text-blue-700">${esc(c.code)}</span>`).join('')}</div>` : ''}
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">${money(p.price_pence)}</td>
                <td class="px-4 py-3 whitespace-nowrap text-sm ${stockClass}">${p.stock_on_hand}</td>
                <td class="px-4 py-3 whitespace-nowrap text-sm">
                    <button onclick="toggleActive(${p.id}, ${p.is_active})"
                        class="rounded-full px-3 py-1 text-xs font-semibold transition ${p.is_active ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-200 text-gray-600 hover:bg-gray-300'}">
                        ${p.is_active ? 'Active' : 'Inactive'}
                    </button>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-sm text-center space-x-1">
                    <button onclick="editProduct(${p.id})"
                       class="inline-flex items-center justify-center rounded-md bg-yellow-500 px-3 py-1 text-sm font-medium text-white hover:bg-yellow-600 transition">
                        Edit
                    </button>
                    <button onclick="deleteProduct(${p.id})"
                        class="inline-flex items-center justify-center rounded-md bg-red-500 px-3 py-1 text-sm font-medium text-white hover:bg-red-600 transition">
                        Delete
                    </button>
                </td>
            </tr>
        `;
    }).join('');

    renderPagination('productPagination', result, getProducts);
}

async function saveProduct() {
    const btn = document.getElementById('saveProductBtn');
    btn.disabled = true;

    try {
        const id = document.getElementById('productId').value;
        const priceVal = document.getElementById('price').value;
        const vatVal = document.getElementById('vat_rate').value;
        const weightVal = document.getElementById('weight_grams').value;
        const stockVal = document.getElementById('stock_on_hand').value;
        const lowStockVal = document.getElementById('low_stock_threshold').value;
        const sortVal = document.getElementById('sort_order').value;
        const slugVal = document.getElementById('slug').value.trim();

        const payload = {
            name: document.getElementById('name').value.trim(),
            sku: document.getElementById('sku').value.trim(),
            category_id: document.getElementById('category_id').value !== '' ? parseInt(document.getElementById('category_id').value, 10) : null,
            price_pence: priceVal !== '' ? Math.round(parseFloat(priceVal) * 100) : null,
            short_description: document.getElementById('short_description').value.trim() || null,
            description: document.getElementById('description').value.trim() || null,
            meta_title: document.getElementById('meta_title').value.trim() || null,
            meta_description: document.getElementById('meta_description').value.trim() || null,
            specifications: getSpecifications(),
            low_stock_threshold: lowStockVal !== '' ? parseInt(lowStockVal, 10) : null,
            is_active: document.getElementById('is_active').checked,
            coupon_ids: [...selectedCouponIds],
        };

        if (vatVal !== '') payload.vat_rate = parseFloat(vatVal);
        if (weightVal !== '') payload.weight_grams = parseInt(weightVal, 10);
        if (stockVal !== '') payload.stock_on_hand = parseInt(stockVal, 10);
        if (sortVal !== '') payload.sort_order = parseInt(sortVal, 10);

        if (slugVal !== '') {
            payload.slug = slugVal;
        }

        const url = editMode ? `${API}/${id}` : API;
        const method = editMode ? 'PATCH' : 'POST';

        const res = await fetch(url, {
            method,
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

        const savedProductId = editMode ? id : result?.product?.id;

        if (savedProductId && pendingImageFiles.length > 0) {
            const formData = new FormData();
            pendingImageFiles.forEach(item => formData.append('files[]', item.file));

            const imgRes = await fetch(`${API}/${savedProductId}/images`, {
                method: 'POST',
                credentials: 'include',
                headers: { 'Accept': 'application/json' },
                body: formData
            });

            const imgResult = await imgRes.json();
            if (!imgRes.ok) {
                showAlert('error', parseApiError(imgResult));
            } else if (imgResult?.failed?.length) {
                imgResult.failed.forEach(f => showAlert('error', `${f.name}: ${f.error}`));
            }
        }

        showAlert('success', editMode ? 'Product updated successfully.' : 'Product added successfully.');
        closeProductModal();
        getProducts();

        if (result?.translation_dispatched) {
            const transModal = document.getElementById('translationInfoModal');
            transModal.classList.remove('hidden');
            transModal.classList.add('flex');
        }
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

loadCategories();
getProducts();
</script>

@endsection