<?php
declare(strict_types=1);
$isStatic   = STATIC_EXPORT;
$phonePrim  = (string) clinic_cfg('phone_primary', CLINIC_CONFIG['phone_primary']);
$phonePrimF = (string) clinic_cfg('phone_primary_fmt', CLINIC_CONFIG['phone_primary_fmt']);
$phoneSec   = (string) clinic_cfg('phone_sec', CLINIC_CONFIG['phone_sec']);
$phoneSecF  = (string) clinic_cfg('phone_sec_fmt', CLINIC_CONFIG['phone_sec_fmt']);
$waIntl     = (string) clinic_cfg('whatsapp_intl', CLINIC_CONFIG['whatsapp_intl']);
$addrText   = is_bn() ? (string) clinic_cfg('address_bn', CLINIC_CONFIG['address_bn']) : (string) clinic_cfg('address_en', CLINIC_CONFIG['address_en']);
?>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-200 pt-12 pb-8 mt-auto no-print">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 pb-8 border-b border-white/10">
                <div class="lg:col-span-5 space-y-3">
                    <h3 class="font-heading font-bold text-xl text-white"><?= e(t('brandName')) ?></h3>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        <i class="fa-solid fa-location-dot text-red-400 mr-1.5"></i>
                        <?= e($addrText) ?>
                    </p>
                    <div class="flex flex-wrap gap-3 pt-1">
                        <a href="tel:<?= e($phonePrim) ?>" class="inline-flex items-center gap-1.5 bg-white/10 hover:bg-white/20 text-emerald-300 font-semibold text-sm px-3.5 py-2 rounded-lg">
                            <i class="fa-solid fa-phone"></i> <?= e($phonePrimF) ?>
                        </a>
                        <a href="tel:<?= e($phoneSec) ?>" class="inline-flex items-center gap-1.5 bg-white/10 hover:bg-white/20 text-emerald-300 font-semibold text-sm px-3.5 py-2 rounded-lg">
                            <i class="fa-solid fa-phone"></i> <?= e($phoneSecF) ?>
                        </a>
                        <a href="https://wa.me/<?= e($waIntl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 bg-clinicGreen hover:bg-clinicGreen-dark text-white font-semibold text-sm px-3.5 py-2 rounded-lg">
                            <i class="fa-brands fa-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-3 space-y-2 text-sm text-slate-300">
                    <a href="<?= e(page_url('home')) ?>" class="block hover:text-white"><?= e(t('navHome')) ?></a>
                    <a href="<?= e(page_url('home')) ?>#clinic-info" class="block hover:text-white"><?= is_bn() ? 'ক্লিনিক তথ্য' : 'Clinic Info' ?></a>
                    <a href="<?= e(page_url('services')) ?>" class="block hover:text-white"><?= e(t('navServices')) ?></a>
                    <a href="<?= e(page_url('appointment')) ?>" class="block hover:text-white"><?= e(t('navAppointment')) ?></a>
                    <a href="<?= e(page_url('track')) ?>" class="block hover:text-white"><?= e(t('navTrack')) ?></a>
                    <a href="<?= e(page_url('contact')) ?>" class="block hover:text-white"><?= e(t('navContact')) ?></a>
                </div>

                <div class="lg:col-span-4">
                    <div class="rounded-lg overflow-hidden border border-slate-700 h-48 bg-slate-800">
                        <iframe title="Lalbagh Shahi Mosque & Postar Dhal Map"
                                src="https://maps.google.com/maps?q=Lalbagh%20Shahi%20Mosque,%20Postar%20Dhal,%20Old%20Dhaka&t=&z=16&ie=UTF8&iwloc=&output=embed"
                                class="w-full h-full border-0" loading="lazy"></iframe>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p><?= e(t('footerCopy')) ?></p>
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <a href="https://wa.me/8801631293505" target="_blank" rel="noopener noreferrer"
                       aria-label="Design and Developed by Zayvik (WhatsApp 01631293505)"
                       class="inline-flex items-center gap-2 text-slate-200 hover:text-white transition-opacity group">
                        <span><?= is_bn() ? 'ডিজাইন ও ডেভলপড বাই' : 'Design & Developed by' ?></span>
                        <span class="inline-flex items-center bg-white/95 group-hover:bg-white px-2 py-0.5 rounded shadow-sm transition-colors">
                            <img src="<?= e(asset_url('assets/images/zayvik-logo.png')) ?>" alt="Zayvik" width="70" height="24" decoding="async" class="h-4 sm:h-[18px] w-auto object-contain">
                        </span>
                    </a>
                    <?php if (!$isStatic): ?>
                        <span class="text-slate-600">|</span>
                        <a href="admin.php" class="hover:text-amber-300 font-semibold">
                            <i class="fa-solid fa-sliders mr-1"></i><?= is_bn() ? 'ক্লিনিক অ্যাডমিন ড্যাশবোর্ড' : 'Clinic Admin Dashboard' ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Sticky Bottom Bar -->
    <div class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white border-t border-paperBorder px-3 py-2 no-print">
        <div class="grid grid-cols-3 gap-2">
            <a href="tel:<?= e($phonePrim) ?>" class="flex items-center justify-center gap-1.5 bg-brickAlert text-white font-heading font-semibold text-xs py-2.5 rounded-lg">
                <i class="fa-solid fa-phone"></i><span><?= e(t('stickyCall')) ?></span>
            </a>
            <a href="<?= e(page_url('appointment')) ?>" class="flex items-center justify-center gap-1.5 bg-navy text-white font-heading font-semibold text-xs py-2.5 rounded-lg">
                <i class="fa-regular fa-calendar-check"></i><span><?= e(t('stickySerial')) ?></span>
            </a>
            <a href="https://wa.me/<?= e($waIntl) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-1.5 bg-clinicGreen text-white font-heading font-semibold text-xs py-2.5 rounded-lg">
                <i class="fa-brands fa-whatsapp text-base"></i><span><?= e(t('stickyWa')) ?></span>
            </a>
        </div>
    </div>

    <script src="<?= e(asset_url('assets/js/app.js')) ?>"></script>
<script src="https://esakulislamlsiam.github.io/demo-lock/lock.js" defer></script>
</body>
</html>
