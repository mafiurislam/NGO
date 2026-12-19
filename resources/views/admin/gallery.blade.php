@extends('admin.layout')
@section('title', 'Photo Gallery Management')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border p-5 shadow-sm space-y-4 h-fit">
        @csrf
        <h2 class="font-bold text-base text-slate-900">Upload Photos</h2>
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg p-3">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                </ul>
            </div>
        @endif
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Photo Title *</label>
            <input type="text" name="title" placeholder="Enter photo title" required class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Category *</label>
            <select name="category" class="w-full border rounded-lg px-3 py-2 text-sm">
                <option>Organization Events</option>
                <option>Social Activities</option>
                <option>Meetings</option>
                <option>Community Activities</option>
                <option>Other Events</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Caption (Optional)</label>
            <input type="text" name="caption" placeholder="Short caption" class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Select Photos (Multiple Allowed) *</label>
            <input type="file" name="files[]" multiple accept="image/*" required class="w-full text-xs border rounded-lg p-2 bg-slate-50">
            <p class="text-[11px] text-slate-400 mt-1">Allowed: JPG, PNG, WEBP (Max 5MB per photo)</p>
        </div>
        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2.5 rounded-lg text-sm transition">Upload Photos</button>
    </form>

    <div class="lg:col-span-2">
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            @forelse($items as $item)
                <div class="bg-white rounded-xl border overflow-hidden shadow-sm">
                    @if($item->file_path)
                        <img src="{{ asset('storage/' . $item->file_path) }}" alt="{{ $item->title }}" class="w-full h-36 object-cover">
                    @endif
                    <div class="p-3">
                        <p class="font-semibold text-xs text-slate-900 truncate">{{ $item->title }}</p>
                        <p class="text-[11px] text-green-700">{{ $item->category }}</p>
                        <form action="{{ route('admin.gallery.delete', $item) }}" method="POST" class="mt-2" onsubmit="return confirm('Delete this photo?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-red-600 hover:underline font-medium">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-xl border border-dashed p-8 text-center text-sm text-slate-500">
                    No photos uploaded yet.
                </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $items->links() }}</div>
    </div>
</div>
@endsection
