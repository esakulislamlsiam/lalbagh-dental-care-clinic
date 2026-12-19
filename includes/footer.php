<?php
declare(strict_types=1);
$isStatic = STATIC_EXPORT;
?>
    </main>

    <!-- ==================== CLEAN FOOTER ==================== -->
    <footer class="bg-slate-900 text-slate-200 pt-12 pb-8 mt-auto no-print">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 pb-8 border-b border-white/10">
                <div class="lg:col-span-5 space-y-3">
                    <h3 class="font-heading font-bold text-xl text-white"><?= e(t('brandName')) ?></h3>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        <i class="fa-solid fa-location-dot text-red-400 mr-1.5"></i>
                        <?= e(is_bn() ? CLINIC_CONFIG['address_bn'] : CLINIC_CONFIG['address_en']) ?>
                    </p>
                    <div class="flex flex-wrap gap-4 text-sm font-semibold pt-1">
                        <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="text-emerald-300 hover:underline"><?= e(CLINIC_CONFIG['phone_primary_fmt']) ?></a>
                        <a href="tel:<?= e(CLINIC_CONFIG['phone_sec']) ?>" class="text-emerald-300 hover:underline"><?= e(CLINIC_CONFIG['phone_sec_fmt']) ?></a>
                    </div>
                </div>

                <div class="lg:col-span-3 space-y-2 text-sm text-slate-300">
                    <a href="<?= e(page_url('home')) ?>" class="block hover:text-white"><?= e(t('navHome')) ?></a>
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
                <?php if (!$isStatic): ?>
                    <a href="admin.php" class="hover:text-amber-300"><?= is_bn() ? 'ক্লিনিক অ্যাডমিন প্যানেল' : 'Clinic Admin' ?></a>
                <?php endif; ?>
            </div>
        </div>
    </footer>

    <!-- ==================== MOBILE STICKY BOTTOM BAR ==================== -->
    <div class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white border-t border-paperBorder px-3 py-2 no-print">
        <div class="grid grid-cols-3 gap-2">
            <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="flex items-center justify-center gap-1.5 bg-brickAlert text-white font-heading font-semibold text-xs py-2.5 rounded-lg">
                <i class="fa-solid fa-phone"></i><span><?= e(t('stickyCall')) ?></span>
            </a>
            <a href="<?= e(page_url('appointment')) ?>" class="flex items-center justify-center gap-1.5 bg-navy text-white font-heading font-semibold text-xs py-2.5 rounded-lg">
                <i class="fa-regular fa-calendar-check"></i><span><?= e(t('stickySerial')) ?></span>
            </a>
            <a href="https://wa.me/<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-1.5 bg-clinicGreen text-white font-heading font-semibold text-xs py-2.5 rounded-lg">
                <i class="fa-brands fa-whatsapp text-base"></i><span><?= e(t('stickyWa')) ?></span>
            </a>
        </div>
    </div>

    <script src="<?= e(asset_url('assets/js/app.js')) ?>"></script>
</body>
</html>
