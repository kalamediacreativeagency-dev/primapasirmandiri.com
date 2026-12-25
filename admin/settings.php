<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
require_admin();

$pdo = db();
$editableKeys = [
    'site_name', 'site_tagline', 'site_description', 'whatsapp', 'whatsapp_display',
    'email', 'address', 'hours', 'maps_query',
    'social_facebook', 'social_instagram', 'social_tiktok',
    'hero_badge', 'hero_title', 'hero_subtitle', 'about_home_text', 'service_areas', 'footer_copyright',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $op = $_POST['op'] ?? 'settings';
    if ($op === 'settings') {
        foreach ($editableKeys as $k) {
            if (isset($_POST[$k])) {
                set_setting($k, trim((string)$_POST[$k]));
            }
        }
        flash('success', 'Pengaturan website berhasil disimpan.');
    } elseif ($op === 'password') {
        $newPass = (string)($_POST['new_password'] ?? '');
        if (strlen($newPass) < 8) {
            flash('error', 'Password baru minimal 8 karakter.');
        } else {
            $hash = password_hash($newPass, PASSWORD_BCRYPT);
            $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([$hash, (int)$_SESSION['cms_admin_id']]);
            flash('success', 'Password admin berhasil diubah.');
        }
    }
    header('Location: ' . url('admin/settings.php'));
    exit;
}

$activeNav = 'settings';
$adminTitle = 'Pengaturan Website';
require __DIR__ . '/layout_top.php';
?>
<div class="card">
    <h3 style="margin:0 0 16px;color:var(--navy);">Identitas &amp; Konten Utama</h3>
    <form method="post">
        <?= csrf_field() ?><input type="hidden" name="op" value="settings">
        <div class="grid-2">
            <div class="fg"><label>Nama Website</label><input type="text" name="site_name" value="<?= e(setting('site_name')) ?>"></div>
            <div class="fg"><label>Tagline</label><input type="text" name="site_tagline" value="<?= e(setting('site_tagline')) ?>"></div>
        </div>
        <div class="fg"><label>Deskripsi Singkat (Footer)</label><textarea name="site_description" rows="2"><?= e(setting('site_description')) ?></textarea></div>
        <div class="grid-2">
            <div class="fg"><label>No. WhatsApp (format 628xxx)</label><input type="text" name="whatsapp" value="<?= e(setting('whatsapp')) ?>"></div>
            <div class="fg"><label>Tampilan No. WA</label><input type="text" name="whatsapp_display" value="<?= e(setting('whatsapp_display')) ?>"></div>
        </div>
        <div class="grid-2">
            <div class="fg"><label>Email Kontak</label><input type="email" name="email" value="<?= e(setting('email')) ?>"></div>
            <div class="fg"><label>Jam Operasional</label><input type="text" name="hours" value="<?= e(setting('hours')) ?>"></div>
        </div>
        <div class="grid-2">
            <div class="fg"><label>Alamat</label><input type="text" name="address" value="<?= e(setting('address')) ?>"></div>
            <div class="fg"><label>Query Google Maps</label><input type="text" name="maps_query" value="<?= e(setting('maps_query')) ?>"></div>
        </div>
        <hr style="border:0;border-top:1px solid var(--border);margin:20px 0;">
        <div class="grid-2">
            <div class="fg"><label>Badge Hero</label><input type="text" name="hero_badge" value="<?= e(setting('hero_badge')) ?>"></div>
            <div class="fg"><label>Judul Utama Hero</label><input type="text" name="hero_title" value="<?= e(setting('hero_title')) ?>"></div>
        </div>
        <div class="fg"><label>Subjudul Hero</label><textarea name="hero_subtitle" rows="2"><?= e(setting('hero_subtitle')) ?></textarea></div>
        <div class="fg"><label>Teks Tentang Kami (Beranda)</label><textarea name="about_home_text" rows="3"><?= e(setting('about_home_text')) ?></textarea></div>
        <div class="grid-2">
            <div class="fg"><label>Area Layanan (Marquee)</label><input type="text" name="service_areas" value="<?= e(setting('service_areas')) ?>"></div>
            <div class="fg"><label>Instagram URL</label><input type="text" name="social_instagram" value="<?= e(setting('social_instagram')) ?>"></div>
        </div>
        <div class="fg"><label>Copyright Footer</label><input type="text" name="footer_copyright" value="<?= e(setting('footer_copyright')) ?>"></div>
        <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
    </form>
</div>

<div class="card">
    <h3 style="margin:0 0 14px;color:var(--navy);">Ganti Password Admin</h3>
    <form method="post" style="max-width:400px;">
        <?= csrf_field() ?><input type="hidden" name="op" value="password">
        <div class="fg"><label>Password Baru (min. 8 karakter)</label><input type="password" name="new_password" required minlength="8"></div>
        <button type="submit" class="btn btn-navy btn-sm">Ubah Password</button>
    </form>
</div>
<?php require __DIR__ . '/layout_bottom.php'; ?>
