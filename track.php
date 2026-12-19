<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'track';
$pageTitle  = t('navTrack') . ' | ' . t('brandName');

$query   = trim((string) ($_GET['q'] ?? ''));
$results = (!STATIC_EXPORT && $query !== '') ? find_appointments_by_query($query) : [];
$slots   = get_time_slots();

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-20 bg-iceBlue min-h-[65vh]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center space-y-2">
            <span class="inline-block bg-white border border-blue-200 text-royal font-heading font-semibold text-xs px-4 py-1 rounded-full">
                <?= is_bn() ? 'লাইভ সিরিয়াল যাচাই' : 'Live Serial Verification' ?>
            </span>
            <h1 class="text-3xl sm:text-4xl font-heading font-bold text-gray-900">
                <?= is_bn() ? 'আপনার <span class="text-royal">সিরিয়াল স্ট্যাটাস</span> দেখুন' : 'Check Your <span class="text-royal">Appointment Status</span>' ?>
            </h1>
            <p class="text-sm text-gray-600">
                <?= is_bn() ? 'সিরিয়াল কোড (যেমন: LDC-261219-01) অথবা মোবাইল নম্বর দিয়ে খুঁজুন।' : 'Search with your Serial Code (e.g. LDC-261219-01) or phone number.' ?>
            </p>
        </div>

        <form id="ldc-track-form" method="GET" action="<?= e(page_url('track')) ?>" class="bg-white p-4 sm:p-6 rounded-3xl shadow-md border border-blue-100 flex flex-col sm:flex-row gap-3">
            <input type="text" name="q" required value="<?= e($query) ?>"
                   placeholder="<?= is_bn() ? 'সিরিয়াল কোড বা মোবাইল নম্বর লিখুন...' : 'Serial Code or Phone Number...' ?>"
                   class="flex-1 px-4 py-3.5 rounded-xl border border-gray-300 focus:border-royal outline-none">
            <button type="submit" class="bg-royal hover:bg-royal-dark text-white font-heading font-bold px-7 py-3.5 rounded-xl shadow flex items-center justify-center gap-2">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span><?= is_bn() ? 'খুঁজুন' : 'Search' ?></span>
            </button>
        </form>

        <div id="ldc-track-results" class="space-y-4">
            <?php if (!STATIC_EXPORT && $query !== ''): ?>
                <?php if (empty($results)): ?>
                    <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl p-6 text-center text-sm">
                        <?= is_bn() ? 'কোনো সিরিয়াল পাওয়া যায়নি। প্রয়োজনে কল করুন: 01711-270278' : 'No appointment found. Call 01711-270278 for help.' ?>
                    </div>
                <?php else: ?>
                    <?php foreach ($results as $row):
                        $stMeta = status_meta((string) ($row['status'] ?? 'pending'));
                        $slotTxt = $slots[$row['time_slot']][APP_LANG] ?? ($row['time_slot'] ?? '');
                    ?>
                        <div class="bg-white rounded-3xl p-6 shadow-sm border border-blue-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <span class="text-xs font-bold bg-iceBlue text-royal px-3 py-1 rounded-full"><?= e($row['serial_code']) ?></span>
                                <h3 class="font-heading font-bold text-lg mt-2"><?= e($row['name']) ?></h3>
                                <p class="text-sm text-gray-600"><?= e($row['service']) ?> • <?= e($row['date']) ?> (<?= e($slotTxt) ?>)</p>
                            </div>
                            <span class="inline-flex px-3.5 py-1.5 rounded-full text-xs font-bold border <?= e($stMeta['cls']) ?>">
                                <?= e(is_bn() ? $stMeta['bn'] : $stMeta['en']) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
