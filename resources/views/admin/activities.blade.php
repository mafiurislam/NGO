@extends('admin.layout')
@section('title', 'Activities Management')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <form action="{{ route('admin.activities.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border p-5 shadow-sm space-y-3 h-fit">
        @csrf
        <h2 class="font-bold text-base">Add New Activity</h2>
        <input type="text" name="title" placeholder="Activity Title *" required class="w-full border rounded-lg px-3 py-2 text-sm">
        <input type="date" name="activity_date" class="w-full border rounded-lg px-3 py-2 text-sm">
        <input type="text" name="location" placeholder="Location" class="w-full border rounded-lg px-3 py-2 text-sm">
        <textarea name="short_description" rows="2" placeholder="Short Description" class="w-full border rounded-lg px-3 py-2 text-sm"></textarea>
        <textarea name="description" rows="4" placeholder="Full Description" class="w-full border rounded-lg px-3 py-2 text-sm"></textarea>
        <div>
            <label class="block text-xs font-semibold mb-1">Featured Image</label>
            <input type="file" name="featured_image" accept="image/*" class="w-full text-xs border rounded-lg p-1.5">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Related PDF Document (Optional)</label>
            <input type="file" name="related_document" accept=".pdf" class="w-full text-xs border rounded-lg p-1.5">
        </div>
        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-lg text-sm">Save Activity</button>
    </form>

    <div class="lg:col-span-2 bg-white rounded-xl border p-5 shadow-sm space-y-3">
        <h2 class="font-bold text-base">All Activities</h2>
        @foreach($activities as $act)
            <div class="flex justify-between items-center border-b pb-3">
                <div>
                    <h3 class="font-semibold text-sm">{{ $act->title }}</h3>
                    <p class="text-xs text-slate-500">{{ $act->activity_date ? $act->activity_date->format('d M Y') : '' }} • {{ $act->location }}</p>
                </div>
                <form action="{{ route('admin.activities.delete', $act) }}" method="POST" onsubmit="return confirm('Delete?')">
                    @csrf @method('DELETE')
                    <button class="text-xs text-red-600 hover:underline">Delete</button>
                </form>
            </div>
        @endforeach
        {{ $activities->links() }}
    </div>
</div>
@endsection
