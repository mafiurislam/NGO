@extends('layouts.app')
@php use App\Support\SiteTranslator; @endphp

@section('title', __('Official Documents') . ' | ' . SiteTranslator::db($settings->org_name ?? ''))

@section('content')
<section class="bg-gradient-to-r from-green-800 to-blue-800 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">{{ __('Official Documents') }}</h1>
        <p class="text-green-100 mt-2 text-sm sm:text-base">{{ __('Download official PDFs, circulars, and organizational documents.') }}</p>
    </div>
</section>

<section class="py-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <form method="GET" class="flex gap-3 mb-8">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('Search documents...') }}" class="flex-grow border border-slate-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-green-500 outline-none">
        <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-2 rounded-lg text-sm font-semibold">{{ __('Search') }}</button>
    </form>

    <div class="space-y-4">
        @forelse($documents as $doc)
            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <span class="text-xs font-semibold text-green-700 uppercase"{!! SiteTranslator::autoAttr($doc->category) !!}>{{ SiteTranslator::db($doc->category) }}</span>
                    <h2 class="text-lg font-bold text-slate-900"{!! SiteTranslator::autoAttr($doc->title) !!}>{{ SiteTranslator::db($doc->title) }}</h2>
                    @if($doc->description)<p class="text-sm text-slate-600 mt-1"{!! SiteTranslator::autoAttr($doc->description) !!}>{{ SiteTranslator::db($doc->description) }}</p>@endif
                    <p class="text-xs text-slate-400 mt-1">{{ __('Published:') }} {{ SiteTranslator::date($doc->publication_date) }}</p>
                </div>
                <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" download class="shrink-0 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                    {{ __('Download Document') }}
                </a>
            </div>
        @empty
            <div class="bg-slate-50 rounded-xl p-10 text-center text-slate-500 border border-dashed border-slate-300">
                {{ __('No documents uploaded yet.') }}
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $documents->withQueryString()->links() }}</div>
</section>
@endsection
