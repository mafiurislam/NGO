@extends('layouts.app')
@php use App\Support\SiteTranslator; @endphp

@section('title', __('Complete Payment & Upload Screenshot') . ' | ' . SiteTranslator::db($settings->org_name ?? ''))

@section('content')
<section class="py-12 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Step Progress Bar -->
    <div class="flex items-center justify-center gap-4 mb-8 text-xs sm:text-sm font-semibold">
        <div class="flex items-center gap-2 text-green-700">
            <span class="w-7 h-7 rounded-full bg-green-600 text-white flex items-center justify-center font-bold">✓</span>
            <span>{{ __('Donor Details') }}</span>
        </div>
        <div class="w-10 h-0.5 bg-green-500"></div>
        <div class="flex items-center gap-2 text-orange-600">
            <span class="w-7 h-7 rounded-full bg-orange-600 text-white flex items-center justify-center font-bold">{{ SiteTranslator::digits(2) }}</span>
            <span>{{ __('QR / Bank Payment & Screenshot') }}</span>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-lg p-6 sm:p-8 space-y-6">
        @if(session('success'))
            <div class="bg-green-50 border border-green-300 text-green-900 rounded-xl p-5 text-sm font-medium">
                ✅ {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-sm">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-sm">
                <ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <!-- Summary Header -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 flex flex-wrap justify-between items-center gap-4">
            <div class="space-y-1 text-sm">
                <p class="text-xs text-slate-500">{{ __('Transaction ID:') }} <strong class="font-mono text-slate-900">{{ $donation->transaction_id }}</strong></p>
                <p class="font-bold text-slate-900">{{ $donation->donor_name }} • {{ $donation->mobile }}</p>
                @if($donation->email)<p class="text-xs text-slate-500">{{ $donation->email }}</p>@endif
            </div>
            <div class="text-right">
                <span class="text-xs text-slate-500 block">{{ __('Donation Amount') }}</span>
                <strong class="text-2xl font-extrabold text-orange-600">₹{{ number_format($donation->amount, 2) }}</strong>
                <div class="mt-1">
                    <span class="px-2.5 py-0.5 rounded text-xs font-bold uppercase {{ $donation->status === 'paid' ? 'bg-green-100 text-green-800' : ($donation->status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                        {{ __($donation->status) }}
                    </span>
                </div>
            </div>
        </div>

        @if($donation->status === 'paid')
            <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center space-y-3">
                <h2 class="text-lg font-bold text-green-900">{{ __('Donation Verified & Completed!') }}</h2>
                <a href="{{ route('donation.receipt', $donation->transaction_id) }}" target="_blank" class="inline-block bg-green-600 hover:bg-green-700 text-white px-7 py-3 rounded-full font-semibold text-sm shadow">
                    {{ __('Download / Print Official Receipt') }}
                </a>
            </div>
        @elseif($donation->payment_screenshot)
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 text-center space-y-4">
                <div class="w-14 h-14 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center text-2xl mx-auto">✓</div>
                <h2 class="text-xl font-bold text-slate-900">{{ __('Donation Screenshot Submitted!') }}</h2>
                <p class="text-sm text-slate-600 max-w-md mx-auto">
                    {{ __('Thank you for your generous contribution. Your payment proof is under review by our administrator. Once verified, you can download your official receipt using Transaction ID :txn.', ['txn' => $donation->transaction_id]) }}
                </p>
                <img src="{{ asset('storage/' . $donation->payment_screenshot) }}" alt="Uploaded Screenshot" class="max-h-56 mx-auto rounded-xl border shadow-sm">
                <div>
                    <a href="{{ route('home') }}" class="inline-block bg-slate-900 text-white px-6 py-2.5 rounded-full text-sm font-semibold">{{ __('Return to Home') }}</a>
                </div>
            </div>
        @else
            <!-- Two Payment Options Side by Side: 1) QR Code & 2) Bank Account Details -->
            @if($settings && $settings->payment_details_verified)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Option 1: QR Code -->
                        <div class="border-2 border-green-500 bg-green-50/40 rounded-2xl p-6 text-center flex flex-col justify-between space-y-4">
                            <div>
                                <span class="inline-block bg-green-600 text-white text-[11px] font-bold uppercase px-3 py-1 rounded-full">{{ __('Option 1: QR Code / UPI') }}</span>
                                <h2 class="font-bold text-slate-900 text-lg mt-2">{{ __('Scan & Pay') }} ₹{{ number_format($donation->amount, 2) }}</h2>
                            </div>
                            @if(!empty($settings->donation_qr_image))
                                <div class="bg-white border rounded-xl p-4 inline-block mx-auto shadow-sm">
                                    <img src="{{ asset('storage/' . $settings->donation_qr_image) }}" alt="Donation QR Code" class="w-48 h-48 object-contain mx-auto">
                                </div>
                            @else
                                <div class="bg-white border border-dashed rounded-xl p-6 text-xs text-slate-500">
                                    {{ __('QR Code image not uploaded yet in Admin Dashboard.') }}
                                </div>
                            @endif
                            @if($settings->payment_upi_id)
                                <div class="bg-white border rounded-xl px-3 py-2 text-xs flex justify-between items-center">
                                    <span>{{ __('UPI ID:') }} <strong>{{ $settings->payment_upi_id }}</strong></span>
                                    <button type="button" onclick="copyVal('{{ $settings->payment_upi_id }}')" class="text-blue-600 font-semibold hover:underline">{{ __('Copy') }}</button>
                                </div>
                            @endif
                        </div>

                        <!-- Option 2: Bank Account Details -->
                        <div class="border-2 border-blue-500 bg-blue-50/40 rounded-2xl p-6 flex flex-col justify-between space-y-4">
                            <div>
                                <span class="inline-block bg-blue-700 text-white text-[11px] font-bold uppercase px-3 py-1 rounded-full">{{ __('Option 2: Bank Transfer') }}</span>
                                <h2 class="font-bold text-slate-900 text-lg mt-2">{{ __('Bank Account Details') }}</h2>
                            </div>
                            <div class="bg-white border rounded-xl p-4 text-sm space-y-3 shadow-sm flex-grow">
                                @if($settings->bank_name)
                                    <div class="flex justify-between gap-2 border-b pb-2">
                                        <span class="text-slate-500">{{ __('Bank Name') }}</span>
                                        <strong class="text-right">{{ $settings->bank_name }}</strong>
                                    </div>
                                @endif
                                @if($settings->bank_account_holder)
                                    <div class="flex justify-between gap-2 border-b pb-2">
                                        <span class="text-slate-500">{{ __('Account Name') }}</span>
                                        <strong class="text-right">{{ $settings->bank_account_holder }}</strong>
                                    </div>
                                @endif
                                @if($settings->bank_account_number)
                                    <div class="flex justify-between items-center gap-2 border-b pb-2">
                                        <span class="text-slate-500">{{ __('Account No.') }}</span>
                                        <span>
                                            <strong class="font-mono">{{ $settings->bank_account_number }}</strong>
                                            <button type="button" onclick="copyVal('{{ $settings->bank_account_number }}')" class="text-xs text-blue-600 ml-1 hover:underline">{{ __('Copy') }}</button>
                                        </span>
                                    </div>
                                @endif
                                @if($settings->bank_ifsc_code)
                                    <div class="flex justify-between items-center gap-2 border-b pb-2">
                                        <span class="text-slate-500">{{ __('IFSC Code') }}</span>
                                        <span>
                                            <strong class="font-mono">{{ $settings->bank_ifsc_code }}</strong>
                                            <button type="button" onclick="copyVal('{{ $settings->bank_ifsc_code }}')" class="text-xs text-blue-600 ml-1 hover:underline">{{ __('Copy') }}</button>
                                        </span>
                                    </div>
                                @endif
                                @if($settings->bank_branch)
                                    <div class="flex justify-between gap-2">
                                        <span class="text-slate-500">{{ __('Branch') }}</span>
                                        <strong class="text-right">{{ $settings->bank_branch }}</strong>
                                    </div>
                                @endif
                                @if(!$settings->bank_account_number && !$settings->bank_ifsc_code)
                                    <p class="text-xs text-slate-500">{{ __('Bank Account details have not been added yet in the Admin Dashboard.') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Upload Screenshot & Submit Form -->
                    <form action="{{ route('donation.reference', $donation->transaction_id) }}" method="POST" enctype="multipart/form-data" class="bg-orange-50 border border-orange-200 rounded-2xl p-6 space-y-4">
                        @csrf
                        <div>
                            <h3 class="font-bold text-slate-900 text-base">{{ __('Upload Payment Screenshot & Submit Donation') }}</h3>
                            <p class="text-xs text-slate-600 mt-0.5">{{ __('After paying via QR Code or Bank Account, upload the payment screenshot below and submit.') }}</p>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ __('Upload Payment Screenshot *') }}</label>
                                <input type="file" name="payment_screenshot" accept="image/*" required class="w-full bg-white border border-slate-300 rounded-lg p-2 text-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">{{ __('UTR / Reference Number (Optional)') }}</label>
                                <input type="text" name="payment_reference" placeholder="{{ __('Enter UTR / Transaction Ref No.') }}" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-bold py-3 rounded-xl shadow transition">
                            {{ __('Submit Donation') }}
                        </button>
                    </form>
                @else
                    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 text-sm text-yellow-800 text-center">
                        {{ __('Official QR Code and Bank Account details are not yet verified/published by the administrator in the Admin Dashboard.') }}
                    </div>
            @endif
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
    const copiedLabel = @json(__('Copied:'));
    function copyVal(val) {
        navigator.clipboard?.writeText(val);
        alert(copiedLabel + ' ' + val);
    }
</script>
@endpush
