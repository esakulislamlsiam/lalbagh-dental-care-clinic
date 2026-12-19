<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'home';
$pageTitle  = t('brandName') . ' | ' . (is_bn() ? 'পুরান ঢাকা' : 'Old Dhaka');
$services   = get_clinic_services();
$faqs       = get_clinic_faqs();
$portrait   = asset_url(CLINIC_CONFIG['doctor_portrait']);
$bannerImg  = asset_url(CLINIC_CONFIG['clinic_banner']);

require __DIR__ . '/includes/header.php';
?>

<!-- ==================== HERO SECTION ==================== -->
<section class="hero-bg py-12 lg:py-20 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 bg-white border border-blue-200 text-royal font-heading font-semibold text-xs sm:text-sm px-4 py-1.5 rounded-full shadow-sm mb-5">
                    <i class="fa-solid fa-shield-heart text-crimsonAccent"></i>
                    <span><?= e(t('heroBadge')) ?></span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-bold text-gray-900 leading-tight mb-5">
                    <?= t('heroTitle') ?>
                </h1>

                <p class="text-base sm:text-lg text-gray-600 leading-relaxed mb-8 max-w-2xl mx-auto lg:mx-0">
                    <?= e(t('heroDesc')) ?>
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3.5">
                    <a href="#home-booking" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-royal hover:bg-royal-dark text-white font-heading font-semibold text-base px-7 py-3.5 rounded-full shadow-lg hover:shadow-xl transition-all">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span><?= e(t('heroCtaBook')) ?></span>
                    </a>
                    <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-trustGreen hover:bg-trustGreen-dark text-white font-heading font-semibold text-base px-7 py-3.5 rounded-full shadow-md hover:shadow-lg transition-all">
                        <i class="fa-solid fa-phone"></i>
                        <span><?= e(t('heroCtaCall')) ?></span>
                    </a>
                    <a href="<?= e(page_url('track')) ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 text-royal font-heading font-semibold text-sm px-4 py-3 rounded-full hover:bg-white/80 transition-all">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span><?= e(t('heroCtaTrack')) ?></span>
                    </a>
                </div>
            </div>

            <!-- Doctor Studio Portrait Card -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="relative w-full max-w-sm">
                    <div class="absolute -inset-4 bg-gradient-to-tr from-royal/20 via-blue-100 to-emerald-100 rounded-[2.5rem] blur-md opacity-80"></div>
                    <div class="relative bg-white rounded-[2rem] shadow-2xl border border-blue-100 p-3.5">
                        <div class="relative rounded-2xl overflow-hidden bg-iceBlue aspect-[3/4] border border-blue-50">
                            <img src="<?= e($portrait) ?>"
                                 alt="<?= e(t('brandName')) ?>"
                                 class="doctor-portrait w-full h-full object-cover object-top">
                            <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-royal-dark/95 via-royal/70 to-transparent pt-14 pb-4 px-4 text-white text-center">
                                <h3 class="font-heading font-bold text-lg"><?= e(t('doctorTitle')) ?></h3>
                                <p class="text-xs text-blue-100 mt-0.5"><?= e(t('brandName')) ?></p>
                            </div>
                        </div>

                        <div class="absolute -top-3 -left-3 sm:-left-6 bg-white border border-blue-200 shadow-lg rounded-2xl px-3.5 py-2 flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-blue-50 text-royal flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-x-ray text-sm"></i>
                            </div>
                            <span class="font-heading font-bold text-xs text-gray-800"><?= is_bn() ? 'আধুনিক OPG এক্স-রে' : 'Digital OPG X-Ray' ?></span>
                        </div>

                        <div class="absolute -bottom-3 -right-2 sm:-right-5 bg-white border border-emerald-200 shadow-lg rounded-2xl px-3.5 py-2 flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-emerald-50 text-trustGreen flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-user-shield text-sm"></i>
                            </div>
                            <span class="font-heading font-bold text-xs text-gray-800"><?= is_bn() ? 'নিরাপদ কসমেটিক খতনা' : 'Cosmetic Khatna' ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== QUICK TRUST BAR ==================== -->
<section class="relative -mt-6 z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 shadow-md border border-blue-50 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-royal flex items-center justify-center shrink-0"><i class="fa-solid fa-x-ray text-xl"></i></div>
            <span class="font-heading font-bold text-gray-800"><?= is_bn() ? 'আধুনিক OPG এক্স-রে' : 'Modern OPG X-Ray' ?></span>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-md border border-blue-50 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-trustGreen flex items-center justify-center shrink-0"><i class="fa-solid fa-hand-holding-medical text-xl"></i></div>
            <span class="font-heading font-bold text-gray-800"><?= is_bn() ? 'রক্তপাতবিহীন খতনা' : 'Bloodless Circumcision' ?></span>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-md border border-blue-50 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-red-50 text-crimsonAccent flex items-center justify-center shrink-0"><i class="fa-solid fa-baby text-xl"></i></div>
            <span class="font-heading font-bold text-gray-800"><?= is_bn() ? 'গাইনি ও শিশু সেবা' : 'Gynecology & Pediatrics' ?></span>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-md border border-blue-50 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-royal flex items-center justify-center shrink-0"><i class="fa-solid fa-map-location-dot text-xl"></i></div>
            <span class="font-heading font-bold text-gray-800"><?= is_bn() ? 'সহজ লোকেশন: পোস্তার ঢাল' : 'Postar Dhal, Old Dhaka' ?></span>
        </div>
    </div>
</section>

<!-- ==================== 6 CORE SERVICES GRID ==================== -->
<section id="services" class="py-14 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="inline-block bg-iceBlue text-royal font-heading font-semibold text-sm px-4 py-1 rounded-full mb-3"><?= e(t('servicesTag')) ?></span>
            <h2 class="text-3xl sm:text-4xl font-heading font-bold text-gray-900"><?= t('servicesHeading') ?></h2>
            <p class="text-gray-600 mt-3"><?= e(t('servicesSub')) ?></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($services as $srv):
                $title = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                $desc  = is_bn() ? $srv['desc_bn'] : $srv['desc_en'];
                $tags  = is_bn() ? $srv['tags_bn'] : $srv['tags_en'];
            ?>
                <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-100 hover:border-blue-200 transition-all group flex flex-col justify-between">
                    <div>
                        <div class="w-14 h-14 rounded-2xl <?= e($srv['icon_cls']) ?> flex items-center justify-center mb-5 transition-colors">
                            <i class="<?= e($srv['icon']) ?> text-2xl"></i>
                        </div>
                        <h3 class="font-heading font-bold text-xl text-gray-900 mb-2"><?= e($title) ?></h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4"><?= e($desc) ?></p>
                        <div class="flex flex-wrap gap-1.5 mb-5">
                            <?php foreach ($tags as $tg): ?>
                                <span class="text-[11px] bg-iceBlue text-royal font-medium px-2.5 py-0.5 rounded-full"><?= e($tg) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <a href="<?= e(page_url('appointment', ['service' => $srv['id']])) ?>"
                       class="inline-flex items-center gap-1.5 text-royal font-heading font-bold text-sm hover:underline">
                        <span><?= is_bn() ? 'এই সেবায় সিরিয়াল নিন' : 'Book This Service' ?></span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ==================== INTERACTIVE BEFORE / AFTER SHOWCASE ==================== -->
<section id="results" class="py-16 bg-iceBlue">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="inline-block bg-white border border-blue-200 text-royal font-heading font-semibold text-sm px-4 py-1 rounded-full mb-3"><?= e(t('resultsTag')) ?></span>
            <h2 class="text-3xl sm:text-4xl font-heading font-bold text-gray-900"><?= t('resultsHeading') ?></h2>
            <p class="text-gray-600 mt-2 text-sm sm:text-base"><?= e(t('resultsSub')) ?></p>
        </div>

        <div class="bg-white rounded-3xl p-4 sm:p-6 shadow-xl border border-blue-100">
            <div class="ba-container rounded-2xl aspect-[16/9] sm:aspect-[2/1] bg-gray-100">
                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-emerald-50 to-blue-50 relative">
                    <span class="absolute top-3 right-3 sm:top-4 sm:right-4 bg-trustGreen text-white font-heading font-bold text-xs sm:text-sm px-3.5 py-1 rounded-full shadow">
                        <?= is_bn() ? 'চিকিৎসার পরে (সুন্দর ও পরিপাটি হাসি)' : 'After Treatment (Aligned Smile)' ?>
                    </span>
                    <svg viewBox="0 0 600 260" class="w-full h-full max-w-xl px-4" xmlns="http://www.w3.org/2000/svg">
                        <path d="M90 120 Q300 40 510 120 L510 140 L90 140 Z" fill="#F48FB1" opacity="0.65"/>
                        <g fill="#FFFFFF" stroke="#0D47A1" stroke-width="2.5">
                            <rect x="135" y="102" width="44" height="58" rx="10"/>
                            <rect x="183" y="100" width="48" height="62" rx="10"/>
                            <rect x="235" y="98" width="58" height="66" rx="10"/>
                            <rect x="297" y="98" width="58" height="66" rx="10"/>
                            <rect x="359" y="100" width="48" height="62" rx="10"/>
                            <rect x="411" y="102" width="44" height="58" rx="10"/>
                        </g>
                        <path d="M270 72 L274 82 L284 86 L274 90 L270 100 L266 90 L256 86 L266 82 Z" fill="#1B8A5A"/>
                        <path d="M405 68 L408 75 L415 78 L408 81 L405 88 L402 81 L395 78 L402 75 Z" fill="#F59E0B"/>
                    </svg>
                </div>

                <div id="ba-before-layer" class="ba-before bg-gradient-to-br from-rose-50 to-amber-50 flex items-center justify-center">
                    <span class="absolute top-3 left-3 sm:top-4 sm:left-4 bg-crimsonAccent text-white font-heading font-bold text-xs sm:text-sm px-3.5 py-1 rounded-full shadow z-10 whitespace-nowrap">
                        <?= is_bn() ? 'চিকিৎসার আগে (বাঁকা-তেড়া দাঁত)' : 'Before (Crooked Teeth)' ?>
                    </span>
                    <div class="w-full h-full flex items-center justify-center" style="min-width: 100vw; max-width: 960px;">
                        <svg viewBox="0 0 600 260" class="w-full h-full max-w-xl px-4" xmlns="http://www.w3.org/2000/svg">
                            <path d="M90 122 Q300 50 510 122 L510 142 L90 142 Z" fill="#E57373" opacity="0.55"/>
                            <g fill="#FFF9E6" stroke="#8D6E63" stroke-width="2.5">
                                <rect x="132" y="106" width="44" height="54" rx="8" transform="rotate(-14 154 133)"/>
                                <rect x="178" y="92" width="48" height="60" rx="8" transform="rotate(11 202 122)"/>
                                <rect x="234" y="108" width="54" height="62" rx="8" transform="rotate(-9 261 139)"/>
                                <rect x="302" y="96" width="54" height="64" rx="8" transform="rotate(13 329 128)"/>
                                <rect x="364" y="110" width="46" height="56" rx="8" transform="rotate(-12 387 138)"/>
                                <rect x="415" y="98" width="44" height="56" rx="8" transform="rotate(15 437 126)"/>
                            </g>
                        </svg>
                    </div>
                </div>

                <div id="ba-handle" class="ba-handle"><i class="fa-solid fa-arrows-left-right text-sm"></i></div>
                <input type="range" id="ba-slider" min="10" max="90" value="50" aria-label="Before and After Comparison" class="ba-range">
            </div>
        </div>
    </div>
</section>

<!-- ==================== CLINIC BANNER & SPECIAL NOTICE ==================== -->
<section class="py-14 bg-white border-b border-blue-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7">
            <div class="bg-iceBlue p-3 rounded-3xl border border-blue-100 shadow-md">
                <img src="<?= e($bannerImg) ?>" alt="<?= e(t('brandName')) ?> Banner" class="w-full rounded-2xl object-cover shadow-sm">
            </div>
        </div>
        <div class="lg:col-span-5 space-y-4">
            <span class="inline-block bg-blue-50 text-royal font-heading font-semibold text-xs px-3.5 py-1 rounded-full">
                <?= is_bn() ? 'ক্লিনিক তথ্য ও বিশেষ বিজ্ঞপ্তি' : 'Clinic Information & Notice' ?>
            </span>
            <h2 class="text-2xl sm:text-3xl font-heading font-bold text-gray-900">
                <?= is_bn() ? 'ক্লিনিক ভবনে ফ্ল্যাট বিক্রয় তথ্য' : 'Residential Flat Sale Notice' ?>
            </h2>
            <p class="text-sm text-gray-600">
                <?= is_bn() ? 'ঠিকানা: ২৭৯ জগন্নাথ সাহা রোড, লালবাগ কেল্লার মোড়ের কাছে' : 'Location: 279 Jagannath Saha Road, Near Lalbagh Fort Crossing' ?>
            </p>
            <ul class="space-y-2 text-sm text-gray-700">
                <li><i class="fa-solid fa-check text-trustGreen mr-2"></i><?= is_bn() ? 'রাজউকের প্ল্যান অনুযায়ী নির্মাণ করা' : 'Constructed per RAJUK approved plan' ?></li>
                <li><i class="fa-solid fa-check text-trustGreen mr-2"></i><?= is_bn() ? 'সপ্তম তলার সামনের অংশে ১টি ফ্ল্যাট' : '1 Front-side Flat on 7th Floor' ?></li>
                <li><i class="fa-solid fa-check text-trustGreen mr-2"></i><?= is_bn() ? 'তৃতীয় তলার সামনে ও পিছনে ২টি ফ্ল্যাট' : '2 Flats (Front & Back) on 3rd Floor' ?></li>
                <li><i class="fa-solid fa-check text-trustGreen mr-2"></i><?= is_bn() ? 'নিচ তলার পিছনের অংশে ১টি ফ্ল্যাট' : '1 Back-side Flat on Ground Floor' ?></li>
                <li><i class="fa-solid fa-check text-trustGreen mr-2"></i><?= is_bn() ? 'প্রতিটি ফ্ল্যাটে সরকারি গ্যাস লাইন আছে' : 'Government gas line connected in every flat' ?></li>
            </ul>
            <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="inline-flex items-center gap-2 bg-royal text-white font-heading font-semibold text-sm px-5 py-2.5 rounded-full shadow">
                <i class="fa-solid fa-phone"></i>
                <span><?= is_bn() ? 'বিস্তারিত জানতে কল: 01711-270278' : 'Call for Details: 01711-270278' ?></span>
            </a>
        </div>
    </div>
</section>

<!-- ==================== SMART APPOINTMENT BOOKING ==================== -->
<section id="home-booking" class="py-16 bg-iceBlue">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php require __DIR__ . '/includes/booking_widget.php'; ?>
    </div>
</section>

<!-- ==================== FAQ ACCORDION ==================== -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <span class="inline-block bg-iceBlue text-royal font-heading font-semibold text-xs px-4 py-1 rounded-full mb-3">FAQ</span>
            <h2 class="text-3xl font-heading font-bold text-gray-900">
                <?= is_bn() ? 'সাধারণ <span class="text-royal">প্রশ্ন ও উত্তর</span>' : 'Frequently Asked <span class="text-royal">Questions</span>' ?>
            </h2>
        </div>
        <div class="space-y-3">
            <?php foreach ($faqs as $idx => $faq): ?>
                <div class="bg-iceBlue rounded-2xl border border-blue-100 overflow-hidden">
                    <button type="button" data-faq-btn class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-heading font-bold text-gray-900 hover:text-royal">
                        <span><?= e(is_bn() ? $faq['q_bn'] : $faq['q_en']) ?></span>
                        <i class="fa-solid fa-chevron-down faq-icon text-royal transition-transform <?= $idx === 0 ? 'rotate-180' : '' ?>"></i>
                    </button>
                    <div class="px-6 pb-5 text-sm text-gray-700 leading-relaxed <?= $idx === 0 ? '' : 'hidden' ?>">
                        <?= e(is_bn() ? $faq['a_bn'] : $faq['a_en']) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
