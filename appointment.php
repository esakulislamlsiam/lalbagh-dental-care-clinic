<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage   = 'appointment';
$pageTitle    = t('navAppointment') . ' | ' . t('brandName');
$bookedRecord = null;
$errors       = [];

if (!STATIC_EXPORT && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'book_appointment') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = is_bn() ? 'নিরাপত্তা যাচাই ব্যর্থ হয়েছে।' : 'Security check failed.';
    } else {
        $name         = trim((string) ($_POST['name'] ?? ''));
        $phone        = trim((string) ($_POST['phone'] ?? ''));
        $waPhone      = trim((string) ($_POST['patient_whatsapp'] ?? ''));
        $age          = trim((string) ($_POST['age'] ?? ''));
        $service      = trim((string) ($_POST['service'] ?? ''));
        $date         = trim((string) ($_POST['date'] ?? date('Y-m-d')));
        $timeSlot     = trim((string) ($_POST['time_slot'] ?? '10:00-13:00'));
        $priorTreat   = (($_POST['prior_treatment'] ?? 'no') === 'yes') ? 'yes' : 'no';
        $priorDetails = trim((string) ($_POST['prior_doctor_details'] ?? ''));
        $notes        = trim((string) ($_POST['notes'] ?? ''));

        if ($name === '') {
            $errors[] = is_bn() ? 'রোগীর নাম আবশ্যক।' : 'Patient name is required.';
        }
        if (!is_valid_bd_phone($phone)) {
            $errors[] = is_bn() ? 'সঠিক ১১ ডিজিটের মোবাইল নম্বর দিন (017XXXXXXXX)।' : 'Valid 11-digit BD phone number is required.';
        }
        if ($waPhone === '') {
            $waPhone = $phone;
        } elseif (!is_valid_bd_phone($waPhone)) {
            $errors[] = is_bn() ? 'সঠিক ১১ ডিজিটের WhatsApp নম্বর দিন।' : 'Valid 11-digit WhatsApp number is required.';
        }
        if ($age === '') {
            $errors[] = is_bn() ? 'রোগীর বয়স উল্লেখ করুন।' : 'Patient age is required.';
        }
        if ($priorTreat === 'yes' && $priorDetails === '') {
            $errors[] = is_bn() ? 'পূর্বে অন্য ডাক্তার দেখিয়ে থাকলে তার সংক্ষিপ্ত বিবরণ লিখুন।' : 'Please enter prior treatment details.';
        }

        if (empty($errors)) {
            $bookedRecord = create_appointment([
                'name'                 => $name,
                'phone'                => $phone,
                'patient_whatsapp'     => $waPhone,
                'age'                  => $age,
                'service'              => $service,
                'date'                 => $date,
                'time_slot'            => $timeSlot,
                'prior_treatment'      => $priorTreat,
                'prior_doctor_details' => $priorDetails,
                'notes'                => $notes,
            ]);
        }
    }
}

$slots  = get_time_slots();
$waIntl = (string) clinic_cfg('whatsapp_intl', CLINIC_CONFIG['whatsapp_intl']);
require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-16 bg-paper">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <?php if (!empty($errors)): ?>
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 text-sm space-y-1">
                <?php foreach ($errors as $err): ?>
                    <p><i class="fa-solid fa-triangle-exclamation mr-1"></i><?= e($err) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($bookedRecord !== null):
            $slotLabel = $slots[$bookedRecord['time_slot']][APP_LANG] ?? $bookedRecord['time_slot'];
            $priorTxtBn = ($bookedRecord['prior_treatment'] ?? 'no') === 'yes' ? 'হ্যাঁ' : 'না';
            $priorTxtEn = ($bookedRecord['prior_treatment'] ?? 'no') === 'yes' ? 'Yes' : 'No';
            $waMsg = is_bn()
                ? "আসসালামু আলাইকুম, আমি লালবাগ ডেন্টাল কেয়ার ও ক্লিনিকে সিরিয়াল বুক করেছি।\nসিরিয়াল কোড: {$bookedRecord['serial_code']}\nটোকেন: #{$bookedRecord['token_number']}\nনাম: {$bookedRecord['name']}\nমোবাইল: {$bookedRecord['phone']}\nWhatsApp: {$bookedRecord['patient_whatsapp']}\nসেবা: {$bookedRecord['service']}\nতারিখ: {$bookedRecord['date']} ({$slotLabel})\nপূর্বে চিকিৎসা: {$priorTxtBn}"
                  . (!empty($bookedRecord['prior_doctor_details']) ? "\nপূর্বের বিবরণ: {$bookedRecord['prior_doctor_details']}" : '')
                  . (!empty($bookedRecord['notes']) ? "\nসমস্যা: {$bookedRecord['notes']}" : '')
                : "Assalamu Alaikum, I booked an appointment at Lalbagh Dental Care & Clinic.\nSerial: {$bookedRecord['serial_code']}\nToken: #{$bookedRecord['token_number']}\nPatient: {$bookedRecord['name']}\nPhone: {$bookedRecord['phone']}\nWhatsApp: {$bookedRecord['patient_whatsapp']}\nService: {$bookedRecord['service']}\nDate: {$bookedRecord['date']} ({$slotLabel})\nPrior Treatment: {$priorTxtEn}"
                  . (!empty($bookedRecord['prior_doctor_details']) ? "\nPrior Details: {$bookedRecord['prior_doctor_details']}" : '')
                  . (!empty($bookedRecord['notes']) ? "\nSymptoms: {$bookedRecord['notes']}" : '');
            $waUrl = 'https://wa.me/' . $waIntl . '?text=' . rawurlencode($waMsg);
        ?>
            <div class="bg-white rounded-xl border border-paperBorder shadow-sm p-6 sm:p-8 print-only-card">
                <div class="pb-5 border-b border-dashed border-slate-300 flex items-center justify-between gap-4">
                    <div>
                        <span class="text-xs font-semibold text-navy uppercase"><?= e(t('brandName')) ?></span>
                        <h1 class="font-heading font-bold text-2xl text-ink mt-1">
                            <?= is_bn() ? 'আপনার সিরিয়াল স্লিপ' : 'Your Appointment Slip' ?>
                        </h1>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-inkMuted block"><?= is_bn() ? 'টোকেন নং' : 'Token' ?></span>
                        <strong class="text-2xl font-heading text-brickAlert">#<?= e(bn_digits(str_pad((string) $bookedRecord['token_number'], 2, '0', STR_PAD_LEFT))) ?></strong>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 py-5 text-sm">
                    <div class="p-3 bg-paper border border-paperBorder rounded-lg"><span class="text-inkMuted block text-xs"><?= is_bn() ? 'সিরিয়াল কোড' : 'Serial Code' ?></span><strong class="text-navy text-base"><?= e($bookedRecord['serial_code']) ?></strong></div>
                    <div class="p-3 bg-paper border border-paperBorder rounded-lg"><span class="text-inkMuted block text-xs"><?= is_bn() ? 'রোগীর নাম' : 'Patient' ?></span><strong><?= e($bookedRecord['name']) ?></strong></div>
                    <div class="p-3 bg-paper border border-paperBorder rounded-lg"><span class="text-inkMuted block text-xs"><?= is_bn() ? 'মোবাইল / WhatsApp' : 'Mobile / WhatsApp' ?></span><strong><?= e($bookedRecord['phone']) ?> / <?= e($bookedRecord['patient_whatsapp']) ?></strong></div>
                    <div class="p-3 bg-paper border border-paperBorder rounded-lg"><span class="text-inkMuted block text-xs"><?= is_bn() ? 'সেবা' : 'Service' ?></span><strong><?= e($bookedRecord['service']) ?></strong></div>
                    <div class="sm:col-span-2 p-3 bg-paper border border-paperBorder rounded-lg"><span class="text-inkMuted block text-xs"><?= is_bn() ? 'তারিখ ও সময়' : 'Date & Slot' ?></span><strong><?= e($bookedRecord['date']) ?> • <?= e($slotLabel) ?></strong></div>
                    <div class="sm:col-span-2 p-3 bg-paper border border-paperBorder rounded-lg">
                        <span class="text-inkMuted block text-xs"><?= is_bn() ? 'পূর্বের চিকিৎসা' : 'Prior Treatment' ?></span>
                        <strong><?= is_bn() ? $priorTxtBn : $priorTxtEn ?></strong>
                        <?php if (!empty($bookedRecord['prior_doctor_details'])): ?>
                            <span class="block text-xs text-inkMuted mt-1"><?= e($bookedRecord['prior_doctor_details']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-2 no-print">
                    <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 bg-clinicGreen text-white font-heading font-bold text-sm px-5 py-3 rounded-lg">
                        <i class="fa-brands fa-whatsapp text-lg"></i>
                        <span><?= is_bn() ? 'WhatsApp-এ পাঠান' : 'Send via WhatsApp' ?></span>
                    </a>
                    <button type="button" onclick="window.print()"
                            class="inline-flex items-center justify-center gap-2 bg-white border border-paperBorder text-ink font-heading font-semibold text-sm px-5 py-3 rounded-lg">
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
