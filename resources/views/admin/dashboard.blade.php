@extends('admin.layout')
@section('title', 'Dashboard Overview')

@section('content')
<!-- Quick Organization Registration Number Control -->
<div class="bg-white rounded-xl border border-green-200 p-5 shadow-sm mb-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="inline-block bg-green-100 text-green-800 text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full">Dynamic Setting</span>
            <h2 class="font-bold text-slate-900 text-base mt-1">Organization Registration No.</h2>
            <p class="text-xs text-slate-500">Changes reflect immediately across Home page, About Us, Footer, and Donation Receipts.</p>
        </div>
        <form action="{{ route('admin.settings.registration-number') }}" method="POST" class="flex flex-wrap sm:flex-nowrap items-center gap-2 w-full md:w-auto">
            @csrf
            <input type="text" name="registration_number" value="{{ old('registration_number', $settings->registration_number ?? 'S/2L1/48043') }}" required placeholder="e.g. S/2L1/48043" class="border border-slate-300 rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-900 focus:ring-2 focus:ring-green-500 outline-none min-w-[200px] flex-1 md:flex-initial">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg text-sm shadow-sm transition shrink-0">
                Update Reg. No.
            </button>
        </form>
    </div>
</div>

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

<!-- Website & Gallery Images Overview -->
<div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm mb-6 space-y-6">
    <div>
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-bold text-slate-900">Photo Gallery Images</h3>
            <a href="{{ route('admin.gallery') }}" class="text-xs font-semibold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-3 py-1.5 rounded-lg">Upload / Edit / Delete Photos &rarr;</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-3">
            @forelse($recentGallery as $g)
                <div class="group relative rounded-xl overflow-hidden border border-slate-200 bg-slate-100">
                    <img src="{{ asset('storage/' . $g->file_path) }}" alt="{{ $g->title ?? 'Gallery' }}" class="w-full h-24 object-cover">
                    <form action="{{ route('admin.gallery.delete', $g) }}" method="POST" onsubmit="return confirm('Delete this photo?')" class="absolute top-1.5 right-1.5">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-red-600/90 hover:bg-red-700 text-white text-[10px] font-bold px-2 py-0.5 rounded shadow">Delete</button>
                    </form>
                </div>
            @empty
                <p class="col-span-full text-xs text-slate-500">No gallery photos uploaded yet.</p>
            @endforelse
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
        <div>
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold text-slate-900 text-sm">Hero Slider Banners</h3>
                <a href="{{ route('admin.banners') }}" class="text-xs font-semibold text-blue-700 hover:underline">Manage Banners &rarr;</a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                @forelse($banners as $b)
                    @php $bSrc = str_starts_with($b->image_path, 'http') ? $b->image_path : asset('storage/' . $b->image_path); @endphp
                    <div class="rounded-lg overflow-hidden border border-slate-200 bg-slate-100">
                        <img src="{{ $bSrc }}" alt="{{ $b->title }}" class="w-full h-20 object-cover">
                        <p class="text-[11px] font-medium text-slate-700 p-1.5 truncate bg-white">{{ $b->title }}</p>
                    </div>
                @empty
                    <p class="col-span-full text-xs text-slate-500">No banners added yet.</p>
                @endforelse
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold text-slate-900 text-sm">Activity Images</h3>
                <a href="{{ route('admin.activities') }}" class="text-xs font-semibold text-blue-700 hover:underline">Manage Activities &rarr;</a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                @forelse($recentActivities as $act)
                    <div class="rounded-lg overflow-hidden border border-slate-200 bg-slate-100">
                        @if($act->featured_image)
                            <img src="{{ asset('storage/' . $act->featured_image) }}" alt="{{ $act->title }}" class="w-full h-20 object-cover">
                        @else
                            <div class="w-full h-20 bg-slate-200 flex items-center justify-center text-[10px] text-slate-500">No Image</div>
                        @endif
                        <p class="text-[11px] font-medium text-slate-700 p-1.5 truncate bg-white">{{ $act->title }}</p>
                    </div>
                @empty
                    <p class="col-span-full text-xs text-slate-500">No activities added yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-bold text-slate-900">Recent Member Registrations</h3>
            <a href="{{ route('admin.members') }}" class="text-xs font-semibold text-blue-700 hover:underline">View All Members &rarr;</a>
        </div>
        <div class="space-y-2.5 text-sm">
            @forelse($recentMembers as $m)
                <div class="flex justify-between items-center border-b pb-2.5 gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        @if($m->photo_path)
                            <img src="{{ asset('storage/' . $m->photo_path) }}" alt="{{ $m->full_name }}" class="h-10 w-10 rounded-full object-cover border border-slate-200 shrink-0">
                        @else
                            <div class="h-10 w-10 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-xs shrink-0">
                                {{ strtoupper(substr($m->full_name, 0, 2)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="font-semibold truncate">{{ $m->full_name }} ({{ $m->worker_category }})</p>
                            <p class="text-xs text-slate-500 truncate">{{ $m->member_uid }} • {{ $m->district }} • {{ $m->phone }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="text-xs px-2 py-0.5 rounded uppercase font-semibold {{ $m->status === 'approved' ? 'bg-green-100 text-green-800' : ($m->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">{{ $m->status }}</span>
                        <a href="{{ route('admin.members.show', $m) }}" class="text-xs bg-blue-600 hover:bg-blue-700 text-white px-2.5 py-1 rounded font-semibold">View</a>
                    </div>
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
