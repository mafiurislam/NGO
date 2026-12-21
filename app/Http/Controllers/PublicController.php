<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Banner;
use App\Models\Document;
use App\Models\Gallery;
use App\Models\NewsNotice;
use App\Models\Page;
use App\Models\SocialLink;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class PublicController extends Controller
{
    public function __construct()
    {
        try {
            $settings = WebsiteSetting::first();
            $socialLinks = SocialLink::where('is_active', true)->get();
        } catch (\Throwable) {
            $settings = null;
            $socialLinks = collect();
        }
        View::share('settings', $settings);
        View::share('socialLinks', $socialLinks);
    }

    public function home()
    {
        $banners = Banner::where('is_active', true)->orderBy('sort_order')->get();
        $page = Page::where('slug', 'home')->first();
        $activities = Activity::where('is_published', true)->latest('activity_date')->take(6)->get();
        $galleries = Gallery::where('is_published', true)->where('media_type', 'photo')->latest()->take(8)->get();
        $newsNotices = NewsNotice::where('is_published', true)->latest('publication_date')->take(5)->get();
        $documents = Document::where('is_published', true)->latest('publication_date')->take(4)->get();

        return view('public.home', compact('banners', 'page', 'activities', 'galleries', 'newsNotices', 'documents'));
    }

    public function about()
    {
        $page = Page::where('slug', 'about')->first();
        return view('public.about', compact('page'));
    }

    public function activities()
    {
        $activities = Activity::where('is_published', true)->latest('activity_date')->paginate(9);
        return view('public.activities.index', compact('activities'));
    }

    public function activityDetail($slug)
    {
        $activity = Activity::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $related = Activity::where('is_published', true)->where('id', '!=', $activity->id)->latest()->take(3)->get();
        return view('public.activities.show', compact('activity', 'related'));
    }

    public function gallery(Request $request)
    {
        $categories = ['Organization Events', 'Social Activities', 'Meetings', 'Community Activities', 'Other Events'];
        $query = Gallery::where('is_published', true)->where('media_type', 'photo');
        if ($request->filled('category') && $request->category !== 'All') {
            $query->where('category', $request->category);
        }
        $items = $query->latest()->paginate(16);
        return view('public.gallery', compact('items', 'categories'));
    }

    public function newsNotices(Request $request)
    {
        $query = NewsNotice::where('is_published', true);
        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")->orWhere('content', 'like', "%{$q}%");
            });
        }
        $items = $query->latest('publication_date')->paginate(10);
        return view('public.news-notices', compact('items'));
    }

    public function documents(Request $request)
    {
        $query = Document::where('is_published', true);
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%");
            });
        }
        $documents = $query->latest('publication_date')->paginate(12);
        return view('public.documents', compact('documents'));
    }

    public function privacyPolicy()
    {
        return view('public.legal', ['title' => 'Privacy Policy', 'type' => 'privacy']);
    }

    public function termsConditions()
    {
        return view('public.legal', ['title' => 'Terms & Conditions', 'type' => 'terms']);
    }

    public function sitemap()
    {
        $activities = Activity::where('is_published', true)->get();
        return response()->view('public.sitemap', compact('activities'))->header('Content-Type', 'text/xml');
    }

    public function robots()
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin/\nSitemap: " . url('/sitemap.xml') . "\n";
        return response($content, 200)->header('Content-Type', 'text/plain');
    }
}
