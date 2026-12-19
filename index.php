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
$faqs        = get_clinic_faqs();
$portrait    = asset_url(CLINIC_CONFIG['doctor_portrait']);
$bannerImg   = asset_url(CLINIC_CONFIG['clinic_banner']);
$teethBefore = asset_url(CLINIC_CONFIG['teeth_before']);
$teethAfter  = asset_url(CLINIC_CONFIG['teeth_after']);

require __DIR__ . '/includes/header.php';
?>

<!-- ==================== WARM HUMAN HERO ==================== -->
<section class="py-10 lg:py-16 bg-paper border-b border-paperBorder">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 text-xs font-heading font-semibold text-navy bg-blue-50 border border-blue-200 px-3 py-1.5 rounded-md">
                    <i class="fa-solid fa-location-dot text-brickAlert"></i>
                    <span><?= e(t('heroBadge')) ?></span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-heading font-bold text-ink leading-[1.24]">
                    <?= t('heroTitle') ?>
                </h1>

                <p class="text-base sm:text-lg text-inkMuted leading-relaxed max-w-2xl">
                    <?= e(t('heroDesc')) ?>
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                    <div class="bg-white border border-paperBorder rounded-lg p-3.5">
                        <span class="text-[11px] text-inkMuted block"><?= is_bn() ? 'ডিজিটাল এক্স-রে' : 'Digital Imaging' ?></span>
                        <strong class="text-sm font-heading text-ink"><?= is_bn() ? 'ক্লিনিকেই OPG এক্স-রে' : 'In-Clinic OPG X-Ray' ?></strong>
                    </div>
                    <div class="bg-white border border-paperBorder rounded-lg p-3.5">
                        <span class="text-[11px] text-inkMuted block"><?= is_bn() ? 'সুন্নতে খতনা' : 'Circumcision' ?></span>
                        <strong class="text-sm font-heading text-ink"><?= is_bn() ? 'রক্তপাতবিহীন ডিভাইস খতনা' : 'Bloodless Device Method' ?></strong>
                    </div>
                    <div class="bg-white border border-paperBorder rounded-lg p-3.5">
                        <span class="text-[11px] text-inkMuted block"><?= is_bn() ? 'পারিবারিক সেবা' : 'Family Care' ?></span>
                        <strong class="text-sm font-heading text-navy"><?= is_bn() ? 'গাইনি, শিশু ও মেডিসিন' : 'Gyne, Child & Medicine' ?></strong>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="#home-booking" class="inline-flex items-center justify-center gap-2 bg-navy hover:bg-navy-dark text-white font-heading font-semibold text-sm sm:text-base px-6 py-3 rounded-lg transition-colors">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span><?= e(t('heroCtaBook')) ?></span>
                    </a>
                    <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-brickAlert border border-brickAlert/40 font-heading font-semibold text-sm sm:text-base px-5 py-3 rounded-lg transition-colors">
                        <i class="fa-solid fa-phone"></i>
                        <span><?= e(t('heroCtaCall')) ?></span>
                    </a>
                    <a href="<?= e(page_url('track')) ?>" class="inline-flex items-center gap-1.5 text-inkMuted hover:text-navy font-heading font-semibold text-sm px-3 py-2">
                        <span><?= e(t('heroCtaTrack')) ?> →</span>
                    </a>
                </div>
            </div>

            <!-- Candid Real Clinic Portrait Card with Clean Caption Below -->
            <div class="lg:col-span-5">
                <figure class="bg-white border border-paperBorder rounded-xl p-3 shadow-sm max-w-sm mx-auto">
                    <div class="overflow-hidden rounded-lg aspect-[3/4] bg-slate-100">
                        <img src="<?= e($portrait) ?>"
                             alt="<?= e(t('brandName')) ?>"
                             class="w-full h-full object-cover object-top">
                    </div>
                    <figcaption class="pt-3 px-1 pb-1">
                        <strong class="block font-heading text-base text-ink"><?= e(t('doctorTitle')) ?></strong>
                        <span class="block text-xs text-inkMuted mt-0.5"><?= e(t('doctorSubtitle')) ?></span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

<!-- ==================== EDITORIAL NUMBERED SERVICES SECTION ==================== -->
<section id="services" class="py-14 lg:py-16 bg-white border-b border-paperBorder">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-4 lg:sticky lg:top-24 space-y-4">
            <span class="text-xs font-heading font-bold uppercase tracking-wider text-navy"><?= e(t('servicesTag')) ?></span>
            <h2 class="text-2xl sm:text-3xl font-heading font-bold text-ink leading-snug"><?= e(t('servicesHeading')) ?></h2>
            <p class="text-sm text-inkMuted leading-relaxed"><?= e(t('servicesSub')) ?></p>
            <div class="bg-paper border border-paperBorder rounded-xl p-4 space-y-1.5">
                <span class="text-xs text-inkMuted block"><?= is_bn() ? 'সিরিয়াল ও তথ্যের জন্য' : 'Serial & Helpline' ?></span>
                <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="block font-heading font-bold text-base text-brickAlert hover:underline">
                    <?= e(CLINIC_CONFIG['phone_primary_fmt']) ?>
                </a>
                <a href="tel:<?= e(CLINIC_CONFIG['phone_sec']) ?>" class="block font-heading font-bold text-sm text-navy hover:underline">
                    <?= e(CLINIC_CONFIG['phone_sec_fmt']) ?>
                </a>
            </div>
        </div>

        <div class="lg:col-span-8 divide-y divide-paperBorder bg-white border border-paperBorder rounded-xl">
            <?php foreach ($services as $srv):
                $title = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                $desc  = is_bn() ? $srv['desc_bn'] : $srv['desc_en'];
                $tags  = is_bn() ? $srv['tags_bn'] : $srv['tags_en'];
            ?>
                <div class="p-6 sm:p-7 flex flex-col sm:flex-row gap-5 items-start">
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="font-heading font-bold text-sm text-navy"><?= e(is_bn() ? $srv['num'] : str_replace(['০','১','২','৩','৪','৫','৬'], ['0','1','2','3','4','5','6'], $srv['num'])) ?></span>
                        <div class="w-11 h-11 rounded-lg <?= e($srv['icon_cls']) ?> flex items-center justify-center">
                            <i class="<?= e($srv['icon']) ?> text-lg"></i>
                        </div>
                    </div>
                    <div class="flex-1 space-y-2">
                        <h3 class="font-heading font-bold text-lg text-ink"><?= e($title) ?></h3>
                        <p class="text-sm text-inkMuted leading-relaxed"><?= e($desc) ?></p>
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                            <div class="flex flex-wrap gap-1.5">
                                <?php foreach ($tags as $tg): ?>
                                    <span class="text-xs bg-paper border border-paperBorder text-inkMuted px-2.5 py-0.5 rounded"><?= e($tg) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <a href="<?= e(page_url('appointment', ['service' => $srv['id']])) ?>"
                               class="text-xs font-heading font-bold text-navy hover:underline whitespace-nowrap">
                                <?= is_bn() ? 'সিরিয়াল নিন →' : 'Book Serial →' ?>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ==================== REAL CLINICAL BEFORE / AFTER TEETH SLIDER ==================== -->
<section id="results" class="py-14 lg:py-16 bg-paper border-b border-paperBorder">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-heading font-bold uppercase tracking-wider text-navy"><?= e(t('resultsTag')) ?></span>
            <h2 class="text-2xl sm:text-3xl font-heading font-bold text-ink"><?= t('resultsHeading') ?></h2>
            <p class="text-sm text-inkMuted"><?= e(t('resultsSub')) ?></p>
        </div>

        <div class="bg-white rounded-xl p-3 sm:p-4 border border-paperBorder shadow-sm">
            <div id="ba-container" class="ba-container rounded-lg aspect-[16/9] bg-slate-900">
                <!-- AFTER Layer (Bottom / Aligned Teeth) -->
                <div class="ba-after-layer">
                    <img src="<?= e($teethAfter) ?>" alt="<?= is_bn() ? 'চিকিৎসার পরে সুন্দর ও সোজা দাঁত' : 'After orthodontic braces alignment' ?>" class="w-full h-full object-cover">
                    <span class="absolute top-3 right-3 sm:top-4 sm:right-4 bg-clinicGreen text-white font-heading font-bold text-xs px-3 py-1.5 rounded-md shadow">
                        <?= is_bn() ? 'চিকিৎসার পরে (সুন্দর ও সোজা দাঁত)' : 'After Treatment (Aligned Smile)' ?>
                    </span>
                </div>

                <!-- BEFORE Layer (Top / Clipped via clip-path so alignment is pixel-identical) -->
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
            <p class="text-xs text-inkMuted text-center mt-3">
                <?= is_bn() ? 'বাঁকা, উঁচু-নিচু ও ফাঁকা দাঁতের অর্থোডন্টিক্স (ব্রেসেস/ক্লিপ) চিকিৎসার বাস্তব পরিবর্তন' : 'Real orthodontic alignment transformation with braces & clips' ?>
            </p>
        </div>
    </div>
</section>

<!-- ==================== CLINIC BANNER & BUILDING NOTICE ==================== -->
<section class="py-14 bg-white border-b border-paperBorder">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7">
            <div class="bg-paper p-2.5 rounded-xl border border-paperBorder">
                <img src="<?= e($bannerImg) ?>" alt="<?= e(t('brandName')) ?> Banner" class="w-full rounded-lg shadow-sm">
            </div>
        </div>
        <div class="lg:col-span-5 space-y-4">
            <span class="text-xs font-heading font-bold uppercase tracking-wider text-navy">
                <?= is_bn() ? 'ক্লিনিক ভবন বিজ্ঞপ্তি' : 'Clinic Building Notice' ?>
            </span>
            <h2 class="text-2xl font-heading font-bold text-ink">
                <?= is_bn() ? 'ক্লিনিক ভবনে ফ্ল্যাট বিক্রয় তথ্য' : 'Residential Flat Sale Notice' ?>
            </h2>
            <p class="text-sm text-inkMuted">
                <?= is_bn() ? 'ঠিকানা: ২৭৯ জগন্নাথ সাহা রোড, লালবাগ কেল্লার মোড়ের কাছে' : 'Address: 279 Jagannath Saha Road, Near Lalbagh Fort Crossing' ?>
            </p>
            <ul class="space-y-2 text-sm text-inkMuted">
                <li><i class="fa-solid fa-check text-clinicGreen mr-2"></i><?= is_bn() ? 'রাজউকের প্ল্যান অনুযায়ী নির্মাণ করা' : 'Constructed per RAJUK approved plan' ?></li>
                <li><i class="fa-solid fa-check text-clinicGreen mr-2"></i><?= is_bn() ? 'সপ্তম তলার সামনের অংশে ১টি ফ্ল্যাট' : '1 Front-side Flat on 7th Floor' ?></li>
                <li><i class="fa-solid fa-check text-clinicGreen mr-2"></i><?= is_bn() ? 'তৃতীয় তলার সামনে ও পিছনে ২টি ফ্ল্যাট' : '2 Flats (Front & Back) on 3rd Floor' ?></li>
                <li><i class="fa-solid fa-check text-clinicGreen mr-2"></i><?= is_bn() ? 'নিচ তলার পিছনের অংশে ১টি ফ্ল্যাট' : '1 Back-side Flat on Ground Floor' ?></li>
                <li><i class="fa-solid fa-check text-clinicGreen mr-2"></i><?= is_bn() ? 'প্রতিটি ফ্ল্যাটে সরকারি গ্যাস লাইন আছে' : 'Government gas line in every flat' ?></li>
            </ul>
            <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="inline-flex items-center gap-2 bg-navy hover:bg-navy-dark text-white font-heading font-semibold text-sm px-5 py-2.5 rounded-lg">
                <i class="fa-solid fa-phone"></i>
                <span><?= is_bn() ? 'বিস্তারিত জানতে: 01711-270278' : 'Call for Details: 01711-270278' ?></span>
            </a>
        </div>
    </div>
</section>

<!-- ==================== PAPER-SLIP APPOINTMENT BOOKING ==================== -->
<section id="home-booking" class="py-14 bg-paper border-b border-paperBorder">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php require __DIR__ . '/includes/booking_widget.php'; ?>
    </div>
</section>

<!-- ==================== CLEAN LINED FAQ ==================== -->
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
