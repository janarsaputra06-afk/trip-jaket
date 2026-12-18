<?php
// Konfigurasi aplikasi dan lokasi penyimpanan JSON.
define('APP_NAME', 'SewaAcara');
define('DATA_DIR', __DIR__ . '/data');
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin123'); // Ganti sebelum digunakan di lingkungan publik.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0775, true);
}

function json_file(string $name): string {
    return DATA_DIR . '/' . $name . '.json';
}

function read_data(string $name): array {
    $file = json_file($name);
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([], JSON_PRETTY_PRINT));
    }
    $content = file_get_contents($file);
    $data = json_decode($content ?: '[]', true);
    return is_array($data) ? $data : [];
}

function write_data(string $name, array $data): bool {
    $json = json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents(json_file($name), $json, LOCK_EX) !== false;
}

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function rupiah($angka): string {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

function require_login(): void {
    if (empty($_SESSION['admin_logged_in'])) {
        header('Location: login.php');
        exit;
    }
}

function set_flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        echo '<div class="alert ' . e($flash['type']) . '">' . e($flash['message']) . '</div>';
        unset($_SESSION['flash']);
    }
}

function next_id(array $items): int {
    $ids = array_map(fn($item) => (int)($item['id'] ?? 0), $items);
    return $ids ? max($ids) + 1 : 1;
}
