@extends('layouts.app')
@php use App\Support\SiteTranslator; @endphp

@section('title', SiteTranslator::db($activity->title) . ' | ' . SiteTranslator::db($settings->org_name ?? ''))

@section('content')
<section class="py-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <a href="{{ route('activities.index') }}" class="text-sm text-blue-700 hover:underline">&larr; {{ __('Back to Activities') }}</a>

    <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 mt-4"{!! SiteTranslator::autoAttr($activity->title) !!}>{{ SiteTranslator::db($activity->title) }}</h1>
    <div class="flex flex-wrap gap-4 text-sm text-slate-500 mt-2 mb-6">
        @if($activity->activity_date)<span>📅 {{ SiteTranslator::date($activity->activity_date) }}</span>@endif
        @if($activity->location)<span>📍 <span{!! SiteTranslator::autoAttr($activity->location) !!}>{{ SiteTranslator::db($activity->location) }}</span></span>@endif
    </div>

    @if($activity->featured_image)
        <img src="{{ asset('storage/' . $activity->featured_image) }}" alt="{{ SiteTranslator::db($activity->title) }}" class="w-full max-h-[460px] object-cover rounded-2xl shadow mb-8">
    @endif

    <div class="prose max-w-none text-slate-700 leading-relaxed whitespace-pre-line mb-8"{!! SiteTranslator::autoAttr($activity->description) !!}>
        {{ SiteTranslator::db($activity->description) }}
    </div>

    @if($activity->related_document)
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-8 flex justify-between items-center">
            <span class="font-semibold text-blue-900 text-sm">{{ __('Related Document') }}</span>
            <a href="{{ asset('storage/' . $activity->related_document) }}" target="_blank" download class="bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-semibold">{{ __('Download PDF') }}</a>
        </div>
    @endif

    @if(!empty($activity->gallery_images))
        <h2 class="text-xl font-bold text-slate-900 mb-4">{{ __('Activity Photos') }}</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
            @foreach($activity->gallery_images as $img)
                <img src="{{ asset('storage/' . $img) }}" alt="{{ SiteTranslator::db($activity->title) }}" class="w-full h-44 object-cover rounded-xl border border-slate-200">
            @endforeach
        </div>
    @endif
</section>
@endsection
