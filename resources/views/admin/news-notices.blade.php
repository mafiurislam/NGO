@extends('admin.layout')
@section('title', 'News & Notices Management')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <form action="{{ route('admin.news-notices.store') }}" method="POST" class="bg-white rounded-xl border p-5 shadow-sm space-y-3 h-fit">
        @csrf
        <h2 class="font-bold text-base">Publish News / Notice</h2>
        <select name="type" class="w-full border rounded-lg px-3 py-2 text-sm">
            <option value="news">News</option>
            <option value="notice">Notice</option>
            <option value="announcement">Announcement</option>
            <option value="update">Update</option>
        </select>
        <input type="text" name="title" placeholder="Title *" required class="w-full border rounded-lg px-3 py-2 text-sm">
        <input type="date" name="publication_date" value="{{ date('Y-m-d') }}" class="w-full border rounded-lg px-3 py-2 text-sm">
        <textarea name="content" rows="4" placeholder="Content *" required class="w-full border rounded-lg px-3 py-2 text-sm"></textarea>
        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-lg text-sm">Publish</button>
    </form>

    <div class="lg:col-span-2 bg-white rounded-xl border p-5 shadow-sm space-y-3">
        <h2 class="font-bold text-base">Published Items</h2>
        @foreach($items as $item)
            <div class="flex justify-between items-center border-b pb-3">
                <div>
                    <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded bg-blue-100 text-blue-800">{{ $item->type }}</span>
                    <h3 class="font-semibold text-sm mt-1">{{ $item->title }}</h3>
                </div>
                <form action="{{ route('admin.news-notices.delete', $item) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="text-xs text-red-600 hover:underline">Delete</button>
                </form>
            </div>
        @endforeach
        {{ $items->links() }}
    </div>
</div>
@endsection
