@extends('admin.layout')
@section('title', 'Photo Gallery Management')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Simplified Colorful Upload Card -->
    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5 h-fit">
        @csrf
        <div class="text-center space-y-1">
            <h2 class="font-extrabold text-xl text-slate-900">Upload Photos</h2>
            <p class="text-xs text-slate-500">Select one or multiple photos and upload directly</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl p-3">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-2xl border-2 border-dashed border-lime-400 bg-gradient-to-br from-lime-50 via-emerald-50 to-green-50 p-6 text-center space-y-4">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-rose-500 via-red-500 to-pink-600 text-white flex items-center justify-center shadow-lg">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>

            <input id="gallery-files-input" type="file" name="files[]" multiple accept="image/*" required class="sr-only">

            <label for="gallery-files-input" class="cursor-pointer inline-flex items-center justify-center gap-2 w-full bg-gradient-to-r from-rose-500 via-red-500 to-rose-600 hover:from-rose-600 hover:via-red-600 hover:to-rose-700 text-white font-extrabold py-4 px-6 rounded-xl text-base shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Choose Photos
            </label>

            <p id="selected-files-label" class="text-xs font-medium text-slate-600">No photos selected yet (JPG, PNG, WEBP up to 5MB)</p>
            <div id="preview-grid" class="hidden grid grid-cols-3 gap-2 pt-1"></div>
        </div>

        <button type="submit" class="w-full bg-gradient-to-r from-lime-500 via-green-500 to-emerald-500 hover:from-lime-600 hover:via-green-600 hover:to-emerald-600 text-white font-extrabold py-4 rounded-xl text-base shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">
            Upload Photos
        </button>
    </form>

    <!-- Gallery Grid with Edit/Update & Delete -->
    <div class="lg:col-span-2 space-y-4">
        <div class="flex items-center justify-between bg-white rounded-xl border border-slate-200 px-4 py-3 shadow-sm">
            <h3 class="font-bold text-slate-900 text-sm sm:text-base">All Gallery Photos ({{ $items->total() }})</h3>
            <a href="{{ route('gallery') }}" target="_blank" class="text-xs font-semibold text-blue-700 hover:underline">View Live Gallery &rarr;</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            @forelse($items as $item)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col">
                    <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank" class="block bg-slate-100">
                        <img src="{{ asset('storage/' . $item->file_path) }}" alt="{{ $item->title ?? 'Gallery Photo' }}" class="w-full h-40 object-cover hover:opacity-95 transition">
                    </a>

                    <div class="p-3 space-y-2.5 flex-grow flex flex-col justify-between">
                        <div class="flex items-center justify-between gap-2">
                            <button type="button" onclick="toggleEdit('edit-gallery-{{ $item->id }}')" class="flex-1 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-bold py-1.5 px-2.5 rounded-lg transition">
                                Edit / Replace
                            </button>
                            <form action="{{ route('admin.gallery.delete', $item) }}" method="POST" onsubmit="return confirm('Delete this photo?')" class="flex-1">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 text-xs font-bold py-1.5 px-2.5 rounded-lg transition">
                                    Delete
                                </button>
                            </form>
                        </div>

                        <form id="edit-gallery-{{ $item->id }}" action="{{ route('admin.gallery.update', $item) }}" method="POST" enctype="multipart/form-data" class="hidden pt-2 border-t border-slate-100 space-y-2">
                            @csrf
                            <label class="block text-[11px] font-semibold text-slate-600">Replace Image</label>
                            <input type="file" name="file" accept="image/*" required class="w-full text-[11px] border border-lime-300 rounded-xl p-1.5 bg-lime-50/70 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:text-white file:bg-gradient-to-r file:from-rose-500 file:to-red-600 hover:file:from-rose-600 hover:file:to-red-700 file:cursor-pointer">
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-1.5 rounded-lg transition">
                                Update Photo
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-sm text-slate-500">
                    No photos uploaded yet. Use the button on the left to upload photos.
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $items->links() }}</div>
    </div>
</div>

<script>
    const input = document.getElementById('gallery-files-input');
    const label = document.getElementById('selected-files-label');
    const previewGrid = document.getElementById('preview-grid');

    input?.addEventListener('change', function () {
        const files = Array.from(this.files || []);
        previewGrid.innerHTML = '';

        if (files.length === 0) {
            label.textContent = 'No photos selected yet (JPG, PNG, WEBP up to 5MB)';
            previewGrid.classList.add('hidden');
            return;
        }

        label.textContent = files.length + (files.length === 1 ? ' photo selected' : ' photos selected');
        previewGrid.classList.remove('hidden');

        files.slice(0, 6).forEach(file => {
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'w-full h-16 object-cover rounded-lg border border-indigo-200 shadow-sm';
                previewGrid.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    });

    function toggleEdit(id) {
        const el = document.getElementById(id);
        if (el) el.classList.toggle('hidden');
    }
</script>
@endsection
