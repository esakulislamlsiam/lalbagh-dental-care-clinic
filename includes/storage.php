<?php
declare(strict_types=1);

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
    $appointments = get_appointments();
    $date = $input['date'] ?? date('Y-m-d');
    $dateCompact = str_replace('-', '', $date);

    $sameDayCount = 0;
    foreach ($appointments as $item) {
        if (($item['date'] ?? '') === $date) {
            $sameDayCount++;
        }
    }
    $tokenNumber = $sameDayCount + 1;
    $serialCode = sprintf('LDC-%s-%02d', substr($dateCompact, 2), $tokenNumber);

    $record = [
        'id'           => bin2hex(random_bytes(6)),
        'serial_code'  => $serialCode,
        'token_number' => $tokenNumber,
        'name'         => trim((string) ($input['name'] ?? '')),
        'phone'        => normalize_bd_phone((string) ($input['phone'] ?? '')),
        'age'          => trim((string) ($input['age'] ?? '')),
        'service'      => trim((string) ($input['service'] ?? '')),
        'date'         => $date,
        'time_slot'    => trim((string) ($input['time_slot'] ?? '10:00-13:00')),
        'notes'        => trim((string) ($input['notes'] ?? '')),
        'status'       => 'pending',
        'created_at'   => date('Y-m-d H:i:s'),
    ];

    array_unshift($appointments, $record);
    write_json_store('appointments.json', $appointments);
    return $record;
}

function find_appointments_by_query(string $query): array
{
    $q = trim($query);
    if ($q === '') {
        return [];
    }
    $qUpper = strtoupper($q);
    $qPhone = normalize_bd_phone($q);
    $results = [];

    foreach (get_appointments() as $appt) {
        if (strtoupper($appt['serial_code'] ?? '') === $qUpper) {
            $results[] = $appt;
            continue;
        }
        if ($qPhone !== '' && strlen($qPhone) >= 6 && str_contains((string) ($appt['phone'] ?? ''), $qPhone)) {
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
    $appointments = get_appointments();
    foreach ($appointments as &$appt) {
        if (($appt['id'] ?? '') === $id) {
            $appt['status'] = $status;
            $appt['updated_at'] = date('Y-m-d H:i:s');
            write_json_store('appointments.json', $appointments);
            return true;
        }
    }
    return false;
}

function get_messages(): array
{
    return read_json_store('messages.json', []);
}

function create_message(array $input): array
{
    $messages = get_messages();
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
    write_json_store('messages.json', $messages);
    return $record;
}

function mark_message_read(string $id): bool
{
    $messages = get_messages();
    foreach ($messages as &$m) {
        if (($m['id'] ?? '') === $id) {
            $m['read'] = true;
            write_json_store('messages.json', $messages);
            return true;
        }
    }
    return false;
}
