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
            <input type="file" name="image" accept="image/*" required class="w-full text-xs border rounded-lg p-1.5">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Sort Order</label>
            <input type="number" name="sort_order" value="0" class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2.5 rounded-lg text-sm">Upload Banner</button>
    </form>

    <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
        @foreach($banners as $banner)
            @php $imgSrc = str_starts_with($banner->image_path, 'http') ? $banner->image_path : asset('storage/' . $banner->image_path); @endphp
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                <img src="{{ $imgSrc }}" alt="{{ $banner->title }}" class="w-full h-40 object-cover">
                <div class="p-4">
                    <h3 class="font-bold text-sm text-slate-900">{{ $banner->title }}</h3>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $banner->subtitle }}</p>
                    <form action="{{ route('admin.banners.delete', $banner) }}" method="POST" class="mt-3" onsubmit="return confirm('Delete this banner?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-600 hover:underline font-semibold">Delete Slide</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
