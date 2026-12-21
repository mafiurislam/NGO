<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal Login | Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti</title>
    @include('partials.favicon')
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-green-900 via-slate-900 to-blue-900 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">
        <div class="text-center mb-6">
            <div class="w-14 h-14 bg-gradient-to-br from-green-600 to-blue-700 text-white rounded-full flex items-center justify-center font-bold text-xl mx-auto mb-3 shadow">PB</div>
            <h1 class="text-2xl font-bold text-slate-900">Admin Portal Login</h1>
            <p class="text-xs text-slate-500 mt-1">Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti</p>
        </div>

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg p-3 mb-4">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-lg p-3 mb-4">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg p-3 mb-4">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Username or Email</label>
                <input type="text" name="username" value="{{ old('username') }}" required autofocus class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-600 outline-none" placeholder="admin12345">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-600 outline-none" placeholder="••••••••">
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-blue-700 hover:from-green-700 hover:to-blue-800 text-white font-bold py-2.5 rounded-lg shadow transition">
                Sign In to Dashboard
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="text-xs text-slate-500 hover:text-slate-800">&larr; Back to Public Website</a>
        </div>
    </div>
</body>
</html>
