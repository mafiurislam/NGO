<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\StorageFileController;
use Illuminate\Support\Facades\Route;

// Language Switcher (English / Bengali)
Route::get('/language/{locale}', function (string $locale) {
    $locale = in_array($locale, ['en', 'bn'], true) ? $locale : 'en';
    session(['site_locale' => $locale]);
    $cookie = cookie('site_locale', $locale, 60 * 24 * 365);

    $previous = url()->previous();
    if (!$previous || $previous === url()->current()) {
        return redirect()->route('home')->withCookie($cookie);
    }

    return redirect()->to($previous)->withCookie($cookie);
})->whereIn('locale', ['en', 'bn'])->name('language.switch');

// Public Website Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about-us', [PublicController::class, 'about'])->name('about');
Route::get('/activities', [PublicController::class, 'activities'])->name('activities.index');
Route::get('/activities/{slug}', [PublicController::class, 'activityDetail'])->name('activities.show');
Route::get('/gallery', [PublicController::class, 'gallery'])->name('gallery');
Route::get('/news-notices', [PublicController::class, 'newsNotices'])->name('news-notices');
Route::get('/documents', [PublicController::class, 'documents'])->name('documents');

// Member Registration
Route::get('/member-registration', [MemberController::class, 'create'])->name('member.register');
Route::post('/member-registration', [MemberController::class, 'store'])->name('member.store');
Route::get('/member-registration/confirmation/{uid}', [MemberController::class, 'confirmation'])->name('member.confirmation');

// Donation
Route::get('/donation', [DonationController::class, 'index'])->name('donation');
Route::post('/donation', [DonationController::class, 'store'])->name('donation.store');
Route::post('/donation/lookup', [DonationController::class, 'lookup'])->name('donation.lookup');
Route::post('/donation/verify-razorpay', [DonationController::class, 'verifyRazorpay'])->name('donation.verify');
Route::post('/donation/reference/{txnId}', [DonationController::class, 'submitReference'])->name('donation.reference');
Route::get('/donation/status/{txnId}', [DonationController::class, 'status'])->name('donation.status');
Route::get('/donation/receipt/{txnId}', [DonationController::class, 'receipt'])->name('donation.receipt');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Legal & SEO
Route::get('/privacy-policy', [PublicController::class, 'privacyPolicy'])->name('privacy');
Route::get('/terms-and-conditions', [PublicController::class, 'termsConditions'])->name('terms');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PublicController::class, 'robots'])->name('robots');

// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('admin.auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::post('/password', [AdminAuthController::class, 'changePassword'])->name('password.update');

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminDashboardController::class, 'updateSettings'])->name('settings.update');
        Route::post('/settings/registration-number', [AdminDashboardController::class, 'updateRegistrationNumber'])->name('settings.registration-number');
        Route::delete('/settings/image/{type}', [AdminDashboardController::class, 'deleteSettingImage'])->name('settings.delete-image');

        Route::get('/banners', [AdminDashboardController::class, 'banners'])->name('banners');
        Route::post('/banners', [AdminDashboardController::class, 'storeBanner'])->name('banners.store');
        Route::post('/banners/{banner}', [AdminDashboardController::class, 'updateBanner'])->name('banners.update');
        Route::delete('/banners/{banner}', [AdminDashboardController::class, 'deleteBanner'])->name('banners.delete');

        Route::get('/pages/{slug?}', [AdminDashboardController::class, 'pages'])->name('pages');
        Route::post('/pages/{slug}', [AdminDashboardController::class, 'updatePage'])->name('pages.update');

        Route::get('/activities', [AdminDashboardController::class, 'activities'])->name('activities');
        Route::post('/activities', [AdminDashboardController::class, 'storeActivity'])->name('activities.store');
        Route::post('/activities/{activity}', [AdminDashboardController::class, 'updateActivity'])->name('activities.update');
        Route::delete('/activities/{activity}', [AdminDashboardController::class, 'deleteActivity'])->name('activities.delete');

        Route::get('/gallery', [AdminDashboardController::class, 'gallery'])->name('gallery');
        Route::post('/gallery', [AdminDashboardController::class, 'storeGallery'])->name('gallery.store');
        Route::post('/gallery/{gallery}', [AdminDashboardController::class, 'updateGallery'])->name('gallery.update');
        Route::delete('/gallery/{gallery}', [AdminDashboardController::class, 'deleteGallery'])->name('gallery.delete');

        Route::get('/news-notices', [AdminDashboardController::class, 'newsNotices'])->name('news-notices');
        Route::post('/news-notices', [AdminDashboardController::class, 'storeNewsNotice'])->name('news-notices.store');
        Route::delete('/news-notices/{newsNotice}', [AdminDashboardController::class, 'deleteNewsNotice'])->name('news-notices.delete');

        Route::get('/documents', [AdminDashboardController::class, 'documents'])->name('documents');
        Route::post('/documents', [AdminDashboardController::class, 'storeDocument'])->name('documents.store');
        Route::post('/documents/{document}', [AdminDashboardController::class, 'updateDocument'])->name('documents.update');
        Route::delete('/documents/{document}', [AdminDashboardController::class, 'deleteDocument'])->name('documents.delete');

        Route::get('/members', [AdminDashboardController::class, 'members'])->name('members');
        Route::get('/members/export', [AdminDashboardController::class, 'exportMembers'])->name('members.export');
        Route::get('/members/{member}', [AdminDashboardController::class, 'showMember'])->name('members.show');
        Route::post('/members/{member}/status', [AdminDashboardController::class, 'updateMemberStatus'])->name('members.status');
        Route::delete('/members/{member}', [AdminDashboardController::class, 'deleteMember'])->name('members.delete');

        Route::get('/donations', [AdminDashboardController::class, 'donations'])->name('donations');
        Route::post('/donations/payment-setup', [AdminDashboardController::class, 'updateDonationPaymentSetup'])->name('donations.setup');
        Route::post('/donations/{donation}/status', [AdminDashboardController::class, 'updateDonationStatus'])->name('donations.status');

        Route::get('/messages', [AdminDashboardController::class, 'messages'])->name('messages');
        Route::post('/messages/{message}/read', [AdminDashboardController::class, 'markMessageRead'])->name('messages.read');
        Route::delete('/messages/{message}', [AdminDashboardController::class, 'deleteMessage'])->name('messages.delete');

        Route::get('/backup', [AdminDashboardController::class, 'backupDatabase'])->name('backup');
    });
});

// Fallback storage file serving for shared hosting (e.g. Hostinger) if storage symlink is unavailable
Route::get('/storage/{path}', StorageFileController::class)->name('storage.file')->where('path', '.*');
