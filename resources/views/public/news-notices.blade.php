@extends('layouts.app')

@section('title', 'News & Notices | ' . ($settings->org_name ?? ''))

@section('content')
<section class="bg-gradient-to-r from-green-800 to-blue-800 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">News & Notices</h1>
        <p class="text-green-100 mt-2 text-sm sm:text-base">Latest news, official announcements, important notices, and updates.</p>
    </div>
</section>

<section class="py-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <form method="GET" class="flex flex-wrap gap-3 mb-8">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search news or notices..." class="flex-grow border border-slate-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-green-500 outline-none">
        <select name="type" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <option value="all">All Types</option>
            <option value="news" {{ request('type') === 'news' ? 'selected' : '' }}>News</option>
            <option value="notice" {{ request('type') === 'notice' ? 'selected' : '' }}>Notice</option>
            <option value="announcement" {{ request('type') === 'announcement' ? 'selected' : '' }}>Announcement</option>
            <option value="update" {{ request('type') === 'update' ? 'selected' : '' }}>Update</option>
        </select>
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg text-sm font-semibold">Filter</button>
    </form>

    <div class="space-y-4">
        @forelse($items as $item)
            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="text-xs font-bold uppercase px-2.5 py-0.5 rounded bg-blue-100 text-blue-800">{{ $item->type }}</span>
                    <span class="text-xs text-slate-500">{{ $item->publication_date ? $item->publication_date->format('d M Y') : '' }}</span>
                </div>
                <h2 class="text-lg font-bold text-slate-900 mb-2">{{ $item->title }}</h2>
                <p class="text-sm text-slate-700 whitespace-pre-line">{{ $item->content }}</p>
            </div>
        @empty
            <div class="bg-slate-50 rounded-xl p-10 text-center text-slate-500 border border-dashed border-slate-300">
                No news or notices found.
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $items->withQueryString()->links() }}</div>
</section>
@endsection
