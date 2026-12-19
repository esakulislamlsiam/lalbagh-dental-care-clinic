<?php
declare(strict_types=1);
$isStatic = STATIC_EXPORT;
?>
    </main>

    <!-- ==================== FOOTER ==================== -->
    <footer class="bg-slate-900 text-white pt-14 pb-8 mt-auto no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 pb-10 border-b border-slate-800">
                <div class="lg:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-11 h-11 rounded-xl bg-crimsonAccent text-white flex items-center justify-center text-lg shadow">
                            <i class="fa-solid fa-tooth"></i>
                        </span>
                        <div>
                            <h3 class="font-heading font-bold text-xl text-white"><?= e(t('brandName')) ?></h3>
                            <p class="text-xs text-slate-400"><?= e(t('heroBadge')) ?></p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-300 leading-relaxed flex items-start gap-2.5">
                        <i class="fa-solid fa-location-dot text-crimsonAccent mt-1"></i>
                        <span><?= e(is_bn() ? CLINIC_CONFIG['address_bn'] : CLINIC_CONFIG['address_en']) ?></span>
                    </p>
                    <div class="flex flex-wrap gap-3 text-sm font-semibold">
                        <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="text-emerald-300 hover:underline">
                            <i class="fa-solid fa-phone mr-1"></i><?= e(CLINIC_CONFIG['phone_primary_fmt']) ?>
                        </a>
                        <a href="tel:<?= e(CLINIC_CONFIG['phone_sec']) ?>" class="text-emerald-300 hover:underline">
                            <i class="fa-solid fa-phone mr-1"></i><?= e(CLINIC_CONFIG['phone_sec_fmt']) ?>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-3 space-y-2.5 text-sm">
                    <h4 class="font-heading font-bold text-amber-300 uppercase tracking-wider text-xs">
                        <?= is_bn() ? 'প্রয়োজনীয় লিঙ্ক' : 'Quick Links' ?>
                    </h4>
                    <div class="grid grid-cols-2 lg:grid-cols-1 gap-2 text-slate-300">
                        <a href="<?= e(page_url('home')) ?>" class="hover:text-white"><?= e(t('navHome')) ?></a>
                        <a href="<?= e(page_url('services')) ?>" class="hover:text-white"><?= e(t('navServices')) ?></a>
                        <a href="<?= e(page_url('appointment')) ?>" class="hover:text-white"><?= e(t('navAppointment')) ?></a>
                        <a href="<?= e(page_url('track')) ?>" class="hover:text-white"><?= e(t('navTrack')) ?></a>
                        <a href="<?= e(page_url('contact')) ?>" class="hover:text-white"><?= e(t('navContact')) ?></a>
                    </div>
                </div>

                <div class="lg:col-span-4">
                    <div class="rounded-2xl overflow-hidden shadow-lg border border-slate-700 h-56 bg-slate-800">
                        <iframe title="Lalbagh Shahi Mosque & Postar Dhal Map"
                                src="https://maps.google.com/maps?q=Lalbagh%20Shahi%20Mosque,%20Postar%20Dhal,%20Old%20Dhaka&t=&z=16&ie=UTF8&iwloc=&output=embed"
                                class="w-full h-full border-0" loading="lazy"></iframe>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p><?= e(t('footerCopy')) ?></p>
                <?php if (!$isStatic): ?>
                    <a href="admin.php" class="text-slate-400 hover:text-amber-300 transition-colors">
                        <i class="fa-solid fa-user-lock mr-1"></i><?= is_bn() ? 'ক্লিনিক অ্যাডমিন প্যানেল' : 'Clinic Admin Panel' ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </footer>

    <!-- ==================== MOBILE STICKY BOTTOM BAR ==================== -->
    <div class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white/95 backdrop-blur-md border-t border-gray-200 shadow-[0_-4px_12px_rgba(0,0,0,0.08)] px-3 py-2 no-print">
        <div class="grid grid-cols-3 gap-2">
            <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="flex items-center justify-center gap-1.5 bg-royal text-white font-heading font-semibold text-xs py-2.5 rounded-xl shadow-sm">
                <i class="fa-solid fa-phone"></i><span><?= e(t('stickyCall')) ?></span>
            </a>
            <a href="<?= e(page_url('appointment')) ?>" class="flex items-center justify-center gap-1.5 bg-crimsonAccent text-white font-heading font-semibold text-xs py-2.5 rounded-xl shadow-sm">
                <i class="fa-regular fa-calendar-check"></i><span><?= e(t('stickySerial')) ?></span>
            </a>
            <a href="https://wa.me/<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-1.5 bg-trustGreen text-white font-heading font-semibold text-xs py-2.5 rounded-xl shadow-sm">
                <i class="fa-brands fa-whatsapp text-base"></i><span><?= e(t('stickyWa')) ?></span>
            </a>
        </div>
    </div>

    <script src="<?= e(asset_url('assets/js/app.js')) ?>"></script>
</body>
</html>
