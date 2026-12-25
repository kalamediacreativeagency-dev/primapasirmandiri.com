<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
require_admin();

$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $op = $_POST['op'] ?? '';
    if ($op === 'read') {
        $pdo->prepare('UPDATE messages SET is_read = 1 WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
        flash('success', 'Pesan ditandai sudah dibaca.');
    } elseif ($op === 'delete_msg') {
        $pdo->prepare('DELETE FROM messages WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
        flash('success', 'Pesan dihapus.');
    } elseif ($op === 'delete_sub') {
        $pdo->prepare('DELETE FROM subscribers WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
        flash('success', 'Email subscriber dihapus.');
    }
    header('Location: ' . url('admin/messages.php'));
    exit;
}

$activeNav = 'messages';
$adminTitle = 'Pesan & Email Subscriber';
require __DIR__ . '/layout_top.php';
$messages = $pdo->query('SELECT * FROM messages ORDER BY created_at DESC')->fetchAll();
$subs = $pdo->query('SELECT * FROM subscribers ORDER BY created_at DESC')->fetchAll();
?>
<div class="card">
    <h3 style="margin:0 0 14px;color:var(--navy);">Pesan Formulir Kontak (<?= count($messages) ?>)</h3>
    <?php if (empty($messages)): ?>
        <p style="color:var(--muted);">Belum ada pesan masuk.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Pengirim</th><th>Pesan</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($messages as $m): ?>
                    <tr>
                        <td><strong><?= e($m['name']) ?></strong><br><small><?= e($m['phone']) ?><br><?= e($m['email']) ?></small></td>
                        <td><strong><?= e($m['subject']) ?></strong><div style="font-size:13px;color:var(--muted);margin-top:4px;"><?= nl2br(e($m['message'])) ?></div></td>
                        <td><?= e(date('d M Y H:i', strtotime($m['created_at']))) ?></td>
                        <td><span class="pill <?= $m['is_read'] ? 'pill-ok' : 'pill-warn' ?>"><?= $m['is_read'] ? 'Dibaca' : 'Baru' ?></span></td>
                        <td style="white-space:nowrap;">
                            <?php if (!$m['is_read']): ?>
                                <form method="post" style="display:inline;">
                                    <?= csrf_field() ?><input type="hidden" name="op" value="read"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                                    <button type="submit" class="btn btn-navy btn-sm">Tandai Dibaca</button>
                                </form>
                            <?php endif; ?>
                            <form method="post" style="display:inline;" onsubmit="return confirm('Hapus pesan?')">
                                <?= csrf_field() ?><input type="hidden" name="op" value="delete_msg"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<div class="card">
    <h3 style="margin:0 0 14px;color:var(--navy);">Email Subscriber Newsletter (<?= count($subs) ?>)</h3>
    <?php if (empty($subs)): ?>
        <p style="color:var(--muted);">Belum ada subscriber email.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Email</th><th>Tanggal Daftar</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($subs as $s): ?>
                    <tr>
                        <td><strong><?= e($s['email']) ?></strong></td>
                        <td><?= e(date('d M Y H:i', strtotime($s['created_at']))) ?></td>
                        <td>
                            <form method="post" style="display:inline;" onsubmit="return confirm('Hapus email?')">
                                <?= csrf_field() ?><input type="hidden" name="op" value="delete_sub"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/layout_bottom.php'; ?>
