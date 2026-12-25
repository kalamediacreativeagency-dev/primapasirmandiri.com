<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
require_admin();

$pdo = db();
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['op'] ?? '') === 'delete') {
    if (verify_csrf()) {
        $pdo->prepare('DELETE FROM articles WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
        flash('success', 'Artikel berhasil dihapus.');
    }
    header('Location: ' . url('admin/articles.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['op'] ?? '') === 'save') {
    if (!verify_csrf()) {
        flash('error', 'Token keamanan tidak valid.');
        header('Location: ' . url('admin/articles.php'));
        exit;
    }
    $editId = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $slug = slugify(trim($_POST['slug'] ?? '') ?: $title);
    $category = trim($_POST['category'] ?? 'Artikel');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $status = in_array($_POST['status'] ?? 'publish', ['publish', 'draft']) ? $_POST['status'] : 'publish';
    $image = trim($_POST['existing_image'] ?? '');
    if ($excerpt === '') $excerpt = mb_substr(trim(strip_tags($content)), 0, 155) . '...';

    try {
        $uploaded = handle_image_upload('image_file', '2026/articles');
        if ($uploaded !== null) $image = $uploaded;

        if ($editId > 0) {
            $pdo->prepare('UPDATE articles SET title=?, slug=?, category=?, excerpt=?, content=?, image=?, status=? WHERE id=?')
                ->execute([$title, $slug, $category, $excerpt, $content, $image, $status, $editId]);
            flash('success', 'Artikel berhasil diperbarui.');
        } else {
            $pdo->prepare('INSERT INTO articles (title, slug, category, excerpt, content, image, published_at, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
                ->execute([$title, $slug, $category, $excerpt, $content, $image, date('Y-m-d H:i:s'), $status]);
            flash('success', 'Artikel baru berhasil diterbitkan.');
        }
    } catch (Throwable $e) {
        flash('error', 'Gagal menyimpan artikel: ' . $e->getMessage());
    }
    header('Location: ' . url('admin/articles.php'));
    exit;
}

$activeNav = 'articles';
$adminTitle = $action === 'new' ? 'Tulis Artikel' : ($action === 'edit' ? 'Edit Artikel' : 'Kelola Artikel');
require __DIR__ . '/layout_top.php';

if ($action === 'new' || $action === 'edit'):
    $item = ['id'=>0,'title'=>'','slug'=>'','category'=>'Artikel','excerpt'=>'','content'=>'','image'=>'','status'=>'publish'];
    if ($action === 'edit' && $id > 0) {
        $st = $pdo->prepare('SELECT * FROM articles WHERE id = ?');
        $st->execute([$id]);
        $found = $st->fetch();
        if ($found) $item = $found;
    }
?>
<div class="card">
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="op" value="save">
        <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
        <input type="hidden" name="existing_image" value="<?= e($item['image']) ?>">

        <div class="grid-2">
            <div class="fg"><label>Judul Artikel *</label><input type="text" name="title" value="<?= e($item['title']) ?>" required></div>
            <div class="fg"><label>Slug URL (opsional)</label><input type="text" name="slug" value="<?= e($item['slug']) ?>"></div>
        </div>
        <div class="grid-2">
            <div class="fg"><label>Kategori</label><input type="text" name="category" value="<?= e($item['category']) ?>"></div>
            <div class="fg">
                <label>Status</label>
                <select name="status">
                    <option value="publish" <?= $item['status'] === 'publish' ? 'selected' : '' ?>>Publish</option>
                    <option value="draft" <?= $item['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
            </div>
        </div>
        <div class="fg">
            <label>Gambar Utama</label>
            <input type="file" name="image_file" accept="image/*">
            <?php if ($item['image']): ?>
                <div style="margin-top:8px;"><img src="<?= e(upload_url($item['image'])) ?>" class="thumb" style="width:120px;height:76px;"></div>
            <?php endif; ?>
        </div>
        <div class="fg"><label>Ringkasan / Excerpt</label><textarea name="excerpt" rows="2"><?= e($item['excerpt']) ?></textarea></div>
        <div class="fg"><label>Isi Artikel (HTML diizinkan)</label><textarea name="content" rows="10" required><?= e($item['content']) ?></textarea></div>
        <div style="display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">Simpan Artikel</button>
            <a href="<?= e(url('admin/articles.php')) ?>" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>
<?php else:
    $articles = $pdo->query('SELECT * FROM articles ORDER BY published_at DESC')->fetchAll();
?>
<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <div style="color:var(--muted);font-size:14px;">Total: <strong><?= count($articles) ?></strong> artikel</div>
        <a href="<?= e(url('admin/articles.php?action=new')) ?>" class="btn btn-primary btn-sm">+ Tulis Artikel</a>
    </div>
    <table>
        <thead><tr><th>Gambar</th><th>Judul</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($articles as $a): ?>
                <tr>
                    <td><img class="thumb" src="<?= e(upload_url($a['image'])) ?>" alt=""></td>
                    <td><strong><?= e($a['title']) ?></strong></td>
                    <td><?= e(date('d M Y', strtotime($a['published_at']))) ?></td>
                    <td><span class="pill <?= $a['status'] === 'publish' ? 'pill-ok' : 'pill-warn' ?>"><?= e($a['status']) ?></span></td>
                    <td style="white-space:nowrap;">
                        <a href="<?= e(url('admin/articles.php?action=edit&id=' . $a['id'])) ?>" class="btn btn-navy btn-sm">Edit</a>
                        <form method="post" style="display:inline;" onsubmit="return confirm('Hapus artikel ini?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="op" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; require __DIR__ . '/layout_bottom.php'; ?>
