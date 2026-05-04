@extends('admin.layouts.app')

@section('content')

<div class="p-6">
    <h2 class="text-xl font-bold mb-4 text-gray-800">Media Management</h2>

    {{-- ALERT --}}
    @include('components.alert')

    {{-- UPLOAD AREA (Sürükle-Bırak Yeni Yükleme) --}}
    <div id="drop-area" 
         class="relative border-4 border-dashed border-gray-300 p-12 text-center rounded-xl hover:border-blue-500 hover:bg-blue-50 transition-all group">
        
        <input type="file" id="file-input" accept="image/*" multiple 
               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
        
        <div class="pointer-events-none">
            <div class="text-5xl text-gray-400 group-hover:text-blue-500 mb-4">☁️</div>
            <p class="text-lg text-gray-600">Drag and drop files here or <span class="text-blue-600 font-bold">click</span></p>
            <p class="text-sm text-gray-400 mt-2">PNG, JPG, WEBP, GIF (Max: 512MB)</p>
        </div>
    </div>

    {{-- SEARCH --}}
    <div class="relative mt-6">
        <input type="text" id="search" 
               placeholder="Search by file name..." 
               class="w-full border-2 border-gray-200 p-3 pl-10 rounded-lg focus:border-blue-500 outline-none transition-all">
        <span class="absolute left-3 top-3.5 text-gray-400">🔍</span>
    </div>

    {{-- FILE LIST --}}
    <div id="file-list" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6 mt-8">
        {{-- JS ile dolacak --}}
    </div>
</div>

{{-- DÜZENLEME MODAL (İsim ve Resim Güncelleme) --}}
<div id="modal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-[100]">
    <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-md mx-4">
        <h3 class="text-lg font-bold mb-4 flex items-center">📝 Edit File</h3>
        
        <div class="space-y-4">
            {{-- İsim Alanı --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">File Name</label>
                <input type="text" id="edit-name" class="w-full border-2 border-gray-100 p-3 rounded-lg focus:border-blue-500 outline-none">
            </div>

            {{-- Resim Değiştirme Alanı (Direkt Buton Etkileşimi) --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Change Image (Optional)</label>
                <input type="file" id="edit-file" accept="image/*" 
                       class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                <p class="text-[10px] text-gray-400 mt-1">* If you select a new image, the old one will be permanently deleted.</p>
            </div>
        </div>

        <div class="flex justify-end gap-3 mt-6">
            <button onclick="closeModal()" class="px-5 py-2 text-gray-500 hover:bg-gray-100 rounded-lg font-medium transition">Cancel</button>
            <button onclick="updateFile()" class="px-5 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 shadow-lg shadow-blue-200 transition">Update</button>
        </div>
    </div>
</div>

{{-- SİLME ONAY MODAL --}}
<div id="confirmContainer" class="fixed inset-0 z-[200] hidden items-center justify-center bg-black/50 backdrop-blur-sm transition-opacity">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl text-center">
        <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">⚠️</div>
        <h3 id="confirmTitle" class="mb-2 text-lg font-bold text-gray-900">Confirm</h3>
        <p id="confirmMessage" class="mb-6 text-sm text-gray-500">Are you sure?</p>
        <div class="flex justify-center gap-3">
            <button id="confirmCancel" onclick="hideConfirm(false)" class="flex-1 rounded-xl bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200">Cancel</button>
            <button id="confirmOk" onclick="hideConfirm(true)" class="flex-1 rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700 shadow-sm">Yes</button>
        </div>
    </div>
</div>

{{-- TOAST CONTAINER --}}
<div id="alertContainer" class="fixed top-5 right-5 z-[300] flex flex-col gap-3 w-80 pointer-events-none hidden"></div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('file-input');
    const dropArea = document.getElementById('drop-area');
    const list = document.getElementById('file-list');
    const search = document.getElementById('search');
    const csrfToken = '{{ csrf_token() }}';
    const API = "{{ url('api/files') }}"; 
    
    let allFiles = [];
    let selectedId = null;

    // --- UTILITY FONKSİYONLAR ---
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
        alertBox.className = `rounded-xl border p-4 shadow-lg ${selected.bg} ${selected.border} ${selected.text} flex items-start gap-3 opacity-0 transform transition-all duration-300 pointer-events-auto`;
        alertBox.innerHTML = `<span class="text-lg font-bold mt-0.5">${selected.icon}</span><div class="text-sm leading-relaxed">${message}</div>`;
        container.classList.remove('hidden');
        container.appendChild(alertBox);
        requestAnimationFrame(() => alertBox.classList.remove('opacity-0'));
        const timer = setTimeout(() => {
            alertBox.classList.add('opacity-0');
            setTimeout(() => {
                alertBox.remove();
                if (!container.children.length) container.classList.add('hidden');
            }, 200);
        }, 4000);
    }

    function parseApiError(result) {
        if (!result) return ['Bilinmeyen bir hata oluştu.'];
        if (typeof result === 'string') return [result];
        if (result.message && !result.errors && !result.error) return [result.message];
        if (result.error && !result.errors) return [result.error];
        if (result.errors) return Object.values(result.errors).flat();
        return ['Bilinmeyen bir hata oluştu.'];
    }

    window.showConfirm = async function({ title = 'Onayla', message = 'Emin misiniz?', confirmText = 'Evet', cancelText = 'Vazgeç' } = {}) {
        const overlay = document.getElementById('confirmContainer');
        document.getElementById('confirmTitle').textContent = title;
        document.getElementById('confirmMessage').textContent = message;
        document.getElementById('confirmOk').textContent = confirmText;
        document.getElementById('confirmCancel').textContent = cancelText;
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        return new Promise(resolve => { window.confirmResolve = resolve; });
    }

    window.hideConfirm = function(result) {
        const overlay = document.getElementById('confirmContainer');
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
        if (window.confirmResolve) { window.confirmResolve(result); window.confirmResolve = null; }
    }

    // --- TEMEL İŞLEMLER ---
    async function fetchFiles() {
        try {
            const res = await fetch(API);
            allFiles = await res.json();
            render();
        } catch (err) { showAlert('error', "Dosya listesi yüklenemedi."); }
    }

    const render = function() {
        const keyword = search.value.toLowerCase();
        list.innerHTML = '';
        allFiles.filter(f => f.file_name.toLowerCase().includes(keyword)).forEach(f => {
            const safeName = f.file_name.replace(/'/g, "\\'"); 
            list.innerHTML += `
                <div class="group bg-white border border-gray-200 rounded-lg p-3 shadow-sm hover:shadow-md transition">
                    <div class="relative overflow-hidden rounded-md h-32 mb-2 bg-gray-50">
                        <img src="${f.url}" class="w-full h-full object-cover">
                    </div>
                    <p class="text-xs font-semibold text-gray-700 truncate mb-3" title="${f.file_name}">${f.file_name}</p>
                    <div class="flex justify-between gap-2">
                        <button onclick="navigator.clipboard.writeText('${f.url}').then(() => showAlert('success', 'URL kopyalandı!')).catch(() => showAlert('error', 'Kopyalama başarısız.'))" class="flex-1 text-[10px] bg-gray-50 text-gray-600 py-1 rounded hover:bg-gray-200 transition font-bold">COPY URL</button>
                        <button onclick="openModal(${f.id}, '${safeName}')" class="flex-1 text-[10px] bg-blue-50 text-blue-600 py-1 rounded hover:bg-blue-600 hover:text-white transition font-bold">EDIT</button>
                        <button onclick="deleteFile(${f.id})" class="flex-1 text-[10px] bg-red-50 text-red-600 py-1 rounded hover:bg-red-600 hover:text-white transition font-bold">DELETE</button>
                    </div>
                </div>`;
        });
    };

    window.uploadFiles = async function(files) {
        if (files.length === 0) return;
        for (let file of files) {
            const formData = new FormData();
            formData.append('file', file);
            try {
                const res = await fetch(API, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                    body: formData
                });
                const result = await res.json();
                if (!res.ok) { showAlert('error', parseApiError(result)); continue; }
                showAlert('success', result.message || 'Dosya yüklendi.');
            } catch (err) { showAlert('error', 'Sunucu hatası.'); }
        }
        fileInput.value = '';
        fetchFiles();
    }

    window.deleteFile = async function(id) {
        const confirmed = await showConfirm({ title: 'Silme Onayı', message: 'Dosya kalıcı olarak silinecek. Onaylıyor musunuz?' });
        if (!confirmed) return;
        try {
            const res = await fetch(`${API}/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
            const result = await res.json();
            if (!res.ok) { showAlert('error', parseApiError(result)); return; }
            showAlert('success', result.message || 'Silindi.');
            fetchFiles();
        } catch (err) { showAlert('error', 'Silinemedi.'); }
    };

    window.openModal = function(id, name) {
        selectedId = id;
        document.getElementById('edit-name').value = name;
        document.getElementById('edit-file').value = ''; // Inputu sıfırla
        const modal = document.getElementById('modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    window.closeModal = function() {
        document.getElementById('modal').classList.add('hidden');
        document.getElementById('modal').classList.remove('flex');
    };

    window.updateFile = async function() {
        const name = document.getElementById('edit-name').value;
        const fileInputEdit = document.getElementById('edit-file');
        
        // Form verisi hazırlama
        const formData = new FormData();
        formData.append('file_name', name);
        formData.append('_method', 'PUT'); // Laravel Multipart PUT desteği için

        if (fileInputEdit.files[0]) {
            formData.append('file', fileInputEdit.files[0]);
        }

        try {
            const res = await fetch(`${API}/${selectedId}`, {
                method: 'POST', // İçerdeki _method:PUT sayesinde Laravel PUT olarak işler
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: formData
            });
            const result = await res.json();
            if (!res.ok) { showAlert('error', parseApiError(result)); return; }
            
            showAlert('success', result.message || 'Güncellendi.');
            closeModal();
            fetchFiles();
        } catch (err) { showAlert('error', 'Güncelleme başarısız.'); }
    };

    // --- EVENT LISTENERS ---
    fileInput.addEventListener('change', function() { uploadFiles(this.files); });
    search.addEventListener('input', render);
    ['dragenter', 'dragover'].forEach(n => {
        fileInput.addEventListener(n, (e) => { e.preventDefault(); dropArea.classList.add('border-blue-500', 'bg-blue-50'); });
    });
    ['dragleave', 'drop'].forEach(n => {
        fileInput.addEventListener(n, (e) => { e.preventDefault(); dropArea.classList.remove('border-blue-500', 'bg-blue-50'); });
    });
    fileInput.addEventListener('drop', (e) => { uploadFiles(e.dataTransfer.files); });

    fetchFiles();
});
</script>
@endpush