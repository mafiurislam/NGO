@extends('layouts.app')
@php
    use App\Support\SiteTranslator;
    $orgName = SiteTranslator::db($settings->org_name ?? 'Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti');
    $isBn = SiteTranslator::isBengali();
@endphp

@section('title', __($title) . ' | ' . $orgName)

@section('content')
<section class="py-12 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-slate-900 mb-6">{{ __($title) }}</h1>
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 text-slate-700 text-sm sm:text-base leading-relaxed space-y-4">
        @if($type === 'privacy')
            @if($isBn)
                <p><strong>{{ $orgName }}</strong> সকল দর্শক, সদস্য এবং দাতাদের গোপনীয়তাকে সম্মান করে।</p>
                <p>সদস্য নিবন্ধন, অনুদান বা যোগাযোগ ফর্মের মাধ্যমে জমা দেওয়া ব্যক্তিগত তথ্য কেবলমাত্র সাংগঠনিক প্রশাসন, সদস্য যাচাইকরণ এবং যোগাযোগের উদ্দেশ্যে আমাদের ডেটাবেসে সুরক্ষিতভাবে সংরক্ষণ করা হয়। আমরা সদস্যদের ব্যক্তিগত তথ্য প্রকাশ্যে প্রদর্শন করি না।</p>
            @else
                <p><strong>{{ $orgName }}</strong> respects the privacy of all visitors, members, and donors.</p>
                <p>Personal information submitted through the Member Registration, Donation, or Contact forms is stored securely in our database solely for organizational administration, member verification, and communication. We do not publicly expose members' personal information.</p>
            @endif
        @else
            @if($isBn)
                <p><strong>{{ $orgName }}</strong>-এর দাপ্তরিক ওয়েবসাইট ব্যবহার করার মাধ্যমে আপনি এই প্ল্যাটফর্মটি আইনসম্মত এবং সম্মানজনকভাবে ব্যবহার করতে সম্মত হচ্ছেন।</p>
                <p>সদস্য নিবন্ধন সংগঠনের প্রশাসনের যাচাইকরণ ও অনুমোদনের সাপেক্ষে সম্পন্ন হয়। অনুদান অনুমোদিত পেমেন্ট মাধ্যমের মাধ্যমে নিরাপদে প্রক্রিয়া করা হয়।</p>
            @else
                <p>By accessing and using the official website of <strong>{{ $orgName }}</strong>, you agree to use this platform lawfully and respectfully.</p>
                <p>Member registrations are subject to verification and approval by the organization's administration. Donations are processed securely through authorized payment gateways.</p>
            @endif
        @endif
    </div>
</section>
@endsection
