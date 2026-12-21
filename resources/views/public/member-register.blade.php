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
        <div class="bg-blue-50 border border-blue-200 text-blue-900 rounded-xl p-4 mb-6 text-xs sm:text-sm">
            All fields marked with <span class="text-red-600 font-bold">*</span> are mandatory, including <strong>Member Photo</strong> and <strong>Aadhaar Card</strong> upload.
        </div>

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6 text-sm">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6 text-sm">
                <p class="font-bold mb-1">Please fix the following errors:</p>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="client-validation-error" class="hidden bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6 text-sm"></div>

        <form id="member-register-form" action="{{ route('member.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            @csrf
            <div class="sm:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-1">1. Full Name <span class="text-red-600">*</span></label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required placeholder="Enter full name" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-1">2. Address <span class="text-red-600">*</span></label>
                <textarea name="address" rows="2" required placeholder="Enter complete residential address" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">{{ old('address') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">3. Date of Birth (DOB) <span class="text-red-600">*</span></label>
                <input type="date" name="dob" value="{{ old('dob') }}" max="{{ date('Y-m-d', strtotime('-1 day')) }}" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">4. Project Name <span class="text-red-600">*</span></label>
                <input type="text" name="project_name" value="{{ old('project_name') }}" required placeholder="Enter ICDS project name" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">5. District <span class="text-red-600">*</span></label>
                <input type="text" name="district" value="{{ old('district') }}" required placeholder="Enter district" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">6. Phone Number <span class="text-red-600">*</span></label>
                <input type="tel" name="phone" value="{{ old('phone') }}" pattern="[6-9][0-9]{9}" maxlength="10" placeholder="10-digit mobile number" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">7. Educational Qualification <span class="text-red-600">*</span></label>
                <input type="text" name="educational_qualification" value="{{ old('educational_qualification') }}" required placeholder="e.g. Madhyamik / HS / Graduate" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">8. Education <span class="text-red-600">*</span></label>
                <input type="text" name="education" value="{{ old('education') }}" required placeholder="Enter education details" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">9. Caste <span class="text-red-600">*</span></label>
                <select name="caste" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
                    <option value="">Select Caste</option>
                    @foreach(['General', 'SC', 'ST', 'OBC-A', 'OBC-B', 'Other'] as $c)
                        <option value="{{ $c }}" {{ old('caste') === $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">10. Worker Category <span class="text-red-600">*</span></label>
                <select name="worker_category" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
                    <option value="">Select Category</option>
                    <option value="AWW" {{ old('worker_category') === 'AWW' ? 'selected' : '' }}>AWW (Anganwadi Worker)</option>
                    <option value="AWH" {{ old('worker_category') === 'AWH' ? 'selected' : '' }}>AWH (Anganwadi Helper)</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">11. State <span class="text-red-600">*</span></label>
                <input type="text" name="state" value="{{ old('state', 'West Bengal') }}" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">12. Email Address <span class="text-red-600">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="example@email.com" class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <!-- 13. Member Photo Upload (Mandatory) -->
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1">13. Member Photo <span class="text-red-600">*</span></label>
                <p class="text-xs text-slate-500 mb-2">Upload passport-size / clear photo (JPG, PNG, WEBP — max 5 MB).</p>
                <input id="member_photo" type="file" name="member_photo" accept="image/jpeg,image/png,image/jpg,image/webp" required class="w-full bg-white text-xs border border-slate-300 rounded-lg p-2 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-green-600 file:text-white hover:file:bg-green-700 cursor-pointer">
                <div id="photo-preview-wrap" class="hidden mt-3 flex items-center gap-3">
                    <img id="photo-preview" src="" alt="Photo Preview" class="h-16 w-16 object-cover rounded-lg border border-slate-300 shadow-sm">
                    <span id="photo-file-name" class="text-xs text-green-700 font-medium truncate"></span>
                </div>
            </div>

            <!-- 14. Aadhaar Card Upload (Mandatory) -->
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1">14. Aadhaar Card Upload <span class="text-red-600">*</span></label>
                <p class="text-xs text-slate-500 mb-2">Upload clear copy of Aadhaar Card (JPG, PNG, WEBP, or PDF — max 5 MB).</p>
                <input id="aadhaar_card" type="file" name="aadhaar_card" accept="image/jpeg,image/png,image/jpg,image/webp,application/pdf" required class="w-full bg-white text-xs border border-slate-300 rounded-lg p-2 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-700 file:text-white hover:file:bg-blue-800 cursor-pointer">
                <div id="aadhaar-preview-wrap" class="hidden mt-3 flex items-center gap-3">
                    <img id="aadhaar-preview-img" src="" alt="Aadhaar Preview" class="hidden h-16 w-24 object-cover rounded-lg border border-slate-300 shadow-sm">
                    <span id="aadhaar-preview-pdf" class="hidden px-2.5 py-1.5 bg-red-100 text-red-700 rounded-lg text-xs font-bold">PDF Selected</span>
                    <span id="aadhaar-file-name" class="text-xs text-blue-700 font-medium truncate"></span>
                </div>
            </div>

            <div class="sm:col-span-2 pt-3">
                <button type="submit" id="member-submit-btn" class="w-full bg-gradient-to-r from-green-600 to-blue-700 hover:from-green-700 hover:to-blue-800 text-white font-bold py-3.5 rounded-xl shadow-md transition">
                    Submit Registration
                </button>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const maxBytes = 5 * 1024 * 1024;
        const photoInput = document.getElementById('member_photo');
        const aadhaarInput = document.getElementById('aadhaar_card');
        const form = document.getElementById('member-register-form');
        const errBox = document.getElementById('client-validation-error');

        function showError(msg) {
            errBox.textContent = msg;
            errBox.classList.remove('hidden');
            errBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        photoInput?.addEventListener('change', function () {
            const file = this.files[0];
            const wrap = document.getElementById('photo-preview-wrap');
            const img = document.getElementById('photo-preview');
            const nameEl = document.getElementById('photo-file-name');
            if (!file) {
                wrap.classList.add('hidden');
                return;
            }
            if (file.size > maxBytes) {
                showError('Member Photo must be 5 MB or smaller.');
                this.value = '';
                wrap.classList.add('hidden');
                return;
            }
            errBox.classList.add('hidden');
            nameEl.textContent = file.name;
            img.src = URL.createObjectURL(file);
            wrap.classList.remove('hidden');
        });

        aadhaarInput?.addEventListener('change', function () {
            const file = this.files[0];
            const wrap = document.getElementById('aadhaar-preview-wrap');
            const img = document.getElementById('aadhaar-preview-img');
            const pdfBadge = document.getElementById('aadhaar-preview-pdf');
            const nameEl = document.getElementById('aadhaar-file-name');
            if (!file) {
                wrap.classList.add('hidden');
                return;
            }
            if (file.size > maxBytes) {
                showError('Aadhaar Card file must be 5 MB or smaller.');
                this.value = '';
                wrap.classList.add('hidden');
                return;
            }
            errBox.classList.add('hidden');
            nameEl.textContent = file.name;
            if (file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf')) {
                img.classList.add('hidden');
                pdfBadge.classList.remove('hidden');
            } else {
                pdfBadge.classList.add('hidden');
                img.src = URL.createObjectURL(file);
                img.classList.remove('hidden');
            }
            wrap.classList.remove('hidden');
        });

        form?.addEventListener('submit', function (e) {
            errBox.classList.add('hidden');
            const requiredInputs = form.querySelectorAll('[required]');
            for (const el of requiredInputs) {
                if (el.type === 'file') {
                    if (!el.files || el.files.length === 0) {
                        e.preventDefault();
                        showError('Please upload both Member Photo and Aadhaar Card before submitting.');
                        el.focus();
                        return;
                    }
                    if (el.files[0].size > maxBytes) {
                        e.preventDefault();
                        showError('Uploaded files must each be 5 MB or smaller.');
                        el.focus();
                        return;
                    }
                } else if (!el.value || !el.value.trim()) {
                    e.preventDefault();
                    showError('Please fill in all mandatory (*) fields before submitting.');
                    el.focus();
                    return;
                }
            }
        });
    })();
</script>
@endpush
