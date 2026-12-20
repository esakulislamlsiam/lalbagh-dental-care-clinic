<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/services_data.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

$bn = is_bn();
$loggedIn = !empty($_SESSION['ldc_admin_logged_in']);
$loginError = '';
$flashMsg = '';
$flashType = 'success';

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: ' . page_url('admin'));
    exit;
}

/**
 * Validate and store an uploaded banner/portrait image safely into uploads/.
 */
function handle_admin_image_upload(string $fieldName, string $prefix = 'img'): ?string
{
    if (empty($_FILES[$fieldName]) || !is_array($_FILES[$fieldName])) {
        return null;
    }
    $f = $_FILES[$fieldName];
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
        return null;
    }
    if ((int)($f['size'] ?? 0) > 5 * 1024 * 1024) {
        return null;
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? finfo_file($finfo, $f['tmp_name']) : '';
    if ($finfo) {
        finfo_close($finfo);
    }
    $extMap = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($extMap[$mime])) {
        return null;
    }
    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $fileName = $prefix . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $extMap[$mime];
    $destPath = $uploadDir . '/' . $fileName;
    if (!move_uploaded_file($f['tmp_name'], $destPath)) {
        return null;
    }
    return 'uploads/' . $fileName;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $loginError = $bn ? 'সেশন মেয়াদ উত্তীর্ণ হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।' : 'Invalid session. Please try again.';
    } else {
        $pw = (string)($_POST['password'] ?? '');
        if (verify_admin_password($pw)) {
            session_regenerate_id(true);
            $_SESSION['ldc_admin_logged_in'] = true;
            header('Location: ' . page_url('admin'));
            exit;
        }
        $loginError = $bn ? 'পাসওয়ার্ড ভুল হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।' : 'Incorrect password. Please try again.';
    }
}

$activeTab = (string)($_GET['tab'] ?? 'appointments');
$allowedTabs = ['appointments', 'sliders', 'services', 'clinic_info', 'messages'];
if (!in_array($activeTab, $allowedTabs, true)) {
    $activeTab = 'appointments';
}

if ($loggedIn && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? '');
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $flashMsg = $bn ? 'নিরাপত্তা যাচাই ব্যর্থ হয়েছে। আবার চেষ্টা করুন।' : 'Security check failed.';
        $flashType = 'error';
    } elseif ($action === 'update_status') {
        $id = (string)($_POST['id'] ?? '');
        $status = (string)($_POST['status'] ?? '');
        if (update_appointment_status($id, $status)) {
            $flashMsg = $bn ? 'অ্যাপয়েন্টমেন্ট স্ট্যাটাস আপডেট হয়েছে।' : 'Appointment status updated.';
        }
        $activeTab = 'appointments';
    } elseif ($action === 'delete_appointment') {
        $id = (string)($_POST['id'] ?? '');
        if (delete_appointment($id)) {
            $flashMsg = $bn ? 'অ্যাপয়েন্টমেন্ট ডিলিট করা হয়েছে।' : 'Appointment deleted.';
        }
        $activeTab = 'appointments';
    } elseif ($action === 'mark_read') {
        mark_message_read((string)($_POST['id'] ?? ''));
        $flashMsg = $bn ? 'বার্তাটি পঠিত হিসেবে চিহ্নিত হয়েছে।' : 'Message marked as read.';
        $activeTab = 'messages';
    } elseif ($action === 'delete_message') {
        if (delete_message((string)($_POST['id'] ?? ''))) {
            $flashMsg = $bn ? 'বার্তা ডিলিট করা হয়েছে।' : 'Message deleted.';
        }
        $activeTab = 'messages';
    } elseif ($action === 'save_slider') {
        $sliders = get_stored_sliders();
        $id = trim((string)($_POST['slider_id'] ?? ''));
        $uploadedImg = handle_admin_image_upload('slider_image_file', 'slide');
        $imgPath = $uploadedImg ?? trim((string)($_POST['image'] ?? 'assets/images/clinic-banner.jpg'));
        if ($imgPath === '') {
            $imgPath = 'assets/images/clinic-banner.jpg';
        }
        $entry = [
            'id'          => $id !== '' ? $id : 'slide_' . time(),
            'badge_bn'    => trim((string)($_POST['badge_bn'] ?? '')),
            'badge_en'    => trim((string)($_POST['badge_en'] ?? '')),
            'title_bn'    => trim((string)($_POST['title_bn'] ?? '')),
            'title_en'    => trim((string)($_POST['title_en'] ?? '')),
            'subtitle_bn' => trim((string)($_POST['subtitle_bn'] ?? '')),
            'subtitle_en' => trim((string)($_POST['subtitle_en'] ?? '')),
            'image'       => $imgPath,
            'cta_bn'      => trim((string)($_POST['cta_bn'] ?? 'অনলাইন সিরিয়াল নিন')) ?: 'অনলাইন সিরিয়াল নিন',
            'cta_en'      => trim((string)($_POST['cta_en'] ?? 'Book Serial Now')) ?: 'Book Serial Now',
            'cta_link'    => trim((string)($_POST['cta_link'] ?? '#book-serial')) ?: '#book-serial',
        ];
        if ($entry['title_bn'] !== '') {
            $replaced = false;
            foreach ($sliders as $idx => $existing) {
                if (($existing['id'] ?? '') === $entry['id']) {
                    $sliders[$idx] = $entry;
                    $replaced = true;
                    break;
                }
            }
            if (!$replaced) {
                $sliders[] = $entry;
            }
            save_stored_sliders($sliders);
            $flashMsg = $bn ? 'স্লাইডার ব্যানার সেভ হয়েছে।' : 'Banner slide saved.';
        } else {
            $flashMsg = $bn ? 'ব্যানার শিরোনাম (বাংলা) আবশ্যক।' : 'Bangla slide title is required.';
            $flashType = 'error';
        }
        $activeTab = 'sliders';
    } elseif ($action === 'delete_slider') {
        $delId = (string)($_POST['slider_id'] ?? '');
        $sliders = array_values(array_filter(
            get_stored_sliders(),
            static fn(array $s): bool => ($s['id'] ?? '') !== $delId
        ));
        if (count($sliders) > 0) {
            save_stored_sliders($sliders);
            $flashMsg = $bn ? 'স্লাইডার ব্যানার ডিলিট হয়েছে।' : 'Banner slide deleted.';
        } else {
            $flashMsg = $bn ? 'হোম পেজে অন্তত একটি ব্যানার থাকতে হবে।' : 'At least one banner must remain.';
            $flashType = 'error';
        }
        $activeTab = 'sliders';
    } elseif ($action === 'reset_sliders') {
        save_stored_sliders(get_default_sliders());
        $flashMsg = $bn ? 'ডিফল্ট ব্যানারগুলো ফিরিয়ে আনা হয়েছে।' : 'Default slides restored.';
        $activeTab = 'sliders';
    } elseif ($action === 'save_service') {
        $services = get_stored_services();
        $id = trim((string)($_POST['service_id'] ?? ''));
        if ($id === '') {
            $id = 'srv_' . time();
        }
        $tagsBnRaw = trim((string)($_POST['tags_bn'] ?? ''));
        $tagsEnRaw = trim((string)($_POST['tags_en'] ?? ''));
        $tagsBn = array_values(array_filter(array_map('trim', explode(',', $tagsBnRaw)), static fn($v) => $v !== ''));
        $tagsEn = array_values(array_filter(array_map('trim', explode(',', $tagsEnRaw)), static fn($v) => $v !== ''));
        $nextNum = str_pad((string)(count($services) + 1), 2, '0', STR_PAD_LEFT);
        $entry = [
            'id'         => $id,
            'num'        => trim((string)($_POST['num'] ?? $nextNum)) ?: $nextNum,
            'icon'       => trim((string)($_POST['icon'] ?? 'fa-stethoscope')) ?: 'fa-stethoscope',
            'icon_cls'   => trim((string)($_POST['icon_cls'] ?? 'bg-teal-50 text-teal-800')) ?: 'bg-teal-50 text-teal-800',
            'title_bn'   => trim((string)($_POST['title_bn'] ?? '')),
            'title_en'   => trim((string)($_POST['title_en'] ?? '')),
            'desc_bn'    => trim((string)($_POST['desc_bn'] ?? '')),
            'desc_en'    => trim((string)($_POST['desc_en'] ?? '')),
            'details_bn' => trim((string)($_POST['details_bn'] ?? '')),
            'details_en' => trim((string)($_POST['details_en'] ?? '')),
            'tags_bn'    => $tagsBn,
            'tags_en'    => $tagsEn ?: $tagsBn,
        ];
        if ($entry['title_bn'] !== '' && $entry['desc_bn'] !== '') {
            $replaced = false;
            foreach ($services as $idx => $existing) {
                if (($existing['id'] ?? '') === $entry['id']) {
                    $services[$idx] = $entry;
                    $replaced = true;
                    break;
                }
            }
            if (!$replaced) {
                $services[] = $entry;
            }
            save_stored_services($services);
            $flashMsg = $bn ? 'চিকিৎসা সেবা সেভ হয়েছে।' : 'Service item saved.';
        } else {
            $flashMsg = $bn ? 'সেবার নাম এবং সংক্ষিপ্ত বিবরণ (বাংলা) আবশ্যক।' : 'Service title and description required.';
            $flashType = 'error';
        }
        $activeTab = 'services';
    } elseif ($action === 'delete_service') {
        $delId = (string)($_POST['service_id'] ?? '');
        $services = array_values(array_filter(
            get_stored_services(),
            static fn(array $s): bool => ($s['id'] ?? '') !== $delId
        ));
        save_stored_services($services);
        $flashMsg = $bn ? 'চিকিৎসা সেবা ডিলিট হয়েছে।' : 'Service deleted.';
        $activeTab = 'services';
    } elseif ($action === 'reset_services') {
        save_stored_services(get_default_services());
        $flashMsg = $bn ? 'ডিফল্ট চিকিৎসা সেবা ফিরিয়ে আনা হয়েছে।' : 'Default services restored.';
        $activeTab = 'services';
    } elseif ($action === 'save_clinic_info') {
        $overrides = get_site_overrides();
        $cfg = $overrides['config'] ?? [];
        $fields = [
            'brand_bn', 'brand_en', 'tagline_bn', 'tagline_en',
            'clinic_info_bn', 'clinic_info_en', 'phone_primary', 'phone_primary_fmt',
            'phone_sec', 'phone_sec_fmt', 'whatsapp_intl',
            'address_bn', 'address_en', 'hours_bn', 'hours_en',
        ];
        foreach ($fields as $fk) {
            $val = trim((string)($_POST[$fk] ?? ''));
            if ($val !== '') {
                $cfg[$fk] = $val;
            }
        }
        $uploadedPortrait = handle_admin_image_upload('doctor_portrait_file', 'doctor');
        if ($uploadedPortrait !== null) {
            $cfg['doctor_portrait'] = $uploadedPortrait;
        } elseif (!empty($_POST['doctor_portrait'])) {
            $cfg['doctor_portrait'] = trim((string)$_POST['doctor_portrait']);
        }
        $newPw = trim((string)($_POST['new_admin_password'] ?? ''));
        if ($newPw !== '') {
            if (strlen($newPw) >= 6) {
                $cfg['admin_password_hash'] = password_hash($newPw, PASSWORD_DEFAULT);
                $flashMsg = $bn ? 'ক্লিনিকের তথ্য ও নতুন পাসওয়ার্ড সেভ হয়েছে।' : 'Clinic info and new password saved.';
            } else {
                $flashMsg = $bn ? 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।' : 'Password must be at least 6 characters.';
                $flashType = 'error';
            }
        } else {
            $flashMsg = $bn ? 'ক্লিনিকের তথ্য ও সময়সূচি সেভ হয়েছে।' : 'Clinic info & settings saved.';
        }
        $overrides['config'] = $cfg;
        save_site_overrides($overrides);
        $activeTab = 'clinic_info';
    }
}

if ($loggedIn && ($_GET['export'] ?? '') === 'csv') {
    $rows = get_appointments();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="lalbagh-serials-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    $safeCell = static function (string $val): string {
        if ($val !== '' && in_array($val[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $val;
        }
        return $val;
    };
    fputcsv($out, ['Token', 'Serial Code', 'Patient Name', 'Mobile', 'WhatsApp', 'Age', 'Service', 'Date', 'Time Slot', 'Prior Doctor', 'Prior Details', 'Notes', 'Status', 'Created At']);
    foreach ($rows as $r) {
        fputcsv($out, [
            $safeCell((string)($r['token_number'] ?? '')),
            $safeCell((string)($r['serial_code'] ?? '')),
            $safeCell((string)($r['name'] ?? '')),
            $safeCell((string)($r['phone'] ?? '')),
            $safeCell((string)($r['patient_whatsapp'] ?? '')),
            $safeCell((string)($r['age'] ?? '')),
            $safeCell((string)($r['service'] ?? '')),
            $safeCell((string)($r['date'] ?? '')),
            $safeCell((string)($r['time_slot'] ?? '')),
            $safeCell(($r['prior_treatment'] ?? 'no') === 'yes' ? 'Yes' : 'No'),
            $safeCell((string)($r['prior_doctor_details'] ?? '')),
            $safeCell((string)($r['notes'] ?? '')),
            $safeCell((string)($r['status'] ?? '')),
            $safeCell((string)($r['created_at'] ?? '')),
        ]);
    }
    fclose($out);
    exit;
}

$appointments = $loggedIn ? get_appointments() : [];
$messages = $loggedIn ? get_messages() : [];
$sliders = $loggedIn ? get_stored_sliders() : [];
$services = $loggedIn ? get_stored_services() : [];

$editSlider = null;
if ($loggedIn && !empty($_GET['edit_slider'])) {
    foreach ($sliders as $sl) {
        if (($sl['id'] ?? '') === $_GET['edit_slider']) {
            $editSlider = $sl;
            break;
        }
    }
}
$editService = null;
if ($loggedIn && !empty($_GET['edit_service'])) {
    foreach ($services as $sr) {
        if (($sr['id'] ?? '') === $_GET['edit_service']) {
            $editService = $sr;
            break;
        }
    }
}

$activePage = 'admin';
$pageTitle = ($bn ? 'ক্লিনিক ওয়েবসাইট ও সিরিয়াল ড্যাশবোর্ড | ' : 'Clinic CMS & Serial Dashboard | ') . clinic_cfg('brand_bn');
require_once __DIR__ . '/includes/header.php';

$statusFilter = (string)($_GET['status'] ?? 'all');
$dateFilter = trim((string)($_GET['date'] ?? ''));
$filteredAppointments = array_values(array_filter($appointments, static function (array $row) use ($statusFilter, $dateFilter): bool {
    if ($statusFilter !== 'all' && ($row['status'] ?? '') !== $statusFilter) {
        return false;
    }
    if ($dateFilter !== '' && ($row['date'] ?? '') !== $dateFilter) {
        return false;
    }
    return true;
}));

$todayStr = date('Y-m-d');
$todayCount = count(array_filter($appointments, static fn($r) => ($r['date'] ?? '') === $todayStr && ($r['status'] ?? '') !== 'cancelled'));
$pendingCount = count(array_filter($appointments, static fn($r) => ($r['status'] ?? '') === 'pending'));
$unreadCount = count(array_filter($messages, static fn($m) => empty($m['read'])));
?>

<section class="py-10 bg-paper min-h-[78vh]">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <?php if (!$loggedIn): ?>
      <div class="max-w-md mx-auto bg-white rounded-3xl p-8 border border-paperBorder shadow-lg mt-6">
        <div class="w-12 h-12 rounded-2xl bg-navy text-white flex items-center justify-center mb-5 text-lg">
          <i class="fa-solid fa-lock"></i>
        </div>
        <h1 class="text-2xl font-bold text-ink mb-2"><?= $bn ? 'ডাক্তার ও ক্লিনিক ড্যাশবোর্ড' : 'Clinic CMS Dashboard' ?></h1>
        <p class="text-sm text-inkMuted mb-6"><?= $bn ? 'সিরিয়াল তালিকা, ব্যানার স্লাইডার, চিকিৎসা সেবা এবং ক্লিনিকের তথ্য এডিট করতে পাসওয়ার্ড দিয়ে লগইন করুন।' : 'Sign in to customize banners, treatments, clinic info, and manage appointments.' ?></p>

        <?php if ($loginError !== ''): ?>
          <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-medium"><?= e($loginError) ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="login">
          <div>
            <label class="block text-sm font-semibold text-ink mb-1.5"><?= $bn ? 'পাসওয়ার্ড' : 'Password' ?></label>
            <input type="password" name="password" required autofocus class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-navy outline-none" placeholder="••••••••••">
          </div>
          <button type="submit" class="w-full py-3.5 rounded-xl bg-navy text-white font-bold hover:bg-navy-dark transition cursor-pointer">
            <?= $bn ? 'লগইন করুন' : 'Sign In' ?>
          </button>
        </form>
        <p class="text-xs text-slate-400 mt-5 text-center"><?= $bn ? 'ডেমো পাসওয়ার্ড:' : 'Demo password:' ?> <code class="bg-slate-100 px-1.5 py-0.5 rounded text-slate-700">lalbagh@270278</code></p>
      </div>

    <?php else: ?>
      <!-- Dashboard Top Header -->
      <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
          <span class="text-xs font-bold uppercase tracking-wider text-brickAlert"><?= $bn ? 'সহজ ক্লিনিক কন্ট্রোল প্যানেল' : 'Clinic CMS Control Panel' ?></span>
          <h1 class="text-2xl sm:text-3xl font-bold text-ink mt-0.5"><?= $bn ? 'ড্যাশবোর্ড ও কাস্টমাইজেশন' : 'Dashboard & Customization' ?></h1>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
          <a href="<?= e(page_url('home')) ?>" target="_blank" class="px-4 py-2 rounded-xl bg-white border border-paperBorder text-sm font-semibold text-ink hover:bg-slate-50 inline-flex items-center gap-2">
            <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i> <?= $bn ? 'লাইভ সাইট দেখুন' : 'View Live Site' ?>
          </a>
          <a href="<?= e(page_url('admin', ['export' => 'csv'])) ?>" class="px-4 py-2 rounded-xl bg-clinicGreen text-white text-sm font-semibold hover:bg-clinicGreen-dark inline-flex items-center gap-2">
            <i class="fa-solid fa-download text-xs"></i> <?= $bn ? 'সিরিয়াল CSV' : 'Export CSV' ?>
          </a>
          <a href="<?= e(page_url('admin', ['logout' => '1'])) ?>" class="px-4 py-2 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 text-sm font-semibold hover:bg-rose-100">
            <?= $bn ? 'লগআউট' : 'Logout' ?>
          </a>
        </div>
      </div>

      <!-- KPI Summary Cards -->
      <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4 mb-6">
        <div class="bg-white p-4 rounded-2xl border border-paperBorder">
          <div class="text-xs text-inkMuted font-semibold"><?= $bn ? 'আজকের সিরিয়াল' : "Today's Serials" ?></div>
          <div class="text-2xl font-bold text-navy mt-1"><?= e(bn_digits($todayCount)) ?></div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-paperBorder">
          <div class="text-xs text-inkMuted font-semibold"><?= $bn ? 'অপেক্ষমাণ' : 'Pending' ?></div>
          <div class="text-2xl font-bold text-amber-600 mt-1"><?= e(bn_digits($pendingCount)) ?></div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-paperBorder">
          <div class="text-xs text-inkMuted font-semibold"><?= $bn ? 'হোম স্লাইডার' : 'Home Slides' ?></div>
          <div class="text-2xl font-bold text-ink mt-1"><?= e(bn_digits(count($sliders))) ?></div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-paperBorder">
          <div class="text-xs text-inkMuted font-semibold"><?= $bn ? 'চিকিৎসা সেবা' : 'Treatments' ?></div>
          <div class="text-2xl font-bold text-ink mt-1"><?= e(bn_digits(count($services))) ?></div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-paperBorder col-span-2 lg:col-span-1">
          <div class="text-xs text-inkMuted font-semibold"><?= $bn ? 'অপঠিত বার্তা' : 'Unread Messages' ?></div>
          <div class="text-2xl font-bold text-brickAlert mt-1"><?= e(bn_digits($unreadCount)) ?></div>
        </div>
      </div>

      <!-- Navigation Tabs -->
      <div class="flex flex-wrap gap-2 mb-6 border-b border-paperBorder pb-3">
        <?php
        $tabs = [
            'appointments' => ['icon' => 'fa-calendar-check', 'bn' => 'সিরিয়াল তালিকা (' . bn_digits(count($appointments)) . ')', 'en' => 'Serials (' . count($appointments) . ')'],
            'sliders'      => ['icon' => 'fa-images', 'bn' => 'হোম স্লাইডার ব্যানার (' . bn_digits(count($sliders)) . ')', 'en' => 'Home Sliders (' . count($sliders) . ')'],
            'services'     => ['icon' => 'fa-stethoscope', 'bn' => 'চিকিৎসা ও বিস্তারিত (' . bn_digits(count($services)) . ')', 'en' => 'Treatments (' . count($services) . ')'],
            'clinic_info'  => ['icon' => 'fa-hospital', 'bn' => 'ক্লিনিকের তথ্য, সময় ও ছবি', 'en' => 'Clinic Info & Settings'],
            'messages'     => ['icon' => 'fa-envelope', 'bn' => 'রোগীর বার্তা (' . bn_digits(count($messages)) . ')', 'en' => 'Messages (' . count($messages) . ')'],
        ];
        foreach ($tabs as $tk => $tv):
            $isActive = ($activeTab === $tk);
        ?>
          <a href="<?= e(page_url('admin', ['tab' => $tk])) ?>" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold transition <?= $isActive ? 'bg-navy text-white shadow-sm' : 'bg-white text-ink border border-paperBorder hover:bg-slate-100' ?>">
            <i class="fa-solid <?= e($tv['icon']) ?> text-xs"></i>
            <?= e($bn ? $tv['bn'] : $tv['en']) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <?php if ($flashMsg !== ''): ?>
        <div class="mb-6 p-4 rounded-xl <?= $flashType === 'error' ? 'bg-rose-50 border border-rose-200 text-rose-800' : 'bg-emerald-50 border border-emerald-200 text-emerald-800' ?> text-sm font-semibold flex items-center gap-2">
          <i class="fa-solid <?= $flashType === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check' ?> shrink-0"></i>
          <?= e($flashMsg) ?>
        </div>
      <?php endif; ?>

      <!-- TAB 1: APPOINTMENTS -->
      <?php if ($activeTab === 'appointments'): ?>
        <form method="GET" action="<?= e(page_url('admin')) ?>" class="bg-white p-4 rounded-2xl border border-paperBorder mb-6 flex flex-wrap items-end gap-4">
          <input type="hidden" name="tab" value="appointments">
          <div>
            <label class="block text-xs font-semibold text-inkMuted mb-1"><?= $bn ? 'তারিখ ফিল্টার' : 'Filter by Date' ?></label>
            <input type="date" name="date" value="<?= e($dateFilter) ?>" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
          </div>
          <div>
            <label class="block text-xs font-semibold text-inkMuted mb-1"><?= $bn ? 'অবস্থা' : 'Status' ?></label>
            <select name="status" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white">
              <option value="all"><?= $bn ? 'সব' : 'All' ?></option>
              <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>><?= $bn ? 'অপেক্ষমাণ' : 'Pending' ?></option>
              <option value="confirmed" <?= $statusFilter === 'confirmed' ? 'selected' : '' ?>><?= $bn ? 'নিশ্চিত' : 'Confirmed' ?></option>
              <option value="completed" <?= $statusFilter === 'completed' ? 'selected' : '' ?>><?= $bn ? 'সম্পন্ন' : 'Completed' ?></option>
              <option value="cancelled" <?= $statusFilter === 'cancelled' ? 'selected' : '' ?>><?= $bn ? 'বাতিল' : 'Cancelled' ?></option>
            </select>
          </div>
          <button type="submit" class="px-5 py-2 rounded-xl bg-navy text-white text-sm font-bold cursor-pointer hover:bg-navy-dark"><?= $bn ? 'ফিল্টার' : 'Filter' ?></button>
          <a href="<?= e(page_url('admin', ['tab' => 'appointments'])) ?>" class="px-4 py-2 rounded-xl bg-slate-100 text-ink text-sm font-semibold"><?= $bn ? 'রিসেট' : 'Reset' ?></a>
        </form>

        <div class="bg-white rounded-3xl border border-paperBorder overflow-hidden shadow-sm">
          <div class="px-6 py-4 border-b border-paperBorder flex items-center justify-between">
            <h2 class="text-lg font-bold text-ink"><?= $bn ? 'রোগীদের সিরিয়াল তালিকা' : 'Patient Serial Queue' ?></h2>
            <span class="text-xs text-inkMuted"><?= $bn ? 'JSON ফাইল ভিত্তিক সুরক্ষিত ডেটা (ডাটাবেজ ছাড়াই)' : 'Atomic file-locked JSON storage' ?></span>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
              <thead class="bg-paper text-inkMuted uppercase text-xs font-bold border-b border-paperBorder">
                <tr>
                  <th class="px-4 py-3"><?= $bn ? 'টোকেন / কোড' : 'Token / Code' ?></th>
                  <th class="px-4 py-3"><?= $bn ? 'রোগী ও WhatsApp' : 'Patient & WhatsApp' ?></th>
                  <th class="px-4 py-3"><?= $bn ? 'সেবা ও তারিখ' : 'Service & Date' ?></th>
                  <th class="px-4 py-3"><?= $bn ? 'পূর্বের চিকিৎসা ও বিবরণ' : 'Prior Treatment & Notes' ?></th>
                  <th class="px-4 py-3"><?= $bn ? 'অবস্থা' : 'Status' ?></th>
                  <th class="px-4 py-3 text-right"><?= $bn ? 'পদক্ষেপ' : 'Actions' ?></th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <?php if (empty($filteredAppointments)): ?>
                  <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400"><?= $bn ? 'কোনো সিরিয়াল পাওয়া যায়নি।' : 'No appointments found.' ?></td></tr>
                <?php else: ?>
                  <?php foreach ($filteredAppointments as $row): ?>
                    <tr class="hover:bg-slate-50 align-top">
                      <td class="px-4 py-3">
                        <div class="text-base font-bold text-navy">#<?= e(bn_digits((string)$row['token_number'])) ?></div>
                        <div class="font-mono text-xs text-inkMuted"><?= e($row['serial_code']) ?></div>
                      </td>
                      <td class="px-4 py-3">
                        <div class="font-bold text-ink"><?= e($row['name']) ?></div>
                        <div class="text-xs text-inkMuted mt-0.5">
                          <a href="tel:<?= e($row['phone']) ?>" class="text-navy hover:underline"><?= e($row['phone']) ?></a>
                          <?php if (!empty($row['age'])): ?> · <?= $bn ? 'বয়স:' : 'Age:' ?> <?= e($row['age']) ?><?php endif; ?>
                        </div>
                        <?php if (!empty($row['patient_whatsapp'])): ?>
                          <?php $waDigits = preg_replace('/[^0-9]/', '', (string)$row['patient_whatsapp']); if (str_starts_with($waDigits, '0')) { $waDigits = '88' . $waDigits; } ?>
                          <a href="https://wa.me/<?= e($waDigits) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1 mt-1 text-[11px] font-semibold text-clinicGreen bg-emerald-50 px-2 py-0.5 rounded-full">
                            WhatsApp: <?= e($row['patient_whatsapp']) ?>
                          </a>
                        <?php endif; ?>
                      </td>
                      <td class="px-4 py-3">
                        <div class="font-semibold text-ink"><?= e($row['service']) ?></div>
                        <div class="text-xs text-inkMuted mt-0.5"><?= e($row['date']) ?> · <?= e($row['time_slot']) ?></div>
                      </td>
                      <td class="px-4 py-3 max-w-xs">
                        <?php if (($row['prior_treatment'] ?? 'no') === 'yes'): ?>
                          <span class="inline-block px-2 py-0.5 rounded bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-bold mb-1">
                            <?= $bn ? 'পূর্বে অন্য ডাক্তার দেখিয়েছেন' : 'Prior Doctor Visit' ?>
                          </span>
                          <?php if (!empty($row['prior_doctor_details'])): ?>
                            <div class="text-xs text-ink mb-1"><?= e($row['prior_doctor_details']) ?></div>
                          <?php endif; ?>
                        <?php else: ?>
                          <span class="text-[11px] text-slate-400"><?= $bn ? 'নতুন/পূর্বের চিকিৎসা নেই' : 'No prior doctor visit' ?></span>
                        <?php endif; ?>
                        <?php if (!empty($row['notes'])): ?>
                          <div class="text-xs text-inkMuted mt-0.5"><strong><?= $bn ? 'সমস্যা:' : 'Notes:' ?></strong> <?= e($row['notes']) ?></div>
                        <?php endif; ?>
                      </td>
                      <td class="px-4 py-3">
                        <?php
                        $st = (string)($row['status'] ?? 'pending');
                        $stCls = match ($st) {
                            'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'completed' => 'bg-teal-50 text-teal-800 border-teal-200',
                            'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
                            default     => 'bg-amber-50 text-amber-700 border-amber-200',
                        };
                        ?>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold border <?= $stCls ?>"><?= e(ucfirst($st)) ?></span>
                      </td>
                      <td class="px-4 py-3 text-right">
                        <div class="flex flex-col sm:flex-row items-end justify-end gap-1.5">
                          <form method="POST" class="inline-flex items-center gap-1.5">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                            <select name="status" class="px-2 py-1 rounded-lg border border-slate-300 text-xs bg-white">
                              <option value="pending" <?= $st === 'pending' ? 'selected' : '' ?>>Pending</option>
                              <option value="confirmed" <?= $st === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                              <option value="completed" <?= $st === 'completed' ? 'selected' : '' ?>>Completed</option>
                              <option value="cancelled" <?= $st === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-navy text-white text-xs font-bold cursor-pointer hover:bg-navy-dark"><?= $bn ? 'আপডেট' : 'Save' ?></button>
                          </form>
                          <form method="POST" onsubmit="return confirm('<?= $bn ? 'এই সিরিয়ালটি নিশ্চিতভাবে ডিলিট করতে চান?' : 'Delete this appointment?' ?>');">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="delete_appointment">
                            <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold hover:bg-rose-100 cursor-pointer">
                              <?= $bn ? 'ডিলিট' : 'Delete' ?>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

      <!-- TAB 2: HOME BANNER SLIDERS -->
      <?php elseif ($activeTab === 'sliders'): ?>
        <div class="grid lg:grid-cols-12 gap-6 items-start">
          <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-paperBorder shadow-sm">
            <div class="flex items-center justify-between mb-4">
              <h2 class="text-lg font-bold text-ink">
                <?= $editSlider ? ($bn ? 'স্লাইডার ব্যানার এডিট করুন' : 'Edit Banner Slide') : ($bn ? 'নতুন হোম ব্যানার যুক্ত করুন' : 'Add New Home Banner') ?>
              </h2>
              <?php if ($editSlider): ?>
                <a href="<?= e(page_url('admin', ['tab' => 'sliders'])) ?>" class="text-xs font-bold text-brickAlert hover:underline"><?= $bn ? '+ নতুন বানান' : '+ Add New' ?></a>
              <?php endif; ?>
            </div>
            <form method="POST" enctype="multipart/form-data" class="space-y-3.5 text-sm">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="action" value="save_slider">
              <input type="hidden" name="slider_id" value="<?= e($editSlider['id'] ?? '') ?>">

              <div>
                <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'ছোট ব্যাজ (বাংলা)' : 'Badge (Bangla)' ?></label>
                <input type="text" name="badge_bn" value="<?= e($editSlider['badge_bn'] ?? '') ?>" placeholder="লালবাগ, পুরান ঢাকা · সকাল ১০টা – রাত ১০টা" class="w-full px-3.5 py-2 rounded-xl border border-slate-300">
              </div>
              <div>
                <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'বড় শিরোনাম (বাংলা) *' : 'Headline (Bangla) *' ?></label>
                <input type="text" name="title_bn" required value="<?= e($editSlider['title_bn'] ?? '') ?>" placeholder="দাঁত ও মুখের আধুনিক চিকিৎসা..." class="w-full px-3.5 py-2 rounded-xl border border-slate-300">
              </div>
              <div>
                <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'সংক্ষিপ্ত বিবরণ (বাংলা)' : 'Subtitle (Bangla)' ?></label>
                <textarea name="subtitle_bn" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-slate-300"><?= e($editSlider['subtitle_bn'] ?? '') ?></textarea>
              </div>
              <div class="grid sm:grid-cols-2 gap-3">
                <div>
                  <label class="block text-xs font-bold text-inkMuted mb-1">Badge (English)</label>
                  <input type="text" name="badge_en" value="<?= e($editSlider['badge_en'] ?? '') ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300">
                </div>
                <div>
                  <label class="block text-xs font-bold text-inkMuted mb-1">Headline (English)</label>
                  <input type="text" name="title_en" value="<?= e($editSlider['title_en'] ?? '') ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300">
                </div>
              </div>
              <div>
                <label class="block text-xs font-bold text-inkMuted mb-1">Subtitle (English)</label>
                <textarea name="subtitle_en" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-slate-300"><?= e($editSlider['subtitle_en'] ?? '') ?></textarea>
              </div>
              <div>
                <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'ব্যানার ছবি আপলোড (JPG/PNG/WEBP)' : 'Upload Banner Image' ?></label>
                <input type="file" name="slider_image_file" accept="image/jpeg,image/png,image/webp" class="w-full text-xs file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-navy/10 file:text-navy file:font-semibold">
              </div>
              <div>
                <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'অথবা ছবির পাথ/URL' : 'Or Image Path' ?></label>
                <input type="text" name="image" value="<?= e($editSlider['image'] ?? 'assets/images/clinic-banner.jpg') ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-mono text-xs">
              </div>
              <div class="grid sm:grid-cols-2 gap-3">
                <div>
                  <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'বাটনের লেখা (বাংলা)' : 'CTA Text (BN)' ?></label>
                  <input type="text" name="cta_bn" value="<?= e($editSlider['cta_bn'] ?? 'অনলাইন সিরিয়াল নিন') ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300">
                </div>
                <div>
                  <label class="block text-xs font-bold text-inkMuted mb-1">CTA Text (EN)</label>
                  <input type="text" name="cta_en" value="<?= e($editSlider['cta_en'] ?? 'Book Serial Now') ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300">
                </div>
              </div>
              <div>
                <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'বাটন লিংক' : 'CTA Link' ?></label>
                <input type="text" name="cta_link" value="<?= e($editSlider['cta_link'] ?? '#book-serial') ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-mono text-xs">
              </div>
              <button type="submit" class="w-full py-3 rounded-xl bg-navy text-white font-bold hover:bg-navy-dark transition cursor-pointer">
                <?= $editSlider ? ($bn ? 'স্লাইড আপডেট করুন' : 'Update Slide') : ($bn ? 'নতুন স্লাইড যুক্ত করুন' : 'Add Slide') ?>
              </button>
            </form>
          </div>

          <div class="lg:col-span-7 space-y-4">
            <div class="flex items-center justify-between">
              <h3 class="text-base font-bold text-ink"><?= $bn ? 'বর্তমান হোম ব্যানারগুলো' : 'Active Home Banners' ?></h3>
              <form method="POST" onsubmit="return confirm('<?= $bn ? 'ডিফল্ট ৩টি ব্যানার ফিরিয়ে আনতে চান?' : 'Restore default slides?' ?>');">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="reset_sliders">
                <button type="submit" class="text-xs font-bold text-inkMuted hover:text-navy underline cursor-pointer"><?= $bn ? 'ডিফল্ট রিসেট' : 'Restore Defaults' ?></button>
              </form>
            </div>
            <?php foreach ($sliders as $sl): ?>
              <div class="bg-white rounded-2xl p-4 border border-paperBorder flex flex-col sm:flex-row gap-4 items-start">
                <img src="<?= e(asset_url((string)$sl['image'])) ?>" alt="<?= e($sl['title_bn']) ?>" class="w-full sm:w-36 h-28 object-cover rounded-xl bg-slate-100 shrink-0">
                <div class="flex-1 min-w-0">
                  <span class="text-[11px] font-bold text-brickAlert uppercase"><?= e($sl['badge_bn'] ?? '') ?></span>
                  <h4 class="font-bold text-ink text-base leading-snug mt-0.5"><?= e($sl['title_bn'] ?? '') ?></h4>
                  <p class="text-xs text-inkMuted mt-1"><?= e($sl['subtitle_bn'] ?? '') ?></p>
                  <div class="flex flex-wrap gap-2 mt-3">
                    <a href="<?= e(page_url('admin', ['tab' => 'sliders', 'edit_slider' => (string)$sl['id']])) ?>" class="px-3 py-1 rounded-lg bg-navy/10 text-navy text-xs font-bold hover:bg-navy/20">
                      <?= $bn ? 'এডিট' : 'Edit' ?>
                    </a>
                    <?php if (count($sliders) > 1): ?>
                      <form method="POST" onsubmit="return confirm('<?= $bn ? 'এই ব্যানারটি ডিলিট করতে চান?' : 'Delete this slide?' ?>');">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="delete_slider">
                        <input type="hidden" name="slider_id" value="<?= e($sl['id']) ?>">
                        <button type="submit" class="px-3 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold hover:bg-rose-100 cursor-pointer">
                          <?= $bn ? 'ডিলিট' : 'Delete' ?>
                        </button>
                      </form>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

      <!-- TAB 3: SERVICES & TREATMENT DETAILS -->
      <?php elseif ($activeTab === 'services'): ?>
        <div class="grid lg:grid-cols-12 gap-6 items-start">
          <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-paperBorder shadow-sm">
            <div class="flex items-center justify-between mb-4">
              <h2 class="text-lg font-bold text-ink">
                <?= $editService ? ($bn ? 'চিকিৎসা সেবা এডিট করুন' : 'Edit Treatment') : ($bn ? 'নতুন চিকিৎসা সেবা যুক্ত করুন' : 'Add New Treatment') ?>
              </h2>
              <?php if ($editService): ?>
                <a href="<?= e(page_url('admin', ['tab' => 'services'])) ?>" class="text-xs font-bold text-brickAlert hover:underline"><?= $bn ? '+ নতুন সেবা' : '+ Add New' ?></a>
              <?php endif; ?>
            </div>
            <form method="POST" class="space-y-3 text-sm">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="action" value="save_service">
              <input type="hidden" name="service_id" value="<?= e($editService['id'] ?? '') ?>">

              <div class="grid grid-cols-2 gap-3">
                <div>
                  <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'ক্রম নম্বর' : 'Order #' ?></label>
                  <input type="text" name="num" value="<?= e($editService['num'] ?? '') ?>" placeholder="09" class="w-full px-3.5 py-2 rounded-xl border border-slate-300">
                </div>
                <div>
                  <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'আইকন' : 'Icon' ?></label>
                  <select name="icon" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white">
                    <?php
                    $icons = ['fa-x-ray', 'fa-tooth', 'fa-teeth-open', 'fa-shield-halved', 'fa-person-pregnant', 'fa-baby', 'fa-stethoscope', 'fa-hand-holding-medical'];
                    $curIcon = $editService['icon'] ?? 'fa-stethoscope';
                    foreach ($icons as $ic):
                    ?>
                      <option value="<?= e($ic) ?>" <?= $curIcon === $ic ? 'selected' : '' ?>><?= e($ic) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <div>
                <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'সেবার নাম (বাংলা) *' : 'Title (Bangla) *' ?></label>
                <input type="text" name="title_bn" required value="<?= e($editService['title_bn'] ?? '') ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300">
              </div>
              <div>
                <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'সংক্ষিপ্ত বিবরণ (বাংলা) *' : 'Short Summary (Bangla) *' ?></label>
                <textarea name="desc_bn" required rows="2" class="w-full px-3.5 py-2 rounded-xl border border-slate-300"><?= e($editService['desc_bn'] ?? '') ?></textarea>
              </div>
              <div>
                <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'বিস্তারিত চিকিৎসা তথ্য (বাংলা)' : 'Full Treatment Details (Bangla)' ?></label>
                <textarea name="details_bn" rows="3" class="w-full px-3.5 py-2 rounded-xl border border-slate-300" placeholder="<?= $bn ? 'রোগী কীভাবে উপকৃত হবেন, কী পদ্ধতি ও যন্ত্র ব্যবহার হয় তা বিস্তারিত লিখুন...' : 'Explain procedure, equipment, and benefits...' ?>"><?= e($editService['details_bn'] ?? '') ?></textarea>
              </div>
              <div>
                <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'ট্যাগ (কমা দিয়ে আলাদা করুন)' : 'Tags (comma separated, BN)' ?></label>
                <input type="text" name="tags_bn" value="<?= e(implode(', ', $editService['tags_bn'] ?? [])) ?>" placeholder="রুট ক্যানেল, ক্যাপ, ফিলিং" class="w-full px-3.5 py-2 rounded-xl border border-slate-300">
              </div>
              <div class="pt-2 border-t border-slate-100 space-y-2.5">
                <div class="text-xs font-bold text-slate-400">English Translation (Optional)</div>
                <input type="text" name="title_en" value="<?= e($editService['title_en'] ?? '') ?>" placeholder="Title (EN)" class="w-full px-3.5 py-2 rounded-xl border border-slate-300">
                <textarea name="desc_en" rows="2" placeholder="Summary (EN)" class="w-full px-3.5 py-2 rounded-xl border border-slate-300"><?= e($editService['desc_en'] ?? '') ?></textarea>
                <textarea name="details_en" rows="2" placeholder="Full Treatment Details (EN)" class="w-full px-3.5 py-2 rounded-xl border border-slate-300"><?= e($editService['details_en'] ?? '') ?></textarea>
                <input type="text" name="tags_en" value="<?= e(implode(', ', $editService['tags_en'] ?? [])) ?>" placeholder="Tags EN (comma separated)" class="w-full px-3.5 py-2 rounded-xl border border-slate-300">
              </div>
              <button type="submit" class="w-full py-3 rounded-xl bg-navy text-white font-bold hover:bg-navy-dark transition cursor-pointer">
                <?= $editService ? ($bn ? 'সেবা আপডেট করুন' : 'Update Service') : ($bn ? 'নতুন সেবা যুক্ত করুন' : 'Add Service') ?>
              </button>
            </form>
          </div>

          <div class="lg:col-span-7 space-y-3">
            <div class="flex items-center justify-between">
              <h3 class="text-base font-bold text-ink"><?= $bn ? 'সকল চিকিৎসা সেবা ও বিস্তারিত' : 'All Services & Detailed Treatments' ?></h3>
              <form method="POST" onsubmit="return confirm('<?= $bn ? 'ডিফল্ট ৮টি চিকিৎসা সেবা ফিরিয়ে আনতে চান?' : 'Restore default services?' ?>');">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="reset_services">
                <button type="submit" class="text-xs font-bold text-inkMuted hover:text-navy underline cursor-pointer"><?= $bn ? 'ডিফল্ট রিসেট' : 'Restore Defaults' ?></button>
              </form>
            </div>
            <?php foreach ($services as $sr): ?>
              <div class="bg-white rounded-2xl p-4 border border-paperBorder">
                <div class="flex items-start justify-between gap-3">
                  <div>
                    <span class="text-xs font-bold text-slate-400">#<?= e($sr['num']) ?></span>
                    <h4 class="font-bold text-ink text-base inline ml-1"><?= e($sr['title_bn']) ?></h4>
                    <p class="text-xs text-inkMuted mt-1"><?= e($sr['desc_bn']) ?></p>
                    <?php if (!empty($sr['details_bn'])): ?>
                      <p class="text-xs text-ink bg-paper border border-paperBorder rounded-xl p-2.5 mt-2">
                        <strong><?= $bn ? 'বিস্তারিত:' : 'Details:' ?></strong> <?= e($sr['details_bn']) ?>
                      </p>
                    <?php endif; ?>
                  </div>
                  <div class="flex shrink-0 gap-1.5">
                    <a href="<?= e(page_url('admin', ['tab' => 'services', 'edit_service' => (string)$sr['id']])) ?>" class="px-3 py-1 rounded-lg bg-navy/10 text-navy text-xs font-bold hover:bg-navy/20">
                      <?= $bn ? 'এডিট' : 'Edit' ?>
                    </a>
                    <form method="POST" onsubmit="return confirm('<?= $bn ? 'এই সেবাটি ডিলিট করতে চান?' : 'Delete this service?' ?>');">
                      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                      <input type="hidden" name="action" value="delete_service">
                      <input type="hidden" name="service_id" value="<?= e($sr['id']) ?>">
                      <button type="submit" class="px-3 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold hover:bg-rose-100 cursor-pointer">
                        <?= $bn ? 'ডিলিট' : 'Delete' ?>
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

      <!-- TAB 4: CLINIC INFO & SETTINGS -->
      <?php elseif ($activeTab === 'clinic_info'): ?>
        <form method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl p-6 sm:p-8 border border-paperBorder shadow-sm max-w-4xl space-y-6">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="save_clinic_info">

          <div class="border-b border-paperBorder pb-4">
            <h2 class="text-xl font-bold text-ink"><?= $bn ? 'ক্লিনিকের মূল তথ্য, ফোন ও ছবি কাস্টমাইজ করুন' : 'Customize Clinic Info, Contact & Photo' ?></h2>
            <p class="text-xs text-inkMuted mt-0.5"><?= $bn ? 'এখানে পরিবর্তন করলে পুরো ওয়েবসাইটে (হোম, হেডার, ফুটার, WhatsApp লিংক) সাথে সাথে আপডেট হবে।' : 'Changes immediately update across the Home page, header, footer, and WhatsApp links.' ?></p>
          </div>

          <div class="grid sm:grid-cols-2 gap-4 text-sm">
            <div>
              <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'ক্লিনিকের নাম (বাংলা)' : 'Clinic Name (BN)' ?></label>
              <input type="text" name="brand_bn" value="<?= e(clinic_cfg('brand_bn')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
            </div>
            <div>
              <label class="block text-xs font-bold text-inkMuted mb-1">Clinic Name (English)</label>
              <input type="text" name="brand_en" value="<?= e(clinic_cfg('brand_en')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
            </div>
            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'হোমপেজ ক্লিনিক পরিচিতি / বিস্তারিত (বাংলা)' : 'Home Clinic Info Summary (BN)' ?></label>
              <textarea name="clinic_info_bn" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300"><?= e(clinic_cfg('clinic_info_bn')) ?></textarea>
            </div>
            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-inkMuted mb-1">Clinic Overview (English)</label>
              <textarea name="clinic_info_en" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300"><?= e(clinic_cfg('clinic_info_en')) ?></textarea>
            </div>
            <div>
              <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'মূল মোবাইল (লিংক)' : 'Primary Phone (Digits)' ?></label>
              <input type="text" name="phone_primary" value="<?= e(clinic_cfg('phone_primary')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
            </div>
            <div>
              <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'মূল মোবাইল (প্রদর্শিত)' : 'Primary Phone (Formatted)' ?></label>
              <input type="text" name="phone_primary_fmt" value="<?= e(clinic_cfg('phone_primary_fmt')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
            </div>
            <div>
              <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'হটলাইন ২ (লিংক)' : 'Hotline 2 (Digits)' ?></label>
              <input type="text" name="phone_sec" value="<?= e(clinic_cfg('phone_sec')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
            </div>
            <div>
              <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'হটলাইন ২ (প্রদর্শিত)' : 'Hotline 2 (Formatted)' ?></label>
              <input type="text" name="phone_sec_fmt" value="<?= e(clinic_cfg('phone_sec_fmt')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
            </div>
            <div>
              <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'WhatsApp আন্তর্জাতিক নম্বর (880 সহ)' : 'WhatsApp Number (with 880)' ?></label>
              <input type="text" name="whatsapp_intl" value="<?= e(clinic_cfg('whatsapp_intl')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono">
            </div>
            <div>
              <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'রোগী দেখার সময় (বাংলা)' : 'Visiting Hours (BN)' ?></label>
              <input type="text" name="hours_bn" value="<?= e(clinic_cfg('hours_bn')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
            </div>
            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'ঠিকানা (বাংলা)' : 'Address (BN)' ?></label>
              <input type="text" name="address_bn" value="<?= e(clinic_cfg('address_bn')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
            </div>
            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-inkMuted mb-1">Address (English)</label>
              <input type="text" name="address_en" value="<?= e(clinic_cfg('address_en')) ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
            </div>
            <div class="sm:col-span-2 border-t border-slate-100 pt-4">
              <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'ডাক্তারের প্রোফাইল ছবি পরিবর্তন (ঐচ্ছিক)' : 'Change Doctor Portrait Photo (Optional)' ?></label>
              <div class="flex flex-wrap items-center gap-4">
                <img src="<?= e(asset_url(clinic_cfg('doctor_portrait'))) ?>" alt="Doctor" class="w-16 h-16 rounded-xl object-cover border border-paperBorder">
                <input type="file" name="doctor_portrait_file" accept="image/jpeg,image/png,image/webp" class="text-xs file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-navy/10 file:text-navy file:font-semibold">
              </div>
            </div>
            <div class="sm:col-span-2 border-t border-slate-100 pt-4">
              <label class="block text-xs font-bold text-inkMuted mb-1"><?= $bn ? 'নতুন ড্যাশবোর্ড পাসওয়ার্ড সেট করুন (পরিবর্তন না করলে ফাঁকা রাখুন)' : 'Set New Admin Password (leave blank to keep current)' ?></label>
              <input type="password" name="new_admin_password" autocomplete="new-password" placeholder="<?= $bn ? 'নতুন পাসওয়ার্ড (কমপক্ষে ৬ অক্ষর)' : 'New password (min 6 chars)' ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300">
            </div>
          </div>

          <button type="submit" class="px-7 py-3.5 rounded-xl bg-navy text-white font-bold hover:bg-navy-dark transition cursor-pointer inline-flex items-center gap-2">
            <i class="fa-solid fa-floppy-disk"></i> <?= $bn ? 'সব পরিবর্তন সেভ করুন' : 'Save Clinic Settings' ?>
          </button>
        </form>

      <!-- TAB 5: MESSAGES -->
      <?php elseif ($activeTab === 'messages'): ?>
        <div class="bg-white rounded-3xl border border-paperBorder p-6 shadow-sm">
          <h2 class="text-lg font-bold text-ink mb-4"><?= $bn ? 'রোগীদের পাঠানো বার্তা' : 'Contact Inbox' ?></h2>
          <div class="space-y-3">
            <?php if (empty($messages)): ?>
              <p class="text-slate-400 text-sm py-8 text-center"><?= $bn ? 'এখনও কোনো বার্তা নেই।' : 'No messages yet.' ?></p>
            <?php else: ?>
              <?php foreach ($messages as $m): ?>
                <div class="p-4 rounded-2xl border <?= empty($m['read']) ? 'border-navy/30 bg-blue-50/40' : 'border-paperBorder bg-paper/60' ?> flex flex-wrap justify-between gap-4">
                  <div>
                    <div class="font-bold text-ink text-sm">
                      <?= e($m['name']) ?> · <a href="tel:<?= e($m['phone']) ?>" class="text-navy hover:underline"><?= e($m['phone']) ?></a>
                    </div>
                    <p class="text-sm text-inkMuted mt-1"><?= e($m['message']) ?></p>
                    <div class="text-xs text-slate-400 mt-1.5"><?= e($m['created_at']) ?></div>
                  </div>
                  <div class="flex items-start gap-2">
                    <?php if (empty($m['read'])): ?>
                      <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="mark_read">
                        <input type="hidden" name="id" value="<?= e($m['id']) ?>">
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs font-bold hover:bg-slate-100 cursor-pointer"><?= $bn ? 'পঠিত' : 'Mark Read' ?></button>
                      </form>
                    <?php endif; ?>
                    <form method="POST" onsubmit="return confirm('<?= $bn ? 'বার্তাটি ডিলিট করতে চান?' : 'Delete message?' ?>');">
                      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                      <input type="hidden" name="action" value="delete_message">
                      <input type="hidden" name="id" value="<?= e($m['id']) ?>">
                      <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold hover:bg-rose-100 cursor-pointer"><?= $bn ? 'ডিলিট' : 'Delete' ?></button>
                    </form>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>

    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
