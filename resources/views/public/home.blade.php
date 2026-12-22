@extends('layouts.app')
@php
    use App\Support\SiteTranslator;
    $orgName = SiteTranslator::db($settings->org_name ?? 'Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti');
    $orgAddress = SiteTranslator::db($settings->address ?? '');
@endphp

@section('title', SiteTranslator::db($page->meta_title ?? ($settings->org_name ?? 'Home')))
@section('meta_description', SiteTranslator::db($page->meta_description ?? ($settings->footer_intro ?? '')))

@section('content')
@php
    $sections = $page->sections ?? [];
    $sliderSpeed = $settings->slider_speed_ms ?? 6000;
@endphp

<!-- A. HERO BANNER SLIDER (Smooth Slow-Motion) -->
<section class="relative w-full h-[460px] sm:h-[540px] lg:h-[620px] overflow-hidden bg-slate-900">
    @forelse($banners as $index => $banner)
        @php
            $imgSrc = str_starts_with($banner->image_path, 'http') ? $banner->image_path : asset('storage/' . $banner->image_path);
        @endphp
        <div class="hero-slide absolute inset-0 w-full h-full {{ $index === 0 ? 'opacity-100 z-10 scale-100' : 'opacity-0 z-0 scale-105' }}" data-slide="{{ $index }}">
            <img src="{{ $imgSrc }}" alt="{{ SiteTranslator::db($banner->title) }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-900/85 via-slate-900/60 to-transparent"></div>
            <div class="absolute inset-0 flex items-center">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                    <div class="max-w-2xl text-white space-y-4 fade-in-up">
                        <span class="inline-block bg-green-600/90 text-white text-xs font-semibold px-3.5 py-1.5 rounded-full tracking-wide uppercase shadow"{!! SiteTranslator::autoAttr($settings->org_name ?? '') !!}>
                            {{ $orgName }}
                        </span>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight"{!! SiteTranslator::autoAttr($banner->title) !!}>
                            {{ SiteTranslator::db($banner->title) }}
                        </h1>
                        <p class="text-sm sm:text-base lg:text-lg text-slate-200 leading-relaxed"{!! SiteTranslator::autoAttr($banner->subtitle) !!}>
                            {{ SiteTranslator::db($banner->subtitle) }}
                        </p>
                        <div class="flex flex-wrap gap-3 pt-2">
                            <a href="{{ route('activities.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-full font-semibold text-sm shadow-lg transition transform hover:-translate-y-0.5">
                                {{ __('Explore Our Activities') }}
                            </a>
                            <a href="{{ route('member.register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-full font-semibold text-sm shadow-lg transition transform hover:-translate-y-0.5">
                                {{ __('Become a Member') }}
                            </a>
                            <a href="{{ route('donation') }}" class="bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white px-6 py-3 rounded-full font-semibold text-sm shadow-lg transition transform hover:-translate-y-0.5">
                                {{ __('Donate Now') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-r from-green-800 to-blue-900 text-white text-center p-6">
            <div>
                <h1 class="text-3xl sm:text-5xl font-bold mb-3">{{ __('Together for a Better Tomorrow') }}</h1>
                <p class="max-w-xl mx-auto text-slate-200">{{ __('Working together to support our community, strengthen our organization and create opportunities for positive social development.') }}</p>
            </div>
        </div>
    @endforelse

    @if($banners->count() > 1)
        <button id="prev-slide" type="button" class="absolute left-3 top-1/2 -translate-y-1/2 z-20 bg-black/40 hover:bg-black/70 text-white p-2.5 rounded-full transition" aria-label="{{ __('Previous Slide') }}">&#10094;</button>
        <button id="next-slide" type="button" class="absolute right-3 top-1/2 -translate-y-1/2 z-20 bg-black/40 hover:bg-black/70 text-white p-2.5 rounded-full transition" aria-label="{{ __('Next Slide') }}">&#10095;</button>
        <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20 flex gap-2">
            @foreach($banners as $index => $banner)
                <button type="button" class="slide-dot w-3 h-3 rounded-full transition {{ $index === 0 ? 'bg-orange-500 w-7' : 'bg-white/60' }}" data-dot="{{ $index }}" aria-label="Slide {{ $index + 1 }}"></button>
            @endforeach
        </div>
    @endif
</section>

<!-- B. WHO WE ARE / ABOUT OUR ORGANIZATION (Modern Redesigned UI) -->
<section class="relative py-16 sm:py-20 bg-gradient-to-b from-white via-green-50/30 to-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <!-- Left Story & Pillars -->
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 bg-green-100 text-green-800 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-green-600 animate-pulse"></span>
                    {{ __('Who We Are') }}
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 leading-tight"{!! SiteTranslator::autoAttr($sections['about_heading'] ?? '') !!}>
                    {{ SiteTranslator::db($sections['about_heading'] ?? 'About Our Organization') }}
                </h2>
                <p class="text-slate-600 text-base sm:text-lg leading-relaxed"{!! SiteTranslator::autoAttr($sections['about_summary'] ?? '') !!}>
                    {{ SiteTranslator::db($sections['about_summary'] ?? '') }}
                </p>

                <!-- 3 Modern Pillar Mini-Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                    <div class="bg-white border border-green-100 rounded-2xl p-4 shadow-sm hover:shadow-md transition">
                        <div class="w-10 h-10 rounded-xl bg-green-100 text-green-700 flex items-center justify-center text-lg font-bold mb-3">🤝</div>
                        <h3 class="font-bold text-slate-900 text-sm">{{ __('Member Unity') }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ __('Supporting AWW & AWH workers across West Bengal.') }}</p>
                    </div>
                    <div class="bg-white border border-blue-100 rounded-2xl p-4 shadow-sm hover:shadow-md transition">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-lg font-bold mb-3">🌱</div>
                        <h3 class="font-bold text-slate-900 text-sm">{{ __('Social Welfare') }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ __('Community outreach & grassroots development.') }}</p>
                    </div>
                    <div class="bg-white border border-orange-100 rounded-2xl p-4 shadow-sm hover:shadow-md transition">
                        <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-lg font-bold mb-3">🛡️</div>
                        <h3 class="font-bold text-slate-900 text-sm">{{ __('Transparency') }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ __('Verified records, receipts & open communication.') }}</p>
                    </div>
                </div>

                <div class="pt-3 flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-green-600 to-blue-700 hover:from-green-700 hover:to-blue-800 text-white px-7 py-3 rounded-full font-semibold text-sm shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                        {{ __('Read More About Us') }} <span>&rarr;</span>
                    </a>
                    <a href="{{ route('member.register') }}" class="inline-flex items-center gap-2 bg-white border border-slate-300 hover:border-green-600 text-slate-800 px-6 py-3 rounded-full font-semibold text-sm transition">
                        {{ __('Join Samiti') }}
                    </a>
                </div>
            </div>

            <!-- Right Identity Card -->
            <div class="lg:col-span-5">
                <div class="relative bg-gradient-to-br from-slate-900 via-blue-950 to-green-950 text-white rounded-3xl p-7 sm:p-8 shadow-xl overflow-hidden">
                    <div class="absolute -top-12 -right-12 w-40 h-40 bg-green-500/20 rounded-full blur-2xl"></div>
                    <div class="absolute -bottom-12 -left-12 w-40 h-40 bg-orange-500/20 rounded-full blur-2xl"></div>

                    <div class="relative space-y-5">
                        <div class="flex items-center justify-between border-b border-white/15 pb-4">
                            <div>
                                <span class="text-xs uppercase tracking-widest text-green-300 font-semibold">{{ __('Official Profile') }}</span>
                                <h3 class="text-xl font-bold mt-0.5">{{ __('Organization Identity') }}</h3>
                            </div>
                            <div class="h-12 w-12 rounded-2xl bg-white/10 flex items-center justify-center font-extrabold text-sm text-orange-300 border border-white/15">
                                PBAKS
                            </div>
                        </div>

                        <div class="space-y-4 text-sm">
                            <div class="bg-white/5 border border-white/10 rounded-xl p-3.5">
                                <span class="text-[11px] uppercase tracking-wider text-slate-300 block">{{ __('Organization Name') }}</span>
                                <strong class="text-white text-sm leading-snug block mt-0.5"{!! SiteTranslator::autoAttr($settings->org_name ?? '') !!}>{{ $orgName }}</strong>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="bg-white/5 border border-white/10 rounded-xl p-3.5">
                                    <span class="text-[11px] uppercase tracking-wider text-slate-300 block">{{ __('Registration No.') }}</span>
                                    <strong class="text-green-300 text-sm block mt-0.5">{{ trim($settings->registration_number ?? '') ?: 'S/2L1/48043' }}</strong>
                                </div>
                                <div class="bg-white/5 border border-white/10 rounded-xl p-3.5">
                                    <span class="text-[11px] uppercase tracking-wider text-slate-300 block">{{ __('Helpline') }}</span>
                                    <strong class="text-orange-300 text-sm block mt-0.5">{{ $settings->phone ?? '8296067322' }}</strong>
                                </div>
                            </div>
                            <div class="bg-white/5 border border-white/10 rounded-xl p-3.5">
                                <span class="text-[11px] uppercase tracking-wider text-slate-300 block">{{ __('Registered Office') }}</span>
                                <span class="text-slate-100 text-xs sm:text-sm block mt-0.5"{!! SiteTranslator::autoAttr($settings->address ?? '') !!}>{{ $orgAddress }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- C. OUR GALLERY -->
<section class="py-16 bg-slate-50 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-10 gap-4">
            <div>
                <span class="inline-block bg-orange-100 text-orange-700 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full">{{ __('Moments & Events') }}</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">{{ __('Our Photo Gallery') }}</h2>
            </div>
            <a href="{{ route('gallery') }}" class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-2.5 rounded-full text-sm font-semibold shadow transition">{{ __('View All Gallery') }} &rarr;</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @forelse($galleries as $item)
                <div class="group relative rounded-2xl overflow-hidden bg-slate-100 aspect-square shadow-sm hover:shadow-lg transition">
                    @if($item->file_path)
                        <img src="{{ asset('storage/' . $item->file_path) }}" alt="{{ SiteTranslator::db($item->title) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @endif
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent p-3.5 text-white opacity-0 group-hover:opacity-100 transition">
                        <p class="text-xs font-semibold truncate"{!! SiteTranslator::autoAttr($item->title) !!}>{{ SiteTranslator::db($item->title) }}</p>
                        <p class="text-[10px] text-orange-300">{{ SiteTranslator::db($item->category) }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl p-10 text-center text-slate-500 border border-dashed border-slate-300">
                    {{ __('Photos uploaded from the Admin Panel will appear here.') }}
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- D. OUR ACTIVITIES -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-10 gap-4">
            <div>
                <span class="inline-block bg-blue-100 text-blue-800 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full">{{ __('What We Do') }}</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">{{ __('Our Activities') }}</h2>
                <p class="text-sm text-slate-500 mt-1">{{ __('Explore our community welfare initiatives, camps, and coordination programs.') }}</p>
            </div>
            <a href="{{ route('activities.index') }}" class="inline-flex items-center gap-1.5 bg-white border border-slate-200 hover:border-green-600 text-green-700 px-4 py-2 rounded-full font-semibold text-sm shadow-sm transition">
                {{ __('View All Activities') }} &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($activities as $activity)
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-slate-200/80 transition duration-300 flex flex-col">
                    <div class="relative overflow-hidden h-52">
                        @if($activity->featured_image)
                            <img src="{{ asset('storage/' . $activity->featured_image) }}" alt="{{ SiteTranslator::db($activity->title) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-green-100 to-blue-100 flex items-center justify-center text-green-700 font-semibold">{{ __('Activity Image') }}</div>
                        @endif
                        @if($activity->activity_date)
                            <span class="absolute top-3 left-3 bg-white/95 backdrop-blur text-slate-800 text-xs font-bold px-3 py-1 rounded-full shadow">
                                {{ SiteTranslator::date($activity->activity_date) }}
                            </span>
                        @endif
                    </div>
                    <div class="p-6 flex-grow flex flex-col">
                        @if($activity->location)
                            <div class="text-xs text-green-700 font-semibold mb-1.5">📍 <span{!! SiteTranslator::autoAttr($activity->location) !!}>{{ SiteTranslator::db($activity->location) }}</span></div>
                        @endif
                        <h3 class="font-bold text-lg text-slate-900 mb-2 group-hover:text-green-700 transition"{!! SiteTranslator::autoAttr($activity->title) !!}>{{ SiteTranslator::db($activity->title) }}</h3>
                        <p class="text-sm text-slate-600 line-clamp-3 mb-5 flex-grow leading-relaxed"{!! SiteTranslator::autoAttr($activity->short_description) !!}>{{ SiteTranslator::db($activity->short_description) }}</p>
                        <a href="{{ route('activities.show', $activity->slug) }}" class="inline-flex justify-center items-center gap-2 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                            {{ __('View Details') }} <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-slate-50 rounded-2xl p-10 text-center text-slate-500 border border-dashed border-slate-300">
                    {{ __('Activities added from the Admin Panel will appear here.') }}
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- E. BECOME A MEMBER + DONATION SECTION -->
<section class="py-16 bg-slate-50 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="relative bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-900 text-white rounded-3xl p-8 sm:p-10 shadow-xl overflow-hidden flex flex-col justify-between">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-xl"></div>
            <div class="relative">
                <span class="inline-block bg-white/15 text-blue-100 text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full">{{ __('Membership') }}</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold mt-3 mb-3"{!! SiteTranslator::autoAttr($sections['member_cta_heading'] ?? '') !!}>{{ SiteTranslator::db($sections['member_cta_heading'] ?? 'Become a Member') }}</h2>
                <p class="text-blue-100 text-sm sm:text-base leading-relaxed mb-7"{!! SiteTranslator::autoAttr($sections['member_cta_text'] ?? '') !!}>{{ SiteTranslator::db($sections['member_cta_text'] ?? '') }}</p>
            </div>
            <div class="relative">
                <a href="{{ route('member.register') }}" class="inline-block bg-white text-blue-800 hover:bg-blue-50 px-7 py-3 rounded-full font-bold text-sm shadow-lg transition transform hover:-translate-y-0.5">
                    {{ __('Register Now') }} &rarr;
                </a>
            </div>
        </div>

        <div class="relative bg-gradient-to-br from-orange-500 via-orange-600 to-amber-600 text-white rounded-3xl p-8 sm:p-10 shadow-xl overflow-hidden flex flex-col justify-between">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-xl"></div>
            <div class="relative">
                <span class="inline-block bg-white/15 text-orange-50 text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full">{{ __('Support Us') }}</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold mt-3 mb-3"{!! SiteTranslator::autoAttr($sections['donation_cta_heading'] ?? '') !!}>{{ SiteTranslator::db($sections['donation_cta_heading'] ?? 'Support Our Mission') }}</h2>
                <p class="text-orange-50 text-sm sm:text-base leading-relaxed mb-7"{!! SiteTranslator::autoAttr($sections['donation_cta_text'] ?? '') !!}>{{ SiteTranslator::db($sections['donation_cta_text'] ?? '') }}</p>
            </div>
            <div class="relative">
                <a href="{{ route('donation') }}" class="inline-block bg-white text-orange-600 hover:bg-orange-50 px-7 py-3 rounded-full font-bold text-sm shadow-lg transition transform hover:-translate-y-0.5">
                    {{ __('Donate Now') }} &rarr;
                </a>
            </div>
        </div>
    </div>
</section>

<!-- F. CONTACT SECTION -->
<section class="py-14 bg-gradient-to-r from-green-50 via-white to-blue-50 border-t border-green-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-1.5">
            <span class="text-xs font-bold uppercase tracking-wider text-green-700">{{ __('Connect With Us') }}</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ __('Get in Touch With Us') }}</h2>
            <p class="text-sm text-slate-600"{!! SiteTranslator::autoAttr($settings->address ?? '') !!}>{{ $orgAddress }}</p>
            @php
                $homePhone = trim($settings->phone ?? '') ?: '8296067322';
                $homeEmail = trim($settings->email ?? '') ?: 'contact@pbakosks.org';
            @endphp
            <div class="flex flex-wrap gap-5 pt-2 text-sm font-medium text-slate-800">
                <a href="tel:{{ $homePhone }}" class="inline-flex items-center gap-1.5 hover:text-green-700 hover:underline transition">📞 {{ $homePhone }}</a>
                <a href="mailto:{{ $homeEmail }}" class="inline-flex items-center gap-1.5 text-blue-700 hover:text-blue-900 hover:underline transition">✉️ {{ $homeEmail }}</a>
            </div>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="https://wa.me/{{ preg_replace('/\D/', '', $settings->whatsapp_number ?? '918296067322') }}" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-full font-semibold text-sm shadow-md transition">
                {{ __('WhatsApp Contact') }}
            </a>
            <a href="{{ route('contact') }}" class="bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-full font-semibold text-sm shadow-md transition">
                {{ __('Contact Form') }}
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.slide-dot');
        if (slides.length <= 1) return;

        let current = 0;
        const speed = {{ (int) $sliderSpeed }};

        function showSlide(index) {
            slides.forEach((s, i) => {
                if (i === index) {
                    s.classList.remove('opacity-0', 'z-0', 'scale-105');
                    s.classList.add('opacity-100', 'z-10', 'scale-100');
                } else {
                    s.classList.remove('opacity-100', 'z-10', 'scale-100');
                    s.classList.add('opacity-0', 'z-0', 'scale-105');
                }
            });
            dots.forEach((d, i) => {
                if (i === index) {
                    d.classList.add('bg-orange-500', 'w-7');
                    d.classList.remove('bg-white/60');
                } else {
                    d.classList.remove('bg-orange-500', 'w-7');
                    d.classList.add('bg-white/60');
                }
            });
            current = index;
        }

        let timer = setInterval(() => showSlide((current + 1) % slides.length), speed);

        function resetTimer() {
            clearInterval(timer);
            timer = setInterval(() => showSlide((current + 1) % slides.length), speed);
        }

        document.getElementById('next-slide')?.addEventListener('click', () => {
            showSlide((current + 1) % slides.length);
            resetTimer();
        });
        document.getElementById('prev-slide')?.addEventListener('click', () => {
            showSlide((current - 1 + slides.length) % slides.length);
            resetTimer();
        });
        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                showSlide(parseInt(dot.dataset.dot));
                resetTimer();
            });
        });
    })();
</script>
@endpush
