<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
$activeNav = 'dashboard';
$adminTitle = 'Dashboard CMS';
require __DIR__ . '/layout_top.php';

$pdo = db();
$totalProducts = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalArticles = (int)$pdo->query('SELECT COUNT(*) FROM articles')->fetchColumn();
$totalMessages = (int)$pdo->query('SELECT COUNT(*) FROM messages')->fetchColumn();
$totalSubs = (int)$pdo->query('SELECT COUNT(*) FROM subscribers')->fetchColumn();
$recentMsgs = $pdo->query('SELECT * FROM messages ORDER BY created_at DESC LIMIT 5')->fetchAll();
?>
<div class="stats">
    <div class="stat-card"><div class="stat-label">Total Produk</div><div class="stat-val"><?= $totalProducts ?></div></div>
    <div class="stat-card"><div class="stat-label">Total Artikel</div><div class="stat-val"><?= $totalArticles ?></div></div>
    <div class="stat-card"><div class="stat-label">Pesan Masuk</div><div class="stat-val"><?= $totalMessages ?></div></div>
    <div class="stat-card"><div class="stat-label">Subscriber Email</div><div class="stat-val"><?= $totalSubs ?></div></div>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <h3 style="margin:0;color:var(--navy);">Aksi Cepat</h3>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="<?= e(url('admin/products.php?action=new')) ?>" class="btn btn-primary btn-sm">+ Tambah Produk</a>
        <a href="<?= e(url('admin/articles.php?action=new')) ?>" class="btn btn-navy btn-sm">+ Tulis Artikel</a>
        <a href="<?= e(url('admin/faqs.php')) ?>" class="btn btn-ghost btn-sm">Kelola FAQ</a>
        <a href="<?= e(url('admin/settings.php')) ?>" class="btn btn-ghost btn-sm">Edit Info Website</a>
    </div>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <h3 style="margin:0;color:var(--navy);">Pesan Terbaru</h3>
        <a href="<?= e(url('admin/messages.php')) ?>" style="font-size:13px;font-weight:700;">Lihat Semua →</a>
    </div>
    <?php if (empty($recentMsgs)): ?>
        <p style="color:var(--muted);margin:0;">Belum ada pesan masuk dari formulir kontak.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Nama</th><th>HP/WA</th><th>Subjek</th><th>Tanggal</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($recentMsgs as $m): ?>
                    <tr>
                        <td><strong><?= e($m['name']) ?></strong></td>
                        <td><?= e($m['phone']) ?></td>
                        <td><?= e($m['subject']) ?></td>
                        <td><?= e(date('d M Y H:i', strtotime($m['created_at']))) ?></td>
                        <td><span class="pill <?= $m['is_read'] ? 'pill-ok' : 'pill-warn' ?>"><?= $m['is_read'] ? 'Dibaca' : 'Baru' ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/layout_bottom.php'; ?>
