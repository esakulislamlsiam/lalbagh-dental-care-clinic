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

<section class="py-12 lg:py-16 bg-paper min-h-[65vh]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div>
            <span class="text-xs font-heading font-bold uppercase tracking-wider text-navy"><?= is_bn() ? 'সিরিয়াল যাচাই' : 'Serial Status' ?></span>
            <h1 class="text-3xl font-heading font-bold text-ink mt-1">
                <?= is_bn() ? 'আপনার সিরিয়ালের অবস্থা দেখুন' : 'Check Your Appointment Status' ?>
            </h1>
            <p class="text-sm text-inkMuted mt-1">
                <?= is_bn() ? 'সিরিয়াল কোড (যেমন: LDC-261219-01) অথবা মোবাইল নম্বর দিয়ে খুঁজুন।' : 'Search with your Serial Code (e.g. LDC-261219-01) or phone number.' ?>
            </p>
        </div>

        <form id="ldc-track-form" method="GET" action="<?= e(page_url('track')) ?>" class="bg-white p-4 rounded-xl border border-paperBorder flex flex-col sm:flex-row gap-3">
            <input type="text" name="q" required value="<?= e($query) ?>"
                   placeholder="<?= is_bn() ? 'সিরিয়াল কোড বা মোবাইল নম্বর...' : 'Serial Code or Phone Number...' ?>"
                   class="flex-1 px-3.5 py-2.5 rounded-lg border border-slate-300 focus:border-navy outline-none">
            <button type="submit" class="bg-navy hover:bg-navy-dark text-white font-heading font-bold text-sm px-6 py-2.5 rounded-lg">
                <?= is_bn() ? 'খুঁজুন' : 'Search' ?>
            </button>
        </form>

        <div id="ldc-track-results" class="space-y-3">
            <?php if (!STATIC_EXPORT && $query !== ''): ?>
                <?php if (empty($results)): ?>
                    <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-xl p-5 text-sm">
                        <?= is_bn() ? 'কোনো সিরিয়াল পাওয়া যায়নি। প্রয়োজনে কল করুন: 01711-270278' : 'No appointment found. Call 01711-270278 for help.' ?>
                    </div>
                <?php else: ?>
                    <?php foreach ($results as $row):
                        $stMeta = status_meta((string) ($row['status'] ?? 'pending'));
                        $slotTxt = $slots[$row['time_slot']][APP_LANG] ?? ($row['time_slot'] ?? '');
                    ?>
                        <div class="bg-white rounded-xl p-5 border border-paperBorder flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <span class="text-xs font-bold text-navy"><?= e($row['serial_code']) ?></span>
                                <h3 class="font-heading font-bold text-lg text-ink mt-0.5"><?= e($row['name']) ?></h3>
                                <p class="text-sm text-inkMuted"><?= e($row['service']) ?> • <?= e($row['date']) ?> (<?= e($slotTxt) ?>)</p>
                            </div>
                            <span class="inline-flex px-3 py-1 rounded text-xs font-bold border <?= e($stMeta['cls']) ?>">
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
