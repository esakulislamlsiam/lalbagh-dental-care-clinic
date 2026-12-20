<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';

$activePage  = 'contact';
$pageTitle   = t('navContact') . ' | ' . t('brandName');
$sentSuccess = false;
$errorMsg    = '';

if (!STATIC_EXPORT && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'send_contact') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errorMsg = is_bn() ? 'নিরাপত্তা যাচাই ব্যর্থ হয়েছে।' : 'Security check failed.';
    } else {
        $name    = trim((string) ($_POST['name'] ?? ''));
        $phone   = trim((string) ($_POST['phone'] ?? ''));
        $subject = trim((string) ($_POST['subject'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));
        if ($name === '' || $phone === '' || $message === '') {
            $errorMsg = is_bn() ? 'নাম, মোবাইল ও বার্তা আবশ্যক।' : 'Name, phone, and message are required.';
        } else {
            create_message(['name' => $name, 'phone' => $phone, 'subject' => $subject, 'message' => $message]);
            $sentSuccess = true;
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-16 bg-paper">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div>
            <span class="text-xs font-heading font-bold uppercase tracking-wider text-brickAlert"><?= e(t('contactTag')) ?></span>
            <h1 class="text-3xl font-heading font-bold text-ink mt-1"><?= e(t('contactHeading')) ?></h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-5 bg-white rounded-3xl p-6 sm:p-7 border border-paperBorder shadow-sm space-y-5">
                <h2 class="font-heading font-bold text-xl text-ink"><?= e(t('brandName')) ?></h2>
                <div class="space-y-4 text-sm">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-location-dot text-brickAlert shrink-0 mt-1"></i>
                        <div>
                            <strong class="block text-ink"><?= is_bn() ? 'ক্লিনিকের ঠিকানা:' : 'Address:' ?></strong>
                            <span class="text-inkMuted"><?= e(is_bn() ? clinic_cfg('address_bn') : clinic_cfg('address_en')) ?></span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-phone text-navy shrink-0 mt-1"></i>
                        <div>
                            <strong class="block text-ink"><?= is_bn() ? 'সরাসরি কল ও সিরিয়াল:' : 'Direct Call & Serial:' ?></strong>
                            <a href="tel:<?= e(clinic_cfg('phone_primary')) ?>" class="text-brickAlert font-bold block mt-0.5 hover:underline"><?= e(clinic_cfg('phone_primary_fmt')) ?></a>
                            <a href="tel:<?= e(clinic_cfg('phone_sec')) ?>" class="text-navy font-bold block mt-0.5 hover:underline"><?= e(clinic_cfg('phone_sec_fmt')) ?></a>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-clock text-clinicGreen shrink-0 mt-1"></i>
                        <div>
                            <strong class="block text-ink"><?= is_bn() ? 'রোগী দেখার সময়:' : 'Opening Hours:' ?></strong>
                            <span class="text-inkMuted"><?= e(is_bn() ? clinic_cfg('hours_bn') : clinic_cfg('hours_en')) ?></span>
                        </div>
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-3 pt-2">
                    <a href="tel:<?= e(clinic_cfg('phone_primary')) ?>"
                       class="inline-flex items-center justify-center gap-2 bg-navy hover:bg-navy-dark text-white font-heading font-bold text-sm py-3 rounded-xl transition">
                        <i class="fa-solid fa-phone"></i>
                        <span><?= is_bn() ? 'সরাসরি কল করুন' : 'Call Directly' ?></span>
                    </a>
                    <a href="https://wa.me/<?= e(clinic_cfg('whatsapp_intl')) ?>" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 bg-clinicGreen hover:bg-clinicGreen-dark text-white font-heading font-bold text-sm py-3 rounded-xl transition">
                        <i class="fa-brands fa-whatsapp text-lg"></i>
                        <span><?= is_bn() ? 'WhatsApp মেসেজ' : 'WhatsApp Chat' ?></span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border border-paperBorder shadow-sm space-y-4">
                <h2 class="font-heading font-bold text-xl text-ink"><?= is_bn() ? 'সরাসরি বার্তা পাঠান' : 'Send a Message' ?></h2>
                <?php if ($sentSuccess): ?>
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-xl p-4 text-sm font-semibold">
                        <?= is_bn() ? 'আপনার বার্তা পাঠানো হয়েছে! শীঘ্রই যোগাযোগ করা হবে।' : 'Message sent! We will contact you soon.' ?>
                    </div>
                <?php elseif ($errorMsg !== ''): ?>
                    <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-xl p-4 text-sm font-semibold"><?= e($errorMsg) ?></div>
                <?php endif; ?>

                <form id="ldc-contact-form" method="POST" action="<?= e(page_url('contact')) ?>" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="send_contact">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <input type="text" name="name" required placeholder="<?= is_bn() ? 'আপনার নাম *' : 'Your Name *' ?>" class="px-4 py-2.5 rounded-xl border border-slate-300 outline-none focus:ring-2 focus:ring-navy">
                        <input type="tel" name="phone" required placeholder="<?= is_bn() ? 'মোবাইল নম্বর *' : 'Mobile Number *' ?>" class="px-4 py-2.5 rounded-xl border border-slate-300 outline-none focus:ring-2 focus:ring-navy">
                    </div>
                    <input type="text" name="subject" placeholder="<?= is_bn() ? 'বিষয় (যেমন: OPG এক্স-রে বা সিরিয়াল তথ্য)' : 'Subject' ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 outline-none focus:ring-2 focus:ring-navy">
                    <textarea name="message" rows="4" required placeholder="<?= is_bn() ? 'আপনার প্রশ্ন বা বার্তা লিখুন *' : 'Your message *' ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 outline-none focus:ring-2 focus:ring-navy"></textarea>
                    <button type="submit" class="bg-navy hover:bg-navy-dark text-white font-heading font-bold text-sm px-7 py-3 rounded-xl transition cursor-pointer">
                        <?= is_bn() ? 'বার্তা পাঠান' : 'Send Message' ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
