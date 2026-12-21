<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donation Receipt - {{ $donation->transaction_id }}</title>
    @include('partials.favicon')
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-6">
    <div class="max-w-xl mx-auto bg-white border border-slate-300 rounded-xl p-8 shadow">
        <div class="text-center border-b pb-4 mb-6">
            <h1 class="text-xl font-bold text-slate-900">{{ $settings->org_name ?? 'Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti' }}</h1>
            <p class="text-xs text-slate-500">Reg. No: {{ trim($settings->registration_number ?? '') ?: 'S/2L1/48043' }}</p>
            <p class="text-sm font-semibold text-green-700 mt-2">OFFICIAL DONATION RECEIPT</p>
        </div>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between"><span>Transaction ID:</span><strong>{{ $donation->transaction_id }}</strong></div>
            <div class="flex justify-between"><span>Donor Name:</span><strong>{{ $donation->donor_name }}</strong></div>
            <div class="flex justify-between"><span>Mobile:</span><strong>{{ $donation->mobile }}</strong></div>
            <div class="flex justify-between"><span>Amount Paid:</span><strong>₹{{ number_format($donation->amount, 2) }}</strong></div>
            <div class="flex justify-between"><span>Payment Date:</span><strong>{{ $donation->paid_at ? $donation->paid_at->format('d M Y, h:i A') : '' }}</strong></div>
        </div>
        <div class="mt-8 text-center print:hidden">
            <button onclick="window.print()" class="bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-semibold">Print Receipt</button>
        </div>
    </div>
</body>
</html>
