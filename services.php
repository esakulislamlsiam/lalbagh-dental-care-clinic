<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'services';
$pageTitle  = t('navServices') . ' | ' . t('brandName');
$services   = get_clinic_services();

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-20 bg-iceBlue">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="inline-block bg-white border border-blue-200 text-royal font-heading font-semibold text-xs px-4 py-1 rounded-full mb-3"><?= e(t('servicesTag')) ?></span>
            <h1 class="text-3xl sm:text-4xl font-heading font-bold text-gray-900"><?= t('servicesHeading') ?></h1>
            <p class="text-gray-600 mt-2 text-sm sm:text-base"><?= e(t('servicesSub')) ?></p>
        </div>

        <div class="max-w-3xl mx-auto mb-10 space-y-4">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input id="service-search-input" type="search"
                       placeholder="<?= is_bn() ? 'সেবা বা রোগের নাম লিখুন (যেমন: OPG, খতনা, গাইনি, দাঁত)...' : 'Search service (e.g. OPG, braces, gynecology)...' ?>"
                       class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-white border border-blue-200 shadow-sm focus:border-royal outline-none text-sm">
            </div>
            <div class="flex flex-wrap justify-center gap-2">
                <button type="button" data-filter-cat="all" class="px-4 py-2 rounded-full text-xs sm:text-sm font-heading font-semibold bg-royal text-white shadow-sm">
                    <?= is_bn() ? 'সকল সেবা' : 'All Services' ?>
                </button>
                <?php foreach ($services as $srv): ?>
                    <button type="button" data-filter-cat="<?= e($srv['id']) ?>" class="px-4 py-2 rounded-full text-xs sm:text-sm font-heading font-semibold bg-white text-gray-700 border border-blue-100">
                        <?= e(is_bn() ? $srv['title_bn'] : $srv['title_en']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($services as $srv):
                $title = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                $desc  = is_bn() ? $srv['desc_bn'] : $srv['desc_en'];
                $tags  = is_bn() ? $srv['tags_bn'] : $srv['tags_en'];
                $kw    = $title . ' ' . $desc . ' ' . implode(' ', $tags) . ' ' . $srv['title_bn'] . ' ' . $srv['title_en'];
            ?>
                <div data-service-card data-category="<?= e($srv['id']) ?>" data-keywords="<?= e($kw) ?>"
                     class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-xl border border-blue-50 transition-all group flex flex-col justify-between">
                    <div>
                        <div class="w-14 h-14 rounded-2xl <?= e($srv['icon_cls']) ?> flex items-center justify-center mb-5 transition-colors">
                            <i class="<?= e($srv['icon']) ?> text-2xl"></i>
                        </div>
                        <h2 class="font-heading font-bold text-xl text-gray-900 mb-2"><?= e($title) ?></h2>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4"><?= e($desc) ?></p>
                        <div class="flex flex-wrap gap-1.5 mb-5">
                            <?php foreach ($tags as $tg): ?>
                                <span class="text-xs bg-iceBlue text-royal px-2.5 py-1 rounded-full font-medium"><?= e($tg) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <a href="<?= e(page_url('appointment', ['service' => $srv['id']])) ?>"
                       class="inline-flex items-center justify-center gap-2 bg-royal hover:bg-royal-dark text-white font-heading font-semibold text-sm px-5 py-2.5 rounded-full transition-all">
                        <span><?= is_bn() ? 'সিরিয়াল নিন' : 'Book Serial' ?></span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
