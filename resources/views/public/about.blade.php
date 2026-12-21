@extends('layouts.app')

@section('title', $page->meta_title ?? 'About Us')
@section('meta_description', $page->meta_description ?? '')

@section('content')
@php $s = $page->sections ?? []; @endphp

<section class="bg-gradient-to-r from-green-800 to-blue-800 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">About Us</h1>
        <p class="text-green-100 mt-2 text-sm sm:text-base">{{ $settings->org_name ?? '' }}</p>
    </div>
</section>

<section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <h2 class="text-2xl font-bold text-slate-900 mb-3">Organization Introduction</h2>
        <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $s['introduction'] ?? '' }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-green-50 border border-green-200 rounded-2xl p-6">
            <h2 class="text-xl font-bold text-green-900 mb-2">Our Vision</h2>
            <p class="text-slate-700 text-sm sm:text-base leading-relaxed whitespace-pre-line">{{ $s['vision'] ?? '' }}</p>
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6">
            <h2 class="text-xl font-bold text-blue-900 mb-2">Our Mission</h2>
            <p class="text-slate-700 text-sm sm:text-base leading-relaxed whitespace-pre-line">{{ $s['mission'] ?? '' }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <h2 class="text-2xl font-bold text-slate-900 mb-3">History of the Organization</h2>
        <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $s['history'] ?? '' }}</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <h2 class="text-2xl font-bold text-slate-900 mb-3">Organization Objectives</h2>
        <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $s['objectives'] ?? '' }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6">
            @php
                $aboutPhone = trim($settings->phone ?? '') ?: '8296067322';
                $aboutEmail = trim($settings->email ?? '') ?: 'contact@pbakosks.org';
            @endphp
            <h3 class="text-lg font-bold text-slate-900 mb-2">Registration & Office Details</h3>
            <p class="text-sm text-slate-700"><strong>Registration Number:</strong> {{ trim($settings->registration_number ?? '') ?: 'S/2L1/48043' }}</p>
            <p class="text-sm text-slate-700 mt-2"><strong>Office Address:</strong> {{ $settings->address ?? '' }}</p>
            <p class="text-sm text-slate-700 mt-2"><strong>Phone:</strong> <a href="tel:{{ $aboutPhone }}" class="text-blue-700 hover:underline">{{ $aboutPhone }}</a></p>
            <p class="text-sm text-slate-700 mt-2"><strong>Email:</strong> <a href="mailto:{{ $aboutEmail }}" class="text-blue-700 hover:underline">{{ $aboutEmail }}</a></p>
        </div>
        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6">
            <h3 class="text-lg font-bold text-slate-900 mb-2">Working Areas</h3>
            <p class="text-sm sm:text-base text-slate-700 whitespace-pre-line">{{ $s['working_areas'] ?? '' }}</p>
        </div>
    </div>
</section>
@endsection
