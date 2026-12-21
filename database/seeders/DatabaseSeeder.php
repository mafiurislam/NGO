<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Admin;
use App\Models\Banner;
use App\Models\Gallery;
use App\Models\NewsNotice;
use App\Models\Page;
use App\Models\SocialLink;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default Admin Credentials as requested: admin12345 / admin123
        Admin::updateOrCreate(
            ['username' => 'admin12345'],
            [
                'name' => 'Samiti Administrator',
                'email' => 'admin@pbakosks.org',
                'password' => Hash::make('admin123'),
            ]
        );

        // Website Settings
        $setting = WebsiteSetting::firstOrCreate([], [
            'org_name' => 'Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti',
            'registration_number' => 'S/2L1/48043',
            'address' => 'Angargaria, Patel Nagar, Md. Bazar, Birbhum, West Bengal, India.',
            'phone' => '8296067322',
            'whatsapp_number' => '918296067322',
            'email' => 'contact@pbakosks.org',
            'logo_path' => 'logos/pbaks-logo.svg',
            'footer_intro' => 'Working together to support our community, strengthen our organization, and create opportunities for positive social development across West Bengal.',
            'donation_purpose' => 'Your generous contribution supports community welfare initiatives, member support programs, and social development activities.',
            'payment_details_verified' => false,
            'slider_speed_ms' => 6000,
        ]);
        if (empty($setting->logo_path)) {
            $setting->update(['logo_path' => 'logos/pbaks-logo.svg']);
        }

        // 5 Default Hero Banners for Smooth Slow-Motion Slider
        if (Banner::count() === 0) {
            $banners = [
                [
                    'title' => 'Together for a Better Tomorrow',
                    'subtitle' => 'Working together to support our community, strengthen our organization and create opportunities for positive social development.',
                    'image_path' => 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=1600&q=80',
                    'button_text' => 'Explore Our Activities',
                    'button_link' => '/activities',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'title' => 'Empowering Anganwadi Workers & Helpers',
                    'subtitle' => 'Dedicated to the welfare, unity, and professional growth of AWW and AWH members across West Bengal.',
                    'image_path' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1600&q=80',
                    'button_text' => 'Become a Member',
                    'button_link' => '/member-registration',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
                [
                    'title' => 'Community Welfare & Social Support',
                    'subtitle' => 'Building stronger, healthier communities through collective action, awareness, and grassroots support.',
                    'image_path' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=1600&q=80',
                    'button_text' => 'Donate Now',
                    'button_link' => '/donation',
                    'sort_order' => 3,
                    'is_active' => true,
                ],
                [
                    'title' => 'Transparency & Collective Strength',
                    'subtitle' => 'Stay updated with our latest notices, official documents, and organizational announcements.',
                    'image_path' => 'https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?auto=format&fit=crop&w=1600&q=80',
                    'button_text' => 'News & Notices',
                    'button_link' => '/news-notices',
                    'sort_order' => 4,
                    'is_active' => true,
                ],
                [
                    'title' => 'Join Hands for Social Development',
                    'subtitle' => 'Every contribution and every member strengthens our shared mission for community upliftment.',
                    'image_path' => 'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?auto=format&fit=crop&w=1600&q=80',
                    'button_text' => 'Contact Us',
                    'button_link' => '/contact',
                    'sort_order' => 5,
                    'is_active' => true,
                ],
            ];
            foreach ($banners as $banner) {
                Banner::create($banner);
            }
        }

        // Home Page Editable Sections
        Page::updateOrCreate(
            ['slug' => 'home'],
            [
                'title' => 'Home',
                'meta_title' => 'Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti | Official Website',
                'meta_description' => 'Official website of Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti. Member registration, activities, news, notices, documents, and donations.',
                'sections' => [
                    'about_heading' => 'About Our Organization',
                    'about_summary' => 'Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti is a community-focused welfare organization dedicated to supporting Anganwadi Workers (AWW) and Anganwadi Helpers (AWH) and promoting positive social development.',
                    'member_cta_heading' => 'Become a Member',
                    'member_cta_text' => 'Eligible Anganwadi Workers (AWW) and Anganwadi Helpers (AWH) can register online to join our organization and receive a unique Member Registration ID.',
                    'donation_cta_heading' => 'Support Our Mission',
                    'donation_cta_text' => 'Your support helps us organize community welfare programs, member assistance initiatives, and social development activities.',
                ],
            ]
        );

        // About Us Page Editable Sections (Placeholder content for Admin to update)
        Page::updateOrCreate(
            ['slug' => 'about'],
            [
                'title' => 'About Us',
                'meta_title' => 'About Us | Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti',
                'meta_description' => 'Learn about the mission, vision, objectives, and working areas of Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti.',
                'sections' => [
                    'introduction' => 'Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti works to unite and support Anganwadi Workers and Helpers while advancing community welfare. (Admin: Update this introduction from the Admin Panel.)',
                    'history' => 'Placeholder: Add the verified founding history and milestones of the organization from the Admin Panel.',
                    'vision' => 'Placeholder: Add the official Vision statement of the organization from the Admin Panel.',
                    'mission' => 'Placeholder: Add the official Mission statement of the organization from the Admin Panel.',
                    'objectives' => "1. Support the welfare and unity of Anganwadi Workers (AWW) and Helpers (AWH).\n2. Organize community awareness and social welfare programs.\n3. Provide a transparent platform for member communication and official notices.\n(Admin: Edit objectives from the Admin Panel.)",
                    'working_areas' => 'Birbhum and districts across West Bengal, India. (Admin: Update working areas from the Admin Panel.)',
                ],
            ]
        );

        // Social Links
        if (SocialLink::count() === 0) {
            SocialLink::create(['platform' => 'Facebook', 'url' => '', 'icon' => 'facebook', 'is_active' => true]);
            SocialLink::create(['platform' => 'YouTube', 'url' => '', 'icon' => 'youtube', 'is_active' => true]);
        }

        // Demo Activities (Editable / Deletable from Admin Panel)
        if (Activity::count() === 0) {
            $activities = [
                [
                    'title' => 'Community Health & Nutrition Awareness Program',
                    'slug' => 'community-health-nutrition-awareness',
                    'short_description' => 'Sample activity: Awareness session on maternal and child nutrition, hygiene, and community health support.',
                    'description' => "This is a demo activity entry that you can edit or delete anytime from the Admin Dashboard.\n\nProgram highlights include community awareness discussions, guidance for mothers and families, and coordination among local Anganwadi Workers (AWW) and Helpers (AWH).",
                    'activity_date' => now()->subDays(12)->toDateString(),
                    'location' => 'Md. Bazar, Birbhum, West Bengal',
                    'featured_image' => 'activities/activity-1.jpg',
                    'is_published' => true,
                ],
                [
                    'title' => 'Anganwadi Workers & Helpers Coordination Meet',
                    'slug' => 'anganwadi-workers-helpers-coordination-meet',
                    'short_description' => 'Sample activity: Organizational meeting to discuss member welfare, unity, and upcoming community initiatives.',
                    'description' => "This is a demo activity entry that can be customized or replaced from the Admin Panel.\n\nMembers gathered to review organizational updates, share grassroots feedback, and plan upcoming welfare initiatives across Birbhum.",
                    'activity_date' => now()->subDays(25)->toDateString(),
                    'location' => 'Patel Nagar, Birbhum, West Bengal',
                    'featured_image' => 'activities/activity-2.jpg',
                    'is_published' => true,
                ],
                [
                    'title' => 'Community Welfare & Social Support Drive',
                    'slug' => 'community-welfare-social-support-drive',
                    'short_description' => 'Sample activity: Collective social welfare outreach supporting families and children in local communities.',
                    'description' => "This is a demo activity entry editable from the Admin Panel.\n\nVolunteers and Samiti members participated in community outreach and support distribution for local families.",
                    'activity_date' => now()->subDays(40)->toDateString(),
                    'location' => 'Angargaria, Birbhum, West Bengal',
                    'featured_image' => 'activities/activity-3.jpg',
                    'is_published' => true,
                ],
                [
                    'title' => 'Early Childhood Care & Education Workshop',
                    'slug' => 'early-childhood-care-education-workshop',
                    'short_description' => 'Sample activity: Interactive workshop focused on early childhood learning practices and community engagement.',
                    'description' => "This is a demo activity entry editable from the Admin Panel.\n\nFocused on sharing practical learning methods and strengthening community participation in child development.",
                    'activity_date' => now()->subDays(55)->toDateString(),
                    'location' => 'Birbhum District, West Bengal',
                    'featured_image' => 'activities/activity-4.jpg',
                    'is_published' => true,
                ],
            ];
            foreach ($activities as $activity) {
                Activity::create($activity);
            }
        }

        // Demo Gallery Photos (Editable / Deletable from Admin Panel)
        if (Gallery::count() === 0) {
            $galleryItems = [
                ['title' => 'Community Awareness Outreach', 'category' => 'Community Activities', 'media_type' => 'photo', 'file_path' => 'gallery/gallery-1.jpg'],
                ['title' => 'Members Group Interaction', 'category' => 'Organization Events', 'media_type' => 'photo', 'file_path' => 'gallery/gallery-2.jpg'],
                ['title' => 'District Coordination Meeting', 'category' => 'Meetings', 'media_type' => 'photo', 'file_path' => 'gallery/gallery-3.jpg'],
                ['title' => 'Social Welfare Support Drive', 'category' => 'Social Activities', 'media_type' => 'photo', 'file_path' => 'gallery/gallery-4.jpg'],
                ['title' => 'Team Collaboration Session', 'category' => 'Meetings', 'media_type' => 'photo', 'file_path' => 'gallery/gallery-5.jpg'],
                ['title' => 'Children & Community Program', 'category' => 'Other Events', 'media_type' => 'photo', 'file_path' => 'gallery/gallery-6.jpg'],
            ];
            foreach ($galleryItems as $item) {
                Gallery::create(array_merge($item, ['is_published' => true]));
            }
        }

        // Demo News & Notices (Editable / Deletable from Admin Panel)
        if (NewsNotice::count() === 0) {
            $notices = [
                [
                    'type' => 'notice',
                    'title' => 'Online Member Registration Open for AWW & AWH',
                    'slug' => 'online-member-registration-open',
                    'content' => 'Eligible Anganwadi Workers (AWW) and Anganwadi Helpers (AWH) can now submit their membership application online through the Member Registration page. (Demo notice — editable from Admin Panel.)',
                    'publication_date' => now()->subDays(2)->toDateString(),
                    'is_published' => true,
                ],
                [
                    'type' => 'announcement',
                    'title' => 'General Body & District Coordination Meeting Notice',
                    'slug' => 'general-body-coordination-meeting-notice',
                    'content' => 'Members are requested to stay updated regarding upcoming district coordination meetings. Final dates and venue details will be published here by the administrator. (Demo announcement — editable from Admin Panel.)',
                    'publication_date' => now()->subDays(7)->toDateString(),
                    'is_published' => true,
                ],
                [
                    'type' => 'news',
                    'title' => 'Community Welfare & Health Awareness Drive Update',
                    'slug' => 'community-welfare-health-awareness-update',
                    'content' => 'Recent community outreach programs focused on family nutrition and social support. Visit the Activities and Gallery sections to view more. (Demo news — editable from Admin Panel.)',
                    'publication_date' => now()->subDays(14)->toDateString(),
                    'is_published' => true,
                ],
                [
                    'type' => 'update',
                    'title' => 'Official Website & Digital Member Portal Launched',
                    'slug' => 'official-website-digital-portal-launched',
                    'content' => 'Our official website now provides online member registration, news & notices, downloadable documents, gallery updates, and contact support. (Demo update — editable from Admin Panel.)',
                    'publication_date' => now()->subDays(20)->toDateString(),
                    'is_published' => true,
                ],
            ];
            foreach ($notices as $notice) {
                NewsNotice::create($notice);
            }
        }
    }
}
