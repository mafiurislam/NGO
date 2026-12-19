@extends('admin.layout')
@section('title', ucfirst($slug) . ' Page Sections')

@section('content')
<div class="max-w-4xl">
    <!-- Page Tabs -->
    <div class="flex flex-wrap gap-2 mb-6">
        <a href="{{ route('admin.pages', 'home') }}" class="px-4 py-2 rounded-lg text-sm font-semibold {{ $slug === 'home' ? 'bg-green-600 text-white shadow' : 'bg-white border text-slate-700 hover:bg-slate-50' }}">🏠 Home Page</a>
        <a href="{{ route('admin.pages', 'about') }}" class="px-4 py-2 rounded-lg text-sm font-semibold {{ $slug === 'about' ? 'bg-green-600 text-white shadow' : 'bg-white border text-slate-700 hover:bg-slate-50' }}">ℹ️ About Us Page</a>
        <a href="{{ route('admin.pages', 'contact') }}" class="px-4 py-2 rounded-lg text-sm font-semibold {{ $slug === 'contact' ? 'bg-green-600 text-white shadow' : 'bg-white border text-slate-700 hover:bg-slate-50' }}">📞 Contact Us Page</a>
    </div>

    @if($slug === 'home')
        <form action="{{ route('admin.pages.update', 'home') }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
            @csrf
            <div class="flex justify-between items-center border-b pb-3">
                <h2 class="font-bold text-lg text-slate-900">Home Page Sections</h2>
                <a href="{{ route('admin.banners') }}" class="text-xs text-blue-700 hover:underline font-semibold">Manage Hero Slider Images &rarr;</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">About Section Heading</label>
                    <input type="text" name="sections[about_heading]" value="{{ $page->sections['about_heading'] ?? 'About Our Organization' }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">SEO Meta Title</label>
                    <input type="text" name="meta_title" value="{{ $page->meta_title }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">About Summary</label>
                    <textarea name="sections[about_summary]" rows="3" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $page->sections['about_summary'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Member CTA Heading</label>
                    <input type="text" name="sections[member_cta_heading]" value="{{ $page->sections['member_cta_heading'] ?? 'Become a Member' }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Donation CTA Heading</label>
                    <input type="text" name="sections[donation_cta_heading]" value="{{ $page->sections['donation_cta_heading'] ?? 'Support Our Mission' }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Member CTA Description</label>
                    <textarea name="sections[member_cta_text]" rows="3" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $page->sections['member_cta_text'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Donation CTA Description</label>
                    <textarea name="sections[donation_cta_text]" rows="3" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $page->sections['donation_cta_text'] ?? '' }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">SEO Meta Description</label>
                    <textarea name="meta_description" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $page->meta_description }}</textarea>
                </div>
            </div>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2.5 rounded-lg text-sm">Save Home Page Sections</button>
        </form>
    @elseif($slug === 'about')
        <form action="{{ route('admin.pages.update', 'about') }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
            @csrf
            <h2 class="font-bold text-lg text-slate-900 border-b pb-3">About Us Page Sections</h2>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Organization Introduction</label>
                <textarea name="sections[introduction]" rows="3" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $page->sections['introduction'] ?? '' }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Vision</label>
                    <textarea name="sections[vision]" rows="3" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $page->sections['vision'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Mission</label>
                    <textarea name="sections[mission]" rows="3" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $page->sections['mission'] ?? '' }}</textarea>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">History of the Organization</label>
                <textarea name="sections[history]" rows="3" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $page->sections['history'] ?? '' }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Organization Objectives</label>
                <textarea name="sections[objectives]" rows="4" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $page->sections['objectives'] ?? '' }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Working Areas</label>
                <textarea name="sections[working_areas]" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $page->sections['working_areas'] ?? '' }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">SEO Meta Title</label>
                    <input type="text" name="meta_title" value="{{ $page->meta_title }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">SEO Meta Description</label>
                    <input type="text" name="meta_description" value="{{ $page->meta_description }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
            </div>
            <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-6 py-2.5 rounded-lg text-sm">Save About Us Page Sections</button>
        </form>
    @elseif($slug === 'contact')
        <form action="{{ route('admin.pages.update', 'contact') }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
            @csrf
            <h2 class="font-bold text-lg text-slate-900 border-b pb-3">Contact Us Page Sections</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Page Heading</label>
                    <input type="text" name="sections[heading]" value="{{ $page->sections['heading'] ?? 'Contact Us' }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Form Section Heading</label>
                    <input type="text" name="sections[form_heading]" value="{{ $page->sections['form_heading'] ?? 'Send Us a Message' }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Page Subtitle / Intro Text</label>
                    <input type="text" name="sections[subtitle]" value="{{ $page->sections['subtitle'] ?? 'Reach out to us for enquiries, membership support, or assistance.' }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Phone Number</label>
                    <input type="text" name="contact_settings[phone]" value="{{ $settings->phone }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">WhatsApp Number (with country code)</label>
                    <input type="text" name="contact_settings[whatsapp_number]" value="{{ $settings->whatsapp_number }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Official Email</label>
                    <input type="email" name="contact_settings[email]" value="{{ $settings->email }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Office Hours (Optional)</label>
                    <input type="text" name="sections[office_hours]" value="{{ $page->sections['office_hours'] ?? 'Mon - Sat, 10:00 AM - 5:00 PM' }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Office Address</label>
                    <textarea name="contact_settings[address]" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $settings->address }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Google Maps Embed HTML</label>
                    <textarea name="contact_settings[google_maps_embed]" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm">{{ $settings->google_maps_embed }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">SEO Meta Title</label>
                    <input type="text" name="meta_title" value="{{ $page->meta_title }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">SEO Meta Description</label>
                    <input type="text" name="meta_description" value="{{ $page->meta_description }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
            </div>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2.5 rounded-lg text-sm">Save Contact Us Page Sections</button>
        </form>
    @endif
</div>
@endsection
