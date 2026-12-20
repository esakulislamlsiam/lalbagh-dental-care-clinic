<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'services';
$pageTitle  = t('navServices') . ' | ' . t('brandName');
$services   = get_clinic_services();

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-16 bg-paper">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div>
            <span class="text-xs font-heading font-bold uppercase tracking-wider text-navy"><?= e(t('servicesTag')) ?></span>
            <h1 class="text-3xl sm:text-4xl font-heading font-bold text-ink mt-1"><?= e(t('servicesHeading')) ?></h1>
            <p class="text-inkMuted mt-2 text-sm sm:text-base"><?= e(t('servicesSub')) ?></p>
        </div>

        <div class="space-y-4">
            <div class="relative max-w-xl">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input id="service-search-input" type="search"
                       placeholder="<?= is_bn() ? 'সেবা বা রোগের নাম লিখুন (যেমন: OPG, খতনা, গাইনি, দাঁত)...' : 'Search service (e.g. OPG, braces, gynecology)...' ?>"
                       class="w-full pl-10 pr-4 py-3 rounded-lg bg-white border border-paperBorder focus:border-navy outline-none text-sm">
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" data-filter-cat="all" class="px-3.5 py-1.5 rounded-lg text-xs font-heading font-semibold bg-navy text-white">
                    <?= is_bn() ? 'সকল সেবা' : 'All Services' ?>
                </button>
                <?php foreach ($services as $srv): ?>
                    <button type="button" data-filter-cat="<?= e($srv['id'] ?? '') ?>" class="px-3.5 py-1.5 rounded-lg text-xs font-heading font-semibold bg-white text-inkMuted border border-paperBorder">
                        <?= e(is_bn() ? ($srv['title_bn'] ?? '') : ($srv['title_en'] ?? '')) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="bg-white border border-paperBorder rounded-xl divide-y divide-paperBorder">
            <?php foreach ($services as $srv):
                $title   = is_bn() ? ($srv['title_bn'] ?? '') : ($srv['title_en'] ?? '');
                $desc    = is_bn() ? ($srv['desc_bn'] ?? '') : ($srv['desc_en'] ?? '');
                $details = is_bn() ? ($srv['details_bn'] ?? '') : ($srv['details_en'] ?? '');
                $tags    = is_bn() ? ($srv['tags_bn'] ?? []) : ($srv['tags_en'] ?? []);
                $kw      = $title . ' ' . $desc . ' ' . $details . ' ' . implode(' ', $tags);
            ?>
                <div data-service-card data-category="<?= e($srv['id'] ?? '') ?>" data-keywords="<?= e($kw) ?>"
                     class="p-6 sm:p-8 flex flex-col sm:flex-row gap-5 items-start">
                    <div class="w-12 h-12 rounded-lg <?= e($srv['icon_cls'] ?? 'bg-blue-50 text-navy') ?> flex items-center justify-center shrink-0">
                        <i class="<?= e($srv['icon'] ?? 'fa-solid fa-tooth') ?> text-xl"></i>
                    </div>
                    <div class="flex-1 space-y-2.5">
                        <h2 class="font-heading font-bold text-xl text-ink"><?= e($title) ?></h2>
                        <p class="text-sm text-inkMuted leading-relaxed"><?= e($desc) ?></p>
                        <?php if ($details !== ''): ?>
                            <div class="bg-paper border-l-4 border-navy rounded-r-lg p-3.5 text-sm text-ink leading-relaxed">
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
                            <a href="<?= e(page_url('appointment', ['service' => $srv['id'] ?? ''])) ?>"
                               class="inline-flex items-center gap-1.5 bg-navy hover:bg-navy-dark text-white font-heading font-semibold text-xs px-4 py-2 rounded-lg transition-colors">
                                <span><?= is_bn() ? 'সিরিয়াল নিন' : 'Book Serial' ?></span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
