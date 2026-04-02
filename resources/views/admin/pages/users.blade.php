@extends('admin.layouts.app')
@section('content')

<div class="flex">

    <div class="flex-1 p-6">

        <div class="bg-white p-6 rounded shadow">

            <h2 class="text-xl font-bold mb-4">Kullanıcılar</h2>

            {{-- ADD USER --}}
            <div class="flex gap-2 mb-4">
                <input id="email" placeholder="Email" class="border p-2">
                <input id="password" placeholder="Password" class="border p-2">
                <button onclick="addUser()" class="bg-blue-500 text-white px-4">
                    Ekle
                </button>
            </div>

            {{-- TABLE --}}
            <table class="w-full border" id="userTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>

        </div>

    </div>

</div>

<script>

const API = '/api/users';

async function getUsers() {
    const res = await fetch(API, {
        credentials: 'include'
    });

    const data = await res.json();

    const tbody = document.querySelector('#userTable tbody');
    tbody.innerHTML = '';

    data.forEach(user => {
        tbody.innerHTML += `
            <tr>
                <td>
                    <input value="${user.name}" onchange="updateUser(${user.id}, this.value)">
                </td>
                <td>
                    <input value="${user.email}" onchange="updateUser(${user.id}, this.value)">
                </td>
                <td>
                    <button class="bg-red-500 text-white px-4 py-2" onclick="deleteUser(${user.id})">Sil</button>
                </td>
            </tr>
        `;
    });
}

async function addUser() {
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    await fetch(API, {
        method: 'POST',
        credentials: 'include',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ email, password })
    });

    getUsers();
}

async function updateUser(id, email) {
    await fetch(`${API}/${id}`, {
        method: 'PATCH',
        credentials: 'include',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ name,email })
    });
}

async function deleteUser(id) {
    await fetch(`${API}/${id}`, {
        method: 'DELETE',
        credentials: 'include'
    });

    getUsers();
}

getUsers();

</script>

@endsection