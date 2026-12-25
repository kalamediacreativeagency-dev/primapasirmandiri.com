<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';

if (is_admin_logged_in()) {
    header('Location: ' . url('admin/index.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        $remember = !empty($_POST['remember']);
        $st = db()->prepare('SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1');
        $st->execute([$username, $username]);
        $user = $st->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['cms_admin_id'] = (int)$user['id'];
            $_SESSION['cms_admin_name'] = $user['display_name'];
            if ($remember) {
                set_remember_cookie((int)$user['id']);
            }
            header('Location: ' . url('admin/index.php'));
            exit;
        }
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin CMS – <?= e(setting('site_name')) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#162238 0%,#0f1828 100%);font-family:'Lato',sans-serif;padding:20px}
        .card{background:#fff;border-radius:20px;padding:38px 34px;width:100%;max-width:410px;box-shadow:0 24px 60px rgba(0,0,0,.35)}
        .logo{background:#162238;padding:12px 18px;border-radius:12px;display:inline-flex;margin-bottom:20px}
        .logo img{height:36px}
        h1{font-family:'Bebas Neue',sans-serif;font-size:38px;letter-spacing:1.5px;color:#162238;margin:0 0 6px}
        p.sub{margin:0 0 24px;color:#64748b;font-size:14px}
        label{display:block;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#162238;margin-bottom:6px}
        input[type="text"],input[type="password"]{width:100%;padding:13px 15px;border:1px solid #d1d5db;border-radius:10px;font-size:15px}
        input[type="text"]{margin-bottom:16px}
        input[type="text"]:focus,input[type="password"]:focus{outline:none;border-color:#EF7416}
        .pw-wrap{position:relative;margin-bottom:14px}
        .pw-wrap input{padding-right:46px}
        .pw-toggle{position:absolute;right:10px;top:50%;transform:translateY(-50%);background:transparent;border:0;width:32px;height:32px;display:flex;align-items:center;justify-content:center;color:#64748b;cursor:pointer;padding:0;border-radius:8px}
        .pw-toggle:hover{color:#162238;background:#f1f5f9}
        .remember{display:flex;align-items:center;gap:8px;margin-bottom:20px;font-size:14px;color:#334155;cursor:pointer;user-select:none}
        .remember input{width:16px;height:16px;accent-color:#EF7416;margin:0;cursor:pointer}
        button[type="submit"]{width:100%;padding:14px;border:0;border-radius:50px;background:#EF7416;color:#fff;font-size:14px;font-weight:800;text-transform:uppercase;letter-spacing:1px;cursor:pointer}
        button[type="submit"]:hover{background:#d4630d}
        .err{background:#fee2e2;color:#991b1b;padding:12px 14px;border-radius:10px;font-size:13px;font-weight:700;margin-bottom:16px}
        .back{display:block;text-align:center;margin-top:18px;font-size:13px;color:#64748b;text-decoration:none}
        .back:hover{color:#EF7416}
    </style>
</head>
<body>
<div class="card">
    <div class="logo"><img src="<?= e(upload_url(setting('site_logo'))) ?>" alt="PPM"></div>
    <h1>Admin CMS</h1>
    <p class="sub">Masuk untuk mengelola produk, artikel, FAQ, dan pengaturan website.</p>
    <?php if ($error): ?><div class="err"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label for="username">Username atau Email</label>
        <input id="username" type="text" name="username" required placeholder="admin-ppm" autofocus autocomplete="username">
        <label for="password">Password</label>
        <div class="pw-wrap">
            <input id="password" type="password" name="password" required placeholder="••••••••" autocomplete="current-password">
            <button type="button" class="pw-toggle" id="pwToggle" aria-label="Tampilkan password" title="Tampilkan / Sembunyikan Password">
                <svg id="eyeOpen" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg id="eyeOff" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
            </button>
        </div>
        <label class="remember">
            <input type="checkbox" name="remember" value="1">
            <span>Ingat saya (30 hari)</span>
        </label>
        <button type="submit">Masuk Dashboard</button>
    </form>
    <a class="back" href="<?= e(url('/')) ?>">← Kembali ke Website</a>
</div>
<script>
const pwInput = document.getElementById('password');
const pwToggle = document.getElementById('pwToggle');
const eyeOpen = document.getElementById('eyeOpen');
const eyeOff = document.getElementById('eyeOff');
pwToggle.addEventListener('click', () => {
    const show = pwInput.type === 'password';
    pwInput.type = show ? 'text' : 'password';
    eyeOpen.style.display = show ? 'none' : 'block';
    eyeOff.style.display = show ? 'block' : 'none';
});
</script>
</body>
</html>
