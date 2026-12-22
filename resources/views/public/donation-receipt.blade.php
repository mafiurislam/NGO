@php
    use App\Support\SiteTranslator;
    $isBn = SiteTranslator::isBengali();
    $orgName = SiteTranslator::db($settings->org_name ?? 'Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti');
@endphp
<!DOCTYPE html>
<html lang="{{ $isBn ? 'bn' : 'en' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Donation Receipt') }} - {{ $donation->transaction_id }}</title>
    @include('partials.favicon')
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Noto+Sans+Bengali:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: {{ $isBn ? "'Noto Sans Bengali', 'Inter', sans-serif" : "'Inter', 'Noto Sans Bengali', sans-serif" }}; }
    </style>
</head>
<body class="bg-slate-100 p-6">
    <div class="max-w-xl mx-auto bg-white border border-slate-300 rounded-xl p-8 shadow">
        <div class="text-center border-b pb-4 mb-6">
            <h1 class="text-xl font-bold text-slate-900">{{ $orgName }}</h1>
            <p class="text-xs text-slate-500">{{ __('Reg. No:') }} {{ trim($settings->registration_number ?? '') ?: 'S/2L1/48043' }}</p>
            <p class="text-sm font-semibold text-green-700 mt-2">{{ __('OFFICIAL DONATION RECEIPT') }}</p>
        </div>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between"><span>{{ __('Transaction ID:') }}</span><strong>{{ $donation->transaction_id }}</strong></div>
            <div class="flex justify-between"><span>{{ __('Donor Name:') }}</span><strong>{{ $donation->donor_name }}</strong></div>
            <div class="flex justify-between"><span>{{ __('Mobile:') }}</span><strong>{{ $donation->mobile }}</strong></div>
            <div class="flex justify-between"><span>{{ __('Amount Paid:') }}</span><strong>₹{{ number_format($donation->amount, 2) }}</strong></div>
            <div class="flex justify-between"><span>{{ __('Payment Date:') }}</span><strong>{{ SiteTranslator::date($donation->paid_at, true) }}</strong></div>
        </div>
        <div class="mt-8 text-center print:hidden">
            <button onclick="window.print()" class="bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-semibold">{{ __('Print Receipt') }}</button>
        </div>
    </div>
</body>
</html>
