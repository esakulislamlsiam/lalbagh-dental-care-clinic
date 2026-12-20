<?php
declare(strict_types=1);

function get_translations(): array
{
    return [
        'bn' => [
            'brandName'       => (string) clinic_cfg('brand_bn', CLINIC_CONFIG['brand_bn']),
            'brandSub'        => 'পোস্তার ঢাল, পুরান ঢাকা',
            'tagline'         => (string) clinic_cfg('tagline_bn', CLINIC_CONFIG['tagline_bn']),
            'clinicInfo'      => (string) clinic_cfg('clinic_info_bn', CLINIC_CONFIG['clinic_info_bn']),
            'navHome'         => 'হোম',
            'navServices'     => 'চিকিৎসার বিস্তারিত',
            'navResults'      => 'দাঁতের ফলাফল',
            'navAppointment'  => 'সিরিয়াল নিন',
            'navTrack'        => 'সিরিয়াল যাচাই',
            'navContact'      => 'যোগাযোগ',
            'navCta'          => 'সিরিয়াল দিন',
            'heroBadge'       => 'পোস্তার ঢাল, লালবাগ • ' . (string) clinic_cfg('hours_bn', CLINIC_CONFIG['hours_bn']),
            'heroTitle'       => 'দাঁত ও মুখের আধুনিক চিকিৎসা এবং <span class="text-navy">পরিবারের সবার স্বাস্থ্যসেবা</span>',
            'heroDesc'        => (string) clinic_cfg('clinic_info_bn', CLINIC_CONFIG['clinic_info_bn']),
            'heroCtaBook'     => 'অনলাইনে সিরিয়াল দিন',
            'heroCtaCall'     => 'কল করুন: ' . (string) clinic_cfg('phone_primary_fmt', CLINIC_CONFIG['phone_primary_fmt']),
            'heroCtaWa'       => 'WhatsApp করুন',
            'heroCtaTrack'    => 'সিরিয়াল দেখুন',
            'doctorTitle'     => 'প্রধান চিকিৎসক ও ক্লিনিক পরিচালনা',
            'doctorSubtitle'  => 'যত্ন, পরিচ্ছন্নতা ও আধুনিক যন্ত্রপাতির মাধ্যমে নির্ভরযোগ্য সেবা',
            'clinicInfoTag'   => 'ক্লিনিক পরিচিতি ও তথ্য',
            'clinicInfoHead'  => 'এক ছাদের নিচে ডেন্টাল, এক্স-রে ও পারিবারিক স্বাস্থ্যসেবা',
            'servicesTag'     => 'আমাদের সেবাসমূহ',
            'servicesHeading' => 'চিকিৎসা সমূহ ও বিস্তারিত বিবরণ',
            'servicesSub'     => 'প্রতিটি রোগীর সমস্যা মনোযোগ দিয়ে শুনে ও পূর্বের চিকিৎসার ইতিহাস জেনে সাশ্রয়ী খরচে সঠিক চিকিৎসা দেওয়া হয়।',
            'resultsTag'      => 'আসল চিকিৎসার ফলাফল',
            'resultsHeading'  => 'বাঁকা ও উঁচু-নিচু দাঁত থেকে <span class="text-navy">সুন্দর স্বাভাবিক হাসি</span>',
            'resultsSub'      => 'মাঝের বাটনটি ডানে-বামে টেনে চিকিৎসার আগে ও পরের বাস্তব পার্থক্য দেখুন',
            'appTag'          => 'সিরিয়াল বুকিং',
            'appHeading'      => 'আগে থেকে সিরিয়াল দিয়ে রাখুন',
            'appSub'          => 'ফর্ম পূরণ করলে ডিজিটাল সিরিয়াল স্লিপ পাবেন এবং চাইলে সরাসরি WhatsApp-এও পাঠাতে পারবেন',
            'contactTag'      => 'ঠিকানা ও যোগাযোগ',
            'contactHeading'  => 'লালবাগ ক্লিনিকের ঠিকানা ও যোগাযোগ',
            'footerCopy'      => '© ২০২৬ লালবাগ ডেন্টাল কেয়ার ও ক্লিনিক • পোস্তার ঢাল, পুরান ঢাকা।',
            'stickyCall'      => 'কল করুন',
            'stickySerial'    => 'সিরিয়াল',
            'stickyWa'        => 'WhatsApp',
        ],
        'en' => [
            'brandName'       => (string) clinic_cfg('brand_en', CLINIC_CONFIG['brand_en']),
            'brandSub'        => 'Postar Dhal, Old Dhaka',
            'tagline'         => (string) clinic_cfg('tagline_en', CLINIC_CONFIG['tagline_en']),
            'clinicInfo'      => (string) clinic_cfg('clinic_info_en', CLINIC_CONFIG['clinic_info_en']),
            'navHome'         => 'Home',
            'navServices'     => 'Treatments',
            'navResults'      => 'Before / After',
            'navAppointment'  => 'Book Serial',
            'navTrack'        => 'Track Serial',
            'navContact'      => 'Contact',
            'navCta'          => 'Book Serial',
            'heroBadge'       => 'Postar Dhal, Lalbagh • ' . (string) clinic_cfg('hours_en', CLINIC_CONFIG['hours_en']),
            'heroTitle'       => 'Modern Dental Care & <span class="text-navy">Trusted Family Healthcare</span> Under One Roof',
            'heroDesc'        => (string) clinic_cfg('clinic_info_en', CLINIC_CONFIG['clinic_info_en']),
            'heroCtaBook'     => 'Book Serial Online',
            'heroCtaCall'     => 'Call: ' . (string) clinic_cfg('phone_primary_fmt', CLINIC_CONFIG['phone_primary_fmt']),
            'heroCtaWa'       => 'WhatsApp Us',
            'heroCtaTrack'    => 'Track Serial',
            'doctorTitle'     => 'Lead Clinician & Clinic Supervision',
            'doctorSubtitle'  => 'Clean, patient-focused care with modern dental diagnostics',
            'clinicInfoTag'   => 'Clinic Information',
            'clinicInfoHead'  => 'Complete Dental, Digital X-Ray & Family Care Under One Roof',
            'servicesTag'     => 'Clinical Services',
            'servicesHeading' => 'Treatments & Detailed Care Guide',
            'servicesSub'     => 'Careful evaluation including any prior treatment history to deliver accurate, affordable family care.',
            'resultsTag'      => 'Real Clinical Results',
            'resultsHeading'  => 'From Crooked Teeth to <span class="text-navy">A Natural Confident Smile</span>',
            'resultsSub'      => 'Drag the slider left or right to compare real before and after orthodontic alignment',
            'appTag'          => 'Serial Booking',
            'appHeading'      => 'Reserve Your Turn Ahead',
            'appSub'          => 'Submit your details for an instant digital serial token or send directly on WhatsApp',
            'contactTag'      => 'Address & Contact',
            'contactHeading'  => 'Visit Our Old Dhaka Clinic',
            'footerCopy'      => '© 2026 Lalbagh Dental Care & Clinic • Postar Dhal, Old Dhaka.',
            'stickyCall'      => 'Call',
            'stickySerial'    => 'Serial',
            'stickyWa'        => 'WhatsApp',
        ],
    ];
}

function t(string $key): string
{
    $overrides = function_exists('get_site_overrides') ? get_site_overrides() : [];
    if (!empty($overrides['i18n'][APP_LANG][$key])) {
        return (string) $overrides['i18n'][APP_LANG][$key];
    }
    $dict = get_translations();
    return $dict[APP_LANG][$key] ?? $dict['bn'][$key] ?? $key;
}
