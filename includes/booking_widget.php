<?php
declare(strict_types=1);

$prefillService = $prefillService ?? ($_GET['service'] ?? '');
$selectedDate   = $selectedDate ?? ($_POST['date'] ?? date('Y-m-d'));
$bookedCounts   = $bookedCounts ?? count_booked_slots($selectedDate);
$timeSlots      = get_time_slots();
$services       = get_clinic_services();
?>
<div class="bg-white rounded-3xl shadow-xl border border-blue-100 overflow-hidden">
    <div class="bg-gradient-to-r from-royal-dark via-royal to-royal-light text-white p-6 sm:p-8 text-center">
        <span class="inline-block bg-white/15 text-blue-100 text-xs font-heading font-semibold px-3.5 py-1 rounded-full mb-2">
            <?= e(t('appTag')) ?>
        </span>
        <h2 class="text-2xl sm:text-3xl font-heading font-bold"><?= e(t('appHeading')) ?></h2>
        <p class="text-blue-100 text-sm sm:text-base mt-1"><?= e(t('appSub')) ?></p>
    </div>

    <form id="ldc-booking-form" action="<?= e(page_url('appointment')) ?>" method="POST" class="p-6 sm:p-10 space-y-5">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="book_appointment">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-heading font-semibold text-gray-800 text-sm mb-1.5">
                    <?= is_bn() ? 'রোগীর নাম *' : 'Patient Name *' ?>
                </label>
                <input type="text" name="name" required
                       placeholder="<?= is_bn() ? 'আপনার পূর্ণ নাম লিখুন' : 'Enter full name' ?>"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-royal focus:ring-2 focus:ring-royal/20 outline-none">
            </div>
            <div>
                <label class="block font-heading font-semibold text-gray-800 text-sm mb-1.5">
                    <?= is_bn() ? 'মোবাইল নম্বর *' : 'Mobile Number *' ?>
                </label>
                <input type="tel" name="phone" required pattern="^(\+?88)?01[3-9]\d{8}$"
                       placeholder="017XXXXXXXX"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-royal focus:ring-2 focus:ring-royal/20 outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block font-heading font-semibold text-gray-800 text-sm mb-1.5">
                    <?= is_bn() ? 'বয়স *' : 'Age *' ?>
                </label>
                <input type="text" name="age" required
                       placeholder="<?= is_bn() ? 'যেমন: ২৮ বছর' : 'e.g. 28 Yrs' ?>"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-royal focus:ring-2 focus:ring-royal/20 outline-none">
            </div>
            <div>
                <label class="block font-heading font-semibold text-gray-800 text-sm mb-1.5">
                    <?= is_bn() ? 'পছন্দের তারিখ *' : 'Preferred Date *' ?>
                </label>
                <input type="date" name="date" required min="<?= date('Y-m-d') ?>" value="<?= e($selectedDate) ?>"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-royal focus:ring-2 focus:ring-royal/20 outline-none">
            </div>
            <div>
                <label class="block font-heading font-semibold text-gray-800 text-sm mb-1.5">
                    <?= is_bn() ? 'সময়সূচি (স্লট) *' : 'Time Slot *' ?>
                </label>
                <select name="time_slot" class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white focus:border-royal focus:ring-2 focus:ring-royal/20 outline-none">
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
            <label class="block font-heading font-semibold text-gray-800 text-sm mb-1.5">
                <?= is_bn() ? 'কোন সেবার জন্য আসবেন? *' : 'Select Clinical Service *' ?>
            </label>
            <select name="service" id="ldc-service-select" required class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white focus:border-royal focus:ring-2 focus:ring-royal/20 outline-none">
                <?php foreach ($services as $srv):
                    $title = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                ?>
                    <option value="<?= e($title) ?>" <?= $prefillService === $srv['id'] || $prefillService === $title ? 'selected' : '' ?>>
                        <?= e($title) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block font-heading font-semibold text-gray-800 text-sm mb-1.5">
                <?= is_bn() ? 'সমস্যার সংক্ষিপ্ত বিবরণ (ঐচ্ছিক)' : 'Symptoms / Notes (Optional)' ?>
            </label>
            <textarea name="notes" rows="2"
                      placeholder="<?= is_bn() ? 'আপনার সমস্যা বা কোনো প্রশ্ন থাকলে লিখুন...' : 'Describe symptoms or questions...' ?>"
                      class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-royal focus:ring-2 focus:ring-royal/20 outline-none"></textarea>
        </div>

        <div class="flex items-center gap-2.5 bg-iceBlue text-royal px-4 py-3 rounded-xl text-xs sm:text-sm font-medium border border-blue-100">
            <i class="fa-solid fa-lock text-base shrink-0"></i>
            <span><?= is_bn() ? 'আপনার সকল তথ্য ও রোগের বিবরণ সম্পূর্ণ গোপন রাখা হয়।' : 'All patient details and medical history are kept strictly confidential.' ?></span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
            <button type="submit" class="w-full bg-royal hover:bg-royal-dark text-white font-heading font-bold text-base py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-ticket"></i>
                <span><?= is_bn() ? 'সিরিয়াল বুক করুন ও টোকেন নিন' : 'Confirm & Get Serial Token' ?></span>
            </button>
            <button type="button" id="ldc-quick-wa-btn" class="w-full bg-trustGreen hover:bg-trustGreen-dark text-white font-heading font-bold text-base py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                <i class="fa-brands fa-whatsapp text-xl"></i>
                <span><?= is_bn() ? 'সরাসরি WhatsApp-এ পাঠান' : 'Send Directly on WhatsApp' ?></span>
            </button>
        </div>
    </form>
</div>
