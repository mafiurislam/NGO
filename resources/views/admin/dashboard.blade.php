@extends('admin.layout')
@section('title', 'Dashboard Overview')

@section('content')
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500">Total Members</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['total_members'] }}</p>
    </div>
    <div class="bg-white p-4 rounded-xl border border-yellow-200 shadow-sm">
        <p class="text-xs text-yellow-700">Pending Members</p>
        <p class="text-2xl font-bold text-yellow-700 mt-1">{{ $stats['pending_members'] }}</p>
    </div>
    <div class="bg-white p-4 rounded-xl border border-green-200 shadow-sm">
        <p class="text-xs text-green-700">Approved Members</p>
        <p class="text-2xl font-bold text-green-700 mt-1">{{ $stats['approved_members'] }}</p>
    </div>
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500">Activities</p>
        <p class="text-2xl font-bold text-blue-700 mt-1">{{ $stats['total_activities'] }}</p>
    </div>
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500">Gallery Items</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['total_gallery'] }}</p>
    </div>
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500">Published News</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['published_news'] }}</p>
    </div>
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500">Documents</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['total_documents'] }}</p>
    </div>
    <div class="bg-white p-4 rounded-xl border border-orange-200 shadow-sm">
        <p class="text-xs text-orange-700">Total Donations</p>
        <p class="text-2xl font-bold text-orange-600 mt-1">₹{{ number_format($stats['total_donations'], 0) }}</p>
    </div>
    <div class="bg-white p-4 rounded-xl border border-blue-200 shadow-sm">
        <p class="text-xs text-blue-700">New Messages</p>
        <p class="text-2xl font-bold text-blue-700 mt-1">{{ $stats['new_messages'] }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <h3 class="font-bold text-slate-900 mb-3">Recent Member Registrations</h3>
        <div class="space-y-2 text-sm">
            @forelse($recentMembers as $m)
                <div class="flex justify-between items-center border-b pb-2">
                    <div>
                        <p class="font-semibold">{{ $m->full_name }} ({{ $m->worker_category }})</p>
                        <p class="text-xs text-slate-500">{{ $m->member_uid }} • {{ $m->district }}</p>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded bg-slate-100 uppercase">{{ $m->status }}</span>
                </div>
            @empty
                <p class="text-slate-500 text-xs">No registrations yet.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <h3 class="font-bold text-slate-900 mb-3">Recent Contact Enquiries</h3>
        <div class="space-y-2 text-sm">
            @forelse($recentMessages as $msg)
                <div class="border-b pb-2">
                    <p class="font-semibold">{{ $msg->subject }} <span class="text-xs text-slate-400">by {{ $msg->name }}</span></p>
                    <p class="text-xs text-slate-500 truncate">{{ $msg->message }}</p>
                </div>
            @empty
                <p class="text-slate-500 text-xs">No messages yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
