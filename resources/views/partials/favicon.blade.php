@php
    $logoPath = $settings->logo_path ?? null;
    $isDefaultSvgLogo = empty($logoPath) || $logoPath === 'logos/pbaks-logo.svg';
    $faviconUrl = !empty($logoPath) ? asset('storage/' . $logoPath) : asset('favicon.svg');
    $faviconExt = strtolower(pathinfo($logoPath ?: 'svg', PATHINFO_EXTENSION));
    $faviconMime = match ($faviconExt) {
        'svg' => 'image/svg+xml',
        'png' => 'image/png',
        'ico' => 'image/x-icon',
        'webp' => 'image/webp',
        'jpg', 'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        default => null,
    };
@endphp
@if($isDefaultSvgLogo)
    <link rel="icon" type="image/svg+xml" href="{{ $faviconUrl }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48x48.png') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
@else
    <link rel="icon" @if($faviconMime) type="{{ $faviconMime }}" @endif href="{{ $faviconUrl }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
@endif
