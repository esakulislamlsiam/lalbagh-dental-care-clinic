<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage  = 'home';
$pageTitle   = t('brandName') . ' | ' . t('brandSub');
$services    = get_clinic_services();
$sliders     = get_clinic_sliders();
$faqs        = get_clinic_faqs();
$portrait    = asset_url((string) clinic_cfg('doctor_portrait', CLINIC_CONFIG['doctor_portrait']));
$bannerImg   = asset_url((string) clinic_cfg('clinic_banner', CLINIC_CONFIG['clinic_banner']));
$teethBefore = asset_url(CLINIC_CONFIG['teeth_before']);
$teethAfter  = asset_url(CLINIC_CONFIG['teeth_after']);
$phonePrim   = (string) clinic_cfg('phone_primary', CLINIC_CONFIG['phone_primary']);
$phonePrimF  = (string) clinic_cfg('phone_primary_fmt', CLINIC_CONFIG['phone_primary_fmt']);
$phoneSec    = (string) clinic_cfg('phone_sec', CLINIC_CONFIG['phone_sec']);
$phoneSecF   = (string) clinic_cfg('phone_sec_fmt', CLINIC_CONFIG['phone_sec_fmt']);
$waIntl      = (string) clinic_cfg('whatsapp_intl', CLINIC_CONFIG['whatsapp_intl']);
$addressText = is_bn() ? (string) clinic_cfg('address_bn', CLINIC_CONFIG['address_bn']) : (string) clinic_cfg('address_en', CLINIC_CONFIG['address_en']);
$hoursText   = is_bn() ? (string) clinic_cfg('hours_bn', CLINIC_CONFIG['hours_bn']) : (string) clinic_cfg('hours_en', CLINIC_CONFIG['hours_en']);

require __DIR__ . '/includes/header.php';
?>

<!-- ==================== ১. ডায়নামিক ব্যানার স্লাইডার (আসবে যাবে) ==================== -->
<section class="bg-paper border-b border-paperBorder py-8 lg:py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div id="ldc-hero-slider" class="hero-slider-viewport bg-white rounded-2xl border border-paperBorder shadow-sm p-5 sm:p-8 lg:p-10">
            <?php foreach ($sliders as $idx => $sl):
                $badge = is_bn() ? ($sl['badge_bn'] ?? '') : ($sl['badge_en'] ?? '');
                $title = is_bn() ? ($sl['title_bn'] ?? '') : ($sl['title_en'] ?? '');
                $sub   = is_bn() ? ($sl['subtitle_bn'] ?? '') : ($sl['subtitle_en'] ?? '');
                $cta   = is_bn() ? ($sl['cta_bn'] ?? t('heroCtaBook')) : ($sl['cta_en'] ?? t('heroCtaBook'));
                $link  = $sl['cta_link'] ?? '#home-booking';
                $img   = asset_url((string) ($sl['image'] ?? 'assets/images/clinic-banner.jpg'));
            ?>
                <div class="hero-slide <?= $idx === 0 ? 'is-active' : '' ?>" data-slide-index="<?= $idx ?>">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                        <div class="lg:col-span-7 space-y-5">
                            <?php if ($badge !== ''): ?>
                                <div class="inline-flex items-center gap-2 text-xs font-heading font-semibold text-navy bg-blue-50 border border-blue-200 px-3 py-1.5 rounded-md">
                                    <i class="fa-solid fa-location-dot text-brickAlert"></i>
                                    <span><?= e($badge) ?></span>
                                </div>
                            <?php endif; ?>

                            <h1 class="text-2xl sm:text-4xl lg:text-[2.6rem] font-heading font-bold text-ink leading-[1.22]">
                                <?= e($title) ?>
                            </h1>

                            <p class="text-sm sm:text-base lg:text-lg text-inkMuted leading-relaxed">
                                <?= e($sub) ?>
                            </p>

                            <div class="flex flex-wrap items-center gap-3 pt-1">
                                <a href="<?= e($link) ?>" class="inline-flex items-center justify-center gap-2 bg-navy hover:bg-navy-dark text-white font-heading font-semibold text-sm sm:text-base px-5 py-3 rounded-lg transition-colors">
                                    <i class="fa-regular fa-calendar-check"></i>
                                    <span><?= e($cta) ?></span>
                                </a>
                                <a href="https://wa.me/<?= e($waIntl) ?>" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center justify-center gap-2 bg-clinicGreen hover:bg-clinicGreen-dark text-white font-heading font-semibold text-sm sm:text-base px-5 py-3 rounded-lg transition-colors">
                                    <i class="fa-brands fa-whatsapp text-lg"></i>
                                    <span><?= e(t('heroCtaWa')) ?></span>
                                </a>
                                <a href="tel:<?= e($phonePrim) ?>" class="inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-brickAlert border border-brickAlert/40 font-heading font-semibold text-sm sm:text-base px-4 py-3 rounded-lg transition-colors">
                                    <i class="fa-solid fa-phone"></i>
                                    <span><?= e($phonePrimF) ?></span>
                                </a>
                            </div>
                        </div>

                        <div class="lg:col-span-5">
                            <div class="overflow-hidden rounded-xl border border-paperBorder bg-slate-100 aspect-[4/3] lg:aspect-[5/4]">
                                <img src="<?= e($img) ?>" alt="<?= e($title) ?>" class="w-full h-full object-cover object-top">
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Slider Controls -->
            <?php if (count($sliders) > 1): ?>
                <div class="mt-6 pt-4 border-t border-paperBorder flex items-center justify-between gap-4">
                    <div class="flex items-center gap-2" role="tablist" aria-label="Slider Pagination">
                        <?php foreach ($sliders as $idx => $_sl): ?>
                            <button type="button" class="slider-dot <?= $idx === 0 ? 'is-active' : '' ?>"
                                    data-slide-dot="<?= $idx ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
                        <?php endforeach; ?>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="slider-prev" aria-label="Previous slide"
                                class="w-9 h-9 rounded-lg border border-paperBorder bg-paper hover:bg-slate-200 text-ink flex items-center justify-center">
                            <i class="fa-solid fa-chevron-left text-xs"></i>
                        </button>
                        <button type="button" id="slider-next" aria-label="Next slide"
                                class="w-9 h-9 rounded-lg border border-paperBorder bg-paper hover:bg-slate-200 text-ink flex items-center justify-center">
                            <i class="fa-solid fa-chevron-right text-xs"></i>
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ==================== ২. হোম-এ ক্লিনিকের সম্পূর্ণ ইনফো ==================== -->
<section id="clinic-info" class="py-12 lg:py-16 bg-white border-b border-paperBorder">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-5">
            <figure class="bg-paper border border-paperBorder rounded-xl p-3 max-w-sm mx-auto">
                <div class="overflow-hidden rounded-lg aspect-[3/4] bg-white">
                    <img src="<?= e($portrait) ?>" alt="<?= e(t('brandName')) ?>" class="w-full h-full object-cover object-top">
                </div>
                <figcaption class="pt-3 px-1 pb-1">
                    <strong class="block font-heading text-base text-ink"><?= e(t('doctorTitle')) ?></strong>
                    <span class="block text-xs text-inkMuted mt-0.5"><?= e(t('doctorSubtitle')) ?></span>
                </figcaption>
            </figure>
        </div>

        <div class="lg:col-span-7 space-y-5">
            <div>
                <span class="text-xs font-heading font-bold uppercase tracking-wider text-clinicGreen"><?= e(t('clinicInfoTag')) ?></span>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-ink mt-1"><?= e(t('clinicInfoHead')) ?></h2>
            </div>

            <p class="text-base text-inkMuted leading-relaxed">
                <?= e(t('clinicInfo')) ?>
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-paper border border-paperBorder rounded-xl p-5 text-sm">
                <div>
                    <span class="text-xs font-bold text-navy block mb-1"><?= is_bn() ? 'ক্লিনিকের ঠিকানা' : 'Clinic Address' ?></span>
                    <p class="text-ink font-medium leading-relaxed"><?= e($addressText) ?></p>
                </div>
                <div class="space-y-2">
                    <div>
                        <span class="text-xs font-bold text-navy block mb-0.5"><?= is_bn() ? 'রোগী দেখার সময়' : 'Visiting Hours' ?></span>
                        <p class="text-clinicGreen font-bold"><?= e($hoursText) ?></p>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-navy block mb-0.5"><?= is_bn() ? 'সিরিয়াল ও হেল্পলাইন' : 'Serial & Helpline' ?></span>
                        <p class="font-bold text-ink">
                            <a href="tel:<?= e($phonePrim) ?>" class="text-brickAlert hover:underline"><?= e($phonePrimF) ?></a>
                            <span class="text-slate-400 mx-1">•</span>
                            <a href="tel:<?= e($phoneSec) ?>" class="text-navy hover:underline"><?= e($phoneSecF) ?></a>
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="bg-paper border border-paperBorder rounded-lg p-3.5">
                    <span class="text-[11px] text-inkMuted block"><?= is_bn() ? 'ডিজিটাল এক্স-রে' : 'Digital Imaging' ?></span>
                    <strong class="text-sm font-heading text-ink"><?= is_bn() ? 'ক্লিনিকেই OPG এক্স-রে' : 'In-Clinic OPG X-Ray' ?></strong>
                </div>
                <div class="bg-paper border border-paperBorder rounded-lg p-3.5">
                    <span class="text-[11px] text-inkMuted block"><?= is_bn() ? 'সুন্নতে খতনা' : 'Circumcision' ?></span>
                    <strong class="text-sm font-heading text-ink"><?= is_bn() ? 'রক্তপাতবিহীন ডিভাইস খতনা' : 'Bloodless Device Method' ?></strong>
                </div>
                <div class="bg-paper border border-paperBorder rounded-lg p-3.5">
                    <span class="text-[11px] text-inkMuted block"><?= is_bn() ? 'পারিবারিক সেবা' : 'Family Care' ?></span>
                    <strong class="text-sm font-heading text-navy"><?= is_bn() ? 'গাইনি, শিশু ও মেডিসিন' : 'Gyne, Child & Medicine' ?></strong>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 pt-1">
                <a href="https://wa.me/<?= e($waIntl) ?>" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 bg-clinicGreen hover:bg-clinicGreen-dark text-white font-heading font-semibold text-sm px-5 py-2.5 rounded-lg">
                    <i class="fa-brands fa-whatsapp text-base"></i>
                    <span><?= is_bn() ? 'WhatsApp-এ যোগাযোগ' : 'Chat on WhatsApp' ?></span>
                </a>
                <a href="tel:<?= e($phonePrim) ?>" class="inline-flex items-center gap-2 bg-brickAlert hover:bg-red-800 text-white font-heading font-semibold text-sm px-5 py-2.5 rounded-lg">
                    <i class="fa-solid fa-phone"></i>
                    <span><?= is_bn() ? 'ডিরেক্ট কল: ' . e($phonePrimF) : 'Call Now: ' . e($phonePrimF) ?></span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ==================== ৩. চিকিৎসার বিস্তারিত সেবাসমূহ ==================== -->
<section id="services" class="py-14 lg:py-16 bg-paper border-b border-paperBorder">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-4 lg:sticky lg:top-24 space-y-4">
            <span class="text-xs font-heading font-bold uppercase tracking-wider text-navy"><?= e(t('servicesTag')) ?></span>
            <h2 class="text-2xl sm:text-3xl font-heading font-bold text-ink leading-snug"><?= e(t('servicesHeading')) ?></h2>
            <p class="text-sm text-inkMuted leading-relaxed"><?= e(t('servicesSub')) ?></p>
            <div class="bg-white border border-paperBorder rounded-xl p-4 space-y-2">
                <span class="text-xs text-inkMuted block"><?= is_bn() ? 'সরাসরি কল ও WhatsApp' : 'Direct Call & WhatsApp' ?></span>
                <a href="tel:<?= e($phonePrim) ?>" class="block font-heading font-bold text-base text-brickAlert hover:underline">
                    <i class="fa-solid fa-phone mr-1.5"></i><?= e($phonePrimF) ?>
                </a>
                <a href="https://wa.me/<?= e($waIntl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-heading font-bold text-sm text-clinicGreen hover:underline">
                    <i class="fa-brands fa-whatsapp"></i><?= is_bn() ? 'WhatsApp মেসেজ করুন' : 'Send WhatsApp Message' ?>
                </a>
            </div>
        </div>

        <div class="lg:col-span-8 divide-y divide-paperBorder bg-white border border-paperBorder rounded-xl">
            <?php foreach ($services as $srv):
                $title   = is_bn() ? ($srv['title_bn'] ?? '') : ($srv['title_en'] ?? '');
                $desc    = is_bn() ? ($srv['desc_bn'] ?? '') : ($srv['desc_en'] ?? '');
                $details = is_bn() ? ($srv['details_bn'] ?? '') : ($srv['details_en'] ?? '');
                $tags    = is_bn() ? ($srv['tags_bn'] ?? []) : ($srv['tags_en'] ?? []);
            ?>
                <div class="p-6 sm:p-7 flex flex-col sm:flex-row gap-5 items-start">
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="font-heading font-bold text-sm text-navy"><?= e($srv['num'] ?? '•') ?></span>
                        <div class="w-11 h-11 rounded-lg <?= e($srv['icon_cls'] ?? 'bg-blue-50 text-navy') ?> flex items-center justify-center">
                            <i class="<?= e($srv['icon'] ?? 'fa-solid fa-tooth') ?> text-lg"></i>
                        </div>
                    </div>
                    <div class="flex-1 space-y-2.5">
                        <h3 class="font-heading font-bold text-lg text-ink"><?= e($title) ?></h3>
                        <p class="text-sm text-inkMuted leading-relaxed"><?= e($desc) ?></p>
                        <?php if ($details !== ''): ?>
                            <div class="bg-paper border-l-4 border-navy rounded-r-lg p-3.5 text-xs sm:text-sm text-ink leading-relaxed">
                                <strong class="text-navy"><?= is_bn() ? 'চিকিৎসার বিস্তারিত:' : 'Treatment Details:' ?></strong>
                                <?= e($details) ?>
                            </div>
                        <?php endif; ?>
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                            <div class="flex flex-wrap gap-1.5">
                                <?php foreach ($tags as $tg): ?>
                                    <span class="text-xs bg-paper border border-paperBorder text-inkMuted px-2.5 py-0.5 rounded"><?= e($tg) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="<?= e(page_url('appointment', ['service' => $srv['id'] ?? ''])) ?>"
                                   class="text-xs font-heading font-bold text-navy hover:underline whitespace-nowrap">
                                    <?= is_bn() ? 'সিরিয়াল নিন →' : 'Book Serial →' ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ==================== ৪. দাঁতের আগে ও পরের তুলনা স্লাইডার ==================== -->
<section id="results" class="py-14 lg:py-16 bg-white border-b border-paperBorder">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-heading font-bold uppercase tracking-wider text-navy"><?= e(t('resultsTag')) ?></span>
            <h2 class="text-2xl sm:text-3xl font-heading font-bold text-ink"><?= t('resultsHeading') ?></h2>
            <p class="text-sm text-inkMuted"><?= e(t('resultsSub')) ?></p>
        </div>

        <div class="bg-paper rounded-xl p-3 sm:p-4 border border-paperBorder shadow-sm">
            <div id="ba-container" class="ba-container rounded-lg aspect-[16/9] bg-slate-900">
                <div class="ba-after-layer">
                    <img src="<?= e($teethAfter) ?>" alt="<?= is_bn() ? 'চিকিৎসার পরে সুন্দর ও সোজা দাঁত' : 'After orthodontic braces alignment' ?>" class="w-full h-full object-cover">
                    <span class="absolute top-3 right-3 sm:top-4 sm:right-4 bg-clinicGreen text-white font-heading font-bold text-xs px-3 py-1.5 rounded-md shadow">
                        <?= is_bn() ? 'চিকিৎসার পরে (সুন্দর ও সোজা দাঁত)' : 'After Treatment (Aligned Smile)' ?>
                    </span>
                </div>
                <div class="ba-before-layer">
                    <img src="<?= e($teethBefore) ?>" alt="<?= is_bn() ? 'চিকিৎসার আগে বাঁকা-তেড়া দাঁত' : 'Before orthodontic braces alignment' ?>" class="w-full h-full object-cover">
                    <span class="absolute top-3 left-3 sm:top-4 sm:left-4 bg-brickAlert text-white font-heading font-bold text-xs px-3 py-1.5 rounded-md shadow">
                        <?= is_bn() ? 'চিকিৎসার আগে (বাঁকা-তেড়া দাঁত)' : 'Before (Crooked Teeth)' ?>
                    </span>
                </div>
                <div class="ba-divider"></div>
                <div class="ba-handle"><i class="fa-solid fa-arrows-left-right text-sm"></i></div>
                <input type="range" id="ba-slider" min="8" max="92" value="50" aria-label="Before and After Comparison" class="ba-range">
            </div>
        </div>
    </div>
</section>

<!-- ==================== ৫. সিরিয়াল ফরম (WhatsApp ও পূর্বের চিকিৎসার ইতিহাস) ==================== -->
<section id="home-booking" class="py-14 bg-paper border-b border-paperBorder">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php require __DIR__ . '/includes/booking_widget.php'; ?>
    </div>
</section>

<!-- ==================== ৬. সাধারণ প্রশ্ন ==================== -->
<section class="py-14 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <span class="text-xs font-heading font-bold uppercase tracking-wider text-navy">FAQ</span>
            <h2 class="text-2xl sm:text-3xl font-heading font-bold text-ink mt-1">
                <?= is_bn() ? 'রোগীদের সাধারণ প্রশ্ন ও উত্তর' : 'Common Patient Questions' ?>
            </h2>
        </div>
        <div class="bg-paper border border-paperBorder rounded-xl divide-y divide-paperBorder">
            <?php foreach ($faqs as $idx => $faq): ?>
                <div>
                    <button type="button" data-faq-btn class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-heading font-bold text-ink hover:text-navy">
                        <span><?= e(is_bn() ? $faq['q_bn'] : $faq['q_en']) ?></span>
                        <i class="fa-solid fa-chevron-down faq-icon text-xs text-navy transition-transform <?= $idx === 0 ? 'rotate-180' : '' ?>"></i>
                    </button>
                    <div class="px-6 pb-5 text-sm text-inkMuted leading-relaxed <?= $idx === 0 ? '' : 'hidden' ?>">
                        <?= e(is_bn() ? $faq['a_bn'] : $faq['a_en']) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
