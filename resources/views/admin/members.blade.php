@extends('admin.layout')
@section('title', 'Member Registrations')

@section('content')
<div class="bg-white rounded-xl border p-5 shadow-sm">
    <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
        <form method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name, ID, phone..." class="border rounded-lg px-3 py-1.5 text-sm">
            <input type="text" name="district" value="{{ request('district') }}" placeholder="District" class="border rounded-lg px-3 py-1.5 text-sm w-32">
            <select name="worker_category" class="border rounded-lg px-3 py-1.5 text-sm">
                <option value="">All Categories</option>
                <option value="AWW" {{ request('worker_category') === 'AWW' ? 'selected' : '' }}>AWW</option>
                <option value="AWH" {{ request('worker_category') === 'AWH' ? 'selected' : '' }}>AWH</option>
            </select>
            <select name="status" class="border rounded-lg px-3 py-1.5 text-sm">
                <option value="">All Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
            <button type="submit" class="bg-blue-700 text-white px-4 py-1.5 rounded-lg text-sm font-semibold">Filter</button>
        </form>
        <a href="{{ route('admin.members.export') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-1.5 rounded-lg text-sm font-semibold">Export CSV / Excel</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm border-collapse">
            <thead>
                <tr class="border-b bg-slate-50 text-xs uppercase text-slate-600">
                    <th class="p-3">Member ID</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Cat.</th>
                    <th class="p-3">Phone</th>
                    <th class="p-3">District</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $m)
                    <tr class="border-b hover:bg-slate-50">
                        <td class="p-3 font-mono text-xs">{{ $m->member_uid }}</td>
                        <td class="p-3 font-semibold">{{ $m->full_name }}</td>
                        <td class="p-3">{{ $m->worker_category }}</td>
                        <td class="p-3">{{ $m->phone }}</td>
                        <td class="p-3">{{ $m->district }}</td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 rounded text-xs font-semibold uppercase {{ $m->status === 'approved' ? 'bg-green-100 text-green-800' : ($m->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ $m->status }}
                            </span>
                        </td>
                        <td class="p-3 flex gap-2">
                            <form action="{{ route('admin.members.status', $m) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="approved">
                                <button class="text-xs bg-green-600 text-white px-2 py-1 rounded">Approve</button>
                            </form>
                            <form action="{{ route('admin.members.status', $m) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="rejected">
                                <button class="text-xs bg-yellow-600 text-white px-2 py-1 rounded">Reject</button>
                            </form>
                            <form action="{{ route('admin.members.delete', $m) }}" method="POST" onsubmit="return confirm('Delete member?')">
                                @csrf @method('DELETE')
                                <button class="text-xs bg-red-600 text-white px-2 py-1 rounded">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-6 text-center text-slate-500">No members found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $members->withQueryString()->links() }}</div>
</div>
@endsection
