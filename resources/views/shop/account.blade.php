@extends('layouts.shop')

@section('title', __('Account Settings') . ' - FlexAir Shop')

@section('content')
@php
    $shopHref = ($currentLocale ?? 'en') === 'en' ? '/shop' : '/' . $currentLocale . '/shop';
@endphp

<main class="py-10 sm:py-14 px-4">
    <div class="mx-auto max-w-3xl space-y-8">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <a href="{{ $shopHref }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">&larr; {{ __('Back to Shop') }}</a>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ __('Account Settings') }}</h1>
                <p class="mt-1 text-sm text-slate-600">{{ __('Manage your personal profile and security settings.') }}</p>
            </div>
        </div>

        {{-- CARD 1: Profile Details --}}
        <section class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-900">{{ __('Profile Information') }}</h2>
                <p class="text-sm text-slate-500 mt-1">{{ __('Update your contact name and phone number.') }}</p>
            </div>

            <form id="profile-form" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">{{ __('Email Address') }}</label>
                    <div class="mt-1.5 flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
                        {{-- Sol Taraf: E-posta ve Google Rozeti --}}
                        <div class="flex min-w-0 flex-wrap items-center gap-2">
                            <span class="truncate font-medium text-slate-700">{{ $customer->email }}</span>
                            @if($customer->has_google)
                                <span class="shrink-0 rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-semibold text-blue-700">Google</span>
                            @endif
                            @if($customer->has_apple)
                                <span class="shrink-0 rounded-full bg-slate-900 px-2.5 py-0.5 text-xs font-semibold text-white">Apple</span>
                            @endif
                        </div>

                        {{-- Sağ Taraf: Doğrulandı Tik İkonu --}}
                        <span title="{{ __('Verified') }}"
                            aria-label="{{ __('Verified') }}"
                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200/70">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="block text-sm font-medium text-slate-700">
                        {{ __('Full Name') }} <span class="text-red-500">*</span>
                        <input id="profile-name" name="name" type="text" required maxlength="255" value="{{ $customer->name }}"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        {{ __('Phone') }} <span class="text-xs font-normal text-slate-400">({{ __('Optional') }})</span>
                        <input id="profile-phone" name="phone" type="tel" maxlength="30" value="{{ $customer->phone }}" placeholder="+44 7700 900000"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </label>
                </div>

                <div class="pt-2 flex justify-end">
                    <button id="save-profile-btn" type="submit"
                        class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 cursor-pointer">
                        {{ __('Save Changes') }}
                    </button>
                </div>
            </form>
        </section>

        {{-- CARD 2: Change Password with Email Verification Code --}}
        <section class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-900">{{ __('Password & Security') }}</h2>
                <p class="text-sm text-slate-500 mt-1">
                    {{ __('To protect your account, we send a 6-digit verification code to your email before changing your password.') }}
                </p>
            </div>

            {{-- Step 1: Request Code --}}
            <div class="flex flex-wrap items-center gap-3">
                <button id="send-pwd-code-btn" type="button"
                    class="inline-flex items-center gap-2 rounded-xl border border-blue-600 bg-blue-50/60 px-5 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-100 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span id="send-pwd-code-label">{{ __('Email me a verification code') }}</span>
                </button>

                <button id="have-code-btn" type="button" class="text-xs font-semibold text-slate-500 hover:text-blue-600 underline cursor-pointer">
                    {{ __('I already have a code') }}
                </button>
            </div>

            {{-- Step 2: Enter Code + New Password --}}
            <form id="password-form" class="hidden mt-6 pt-6 border-t border-slate-100 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">
                        {{ __('6-Digit Verification Code') }} <span class="text-red-500">*</span>
                        <input id="pwd-code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required placeholder="123456"
                            class="mt-1.5 w-full sm:w-56 rounded-xl border border-slate-300 px-4 py-2.5 font-mono text-base tracking-widest text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="block text-sm font-medium text-slate-700">
                        {{ __('New Password') }} <span class="text-red-500">*</span>
                        <input id="new-password" name="password" type="password" autocomplete="new-password" minlength="8" required
                            placeholder="{{ __('Min 8 chars, letters & numbers') }}"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </label>

                    <label class="block text-sm font-medium text-slate-700">
                        {{ __('Confirm New Password') }} <span class="text-red-500">*</span>
                        <input id="new-password-confirm" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </label>
                </div>

                <div class="pt-2 flex justify-end">
                    <button id="save-password-btn" type="submit"
                        class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 cursor-pointer">
                        {{ __('Update Password') }}
                    </button>
                </div>
            </form>
        </section>

    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const profileForm    = document.getElementById('profile-form');
    const saveProfileBtn = document.getElementById('save-profile-btn');

    const sendCodeBtn    = document.getElementById('send-pwd-code-btn');
    const sendCodeLabel  = document.getElementById('send-pwd-code-label');
    const haveCodeBtn    = document.getElementById('have-code-btn');
    const passwordForm   = document.getElementById('password-form');
    const savePwdBtn     = document.getElementById('save-password-btn');

    let cooldownTimer = null;

    // 1. Update Profile (Name & Phone)
    profileForm.addEventListener('submit', async e => {
        e.preventDefault();
        saveProfileBtn.disabled = true;

        const payload = {
            name:  document.getElementById('profile-name').value.trim(),
            phone: document.getElementById('profile-phone').value.trim() || null,
        };

        try {
            const res = await fetch('/api/customer/me', {
                method: 'PATCH',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json().catch(() => null);

            if (!res.ok) {
                showAlert('error', parseApiError(data, @json(__('Could not update profile.'))));
                return;
            }

            showAlert('success', data?.message || @json(__('Profile updated.')));
        } catch (_) {
            showAlert('error', @json(__('An error occurred. Please try again later.')));
        } finally {
            saveProfileBtn.disabled = false;
        }
    });

    // 2. Send 6-Digit Email Code for Password Change
    function startCooldown(seconds) {
        clearInterval(cooldownTimer);
        let remaining = seconds;
        sendCodeBtn.disabled = true;
        sendCodeBtn.classList.add('opacity-60', 'cursor-not-allowed');

        const tick = () => {
            if (remaining <= 0) {
                clearInterval(cooldownTimer);
                sendCodeBtn.disabled = false;
                sendCodeBtn.classList.remove('opacity-60', 'cursor-not-allowed');
                sendCodeLabel.textContent = @json(__('Resend verification code'));
                return;
            }
            sendCodeLabel.textContent = `${@json(__('Resend code in'))} ${remaining}s`;
            remaining--;
        };
        tick();
        cooldownTimer = setInterval(tick, 1000);
    }

    haveCodeBtn.addEventListener('click', () => {
        passwordForm.classList.remove('hidden');
        haveCodeBtn.classList.add('hidden');
        document.getElementById('pwd-code').focus();
    });

    sendCodeBtn.addEventListener('click', async () => {
        sendCodeBtn.disabled = true;

        try {
            const res = await fetch('/api/customer/me/password/code', {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json().catch(() => null);

            if (!res.ok) {
                sendCodeBtn.disabled = false;
                if (res.status === 429 && data?.retry_after) {
                    startCooldown(Number(data.retry_after));
                }
                showAlert('error', parseApiError(data, @json(__('Could not send verification code.'))));
                return;
            }

            passwordForm.classList.remove('hidden');
            haveCodeBtn.classList.add('hidden');
            showAlert('success', data?.message || @json(__('Verification code sent to your email.')));
            document.getElementById('pwd-code').focus();
            startCooldown(60);
        } catch (_) {
            sendCodeBtn.disabled = false;
            showAlert('error', @json(__('An error occurred. Please try again later.')));
        }
    });

    // 3. Verify Code & Save New Password
    passwordForm.addEventListener('submit', async e => {
        e.preventDefault();
        savePwdBtn.disabled = true;

        const payload = {
            code:                  document.getElementById('pwd-code').value.trim(),
            password:              document.getElementById('new-password').value,
            password_confirmation: document.getElementById('new-password-confirm').value,
        };

        try {
            const res = await fetch('/api/customer/me/password', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json().catch(() => null);

            if (!res.ok) {
                showAlert('error', parseApiError(data, @json(__('Could not update password.'))));
                return;
            }

            passwordForm.reset();
            passwordForm.classList.add('hidden');
            showAlert('success', data?.message || @json(__('Your password has been updated successfully.')));
        } catch (_) {
            showAlert('error', @json(__('An error occurred. Please try again later.')));
        } finally {
            savePwdBtn.disabled = false;
        }
    });
});
</script>
@endpush
