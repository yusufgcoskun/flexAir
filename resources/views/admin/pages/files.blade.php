@extends('admin.layouts.app')

@section('content')

<div class="p-6">
    <h2 class="text-xl font-bold mb-4 text-gray-800">Media Management</h2>

    @include('components.alert')

    {{-- UPLOAD AREA --}}
    <div id="drop-area"
         class="relative border-4 border-dashed border-gray-300 p-12 text-center rounded-xl hover:border-blue-500 hover:bg-blue-50 transition-all group">
        <input type="file" id="file-input" accept="image/*" multiple
               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
        <div class="pointer-events-none">
            <div class="text-5xl text-gray-400 group-hover:text-blue-500 mb-4">☁️</div>
            <p class="text-lg text-gray-600">Drag and drop files here or <span class="text-blue-600 font-bold">click</span></p>
            <p class="text-sm text-gray-400 mt-2">PNG, JPG, WEBP, GIF (Max: 76MB)</p>
        </div>
    </div>

    {{-- SEARCH & PAGINATION CONTROLS --}}
    <div class="flex flex-col md:flex-row items-center justify-between gap-4 mt-6 mb-4">
        <div class="relative flex-1 max-w-md">
            <input type="text" id="search"
                   placeholder="Search by file name..."
                   class="w-full border-2 border-gray-200 p-3 pl-10 rounded-lg focus:border-blue-500 outline-none transition-all">
            <span class="absolute left-3 top-3.5 text-gray-400">🔍</span>
        </div>
        <div class="flex items-center gap-3">
            <label class="text-sm font-medium text-gray-600">Show per page:</label>
            <select id="perPageSelect" class="border-2 border-gray-200 px-3 py-2 rounded-lg focus:border-blue-500 outline-none text-sm font-medium">
                <option value="24" selected>24</option>
                <option value="50">50</option>
                <option value="70">70</option>
            </select>
        </div>
    </div>

    {{-- FILE LIST --}}
    <div id="file-list" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6 mt-8"></div>

    {{-- PAGINATION --}}
    <div id="pagination-container" class="hidden mt-8 flex flex-col items-center gap-4 border-t border-gray-200 pt-6">
        <div class="text-sm text-gray-600">
            <span id="pagination-info">Showing 1-24 of 100</span>
        </div>
        <div id="pagination-buttons" class="flex items-center gap-2 flex-wrap justify-center"></div>
    </div>
</div>

{{-- EDIT MODAL --}}
<div id="modal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-[100]">
    <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-md mx-4">
        <h3 class="text-lg font-bold mb-4">📝 Edit File</h3>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">File Name</label>
                <input type="text" id="edit-name" class="w-full border-2 border-gray-100 p-3 rounded-lg focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Change Image (Optional)</label>
                <input type="file" id="edit-file" accept="image/*"
                       class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                <p class="text-[10px] text-gray-400 mt-1">* Old image will be permanently deleted.</p>
            </div>
        </div>
        <div class="flex justify-end gap-3 mt-6">
            <button onclick="closeModal()" class="px-5 py-2 text-gray-500 hover:bg-gray-100 rounded-lg font-medium transition">Cancel</button>
            <button onclick="updateFile()" class="px-5 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition">Update</button>
        </div>
    </div>
</div>

{{-- CONFIRM MODAL --}}
<div id="confirmContainer" class="fixed inset-0 z-[200] hidden items-center justify-center bg-black/50 backdrop-blur-sm">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl text-center">
        <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">⚠️</div>
        <h3 id="confirmTitle" class="mb-2 text-lg font-bold text-gray-900">Confirm</h3>
        <p id="confirmMessage" class="mb-6 text-sm text-gray-500">Are you sure?</p>
        <div class="flex justify-center gap-3">
            <button onclick="hideConfirm(false)" class="flex-1 rounded-xl bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200">Cancel</button>
            <button onclick="hideConfirm(true)" class="flex-1 rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">Yes</button>
        </div>
    </div>
</div>

{{-- TOAST --}}
<div id="alertContainer" class="fixed top-5 right-5 z-[300] flex flex-col gap-3 w-80 pointer-events-none hidden"></div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput  = document.getElementById('file-input');
    const dropArea   = document.getElementById('drop-area');
    const list       = document.getElementById('file-list');
    const search     = document.getElementById('search');
    const perPageSelect = document.getElementById('perPageSelect');
    const csrfToken  = '{{ csrf_token() }}';
    const API        = "{{ url('api/files') }}";

    let allFiles   = [];
    let selectedId = null;
    let currentPage = 1;
    let perPage = 24;
    let filteredFiles = [];

    // Token cookie'den al
    function getToken() {
        return document.cookie.split(';').map(c => c.trim())
            .find(c => c.startsWith('token='))?.split('=')[1] || '';
    }

    // -mobile içeren dosyaları gizle (slide varyantları)
    function isMobileVariant(f) {
        return (f.file_name || '').includes('-mobile');
    }

    /* ── ALERTS ───────────────────────────────── */
    function showAlert(type, message) {
        if (Array.isArray(message)) { message.forEach(m => showAlert(type, m)); return; }
        const container = document.getElementById('alertContainer');
        const opts = {
            success: { bg:'bg-green-50', border:'border-green-200', text:'text-green-700', icon:'✓' },
            error:   { bg:'bg-red-50',   border:'border-red-200',   text:'text-red-700',   icon:'⚠' },
            info:    { bg:'bg-blue-50',  border:'border-blue-200',  text:'text-blue-700',  icon:'ℹ' },
        };
        const s = opts[type] || opts.info;
        const box = document.createElement('div');
        box.className = `rounded-xl border p-4 shadow-lg ${s.bg} ${s.border} ${s.text} flex items-start gap-3 opacity-0 transition-all duration-300 pointer-events-auto`;
        box.innerHTML = `<span class="text-lg font-bold mt-0.5">${s.icon}</span><div class="text-sm leading-relaxed">${message}</div>`;
        container.classList.remove('hidden');
        container.appendChild(box);
        requestAnimationFrame(() => box.classList.remove('opacity-0'));
        setTimeout(() => {
            box.classList.add('opacity-0');
            setTimeout(() => { box.remove(); if (!container.children.length) container.classList.add('hidden'); }, 200);
        }, 4000);
    }

    function parseApiError(r) {
        if (!r) return ['Bilinmeyen hata.'];
        if (typeof r === 'string') return [r];
        if (r.errors) return Object.values(r.errors).flat();
        if (r.error) return [r.error];
        if (r.message) return [r.message];
        return ['Bilinmeyen hata.'];
    }

    /* ── CONFIRM ──────────────────────────────── */
    window.showConfirm = async function({ title='Onayla', message='Emin misiniz?' } = {}) {
        const ov = document.getElementById('confirmContainer');
        document.getElementById('confirmTitle').textContent   = title;
        document.getElementById('confirmMessage').textContent = message;
        ov.classList.remove('hidden'); ov.classList.add('flex');
        return new Promise(r => { window.confirmResolve = r; });
    };
    window.hideConfirm = function(r) {
        const ov = document.getElementById('confirmContainer');
        ov.classList.add('hidden'); ov.classList.remove('flex');
        if (window.confirmResolve) { window.confirmResolve(r); window.confirmResolve = null; }
    };

    /* ── FETCH & RENDER ───────────────────────── */
    async function fetchFiles() {
        try {
            const res = await fetch(API, {
                headers: { 'Authorization': `Bearer ${getToken()}`, 'Accept': 'application/json' }
            });
            allFiles = await res.json();
            render();
        } catch (err) { showAlert('error', 'Dosya listesi yüklenemedi.'); }
    }

    function render() {
        const kw = search.value.toLowerCase();
        // Mobile varyantları gizle ve filtrele
        filteredFiles = allFiles
            .filter(f => !isMobileVariant(f))
            .filter(f => f.file_name.toLowerCase().includes(kw));

        // Sayfa kontrolü
        const totalPages = Math.ceil(filteredFiles.length / perPage);
        currentPage = Math.min(Math.max(currentPage, 1), totalPages);

        // Sayfaya göre dosyaları al
        const start = (currentPage - 1) * perPage;
        const paged = filteredFiles.slice(start, start + perPage);

        list.innerHTML = '';
        paged.forEach(f => {
            const safeName = (f.file_name || '').replace(/'/g, "\\'");
            const div = document.createElement('div');
            div.className = 'group bg-white border border-gray-200 rounded-lg p-3 shadow-sm hover:shadow-md transition';
            div.innerHTML = `
                <div class="relative overflow-hidden rounded-md h-32 mb-2 bg-gray-50">
                    <img src="${f.url}" class="w-full h-full object-cover" onerror="this.parentElement.innerHTML='<div class=\\'flex items-center justify-center h-full text-gray-300 text-xs\\'>${safeName}</div>'">
                </div>
                <p class="text-xs font-semibold text-gray-700 truncate mb-3" title="${f.file_name}">${f.file_name}</p>
                <div class="flex justify-between gap-2">
                    <button onclick="navigator.clipboard.writeText('${f.url}').then(()=>showAlert('success','URL kopyalandı!')).catch(()=>showAlert('error','Kopyalama başarısız.'))"
                        class="flex-1 text-[10px] bg-gray-50 text-gray-600 py-1 rounded hover:bg-gray-200 transition font-bold">COPY URL</button>
                    <button onclick="openModal(${f.id}, '${safeName}')"
                        class="flex-1 text-[10px] bg-blue-50 text-blue-600 py-1 rounded hover:bg-blue-600 hover:text-white transition font-bold">EDIT</button>
                    <button onclick="deleteFile(${f.id})"
                        class="flex-1 text-[10px] bg-red-50 text-red-600 py-1 rounded hover:bg-red-600 hover:text-white transition font-bold">DELETE</button>
                </div>`;
            list.appendChild(div);
        });

        if (!paged.length) {
            list.innerHTML = '<p class="col-span-6 text-center text-gray-400 py-16">Dosya bulunamadı.</p>';
        }

        // Sayfalama butonlarını render et
        renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
        const container = document.getElementById('pagination-container');
        const info = document.getElementById('pagination-info');
        const buttons = document.getElementById('pagination-buttons');

        if (totalPages <= 1) {
            container.classList.add('hidden');
            return;
        }

        container.classList.remove('hidden');

        // Info text
        const start = (currentPage - 1) * perPage + 1;
        const end = Math.min(start + perPage - 1, filteredFiles.length);
        info.textContent = `Showing ${start}-${end} of ${filteredFiles.length}`;

        // Sayfa butonları
        buttons.innerHTML = '';

        // Önceki buton
        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.textContent = '← Previous';
        prevBtn.disabled = currentPage <= 1;
        prevBtn.className = 'px-3 py-2 rounded-lg text-sm font-medium border-2 border-gray-200 text-gray-600 hover:border-blue-400 hover:text-blue-600 disabled:opacity-30 disabled:cursor-not-allowed transition';
        prevBtn.onclick = () => { currentPage--; render(); window.scrollTo(0, 0); };
        buttons.appendChild(prevBtn);

        // Sayfa numaraları
        const pageNumbers = buildPageNumbers(currentPage, totalPages);
        pageNumbers.forEach(p => {
            if (p === '...') {
                const span = document.createElement('span');
                span.textContent = '…';
                span.className = 'px-2 text-gray-400';
                buttons.appendChild(span);
            } else {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = p;
                btn.className = p === currentPage
                    ? 'w-10 h-10 rounded-lg font-bold bg-blue-600 text-white border-2 border-blue-600'
                    : 'w-10 h-10 rounded-lg border-2 border-gray-200 text-gray-600 hover:border-blue-400 hover:text-blue-600 transition';
                btn.onclick = () => { currentPage = p; render(); window.scrollTo(0, 0); };
                buttons.appendChild(btn);
            }
        });

        // Sonraki buton
        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.textContent = 'Next →';
        nextBtn.disabled = currentPage >= totalPages;
        nextBtn.className = 'px-3 py-2 rounded-lg text-sm font-medium border-2 border-gray-200 text-gray-600 hover:border-blue-400 hover:text-blue-600 disabled:opacity-30 disabled:cursor-not-allowed transition';
        nextBtn.onclick = () => { currentPage++; render(); window.scrollTo(0, 0); };
        buttons.appendChild(nextBtn);
    }

    function buildPageNumbers(current, total) {
        if (total <= 7) return Array.from({length: total}, (_, i) => i + 1);
        const pages = [];
        if (current <= 4) {
            for (let i = 1; i <= 5; i++) pages.push(i);
            pages.push('...');
            pages.push(total);
        } else if (current >= total - 3) {
            pages.push(1);
            pages.push('...');
            for (let i = total - 4; i <= total; i++) pages.push(i);
        } else {
            pages.push(1);
            pages.push('...');
            for (let i = current - 1; i <= current + 1; i++) pages.push(i);
            pages.push('...');
            pages.push(total);
        }
        return pages;
    }

    /* ── UPLOAD ───────────────────────────────── */
    window.uploadFiles = async function(files) {
        if (!files.length) return;
        for (const file of files) {
            const fd = new FormData();
            fd.append('file', file);
            try {
                const res = await fetch(API, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json', 'Authorization': `Bearer ${getToken()}` },
                    body: fd,
                });
                const r = await res.json();
                if (!res.ok) { showAlert('error', parseApiError(r)); continue; }
                showAlert('success', r.message || 'Yüklendi.');
            } catch { showAlert('error', 'Sunucu hatası.'); }
        }
        fileInput.value = '';
        fetchFiles();
    };

    /* ── DELETE ───────────────────────────────── */
    window.deleteFile = async function(id) {
        const ok = await showConfirm({ title: 'Silme Onayı', message: 'Dosya kalıcı olarak silinecek. Onaylıyor musunuz?' });
        if (!ok) return;
        try {
            const res = await fetch(`${API}/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json', 'Authorization': `Bearer ${getToken()}` },
            });
            const r = await res.json();
            if (!res.ok) { showAlert('error', parseApiError(r)); return; }
            showAlert('success', r.message || 'Silindi.');
            fetchFiles();
        } catch { showAlert('error', 'Silinemedi.'); }
    };

    /* ── MODAL ────────────────────────────────── */
    window.openModal = function(id, name) {
        selectedId = id;
        document.getElementById('edit-name').value = name;
        document.getElementById('edit-file').value = '';
        const m = document.getElementById('modal');
        m.classList.remove('hidden'); m.classList.add('flex');
    };
    window.closeModal = function() {
        const m = document.getElementById('modal');
        m.classList.add('hidden'); m.classList.remove('flex');
    };
    window.updateFile = async function() {
        const fd = new FormData();
        fd.append('file_name', document.getElementById('edit-name').value);
        fd.append('_method', 'PUT');
        const f = document.getElementById('edit-file').files[0];
        if (f) fd.append('file', f);
        try {
            const res = await fetch(`${API}/${selectedId}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json', 'Authorization': `Bearer ${getToken()}` },
                body: fd,
            });
            const r = await res.json();
            if (!res.ok) { showAlert('error', parseApiError(r)); return; }
            showAlert('success', r.message || 'Güncellendi.');
            closeModal(); fetchFiles();
        } catch { showAlert('error', 'Güncelleme başarısız.'); }
    };

    /* ── EVENTS ───────────────────────────────── */
    fileInput.addEventListener('change', function() { uploadFiles(this.files); });
    search.addEventListener('input', function() { currentPage = 1; render(); });
    perPageSelect.addEventListener('change', function() { 
        perPage = parseInt(this.value); 
        currentPage = 1; 
        render(); 
    });
    ['dragenter','dragover'].forEach(n => fileInput.addEventListener(n, e => { e.preventDefault(); dropArea.classList.add('border-blue-500','bg-blue-50'); }));
    ['dragleave','drop'].forEach(n => fileInput.addEventListener(n, e => { e.preventDefault(); dropArea.classList.remove('border-blue-500','bg-blue-50'); }));
    fileInput.addEventListener('drop', e => uploadFiles(e.dataTransfer.files));

    fetchFiles();
});
</script>
@endpush