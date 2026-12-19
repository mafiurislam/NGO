@extends('layouts.app')

@section('title', 'Member Registration | ' . ($settings->org_name ?? ''))

@section('content')
<section class="bg-gradient-to-r from-green-800 to-blue-800 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold">Online Member Registration</h1>
        <p class="text-green-100 mt-2 text-sm sm:text-base">Register as an AWW or AWH member of {{ $settings->org_name ?? '' }}.</p>
    </div>
</section>

<section class="py-12 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('member.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            @csrf
            <div class="sm:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-1">1. Full Name *</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-1">2. Address *</label>
                <textarea name="address" rows="2" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">{{ old('address') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">3. Date of Birth (DOB) *</label>
                <input type="date" name="dob" value="{{ old('dob') }}" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">4. Project Name *</label>
                <input type="text" name="project_name" value="{{ old('project_name') }}" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">5. District *</label>
                <input type="text" name="district" value="{{ old('district') }}" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">6. Phone Number *</label>
                <input type="tel" name="phone" value="{{ old('phone') }}" pattern="[6-9][0-9]{9}" maxlength="10" placeholder="10-digit mobile number" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">7. Educational Qualification *</label>
                <input type="text" name="educational_qualification" value="{{ old('educational_qualification') }}" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">8. Education *</label>
                <input type="text" name="education" value="{{ old('education') }}" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">9. Caste *</label>
                <select name="caste" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
                    <option value="">Select Caste</option>
                    @foreach(['General', 'SC', 'ST', 'OBC-A', 'OBC-B', 'Other'] as $c)
                        <option value="{{ $c }}" {{ old('caste') === $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">10. Worker Category *</label>
                <select name="worker_category" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
                    <option value="">Select Category</option>
                    <option value="AWW" {{ old('worker_category') === 'AWW' ? 'selected' : '' }}>AWW (Anganwadi Worker)</option>
                    <option value="AWH" {{ old('worker_category') === 'AWH' ? 'selected' : '' }}>AWH (Anganwadi Helper)</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">11. State *</label>
                <input type="text" name="state" value="{{ old('state', 'West Bengal') }}" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">12. Email Address *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div class="sm:col-span-2 pt-3">
                <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-blue-700 hover:from-green-700 hover:to-blue-800 text-white font-bold py-3 rounded-xl shadow-md transition">
                    Submit Registration
                </button>
            </div>
        </form>
    </div>
</section>
@endsection
