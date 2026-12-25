<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_start();
}

define('CMS_ROOT', __DIR__);
define('CMS_DB_PATH', CMS_ROOT . '/data/cms.sqlite');
define('CMS_UPLOAD_DIR', CMS_ROOT . '/uploads');

function base_path(): string {
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $dir = str_replace('\\', '/', dirname($script));
    if (str_ends_with($dir, '/admin')) {
        $dir = str_replace('\\', '/', dirname($dir));
    }
    $dir = rtrim($dir, '/');
    return ($dir === '' || $dir === '.') ? '' : $dir;
}

function url(string $path = ''): string {
    $base = base_path();
    $p = ltrim($path, '/');
    return $base . ($p === '' ? '/' : '/' . $p);
}

function upload_url(string $rel): string {
    if ($rel === '') return '';
    if (preg_match('#^https?://#i', $rel)) return $rel;
    $rel = ltrim(str_replace('wp-content/uploads/', '', $rel), '/');
    return url('uploads/' . $rel);
}

function e(?string $str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function format_rupiah(float|int|string $amount): string {
    $n = (float)$amount;
    if ($n <= 0) return 'Hubungi Kami';
    return 'Rp ' . number_format($n, 0, ',', '.');
}

function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim((string)$text, '-') ?: 'item-' . time();
}

function wa_link(string $phone, string $message = ''): string {
    $clean = preg_replace('/[^0-9]/', '', $phone);
    if (str_starts_with($clean, '0')) {
        $clean = '62' . substr($clean, 1);
    }
    return 'https://wa.me/' . $clean . ($message !== '' ? '?text=' . rawurlencode($message) : '');
}

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    $isNew = !file_exists(CMS_DB_PATH);
    $pdo = new PDO('sqlite:' . CMS_DB_PATH, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON;');
    $pdo->exec('PRAGMA journal_mode = WAL;');

    if ($isNew) {
        require_once CMS_ROOT . '/seed.php';
        cms_init_and_seed($pdo);
    }
    return $pdo;
}

function setting(string $key, string $default = ''): string {
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            $stmt = db()->query('SELECT `key`, `value` FROM settings');
            foreach ($stmt->fetchAll() as $row) {
                $cache[$row['key']] = (string)$row['value'];
            }
        } catch (Throwable $e) {
            return $default;
        }
    }
    return $cache[$key] ?? $default;
}

function set_setting(string $key, string $value): void {
    $stmt = db()->prepare('INSERT INTO settings (`key`, `value`) VALUES (:k, :v) ON CONFLICT(`key`) DO UPDATE SET `value` = excluded.`value`');
    $stmt->execute([':k' => $key, ':v' => $value]);
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool {
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function ensure_remember_column(PDO $pdo): void {
    static $checked = false;
    if ($checked) return;
    $checked = true;
    try {
        $cols = $pdo->query('PRAGMA table_info(users)')->fetchAll();
        $has = false;
        foreach ($cols as $c) {
            if (($c['name'] ?? '') === 'remember_token') { $has = true; break; }
        }
        if (!$has) {
            $pdo->exec('ALTER TABLE users ADD COLUMN remember_token TEXT DEFAULT ""');
        }
    } catch (Throwable $e) {
        // ignore
    }
}

function set_remember_cookie(int $userId): void {
    $pdo = db();
    ensure_remember_column($pdo);
    $raw = bin2hex(random_bytes(32));
    $hash = hash('sha256', $raw);
    $pdo->prepare('UPDATE users SET remember_token = ? WHERE id = ?')->execute([$hash, $userId]);
    setcookie('ppm_remember', $userId . ':' . $raw, [
        'expires' => time() + 60 * 60 * 24 * 30, // 30 hari
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
}

function clear_remember_cookie(): void {
    if (!empty($_SESSION['cms_admin_id'])) {
        try {
            $pdo = db();
            ensure_remember_column($pdo);
            $pdo->prepare('UPDATE users SET remember_token = "" WHERE id = ?')->execute([(int)$_SESSION['cms_admin_id']]);
        } catch (Throwable $e) {}
    }
    setcookie('ppm_remember', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
}

function is_admin_logged_in(): bool {
    if (!empty($_SESSION['cms_admin_id'])) {
        return true;
    }
    $cookie = $_COOKIE['ppm_remember'] ?? '';
    if (is_string($cookie) && str_contains($cookie, ':')) {
        [$uid, $raw] = explode(':', $cookie, 2);
        if (ctype_digit($uid) && strlen($raw) === 64) {
            try {
                $pdo = db();
                ensure_remember_column($pdo);
                $st = $pdo->prepare('SELECT id, display_name, remember_token FROM users WHERE id = ? LIMIT 1');
                $st->execute([(int)$uid]);
                $user = $st->fetch();
                if ($user && !empty($user['remember_token']) && hash_equals($user['remember_token'], hash('sha256', $raw))) {
                    session_regenerate_id(true);
                    $_SESSION['cms_admin_id'] = (int)$user['id'];
                    $_SESSION['cms_admin_name'] = $user['display_name'];
                    return true;
                }
            } catch (Throwable $e) {}
        }
    }
    return false;
}

function require_admin(): void {
    if (!is_admin_logged_in()) {
        header('Location: ' . url('admin/login.php'));
        exit;
    }
}

function flash(string $type, string $msg): void {
    $_SESSION['cms_flash'] = ['type' => $type, 'msg' => $msg];
}

function get_flash(): ?array {
    if (empty($_SESSION['cms_flash'])) return null;
    $f = $_SESSION['cms_flash'];
    unset($_SESSION['cms_flash']);
    return $f;
}

function handle_image_upload(string $fieldName, string $subdir = '2026/custom'): ?string {
    if (empty($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $file = $_FILES[$fieldName];
    if ($file['size'] > 8 * 1024 * 1024) {
        throw new RuntimeException('Ukuran gambar maksimal 8 MB.');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Format gambar harus JPG, PNG, WebP, atau GIF.');
    }
    $ext = $allowed[$mime];
    $safeName = slugify(pathinfo($file['name'], PATHINFO_FILENAME)) . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
    $dir = CMS_UPLOAD_DIR . '/' . trim($subdir, '/');
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $dest = $dir . '/' . $safeName;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Gagal menyimpan file gambar.');
    }
    return trim($subdir, '/') . '/' . $safeName;
}
