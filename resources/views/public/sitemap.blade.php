<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ url('/') }}</loc><priority>1.0</priority></url>
    <url><loc>{{ route('about') }}</loc><priority>0.8</priority></url>
    <url><loc>{{ route('activities.index') }}</loc><priority>0.8</priority></url>
    <url><loc>{{ route('gallery') }}</loc><priority>0.7</priority></url>
    <url><loc>{{ route('news-notices') }}</loc><priority>0.8</priority></url>
    <url><loc>{{ route('documents') }}</loc><priority>0.7</priority></url>
    <url><loc>{{ route('member.register') }}</loc><priority>0.9</priority></url>
    <url><loc>{{ route('donation') }}</loc><priority>0.9</priority></url>
    <url><loc>{{ route('contact') }}</loc><priority>0.8</priority></url>
    @foreach($activities as $activity)
    <url><loc>{{ route('activities.show', $activity->slug) }}</loc><lastmod>{{ $activity->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
</urlset>
