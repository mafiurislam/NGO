<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Banner;
use App\Models\ContactMessage;
use App\Models\Document;
use App\Models\Donation;
use App\Models\Gallery;
use App\Models\Member;
use App\Models\NewsNotice;
use App\Models\Page;
use App\Models\SocialLink;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_members' => Member::count(),
            'pending_members' => Member::where('status', 'pending')->count(),
            'approved_members' => Member::where('status', 'approved')->count(),
            'total_activities' => Activity::count(),
            'total_gallery' => Gallery::count(),
            'published_news' => NewsNotice::where('is_published', true)->count(),
            'total_documents' => Document::count(),
            'total_donations' => Donation::where('status', 'paid')->sum('amount'),
            'new_messages' => ContactMessage::where('is_read', false)->count(),
        ];

        $recentMembers = Member::latest()->take(5)->get();
        $recentMessages = ContactMessage::latest()->take(5)->get();
        $recentGallery = Gallery::whereNotNull('file_path')->latest()->take(12)->get();
        $recentActivities = Activity::latest()->take(6)->get();
        $banners = Banner::orderBy('sort_order')->get();
        $settings = WebsiteSetting::firstOrCreate([]);

        return view('admin.dashboard', compact('stats', 'recentMembers', 'recentMessages', 'recentGallery', 'recentActivities', 'banners', 'settings'));
    }

    // A. Website Settings
    public function settings()
    {
        $settings = WebsiteSetting::firstOrCreate([]);
        $socialLinks = SocialLink::all();
        return view('admin.settings', compact('settings', 'socialLinks'));
    }

    public function updateRegistrationNumber(Request $request)
    {
        $validated = $request->validate([
            'registration_number' => 'required|string|max:100',
        ]);

        $settings = WebsiteSetting::firstOrCreate([]);
        $settings->update([
            'registration_number' => trim($validated['registration_number']),
        ]);

        return back()->with('success', 'Registration number updated to ' . $settings->registration_number . '.');
    }

    public function updateSettings(Request $request)
    {
        $settings = WebsiteSetting::firstOrCreate([]);
        $data = $request->except(['_token', 'logo', 'donation_qr_image', 'social']);
        $data['payment_details_verified'] = $request->boolean('payment_details_verified');

        if ($request->hasFile('logo')) {
            if ($settings->logo_path) {
                Storage::disk('public')->delete($settings->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('donation_qr_image')) {
            if ($settings->donation_qr_image) {
                Storage::disk('public')->delete($settings->donation_qr_image);
            }
            $data['donation_qr_image'] = $request->file('donation_qr_image')->store('donations', 'public');
        }

        $settings->update($data);

        if ($request->has('social')) {
            foreach ($request->social as $id => $url) {
                SocialLink::where('id', $id)->update(['url' => $url]);
            }
        }

        return back()->with('success', 'Website settings updated successfully.');
    }

    public function deleteSettingImage(string $type)
    {
        $settings = WebsiteSetting::firstOrCreate([]);

        if ($type === 'logo' && $settings->logo_path) {
            Storage::disk('public')->delete($settings->logo_path);
            $settings->update(['logo_path' => null]);
            return back()->with('success', 'Organization logo removed.');
        }

        if ($type === 'qr' && $settings->donation_qr_image) {
            Storage::disk('public')->delete($settings->donation_qr_image);
            $settings->update(['donation_qr_image' => null]);
            return back()->with('success', 'Donation QR image removed.');
        }

        return back()->with('error', 'No image found to remove.');
    }

    // B. Hero Banners
    public function banners()
    {
        $banners = Banner::orderBy('sort_order')->get();
        return view('admin.banners', compact('banners'));
    }

    public function storeBanner(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|max:4096',
        ]);

        $path = $request->file('image')->store('banners', 'public');

        Banner::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image_path' => $path,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'sort_order' => $request->input('sort_order', 0),
            'is_active' => true,
        ]);

        return back()->with('success', 'Banner slide added.');
    }

    public function updateBanner(Request $request, Banner $banner)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|max:4096',
        ]);

        $data = [
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'sort_order' => $request->input('sort_order', $banner->sort_order ?? 0),
        ];

        if ($request->hasFile('image')) {
            if ($banner->image_path && !str_starts_with($banner->image_path, 'http')) {
                Storage::disk('public')->delete($banner->image_path);
            }
            $data['image_path'] = $request->file('image')->store('banners', 'public');
        }

        $banner->update($data);
        return back()->with('success', 'Banner slide updated successfully.');
    }

    public function deleteBanner(Banner $banner)
    {
        if (!str_starts_with($banner->image_path, 'http')) {
            Storage::disk('public')->delete($banner->image_path);
        }
        $banner->delete();
        return back()->with('success', 'Banner deleted.');
    }

    // C. Pages (Home, About Us, Contact Us - Page-by-page)
    public function pages($slug = 'home')
    {
        if (!in_array($slug, ['home', 'about', 'contact'])) {
            $slug = 'home';
        }

        $page = Page::firstOrCreate(
            ['slug' => $slug],
            [
                'title' => ucfirst($slug),
                'sections' => [],
            ]
        );
        $settings = WebsiteSetting::firstOrCreate([]);

        return view('admin.pages', compact('page', 'slug', 'settings'));
    }

    public function updatePage(Request $request, $slug)
    {
        $page = Page::firstOrCreate(['slug' => $slug], ['title' => ucfirst($slug)]);
        $page->update([
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'sections' => $request->input('sections', []),
        ]);

        if ($slug === 'contact' && $request->has('contact_settings')) {
            $settings = WebsiteSetting::firstOrCreate([]);
            $cs = $request->input('contact_settings', []);
            $settings->update([
                'address' => $cs['address'] ?? $settings->address,
                'phone' => $cs['phone'] ?? $settings->phone,
                'whatsapp_number' => $cs['whatsapp_number'] ?? $settings->whatsapp_number,
                'email' => $cs['email'] ?? $settings->email,
                'google_maps_embed' => $cs['google_maps_embed'] ?? $settings->google_maps_embed,
            ]);
        }

        return back()->with('success', ucfirst($slug) . ' page sections updated successfully.');
    }

    // D. Activities
    public function activities()
    {
        $activities = Activity::latest()->paginate(15);
        return view('admin.activities', compact('activities'));
    }

    public function storeActivity(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'featured_image' => 'nullable|image|max:4096',
            'related_document' => 'nullable|mimes:pdf|max:10240',
        ]);

        $data = $request->only(['title', 'short_description', 'description', 'activity_date', 'location']);
        $data['slug'] = Str::slug($request->title) . '-' . Str::random(4);
        $data['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('activities', 'public');
        }
        if ($request->hasFile('related_document')) {
            $data['related_document'] = $request->file('related_document')->store('documents', 'public');
        }

        Activity::create($data);
        return back()->with('success', 'Activity created.');
    }

    public function updateActivity(Request $request, Activity $activity)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'featured_image' => 'nullable|image|max:4096',
            'related_document' => 'nullable|mimes:pdf|max:10240',
        ]);

        $data = $request->only(['title', 'short_description', 'description', 'activity_date', 'location']);

        if ($request->hasFile('featured_image')) {
            if ($activity->featured_image) {
                Storage::disk('public')->delete($activity->featured_image);
            }
            $data['featured_image'] = $request->file('featured_image')->store('activities', 'public');
        }
        if ($request->hasFile('related_document')) {
            if ($activity->related_document) {
                Storage::disk('public')->delete($activity->related_document);
            }
            $data['related_document'] = $request->file('related_document')->store('documents', 'public');
        }

        $activity->update($data);
        return back()->with('success', 'Activity updated successfully.');
    }

    public function deleteActivity(Activity $activity)
    {
        if ($activity->featured_image) {
            Storage::disk('public')->delete($activity->featured_image);
        }
        if ($activity->related_document) {
            Storage::disk('public')->delete($activity->related_document);
        }
        $activity->delete();
        return back()->with('success', 'Activity deleted.');
    }

    // E. Photo Gallery Only
    public function gallery()
    {
        $items = Gallery::whereNotNull('file_path')->latest()->paginate(24);
        return view('admin.gallery', compact('items'));
    }

    public function storeGallery(Request $request)
    {
        $request->validate([
            'files' => 'required|array|min:1',
            'files.*' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);

        foreach ($request->file('files') as $file) {
            $path = $file->store('gallery', 'public');
            $rawName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $autoTitle = Str::headline($rawName) ?: 'Gallery Photo';

            Gallery::create([
                'title' => $request->input('title') ?: $autoTitle,
                'category' => $request->input('category') ?: 'Organization Events',
                'media_type' => 'photo',
                'file_path' => $path,
                'caption' => $request->input('caption'),
                'is_published' => true,
            ]);
        }

        return back()->with('success', 'Photo(s) uploaded to Photo Gallery successfully.');
    }

    public function updateGallery(Request $request, Gallery $gallery)
    {
        $request->validate([
            'file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'title' => 'nullable|string|max:255',
        ]);

        $data = [];
        if ($request->filled('title')) {
            $data['title'] = $request->title;
        }

        if ($request->hasFile('file')) {
            if ($gallery->file_path) {
                Storage::disk('public')->delete($gallery->file_path);
            }
            $data['file_path'] = $request->file('file')->store('gallery', 'public');
            if (empty($data['title']) && empty($gallery->title)) {
                $data['title'] = Str::headline(pathinfo($request->file('file')->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'Gallery Photo';
            }
        }

        if (!empty($data)) {
            $gallery->update($data);
        }

        return back()->with('success', 'Gallery photo updated successfully.');
    }

    public function deleteGallery(Gallery $gallery)
    {
        if ($gallery->file_path) {
            Storage::disk('public')->delete($gallery->file_path);
        }
        $gallery->delete();
        return back()->with('success', 'Gallery item deleted.');
    }

    // F. News & Notices
    public function newsNotices()
    {
        $items = NewsNotice::latest()->paginate(15);
        return view('admin.news-notices', compact('items'));
    }

    public function storeNewsNotice(Request $request)
    {
        $request->validate([
            'type' => 'required|in:news,notice,announcement,update',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        NewsNotice::create([
            'type' => $request->type,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(4),
            'content' => $request->content,
            'publication_date' => $request->input('publication_date', now()->toDateString()),
            'is_published' => true,
        ]);

        return back()->with('success', 'Published successfully.');
    }

    public function deleteNewsNotice(NewsNotice $newsNotice)
    {
        $newsNotice->delete();
        return back()->with('success', 'Deleted successfully.');
    }

    // Documents
    public function documents()
    {
        $documents = Document::latest()->paginate(15);
        return view('admin.documents', compact('documents'));
    }

    public function storeDocument(Request $request)
    {
        $request->validate([
            'files' => 'required_without:file|array|min:1',
            'files.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png,webp|max:10240',
            'file' => 'required_without:files|file|mimes:pdf,doc,docx,jpg,jpeg,png,webp|max:10240',
        ]);

        $uploadedFiles = $request->hasFile('files')
            ? $request->file('files')
            : [$request->file('file')];

        foreach ($uploadedFiles as $file) {
            $path = $file->store('documents', 'public');
            $rawName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $autoTitle = Str::headline($rawName) ?: 'Official Document';

            Document::create([
                'title' => $request->input('title') ?: $autoTitle,
                'description' => $request->input('description'),
                'category' => $request->input('category') ?: 'Official Document',
                'file_path' => $path,
                'publication_date' => $request->input('publication_date') ?: now()->toDateString(),
                'is_published' => true,
            ]);
        }

        return back()->with('success', 'Document(s) uploaded successfully.');
    }

    public function updateDocument(Request $request, Document $document)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,webp|max:10240',
        ]);

        $data = [];
        if ($request->filled('title')) {
            $data['title'] = $request->title;
        }
        if ($request->hasFile('file')) {
            if ($document->file_path) {
                Storage::disk('public')->delete($document->file_path);
            }
            $data['file_path'] = $request->file('file')->store('documents', 'public');
        }

        if (!empty($data)) {
            $document->update($data);
        }

        return back()->with('success', 'Document updated successfully.');
    }

    public function deleteDocument(Document $document)
    {
        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }
        $document->delete();
        return back()->with('success', 'Document deleted.');
    }

    // G. Members
    public function members(Request $request)
    {
        $query = Member::query();
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('worker_category')) {
            $query->where('worker_category', $request->worker_category);
        }
        if ($request->filled('district')) {
            $query->where('district', 'like', "%{$request->district}%");
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('full_name', 'like', "%{$q}%")
                    ->orWhere('member_uid', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            });
        }

        $members = $query->latest()->paginate(20);
        return view('admin.members', compact('members'));
    }

    public function showMember(Member $member)
    {
        return view('admin.member-show', compact('member'));
    }

    public function updateMemberStatus(Request $request, Member $member)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        $data = ['status' => $request->status];
        if ($request->has('admin_notes')) {
            $data['admin_notes'] = $request->admin_notes;
        }

        $member->update($data);
        return back()->with('success', "Member {$member->member_uid} marked as {$request->status}.");
    }

    public function deleteMember(Member $member)
    {
        if ($member->photo_path) {
            Storage::disk('public')->delete($member->photo_path);
        }
        if ($member->aadhaar_path) {
            Storage::disk('public')->delete($member->aadhaar_path);
        }
        $member->delete();
        return back()->with('success', 'Member deleted.');
    }

    public function exportMembers()
    {
        $members = Member::all();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="members-' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($members) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Member ID', 'Full Name', 'Category', 'DOB', 'Phone', 'Email', 'Address', 'District', 'State', 'Project', 'Caste', 'Qualification', 'Education', 'Photo Path', 'Aadhaar Path', 'Status', 'Registered At']);
            foreach ($members as $m) {
                fputcsv($file, [
                    $m->member_uid, $m->full_name, $m->worker_category, optional($m->dob)->format('Y-m-d'),
                    $m->phone, $m->email, $m->address, $m->district, $m->state, $m->project_name,
                    $m->caste, $m->educational_qualification, $m->education, $m->photo_path, $m->aadhaar_path,
                    $m->status, $m->registered_at
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // H. Donations
    public function donations(Request $request)
    {
        $query = Donation::query();
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('donor_name', 'like', "%{$q}%")
                    ->orWhere('transaction_id', 'like', "%{$q}%")
                    ->orWhere('mobile', 'like', "%{$q}%");
            });
        }
        $donations = $query->latest()->paginate(20);
        $totalPaid = Donation::where('status', 'paid')->sum('amount');
        $pendingCount = Donation::where('status', 'pending')->count();
        $settings = WebsiteSetting::firstOrCreate([]);
        return view('admin.donations', compact('donations', 'totalPaid', 'pendingCount', 'settings'));
    }

    public function updateDonationPaymentSetup(Request $request)
    {
        $request->validate([
            'donation_qr_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
            'payment_upi_id' => 'nullable|string|max:150',
            'bank_name' => 'nullable|string|max:150',
            'bank_account_holder' => 'nullable|string|max:150',
            'bank_account_number' => 'nullable|string|max:80',
            'bank_ifsc_code' => 'nullable|string|max:30',
            'bank_branch' => 'nullable|string|max:150',
            'donation_purpose' => 'nullable|string|max:1000',
        ]);

        $settings = WebsiteSetting::firstOrCreate([]);
        $data = $request->only([
            'payment_upi_id', 'bank_name', 'bank_account_holder',
            'bank_account_number', 'bank_ifsc_code', 'bank_branch', 'donation_purpose',
        ]);
        $data['payment_details_verified'] = $request->boolean('payment_details_verified');

        if ($request->hasFile('donation_qr_image')) {
            if ($settings->donation_qr_image) {
                Storage::disk('public')->delete($settings->donation_qr_image);
            }
            $data['donation_qr_image'] = $request->file('donation_qr_image')->store('donations', 'public');
        }

        $settings->update($data);
        return back()->with('success', 'Donation QR Code & Bank Account details updated successfully.');
    }

    public function updateDonationStatus(Request $request, Donation $donation)
    {
        $request->validate(['status' => 'required|in:pending,paid,failed']);
        $donation->update([
            'status' => $request->status,
            'paid_at' => $request->status === 'paid' ? ($donation->paid_at ?? now()) : null,
        ]);
        return back()->with('success', "Donation {$donation->transaction_id} marked as {$request->status}.");
    }

    // I. Contact Messages
    public function messages()
    {
        $messages = ContactMessage::latest()->paginate(20);
        return view('admin.messages', compact('messages'));
    }

    public function markMessageRead(ContactMessage $message)
    {
        $message->update(['is_read' => true]);
        return back()->with('success', 'Message marked as read.');
    }

    public function deleteMessage(ContactMessage $message)
    {
        $message->delete();
        return back()->with('success', 'Message deleted.');
    }

    // Database Backup
    public function backupDatabase()
    {
        $dbPath = database_path('database.sqlite');
        if (!file_exists($dbPath)) {
            return back()->with('error', 'SQLite database file not found.');
        }
        return response()->download($dbPath, 'ngo-backup-' . date('Y-m-d-His') . '.sqlite');
    }
}
