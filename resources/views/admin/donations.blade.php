@extends('admin.layout')
@section('title', 'Donations, QR Code & Bank Setup')

@section('content')
<div class="space-y-6">
    <!-- QR Code & Bank Account Setup Card -->
    <form action="{{ route('admin.donations.setup') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
        @csrf
        <div class="flex flex-wrap justify-between items-center border-b pb-3 gap-2">
            <div>
                <h2 class="font-bold text-lg text-slate-900">Donation Payment Setup (QR Code & Bank Account)</h2>
                <p class="text-xs text-slate-500">Upload your official QR Code and Bank Account details to show on the Donation page.</p>
            </div>
            <label class="inline-flex items-center gap-2 bg-green-50 border border-green-200 px-3 py-1.5 rounded-lg text-xs font-bold text-green-800 cursor-pointer">
                <input type="checkbox" name="payment_details_verified" value="1" {{ $settings->payment_details_verified ? 'checked' : '' }}>
                Verified & Show on Donation Page
            </label>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
            <div class="space-y-3">
                <label class="block text-xs font-semibold text-slate-700">Upload QR Code Image</label>
                @if(!empty($settings->donation_qr_image))
                    <div class="border rounded-xl p-3 bg-slate-50 text-center">
                        <img src="{{ asset('storage/' . $settings->donation_qr_image) }}" alt="Donation QR" class="w-40 h-40 object-contain mx-auto rounded">
                        <p class="text-[11px] text-green-700 font-semibold mt-1">Current QR Code</p>
                    </div>
                @endif
                <input type="file" name="donation_qr_image" accept="image/*" class="w-full text-xs border border-lime-300 rounded-xl p-1.5 bg-lime-50/70 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:text-white file:bg-gradient-to-r file:from-rose-500 file:to-red-600 hover:file:from-rose-600 hover:file:to-red-700 file:shadow file:cursor-pointer">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">UPI ID</label>
                    <input type="text" name="payment_upi_id" value="{{ $settings->payment_upi_id }}" placeholder="example@upi" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
            </div>

            <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Bank Name</label>
                    <input type="text" name="bank_name" value="{{ $settings->bank_name }}" placeholder="e.g. State Bank of India" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Account Holder Name</label>
                    <input type="text" name="bank_account_holder" value="{{ $settings->bank_account_holder }}" placeholder="Organization Account Name" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Bank Account Number</label>
                    <input type="text" name="bank_account_number" value="{{ $settings->bank_account_number }}" placeholder="Enter Account Number" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">IFSC Code</label>
                    <input type="text" name="bank_ifsc_code" value="{{ $settings->bank_ifsc_code }}" placeholder="e.g. SBIN0001234" class="w-full border rounded-lg px-3 py-2 text-sm uppercase">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Branch Name</label>
                    <input type="text" name="bank_branch" value="{{ $settings->bank_branch }}" placeholder="Branch Name" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Donation Purpose Text</label>
                    <input type="text" name="donation_purpose" value="{{ $settings->donation_purpose }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2.5 rounded-lg text-sm">Save QR & Bank Details</button>
    </form>

    <!-- Donation Transactions Table -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <div class="mb-5 flex flex-wrap justify-between items-center gap-4">
            <form method="GET" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search donor, Txn ID, mobile..." class="border rounded-lg px-3 py-1.5 text-sm">
                <select name="status" class="border rounded-lg px-3 py-1.5 text-sm">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
                <button type="submit" class="bg-blue-700 text-white px-4 py-1.5 rounded-lg text-sm font-semibold">Filter</button>
            </form>

            <div class="flex flex-wrap gap-3 text-sm">
                <div class="bg-yellow-50 border border-yellow-200 px-3 py-2 rounded-lg">
                    Pending: <strong>{{ $pendingCount }}</strong>
                </div>
                <div class="bg-orange-50 border border-orange-200 px-4 py-2 rounded-lg">
                    Total Verified Donations: <strong class="text-orange-700">₹{{ number_format($totalPaid, 2) }}</strong>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="border-b bg-slate-50 text-xs uppercase text-slate-600">
                        <th class="p-3">Txn ID</th>
                        <th class="p-3">Donor & Contact</th>
                        <th class="p-3">Method / UTR / Proof</th>
                        <th class="p-3">Amount</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donations as $d)
                        <tr class="border-b hover:bg-slate-50">
                            <td class="p-3 font-mono text-xs">{{ $d->transaction_id }}</td>
                            <td class="p-3">
                                <div class="font-semibold">{{ $d->donor_name }}</div>
                                <div class="text-xs text-slate-500">{{ $d->mobile }} @if($d->email) • <a href="mailto:{{ $d->email }}" class="text-blue-600 hover:underline">{{ $d->email }}</a>@endif</div>
                            </td>
                            <td class="p-3 text-xs">
                                <div>{{ $d->payment_method }}</div>
                                @if($d->razorpay_payment_id)<div class="font-mono text-slate-600">{{ $d->razorpay_payment_id }}</div>@endif
                                @if($d->payment_screenshot)
                                    <a href="{{ asset('storage/' . $d->payment_screenshot) }}" target="_blank" class="text-blue-600 hover:underline font-semibold">View Screenshot</a>
                                @endif
                            </td>
                            <td class="p-3 font-bold">₹{{ number_format($d->amount, 2) }}</td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded text-xs font-semibold uppercase {{ $d->status === 'paid' ? 'bg-green-100 text-green-800' : ($d->status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                    {{ $d->status }}
                                </span>
                            </td>
                            <td class="p-3 flex flex-wrap gap-1.5">
                                @if($d->status !== 'paid')
                                    <form action="{{ route('admin.donations.status', $d) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="paid">
                                        <button class="text-xs bg-green-600 hover:bg-green-700 text-white px-2.5 py-1 rounded">Verify & Mark Paid</button>
                                    </form>
                                @endif
                                @if($d->status === 'paid')
                                    <a href="{{ route('donation.receipt', $d->transaction_id) }}" target="_blank" class="text-xs bg-blue-600 text-white px-2.5 py-1 rounded">Receipt</a>
                                @endif
                                @if($d->status === 'pending')
                                    <form action="{{ route('admin.donations.status', $d) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="failed">
                                        <button class="text-xs bg-red-600 text-white px-2.5 py-1 rounded">Failed</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6 text-center text-slate-500">No donations recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $donations->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
