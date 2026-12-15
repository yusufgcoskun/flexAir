@extends('admin.layouts.app')
@section('content')

<div class="flex">
    <div class="flex-1 p-6">
        <div class="p-6">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center justify-between mb-4">
                <h2 class="text-xl font-bold">Users</h2>

                <button onclick="openModal()" 
                    class="bg-blue-500 text-white px-4 py-2 rounded text-center">
                    + Add New User
                </button>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
                <table class="min-w-full table-fixed divide-y divide-gray-200" id="userTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Name</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Email</th>
                            <th scope="col" class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white"></tbody>
                </table>
            </div>

        </div>
    </div>
</div>

{{-- MODAL --}}
<div id="userModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center px-4">
    <div class="bg-white p-6 rounded w-full max-w-md">

        <h2 id="modalTitle" class="text-lg font-bold mb-4">Add User</h2>

        <input type="hidden" id="userId">

        <div class="mb-3">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
            <input id="name" placeholder="Name" class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
        </div>

        <div class="mb-3">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
            <input id="email" placeholder="Email" class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
        </div>

        <div class="mb-3">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
            <input id="password" type="password" placeholder="Password" class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 shadow-sm outline-none transition focus:border-blue-300 focus:ring-2 focus:ring-blue-200" />
        </div>

        <div class="flex justify-end gap-2">
            <button onclick="closeModal()" class="rounded-lg border border-gray-200 bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-200">
                Cancel
            </button>
            <button onclick="saveUser()" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                Save
            </button>
        </div>

    </div>
</div>

@include('components.alert')

<script>
const API = '/api/users';
let editMode = false;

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

async function getUsers() {
    const res = await fetch(API, { credentials: 'include' });
    const data = await res.json();

    const tbody = document.querySelector('#userTable tbody');
    tbody.innerHTML = '';

    data.forEach(user => {
        tbody.innerHTML += `
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3 break-words whitespace-normal text-sm text-gray-700">${user.name ?? ''}</td>
                <td class="px-4 py-3 break-words whitespace-normal text-sm text-gray-700">${user.email}</td>
                <td class="px-4 py-3 whitespace-nowrap text-sm text-center">
                    <button class="inline-flex items-center justify-center rounded-md bg-yellow-500 px-3 py-1 text-sm font-medium text-white hover:bg-yellow-600 transition"
                        onclick='editUser(${JSON.stringify(user)})'>
                        Edit
                    </button>
                    <button class="inline-flex items-center justify-center rounded-md bg-red-500 px-3 py-1 text-sm font-medium text-white hover:bg-red-600 transition"
                        onclick="deleteUser(${user.id})">
                        Delete
                    </button>
                </td>
            </tr>
        `;
    });
}

function openModal() {
    editMode = false;
    document.getElementById('modalTitle').innerText = "Add User";

    document.getElementById('userId').value = '';
    document.getElementById('name').value = '';
    document.getElementById('email').value = '';
    document.getElementById('password').value = '';

    document.getElementById('userModal').classList.remove('hidden');
    document.getElementById('userModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('userModal').classList.add('hidden');
}

function editUser(user) {
    editMode = true;

    document.getElementById('modalTitle').innerText = "Edit User";

    document.getElementById('userId').value = user.id;
    document.getElementById('name').value = user.name ?? '';
    document.getElementById('email').value = user.email;
    document.getElementById('password').value = '';

    document.getElementById('userModal').classList.remove('hidden');
    document.getElementById('userModal').classList.add('flex');
}

async function saveUser() {
    const id = document.getElementById('userId').value;
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    let body = { name, email };

    // şifre sadece doluysa gönder
    if (password) {
        body.password = password;
    }

    let res;
    if (editMode) {
        // 1. E-posta alanına bir şey yazılmışsa, geçerli bir e-posta mı?
        const isEmailInvalid = email && !email.includes('@');
        
        // 2. Şifre alanına bir şey yazılmışsa, 6 karakterden kısa mı?
        const isPasswordInvalid = password && password.length < 6;
        
        // 3. En azından bir alanın doldurulduğundan emin olmak isteyebilirsin (Boş istek atmamak için)
        const isAnyFieldFilled = name || email || password;

        if (isEmailInvalid || isPasswordInvalid || !isAnyFieldFilled) {
            showAlert('error', 'Please ensure all fields are filled out correctly.');
            return;
        }

        // 4. Sadece içi dolu olan (değişen) alanları body'ye ekle
        const patchBody = {};
        if (name) patchBody.name = name;
        if (email) patchBody.email = email;
        if (password) patchBody.password = password;

        res = await fetch(`${API}/${id}`, {
            method: 'PATCH',
            credentials: 'include',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(patchBody) // Sadece değişen veriler gider
        });
    } else {
        if (!name || !email || !password || password.length < 6 || !email.includes('@')) {
            showAlert('error', 'Please fill in all required fields correctly. Password must be at least 6 characters.');
            return;
        }
        res = await fetch(API, {
            method: 'POST',
            credentials: 'include',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ ...body, password })
        });
    }

    const result = await res.json();
    if (!res.ok) {
        showAlert('error', parseApiError(result));
        return;
    }

    showAlert('success', editMode ? 'User updated successfully.' : 'User added successfully.');
    closeModal();
    getUsers();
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

async function deleteUser(id) {
    const confirmed = await showConfirm({
        title: 'Silme Onayı',
        message: 'Bu kullanıcıyı silmek istediğine emin misin?',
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

    showAlert('success', result.message || 'User deleted.');
    getUsers();
}

getUsers();
</script>

@endsection