<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') | NGO Admin</title>
    @include('partials.favicon')
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-lime-50/40 text-slate-800 flex min-h-screen">

    <!-- Left Sidebar Menu -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-200 flex flex-col transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-300">
        <div class="p-5 border-b border-slate-800 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-white text-base">NGO Admin Panel</h2>
                <p class="text-[11px] text-green-400">Website Control Center</p>
            </div>
            <button onclick="document.getElementById('admin-sidebar').classList.add('-translate-x-full')" class="lg:hidden text-slate-400 hover:text-white">✕</button>
        </div>

        <nav class="flex-grow p-3 space-y-1 text-sm overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-green-600 text-white font-semibold' : 'hover:bg-slate-800' }}">📊 Dashboard Overview</a>
            <a href="{{ route('admin.settings') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.settings') ? 'bg-green-600 text-white font-semibold' : 'hover:bg-slate-800' }}">⚙️ Website Settings & Logo</a>
            <a href="{{ route('admin.banners') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.banners') ? 'bg-green-600 text-white font-semibold' : 'hover:bg-slate-800' }}">🖼️ Hero Slider Banners</a>

            <div class="pt-3 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">Page Sections</div>
            <a href="{{ route('admin.pages', 'home') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.pages') && request()->route('slug') === 'home' ? 'bg-green-600 text-white font-semibold' : 'hover:bg-slate-800' }}">🏠 Home Page</a>
            <a href="{{ route('admin.pages', 'about') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.pages') && request()->route('slug') === 'about' ? 'bg-green-600 text-white font-semibold' : 'hover:bg-slate-800' }}">ℹ️ About Us Page</a>
            <a href="{{ route('admin.pages', 'contact') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.pages') && request()->route('slug') === 'contact' ? 'bg-green-600 text-white font-semibold' : 'hover:bg-slate-800' }}">📞 Contact Us Page</a>

            <div class="pt-3 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">Content & Modules</div>
            <a href="{{ route('admin.activities') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.activities') ? 'bg-green-600 text-white font-semibold' : 'hover:bg-slate-800' }}">🎯 Activities</a>
            <a href="{{ route('admin.gallery') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.gallery') ? 'bg-green-600 text-white font-semibold' : 'hover:bg-slate-800' }}">📸 Photo Gallery</a>
            <a href="{{ route('admin.news-notices') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.news-notices') ? 'bg-green-600 text-white font-semibold' : 'hover:bg-slate-800' }}">📢 News & Notices</a>
            <a href="{{ route('admin.documents') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.documents') ? 'bg-green-600 text-white font-semibold' : 'hover:bg-slate-800' }}">📁 Documents (PDF)</a>
            <a href="{{ route('admin.members') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.members') ? 'bg-green-600 text-white font-semibold' : 'hover:bg-slate-800' }}">👥 Member Registrations</a>
            <a href="{{ route('admin.donations') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.donations') ? 'bg-green-600 text-white font-semibold' : 'hover:bg-slate-800' }}">💳 Donations</a>
            <a href="{{ route('admin.messages') }}" class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.messages') ? 'bg-green-600 text-white font-semibold' : 'hover:bg-slate-800' }}">✉️ Contact Messages</a>
            <a href="{{ route('admin.backup') }}" class="block px-3 py-2.5 rounded-lg hover:bg-slate-800 text-blue-300">💾 Backup Database</a>
        </nav>

        <div class="p-3 border-t border-slate-800 space-y-2">
            <a href="{{ route('home') }}" target="_blank" class="block text-center text-xs bg-slate-800 hover:bg-slate-700 py-2 rounded-lg">View Live Website &rarr;</a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-xs bg-red-600/80 hover:bg-red-600 text-white py-2 rounded-lg font-semibold">Logout</button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-4 sm:px-6 py-3 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <button onclick="document.getElementById('admin-sidebar').classList.toggle('-translate-x-full')" class="lg:hidden p-2 rounded-lg bg-slate-100 text-slate-700">☰</button>
                <h1 class="font-bold text-slate-900 text-lg">@yield('title', 'Dashboard')</h1>
            </div>
            <span class="text-xs text-slate-500">Logged in as <strong>{{ Auth::guard('admin')->user()->username ?? 'Admin' }}</strong></span>
        </header>

        <main class="p-4 sm:p-6 flex-grow">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-5 text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-5 text-sm">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-5 text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
