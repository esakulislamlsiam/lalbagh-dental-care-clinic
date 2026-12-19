<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'admin';
$pageTitle  = (is_bn() ? 'ক্লিনিক অ্যাডমিন' : 'Clinic Admin') . ' | ' . t('brandName');

if (isset($_GET['logout'])) {
    unset($_SESSION['ldc_admin_logged_in']);
    header('Location: admin.php');
    exit;
}

$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'admin_login') {
    if (hash_equals(CLINIC_CONFIG['admin_password'], (string) ($_POST['password'] ?? ''))) {
        $_SESSION['ldc_admin_logged_in'] = true;
        header('Location: admin.php');
        exit;
    }
    $loginError = is_bn() ? 'পাসওয়ার্ড সঠিক নয়।' : 'Incorrect password.';
}

$isLoggedIn = (bool) ($_SESSION['ldc_admin_logged_in'] ?? false);

if ($isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? null)) {
    $act = $_POST['action'] ?? '';
    if ($act === 'update_status') {
        update_appointment_status((string) ($_POST['id'] ?? ''), (string) ($_POST['status'] ?? 'pending'));
    } elseif ($act === 'mark_read') {
        mark_message_read((string) ($_POST['id'] ?? ''));
    }
    header('Location: admin.php');
    exit;
}

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 bg-paper min-h-[70vh]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (!$isLoggedIn): ?>
            <div class="max-w-md mx-auto bg-white rounded-xl border border-paperBorder p-8 space-y-5">
                <div class="text-center space-y-2">
                    <div class="w-12 h-12 rounded-lg bg-navy text-white mx-auto flex items-center justify-center text-xl"><i class="fa-solid fa-tooth"></i></div>
                    <h1 class="font-heading font-bold text-2xl text-ink"><?= is_bn() ? 'ক্লিনিক অ্যাডমিন প্যানেল' : 'Clinic Admin Panel' ?></h1>
                </div>
                <?php if ($loginError !== ''): ?>
                    <div class="bg-red-50 text-red-700 text-sm rounded-lg p-3 text-center"><?= e($loginError) ?></div>
                <?php endif; ?>
                <form method="POST" action="admin.php" class="space-y-4">
                    <input type="hidden" name="action" value="admin_login">
                    <input type="password" name="password" required placeholder="<?= is_bn() ? 'অ্যাডমিন পাসওয়ার্ড' : 'Password' ?>" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 outline-none focus:border-navy">
                    <button type="submit" class="w-full bg-navy hover:bg-navy-dark text-white font-heading font-bold py-2.5 rounded-lg"><?= is_bn() ? 'লগইন করুন' : 'Sign In' ?></button>
                </form>
            </div>
        <?php else:
            $appointments = get_appointments();
            $messages     = get_messages();
            $slots        = get_time_slots();
        ?>
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <h1 class="font-heading font-bold text-2xl sm:text-3xl text-ink"><?= is_bn() ? 'লালবাগ ডেন্টাল কেয়ার ড্যাশবোর্ড' : 'Clinic Dashboard' ?></h1>
                <a href="admin.php?logout=1" class="bg-white border border-paperBorder text-brickAlert font-heading font-semibold text-sm px-4 py-2 rounded-lg">
                    <?= is_bn() ? 'লগআউট' : 'Logout' ?>
                </a>
            </div>

            <div class="bg-white rounded-xl border border-paperBorder overflow-hidden mb-8">
                <div class="px-6 py-4 border-b border-paperBorder font-heading font-bold text-lg text-ink"><?= is_bn() ? 'রোগীদের সিরিয়াল তালিকা' : 'Appointments' ?></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-paper text-xs uppercase text-inkMuted">
                            <tr>
                                <th class="px-5 py-3"><?= is_bn() ? 'সিরিয়াল' : 'Serial' ?></th>
                                <th class="px-5 py-3"><?= is_bn() ? 'রোগী' : 'Patient' ?></th>
                                <th class="px-5 py-3"><?= is_bn() ? 'সেবা' : 'Service' ?></th>
                                <th class="px-5 py-3"><?= is_bn() ? 'স্ট্যাটাস' : 'Status' ?></th>
                                <th class="px-5 py-3"><?= is_bn() ? 'অ্যাকশন' : 'Actions' ?></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-paperBorder">
                            <?php if (empty($appointments)): ?>
                                <tr><td colspan="5" class="px-6 py-8 text-center text-inkMuted"><?= is_bn() ? 'কোনো সিরিয়াল নেই।' : 'No appointments yet.' ?></td></tr>
                            <?php else: foreach ($appointments as $appt):
                                $stMeta = status_meta((string) ($appt['status'] ?? 'pending'));
                                $slotLabel = $slots[$appt['time_slot']][APP_LANG] ?? ($appt['time_slot'] ?? '');
                            ?>
                                <tr>
                                    <td class="px-5 py-4"><strong class="text-navy block"><?= e($appt['serial_code']) ?></strong><span class="text-xs text-inkMuted"><?= e($appt['date']) ?> • <?= e($slotLabel) ?></span></td>
                                    <td class="px-5 py-4"><strong><?= e($appt['name']) ?></strong><span class="block text-xs text-inkMuted"><?= e($appt['phone']) ?></span></td>
                                    <td class="px-5 py-4 text-xs"><?= e($appt['service']) ?></td>
                                    <td class="px-5 py-4"><span class="px-2.5 py-1 rounded text-xs font-semibold border <?= e($stMeta['cls']) ?>"><?= e(is_bn() ? $stMeta['bn'] : $stMeta['en']) ?></span></td>
                                    <td class="px-5 py-4 space-x-1">
                                        <form method="POST" action="admin.php" class="inline">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="id" value="<?= e($appt['id']) ?>">
                                            <input type="hidden" name="status" value="confirmed">
                                            <button class="px-2.5 py-1 rounded bg-clinicGreen text-white text-xs"><?= is_bn() ? 'নিশ্চিত' : 'Confirm' ?></button>
                                        </form>
                                        <form method="POST" action="admin.php" class="inline">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="id" value="<?= e($appt['id']) ?>">
                                            <input type="hidden" name="status" value="completed">
                                            <button class="px-2.5 py-1 rounded bg-navy text-white text-xs"><?= is_bn() ? 'সম্পন্ন' : 'Done' ?></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border border-paperBorder space-y-3">
                <h2 class="font-heading font-bold text-lg text-ink"><?= is_bn() ? 'রোগীদের বার্তা' : 'Messages' ?></h2>
                <?php if (empty($messages)): ?>
                    <p class="text-sm text-inkMuted"><?= is_bn() ? 'কোনো বার্তা নেই।' : 'No messages yet.' ?></p>
                <?php else: foreach ($messages as $m): ?>
                    <div class="p-4 rounded-lg border border-paperBorder bg-paper flex items-center justify-between">
                        <div>
                            <strong class="text-sm"><?= e($m['name']) ?> (<?= e($m['phone']) ?>)</strong>
                            <p class="text-xs text-inkMuted mt-1"><?= e($m['message']) ?></p>
                        </div>
                        <?php if (!($m['read'] ?? false)): ?>
                            <form method="POST" action="admin.php">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="mark_read">
                                <input type="hidden" name="id" value="<?= e($m['id']) ?>">
                                <button class="text-xs font-bold text-navy hover:underline"><?= is_bn() ? 'পঠিত' : 'Mark Read' ?></button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
