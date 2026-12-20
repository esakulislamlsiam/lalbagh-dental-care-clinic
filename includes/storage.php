<?php
declare(strict_types=1);

/**
 * Atomic File-Locked JSON CMS & Appointment Persistence
 */

function ensure_storage_dir(): void
{
    if (!is_dir(STORAGE_DIR)) {
        mkdir(STORAGE_DIR, 0755, true);
    }
    $htaccess = STORAGE_DIR . DIRECTORY_SEPARATOR . '.htaccess';
    if (!file_exists($htaccess)) {
        file_put_contents($htaccess, "Require all denied\nDeny from all\n");
    }
}

function read_json_store(string $filename, array $default = []): array
{
    ensure_storage_dir();
    $path = STORAGE_DIR . DIRECTORY_SEPARATOR . $filename;
    if (!file_exists($path)) {
        write_json_store($filename, $default);
        return $default;
    }
    $fp = fopen($path, 'rb');
    if (!$fp) {
        return $default;
    }
    flock($fp, LOCK_SH);
    $content = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    if ($content === false || trim($content) === '') {
        return $default;
    }
    $decoded = json_decode($content, true);
    return is_array($decoded) ? $decoded : $default;
}

function write_json_store(string $filename, array $data): bool
{
    ensure_storage_dir();
    $path = STORAGE_DIR . DIRECTORY_SEPARATOR . $filename;
    $fp = fopen($path, 'c+b');
    if (!$fp) {
        return false;
    }
    flock($fp, LOCK_EX);
    ftruncate($fp, 0);
    rewind($fp);
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    $written = fwrite($fp, $json !== false ? $json : '[]');
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return $written !== false;
}

function mutate_json_store(string $filename, callable $mutator, array $default = []): mixed
{
    ensure_storage_dir();
    $path = STORAGE_DIR . DIRECTORY_SEPARATOR . $filename;
    $fp = fopen($path, 'c+b');
    if (!$fp) {
        return false;
    }
    flock($fp, LOCK_EX);
    rewind($fp);
    $raw = stream_get_contents($fp);
    $data = ($raw !== false && trim($raw) !== '') ? json_decode($raw, true) : $default;
    if (!is_array($data)) {
        $data = $default;
    }
    $result = $mutator($data);
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, $json !== false ? $json : '[]');
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return $result;
}

/* ==================== APPOINTMENTS ==================== */

function get_appointments(): array
{
    return read_json_store('appointments.json', []);
}

function count_booked_slots(string $date): array
{
    $counts = [];
    foreach (get_appointments() as $appt) {
        if (($appt['date'] ?? '') === $date && ($appt['status'] ?? 'pending') !== 'cancelled') {
            $slot = $appt['time_slot'] ?? '';
            if ($slot !== '') {
                $counts[$slot] = ($counts[$slot] ?? 0) + 1;
            }
        }
    }
    return $counts;
}

function create_appointment(array $input): array
{
    return mutate_json_store('appointments.json', static function (array &$appointments) use ($input): array {
        $date = (string) ($input['date'] ?? date('Y-m-d'));
        $dateCompact = str_replace('-', '', $date);

        $maxToken = 0;
        foreach ($appointments as $item) {
            if (($item['date'] ?? '') === $date && ($item['status'] ?? '') !== 'cancelled') {
                $tok = (int) ($item['token_number'] ?? 0);
                if ($tok > $maxToken) {
                    $maxToken = $tok;
                }
            }
        }
        $tokenNumber = $maxToken + 1;
        $serialCode = sprintf('LDC-%s-%02d', substr($dateCompact, 2), $tokenNumber);

        $record = [
            'id'                    => bin2hex(random_bytes(6)),
            'serial_code'           => $serialCode,
            'token_number'          => $tokenNumber,
            'name'                  => trim((string) ($input['name'] ?? '')),
            'phone'                 => normalize_bd_phone((string) ($input['phone'] ?? '')),
            'patient_whatsapp'      => normalize_bd_phone((string) ($input['patient_whatsapp'] ?? ($input['phone'] ?? ''))),
            'age'                   => trim((string) ($input['age'] ?? '')),
            'service'               => trim((string) ($input['service'] ?? '')),
            'date'                  => $date,
            'time_slot'             => trim((string) ($input['time_slot'] ?? '10:00-13:00')),
            'prior_treatment'       => ($input['prior_treatment'] ?? 'no') === 'yes' ? 'yes' : 'no',
            'prior_doctor_details'  => trim((string) ($input['prior_doctor_details'] ?? '')),
            'notes'                 => trim((string) ($input['notes'] ?? '')),
            'status'                => 'pending',
            'created_at'            => date('Y-m-d H:i:s'),
        ];

        array_unshift($appointments, $record);
        return $record;
    }, []);
}

function find_appointments_by_query(string $query): array
{
    $q = trim($query);
    if ($q === '') {
        return [];
    }
    $qUpper = strtoupper($q);
    $qPhone = normalize_bd_phone($q);
    $isFullCode = (bool) preg_match('/^LDC-\d{6}-\d{2,}$/', $qUpper);
    $isFullPhone = is_valid_bd_phone($q);

    if (!$isFullCode && !$isFullPhone) {
        return [];
    }

    $results = [];
    foreach (get_appointments() as $appt) {
        if ($isFullCode && strtoupper((string) ($appt['serial_code'] ?? '')) === $qUpper) {
            $results[] = $appt;
            continue;
        }
        if ($isFullPhone && (($appt['phone'] ?? '') === $qPhone || ($appt['patient_whatsapp'] ?? '') === $qPhone)) {
            $results[] = $appt;
        }
    }
    return $results;
}

function update_appointment_status(string $id, string $status): bool
{
    if (!in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
        return false;
    }
    return (bool) mutate_json_store('appointments.json', static function (array &$appointments) use ($id, $status): bool {
        foreach ($appointments as &$appt) {
            if (($appt['id'] ?? '') === $id) {
                $appt['status'] = $status;
                $appt['updated_at'] = date('Y-m-d H:i:s');
                return true;
            }
        }
        return false;
    }, []);
}

function delete_appointment(string $id): bool
{
    return (bool) mutate_json_store('appointments.json', static function (array &$appointments) use ($id): bool {
        $before = count($appointments);
        $appointments = array_values(array_filter($appointments, static fn($a) => ($a['id'] ?? '') !== $id));
        return count($appointments) < $before;
    }, []);
}

/* ==================== MESSAGES ==================== */

function get_messages(): array
{
    return read_json_store('messages.json', []);
}

function create_message(array $input): array
{
    return mutate_json_store('messages.json', static function (array &$messages) use ($input): array {
        $record = [
            'id'         => bin2hex(random_bytes(6)),
            'name'       => trim((string) ($input['name'] ?? '')),
            'phone'      => normalize_bd_phone((string) ($input['phone'] ?? '')),
            'subject'    => trim((string) ($input['subject'] ?? '')),
            'message'    => trim((string) ($input['message'] ?? '')),
            'read'       => false,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        array_unshift($messages, $record);
        return $record;
    }, []);
}

function mark_message_read(string $id): bool
{
    return (bool) mutate_json_store('messages.json', static function (array &$messages) use ($id): bool {
        foreach ($messages as &$m) {
            if (($m['id'] ?? '') === $id) {
                $m['read'] = true;
                return true;
            }
        }
        return false;
    }, []);
}

function delete_message(string $id): bool
{
    return (bool) mutate_json_store('messages.json', static function (array &$messages) use ($id): bool {
        $before = count($messages);
        $messages = array_values(array_filter($messages, static fn($m) => ($m['id'] ?? '') !== $id));
        return count($messages) < $before;
    }, []);
}

/* ==================== CMS: OVERRIDES, SLIDERS & SERVICES ==================== */

function get_site_overrides(): array
{
    return read_json_store('site_overrides.json', [
        'config' => [],
        'i18n'   => ['bn' => [], 'en' => []],
    ]);
}

function save_site_overrides(array $overrides): bool
{
    return write_json_store('site_overrides.json', $overrides);
}

function get_stored_services(): array
{
    $defaults = function_exists('get_default_services') ? get_default_services() : [];
    $data = read_json_store('services.json', $defaults);
    return !empty($data) ? $data : $defaults;
}

function save_stored_services(array $services): bool
{
    return write_json_store('services.json', array_values($services));
}

function get_stored_sliders(): array
{
    $defaults = function_exists('get_default_sliders') ? get_default_sliders() : [];
    $data = read_json_store('sliders.json', $defaults);
    return !empty($data) ? $data : $defaults;
}

function save_stored_sliders(array $sliders): bool
{
    return write_json_store('sliders.json', array_values($sliders));
}
