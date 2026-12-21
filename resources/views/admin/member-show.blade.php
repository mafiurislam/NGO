@extends('admin.layout')
@section('title', 'Member Details — ' . $member->full_name)

@section('content')
<div class="space-y-6 max-w-6xl">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.members') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-700 hover:text-slate-900 bg-white border border-slate-200 px-4 py-2 rounded-lg shadow-sm">
            &larr; Back to All Members
        </a>
        <div class="flex items-center gap-2">
            <span class="font-mono text-xs bg-slate-100 border px-3 py-1.5 rounded-lg text-slate-700">{{ $member->member_uid }}</span>
            <span class="px-3 py-1.5 rounded-lg text-xs font-bold uppercase {{ $member->status === 'approved' ? 'bg-green-100 text-green-800' : ($member->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                {{ $member->status }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Profile & Personal Details -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
            <div class="flex flex-wrap items-center gap-4 border-b pb-4">
                @if($member->photo_path)
                    <img src="{{ asset('storage/' . $member->photo_path) }}" alt="{{ $member->full_name }}" class="h-20 w-20 rounded-xl object-cover border border-slate-300 shadow-sm">
                @else
                    <div class="h-20 w-20 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center font-bold text-xl border">
                        {{ strtoupper(substr($member->full_name, 0, 2)) }}
                    </div>
                @endif
                <div>
                    <h2 class="text-xl font-bold text-slate-900">{{ $member->full_name }}</h2>
                    <p class="text-sm text-slate-600">{{ $member->worker_category === 'AWW' ? 'AWW (Anganwadi Worker)' : 'AWH (Anganwadi Helper)' }} • {{ $member->district }}, {{ $member->state }}</p>
                    <p class="text-xs text-slate-400 mt-1">Registered on {{ optional($member->registered_at)->format('d M Y, h:i A') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div class="bg-slate-50 rounded-lg p-3 border border-slate-100">
                    <span class="text-xs text-slate-500 block">Phone Number</span>
                    <a href="tel:{{ $member->phone }}" class="font-semibold text-blue-700 hover:underline">{{ $member->phone }}</a>
                </div>
                <div class="bg-slate-50 rounded-lg p-3 border border-slate-100">
                    <span class="text-xs text-slate-500 block">Email Address</span>
                    <a href="mailto:{{ $member->email }}" class="font-semibold text-blue-700 hover:underline break-all">{{ $member->email }}</a>
                </div>
                <div class="bg-slate-50 rounded-lg p-3 border border-slate-100">
                    <span class="text-xs text-slate-500 block">Date of Birth (DOB)</span>
                    <strong class="text-slate-900">{{ optional($member->dob)->format('d M Y') }}</strong>
                </div>
                <div class="bg-slate-50 rounded-lg p-3 border border-slate-100">
                    <span class="text-xs text-slate-500 block">Caste</span>
                    <strong class="text-slate-900">{{ $member->caste }}</strong>
                </div>
                <div class="bg-slate-50 rounded-lg p-3 border border-slate-100">
                    <span class="text-xs text-slate-500 block">Project Name</span>
                    <strong class="text-slate-900">{{ $member->project_name }}</strong>
                </div>
                <div class="bg-slate-50 rounded-lg p-3 border border-slate-100">
                    <span class="text-xs text-slate-500 block">District & State</span>
                    <strong class="text-slate-900">{{ $member->district }}, {{ $member->state }}</strong>
                </div>
                <div class="bg-slate-50 rounded-lg p-3 border border-slate-100">
                    <span class="text-xs text-slate-500 block">Educational Qualification</span>
                    <strong class="text-slate-900">{{ $member->educational_qualification }}</strong>
                </div>
                <div class="bg-slate-50 rounded-lg p-3 border border-slate-100">
                    <span class="text-xs text-slate-500 block">Education</span>
                    <strong class="text-slate-900">{{ $member->education }}</strong>
                </div>
                <div class="sm:col-span-2 bg-slate-50 rounded-lg p-3 border border-slate-100">
                    <span class="text-xs text-slate-500 block">Full Address</span>
                    <strong class="text-slate-900 whitespace-pre-line">{{ $member->address }}</strong>
                </div>
            </div>

            <!-- Status & Admin Notes Form -->
            <form action="{{ route('admin.members.status', $member) }}" method="POST" class="border-t pt-5 space-y-3">
                @csrf
                <h3 class="font-bold text-slate-900 text-sm">Update Application Status & Admin Notes</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                        <select name="status" class="w-full border rounded-lg px-3 py-2 text-sm">
                            <option value="pending" {{ $member->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ $member->status === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ $member->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Admin Notes (Optional)</label>
                        <input type="text" name="admin_notes" value="{{ old('admin_notes', $member->admin_notes) }}" placeholder="Remarks or verification note..." class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2 rounded-lg text-sm">Save Status</button>
            </form>
        </div>

        <!-- Right Column: Uploaded Documents (Member Photo & Aadhaar Card) -->
        <div class="space-y-6">
            <!-- Member Photo -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-slate-900 text-sm">Member Photo</h3>
                    @if($member->photo_path)
                        <a href="{{ asset('storage/' . $member->photo_path) }}" target="_blank" class="text-xs text-blue-700 hover:underline font-semibold">Open Full &rarr;</a>
                    @endif
                </div>
                @if($member->photo_path)
                    <a href="{{ asset('storage/' . $member->photo_path) }}" target="_blank" class="block">
                        <img src="{{ asset('storage/' . $member->photo_path) }}" alt="Member Photo" class="w-full max-h-72 object-contain rounded-lg border bg-slate-50">
                    </a>
                    <a href="{{ asset('storage/' . $member->photo_path) }}" download class="block text-center text-xs bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold py-2 rounded-lg">
                        Download Photo
                    </a>
                @else
                    <div class="p-6 text-center text-xs text-slate-500 bg-slate-50 rounded-lg border border-dashed">No photo uploaded.</div>
                @endif
            </div>

            <!-- Aadhaar Card -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-slate-900 text-sm">Aadhaar Card</h3>
                    @if($member->aadhaar_path)
                        <a href="{{ asset('storage/' . $member->aadhaar_path) }}" target="_blank" class="text-xs text-blue-700 hover:underline font-semibold">Open Full &rarr;</a>
                    @endif
                </div>
                @if($member->aadhaar_path)
                    @php
                        $isPdf = str_ends_with(strtolower($member->aadhaar_path), '.pdf');
                    @endphp
                    @if($isPdf)
                        <iframe src="{{ asset('storage/' . $member->aadhaar_path) }}" class="w-full h-72 rounded-lg border bg-slate-50" title="Aadhaar Card PDF"></iframe>
                    @else
                        <a href="{{ asset('storage/' . $member->aadhaar_path) }}" target="_blank" class="block">
                            <img src="{{ asset('storage/' . $member->aadhaar_path) }}" alt="Aadhaar Card" class="w-full max-h-72 object-contain rounded-lg border bg-slate-50">
                        </a>
                    @endif
                    <a href="{{ asset('storage/' . $member->aadhaar_path) }}" download class="block text-center text-xs bg-blue-50 hover:bg-blue-100 text-blue-800 font-semibold py-2 rounded-lg border border-blue-200">
                        Download Aadhaar Card
                    </a>
                @else
                    <div class="p-6 text-center text-xs text-slate-500 bg-slate-50 rounded-lg border border-dashed">No Aadhaar card uploaded.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
