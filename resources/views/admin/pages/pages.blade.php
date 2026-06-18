{{-- resources/views/admin/pages/pages.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Page Management')

@section('content')
<div class="p-6">

    {{-- Title --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Pages</h1>
            <p class="text-sm text-gray-500 mt-1">Manage all frontend pages</p>
        </div>
        <button onclick="openCreateModal()"
            class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl font-semibold shadow transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add New Page
        </button>
    </div>

    {{-- Tablo --}}
    <div class="bg-white rounded-2xl shadow border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Title</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Slug</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Template</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Last Updated</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Actions</th>
                </tr>
            </thead>
            <tbody id="pagesTableBody" class="divide-y divide-gray-50">
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                        <div class="flex flex-col items-center gap-2">
                            <svg class="w-10 h-10 animate-spin text-blue-400" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                            </svg>
                            <span>Loading...</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- CREATE MODAL --}}
<div id="createModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-800">Add New Page</h2>
            <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                <input id="newTitle" type="text" placeholder="Örn: About Us"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Slug <span class="text-red-500">*</span></label>
                <input id="newSlug" type="text" placeholder="Örn: about"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm font-mono">
                <p class="text-xs text-gray-400 mt-1">Showing in the URL: example.com/<span id="slugPreview">slug</span></p>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Template <span class="text-red-500">*</span></label>
                <select id="newTemplate"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm">
                    <option value="">-- Select Template --</option>
                    <option value="home">home</option>
                    <option value="about">about</option>
                    <option value="features">features</option>
                    <option value="applications">applications</option>
                    <option value="contact">contact</option>
                    <option value="default">default (general)</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <input id="newIsActive" type="checkbox" checked class="w-4 h-4 accent-blue-600 rounded">
                <label for="newIsActive" class="text-sm font-semibold text-gray-700">Active</label>
            </div>
        </div>

        <div id="createError" class="hidden mt-3 text-sm text-red-600 bg-red-50 px-3 py-2 rounded-lg"></div>

        <div class="flex gap-3 mt-6">
            <button onclick="closeCreateModal()"
                class="flex-1 px-4 py-2.5 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 font-semibold text-sm transition">
                Cancel
            </button>
            <button onclick="createPage()"
                class="flex-1 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm transition">
                Create
            </button>
        </div>
    </div>
</div>

{{-- DELETE CONFIRM MODAL --}}
<div id="deleteModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm mx-4 p-6 text-center">
        <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </div>
        <h3 class="text-lg font-bold text-gray-800 mb-2">Delete Page</h3>
        <p class="text-gray-500 text-sm mb-6"><span id="deletePageName" class="font-semibold text-gray-700"></span> page to delete? This action cannot be undone.</p>
        <div class="flex gap-3">
            <button onclick="closeDeleteModal()"
                class="flex-1 px-4 py-2.5 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 font-semibold text-sm transition">
                Cancel
            </button>
            <button onclick="confirmDelete()"
                class="flex-1 px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-semibold text-sm transition">
                Yes, Delete
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const API_BASE = '/api';
let deleteTargetId = null;
let pagesData = [];

/* ── Token ── */
function getToken() {
    return document.cookie.split(';').map(c => c.trim()).find(c => c.startsWith('token='))?.split('=')[1] || '';
}

function authHeaders() {
    return { 'Authorization': `Bearer ${getToken()}`, 'Content-Type': 'application/json', 'Accept': 'application/json' };
}

/* ── Sayfaları yükle ── */
async function loadPages() {
    try {
        const res = await fetch(`${API_BASE}/pages`, { headers: authHeaders() });

        if (!res.ok) throw new Error(`HTTP ${res.status}`);

        const json = await res.json();
        // Laravel bazen {data:[...]}, bazen direkt array döner
        pagesData = Array.isArray(json) ? json : (json.data ?? []);
        renderTable(pagesData);
    } catch (e) {
        console.error('loadPages:', e);
        document.getElementById('pagesTableBody').innerHTML = `
            <tr><td colspan="6" class="px-6 py-8 text-center text-red-500">
                Failed to load data: ${e.message}
            </td></tr>`;
    }
}

function renderTable(pages) {
    const tbody = document.getElementById('pagesTableBody');
    if (!pages.length) {
        tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-10 text-center text-gray-400">No pages added yet.</td></tr>`;
        return;
    }

    tbody.innerHTML = pages.map(page => `
        <tr class="hover:bg-gray-50 transition group">
            <td class="px-6 py-4">
                <span class="font-semibold text-gray-800">${page.title}</span>
            </td>
            <td class="px-6 py-4">
                <code class="text-xs bg-gray-100 px-2 py-1 rounded text-blue-700">${page.slug}</code>
            </td>
            <td class="px-6 py-4">
                <span class="text-xs bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full font-medium">${page.template}</span>
            </td>
            <td class="px-6 py-4">
                <button onclick="toggleActive(${page.id}, ${page.is_active})"
                    class="relative inline-flex items-center w-10 h-5 rounded-full transition-colors ${page.is_active ? 'bg-green-500' : 'bg-gray-300'}">
                    <span class="absolute w-4 h-4 bg-white rounded-full shadow transition-transform ${page.is_active ? 'translate-x-5' : 'translate-x-1'}"></span>
                </button>
            </td>
            <td class="px-6 py-4 text-sm text-gray-400">
                ${new Date(page.updated_at).toLocaleDateString('tr-TR')}
            </td>
            <td class="px-6 py-4 text-right">
                <div class="flex items-center justify-end gap-2">
                    <a href="/admin/pages/${page.id}/edit"
                        class="p-2 rounded-lg hover:bg-blue-50 text-gray-400 hover:text-blue-600 transition" title="Edit">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </a>
                    <a href="/${page.slug}" target="_blank"
                        class="p-2 rounded-lg hover:bg-green-50 text-gray-400 hover:text-green-600 transition" title="Preview">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>
                    <button onclick="openDeleteModal(${page.id}, '${page.title.replace(/'/g, "\\'")}')"
                        class="p-2 rounded-lg hover:bg-red-50 text-gray-400 hover:text-red-600 transition" title="Delete">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

/* ── Create ── */
function openCreateModal() {
    document.getElementById('createModal').classList.remove('hidden');
    document.getElementById('newTitle').focus();
}

function closeCreateModal() {
    document.getElementById('createModal').classList.add('hidden');
    document.getElementById('createError').classList.add('hidden');
    document.getElementById('newTitle').value = '';
    document.getElementById('newSlug').value = '';
    document.getElementById('newTemplate').value = '';
}

// Titletan otomatik slug üret — DOMContentLoaded garantisi
document.addEventListener('DOMContentLoaded', function () {
    const titleInput = document.getElementById('newTitle');
    const slugInput  = document.getElementById('newSlug');

    if (titleInput) {
        titleInput.addEventListener('input', function () {
            const slug = this.value.toLowerCase()
                .replace(/ş/g,'s').replace(/ı/g,'i').replace(/ç/g,'c')
                .replace(/ü/g,'u').replace(/ö/g,'o').replace(/ğ/g,'g')
                .replace(/[^a-z0-9\s-]/g,'').replace(/[\s-]+/g,'-').replace(/^-|-$/g,'');
            if (slugInput) slugInput.value = slug;
            const preview = document.getElementById('slugPreview');
            if (preview) preview.textContent = slug || 'slug';
        });
    }

    if (slugInput) {
        slugInput.addEventListener('input', function () {
            const preview = document.getElementById('slugPreview');
            if (preview) preview.textContent = this.value || 'slug';
        });
    }

    loadPages();
});

async function createPage() {
    const title    = document.getElementById('newTitle').value.trim();
    const slug     = document.getElementById('newSlug').value.trim();
    const template = document.getElementById('newTemplate').value;
    const isActive = document.getElementById('newIsActive').checked;
    const errDiv   = document.getElementById('createError');

    if (!title || !slug || !template) {
        errDiv.textContent = 'Title, slug and template are required.';
        errDiv.classList.remove('hidden');
        return;
    }

    try {
        const res = await fetch(`${API_BASE}/pages`, {
            method: 'POST',
            headers: authHeaders(),
            body: JSON.stringify({ title, slug, template, is_active: isActive, type: 'dynamic' })
        });

        const data = await res.json();

        if (!res.ok) {
            const msg = data.errors ? Object.values(data.errors).flat().join(' ') : (data.message || 'Failed to create page.');
            errDiv.textContent = msg;
            errDiv.classList.remove('hidden');
            return;
        }

        closeCreateModal();
        loadPages();
    } catch (e) {
        errDiv.textContent = 'Failed to create page.';
        errDiv.classList.remove('hidden');
    }
}

/* ── Toggle Active ── */
async function toggleActive(id, current) {
    try {
        await fetch(`${API_BASE}/pages/${id}/toggle-active`, {
            method: 'PATCH',
            headers: authHeaders()
        });
        loadPages();
    } catch (e) {
        alert('Failed to update status.');
    }
}

/* ── Delete ── */
function openDeleteModal(id, name) {
    deleteTargetId = id;
    document.getElementById('deletePageName').textContent = name;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    deleteTargetId = null;
    document.getElementById('deleteModal').classList.add('hidden');
}

async function confirmDelete() {
    if (!deleteTargetId) return;
    try {
        const res = await fetch(`${API_BASE}/pages/${deleteTargetId}`, {
            method: 'DELETE',
            headers: authHeaders()
        });
        const data = await res.json();
        if (!res.ok) {
            alert(data.message || 'Failed to delete page.');
            return;
        }
        closeDeleteModal();
        loadPages();
    } catch (e) {
        alert('Failed to delete page.');
    }
}

/* ── Init DOMContentLoaded içinde ── */
</script>
@endpush
