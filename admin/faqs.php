<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
require_admin();

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $op = $_POST['op'] ?? '';
    if ($op === 'delete') {
        $pdo->prepare('DELETE FROM faqs WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
        flash('success', 'FAQ berhasil dihapus.');
    } elseif ($op === 'save') {
        $q = trim($_POST['question'] ?? '');
        $a = trim($_POST['answer'] ?? '');
        $order = (int)($_POST['sort_order'] ?? 0);
        $fid = (int)($_POST['id'] ?? 0);
        if ($fid > 0) {
            $pdo->prepare('UPDATE faqs SET question=?, answer=?, sort_order=? WHERE id=?')->execute([$q, $a, $order, $fid]);
            flash('success', 'FAQ diperbarui.');
        } else {
            $pdo->prepare('INSERT INTO faqs (question, answer, sort_order, show_on_home) VALUES (?, ?, ?, 1)')->execute([$q, $a, $order]);
            flash('success', 'FAQ baru ditambahkan.');
        }
    }
    header('Location: ' . url('admin/faqs.php'));
    exit;
}

$activeNav = 'faqs';
$adminTitle = 'Kelola FAQ';
require __DIR__ . '/layout_top.php';
$faqs = $pdo->query('SELECT * FROM faqs ORDER BY sort_order ASC, id ASC')->fetchAll();
?>
<div class="card">
    <h3 style="margin:0 0 14px;color:var(--navy);">Tambah FAQ Baru</h3>
    <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="op" value="save">
        <div class="grid-2">
            <div class="fg"><label>Pertanyaan</label><input type="text" name="question" required></div>
            <div class="fg"><label>Urutan</label><input type="number" name="sort_order" value="<?= count($faqs) + 1 ?>"></div>
        </div>
        <div class="fg"><label>Jawaban</label><textarea name="answer" rows="3" required></textarea></div>
        <button type="submit" class="btn btn-primary btn-sm">+ Tambah FAQ</button>
    </form>
</div>

<div class="card">
    <h3 style="margin:0 0 14px;color:var(--navy);">Daftar FAQ</h3>
    <table>
        <thead><tr><th>Urut</th><th>Pertanyaan &amp; Jawaban</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($faqs as $f): ?>
                <tr>
                    <td style="width:60px;">#<?= (int)$f['sort_order'] ?></td>
                    <td>
                        <strong><?= e($f['question']) ?></strong>
                        <div style="color:var(--muted);font-size:13px;margin-top:4px;"><?= e($f['answer']) ?></div>
                    </td>
                    <td style="white-space:nowrap;">
                        <form method="post" style="display:inline;" onsubmit="return confirm('Hapus FAQ ini?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="op" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/layout_bottom.php'; ?>
