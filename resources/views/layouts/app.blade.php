@php
    use App\Support\SiteTranslator;
    $isBn = SiteTranslator::isBengali();
    $orgName = SiteTranslator::db($settings->org_name ?? 'Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti');
    $footerIntro = SiteTranslator::db($settings->footer_intro ?? '');
    $orgAddress = SiteTranslator::db($settings->address ?? 'Angargaria, Patel Nagar, Md. Bazar, Birbhum, West Bengal, India.');
@endphp
<!DOCTYPE html>
<html lang="{{ $isBn ? 'bn' : 'en' }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $orgName)</title>
    @include('partials.favicon')
    <meta name="description" content="@yield('meta_description', $footerIntro ?: __('Official website of Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti.'))">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', $orgName)">
    <meta property="og:description" content="@yield('meta_description', $footerIntro)">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Bengali:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: {{ $isBn ? "'Noto Sans Bengali', 'Inter', sans-serif" : "'Inter', 'Noto Sans Bengali', sans-serif" }}; }
        .fade-in-up { animation: fadeInUp 0.7s ease-out both; }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Smooth slow-motion slider transition */
        .hero-slide {
            transition: opacity 1.4s ease-in-out, transform 6s ease-out;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-white text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- Sticky Navigation Header -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200 shadow-sm">
        <!-- Very Top Header Language Toggle Bar -->
        <div class="bg-gradient-to-r from-green-800 via-blue-800 to-green-800 text-white py-1.5 border-b border-white/15">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-end items-center">
                <div class="inline-flex items-center rounded-full bg-white/15 backdrop-blur-sm border border-white/30 p-0.5 text-xs shadow-sm" role="group" aria-label="Language Switcher">
                    <span class="pl-2 pr-1.5 text-white/90 select-none" aria-hidden="true">🌐</span>
                    <a href="{{ route('language.switch', 'bn') }}"
                       class="px-3 py-0.5 rounded-full transition {{ $isBn ? 'bg-white text-green-800 font-bold shadow-sm' : 'text-white/95 hover:bg-white/15 font-medium' }}"
                       aria-pressed="{{ $isBn ? 'true' : 'false' }}"
                       title="{{ __('Switch to Bengali') }}">
                        বাংলা
                    </a>
                    <span class="text-white/40 px-0.5 select-none">|</span>
                    <a href="{{ route('language.switch', 'en') }}"
                       class="px-3 py-0.5 rounded-full transition {{ !$isBn ? 'bg-white text-blue-800 font-bold shadow-sm' : 'text-white/95 hover:bg-white/15 font-medium' }}"
                       aria-pressed="{{ !$isBn ? 'true' : 'false' }}"
                       title="{{ __('Switch to English') }}">
                        English
                    </a>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <!-- Logo Only (Compact) -->
                <a href="{{ route('home') }}" class="flex items-center shrink-0" aria-label="{{ $orgName }}">
                    @if(!empty($settings->logo_path))
                        <img src="{{ asset('storage/' . $settings->logo_path) }}" alt="PBAKS Logo" class="h-12 w-12 sm:h-14 sm:w-14 rounded-full object-contain shadow-sm">
                    @else
                        <div class="h-12 w-12 rounded-full bg-gradient-to-br from-green-600 to-blue-700 text-white flex items-center justify-center font-extrabold text-xs tracking-wide shadow">
                            PBAKS
                        </div>
                    @endif
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-6 text-sm font-medium text-slate-700">
                    <a href="{{ route('home') }}" class="hover:text-green-700 transition {{ request()->routeIs('home') ? 'text-green-700 font-semibold' : '' }}">{{ __('Home') }}</a>
                    <a href="{{ route('about') }}" class="hover:text-green-700 transition {{ request()->routeIs('about') ? 'text-green-700 font-semibold' : '' }}">{{ __('About Us') }}</a>
                    <a href="{{ route('gallery') }}" class="hover:text-green-700 transition {{ request()->routeIs('gallery') ? 'text-green-700 font-semibold' : '' }}">{{ __('Gallery') }}</a>
                    <a href="{{ route('documents') }}" class="hover:text-green-700 transition {{ request()->routeIs('documents') ? 'text-green-700 font-semibold' : '' }}">{{ __('Documents') }}</a>
                    <a href="{{ route('member.register') }}" class="hover:text-green-700 transition {{ request()->routeIs('member.*') ? 'text-green-700 font-semibold' : '' }}">{{ __('Member Registration') }}</a>
                    <a href="{{ route('contact') }}" class="hover:text-green-700 transition {{ request()->routeIs('contact*') ? 'text-green-700 font-semibold' : '' }}">{{ __('Contact Us') }}</a>
                    <a href="{{ route('donation') }}" class="bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white px-5 py-2.5 rounded-full font-semibold shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                        {{ __('Donate Now') }}
                    </a>
                </nav>

                <!-- Mobile Hamburger Button -->
                <div class="flex items-center gap-2 lg:hidden">
                    <a href="{{ route('donation') }}" class="bg-orange-500 text-white text-xs font-semibold px-3.5 py-2 rounded-full shadow">{{ __('Donate') }}</a>
                    <button id="mobile-menu-btn" type="button" class="p-2 rounded-lg text-slate-700 hover:bg-slate-100 focus:outline-none" aria-label="{{ __('Toggle Menu') }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Drawer -->
        <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-slate-200 px-4 py-4 space-y-2 shadow-lg">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg hover:bg-green-50 text-slate-700 font-medium">{{ __('Home') }}</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 rounded-lg hover:bg-green-50 text-slate-700 font-medium">{{ __('About Us') }}</a>
            <a href="{{ route('gallery') }}" class="block px-3 py-2 rounded-lg hover:bg-green-50 text-slate-700 font-medium">{{ __('Gallery') }}</a>
            <a href="{{ route('documents') }}" class="block px-3 py-2 rounded-lg hover:bg-green-50 text-slate-700 font-medium">{{ __('Documents') }}</a>
            <a href="{{ route('member.register') }}" class="block px-3 py-2 rounded-lg hover:bg-green-50 text-slate-700 font-medium">{{ __('Member Registration') }}</a>
            <a href="{{ route('donation') }}" class="block px-3 py-2 rounded-lg bg-orange-50 text-orange-700 font-semibold">{{ __('Donate Now') }}</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg hover:bg-green-50 text-slate-700 font-medium">{{ __('Contact Us') }}</a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Professional Footer -->
    <footer class="bg-slate-900 text-slate-300 pt-14 pb-8 mt-16 border-t-4 border-green-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div>
                <div class="mb-4">
                    @if(!empty($settings->logo_path))
                        <img src="{{ asset('storage/' . $settings->logo_path) }}" alt="PBAKS Logo" class="h-14 w-14 rounded-full object-contain shadow">
                    @else
                        <div class="h-14 w-14 rounded-full bg-green-600 text-white flex items-center justify-center font-extrabold text-xs">PBAKS</div>
                    @endif
                </div>
                <p class="text-sm text-slate-400 leading-relaxed"{!! SiteTranslator::autoAttr($settings->footer_intro ?? '') !!}>{{ $footerIntro }}</p>
                <p class="text-xs text-green-400 mt-3">{{ __('Reg. No:') }} {{ trim($settings->registration_number ?? '') ?: 'S/2L1/48043' }}</p>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">{{ __('Quick Links') }}</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-green-400 transition">{{ __('Home') }}</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-green-400 transition">{{ __('About Us') }}</a></li>
                    <li><a href="{{ route('activities.index') }}" class="hover:text-green-400 transition">{{ __('Our Activities') }}</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-green-400 transition">{{ __('Photo Gallery') }}</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">{{ __('Important Pages') }}</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('documents') }}" class="hover:text-green-400 transition">{{ __('Official Documents') }}</a></li>
                    <li><a href="{{ route('member.register') }}" class="hover:text-green-400 transition">{{ __('Member Registration') }}</a></li>
                    <li><a href="{{ route('donation') }}" class="hover:text-orange-400 transition">{{ __('Donate Now') }}</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-green-400 transition">{{ __('Contact Us') }}</a></li>
                    <li><a href="{{ route('admin.login') }}" class="hover:text-blue-400 transition">{{ __('Admin Portal') }}</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">{{ __('Contact Information') }}</h4>
                @php
                    $footerPhone = trim($settings->phone ?? '') ?: '8296067322';
                    $footerEmail = trim($settings->email ?? '') ?: 'contact@pbakosks.org';
                @endphp
                <ul class="space-y-2 text-sm text-slate-400">
                    <li{!! SiteTranslator::autoAttr($settings->address ?? '') !!}>📍 {{ $orgAddress }}</li>
                    <li>📞 <a href="tel:{{ $footerPhone }}" class="hover:text-white">{{ $footerPhone }}</a></li>
                    <li>✉️ <a href="mailto:{{ $footerEmail }}" class="hover:text-white underline-offset-2 hover:underline">{{ $footerEmail }}</a></li>
                    <li>💬 <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings->whatsapp_number ?? '918296067322') }}" target="_blank" class="text-green-400 hover:underline">{{ __('WhatsApp Chat') }}</a></li>
                </ul>
                <div class="flex gap-3 mt-4">
                    @foreach($socialLinks as $social)
                        @if(!empty($social->url))
                            <a href="{{ $social->url }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded bg-slate-800 hover:bg-blue-600 text-xs text-white transition">
                                {{ SiteTranslator::db($social->platform) }}
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 pt-6 border-t border-slate-800 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-3">
            <p>&copy; {{ SiteTranslator::digits(date('Y')) }} <span{!! SiteTranslator::autoAttr($settings->org_name ?? '') !!}>{{ $orgName }}</span>. {{ __('All rights reserved.') }}</p>
            <div class="flex gap-4">
                <a href="{{ route('privacy') }}" class="hover:text-slate-300">{{ __('Privacy Policy') }}</a>
                <a href="{{ route('terms') }}" class="hover:text-slate-300">{{ __('Terms & Conditions') }}</a>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Contact Button -->
    @php
        $waNumber = preg_replace('/\D/', '', $settings->whatsapp_number ?? '918296067322');
        $waMessage = urlencode(__('Hello! I would like to connect with :org.', ['org' => $orgName]));
    @endphp
    <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" target="_blank" rel="noopener"
       class="fixed bottom-5 right-5 z-50 bg-green-500 hover:bg-green-600 text-white p-3.5 rounded-full shadow-2xl flex items-center gap-2 transition transform hover:scale-105"
       aria-label="{{ __('WhatsApp Chat') }}">
        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
            <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.297-4.984-4.344-5.141-4.547-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375s.406 0 .578.016c.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.281.5-.141.172-.297.391-.422.516-.141.141-.297.297-.125.594.172.297.766 1.266 1.641 2.047 1.125 1 2.078 1.313 2.375 1.469.297.156.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.672-.156.266.094 1.703.797 2 .953.297.156.484.219.563.344.078.125.078.719-.172 1.422z"/>
        </svg>
        <span class="hidden sm:inline text-sm font-semibold pr-1">{{ __('WhatsApp') }}</span>
    </a>

    <script>
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function () {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
    @if($isBn)
    <script>
        (function () {
            const nodes = document.querySelectorAll('[data-auto-translate="bn"]');
            if (!nodes.length) return;
            const prefix = 'pbaks_bn_v1_';
            nodes.forEach(async (el) => {
                const raw = (el.textContent || '').trim();
                if (!raw || /[\u0980-\u09FF]/.test(raw)) return;
                const cacheKey = prefix + raw;
                try {
                    const cached = localStorage.getItem(cacheKey);
                    if (cached) {
                        el.textContent = cached;
                        return;
                    }
                    const url = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=bn&dt=t&q=' + encodeURIComponent(raw);
                    const res = await fetch(url);
                    if (!res.ok) return;
                    const data = await res.json();
                    const translated = Array.isArray(data?.[0]) ? data[0].map(part => part[0] || '').join('') : '';
                    if (translated) {
                        el.textContent = translated;
                        try { localStorage.setItem(cacheKey, translated); } catch (_) {}
                    }
                } catch (_) {}
            });
        })();
    </script>
    @endif
    @stack('scripts')
</body>
</html>
