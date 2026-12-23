@extends('layouts.frontend')
@section('title', 'Sign in or create an account - FlexAir Shop')
@section('content')

<section class="min-h-[65vh] bg-slate-50 px-4 py-14 sm:py-20">
    <div class="mx-auto max-w-lg mt-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-xl sm:p-10">
        <h1 class="mt-5 text-3xl font-bold text-slate-900">{{ __('Welcome to FlexAir Shop') }}</h1>
        <p class="mt-2 text-slate-600">{{ __('Sign in to your account or create one to continue.') }}</p>

        <div class="mt-7 grid grid-cols-2 rounded-xl bg-slate-100 p-1">
            <button id="show-login" type="button" class="rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 shadow">{{ __('Sign in') }}</button>
            <button id="show-register" type="button" class="rounded-lg px-4 py-2.5 text-sm font-semibold text-slate-600">{{ __('Create account') }}</button>
        </div>

        <a href="{{ route('auth.google', ['next' => $next]) }}" class="mt-5 flex w-full items-center justify-center gap-3 rounded-xl border border-slate-300 px-4 py-3 font-semibold text-slate-700 transition hover:bg-slate-50">
            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 48 48">
                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.76 7.18l7.73 6C44.42 38.05 46.98 31.93 46.98 24.55z"/>
                <path fill="#FBBC05" d="M10.53 28.59A14.4 14.4 0 019.75 24c0-1.59.27-3.13.76-4.59l-7.98-6.19A23.9 23.9 0 000 24c0 3.87.93 7.55 2.56 10.78l7.97-6.19z"/>
                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.91-5.8l-7.73-6c-2.14 1.44-4.89 2.3-8.18 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            </svg>
            {{ __('Continue with Google') }}
        </a>

        <div class="my-6 flex items-center gap-4 text-xs font-medium uppercase tracking-wider text-slate-400">
            <span class="h-px flex-1 bg-slate-200"></span><span>{{ __('or use email') }}</span><span class="h-px flex-1 bg-slate-200"></span>
        </div>

        <p id="auth-message" class="mb-4 hidden rounded-lg px-4 py-3 text-sm" role="status" aria-live="polite"></p>

        <form id="login-form" class="space-y-4">
            <label class="block text-sm font-medium text-slate-700">{{ __('Email') }}
                <input name="email" type="email" autocomplete="email" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            </label>
            <label class="block text-sm font-medium text-slate-700">{{ __('Password') }}
                <input name="password" type="password" autocomplete="current-password" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            </label>
            <button class="w-full rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white transition hover:bg-blue-700">{{ __('Sign in') }}</button>
        </form>

        <form id="register-form" class="hidden space-y-4">
            <label class="block text-sm font-medium text-slate-700">{{ __('Email') }}
                <input id="register-email" name="email" type="email" autocomplete="email" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            </label>
            <button id="send-code" class="w-full rounded-xl border border-blue-600 px-4 py-3 font-semibold text-blue-700 transition hover:bg-blue-50">{{ __('Email me a verification code') }}</button>
            <div id="registration-details" class="hidden space-y-4">
                <label class="block text-sm font-medium text-slate-700">{{ __('Verification code') }}
                    <input name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                </label>
                <label class="block text-sm font-medium text-slate-700">{{ __('Full name') }}
                    <input name="name" autocomplete="name" maxlength="255" class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                </label>
                <label class="block text-sm font-medium text-slate-700">{{ __('Password') }}
                    <input name="password" type="password" autocomplete="new-password" minlength="8" class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                </label>
                <label class="block text-sm font-medium text-slate-700">{{ __('Confirm password') }}
                    <input name="password_confirmation" type="password" autocomplete="new-password" minlength="8" class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                </label>
                <button id="complete-registration" class="w-full rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white transition hover:bg-blue-700">{{ __('Create account') }}</button>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const next = @json($next);
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    const details = document.getElementById('registration-details');
    const message = document.getElementById('auth-message');
    const loginTab = document.getElementById('show-login');
    const registerTab = document.getElementById('show-register');
    const googleErrors = {
        google_failed: 'Google sign-in could not be completed. Please try again.',
        google_email: 'Google did not provide a verified email address.',
        account_unavailable: 'This account is unavailable.',
        account_inactive: 'This account is inactive.'
    };

    function showMessage(text, isError = true) {
        message.textContent = text;
        message.className = `mb-4 rounded-lg px-4 py-3 text-sm ${isError ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700'}`;
    }

    function selectMode(mode) {
        const registering = mode === 'register';
        loginForm.classList.toggle('hidden', registering);
        registerForm.classList.toggle('hidden', !registering);
        loginTab.className = `rounded-lg px-4 py-2.5 text-sm font-semibold ${registering ? 'text-slate-600' : 'bg-white text-blue-700 shadow'}`;
        registerTab.className = `rounded-lg px-4 py-2.5 text-sm font-semibold ${registering ? 'bg-white text-blue-700 shadow' : 'text-slate-600'}`;
        message.classList.add('hidden');
    }

    async function postJson(path, payload) {
        const response = await fetch(path, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
            body: JSON.stringify(payload)
        });
        const data = await response.json();
        if (!response.ok) {
            if (response.status === 422 && data.message && data.message.includes('already registered')) {
                selectMode('login');
            }
            throw new Error(data.message || 'The request could not be completed.');
        }
        return data;
    }

    loginTab.addEventListener('click', () => selectMode('login'));
    registerTab.addEventListener('click', () => selectMode('register'));

    loginForm.addEventListener('submit', async event => {
        event.preventDefault();
        const values = Object.fromEntries(new FormData(loginForm));
        try {
            await postJson('/api/customer/login', values);
            window.location.assign(next);
        } catch (error) {
            showMessage(error.message);
        }
    });

    registerForm.addEventListener('submit', async event => {
        event.preventDefault();
        if (details.classList.contains('hidden')) {
            document.getElementById('send-code').click();
            return;
        }
        const values = Object.fromEntries(new FormData(registerForm));
        try {
            await postJson('/api/customer/register/complete', values);
            window.location.assign(next);
        } catch (error) {
            showMessage(error.message);
        }
    });

    document.getElementById('send-code').addEventListener('click', async event => {
        event.preventDefault();
        const email = document.getElementById('register-email').value;
        try {
            const data = await postJson('/api/customer/register/start', {email});
            details.classList.remove('hidden');
            showMessage(data.message, false);
            registerForm.querySelector('[name="code"]').required = true;
            registerForm.querySelector('[name="name"]').required = true;
            registerForm.querySelector('[name="password"]').required = true;
            registerForm.querySelector('[name="password_confirmation"]').required = true;
        } catch (error) {
            showMessage(error.message);
        }
    });

    const authError = new URLSearchParams(window.location.search).get('auth_error');
    if (authError && googleErrors[authError]) {
        showMessage(googleErrors[authError]);
    }
    if (new URLSearchParams(window.location.search).has('auth_error')) {
        selectMode('login');
    }
});
</script>
@endpush