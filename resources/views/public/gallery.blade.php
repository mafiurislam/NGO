@extends('layouts.app')

@section('title', 'Photo Gallery | ' . ($settings->org_name ?? ''))

@section('content')
<section class="bg-gradient-to-r from-green-800 to-blue-800 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">Photo Gallery</h1>
        <p class="text-green-100 mt-2 text-sm sm:text-base">Explore our organization events, social activities, meetings, and community programs.</p>
    </div>
</section>

<section class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Category Filter -->
    <div class="flex flex-wrap gap-2 mb-8">
        <a href="{{ route('gallery') }}" class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold {{ !request('category') || request('category') === 'All' ? 'bg-green-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">All</a>
        @foreach($categories as $cat)
            <a href="{{ route('gallery', ['category' => $cat]) }}" class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold {{ request('category') === $cat ? 'bg-green-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">{{ $cat }}</a>
        @endforeach
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        @forelse($items as $item)
            <div class="bg-white rounded-xl overflow-hidden border border-slate-200 shadow-sm">
                @if($item->media_type === 'photo' && $item->file_path)
                    <img src="{{ asset('storage/' . $item->file_path) }}" alt="{{ $item->title }}"
                         class="w-full h-48 object-cover cursor-pointer hover:opacity-90 transition"
                         onclick="openLightbox('{{ asset('storage/' . $item->file_path) }}', '{{ addslashes($item->title) }}')">
                @elseif($item->media_type === 'video' && $item->file_path)
                    <video controls class="w-full h-48 bg-black">
                        <source src="{{ asset('storage/' . $item->file_path) }}" type="video/mp4">
                    </video>
                @elseif($item->media_type === 'youtube' && $item->youtube_url)
                    @php
                        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $item->youtube_url, $matches);
                        $ytId = $matches[1] ?? '';
                    @endphp
                    @if($ytId)
                        <iframe class="w-full h-48" src="https://www.youtube.com/embed/{{ $ytId }}" frameborder="0" allowfullscreen></iframe>
                    @endif
                @endif
                <div class="p-3">
                    <h3 class="font-semibold text-sm text-slate-900 truncate">{{ $item->title }}</h3>
                    <span class="text-[11px] text-green-700 font-medium">{{ $item->category }}</span>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-slate-50 rounded-xl p-10 text-center text-slate-500 border border-dashed border-slate-300">
                No gallery items found in this category.
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $items->withQueryString()->links() }}</div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="hidden fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4" onclick="this.classList.add('hidden')">
    <div class="max-w-4xl w-full text-center" onclick="event.stopPropagation()">
        <img id="lightbox-img" src="" alt="" class="max-h-[80vh] mx-auto rounded-lg shadow-2xl">
        <p id="lightbox-caption" class="text-white mt-3 text-sm font-medium"></p>
        <button type="button" onclick="document.getElementById('lightbox').classList.add('hidden')" class="mt-3 bg-white/20 hover:bg-white/30 text-white px-4 py-1.5 rounded-full text-xs">Close</button>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openLightbox(src, title) {
        document.getElementById('lightbox-img').src = src;
        document.getElementById('lightbox-caption').textContent = title;
        document.getElementById('lightbox').classList.remove('hidden');
    }
</script>
@endpush
