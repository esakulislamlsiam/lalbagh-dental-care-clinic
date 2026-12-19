<?php
declare(strict_types=1);

$activePage = $activePage ?? 'home';
$pageTitle  = $pageTitle ?? (t('brandName') . ' | ' . (is_bn() ? 'পুরান ঢাকা' : 'Old Dhaka'));
$status     = get_clinic_status();
$isStatic   = STATIC_EXPORT;
?>
<!DOCTYPE html>
<html lang="<?= e(APP_LANG) ?>" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e(t('brandName') . ' — ' . t('heroDesc')) ?>">

    <!-- Google Fonts: Hind Siliguri, Noto Sans Bengali & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        royal: {
                            DEFAULT: '#0D47A1',
                            light: '#1565C0',
                            dark: '#0A357A',
                        },
                        trustGreen: {
                            DEFAULT: '#1B8A5A',
                            dark: '#146B45',
                        },
                        crimsonAccent: {
                            DEFAULT: '#D32F2F',
                            light: '#FFEBEE',
                        },
                        iceBlue: '#F4F8FB',
                    }
                }
            }
        }
    </script>

    <style>
        body.lang-bn { font-family: 'Noto Sans Bengali', 'Hind Siliguri', sans-serif; }
        body.lang-bn h1, body.lang-bn h2, body.lang-bn h3, body.lang-bn h4, body.lang-bn .font-heading { font-family: 'Hind Siliguri', sans-serif; }
        body.lang-en { font-family: 'Inter', sans-serif; }
        body.lang-en h1, body.lang-en h2, body.lang-en h3, body.lang-en h4, body.lang-en .font-heading { font-family: 'Plus Jakarta Sans', sans-serif; }

        .hero-bg {
            background-color: #F4F8FB;
            background-image: radial-gradient(rgba(13, 71, 161, 0.09) 1px, transparent 1px);
            background-size: 24px 24px;
        }

        .nav-link { position: relative; transition: color 0.2s ease; }
        .nav-link.active { color: #0D47A1; font-weight: 700; }
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -7px;
            left: 0;
            right: 0;
            height: 3px;
            background: #0D47A1;
            border-radius: 999px;
        }

        .doctor-portrait {
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .doctor-portrait:hover { transform: scale(1.025); }

        /* Interactive Before / After Comparison Slider */
        .ba-container { position: relative; width: 100%; overflow: hidden; user-select: none; touch-action: pan-y; }
        .ba-before { position: absolute; top: 0; left: 0; height: 100%; width: 50%; overflow: hidden; border-right: 3px solid #fff; box-shadow: 2px 0 12px rgba(0,0,0,0.22); }
        .ba-handle {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            width: 44px; height: 44px; background: #0D47A1; color: #fff; border: 3px solid #fff;
            border-radius: 9999px; display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 14px rgba(13,71,161,0.45); z-index: 20; pointer-events: none;
        }
        .ba-range { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: ew-resize; z-index: 30; margin: 0; }

        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; padding: 0 !important; }
            .print-only-card { box-shadow: none !important; border: 2px solid #0D47A1 !important; }
        }
    </style>
</head>
<body class="lang-<?= e(APP_LANG) ?> bg-white text-gray-800 antialiased pb-20 md:pb-0 flex flex-col min-h-screen"
      data-static-mode="<?= $isStatic ? '1' : '0' ?>"
      data-lang="<?= e(APP_LANG) ?>"
      data-wa-number="<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>">

    <!-- ==================== TOP LIVE STATUS & HOTLINE STRIP ==================== -->
    <div class="bg-royal-dark text-white text-xs py-2 px-4 no-print border-b border-white/10">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-[11px] font-medium <?= e($status['badge_cls']) ?>">
                    <span class="w-2 h-2 rounded-full <?= e($status['dot_cls']) ?>"></span>
                    <span><?= e(is_bn() ? $status['label_bn'] : $status['label_en']) ?></span>
                </span>
            </div>
            <div class="hidden sm:flex items-center gap-4 text-blue-100">
                <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="hover:text-amber-300 transition-colors font-semibold flex items-center gap-1.5">
                    <i class="fa-solid fa-phone-volume text-emerald-300"></i>
                    <span><?= e(CLINIC_CONFIG['phone_primary_fmt']) ?></span>
                </a>
                <span class="text-white/30">|</span>
                <a href="tel:<?= e(CLINIC_CONFIG['phone_sec']) ?>" class="hover:text-amber-300 transition-colors font-semibold">
                    <span><?= e(CLINIC_CONFIG['phone_sec_fmt']) ?></span>
                </a>
            </div>
        </div>
    </div>

    <!-- ==================== STICKY NAVBAR ==================== -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md shadow-sm border-b border-blue-50 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="<?= e(page_url('home')) ?>" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-royal to-royal-light text-white flex items-center justify-center shadow-md group-hover:scale-105 transition-transform shrink-0">
                        <i class="fa-solid fa-tooth text-xl"></i>
                    </div>
                    <div class="leading-tight">
                        <span class="block font-heading font-bold text-base sm:text-xl text-crimsonAccent"><?= e(t('brandName')) ?></span>
                        <span class="block text-xs text-gray-500 font-medium"><?= e(t('brandSub')) ?></span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center space-x-6 font-heading font-semibold text-sm xl:text-[15px] text-gray-700">
                    <a href="<?= e(page_url('home')) ?>" class="nav-link <?= $activePage === 'home' ? 'active' : '' ?> hover:text-royal"><?= e(t('navHome')) ?></a>
                    <a href="<?= e(page_url('services')) ?>" class="nav-link <?= $activePage === 'services' ? 'active' : '' ?> hover:text-royal"><?= e(t('navServices')) ?></a>
                    <a href="<?= e(page_url('home')) ?>#results" class="nav-link hover:text-royal"><?= e(t('navResults')) ?></a>
                    <a href="<?= e(page_url('appointment')) ?>" class="nav-link <?= $activePage === 'appointment' ? 'active' : '' ?> hover:text-royal"><?= e(t('navAppointment')) ?></a>
                    <a href="<?= e(page_url('track')) ?>" class="nav-link <?= $activePage === 'track' ? 'active' : '' ?> hover:text-royal"><?= e(t('navTrack')) ?></a>
                    <a href="<?= e(page_url('contact')) ?>" class="nav-link <?= $activePage === 'contact' ? 'active' : '' ?> hover:text-royal"><?= e(t('navContact')) ?></a>
                </nav>

                <div class="flex items-center gap-2.5">
                    <a href="<?= e(lang_switch_url(is_bn() ? 'en' : 'bn', $activePage)) ?>"
                       class="inline-flex items-center gap-1.5 bg-iceBlue hover:bg-royal hover:text-white text-royal border border-blue-200 font-heading font-semibold text-xs sm:text-sm px-3.5 py-2 rounded-full transition-all shadow-sm">
                        <i class="fa-solid fa-globe text-sm"></i>
                        <span><?= is_bn() ? 'EN' : 'বাংলা' ?></span>
                    </a>
                    <a href="<?= e(page_url('appointment')) ?>" class="hidden md:inline-flex items-center gap-2 bg-royal hover:bg-royal-dark text-white font-heading font-semibold text-sm px-5 py-2.5 rounded-full shadow-md hover:shadow-lg transition-all">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span><?= e(t('navCta')) ?></span>
                    </a>
                    <button id="mobile-menu-btn" type="button" aria-label="Toggle Menu" class="lg:hidden p-2 rounded-xl text-royal hover:bg-iceBlue transition-colors">
                        <i id="menu-icon" class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown -->
        <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-gray-100 shadow-lg">
            <div class="px-4 py-4 space-y-1.5 font-heading font-semibold">
                <a href="<?= e(page_url('home')) ?>" class="block px-4 py-2.5 rounded-xl hover:bg-iceBlue text-gray-800"><?= e(t('navHome')) ?></a>
                <a href="<?= e(page_url('services')) ?>" class="block px-4 py-2.5 rounded-xl hover:bg-iceBlue text-gray-800"><?= e(t('navServices')) ?></a>
                <a href="<?= e(page_url('appointment')) ?>" class="block px-4 py-2.5 rounded-xl hover:bg-iceBlue text-royal"><?= e(t('navAppointment')) ?></a>
                <a href="<?= e(page_url('track')) ?>" class="block px-4 py-2.5 rounded-xl hover:bg-iceBlue text-gray-800"><?= e(t('navTrack')) ?></a>
                <a href="<?= e(page_url('contact')) ?>" class="block px-4 py-2.5 rounded-xl hover:bg-iceBlue text-gray-800"><?= e(t('navContact')) ?></a>
                <?php if (!$isStatic): ?>
                    <a href="admin.php" class="block px-4 py-2.5 rounded-xl hover:bg-iceBlue text-gray-500 text-sm border-t border-gray-100 mt-2 pt-3">
                        <i class="fa-solid fa-lock mr-1"></i> <?= is_bn() ? 'ক্লিনিক অ্যাডমিন' : 'Clinic Admin' ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="flex-grow">
