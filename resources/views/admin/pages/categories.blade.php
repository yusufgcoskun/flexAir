@extends('admin.layouts.app')
@section('title', 'Categories')
@section('content')
@include('admin.components.pagination')

<div class="flex">
    <div class="flex-1 p-6">
        <div class="p-6">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center justify-between mb-4">
                <div>
                    <h2 class="text-xl font-bold">Product Categories</h2>
                    <p class="text-sm text-gray-500">Organize main categories and subcategories for your shop navigation.</p>
                </div>

                <button onclick="openCategoryModal()"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-center transition">
                    + Add New Category
                </button>
            </div>

            <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200" id="categoryTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Category</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Type</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Products</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Order</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white"></tbody>
                </table>
            </div>
            <div id="categoryPagination"></div>

        </div>
    </div>
</div>

{{-- CREATE / EDIT CATEGORY MODAL --}}
<div id="categoryModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-40">
    <div style="max-height: 85vh;" class="bg-white rounded-xl shadow-xl w-full max-w-lg flex flex-col overflow-hidden">

        <div style="flex-shrink: 0;" class="flex items-center justify-between border-b border-gray-200 bg-white px-6 py-4">
            <h2 id="modalTitle" class="text-lg font-bold text-gray-800">Add Category</h2>
            <button type="button" onclick="closeCategoryModal()"
                class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 text-2xl font-bold leading-none">
                &times;
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-6 space-y-4">
            <input type="hidden" id="categoryId">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Parent Category</label>
                <select id="parent_id"
                    class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200">
                    <option value="">— Main Category (Top Level) —</option>
                </select>
                <p id="parentHint" class="hidden mt-1 text-xs text-amber-600">
                    This category already has subcategories, so it stays a main category.
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Category Name <span class="text-red-500">*</span></label>
                <input id="name" type="text" placeholder="e.g. Air Purification Units"
                    class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Slug <span class="text-xs font-normal text-gray-400">(Auto if blank)</span></label>
                    <input id="slug" type="text" placeholder="air-purification-units"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Sort Order</label>
                    <input id="sort_order" type="number" min="0" value="0" placeholder="0"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
                </div>
            </div>

            <div>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input id="is_active" type="checkbox" checked class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="text-sm font-semibold text-gray-700">Active (Visible in store)</span>
                </label>
            </div>
        </div>

        <div style="flex-shrink: 0;" class="flex justify-end gap-2 border-t border-gray-200 bg-gray-50 px-6 py-4">
            <button type="button" onclick="closeCategoryModal()" class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                Cancel
            </button>
            <button type="button" id="saveCategoryBtn" onclick="saveCategory()" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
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
const API = '/api/products/categories';
let editMode = false;
let categoriesById = new Map();
let allMainCategories = [];
let currentPage = 1;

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

function closeTranslationModal() {
    const modal = document.getElementById('translationInfoModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.getElementById('closeTranslationModalBtn').addEventListener('click', closeTranslationModal);
document.getElementById('translationInfoModal').addEventListener('click', function (e) {
    if (e.target === this) closeTranslationModal();
});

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

async function loadParentOptions(excludeId = null, selectedParentId = '') {
    const res = await fetch(API, {
        credentials: 'include',
        headers: { 'Accept': 'application/json' }
    });

    if (res.ok) {
        const list = await res.json();
        allMainCategories = list.filter(c => !c.parent_id);
    }

    const select = document.getElementById('parent_id');
    const opts = allMainCategories
        .filter(c => c.id !== excludeId)
        .map(c => `<option value="${c.id}">${esc(c.name)}${c.is_active ? '' : ' (inactive)'}</option>`)
        .join('');

    select.innerHTML = `<option value="">— Main Category (Top Level) —</option>` + opts;
    select.value = selectedParentId ? String(selectedParentId) : '';
}

function resetCategoryForm() {
    document.getElementById('categoryId').value = '';
    document.getElementById('parent_id').value = '';
    document.getElementById('parent_id').disabled = false;
    document.getElementById('parentHint').classList.add('hidden');
    document.getElementById('name').value = '';
    document.getElementById('slug').value = '';
    document.getElementById('sort_order').value = '0';
    document.getElementById('is_active').checked = true;
}

function showCategoryModal() {
    const modal = document.getElementById('categoryModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    modal.querySelector('.overflow-y-auto').scrollTop = 0;
}

async function openCategoryModal(presetParentId = '') {
    editMode = false;
    resetCategoryForm();
    await loadParentOptions(null, presetParentId);
    document.getElementById('modalTitle').innerText = presetParentId ? 'Add Subcategory' : 'Add Category';
    showCategoryModal();
}

function closeCategoryModal() {
    const modal = document.getElementById('categoryModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.getElementById('categoryModal').addEventListener('click', function (e) {
    if (e.target === this) closeCategoryModal();
});

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        if (!document.getElementById('translationInfoModal').classList.contains('hidden')) {
            closeTranslationModal();
        } else if (!document.getElementById('categoryModal').classList.contains('hidden')) {
            closeCategoryModal();
        }
    }
});

async function editCategory(id) {
    const category = categoriesById.get(id);
    if (!category) return;

    editMode = true;
    resetCategoryForm();

    await loadParentOptions(category.id, category.parent_id ?? '');

    const hasChildren = (category.children_count || 0) > 0;
    document.getElementById('parent_id').disabled = hasChildren;
    document.getElementById('parentHint').classList.toggle('hidden', !hasChildren);

    document.getElementById('modalTitle').innerText = 'Edit Category';
    document.getElementById('categoryId').value = category.id;
    document.getElementById('name').value = category.name ?? '';
    document.getElementById('slug').value = category.slug ?? '';
    document.getElementById('sort_order').value = category.sort_order ?? 0;
    document.getElementById('is_active').checked = Boolean(category.is_active);

    showCategoryModal();
}

function renderCategoryRow(c, isChild = false) {
    categoriesById.set(c.id, c);

    return `
        <tr class="${isChild ? 'bg-slate-50/70' : 'bg-white'} hover:bg-gray-50 transition-colors">
            <td class="px-4 py-3 text-sm text-gray-700 ${isChild ? 'pl-10' : ''}">
                <div class="flex items-center gap-2">
                    ${isChild ? '<span class="text-gray-400 font-bold">↳</span>' : ''}
                    <div>
                        <div class="${isChild ? 'font-medium text-gray-700' : 'font-bold text-gray-900'}">${esc(c.name)}</div>
                        <div class="text-xs text-gray-400 font-mono">/${esc(c.slug)}</div>
                    </div>
                </div>
            </td>
            <td class="px-4 py-3 whitespace-nowrap text-xs">
                ${isChild
                    ? '<span class="rounded-full bg-slate-100 px-2.5 py-0.5 font-medium text-slate-600">Subcategory</span>'
                    : `<span class="rounded-full bg-blue-50 px-2.5 py-0.5 font-semibold text-blue-700">Main${c.children_count ? ` (${c.children_count} sub)` : ''}</span>`}
            </td>
            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">${c.products_count ?? 0}</td>
            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">${c.sort_order ?? 0}</td>
            <td class="px-4 py-3 whitespace-nowrap text-sm">
                <button onclick="toggleActive(${c.id}, ${c.is_active})"
                    class="rounded-full px-3 py-1 text-xs font-semibold transition ${c.is_active ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-200 text-gray-600 hover:bg-gray-300'}">
                    ${c.is_active ? 'Active' : 'Inactive'}
                </button>
            </td>
            <td class="px-4 py-3 whitespace-nowrap text-sm text-center space-x-1">
                ${!isChild ? `
                    <button onclick="openCategoryModal(${c.id})" title="Add Subcategory"
                        class="inline-flex items-center justify-center rounded-md bg-blue-50 border border-blue-200 px-2.5 py-1 text-xs font-semibold text-blue-700 hover:bg-blue-100 transition">
                        + Sub
                    </button>
                ` : ''}
                <button onclick="editCategory(${c.id})"
                    class="inline-flex items-center justify-center rounded-md bg-yellow-500 px-3 py-1 text-sm font-medium text-white hover:bg-yellow-600 transition">
                    Edit
                </button>
                <button onclick="deleteCategory(${c.id})"
                    class="inline-flex items-center justify-center rounded-md bg-red-500 px-3 py-1 text-sm font-medium text-white hover:bg-red-600 transition">
                    Delete
                </button>
            </td>
        </tr>
    `;
}

async function getCategories(page = currentPage) {
    const res = await fetch(`${API}?page=${page}`, {
        credentials: 'include',
        headers: { 'Accept': 'application/json' }
    });

    if (!res.ok) {
        showAlert('error', parseApiError(await res.json().catch(() => null)));
        return;
    }

    const result = await res.json();
    const roots = result.data || [];

    if (!roots.length && result.current_page > 1) {
        return getCategories(result.last_page > 0 ? result.last_page : 1);
    }

    currentPage = result.current_page;
    categoriesById.clear();

    const tbody = document.querySelector('#categoryTable tbody');

    if (!roots.length) {
        tbody.innerHTML = `<tr><td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">No categories yet.</td></tr>`;
        renderPagination('categoryPagination', null, getCategories);
        return;
    }

    const rowsHtml = [];
    roots.forEach(root => {
        rowsHtml.push(renderCategoryRow(root, false));
        (root.children || []).forEach(child => {
            rowsHtml.push(renderCategoryRow(child, true));
        });
    });

    tbody.innerHTML = rowsHtml.join('');
    renderPagination('categoryPagination', result, getCategories);
}

async function saveCategory() {
    const btn = document.getElementById('saveCategoryBtn');
    btn.disabled = true;

    try {
        const id        = document.getElementById('categoryId').value;
        const parentVal = document.getElementById('parent_id').value;
        const sortVal   = document.getElementById('sort_order').value;
        const slugVal   = document.getElementById('slug').value.trim();

        const payload = {
            parent_id: parentVal !== '' ? parseInt(parentVal, 10) : null,
            name:      document.getElementById('name').value.trim(),
            is_active: document.getElementById('is_active').checked,
        };

        if (sortVal !== '') payload.sort_order = parseInt(sortVal, 10);
        if (slugVal !== '') payload.slug = slugVal;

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

        showAlert('success', editMode ? 'Category updated successfully.' : 'Category added successfully.');
        closeCategoryModal();
        getCategories();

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

    showAlert('success', current ? 'Category deactivated.' : 'Category activated.');
    getCategories();
}

async function deleteCategory(id) {
    const confirmed = await showConfirm({
        title: 'Silme Onayı',
        message: 'Bu kategoriyi silmek istediğine emin misin?',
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

    showAlert('success', result.message || 'Category deleted.');
    getCategories();
}

getCategories();
</script>

@endsection
