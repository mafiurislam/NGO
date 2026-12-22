<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\SocialLink;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    public function __construct()
    {
        try {
            View::share('settings', WebsiteSetting::first());
            View::share('socialLinks', SocialLink::where('is_active', true)->get());
        } catch (\Throwable) {
            View::share('settings', null);
            View::share('socialLinks', collect());
        }
    }

    public function create()
    {
        return view('public.member-register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'address' => 'required|string|max:1000',
            'dob' => 'required|date|before:today',
            'project_name' => 'required|string|max:255',
            'district' => 'required|string|max:100',
            'phone' => 'required|regex:/^[6-9]\d{9}$/',
            'educational_qualification' => 'required|string|max:255',
            'education' => 'required|string|max:255',
            'caste' => 'required|string|max:100',
            'worker_category' => 'required|in:AWW,AWH',
            'state' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'member_photo' => 'required|file|image|mimes:jpeg,png,jpg,webp|max:5120',
            'aadhaar_card' => 'required|file|mimes:jpeg,png,jpg,webp,pdf|max:5120',
        ], [
            'phone.regex' => __('Please enter a valid 10-digit Indian mobile number.'),
            'member_photo.required' => __('Member photo upload is mandatory.'),
            'member_photo.image' => __('Member photo must be a valid image (JPG, PNG, or WEBP).'),
            'member_photo.max' => __('Member photo must not exceed 5 MB.'),
            'aadhaar_card.required' => __('Aadhaar card upload is mandatory.'),
            'aadhaar_card.mimes' => __('Aadhaar card must be a JPG, PNG, WEBP image or PDF file.'),
            'aadhaar_card.max' => __('Aadhaar card file must not exceed 5 MB.'),
        ]);

        $photoPath = $request->file('member_photo')->store('members/photos', 'public');
        $aadhaarPath = $request->file('aadhaar_card')->store('members/aadhaar', 'public');

        unset($validated['member_photo'], $validated['aadhaar_card']);

        $uid = 'PBAK-' . date('Y') . '-' . strtoupper(Str::random(6));
        while (Member::where('member_uid', $uid)->exists()) {
            $uid = 'PBAK-' . date('Y') . '-' . strtoupper(Str::random(6));
        }

        $member = Member::create(array_merge($validated, [
            'member_uid' => $uid,
            'photo_path' => $photoPath,
            'aadhaar_path' => $aadhaarPath,
            'status' => 'pending',
            'registered_at' => now(),
        ]));

        return redirect()->route('member.confirmation', $member->member_uid);
    }

    public function confirmation($uid)
    {
        $member = Member::where('member_uid', $uid)->firstOrFail();
        return view('public.member-confirmation', compact('member'));
    }
}
