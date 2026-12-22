<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\App;

class SiteTranslator
{
    /**
     * Curated Bengali translations for database-backed and seeded content.
     */
    private const BENGALI_DB_MAP = [
        // Organization & Settings
        'Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti' => 'পশ্চিমবঙ্গ অঙ্গনওয়াড়ি কর্মী ও সহায়িকা কল্যাণ সমিতি',
        'Angargaria, Patel Nagar, Md. Bazar, Birbhum, West Bengal, India.' => 'আঙ্গারগড়িয়া, প্যাটেল নগর, মহম্মদ বাজার, বীরভূম, পশ্চিমবঙ্গ, ভারত।',
        'Birbhum, West Bengal, India' => 'বীরভূম, পশ্চিমবঙ্গ, ভারত',
        'Working together to support our community, strengthen our organization, and create opportunities for positive social development across West Bengal.' => 'আমাদের সমাজের পাশে দাঁড়াতে, সংগঠনকে শক্তিশালী করতে এবং সমগ্র পশ্চিমবঙ্গ জুড়ে ইতিবাচক সামাজিক উন্নয়নের সুযোগ তৈরি করতে আমরা একসাথে কাজ করছি।',
        'Official website of Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti.' => 'পশ্চিমবঙ্গ অঙ্গনওয়াড়ি কর্মী ও সহায়িকা কল্যাণ সমিতির দাপ্তরিক ওয়েবসাইট।',
        'Official website of Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti. Member registration, activities, news, notices, documents, and donations.' => 'পশ্চিমবঙ্গ অঙ্গনওয়াড়ি কর্মী ও সহায়িকা কল্যাণ সমিতির দাপ্তরিক ওয়েবসাইট। সদস্য নিবন্ধন, কার্যক্রম, সংবাদ, বিজ্ঞপ্তি, নথিপত্র এবং অনুদান।',
        'Your generous contribution supports community welfare initiatives, member support programs, and social development activities.' => 'আপনার উদার অনুদান সমাজকল্যাণমূলক উদ্যোগ, সদস্য সহায়তা কর্মসূচি এবং সামাজিক উন্নয়নমূলক কার্যক্রমে সহায়তা করে।',
        'Your contribution supports community welfare and social development.' => 'আপনার অবদান সমাজকল্যাণ এবং সামাজিক উন্নয়নে সহায়তা করে।',

        // Pages: Home
        'Home' => 'হোম',
        'Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti | Official Website' => 'পশ্চিমবঙ্গ অঙ্গনওয়াড়ি কর্মী ও সহায়িকা কল্যাণ সমিতি | দাপ্তরিক ওয়েবসাইট',
        'About Our Organization' => 'আমাদের সংগঠন সম্পর্কে',
        'Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti is a community-focused welfare organization dedicated to supporting Anganwadi Workers (AWW) and Anganwadi Helpers (AWH) and promoting positive social development.' => 'পশ্চিমবঙ্গ অঙ্গনওয়াড়ি কর্মী ও সহায়িকা কল্যাণ সমিতি একটি সমাজকল্যাণমূলক সংগঠন, যা অঙ্গনওয়াড়ি কর্মী (AWW) এবং অঙ্গনওয়াড়ি সহায়িকাদের (AWH) সহায়তা প্রদান ও ইতিবাচক সামাজিক উন্নয়নে নিবেদিত।',
        'Become a Member' => 'সদস্য হন',
        'Eligible Anganwadi Workers (AWW) and Anganwadi Helpers (AWH) can register online to join our organization and receive a unique Member Registration ID.' => 'যোগ্য অঙ্গনওয়াড়ি কর্মী (AWW) এবং অঙ্গনওয়াড়ি সহায়িকারা (AWH) আমাদের সংগঠনে যোগ দিতে অনলাইনে নিবন্ধন করতে পারেন এবং একটি স্বতন্ত্র সদস্য নিবন্ধন আইডি পেতে পারেন।',
        'Support Our Mission' => 'আমাদের লক্ষ্যকে সমর্থন করুন',
        'Your support helps us organize community welfare programs, member assistance initiatives, and social development activities.' => 'আপনার সহায়তা আমাদের সমাজকল্যাণমূলক কর্মসূচি, সদস্য সহায়তা উদ্যোগ এবং সামাজিক উন্নয়নমূলক কার্যক্রম আয়োজনে সাহায্য করে।',

        // Pages: About
        'About Us' => 'আমাদের সম্পর্কে',
        'About Us | Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti' => 'আমাদের সম্পর্কে | পশ্চিমবঙ্গ অঙ্গনওয়াড়ি কর্মী ও সহায়িকা কল্যাণ সমিতি',
        'Learn about the mission, vision, objectives, and working areas of Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti.' => 'পশ্চিমবঙ্গ অঙ্গনওয়াড়ি কর্মী ও সহায়িকা কল্যাণ সমিতির লক্ষ্য, দৃষ্টিভঙ্গি, উদ্দেশ্য এবং কর্মক্ষেত্র সম্পর্কে জানুন।',
        'Paschim Banga Anganwari Kormi O Sahayika Kalyan Samiti works to unite and support Anganwadi Workers and Helpers while advancing community welfare. (Admin: Update this introduction from the Admin Panel.)' => 'পশ্চিমবঙ্গ অঙ্গনওয়াড়ি কর্মী ও সহায়িকা কল্যাণ সমিতি অঙ্গনওয়াড়ি কর্মী ও সহায়িকাদের ঐক্যবদ্ধ করতে, তাদের পাশে দাঁড়াতে এবং সমাজকল্যাণ এগিয়ে নিতে কাজ করে। (অ্যাডমিন প্যানেল থেকে এই পরিচিতি পরিবর্তন করা যাবে।)',
        'Placeholder: Add the verified founding history and milestones of the organization from the Admin Panel.' => 'নমুনা তথ্য: অ্যাডমিন প্যানেল থেকে সংগঠনের প্রতিষ্ঠার ইতিহাস ও গুরুত্বপূর্ণ মাইলফলক যুক্ত করুন।',
        'Placeholder: Add the official Vision statement of the organization from the Admin Panel.' => 'নমুনা তথ্য: অ্যাডমিন প্যানেল থেকে সংগঠনের দাপ্তরিক দৃষ্টিভঙ্গি (Vision) যুক্ত করুন।',
        'Placeholder: Add the official Mission statement of the organization from the Admin Panel.' => 'নমুনা তথ্য: অ্যাডমিন প্যানেল থেকে সংগঠনের দাপ্তরিক লক্ষ্য (Mission) যুক্ত করুন।',
        "1. Support the welfare and unity of Anganwadi Workers (AWW) and Helpers (AWH).\n2. Organize community awareness and social welfare programs.\n3. Provide a transparent platform for member communication and official notices.\n(Admin: Edit objectives from the Admin Panel.)" => "১. অঙ্গনওয়াড়ি কর্মী (AWW) ও সহায়িকাদের (AWH) কল্যাণ ও ঐক্যে সহায়তা করা।\n২. সামাজিক সচেতনতা ও সমাজকল্যাণমূলক কর্মসূচি আয়োজন করা।\n৩. সদস্যদের মধ্যে যোগাযোগ ও দাপ্তরিক বিজ্ঞপ্তির জন্য একটি স্বচ্ছ প্ল্যাটফর্ম প্রদান করা।\n(অ্যাডমিন প্যানেল থেকে উদ্দেশ্যসমূহ সম্পাদনা করা যাবে।)",
        'Birbhum and districts across West Bengal, India. (Admin: Update working areas from the Admin Panel.)' => 'বীরভূম এবং পশ্চিমবঙ্গের বিভিন্ন জেলা, ভারত। (অ্যাডমিন প্যানেল থেকে কর্মক্ষেত্র হালনাগাদ করুন।)',

        // Banners
        'Together for a Better Tomorrow' => 'সুন্দর আগামীর লক্ষ্যে একসাথে',
        'Working together to support our community, strengthen our organization and create opportunities for positive social development.' => 'আমাদের সমাজের পাশে দাঁড়াতে, সংগঠনকে শক্তিশালী করতে এবং ইতিবাচক সামাজিক উন্নয়নের সুযোগ তৈরি করতে আমরা একসাথে কাজ করছি।',
        'Explore Our Activities' => 'আমাদের কার্যক্রম দেখুন',
        'Empowering Anganwadi Workers & Helpers' => 'অঙ্গনওয়াড়ি কর্মী ও সহায়িকাদের ক্ষমতায়ন',
        'Dedicated to the welfare, unity, and professional growth of AWW and AWH members across West Bengal.' => 'পশ্চিমবঙ্গ জুড়ে অঙ্গনওয়াড়ি কর্মী (AWW) ও সহায়িকা (AWH) সদস্যদের কল্যাণ, ঐক্য এবং পেশাগত উন্নয়নে নিবেদিত।',
        'Community Welfare & Social Support' => 'সমাজকল্যাণ ও সামাজিক সহায়তা',
        'Building stronger, healthier communities through collective action, awareness, and grassroots support.' => 'সম্মিলিত প্রচেষ্টা, সচেতনতা এবং তৃণমূল স্তরের সহায়তার মাধ্যমে আরও শক্তিশালী ও সুস্থ সমাজ গড়ে তোলা।',
        'Donate Now' => 'এখনই দান করুন',
        'Transparency & Collective Strength' => 'স্বচ্ছতা ও সম্মিলিত শক্তি',
        'Stay updated with our latest notices, official documents, and organizational announcements.' => 'আমাদের সর্বশেষ বিজ্ঞপ্তি, সরকারি নথিপত্র এবং সাংগঠনিক ঘোষণার সাথে আপডেট থাকুন।',
        'News & Notices' => 'সংবাদ ও বিজ্ঞপ্তি',
        'Join Hands for Social Development' => 'সামাজিক উন্নয়নে হাত মেলান',
        'Every contribution and every member strengthens our shared mission for community upliftment.' => 'প্রতিটি অবদান এবং প্রতিটি সদস্য সমাজের উন্নতির জন্য আমাদের সম্মিলিত লক্ষ্যকে আরও শক্তিশালী করে।',
        'Contact Us' => 'যোগাযোগ করুন',

        // Activities
        'Community Health & Nutrition Awareness Program' => 'সামাজিক স্বাস্থ্য ও পুষ্টি সচেতনতা কর্মসূচি',
        'Sample activity: Awareness session on maternal and child nutrition, hygiene, and community health support.' => 'নমুনা কার্যক্রম: মাতৃ ও শিশু পুষ্টি, স্বাস্থ্যবিধি এবং সামাজিক স্বাস্থ্য সহায়তা বিষয়ক সচেতনতা শিবির।',
        "This is a demo activity entry that you can edit or delete anytime from the Admin Dashboard.\n\nProgram highlights include community awareness discussions, guidance for mothers and families, and coordination among local Anganwadi Workers (AWW) and Helpers (AWH)." => "এটি একটি নমুনা কার্যক্রম, যা আপনি যেকোনো সময় অ্যাডমিন ড্যাশবোর্ড থেকে পরিবর্তন বা মুছে ফেলতে পারেন।\n\nকর্মসূচির মূল দিকগুলির মধ্যে রয়েছে সামাজিক সচেতনতা আলোচনা, মা ও পরিবারের জন্য দিকনির্দেশনা এবং স্থানীয় অঙ্গনওয়াড়ি কর্মী (AWW) ও সহায়িকাদের (AWH) মধ্যে সমন্বয়।",
        'Md. Bazar, Birbhum, West Bengal' => 'মহম্মদ বাজার, বীরভূম, পশ্চিমবঙ্গ',

        'Anganwadi Workers & Helpers Coordination Meet' => 'অঙ্গনওয়াড়ি কর্মী ও সহায়িকা সমন্বয় সভা',
        'Sample activity: Organizational meeting to discuss member welfare, unity, and upcoming community initiatives.' => 'নমুনা কার্যক্রম: সদস্য কল্যাণ, ঐক্য এবং আসন্ন সামাজিক উদ্যোগ নিয়ে আলোচনার জন্য সাংগঠনিক সভা।',
        "This is a demo activity entry that can be customized or replaced from the Admin Panel.\n\nMembers gathered to review organizational updates, share grassroots feedback, and plan upcoming welfare initiatives across Birbhum." => "এটি একটি নমুনা কার্যক্রম, যা অ্যাডমিন প্যানেল থেকে পরিবর্তন বা প্রতিস্থাপন করা যাবে।\n\nসাংগঠনিক অগ্রগতি পর্যালোচনা, তৃণমূল স্তরের মতামত বিনিময় এবং বীরভূম জুড়ে আসন্ন কল্যাণমূলক উদ্যোগের পরিকল্পনা করতে সদস্যরা একত্রিত হয়েছিলেন।",
        'Patel Nagar, Birbhum, West Bengal' => 'প্যাটেল নগর, বীরভূম, পশ্চিমবঙ্গ',

        'Community Welfare & Social Support Drive' => 'সমাজকল্যাণ ও সামাজিক সহায়তা অভিযান',
        'Sample activity: Collective social welfare outreach supporting families and children in local communities.' => 'নমুনা কার্যক্রম: স্থানীয় এলাকার পরিবার ও শিশুদের সহায়তায় সম্মিলিত সমাজকল্যাণমূলক উদ্যোগ।',
        "This is a demo activity entry editable from the Admin Panel.\n\nVolunteers and Samiti members participated in community outreach and support distribution for local families." => "এটি একটি নমুনা কার্যক্রম, যা অ্যাডমিন প্যানেল থেকে সম্পাদনাযোগ্য।\n\nস্বেচ্ছাসেবক এবং সমিতির সদস্যরা স্থানীয় পরিবারগুলির জন্য সামাজিক যোগাযোগ ও সহায়তা বিতরণ কর্মসূচিতে অংশগ্রহণ করেন।",
        'Angargaria, Birbhum, West Bengal' => 'আঙ্গারগড়িয়া, বীরভূম, পশ্চিমবঙ্গ',

        'Early Childhood Care & Education Workshop' => 'প্রারম্ভিক শিশু যত্ন ও শিক্ষা কর্মশালা',
        'Sample activity: Interactive workshop focused on early childhood learning practices and community engagement.' => 'নমুনা কার্যক্রম: প্রারম্ভিক শিশু শিক্ষা পদ্ধতি এবং সামাজিক অংশগ্রহণের ওপর ভিত্তি করে মতবিনিময়মূলক কর্মশালা।',
        "This is a demo activity entry editable from the Admin Panel.\n\nFocused on sharing practical learning methods and strengthening community participation in child development." => "এটি একটি নমুনা কার্যক্রম, যা অ্যাডমিন প্যানেল থেকে সম্পাদনা করা যাবে।\n\nব্যবহারিক শিক্ষাদান পদ্ধতি বিনিময় এবং শিশু বিকাশে সামাজিক অংশগ্রহণ জোরদার করার ওপর গুরুত্ব দেওয়া হয়েছে।",
        'Birbhum District, West Bengal' => 'বীরভূম জেলা, পশ্চিমবঙ্গ',

        // Gallery Items & Categories
        'Community Awareness Outreach' => 'সামাজিক সচেতনতা কর্মসূচি',
        'Members Group Interaction' => 'সদস্যদের দলগত মতবিনিময়',
        'District Coordination Meeting' => 'জেলা সমন্বয় সভা',
        'Social Welfare Support Drive' => 'সমাজকল্যাণ সহায়তা অভিযান',
        'Team Collaboration Session' => 'দলগত সমন্বয় অধিবেশন',
        'Children & Community Program' => 'শিশু ও সামাজিক কর্মসূচি',
        'Organization Events' => 'সাংগঠনিক অনুষ্ঠান',
        'Social Activities' => 'সামাজিক কার্যক্রম',
        'Meetings' => 'সভা ও বৈঠক',
        'Community Activities' => 'সমাজকল্যাণমূলক কার্যক্রম',
        'Other Events' => 'অন্যান্য অনুষ্ঠান',

        // News & Notices
        'Online Member Registration Open for AWW & AWH' => 'অঙ্গনওয়াড়ি কর্মী ও সহায়িকাদের জন্য অনলাইন সদস্য নিবন্ধন শুরু হয়েছে',
        'Eligible Anganwadi Workers (AWW) and Anganwadi Helpers (AWH) can now submit their membership application online through the Member Registration page. (Demo notice — editable from Admin Panel.)' => 'যোগ্য অঙ্গনওয়াড়ি কর্মী (AWW) এবং অঙ্গনওয়াড়ি সহায়িকারা (AWH) এখন সদস্য নিবন্ধন পৃষ্ঠার মাধ্যমে অনলাইনে তাদের সদস্যপদের আবেদন জমা দিতে পারবেন। (নমুনা বিজ্ঞপ্তি — অ্যাডমিন প্যানেল থেকে সম্পাদনাযোগ্য।)',
        'General Body & District Coordination Meeting Notice' => 'সাধারণ সভা ও জেলা সমন্বয় সভার বিজ্ঞপ্তি',
        'Members are requested to stay updated regarding upcoming district coordination meetings. Final dates and venue details will be published here by the administrator. (Demo announcement — editable from Admin Panel.)' => 'আসন্ন জেলা সমন্বয় সভা সম্পর্কে সদস্যদের নিয়মিত খোঁজ রাখার অনুরোধ করা হচ্ছে। চূড়ান্ত তারিখ ও স্থানের বিবরণ প্রশাসক কর্তৃক এখানে প্রকাশ করা হবে। (নমুনা ঘোষণা — অ্যাডমিন প্যানেল থেকে সম্পাদনাযোগ্য।)',
        'Community Welfare & Health Awareness Drive Update' => 'সমাজকল্যাণ ও স্বাস্থ্য সচেতনতা অভিযানের সংবাদ',
        'Recent community outreach programs focused on family nutrition and social support. Visit the Activities and Gallery sections to view more. (Demo news — editable from Admin Panel.)' => 'সাম্প্রতিক সামাজিক কর্মসূচিগুলিতে পারিবারিক পুষ্টি ও সামাজিক সহায়তার ওপর বিশেষ গুরুত্ব দেওয়া হয়েছে। আরও দেখতে কার্যক্রম ও গ্যালারি বিভাগ দেখুন। (নমুনা সংবাদ — অ্যাডমিন প্যানেল থেকে সম্পাদনাযোগ্য।)',
        'Official Website & Digital Member Portal Launched' => 'দাপ্তরিক ওয়েবসাইট ও ডিজিটাল সদস্য পোর্টাল চালু হয়েছে',
        'Our official website now provides online member registration, news & notices, downloadable documents, gallery updates, and contact support. (Demo update — editable from Admin Panel.)' => 'আমাদের দাপ্তরিক ওয়েবসাইটে এখন অনলাইন সদস্য নিবন্ধন, সংবাদ ও বিজ্ঞপ্তি, ডাউনলোডযোগ্য নথিপত্র, গ্যালারি আপডেট এবং যোগাযোগ সহায়তার সুবিধা রয়েছে। (নমুনা আপডেট — অ্যাডমিন প্যানেল থেকে সম্পাদনাযোগ্য।)',

        'news' => 'সংবাদ',
        'notice' => 'বিজ্ঞপ্তি',
        'announcement' => 'ঘোষণা',
        'update' => 'আপডেট',

        // Social & Common
        'Facebook' => 'ফেসবুক',
        'YouTube' => 'ইউটিউব',
        'West Bengal' => 'পশ্চিমবঙ্গ',
    ];

    public static function isBengali(): bool
    {
        return App::getLocale() === 'bn';
    }

    public static function db(?string $text): string
    {
        if ($text === null || $text === '') {
            return '';
        }

        if (!self::isBengali()) {
            return $text;
        }

        $normalized = str_replace(["\r\n", "\r"], "\n", trim($text));

        if (isset(self::BENGALI_DB_MAP[$normalized])) {
            return self::BENGALI_DB_MAP[$normalized];
        }

        if (isset(self::BENGALI_DB_MAP[$text])) {
            return self::BENGALI_DB_MAP[$text];
        }

        $translated = __($normalized);
        if ($translated !== $normalized) {
            return $translated;
        }

        return $text;
    }

    /**
     * Check if a database text already has a curated translation or is already written in Bengali.
     */
    public static function hasKnownTranslation(?string $text): bool
    {
        if ($text === null || trim($text) === '') {
            return true;
        }

        if (preg_match('/[\x{0980}-\x{09FF}]/u', $text)) {
            return true;
        }

        $normalized = str_replace(["\r\n", "\r"], "\n", trim($text));

        return isset(self::BENGALI_DB_MAP[$normalized])
            || isset(self::BENGALI_DB_MAP[$text])
            || __($normalized) !== $normalized;
    }

    /**
     * Emit data attribute for client-side fallback translation only for unmapped admin-created text.
     */
    public static function autoAttr(?string $text): string
    {
        if (!self::isBengali() || self::hasKnownTranslation($text)) {
            return '';
        }

        return ' data-auto-translate="bn"';
    }

    public static function digits(string|int|float $value): string
    {
        $str = (string) $value;
        if (!self::isBengali()) {
            return $str;
        }

        return strtr($str, [
            '0' => '০',
            '1' => '১',
            '2' => '২',
            '3' => '৩',
            '4' => '৪',
            '5' => '৫',
            '6' => '৬',
            '7' => '৭',
            '8' => '৮',
            '9' => '৯',
        ]);
    }

    public static function date(?CarbonInterface $date, bool $withTime = false): string
    {
        if (!$date) {
            return '';
        }

        if (!self::isBengali()) {
            return $date->format($withTime ? 'd M Y, h:i A' : 'd M Y');
        }

        $months = [
            1 => 'জানুয়ারি',
            2 => 'ফেব্রুয়ারি',
            3 => 'মার্চ',
            4 => 'এপ্রিল',
            5 => 'মে',
            6 => 'জুন',
            7 => 'জুলাই',
            8 => 'আগস্ট',
            9 => 'সেপ্টেম্বর',
            10 => 'অক্টোবর',
            11 => 'নভেম্বর',
            12 => 'ডিসেম্বর',
        ];

        $day = self::digits($date->format('d'));
        $month = $months[(int) $date->format('n')] ?? $date->format('M');
        $year = self::digits($date->format('Y'));
        $formatted = "{$day} {$month} {$year}";

        if ($withTime) {
            $period = $date->format('A') === 'AM' ? 'পূর্বাহ্ণ' : 'অপরাহ্ণ';
            $time = self::digits($date->format('h:i'));
            $formatted .= ", {$time} {$period}";
        }

        return $formatted;
    }
}
