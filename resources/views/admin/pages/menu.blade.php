@extends('admin.layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Manage Menu</h1>

    <div class="flex justify-between items-center mb-4">
        <button onclick="openMenuModal('add')" class="bg-blue-600 text-white px-4 py-2 rounded">+ Add New Menu</button>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <ul id="menu-list" class="space-y-2"></ul>
    </div>
</div>

<div id="menuModal" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-xl p-6">
        <h2 id="modalTitle" class="text-xl font-bold mb-4">Add New Menu</h2>

        <input type="hidden" id="menuId">

        <div class="mb-3">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Menu Title <span class="text-red-500">*</span></label>
            <input id="menuTitle" placeholder="Menu Title" class="w-full rounded-lg border border-gray-200 px-4 py-2 text-sm" />
        </div>

        <div class="mb-3">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Slug</label>
            <input id="menuSlug" placeholder="Slug (optional)" class="w-full rounded-lg border border-gray-200 px-4 py-2 text-sm" />
        </div>

        <div class="mb-3">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Link to Page <span class="text-gray-500">(optional; leave empty for a menu group)</span></label>
            <span id="modalNoPagesMessage" class="text-red-500 hidden">No pages to display.</span>
            <select id="modalPageSelect" class="w-full rounded-lg border border-gray-200 px-4 py-2 text-sm hidden"></select>
        </div>

        <div class="mb-3">
            <label for="modalCustomUrl" class="block text-sm font-semibold text-gray-700 mb-1">Custom URL</label>
            <input id="modalCustomUrl" placeholder="https://..." class="w-full rounded-lg border border-gray-200 px-4 py-2 text-sm" />
        </div>

        <div class="mb-3">
            <label class="flex items-center">
                <input type="checkbox" id="modalIsActive" class="mr-2" checked />
                <span class="text-sm">Active</span>
            </label>
        </div>

        <div class="flex justify-end gap-2">
            <button onclick="closeMenuModal()" class="rounded-lg border border-gray-200 bg-gray-100 px-4 py-2 text-sm">Cancel</button>
            <button onclick="saveMenu()" class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white">Save</button>
        </div>
    </div>
</div>

{{-- Translate modal --}}
<div id="translationInfoModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black bg-opacity-50 backdrop-blur-sm">
    <div class="w-full max-w-md p-6 bg-white rounded-xl shadow-2xl mx-4 transform transition-all border border-gray-100">
        <div class="flex items-center space-x-3 text-blue-600 mb-4">
            <svg class="w-7 h-7 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5A2.5 2.5 0 0019 9.5V8a2.5 2.5 0 00-2.5-2.5H14"></path>
            </svg>
            <h3 class="text-lg font-bold text-gray-900">Translation Submitted</h3>
        </div>
        
        <p class="text-sm text-gray-600 leading-relaxed">
            Changes saved successfully! An automatic translation process has been initiated for <strong>14 different languages</strong>. Depending on the content size, it may take approximately <strong>1-2 minutes</strong> for all translations to be applied.
        </p>

        <div class="mt-6 flex justify-end">
            <button type="button" id="closeTranslationModalBtn" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition duration-200 shadow-md hover:shadow-lg">
                Understood
            </button>
        </div>
    </div>
</div>

@include('components.alert')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>
let menuData = [];

function loadPages() {
    fetch('/api/pages', { credentials: 'include' })
        .then(res => res.json())
        .then(pages => {
            const select = document.getElementById('modalPageSelect');
            const msg = document.getElementById('modalNoPagesMessage');
            select.innerHTML = '';
            const activePages = pages.filter(p => p.is_active == 1);

            if (!activePages.length) {
                select.classList.add('hidden');
                msg.classList.remove('hidden');
            } else {
                const defaultText = document.createElement('option');
                defaultText.value = '';
                defaultText.textContent = 'Select a Page';
                select.appendChild(defaultText);
                activePages.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.id;
                    opt.textContent = p.title;
                    select.appendChild(opt);
                });
                msg.classList.add('hidden');
                select.classList.remove('hidden');
            }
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

function showAlert(type, message) {
    if (Array.isArray(message)) return message.forEach(msg => showAlert(type, msg));
    const container = document.getElementById('alertContainer');
    if (!container) return;

    const opts = {
        success: { bg: 'bg-green-50', border: 'border-green-200', text: 'text-green-700', icon: '✓' },
        error: { bg: 'bg-red-50', border: 'border-red-200', text: 'text-red-700', icon: '⚠' },
        info: { bg: 'bg-blue-50', border: 'border-blue-200', text: 'text-blue-700', icon: 'ℹ' },
    };
    const s = opts[type] || opts.info;
    const alertBox = document.createElement('div');
    alertBox.className = `rounded-xl border p-4 shadow-lg ${s.bg} ${s.border} ${s.text} flex items-start gap-3 opacity-0 transition-opacity`;
    alertBox.innerHTML = `<span class="text-lg font-bold mt-0.5">${s.icon}</span><div class="text-sm">${message}</div>`;

    container.classList.remove('hidden');
    container.appendChild(alertBox);
    requestAnimationFrame(() => alertBox.classList.remove('opacity-0'));

    const timer = setTimeout(() => { alertBox.remove(); if (!container.children.length) container.classList.add('hidden'); }, 4000);
    alertBox.addEventListener('mouseenter', () => clearTimeout(timer));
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

function loadMenus() {
    fetch('/api/menus', { credentials: 'include' })
        .then(res => res.json())
        .then(data => { menuData = data; renderMenus(); });
}

function initSortable() {
    // Hem kök kapsayıcı hem de onun altındaki tüm ul'ler sürükle-bırak hedefi olmalı
    document.querySelectorAll('#menu-list, #menu-list ul').forEach(el => {
        new Sortable(el, {
            group: 'nested',
            animation: 200,
            fallbackOnBody: true,
            swapThreshold: 0.65,
            emptyInsertThreshold: 20, // Boş alanların içine bırakmayı (nesting) kolaylaştırır
            handle: '.drag-handle',
            onEnd: function() {
                saveOrder();
            }
        });
    });
}

function renderMenus() {
    const container = document.getElementById('menu-list');
    container.innerHTML = '';
    buildList(menuData, container);
    initSortable();
}

function buildList(items, parentUl) {
    items.forEach(item => {
        const li = document.createElement('li');
        li.dataset.id = item.id;
        // 'flex items-center' yapısını kaldırıp 'block' yaptık ki child <ul> aşağıya geçebilsin.
        li.className = 'bg-white border border-gray-200 mt-2 rounded block';

        const pageTitle = item.page?.title || 'No linked page';
        
        // Görünüm (Satır) Kapsayıcısı
        const rowDiv = document.createElement('div');
        rowDiv.className = 'p-3 bg-gray-50 flex justify-between items-center rounded border-b border-transparent hover:border-gray-200';
        rowDiv.innerHTML = `
            <div class="flex items-center gap-3">
                <span class="drag-handle cursor-move text-gray-500 px-2 py-1 bg-gray-200 rounded hover:bg-gray-300">☰</span>
                <div>
                    <span class="font-semibold text-gray-800">${item.title}</span><br>
                    <small class="text-gray-500">
                        Page: ${pageTitle} | Active: ${item.is_active ? 'Yes' : 'No'}
                    </small>
                </div>
            </div>
            <div class="flex gap-2">
                <button onclick="editMenu(${item.id})" class="text-blue-600 hover:underline text-sm font-medium">Edit</button>
                <button onclick="deleteMenu(${item.id})" class="text-red-600 hover:underline text-sm font-medium">Delete</button>
            </div>
        `;
        li.appendChild(rowDiv);

        // KRİTİK: Alt menülerin bırakılabileceği alan (ul) HER ZAMAN oluşturulmalı.
        // min-h-[30px] değeri sayesinde boş olduğunda bile fareyle üzerine eleman bırakabilirsin.
        const childUl = document.createElement('ul');
        childUl.className = 'pl-8 min-h-[30px] py-1 border-l-2 border-transparent transition-colors';
        
        if (item.children_recursive && item.children_recursive.length > 0) {
            buildList(item.children_recursive, childUl);
        }

        li.appendChild(childUl);
        parentUl.appendChild(li);
    });
}

function openMenuModal(mode, item = null) {
    document.getElementById('menuId').value = item?.id || '';
    document.getElementById('menuTitle').value = item?.title || '';
    document.getElementById('menuSlug').value = item?.slug || '';
    document.getElementById('modalPageSelect').value = item?.page_id || '';
    document.getElementById('modalCustomUrl').value = item?.url || '';
    document.getElementById('modalIsActive').checked = item?.is_active ?? true;
    document.getElementById('modalTitle').textContent = mode === 'edit' ? 'Edit Menu' : 'Add Menu';
    document.getElementById('menuModal').classList.remove('hidden');
}

function closeMenuModal() { document.getElementById('menuModal').classList.add('hidden'); }

function saveMenu() {
    const menuId = document.getElementById('menuId').value;
    const title = document.getElementById('menuTitle').value.trim();
    const slug = document.getElementById('menuSlug').value.trim();
    const pageId = document.getElementById('modalPageSelect').value;
    const url = document.getElementById('modalCustomUrl').value.trim();
    const isActive = document.getElementById('modalIsActive').checked;

    if (!title) return showAlert('error', 'Menu title is required.');

    const payload = { title, slug: slug || null, page_id: pageId ? Number(pageId) : null, url: url || null, is_active: isActive };
    const method = menuId ? 'PATCH' : 'POST';
    const urlEndpoint = menuId ? `/api/menus/${menuId}` : '/api/menus';

    fetch(urlEndpoint, {
        credentials: 'include',
        method,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) return showAlert('error', data.error || 'An unknown error occurred.');
        showAlert('success', menuId ? 'Menu updated.' : 'Menu added.');
        closeMenuModal();
        loadMenus();
        document.getElementById('translationInfoModal').classList.remove('hidden');
    })
    .catch(() => showAlert('error', 'An error occurred while saving the menu.'));

    // 📌 Modalı Kapatma Mantığı (Script etiketlerinin içine, fonksiyonun dışına koyabilirsin)
    document.getElementById('closeTranslationModalBtn').addEventListener('click', () => {
        document.getElementById('translationInfoModal').classList.add('hidden');
    });
}

function getOrder() {
    function parseList(ul, parentId = null) {
        return [...ul.children].map((li, index) => {
            const item = {
                id: Number(li.dataset.id),
                parent_id: parentId,
                order: index
            };

            const childUl = li.querySelector(':scope > ul');
            if (childUl && childUl.children.length > 0) {
                item.children = parseList(childUl, item.id);
            }

            return item;
        });
    }

    // Doğrudan #menu-list içerisindeki çocukları ayrıştır
    return parseList(document.getElementById('menu-list'));
}

function saveOrder() {
    const tree = getOrder();

    fetch('/api/menus/order', {
        method: 'POST',
        credentials: 'include',
        headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${localStorage.getItem("token")}`
        },
        body: JSON.stringify({ tree })
    })
    .then(res => res.json())
    .then(res => {
        showAlert('success', 'Order saved successfully.');
        loadMenus();
    })
    .catch(() => showAlert('error', 'Failed to save the order.'));
}
function findMenuById(data, id) {
    for (let item of data) {
        if (item.id === id) return item;
        if (item.children_recursive?.length) {
            const found = findMenuById(item.children_recursive, id);
            if (found) return found;
        }
    }
    return null;
} 

// Rekürsif Düzenleme (İç içe menüler için)
function editMenu(id) { 
    const item = findMenuById(menuData, id); 
    if (item) openMenuModal('edit', item); 
}
async function deleteMenu(id) {
    const confirmed = await showConfirm({
        title: 'Delete Confirmation',
        message: 'Are you sure you want to delete this menu?',
        confirmText: 'Delete',
        cancelText: 'Cancel'
    });

    if (!confirmed) return;

    const res = await fetch(`/api/menus/${id}`, {
        method: 'DELETE',
        credentials: 'include',
        headers: { 
            'Accept': 'application/json', 
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${localStorage.getItem("token")}`
        }
    });
    const result = await res.json();

    if (!res.ok) {
        showAlert('error', parseApiError(result));
        return;
    }

    showAlert('success', result.message || 'Menu deleted.');
    loadMenus();
}

loadPages();
loadMenus();
</script>
@endsection