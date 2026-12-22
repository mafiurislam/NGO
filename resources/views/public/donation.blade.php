@extends('layouts.app')
@php
    use App\Support\SiteTranslator;
    $orgName = SiteTranslator::db($settings->org_name ?? '');
    $donationPurpose = SiteTranslator::db($settings->donation_purpose ?? 'Your contribution supports community welfare and social development.');
@endphp

@section('title', __('Donate Now') . ' | ' . $orgName)

@section('content')
<section class="bg-gradient-to-r from-orange-500 to-orange-600 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">{{ __('Support Our Mission') }}</h1>
        <p class="text-orange-100 mt-2 text-sm sm:text-base"{!! SiteTranslator::autoAttr($settings->donation_purpose ?? '') !!}>{{ $donationPurpose }}</p>
    </div>
</section>

<section class="py-12 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Step Progress Bar -->
    <div class="flex items-center justify-center gap-4 mb-8 text-xs sm:text-sm font-semibold">
        <div class="flex items-center gap-2 text-orange-600">
            <span class="w-7 h-7 rounded-full bg-orange-600 text-white flex items-center justify-center font-bold">{{ SiteTranslator::digits(1) }}</span>
            <span>{{ __('Enter Amount & Details') }}</span>
        </div>
        <div class="w-10 h-0.5 bg-slate-300"></div>
        <div class="flex items-center gap-2 text-slate-400">
            <span class="w-7 h-7 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center font-bold">{{ SiteTranslator::digits(2) }}</span>
            <span>{{ __('QR / Bank Payment & Screenshot') }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Step 1 Form -->
        <div class="lg:col-span-8 bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
            <h2 class="text-xl font-bold text-slate-900 mb-1">{{ __('Donor Details') }}</h2>
            <p class="text-xs text-slate-500 mb-5">{{ __('Fields marked with * are mandatory. Click Next to view QR Code & Bank Account details.') }}</p>

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-5 text-sm">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-5 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('donation.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">{{ __('Donation Amount (INR) *') }}</label>
                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-2 mb-3">
                        @foreach([100, 500, 1000, 2500, 5000] as $preset)
                            <button type="button" onclick="selectAmount({{ $preset }}, this)" class="preset-btn border border-orange-300 hover:bg-orange-50 text-orange-700 font-bold py-2 rounded-lg text-sm transition">
                                ₹{{ SiteTranslator::digits($preset) }}
                            </button>
                        @endforeach
                    </div>
                    <input id="donation-amount" type="number" name="amount" min="10" step="1" value="{{ old('amount', 500) }}" required placeholder="{{ __('Enter custom amount (₹)') }}" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Donor Name *') }}</label>
                    <input type="text" name="donor_name" value="{{ old('donor_name') }}" placeholder="{{ __('Enter your full name') }}" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500 outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Mobile Number *') }}</label>
                        <input type="tel" name="mobile" value="{{ old('mobile') }}" pattern="[6-9][0-9]{9}" maxlength="10" placeholder="{{ __('10-digit mobile number') }}" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Email Address') }} <span class="text-slate-400 font-normal">({{ __('Optional') }})</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="example@email.com" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">{{ __('Address') }} <span class="text-slate-400 font-normal">({{ __('Optional') }})</span></label>
                    <input type="text" name="address" value="{{ old('address') }}" placeholder="{{ __('Village / Town, District, State') }}" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-orange-500 outline-none">
                </div>

                <input type="hidden" name="payment_method" value="QR Code / Bank Transfer">

                <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-bold py-3.5 rounded-xl shadow-md transition text-base">
                    {{ __('Next') }} &rarr;
                </button>
            </form>
        </div>

        <!-- Sidebar Info & Status Lookup -->
        <div class="lg:col-span-4 space-y-5">
            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 space-y-3">
                <h3 class="font-bold text-slate-900 text-sm">{{ __('How Donation Works') }}</h3>
                <ol class="text-xs text-slate-600 space-y-2 list-decimal pl-4">
                    <li>{{ __('Enter your amount, name, and mobile number, then click Next.') }}</li>
                    <li>{{ __('Pay via QR Code (UPI) or Bank Account Transfer.') }}</li>
                    <li>{{ __('Upload your payment screenshot and click Submit Donation.') }}</li>
                </ol>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <h3 class="font-bold text-slate-900 text-sm mb-3">{{ __('Check Donation Status / Receipt') }}</h3>
                <form action="{{ route('donation.lookup') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="text" name="transaction_id" placeholder="DON-YYYYMMDD-XXXXXX" required class="flex-grow border border-slate-300 rounded-lg px-3 py-2 text-xs">
                    <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg text-xs font-semibold">{{ __('Check') }}</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function selectAmount(amt, btn) {
        document.getElementById('donation-amount').value = amt;
        document.querySelectorAll('.preset-btn').forEach(b => b.classList.remove('bg-orange-500', 'text-white'));
        btn.classList.add('bg-orange-500', 'text-white');
    }
</script>
@endpush
