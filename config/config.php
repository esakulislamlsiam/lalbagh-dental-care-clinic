<?php
declare(strict_types=1);

/**
 * Lalbagh Dental Care & Clinic - Central Configuration
 */

date_default_timezone_set('Asia/Dhaka');

if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
    session_start();
}

if (PHP_SAPI !== 'cli' && isset($_GET['lang']) && in_array($_GET['lang'], ['bn', 'en'], true)) {
    $_SESSION['ldc_lang'] = $_GET['lang'];
    setcookie('ldc_lang', $_GET['lang'], [
        'expires'  => time() + (86400 * 30),
        'path'     => '/',
        'samesite' => 'Lax',
    ]);
}

$exportLang = getenv('LDC_EXPORT_LANG');
$currentLang = ($exportLang && in_array($exportLang, ['bn', 'en'], true))
    ? $exportLang
    : ($_SESSION['ldc_lang'] ?? ($_COOKIE['ldc_lang'] ?? 'bn'));
if (!in_array($currentLang, ['bn', 'en'], true)) {
    $currentLang = 'bn';
}

define('APP_LANG', $currentLang);
define('BASE_PATH', dirname(__DIR__));
define('STORAGE_DIR', BASE_PATH . DIRECTORY_SEPARATOR . 'storage');

if (!defined('STATIC_EXPORT')) {
    define('STATIC_EXPORT', getenv('LDC_STATIC_EXPORT') === '1');
}

const CLINIC_CONFIG = [
    'brand_bn'          => 'লালবাগ ডেন্টাল কেয়ার ও ক্লিনিক',
    'brand_en'          => 'Lalbagh Dental Care & Clinic',
    'tagline_bn'        => 'পুরান ঢাকার বিশ্বস্ত ডেন্টাল, OPG এক্স-রে ও ফ্যামিলি ক্লিনিক',
    'tagline_en'        => 'Trusted Dental, OPG X-Ray & Family Clinic in Old Dhaka',
    'clinic_info_bn'    => 'লালবাগ শাহী মসজিদের দক্ষিণ পাশে কালাচাঁন টাওয়ারের ২য় তলায় এক ছাদের নিচেই দাঁতের ডিজিটাল OPG এক্স-রে, বাঁকা দাঁতের ব্রেসেস, ব্যথামুক্ত ডিভাইস খতনা, গাইনি, শিশু, মেডিসিন ও চর্ম-যৌন রোগের নির্ভরযোগ্য চিকিৎসা দেওয়া হয়।',
    'clinic_info_en'    => 'Located at 2nd Floor, Kalachan Tower (south of Lalbagh Shahi Mosque), we offer digital OPG dental X-ray, braces alignment, bloodless device circumcision, gynecology, pediatric, medicine, and skin care under one roof.',
    'phone_primary'     => '01711270278',
    'phone_primary_fmt' => '01711-270278',
    'phone_primary_bn'  => '০১৭১১-২৭০২৭৮',
    'phone_sec'         => '01977220330',
    'phone_sec_fmt'     => '01977-220330',
    'phone_sec_bn'      => '০১৯৭৭-২২০৩৩০',
    'whatsapp_intl'     => '8801711270278',
    'address_bn'        => 'কালাচাঁন টাওয়ারের ২য় তলা, লালবাগ শাহী মসজিদের দক্ষিণ পাশে, পোস্তার ঢাল, পুরাতন ঢাকা (লালবাগ কেল্লার মোড়ের কাছে)',
    'address_en'        => '2nd Floor, Kalachan Tower, South of Lalbagh Shahi Mosque, Postar Dhal, Old Dhaka (Near Lalbagh Fort Crossing)',
    'hours_bn'          => 'প্রতিদিন সকাল ১০টা – রাত ১০টা',
    'hours_en'          => 'Open Daily: 10:00 AM – 10:00 PM',
    'open_hour'         => 10,
    'close_hour'        => 22,
    'admin_password'    => 'lalbagh@270278',
    'doctor_portrait'   => 'assets/images/doctor-portrait.jpg',
    'clinic_banner'     => 'assets/images/clinic-banner.jpg',
    'teeth_before'      => 'assets/images/teeth-before.jpg',
    'teeth_after'       => 'assets/images/teeth-after.jpg',
];
