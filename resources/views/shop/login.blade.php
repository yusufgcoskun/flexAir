@extends('layouts.shop')
@section('title', __('Sign in') . ' - FlexAir Shop')
@section('content')

<section class="bg-slate-50 px-4 py-12 sm:py-16">
    <div class="mx-auto max-w-lg rounded-3xl border border-slate-200 bg-white p-6 shadow-xl sm:p-10">

        {{-- MAIN AUTH HEADER & TABS (Login / Register) --}}
        <div id="auth-main-header">
            <h1 class="text-3xl font-bold text-slate-900">{{ __('Welcome to FlexAir') }}</h1>
            <p class="mt-2 text-slate-600">{{ __('Sign in to your account or create one to continue.') }}</p>

            <div class="mt-7 grid grid-cols-2 rounded-xl bg-slate-100 p-1">
                <button id="show-login" type="button" class="rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 shadow cursor-pointer">{{ __('Sign in') }}</button>
                <button id="show-register" type="button" class="rounded-lg px-4 py-2.5 text-sm font-semibold text-slate-600 cursor-pointer">{{ __('Create account') }}</button>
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

            <a href="{{ route('auth.apple', ['next' => $next]) }}"
            class="mt-3 flex w-full items-center justify-center gap-3 rounded-xl bg-black px-4 py-3 font-semibold text-white transition hover:bg-neutral-800">
                <svg aria-hidden="true"
                    class="h-5 w-5 shrink-0 text-white"
                    fill="currentColor"
                    viewBox="0 0 24 24">
                    <path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.24 2.31-.93 3.57-.84 1.51.12 2.65.72 3.4 1.8-3.12 1.87-2.38 5.98.48 7.13-.57 1.5-1.31 2.99-2.54 4.09zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/>
                </svg>
                <span>{{ __('Continue with Apple') }}</span>
            </a>

            <div class="my-6 flex items-center gap-4 text-xs font-medium uppercase tracking-wider text-slate-400">
                <span class="h-px flex-1 bg-slate-200"></span><span>{{ __('or use email') }}</span><span class="h-px flex-1 bg-slate-200"></span>
            </div>
        </div>

        {{-- LOGIN FORM --}}
        <form id="login-form" class="space-y-4">
            <label class="block text-sm font-medium text-slate-700">{{ __('Email') }}
                <input id="login-email" name="email" type="email" autocomplete="email" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            </label>

            <div>
                <div class="flex items-center justify-between">
                    <label for="login-password" class="block text-sm font-medium text-slate-700">{{ __('Password') }}</label>
                    <button id="show-forgot" type="button" class="text-xs font-semibold text-blue-600 hover:text-blue-800 hover:underline cursor-pointer">
                        {{ __('Forgot password?') }}
                    </button>
                </div>
                <input id="login-password" name="password" type="password" autocomplete="current-password" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            </div>

            <button class="w-full rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white transition hover:bg-blue-700 cursor-pointer">{{ __('Sign in') }}</button>
        </form>

        {{-- REGISTER FORM --}}
        <form id="register-form" class="hidden space-y-4">
            <label class="block text-sm font-medium text-slate-700">{{ __('Email') }}
                <input id="register-email" name="email" type="email" autocomplete="email" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            </label>
            <button id="send-code" type="button" class="w-full rounded-xl border border-blue-600 px-4 py-3 font-semibold text-blue-700 transition hover:bg-blue-50 cursor-pointer">{{ __('Email me a verification code') }}</button>
            <div id="registration-details" class="hidden space-y-4">
                <label class="block text-sm font-medium text-slate-700">{{ __('Verification code') }}
                    <input name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 font-mono tracking-widest focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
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
                <button id="complete-registration" class="w-full rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white transition hover:bg-blue-700 cursor-pointer">{{ __('Create account') }}</button>
            </div>
        </form>

        {{-- FORGOT / RESET PASSWORD SECTION --}}
        <div id="forgot-section" class="hidden">
            <button id="back-to-login" type="button" class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-600 hover:text-blue-800 cursor-pointer">
                &larr; {{ __('Back to Sign in') }}
            </button>

            <h2 class="mt-4 text-2xl font-bold text-slate-900">{{ __('Reset your password') }}</h2>
            <p class="mt-1.5 text-sm text-slate-600">
                {{ __('Enter your email address and we will send you a 6-digit code to choose a new password.') }}
            </p>

            <form id="forgot-form" class="mt-6 space-y-4">
                <label class="block text-sm font-medium text-slate-700">{{ __('Email') }}
                    <input id="forgot-email" name="email" type="email" autocomplete="email" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                </label>

                <div class="flex flex-wrap items-center justify-between gap-2">
                    <button id="send-reset-code" type="button" class="flex-1 rounded-xl border border-blue-600 bg-blue-50/50 px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-100 cursor-pointer">
                        {{ __('Send reset code') }}
                    </button>
                    <button id="forgot-have-code" type="button" class="text-xs font-semibold text-slate-500 hover:text-blue-600 underline cursor-pointer">
                        {{ __('I already have a code') }}
                    </button>
                </div>

                <div id="reset-details" class="hidden pt-4 border-t border-slate-100 space-y-4">
                    <label class="block text-sm font-medium text-slate-700">{{ __('6-Digit Verification Code') }}
                        <input id="reset-code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" placeholder="123456" class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 font-mono tracking-widest focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </label>
                    <label class="block text-sm font-medium text-slate-700">{{ __('New Password') }}
                        <input id="reset-password" name="password" type="password" autocomplete="new-password" minlength="8" placeholder="{{ __('Min 8 chars, letters & numbers') }}" class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </label>
                    <label class="block text-sm font-medium text-slate-700">{{ __('Confirm New Password') }}
                        <input id="reset-password-confirm" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </label>
                    <button id="complete-reset" type="submit" class="w-full rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white transition hover:bg-blue-700 cursor-pointer">
                        {{ __('Reset password & Sign in') }}
                    </button>
                </div>
            </form>
        </div>

    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const next         = @json($next);
    const mainHeader   = document.getElementById('auth-main-header');
    const loginForm    = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    const forgotSec    = document.getElementById('forgot-section');
    const forgotForm   = document.getElementById('forgot-form');
    const details      = document.getElementById('registration-details');
    const resetDetails = document.getElementById('reset-details');

    const loginTab     = document.getElementById('show-login');
    const registerTab  = document.getElementById('show-register');
    const showForgot   = document.getElementById('show-forgot');
    const backToLogin  = document.getElementById('back-to-login');
    const sendResetBtn = document.getElementById('send-reset-code');
    const haveCodeBtn  = document.getElementById('forgot-have-code');

    let resetCooldown = null;

    const googleErrors = {
        google_failed:       'Google sign-in could not be completed. Please try again.',
        google_email:        'Google did not provide a verified email address.',
        apple_failed:        'Apple sign-in could not be completed. Please try again.',
        apple_email:         'Apple did not provide a verified email address.',
        account_unavailable: 'This account is unavailable.',
        account_inactive:    'This account is inactive.'
    };

    function selectMode(mode) {
        const isForgot      = mode === 'forgot';
        const isRegistering = mode === 'register';

        mainHeader.classList.toggle('hidden', isForgot);
        forgotSec.classList.toggle('hidden', !isForgot);
        loginForm.classList.toggle('hidden', isForgot || isRegistering);
        registerForm.classList.toggle('hidden', isForgot || !isRegistering);

        if (!isForgot) {
            loginTab.className    = `rounded-lg px-4 py-2.5 text-sm font-semibold cursor-pointer ${isRegistering ? 'text-slate-600' : 'bg-white text-blue-700 shadow'}`;
            registerTab.className = `rounded-lg px-4 py-2.5 text-sm font-semibold cursor-pointer ${isRegistering ? 'bg-white text-blue-700 shadow' : 'text-slate-600'}`;
        } else {
            const typedEmail = document.getElementById('login-email').value.trim();
            const forgotEmailInput = document.getElementById('forgot-email');
            if (typedEmail && !forgotEmailInput.value) {
                forgotEmailInput.value = typedEmail;
            }
            forgotEmailInput.focus();
        }
    }

    async function postJson(path, payload) {
        const response = await fetch(path, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
            body: JSON.stringify(payload)
        });
        const data = await response.json().catch(() => null);
        if (!response.ok) {
            if (response.status === 422 && data?.message && data.message.includes('already registered')) {
                selectMode('login');
            }
            const errors = parseApiError(data, 'The request could not be completed.');
            const err = new Error(errors[0]);
            err.messages = errors;
            err.status   = response.status;
            err.data     = data;
            throw err;
        }
        return data;
    }

    loginTab.addEventListener('click', () => selectMode('login'));
    registerTab.addEventListener('click', () => selectMode('register'));
    showForgot.addEventListener('click', () => selectMode('forgot'));
    backToLogin.addEventListener('click', () => selectMode('login'));

    // LOGIN
    loginForm.addEventListener('submit', async event => {
        event.preventDefault();
        const values = Object.fromEntries(new FormData(loginForm));
        try {
            await postJson('/api/customer/login', values);
            window.location.assign(next);
        } catch (error) {
            showAlert('error', error.messages || error.message);
        }
    });

    // REGISTER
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
            showAlert('error', error.messages || error.message);
        }
    });

    document.getElementById('send-code').addEventListener('click', async event => {
        event.preventDefault();
        const email = document.getElementById('register-email').value.trim();
        if (!email) {
            showAlert('error', @json(__('Please enter your email address.')));
            return;
        }
        try {
            const data = await postJson('/api/customer/register/start', {email});
            details.classList.remove('hidden');
            showAlert('success', data.message);
            registerForm.querySelector('[name="code"]').required = true;
            registerForm.querySelector('[name="name"]').required = true;
            registerForm.querySelector('[name="password"]').required = true;
            registerForm.querySelector('[name="password_confirmation"]').required = true;
        } catch (error) {
            showAlert('error', error.messages || error.message);
        }
    });

    // FORGOT / RESET PASSWORD
    function revealResetDetails() {
        resetDetails.classList.remove('hidden');
        haveCodeBtn.classList.add('hidden');
        document.getElementById('reset-code').required = true;
        document.getElementById('reset-password').required = true;
        document.getElementById('reset-password-confirm').required = true;
    }

    function startResetCooldown(seconds) {
        clearInterval(resetCooldown);
        let remaining = seconds;
        sendResetBtn.disabled = true;
        sendResetBtn.classList.add('opacity-60', 'cursor-not-allowed');

        const tick = () => {
            if (remaining <= 0) {
                clearInterval(resetCooldown);
                sendResetBtn.disabled = false;
                sendResetBtn.classList.remove('opacity-60', 'cursor-not-allowed');
                sendResetBtn.textContent = @json(__('Resend verification code'));
                return;
            }
            sendResetBtn.textContent = `${@json(__('Resend code in'))} ${remaining}s`;
            remaining--;
        };
        tick();
        resetCooldown = setInterval(tick, 1000);
    }

    haveCodeBtn.addEventListener('click', () => {
        revealResetDetails();
        document.getElementById('reset-code').focus();
    });

    sendResetBtn.addEventListener('click', async () => {
        const email = document.getElementById('forgot-email').value.trim();
        if (!email) {
            showAlert('error', @json(__('Please enter your email address.')));
            document.getElementById('forgot-email').focus();
            return;
        }

        sendResetBtn.disabled = true;
        try {
            const data = await postJson('/api/customer/password/forgot', { email });
            revealResetDetails();
            showAlert('success', data.message);
            document.getElementById('reset-code').focus();
            startResetCooldown(60);
        } catch (error) {
            sendResetBtn.disabled = false;
            if (error.status === 429 && error.data?.retry_after) {
                startResetCooldown(Number(error.data.retry_after));
            }
            showAlert('error', error.messages || error.message);
        }
    });

    forgotForm.addEventListener('submit', async event => {
        event.preventDefault();
        if (resetDetails.classList.contains('hidden')) {
            sendResetBtn.click();
            return;
        }

        const completeBtn = document.getElementById('complete-reset');
        completeBtn.disabled = true;

        const values = Object.fromEntries(new FormData(forgotForm));
        try {
            const data = await postJson('/api/customer/password/reset', values);
            showAlert('success', data.message || @json(__('Your password has been updated successfully.')));
            setTimeout(() => window.location.assign(next), 600);
        } catch (error) {
            completeBtn.disabled = false;
            showAlert('error', error.messages || error.message);
        }
    });

    const authError = new URLSearchParams(window.location.search).get('auth_error');
    if (authError && googleErrors[authError]) {
        showAlert('error', googleErrors[authError]);
    }
    if (new URLSearchParams(window.location.search).has('auth_error')) {
        selectMode('login');
    }
});
</script>
@endpush
