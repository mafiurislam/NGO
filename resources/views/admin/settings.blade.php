@extends('admin.layout')
@section('title', 'Website Settings & Account')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
        @csrf
        <h2 class="font-bold text-lg text-slate-900 border-b pb-2">Organization & Website Settings</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Organization Name</label>
                <input type="text" name="org_name" value="{{ $settings->org_name }}" required class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Registration Number</label>
                <input type="text" name="registration_number" value="{{ $settings->registration_number }}" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Upload Logo</label>
                @if(!empty($settings->logo_path))
                    <div class="flex items-center gap-3 mb-2 p-2 bg-slate-50 rounded-lg border">
                        <img src="{{ asset('storage/' . $settings->logo_path) }}" alt="Current Logo" class="h-12 w-12 object-contain rounded bg-white p-1 border">
                        <span class="text-[11px] text-green-700 font-semibold">Current Logo</span>
                    </div>
                @endif
                <input type="file" name="logo" accept="image/*" class="w-full text-xs border border-lime-300 rounded-xl p-1.5 bg-lime-50/70 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:text-white file:bg-gradient-to-r file:from-rose-500 file:to-red-600 hover:file:from-rose-600 hover:file:to-red-700 file:shadow file:cursor-pointer">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Phone Number</label>
                <input type="text" name="phone" value="{{ $settings->phone }}" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">WhatsApp Number (with country code, e.g. 918296067322)</label>
                <input type="text" name="whatsapp_number" value="{{ $settings->whatsapp_number }}" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Official Email</label>
                <input type="email" name="email" value="{{ $settings->email }}" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Hero Slider Speed (ms, e.g. 6000 for slow)</label>
                <input type="number" name="slider_speed_ms" value="{{ $settings->slider_speed_ms ?? 6000 }}" min="2000" step="500" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Office Address</label>
                <textarea name="address" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $settings->address }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Footer Short Introduction</label>
                <textarea name="footer_intro" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $settings->footer_intro }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Donation Purpose Text</label>
                <textarea name="donation_purpose" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $settings->donation_purpose }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Google Maps Embed HTML (after address verification)</label>
                <textarea name="google_maps_embed" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $settings->google_maps_embed }}</textarea>
            </div>
            <div class="sm:col-span-2 border-t pt-3">
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
                    <input type="checkbox" name="payment_details_verified" value="1" {{ $settings->payment_details_verified ? 'checked' : '' }}>
                    Verified & Display Official QR Code & Bank Account Details on Donation Page
                </label>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Donation QR Code Image</label>
                @if(!empty($settings->donation_qr_image))
                    <div class="flex items-center gap-3 mb-2 p-2 bg-slate-50 rounded-lg border">
                        <img src="{{ asset('storage/' . $settings->donation_qr_image) }}" alt="Current QR" class="h-12 w-12 object-contain rounded bg-white p-1 border">
                        <span class="text-[11px] text-green-700 font-semibold">Current QR Code</span>
                    </div>
                @endif
                <input type="file" name="donation_qr_image" accept="image/*" class="w-full text-xs border border-lime-300 rounded-xl p-1.5 bg-lime-50/70 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:text-white file:bg-gradient-to-r file:from-rose-500 file:to-red-600 hover:file:from-rose-600 hover:file:to-red-700 file:shadow file:cursor-pointer">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Official UPI ID</label>
                <input type="text" name="payment_upi_id" value="{{ $settings->payment_upi_id }}" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Bank Name</label>
                <input type="text" name="bank_name" value="{{ $settings->bank_name }}" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Account Holder Name</label>
                <input type="text" name="bank_account_holder" value="{{ $settings->bank_account_holder }}" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Bank Account Number</label>
                <input type="text" name="bank_account_number" value="{{ $settings->bank_account_number }}" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">IFSC Code</label>
                <input type="text" name="bank_ifsc_code" value="{{ $settings->bank_ifsc_code }}" class="w-full border rounded-lg px-3 py-2 text-sm uppercase">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Bank Branch</label>
                <input type="text" name="bank_branch" value="{{ $settings->bank_branch }}" class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
        </div>

        <h3 class="font-bold text-sm text-slate-900 pt-3 border-t">Social Media Links</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @foreach($socialLinks as $social)
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">{{ $social->platform }} URL</label>
                    <input type="url" name="social[{{ $social->id }}]" value="{{ $social->url }}" placeholder="https://..." class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
            @endforeach
        </div>

        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2.5 rounded-lg text-sm">Save All Settings</button>
    </form>

    <form action="{{ route('admin.password.update') }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4 h-fit">
        @csrf
        <h2 class="font-bold text-lg text-slate-900 border-b pb-2">Change Admin Password</h2>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Current Password</label>
            <input type="password" name="current_password" required class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">New Password</label>
            <input type="password" name="new_password" required class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Confirm New Password</label>
            <input type="password" name="new_password_confirmation" required class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2.5 rounded-lg text-sm">Update Password</button>
    </form>
</div>
@endsection
