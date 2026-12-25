<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
require_admin();

$pdo = db();
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['op'] ?? '') === 'delete') {
    if (verify_csrf()) {
        $delId = (int)($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$delId]);
        flash('success', 'Produk berhasil dihapus.');
    }
    header('Location: ' . url('admin/products.php'));
    exit;
}

// Handle Save (Create/Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['op'] ?? '') === 'save') {
    if (!verify_csrf()) {
        flash('error', 'Token keamanan tidak valid.');
        header('Location: ' . url('admin/products.php'));
        exit;
    }
    $editId = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $slug = slugify(trim($_POST['slug'] ?? '') ?: $title);
    $catSlug = trim($_POST['category_slug'] ?? 'pasir-konstruksi');
    $price = (float)($_POST['price'] ?? 0);
    $unit = trim($_POST['unit'] ?? '1 Truk (±5.5–6 Kubik)');
    $shortDesc = trim($_POST['short_description'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $featured = !empty($_POST['is_featured']) ? 1 : 0;
    $status = in_array($_POST['status'] ?? 'publish', ['publish', 'draft']) ? $_POST['status'] : 'publish';
    $image = trim($_POST['existing_image'] ?? '');

    try {
        $uploaded = handle_image_upload('image_file', '2026/products');
        if ($uploaded !== null) $image = $uploaded;

        if ($editId > 0) {
            $st = $pdo->prepare('UPDATE products SET title=?, slug=?, category_slug=?, price=?, unit=?, image=?, short_description=?, description=?, is_featured=?, status=? WHERE id=?');
            $st->execute([$title, $slug, $catSlug, $price, $unit, $image, $shortDesc, $desc, $featured, $status, $editId]);
            flash('success', 'Produk berhasil diperbarui.');
        } else {
            $st = $pdo->prepare('INSERT INTO products (title, slug, category_slug, price, unit, image, short_description, description, is_featured, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $st->execute([$title, $slug, $catSlug, $price, $unit, $image, $shortDesc, $desc, $featured, $status]);
            flash('success', 'Produk baru berhasil ditambahkan.');
        }
    } catch (Throwable $e) {
        flash('error', 'Gagal menyimpan produk: ' . $e->getMessage());
    }
    header('Location: ' . url('admin/products.php'));
    exit;
}

$activeNav = 'products';
$adminTitle = $action === 'new' ? 'Tambah Produk' : ($action === 'edit' ? 'Edit Produk' : 'Kelola Produk');
require __DIR__ . '/layout_top.php';

$categories = $pdo->query('SELECT * FROM categories ORDER BY sort_order ASC')->fetchAll();

if ($action === 'new' || $action === 'edit'):
    $item = [
        'id' => 0, 'title' => '', 'slug' => '', 'category_slug' => 'pasir-konstruksi',
        'price' => '', 'unit' => '1 Truk (±5.5–6 Kubik)', 'image' => '',
        'short_description' => '', 'description' => '', 'is_featured' => 0, 'status' => 'publish',
    ];
    if ($action === 'edit' && $id > 0) {
        $st = $pdo->prepare('SELECT * FROM products WHERE id = ?');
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
            <div class="fg"><label>Nama Produk *</label><input type="text" name="title" value="<?= e($item['title']) ?>" required></div>
            <div class="fg"><label>Slug URL (opsional)</label><input type="text" name="slug" value="<?= e($item['slug']) ?>" placeholder="otomatis dari nama produk"></div>
        </div>
        <div class="grid-2">
            <div class="fg">
                <label>Kategori</label>
                <select name="category_slug">
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= e($c['slug']) ?>" <?= $item['category_slug'] === $c['slug'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="fg"><label>Harga (Rp)</label><input type="number" step="1" name="price" value="<?= e((string)$item['price']) ?>"></div>
        </div>
        <div class="grid-2">
            <div class="fg"><label>Satuan</label><input type="text" name="unit" value="<?= e($item['unit']) ?>"></div>
            <div class="fg">
                <label>Status</label>
                <select name="status">
                    <option value="publish" <?= $item['status'] === 'publish' ? 'selected' : '' ?>>Publish</option>
                    <option value="draft" <?= $item['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
            </div>
        </div>
        <div class="fg">
            <label>Upload Gambar Produk</label>
            <input type="file" name="image_file" accept="image/*">
            <?php if ($item['image']): ?>
                <div style="margin-top:8px;"><img src="<?= e(upload_url($item['image'])) ?>" class="thumb" style="width:110px;height:82px;"> <small style="color:var(--muted);"><?= e($item['image']) ?></small></div>
            <?php endif; ?>
        </div>
        <div class="fg"><label>Ringkasan Singkat</label><textarea name="short_description" rows="2"><?= e($item['short_description']) ?></textarea></div>
        <div class="fg"><label>Deskripsi Lengkap (HTML diizinkan)</label><textarea name="description" rows="7"><?= e($item['description']) ?></textarea></div>
        <div class="fg">
            <label style="display:flex;align-items:center;gap:8px;text-transform:none;">
                <input type="checkbox" name="is_featured" value="1" <?= !empty($item['is_featured']) ? 'checked' : '' ?> style="width:auto;">
                Tampilkan sebagai Produk Unggulan di Beranda
            </label>
        </div>
        <div style="display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">Simpan Produk</button>
            <a href="<?= e(url('admin/products.php')) ?>" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>
<?php else:
    $q = trim($_GET['q'] ?? '');
    $catFilter = trim($_GET['kategori'] ?? '');
    $statusFilter = trim($_GET['status'] ?? '');
    $featuredFilter = trim($_GET['unggulan'] ?? '');

    $totalAll = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    $sql = 'SELECT * FROM products WHERE 1=1';
    $params = [];
    if ($q !== '') {
        $sql .= ' AND (title LIKE ? OR slug LIKE ? OR short_description LIKE ?)';
        $like = '%' . $q . '%';
        $params[] = $like; $params[] = $like; $params[] = $like;
    }
    if ($catFilter !== '') {
        $sql .= ' AND category_slug = ?';
        $params[] = $catFilter;
    }
    if (in_array($statusFilter, ['publish', 'draft'], true)) {
        $sql .= ' AND status = ?';
        $params[] = $statusFilter;
    }
    if ($featuredFilter === '1') {
        $sql .= ' AND is_featured = 1';
    } elseif ($featuredFilter === '0') {
        $sql .= ' AND is_featured = 0';
    }
    $sql .= ' ORDER BY is_featured DESC, id ASC';
    $st = $pdo->prepare($sql);
    $st->execute($params);
    $products = $st->fetchAll();
    $hasFilter = ($q !== '' || $catFilter !== '' || $statusFilter !== '' || $featuredFilter !== '');
?>
<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
        <div style="color:var(--muted);font-size:14px;">
            Menampilkan <strong><?= count($products) ?></strong> dari <strong><?= $totalAll ?></strong> produk
        </div>
        <a href="<?= e(url('admin/products.php?action=new')) ?>" class="btn btn-primary btn-sm">+ Tambah Produk</a>
    </div>

    <form method="get" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;padding:14px;background:#f8fafc;border:1px solid var(--border);border-radius:12px;margin-bottom:18px;">
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari nama produk..."
               style="flex:1;min-width:190px;padding:10px 14px;border:1px solid #cbd5e1;border-radius:10px;font-family:'Lato',sans-serif;font-size:14px;">
        <select name="kategori" style="padding:10px 12px;border:1px solid #cbd5e1;border-radius:10px;font-family:'Lato',sans-serif;font-size:14px;background:#fff;">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= e($c['slug']) ?>" <?= $catFilter === $c['slug'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="status" style="padding:10px 12px;border:1px solid #cbd5e1;border-radius:10px;font-family:'Lato',sans-serif;font-size:14px;background:#fff;">
            <option value="">Semua Status</option>
            <option value="publish" <?= $statusFilter === 'publish' ? 'selected' : '' ?>>Publish</option>
            <option value="draft" <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Draft</option>
        </select>
        <select name="unggulan" style="padding:10px 12px;border:1px solid #cbd5e1;border-radius:10px;font-family:'Lato',sans-serif;font-size:14px;background:#fff;">
            <option value="">Semua Label</option>
            <option value="1" <?= $featuredFilter === '1' ? 'selected' : '' ?>>Unggulan</option>
            <option value="0" <?= $featuredFilter === '0' ? 'selected' : '' ?>>Non-Unggulan</option>
        </select>
        <button type="submit" class="btn btn-navy btn-sm">Filter</button>
        <?php if ($hasFilter): ?>
            <a href="<?= e(url('admin/products.php')) ?>" class="btn btn-ghost btn-sm">Reset</a>
        <?php endif; ?>
    </form>

    <?php if (empty($products)): ?>
        <div style="text-align:center;padding:36px 20px;color:var(--muted);">
            Tidak ada produk yang cocok dengan pencarian/filter.
            <?php if ($hasFilter): ?>
                <div style="margin-top:12px;"><a href="<?= e(url('admin/products.php')) ?>" class="btn btn-ghost btn-sm">Reset Filter</a></div>
            <?php endif; ?>
        </div>
    <?php else: ?>
    <table>
        <thead><tr><th>Gambar</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><img class="thumb" src="<?= e(upload_url($p['image'])) ?>" alt=""></td>
                    <td><strong><?= e($p['title']) ?></strong><?= $p['is_featured'] ? ' <span class="pill pill-warn">Unggulan</span>' : '' ?></td>
                    <td><?= e(str_replace('-', ' ', $p['category_slug'])) ?></td>
                    <td><?= e(format_rupiah($p['price'])) ?></td>
                    <td><span class="pill <?= $p['status'] === 'publish' ? 'pill-ok' : 'pill-warn' ?>"><?= e($p['status']) ?></span></td>
                    <td style="white-space:nowrap;">
                        <a href="<?= e(url('admin/products.php?action=edit&id=' . $p['id'])) ?>" class="btn btn-navy btn-sm">Edit</a>
                        <form method="post" style="display:inline;" onsubmit="return confirm('Hapus produk ini?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="op" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
<?php endif; require __DIR__ . '/layout_bottom.php'; ?>
