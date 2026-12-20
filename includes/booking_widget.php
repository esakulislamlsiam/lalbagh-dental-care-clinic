<?php
declare(strict_types=1);

$prefillService = $prefillService ?? ($_GET['service'] ?? '');
$selectedDate   = $selectedDate ?? ($_POST['date'] ?? date('Y-m-d'));
$bookedCounts   = $bookedCounts ?? count_booked_slots($selectedDate);
$timeSlots      = get_time_slots();
$services       = get_clinic_services();
$phonePrim      = (string) clinic_cfg('phone_primary', CLINIC_CONFIG['phone_primary']);
$phonePrimF     = (string) clinic_cfg('phone_primary_fmt', CLINIC_CONFIG['phone_primary_fmt']);
?>
<div id="ldc-booking-card" class="bg-white rounded-xl border border-paperBorder shadow-sm overflow-hidden">
    <div class="px-6 py-5 sm:px-8 border-b border-paperBorder bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <h2 class="text-xl sm:text-2xl font-heading font-bold text-ink"><?= e(t('appHeading')) ?></h2>
            <p class="text-inkMuted text-sm mt-0.5"><?= e(t('appSub')) ?></p>
        </div>
        <a href="tel:<?= e($phonePrim) ?>" class="inline-flex items-center gap-1.5 text-xs font-semibold text-brickAlert bg-white border border-brickAlert/30 px-3 py-1.5 rounded-lg self-start sm:self-center">
            <i class="fa-solid fa-phone"></i>
            <span><?= is_bn() ? 'ডিরেক্ট কল: ' . e($phonePrimF) : 'Direct Call: ' . e($phonePrimF) ?></span>
        </a>
    </div>

    <form id="ldc-booking-form" action="<?= e(page_url('appointment')) ?>" method="POST" class="p-6 sm:p-8 space-y-5">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="book_appointment">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="ldc-name" class="block font-heading font-semibold text-ink text-sm mb-1.5">
                    <?= is_bn() ? 'রোগীর নাম *' : 'Patient Name *' ?>
                </label>
                <input id="ldc-name" type="text" name="name" required
                       placeholder="<?= is_bn() ? 'পূর্ণ নাম লিখুন' : 'Enter full name' ?>"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white focus:border-navy outline-none">
            </div>
            <div>
                <label for="ldc-phone" class="block font-heading font-semibold text-ink text-sm mb-1.5">
                    <?= is_bn() ? 'মোবাইল নম্বর *' : 'Mobile Number *' ?>
                </label>
                <input id="ldc-phone" type="tel" name="phone" required pattern="^(\+?88)?01[3-9]\d{8}$"
                       placeholder="017XXXXXXXX"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white focus:border-navy outline-none">
            </div>
        </div>

        <!-- রোগীর WhatsApp নম্বর -->
        <div class="bg-emerald-50/60 border border-emerald-200 rounded-xl p-4 space-y-2.5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <label for="ldc-wa" class="font-heading font-semibold text-ink text-sm flex items-center gap-1.5">
                    <i class="fa-brands fa-whatsapp text-clinicGreen text-base"></i>
                    <span><?= is_bn() ? 'রোগীর WhatsApp নম্বর *' : 'Patient WhatsApp Number *' ?></span>
                </label>
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-clinicGreen cursor-pointer">
                    <input type="checkbox" id="ldc-wa-same" class="rounded border-slate-300 text-clinicGreen focus:ring-clinicGreen">
                    <span><?= is_bn() ? 'মোবাইল ও WhatsApp নম্বর একই' : 'Same as mobile number' ?></span>
                </label>
            </div>
            <input id="ldc-wa" type="tel" name="patient_whatsapp" required pattern="^(\+?88)?01[3-9]\d{8}$"
                   placeholder="01XXXXXXXXX"
                   class="w-full px-3.5 py-2.5 rounded-lg border border-emerald-300 bg-white focus:border-clinicGreen outline-none">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="ldc-age" class="block font-heading font-semibold text-ink text-sm mb-1.5">
                    <?= is_bn() ? 'বয়স *' : 'Age *' ?>
                </label>
                <input id="ldc-age" type="text" name="age" required
                       placeholder="<?= is_bn() ? 'যেমন: ২৮ বছর' : 'e.g. 28 Yrs' ?>"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white focus:border-navy outline-none">
            </div>
            <div>
                <label for="ldc-date" class="block font-heading font-semibold text-ink text-sm mb-1.5">
                    <?= is_bn() ? 'তারিখ *' : 'Date *' ?>
                </label>
                <input id="ldc-date" type="date" name="date" required min="<?= date('Y-m-d') ?>" value="<?= e($selectedDate) ?>"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white focus:border-navy outline-none">
            </div>
            <div>
                <label for="ldc-slot" class="block font-heading font-semibold text-ink text-sm mb-1.5">
                    <?= is_bn() ? 'সময়সূচি *' : 'Time Slot *' ?>
                </label>
                <select id="ldc-slot" name="time_slot" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white focus:border-navy outline-none">
                    <?php foreach ($timeSlots as $k => $meta):
                        $rem = max(0, $meta['capacity'] - ($bookedCounts[$k] ?? 0));
                    ?>
                        <option value="<?= e($k) ?>">
                            <?= e(is_bn() ? $meta['bn'] : $meta['en']) ?> (<?= is_bn() ? 'খালি: ' . bn_digits($rem) : $rem . ' left' ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label for="ldc-service-select" class="block font-heading font-semibold text-ink text-sm mb-1.5">
                <?= is_bn() ? 'কোন সেবার জন্য আসবেন? *' : 'Clinical Service *' ?>
            </label>
            <select name="service" id="ldc-service-select" required class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white focus:border-navy outline-none">
                <?php foreach ($services as $srv):
                    $title = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                ?>
                    <option value="<?= e($title) ?>" <?= $prefillService === $srv['id'] || $prefillService === $title ? 'selected' : '' ?>>
                        <?= e($title) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- পূর্বে অন্য ডাক্তার থেকে চিকিৎসা নিয়েছেন কিনা ও বিস্তারিত -->
        <div class="bg-paper border border-paperBorder rounded-xl p-4 space-y-3">
            <label class="block font-heading font-semibold text-ink text-sm">
                <?= is_bn() ? 'পূর্বে অন্য কোনো ডাক্তার থেকে চিকিৎসা নিয়েছেন কি? *' : 'Have you taken treatment from another doctor before? *' ?>
            </label>
            <div class="grid grid-cols-2 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="prior_treatment" value="no" class="peer sr-only" checked>
                    <div class="px-4 py-2.5 rounded-lg border border-slate-300 bg-white peer-checked:border-navy peer-checked:bg-blue-50 text-sm font-semibold text-center text-ink">
                        <?= is_bn() ? 'না, প্রথমবার দেখাচ্ছি' : 'No, first consultation' ?>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="prior_treatment" value="yes" class="peer sr-only">
                    <div class="px-4 py-2.5 rounded-lg border border-slate-300 bg-white peer-checked:border-clinicGreen peer-checked:bg-emerald-50 text-sm font-semibold text-center text-ink">
                        <?= is_bn() ? 'হ্যাঁ, পূর্বে দেখিয়েছি' : 'Yes, treated elsewhere' ?>
                    </div>
                </label>
            </div>

            <div id="ldc-prior-details-wrap" class="hidden pt-1">
                <label for="ldc-prior-details" class="block font-heading font-semibold text-ink text-xs mb-1.5">
                    <?= is_bn() ? 'পূর্বের চিকিৎসার বিস্তারিত লিখুন (ডাক্তারের নাম, কোন ওষুধ চলেছে বা কতদিন আগে):' : 'Prior treatment details (Doctor name, medications taken, or timeline):' ?>
                </label>
                <textarea id="ldc-prior-details" name="prior_doctor_details" rows="2"
                          placeholder="<?= is_bn() ? 'যেমন: ৬ মাস আগে অন্য ক্লিনিকে দেখিয়েছিলাম, অ্যান্টিবায়োটিক বা ফিলিং করা হয়েছিল...' : 'e.g. Visited another dentist 6 months ago...' ?>"
                          class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white focus:border-clinicGreen outline-none text-sm"></textarea>
            </div>
        </div>

        <div>
            <label for="ldc-notes" class="block font-heading font-semibold text-ink text-sm mb-1.5">
                <?= is_bn() ? 'বর্তমান সমস্যা বা লক্ষণের বিস্তারিত লিখুন' : 'Current Symptoms / Details' ?>
            </label>
            <textarea id="ldc-notes" name="notes" rows="3"
                      placeholder="<?= is_bn() ? 'কোথায় ব্যথা, ফোলা বা কতদিন ধরে সমস্যা হচ্ছে বিস্তারিত লিখুন...' : 'Describe current symptoms, pain, or concerns in detail...' ?>"
                      class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white focus:border-navy outline-none"></textarea>
        </div>

        <p class="text-xs text-inkMuted flex items-center gap-2">
            <i class="fa-solid fa-lock text-navy"></i>
            <span><?= is_bn() ? 'আপনার ব্যক্তিগত ও রোগের তথ্য সম্পূর্ণ গোপন রাখা হয়।' : 'All patient details are kept strictly confidential.' ?></span>
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
            <button type="submit" class="w-full bg-navy hover:bg-navy-dark text-white font-heading font-bold text-sm sm:text-base py-3 rounded-lg transition-colors flex items-center justify-center gap-2">
                <i class="fa-solid fa-ticket"></i>
                <span><?= is_bn() ? 'সিরিয়াল কনফার্ম করুন' : 'Confirm Serial' ?></span>
            </button>
            <button type="button" id="ldc-quick-wa-btn" class="w-full bg-clinicGreen hover:bg-clinicGreen-dark text-white font-heading font-bold text-sm sm:text-base py-3 rounded-lg transition-colors flex items-center justify-center gap-2">
                <i class="fa-brands fa-whatsapp text-lg"></i>
                <span><?= is_bn() ? 'WhatsApp-এ পাঠান' : 'Send on WhatsApp' ?></span>
            </button>
        </div>
    </form>
</div>
