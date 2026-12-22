@extends('layouts.app')
@php
    use App\Support\SiteTranslator;
    $orgName = SiteTranslator::db($settings->org_name ?? '');
    $orgAddress = SiteTranslator::db($settings->address ?? '');
@endphp

@section('title', SiteTranslator::db($page->meta_title ?? 'Contact Us') . ' | ' . $orgName)

@section('content')
@php $cs = $page->sections ?? []; @endphp
<section class="bg-gradient-to-r from-green-800 to-blue-800 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold"{!! SiteTranslator::autoAttr($cs['heading'] ?? '') !!}>{{ SiteTranslator::db($cs['heading'] ?? 'Contact Us') }}</h1>
        <p class="text-green-100 mt-2 text-sm sm:text-base"{!! SiteTranslator::autoAttr($cs['subtitle'] ?? '') !!}>
            {{ !empty($cs['subtitle']) ? SiteTranslator::db($cs['subtitle']) : __('Reach out to :org for enquiries and support.', ['org' => $orgName]) }}
        </p>
    </div>
</section>

<section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-5 space-y-5">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3 text-sm">
            @php
                $contactPhone = trim($settings->phone ?? '') ?: '8296067322';
                $contactEmail = trim($settings->email ?? '') ?: 'contact@pbakosks.org';
            @endphp
            <h2 class="text-xl font-bold text-slate-900">{{ __('Office Details') }}</h2>
            <p><strong>{{ __('Organization:') }}</strong> <span{!! SiteTranslator::autoAttr($settings->org_name ?? '') !!}>{{ $orgName }}</span></p>
            <p><strong>{{ __('Address:') }}</strong> <span{!! SiteTranslator::autoAttr($settings->address ?? '') !!}>{{ $orgAddress }}</span></p>
            <p><strong>{{ __('Phone:') }}</strong> <a href="tel:{{ $contactPhone }}" class="text-blue-700 hover:underline">{{ $contactPhone }}</a></p>
            <p><strong>{{ __('Email:') }}</strong> <a href="mailto:{{ $contactEmail }}" class="text-blue-700 hover:underline">{{ $contactEmail }}</a></p>
            @if(!empty($cs['office_hours']))
                <p><strong>{{ __('Office Hours:') }}</strong> <span{!! SiteTranslator::autoAttr($cs['office_hours']) !!}>{{ SiteTranslator::db($cs['office_hours']) }}</span></p>
            @endif
            <div class="pt-2">
                <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings->whatsapp_number ?? '918296067322') }}" target="_blank" class="inline-block bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-full font-semibold text-sm">
                    {{ __('Chat on WhatsApp') }}
                </a>
            </div>
        </div>

        @if(!empty($settings->google_maps_embed))
            <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
                {!! $settings->google_maps_embed !!}
            </div>
        @endif
    </div>

    <div class="lg:col-span-7 bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm">
        <h2 class="text-xl font-bold text-slate-900 mb-4"{!! SiteTranslator::autoAttr($cs['form_heading'] ?? '') !!}>{{ SiteTranslator::db($cs['form_heading'] ?? 'Send Us a Message') }}</h2>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl p-4 mb-5 text-sm">{{ session('success') }}</div>
        @endif

        <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Name *') }}</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Mobile Number *') }}</label>
                    <input type="tel" name="mobile" value="{{ old('mobile') }}" pattern="[6-9][0-9]{9}" maxlength="10" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Email *') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Subject *') }}</label>
                <input type="text" name="subject" value="{{ old('subject') }}" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Message *') }}</label>
                <textarea name="message" rows="4" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">{{ old('message') }}</textarea>
            </div>
            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 rounded-xl shadow transition">
                {{ __('Submit Message') }}
            </button>
        </form>
    </div>
</section>
@endsection
