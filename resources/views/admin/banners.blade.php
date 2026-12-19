@extends('admin.layout')
@section('title', 'Hero Slider Banners')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4 h-fit">
        @csrf
        <h2 class="font-bold text-lg text-slate-900">Add New Slider Image</h2>
        <div>
            <label class="block text-xs font-semibold mb-1">Headline *</label>
            <input type="text" name="title" required class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Subtitle</label>
            <textarea name="subtitle" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm"></textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Banner Image *</label>
            <input type="file" name="image" accept="image/*" required class="w-full text-xs border border-lime-300 rounded-xl p-1.5 bg-lime-50/70 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:text-white file:bg-gradient-to-r file:from-rose-500 file:to-red-600 hover:file:from-rose-600 hover:file:to-red-700 file:shadow file:cursor-pointer">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Sort Order</label>
            <input type="number" name="sort_order" value="0" class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <button type="submit" class="w-full bg-gradient-to-r from-lime-500 via-green-500 to-emerald-500 hover:from-lime-600 hover:via-green-600 hover:to-emerald-600 text-white font-bold py-2.5 rounded-xl text-sm shadow">Upload Banner</button>
    </form>

    <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
        @foreach($banners as $banner)
            @php $imgSrc = str_starts_with($banner->image_path, 'http') ? $banner->image_path : asset('storage/' . $banner->image_path); @endphp
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                <img src="{{ $imgSrc }}" alt="{{ $banner->title }}" class="w-full h-40 object-cover bg-slate-100">
                <div class="p-4 space-y-3">
                    <div>
                        <h3 class="font-bold text-sm text-slate-900">{{ $banner->title }}</h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $banner->subtitle }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="document.getElementById('edit-banner-{{ $banner->id }}').classList.toggle('hidden')" class="text-xs bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 px-3 py-1.5 rounded-lg font-semibold">Edit / Update</button>
                        <form action="{{ route('admin.banners.delete', $banner) }}" method="POST" onsubmit="return confirm('Delete this banner?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 px-3 py-1.5 rounded-lg font-semibold">Delete</button>
                        </form>
                    </div>

                    <form id="edit-banner-{{ $banner->id }}" action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data" class="hidden pt-3 border-t border-slate-100 space-y-2.5">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Headline *</label>
                            <input type="text" name="title" value="{{ $banner->title }}" required class="w-full border rounded-lg px-2.5 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Subtitle</label>
                            <textarea name="subtitle" rows="2" class="w-full border rounded-lg px-2.5 py-1.5 text-xs">{{ $banner->subtitle }}</textarea>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Sort Order</label>
                            <input type="number" name="sort_order" value="{{ $banner->sort_order ?? 0 }}" class="w-full border rounded-lg px-2.5 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Replace Banner Image</label>
                            <input type="file" name="image" accept="image/*" class="w-full text-[11px] border border-lime-300 rounded-xl p-1.5 bg-lime-50/70 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:text-white file:bg-gradient-to-r file:from-rose-500 file:to-red-600 hover:file:from-rose-600 hover:file:to-red-700 file:cursor-pointer">
                        </div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 rounded-lg">Update Banner</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
