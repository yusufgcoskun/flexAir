{{-- resources/views/templates/contact.blade.php --}}
@extends('layouts.frontend')
@push('meta_tags')
    @include('components.page-meta', ['page' => $page])
@endpush
@section('title', ($resolvedPageTitle ?? $page->title ?? '') . ' - FlexAir Technology')
@section('content')
@php
    $hero    = $page->getData('hero', []);
    $contact = $page->getData('contact', []);
@endphp

{{-- HERO --}}
<section class="py-20 bg-gradient-to-b from-blue-50 to-white relative overflow-hidden">
    <div class="pt-20 max-w-7xl mx-auto px-4 sm:px-10">
        <div data-aos="fade-up">
            {{-- ✅ DÜZELTİLDİ: Fallback metni artık translate fonksiyonu içinde --}}
            <h1 class="text-4xl md:text-5xl font-bold text-blue-900 mb-6 tracking-tight">{{ $hero['title'] ?? __('Get in Touch') }}</h1>
            @if(!empty($hero['text']))
            <p class="text-lg text-gray-600 leading-relaxed max-w-2xl">{{ $hero['text'] }}</p>
            @endif
        </div>
    </div>
</section>

{{-- CONTACT CONTENT --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">

            {{-- Sol: İletişim Bilgileri + Harita --}}
            <div class="space-y-12" data-aos="fade-right">
                <div>
                    <h2 class="text-2xl font-bold text-blue-900 mb-8">{{ __('Contact Information') }}</h2>
                    <div class="space-y-8">
                        @if(!empty($contact['address']))
                        <div class="flex items-start gap-5">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">{{ __('Our Office') }}</h4>
                                <p class="text-gray-600 mt-1">{{ $contact['address'] }}</p>
                            </div>
                        </div>
                        @endif
                        @if(!empty($contact['phone']))
                        <div class="flex items-center gap-5">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">{{ __('Phone') }}</h4>
                                <p class="text-gray-600 mt-1">{{ $contact['phone'] }}</p>
                            </div>
                        </div>
                        @endif
                        @if(!empty($contact['email']))
                        <div class="flex items-center gap-5">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                {{-- ✅ DÜZELTİLDİ: en.json ile uyumlu olması için sadece __('Email') yapıldı --}}
                                <h4 class="font-bold text-gray-900">{{ __('Email') }}</h4>
                                <p class="text-gray-600 mt-1">{{ $contact['email'] }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                @if(!empty($contact['map_embed']))
                <div class="w-full h-64 bg-gray-100 rounded-3xl border border-gray-200 overflow-hidden shadow-inner">
                    <iframe src="{{ $contact['map_embed'] }}" width="100%" height="100%"
                        style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                @endif
            </div>

            {{-- Sağ: İletişim Formu --}}
            <div class="bg-blue-50 p-8 md:p-12 rounded-3xl border border-blue-100 shadow-xl" data-aos="fade-left">
                <h3 class="text-2xl font-bold text-blue-900 mb-6">{{ __('Send us a message') }}</h3>
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('Full Name') }}</label>
                            <input type="text" id="fname" placeholder="John Doe" class="w-full px-5 py-3 rounded-xl border border-blue-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all bg-white">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('Email Address') }}</label>
                            <input type="email" id="femail" placeholder="john@example.com" class="w-full px-5 py-3 rounded-xl border border-blue-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all bg-white">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('Subject') }}</label>
                        <input type="text" id="fsubject" placeholder="Subject" class="w-full px-5 py-3 rounded-xl border border-blue-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">{{ __('Message') }}</label>
                        <textarea id="fmessage" rows="5" placeholder="How can we help you?" class="w-full px-5 py-3 rounded-xl border border-blue-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all bg-white"></textarea>
                    </div>
                    <button id="submitBtn" type="button" onclick="sendContact()"
                        class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl hover:bg-blue-700 shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all">
                        {{ __('Send Message') }}
                    </button>
                    <div id="formResponse" class="hidden text-center p-4 rounded-xl font-semibold mt-4"></div>
                </div>
            </div>
        </div>
    </div>
</section>

@if($page->content && strip_tags($page->content) !== '')
<section class="py-16 px-4 sm:px-10 max-w-4xl mx-auto">
    <div class="prose prose-blue max-w-none">{!! $page->content !!}</div>
</section>
@endif
@endsection

@push('scripts')
<script>
async function sendContact() {
    const name    = document.getElementById('fname').value.trim();
    const email   = document.getElementById('femail').value.trim();
    const subject = document.getElementById('fsubject').value.trim();
    const message = document.getElementById('fmessage').value.trim();
    const respDiv = document.getElementById('formResponse');
    const btn     = document.getElementById('submitBtn');

    // ✅ DÜZELTİLDİ: JS içindeki stringler artık Laravel trans fonksiyonuyla basılıyor
    if (!name || !email || !subject || !message) {
        respDiv.className = 'block text-center p-4 rounded-xl font-semibold mt-4 bg-yellow-100 text-yellow-700 border border-yellow-200';
        respDiv.textContent = "{{ __('Please fill in all fields before sending.') }}";
        return;
    }

    btn.disabled = true;
    btn.textContent = "{{ __('Sending...') }}";

    try {
        const res = await fetch('/api/contact', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ name, email, subject, message })
        });

        const data = await res.json();

        if (res.ok) {
            respDiv.className = 'block text-center p-4 rounded-xl font-semibold mt-4 bg-green-100 text-green-700 border border-green-200';
            respDiv.textContent = "{{ __('Your message has been sent successfully!') }}";
            ['fname','femail','fsubject','fmessage'].forEach(id => document.getElementById(id).value = '');
        } else {
            throw new Error(data.message || 'Error');
        }
    } catch (err) {
        respDiv.className = 'block text-center p-4 rounded-xl font-semibold mt-4 bg-red-100 text-red-700 border border-red-200';
        respDiv.textContent = "{{ __('An error occurred. Please try again later.') }}";
    } finally {
        btn.disabled = false;
        btn.textContent = "{{ __('Send Message') }}";
        respDiv.classList.remove('hidden');
    }
}
</script>
@endpush