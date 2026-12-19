@extends('layouts.app')

@section('title', $title . ' | ' . ($settings->org_name ?? ''))

@section('content')
<section class="py-12 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-slate-900 mb-6">{{ $title }}</h1>
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 text-slate-700 text-sm sm:text-base leading-relaxed space-y-4">
        @if($type === 'privacy')
            <p><strong>{{ $settings->org_name ?? 'Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti' }}</strong> respects the privacy of all visitors, members, and donors.</p>
            <p>Personal information submitted through the Member Registration, Donation, or Contact forms is stored securely in our database solely for organizational administration, member verification, and communication. We do not publicly expose members' personal information.</p>
        @else
            <p>By accessing and using the official website of <strong>{{ $settings->org_name ?? 'Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti' }}</strong>, you agree to use this platform lawfully and respectfully.</p>
            <p>Member registrations are subject to verification and approval by the organization's administration. Donations are processed securely through authorized payment gateways.</p>
        @endif
    </div>
</section>
@endsection
