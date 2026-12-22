<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\SocialLink;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class ContactController extends Controller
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

    public function index()
    {
        $page = Page::where('slug', 'contact')->first();
        return view('public.contact', compact('page'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|regex:/^[6-9]\d{9}$/',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:3000',
        ], [
            'mobile.regex' => __('Please enter a valid 10-digit mobile number.'),
        ]);

        ContactMessage::create($validated);

        return back()->with('success', __('Thank you for contacting us! Your message has been received and saved.'));
    }
}
