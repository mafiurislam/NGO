@extends('layouts.app')
@php use App\Support\SiteTranslator; @endphp

@section('title', __('Our Activities') . ' | ' . SiteTranslator::db($settings->org_name ?? ''))

@section('content')
<section class="bg-gradient-to-r from-green-800 to-blue-800 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">{{ __('Our Activities') }}</h1>
        <p class="text-green-100 mt-2 text-sm sm:text-base">{{ __('Community welfare programs, meetings, and social development initiatives.') }}</p>
    </div>
</section>

<section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($activities as $activity)
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md border border-slate-200 transition flex flex-col">
                @if($activity->featured_image)
                    <img src="{{ asset('storage/' . $activity->featured_image) }}" alt="{{ SiteTranslator::db($activity->title) }}" class="w-full h-52 object-cover">
                @else
                    <div class="w-full h-52 bg-gradient-to-br from-green-100 to-blue-100 flex items-center justify-center text-green-700 font-semibold">{{ __('Activity') }}</div>
                @endif
                <div class="p-5 flex-grow flex flex-col">
                    <div class="text-xs text-slate-500 mb-2">
                        {{ SiteTranslator::date($activity->activity_date) }}
                        @if($activity->location) • <span{!! SiteTranslator::autoAttr($activity->location) !!}>{{ SiteTranslator::db($activity->location) }}</span> @endif
                    </div>
                    <h2 class="font-bold text-lg text-slate-900 mb-2"{!! SiteTranslator::autoAttr($activity->title) !!}>{{ SiteTranslator::db($activity->title) }}</h2>
                    <p class="text-sm text-slate-600 line-clamp-3 mb-4 flex-grow"{!! SiteTranslator::autoAttr($activity->short_description) !!}>{{ SiteTranslator::db($activity->short_description) }}</p>
                    <a href="{{ route('activities.show', $activity->slug) }}" class="inline-block text-center bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                        {{ __('View Details') }}
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-slate-50 rounded-xl p-10 text-center text-slate-500 border border-dashed border-slate-300">
                {{ __('No activities published yet.') }}
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $activities->links() }}
    </div>
</section>
@endsection
