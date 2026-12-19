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
            <input type="file" name="featured_image" accept="image/*" class="w-full text-xs border border-lime-300 rounded-xl p-1.5 bg-lime-50/70 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:text-white file:bg-gradient-to-r file:from-rose-500 file:to-red-600 hover:file:from-rose-600 hover:file:to-red-700 file:shadow file:cursor-pointer">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Related PDF Document (Optional)</label>
            <input type="file" name="related_document" accept=".pdf" class="w-full text-xs border border-lime-300 rounded-xl p-1.5 bg-lime-50/70 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:text-white file:bg-gradient-to-r file:from-rose-500 file:to-red-600 hover:file:from-rose-600 hover:file:to-red-700 file:shadow file:cursor-pointer">
        </div>
        <button type="submit" class="w-full bg-gradient-to-r from-lime-500 via-green-500 to-emerald-500 hover:from-lime-600 hover:via-green-600 hover:to-emerald-600 text-white font-bold py-2.5 rounded-xl text-sm shadow">Save Activity</button>
    </form>

    <div class="lg:col-span-2 bg-white rounded-xl border p-5 shadow-sm space-y-4">
        <h2 class="font-bold text-base">All Activities</h2>
        @foreach($activities as $act)
            <div class="border rounded-xl p-3.5 space-y-3">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <div class="flex items-center gap-3">
                        @if($act->featured_image)
                            <img src="{{ asset('storage/' . $act->featured_image) }}" alt="{{ $act->title }}" class="w-20 h-16 object-cover rounded-lg border shrink-0 bg-slate-100">
                        @else
                            <div class="w-20 h-16 rounded-lg bg-slate-100 border flex items-center justify-center text-[11px] text-slate-400 shrink-0">No Image</div>
                        @endif
                        <div>
                            <h3 class="font-semibold text-sm text-slate-900">{{ $act->title }}</h3>
                            <p class="text-xs text-slate-500">{{ $act->activity_date ? $act->activity_date->format('d M Y') : '' }} • {{ $act->location }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" onclick="document.getElementById('edit-act-{{ $act->id }}').classList.toggle('hidden')" class="text-xs bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 px-3 py-1.5 rounded-lg font-semibold">Edit / Update</button>
                        <form action="{{ route('admin.activities.delete', $act) }}" method="POST" onsubmit="return confirm('Delete this activity?')">
                            @csrf @method('DELETE')
                            <button class="text-xs bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 px-3 py-1.5 rounded-lg font-semibold">Delete</button>
                        </form>
                    </div>
                </div>

                <form id="edit-act-{{ $act->id }}" action="{{ route('admin.activities.update', $act) }}" method="POST" enctype="multipart/form-data" class="hidden pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @csrf
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Title *</label>
                        <input type="text" name="title" value="{{ $act->title }}" required class="w-full border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Date</label>
                        <input type="date" name="activity_date" value="{{ $act->activity_date ? $act->activity_date->format('Y-m-d') : '' }}" class="w-full border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Location</label>
                        <input type="text" name="location" value="{{ $act->location }}" class="w-full border rounded-lg px-3 py-1.5 text-xs">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Short Description</label>
                        <textarea name="short_description" rows="2" class="w-full border rounded-lg px-3 py-1.5 text-xs">{{ $act->short_description }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Full Description</label>
                        <textarea name="description" rows="3" class="w-full border rounded-lg px-3 py-1.5 text-xs">{{ $act->description }}</textarea>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Replace Featured Image</label>
                        <input type="file" name="featured_image" accept="image/*" class="w-full text-[11px] border border-lime-300 rounded-xl p-1.5 bg-lime-50/70 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:text-white file:bg-gradient-to-r file:from-rose-500 file:to-red-600 hover:file:from-rose-600 hover:file:to-red-700 file:cursor-pointer">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Replace PDF (Optional)</label>
                        <input type="file" name="related_document" accept=".pdf" class="w-full text-[11px] border border-lime-300 rounded-xl p-1.5 bg-lime-50/70 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:text-white file:bg-gradient-to-r file:from-rose-500 file:to-red-600 hover:file:from-rose-600 hover:file:to-red-700 file:cursor-pointer">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-2 rounded-lg">Update Activity</button>
                    </div>
                </form>
            </div>
        @endforeach
        {{ $activities->links() }}
    </div>
</div>
@endsection
