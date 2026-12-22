@extends('layouts.app')
@php use App\Support\SiteTranslator; @endphp

@section('title', __('Registration Confirmation') . ' | ' . SiteTranslator::db($settings->org_name ?? ''))

@section('content')
<section class="py-16 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white border border-green-200 rounded-2xl shadow-lg p-8 text-center">
        <div class="w-16 h-16 bg-green-100 text-green-700 rounded-full flex items-center justify-center text-3xl mx-auto mb-4">✓</div>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ __('Registration Submitted Successfully!') }}</h1>
        <p class="text-slate-600 text-sm mt-2">{{ __('Your membership application has been received and is pending administrator approval.') }}</p>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 my-6 text-left space-y-2 text-sm">
            @if(!empty($member->photo_path))
                <div class="flex items-center justify-between pb-3 mb-2 border-b border-slate-200">
                    <span class="text-slate-500">{{ __('Member Photo:') }}</span>
                    <img src="{{ asset('storage/' . $member->photo_path) }}" alt="{{ $member->full_name }}" class="h-16 w-16 rounded-lg object-cover border border-slate-300 shadow-sm">
                </div>
            @endif
            <div class="flex justify-between"><span class="text-slate-500">{{ __('Unique Member ID:') }}</span> <strong class="text-green-700 text-base">{{ $member->member_uid }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">{{ __('Applicant Name:') }}</span> <strong>{{ $member->full_name }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">{{ __('Worker Category:') }}</span> <strong>{{ $member->worker_category }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">{{ __('District:') }}</span> <strong>{{ $member->district }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">{{ __('Aadhaar Card:') }}</span> <strong class="text-green-700">{{ !empty($member->aadhaar_path) ? __('Uploaded ✓') : __('Not Uploaded') }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">{{ __('Registration Date:') }}</span> <strong>{{ SiteTranslator::date($member->registered_at, true) }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">{{ __('Status:') }}</span> <span class="px-2 py-0.5 rounded bg-yellow-100 text-yellow-800 text-xs font-semibold uppercase">{{ __($member->status) }}</span></div>
        </div>

        <a href="{{ route('home') }}" class="inline-block bg-blue-700 hover:bg-blue-800 text-white px-6 py-2.5 rounded-full font-semibold text-sm transition">
            {{ __('Return to Home') }}
        </a>
    </div>
</section>
@endsection
