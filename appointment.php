<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'appointment';
$pageTitle  = t('navAppointment') . ' | ' . t('brandName');

$bookedRecord = null;
$errors       = [];

if (!STATIC_EXPORT && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'book_appointment') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = is_bn() ? 'নিরাপত্তা যাচাই ব্যর্থ হয়েছে। আবার চেষ্টা করুন।' : 'Security check failed. Please retry.';
    } else {
        $name     = trim((string) ($_POST['name'] ?? ''));
        $phone    = trim((string) ($_POST['phone'] ?? ''));
        $age      = trim((string) ($_POST['age'] ?? ''));
        $service  = trim((string) ($_POST['service'] ?? ''));
        $date     = trim((string) ($_POST['date'] ?? date('Y-m-d')));
        $timeSlot = trim((string) ($_POST['time_slot'] ?? '10:00-13:00'));
        $notes    = trim((string) ($_POST['notes'] ?? ''));

        if ($name === '') {
            $errors[] = is_bn() ? 'রোগীর নাম আবশ্যক।' : 'Patient name is required.';
        }
        if (!is_valid_bd_phone($phone)) {
            $errors[] = is_bn() ? 'সঠিক ১১ ডিজিটের মোবাইল নম্বর দিন (017XXXXXXXX)।' : 'Valid 11-digit BD phone number is required.';
        }
        if ($age === '') {
            $errors[] = is_bn() ? 'রোগীর বয়স উল্লেখ করুন।' : 'Patient age is required.';
        }

        if (empty($errors)) {
            $bookedRecord = create_appointment([
                'name'      => $name,
                'phone'     => $phone,
                'age'       => $age,
                'service'   => $service,
                'date'      => $date,
                'time_slot' => $timeSlot,
                'notes'     => $notes,
            ]);
        }
    }
}

$slots = get_time_slots();
require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-16 bg-iceBlue">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <?php if (!empty($errors)): ?>
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl p-5 text-sm space-y-1">
                <?php foreach ($errors as $err): ?>
                    <p><i class="fa-solid fa-triangle-exclamation mr-1"></i><?= e($err) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($bookedRecord !== null):
            $slotLabel = $slots[$bookedRecord['time_slot']][APP_LANG] ?? $bookedRecord['time_slot'];
            $waMsg = is_bn()
                ? "আসসালামু আলাইকুম, আমি লালবাগ ডেন্টাল কেয়ার ও ক্লিনিকে সিরিয়াল বুক করেছি।\nসিরিয়াল কোড: {$bookedRecord['serial_code']}\nটোকেন: #{$bookedRecord['token_number']}\nনাম: {$bookedRecord['name']}\nমোবাইল: {$bookedRecord['phone']}\nসেবা: {$bookedRecord['service']}\nতারিখ: {$bookedRecord['date']} ({$slotLabel})"
                : "Assalamu Alaikum, I booked an appointment at Lalbagh Dental Care & Clinic.\nSerial: {$bookedRecord['serial_code']}\nToken: #{$bookedRecord['token_number']}\nPatient: {$bookedRecord['name']}\nPhone: {$bookedRecord['phone']}\nService: {$bookedRecord['service']}\nDate: {$bookedRecord['date']} ({$slotLabel})";
            $waUrl = 'https://wa.me/' . CLINIC_CONFIG['whatsapp_intl'] . '?text=' . rawurlencode($waMsg);
        ?>
            <div class="bg-white rounded-3xl shadow-xl border-2 border-royal/30 p-6 sm:p-10 print-only-card">
                <div class="text-center space-y-3 pb-6 border-b border-dashed border-gray-300">
                    <div class="w-16 h-16 rounded-full bg-emerald-100 text-trustGreen mx-auto flex items-center justify-center text-3xl no-print">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <h1 class="font-heading font-bold text-2xl sm:text-3xl text-royal">
                        <?= is_bn() ? 'সিরিয়াল বুকিং সফল হয়েছে!' : 'Serial Token Confirmed!' ?>
                    </h1>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-6 text-sm">
                    <div class="bg-iceBlue rounded-2xl p-4 border border-blue-100">
                        <span class="text-xs text-gray-500 block"><?= is_bn() ? 'সিরিয়াল কোড' : 'Serial Code' ?></span>
                        <strong class="text-2xl font-heading text-royal"><?= e($bookedRecord['serial_code']) ?></strong>
                    </div>
                    <div class="bg-iceBlue rounded-2xl p-4 border border-blue-100">
                        <span class="text-xs text-gray-500 block"><?= is_bn() ? 'টোকেন নম্বর' : 'Token Number' ?></span>
                        <strong class="text-2xl font-heading text-crimsonAccent">#<?= e(bn_digits(str_pad((string) $bookedRecord['token_number'], 2, '0', STR_PAD_LEFT))) ?></strong>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-xl"><span class="text-gray-500 block text-xs"><?= is_bn() ? 'রোগীর নাম' : 'Patient' ?></span><strong><?= e($bookedRecord['name']) ?></strong></div>
                    <div class="p-3 bg-gray-50 rounded-xl"><span class="text-gray-500 block text-xs"><?= is_bn() ? 'মোবাইল' : 'Phone' ?></span><strong><?= e($bookedRecord['phone']) ?></strong></div>
                    <div class="p-3 bg-gray-50 rounded-xl"><span class="text-gray-500 block text-xs"><?= is_bn() ? 'সেবা' : 'Service' ?></span><strong><?= e($bookedRecord['service']) ?></strong></div>
                    <div class="p-3 bg-gray-50 rounded-xl"><span class="text-gray-500 block text-xs"><?= is_bn() ? 'তারিখ ও সময়' : 'Date & Slot' ?></span><strong><?= e($bookedRecord['date']) ?> • <?= e($slotLabel) ?></strong></div>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2 no-print">
                    <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-trustGreen text-white font-heading font-bold px-6 py-3.5 rounded-xl shadow">
                        <i class="fa-brands fa-whatsapp text-xl"></i>
                        <span><?= is_bn() ? 'WhatsApp-এ কনফার্ম করুন' : 'Confirm on WhatsApp' ?></span>
                    </a>
                    <button type="button" onclick="window.print()"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white border-2 border-royal text-royal font-heading font-semibold px-6 py-3 rounded-xl">
                        <i class="fa-solid fa-print"></i>
                        <span><?= is_bn() ? 'স্লিপ প্রিন্ট করুন' : 'Print Slip' ?></span>
                    </button>
                </div>
            </div>
        <?php else: ?>
            <?php require __DIR__ . '/includes/booking_widget.php'; ?>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
