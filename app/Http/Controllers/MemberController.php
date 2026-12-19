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
        View::share('settings', WebsiteSetting::first());
        View::share('socialLinks', SocialLink::where('is_active', true)->get());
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
        ], [
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number.',
        ]);

        $uid = 'PBAK-' . date('Y') . '-' . strtoupper(Str::random(6));
        while (Member::where('member_uid', $uid)->exists()) {
            $uid = 'PBAK-' . date('Y') . '-' . strtoupper(Str::random(6));
        }

        $member = Member::create(array_merge($validated, [
            'member_uid' => $uid,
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
