<?php
declare(strict_types=1);

$activePage = $activePage ?? 'home';
$pageTitle  = $pageTitle ?? (t('brandName') . ' | ' . t('brandSub'));
$status     = get_clinic_status();
$isStatic   = STATIC_EXPORT;
$phonePrim  = (string) clinic_cfg('phone_primary', CLINIC_CONFIG['phone_primary']);
$phonePrimF = (string) clinic_cfg('phone_primary_fmt', CLINIC_CONFIG['phone_primary_fmt']);
$phoneSec   = (string) clinic_cfg('phone_sec', CLINIC_CONFIG['phone_sec']);
$phoneSecF  = (string) clinic_cfg('phone_sec_fmt', CLINIC_CONFIG['phone_sec_fmt']);
$waIntl     = (string) clinic_cfg('whatsapp_intl', CLINIC_CONFIG['whatsapp_intl']);
?>
<!DOCTYPE html>
<html lang="<?= e(APP_LANG) ?>" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e(t('brandName') . ' — ' . t('heroDesc')) ?>">

    <link rel="icon" type="image/png" href="<?= e(asset_url('assets/images/logo.png')) ?>">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        paper: '#F7F8FA',
                        paperBorder: '#E2E6ED',
                        navy: {
                            DEFAULT: '#0B3B82',
                            dark: '#072A5E',
                        },
                        clinicGreen: {
                            DEFAULT: '#146B45',
                            dark: '#0F5234',
                        },
                        brickAlert: '#B91C1C',
                        ink: '#1A202C',
                        inkMuted: '#4A5568',
                    }
                }
            }
        }
    </script>

    <style>
        body.lang-bn { font-family: 'Noto Sans Bengali', 'Hind Siliguri', sans-serif; color: #1A202C; }
        body.lang-bn h1, body.lang-bn h2, body.lang-bn h3, body.lang-bn h4, body.lang-bn .font-heading { font-family: 'Hind Siliguri', sans-serif; }
        body.lang-en { font-family: 'Inter', sans-serif; color: #1A202C; }
        body.lang-en h1, body.lang-en h2, body.lang-en h3, body.lang-en h4, body.lang-en .font-heading { font-family: 'Inter', sans-serif; }

        .nav-link { position: relative; transition: color 0.15s ease; }
        .nav-link.active { color: #0B3B82; font-weight: 700; }
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 0;
            right: 0;
            height: 2px;
            background: #0B3B82;
        }

        /* Hero Banner Slider */
        .hero-slider-viewport {
            position: relative;
            overflow: hidden;
        }
        .hero-slide {
            display: none;
            animation: slideFade 0.55s ease;
        }
        .hero-slide.is-active {
            display: block;
        }
        @keyframes slideFade {
            from { opacity: 0.35; transform: translateX(14px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .slider-dot {
            width: 10px;
            height: 10px;
            border-radius: 9999px;
            background: #CBD5E1;
            transition: all 0.25s ease;
            border: 0;
            cursor: pointer;
        }
        .slider-dot.is-active {
            width: 28px;
            background: #0B3B82;
        }

        /* Before / After Photo Comparison Slider */
        .ba-container {
            position: relative;
            width: 100%;
            overflow: hidden;
            user-select: none;
            touch-action: pan-y;
            --pos: 50%;
        }
        .ba-after-layer,
        .ba-before-layer {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }
        .ba-before-layer {
            clip-path: inset(0 calc(100% - var(--pos)) 0 0);
        }
        .ba-divider {
            position: absolute;
            top: 0;
            bottom: 0;
            left: var(--pos);
            width: 3px;
            background: #ffffff;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.4);
            z-index: 15;
            pointer-events: none;
            transform: translateX(-50%);
        }
        .ba-handle {
            position: absolute;
            top: 50%;
            left: var(--pos);
            transform: translate(-50%, -50%);
            width: 42px;
            height: 42px;
            background: #0B3B82;
            color: #ffffff;
            border: 3px solid #ffffff;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            z-index: 20;
            pointer-events: none;
        }
        .ba-range {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: ew-resize;
            z-index: 30;
            margin: 0;
        }

        @media (prefers-reduced-motion: reduce) {
            .hero-slide { animation: none; }
        }

        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; padding: 0 !important; }
            .print-only-card { box-shadow: none !important; border: 2px solid #0B3B82 !important; }
        }
    </style>
</head>
<body class="lang-<?= e(APP_LANG) ?> bg-paper text-ink antialiased pb-20 md:pb-0 flex flex-col min-h-screen"
      data-static-mode="<?= $isStatic ? '1' : '0' ?>"
      data-lang="<?= e(APP_LANG) ?>"
      data-wa-number="<?= e($waIntl) ?>">

    <!-- Top Live Notice + Direct Call & WhatsApp -->
    <div class="bg-navy-dark text-slate-100 text-xs py-2 px-4 no-print">
        <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full <?= $status['open'] ? 'bg-emerald-400' : 'bg-amber-300' ?>"></span>
                <span><?= e(is_bn() ? $status['label_bn'] : $status['label_en']) ?></span>
            </div>
            <div class="hidden sm:flex items-center gap-4">
                <a href="tel:<?= e($phonePrim) ?>" class="font-semibold text-emerald-300 hover:underline">
                    <i class="fa-solid fa-phone mr-1"></i><?= e($phonePrimF) ?>
                </a>
                <span class="text-white/30">•</span>
                <a href="tel:<?= e($phoneSec) ?>" class="font-semibold text-emerald-300 hover:underline"><?= e($phoneSecF) ?></a>
                <span class="text-white/30">•</span>
                <a href="https://wa.me/<?= e($waIntl) ?>" target="_blank" rel="noopener noreferrer" class="font-semibold text-white hover:text-emerald-300">
                    <i class="fa-brands fa-whatsapp text-emerald-400 mr-1"></i>WhatsApp
                </a>
            </div>
        </div>
    </div>

    <!-- Sticky Header Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-sm border-b border-paperBorder no-print">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between py-2.5 sm:py-3 gap-3">
                <a href="<?= e(page_url('home')) ?>" class="flex items-center gap-2.5 sm:gap-3 shrink-0 min-w-0 group">
                    <img src="<?= e(asset_url('assets/images/logo.png')) ?>"
                         alt="<?= e(t('brandName')) ?>"
                         width="44" height="44" decoding="async"
                         class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl object-contain bg-white border border-paperBorder p-0.5 shrink-0 shadow-xs">
                    <div class="leading-tight min-w-0">
                        <span class="block font-heading font-bold text-[13.5px] sm:text-base xl:text-[17px] text-brickAlert whitespace-nowrap"><?= e(t('brandName')) ?></span>
                        <span class="block text-[11px] sm:text-xs text-inkMuted whitespace-nowrap"><?= e(t('brandSub')) ?></span>
                    </div>
                </a>

                <nav class="hidden xl:flex items-center gap-5 font-heading font-semibold text-sm text-inkMuted shrink-0">
                    <a href="<?= e(page_url('home')) ?>" class="nav-link whitespace-nowrap <?= $activePage === 'home' ? 'active' : '' ?> hover:text-navy"><?= e(t('navHome')) ?></a>
                    <a href="<?= e(page_url('home')) ?>#clinic-info" class="nav-link whitespace-nowrap hover:text-navy"><?= is_bn() ? 'ক্লিনিক তথ্য' : 'Clinic Info' ?></a>
                    <a href="<?= e(page_url('services')) ?>" class="nav-link whitespace-nowrap <?= $activePage === 'services' ? 'active' : '' ?> hover:text-navy"><?= is_bn() ? 'চিকিৎসা সেবা' : 'Services' ?></a>
                    <a href="<?= e(page_url('appointment')) ?>" class="nav-link whitespace-nowrap <?= $activePage === 'appointment' ? 'active' : '' ?> hover:text-navy"><?= e(t('navAppointment')) ?></a>
                    <a href="<?= e(page_url('track')) ?>" class="nav-link whitespace-nowrap <?= $activePage === 'track' ? 'active' : '' ?> hover:text-navy"><?= is_bn() ? 'সিরিয়াল যাচাই' : 'Track' ?></a>
                    <a href="<?= e(page_url('contact')) ?>" class="nav-link whitespace-nowrap <?= $activePage === 'contact' ? 'active' : '' ?> hover:text-navy"><?= e(t('navContact')) ?></a>
                </nav>

                <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                    <a href="https://wa.me/<?= e($waIntl) ?>" target="_blank" rel="noopener noreferrer"
                       class="hidden sm:inline-flex items-center gap-1.5 bg-clinicGreen hover:bg-clinicGreen-dark text-white font-heading font-semibold text-xs px-3 py-2 rounded-lg transition-colors whitespace-nowrap">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>WhatsApp</span>
                    </a>
                    <a href="<?= e(lang_switch_url(is_bn() ? 'en' : 'bn', $activePage)) ?>"
                       class="inline-flex items-center gap-1 bg-paper hover:bg-slate-200 text-ink border border-paperBorder font-heading font-semibold text-[11px] sm:text-xs px-2.5 sm:px-3 py-2 rounded-lg transition-colors whitespace-nowrap">
                        <i class="fa-solid fa-globe text-navy"></i>
                        <span><?= is_bn() ? 'EN' : 'বাংলা' ?></span>
                    </a>
                    <a href="<?= e(page_url('appointment')) ?>" class="hidden md:inline-flex items-center gap-1.5 bg-navy hover:bg-navy-dark text-white font-heading font-semibold text-xs sm:text-sm px-3.5 sm:px-4 py-2 rounded-lg transition-colors whitespace-nowrap">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span><?= e(t('navCta')) ?></span>
                    </a>
                    <button id="mobile-menu-btn" type="button" aria-label="Toggle Menu" class="xl:hidden p-2 rounded-lg text-ink hover:bg-paper transition-colors">
                        <i id="menu-icon" class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile & Tablet Dropdown -->
        <div id="mobile-menu" class="hidden xl:hidden bg-white border-t border-paperBorder">
            <div class="px-4 py-3 space-y-1 font-heading font-semibold text-sm">
                <a href="<?= e(page_url('home')) ?>" class="block px-3 py-2.5 rounded-lg hover:bg-paper"><?= e(t('navHome')) ?></a>
                <a href="<?= e(page_url('home')) ?>#clinic-info" class="block px-3 py-2.5 rounded-lg hover:bg-paper"><?= is_bn() ? 'ক্লিনিক তথ্য' : 'Clinic Info' ?></a>
                <a href="<?= e(page_url('services')) ?>" class="block px-3 py-2.5 rounded-lg hover:bg-paper"><?= e(t('navServices')) ?></a>
                <a href="<?= e(page_url('appointment')) ?>" class="block px-3 py-2.5 rounded-lg hover:bg-paper text-navy"><?= e(t('navAppointment')) ?></a>
                <a href="<?= e(page_url('track')) ?>" class="block px-3 py-2.5 rounded-lg hover:bg-paper"><?= e(t('navTrack')) ?></a>
                <a href="<?= e(page_url('contact')) ?>" class="block px-3 py-2.5 rounded-lg hover:bg-paper"><?= e(t('navContact')) ?></a>
                <?php if (!$isStatic): ?>
                    <a href="admin.php" class="block px-3 py-2.5 rounded-lg hover:bg-paper text-clinicGreen text-xs border-t border-paperBorder mt-1 pt-2.5">
                        <i class="fa-solid fa-sliders mr-1"></i><?= is_bn() ? 'ক্লিনিক ড্যাশবোর্ড (CMS)' : 'Clinic CMS Dashboard' ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="flex-grow">
