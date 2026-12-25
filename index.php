<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

// Initialize DB on first visit
$pdo = db();

// Determine route path relative to app base
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$base = base_path();
if ($base !== '' && str_starts_with($uriPath, $base)) {
    $route = substr($uriPath, strlen($base));
} else {
    $route = $uriPath;
}
$route = '/' . trim($route, '/');

// Handle newsletter POST
if ($route === '/newsletter' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            $st = $pdo->prepare('INSERT OR IGNORE INTO subscribers (email) VALUES (?)');
            $st->execute([$email]);
            flash('success', 'Terima kasih! Email Anda telah terdaftar untuk info promo & produk terbaru.');
        } catch (Throwable $e) {
            flash('error', 'Terjadi kesalahan saat menyimpan email.');
        }
    } else {
        flash('error', 'Masukkan alamat email yang valid.');
    }
    $back = $_SERVER['HTTP_REFERER'] ?? url('/');
    header('Location: ' . $back . '#footer-newsletter');
    exit;
}

// Handle contact form POST
if ($route === '/kontak' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        flash('error', 'Sesi formulir tidak valid. Silakan coba lagi.');
    } else {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? 'Pertanyaan Material');
        $message = trim($_POST['message'] ?? '');
        if ($name === '' || $message === '') {
            flash('error', 'Nama dan pesan wajib diisi.');
        } else {
            $st = $pdo->prepare('INSERT INTO messages (name, phone, email, subject, message) VALUES (?, ?, ?, ?, ?)');
            $st->execute([$name, $phone, $email, $subject, $message]);
            flash('success', 'Pesan Anda berhasil dikirim! Tim Prima Pasir Mandiri akan segera menghubungi Anda.');
        }
    }
    header('Location: ' . url('kontak'));
    exit;
}

// Dynamic XML Sitemap
if ($route === '/sitemap.xml') {
    header('Content-Type: application/xml; charset=utf-8');
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'primapasirmandiri.com';
    $origin = $scheme . '://' . $host;
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach (['', 'tentang', 'katalog', 'artikel', 'kontak'] as $staticPath) {
        $loc = $origin . url($staticPath === '' ? '/' : $staticPath);
        echo '  <url><loc>' . e($loc) . '</loc><changefreq>weekly</changefreq></url>' . "\n";
    }
    foreach ($pdo->query('SELECT slug FROM products WHERE status="publish"')->fetchAll() as $p) {
        echo '  <url><loc>' . e($origin . url('produk/' . $p['slug'])) . '</loc><changefreq>weekly</changefreq></url>' . "\n";
    }
    foreach ($pdo->query('SELECT slug, published_at FROM articles WHERE status="publish"')->fetchAll() as $a) {
        $lm = date('Y-m-d', strtotime($a['published_at']));
        echo '  <url><loc>' . e($origin . url('artikel/' . $a['slug'])) . '</loc><lastmod>' . $lm . '</lastmod></url>' . "\n";
    }
    echo '</urlset>';
    exit;
}

// Routing
if ($route === '/' || $route === '/beranda' || $route === '/index.php') {
    $pageTitle = setting('site_name') . ' – ' . setting('site_tagline');
    $currentPage = 'home';
    $categories = $pdo->query('SELECT * FROM categories ORDER BY sort_order ASC')->fetchAll();
    $featuredProducts = $pdo->query('SELECT * FROM products WHERE status="publish" ORDER BY is_featured DESC, id ASC LIMIT 8')->fetchAll();
    $latestArticles = $pdo->query('SELECT * FROM articles WHERE status="publish" ORDER BY published_at DESC LIMIT 3')->fetchAll();
    $faqs = $pdo->query('SELECT * FROM faqs WHERE show_on_home=1 ORDER BY sort_order ASC')->fetchAll();
    require CMS_ROOT . '/views/layout/header.php';
    require CMS_ROOT . '/views/home.php';
    require CMS_ROOT . '/views/layout/footer.php';
    exit;
}

if ($route === '/tentang') {
    $pageTitle = 'Tentang Kami – ' . setting('site_name');
    $currentPage = 'tentang';
    $faqs = $pdo->query('SELECT * FROM faqs ORDER BY sort_order ASC LIMIT 4')->fetchAll();
    require CMS_ROOT . '/views/layout/header.php';
    require CMS_ROOT . '/views/tentang.php';
    require CMS_ROOT . '/views/layout/footer.php';
    exit;
}

if ($route === '/katalog' || $route === '/shop') {
    $pageTitle = 'Katalog Produk – ' . setting('site_name');
    $currentPage = 'katalog';
    $catFilter = trim($_GET['kategori'] ?? '');
    $q = trim($_GET['q'] ?? '');
    $categories = $pdo->query('SELECT * FROM categories ORDER BY sort_order ASC')->fetchAll();
    $sql = 'SELECT * FROM products WHERE status="publish"';
    $params = [];
    if ($catFilter !== '') {
        $sql .= ' AND category_slug = ?';
        $params[] = $catFilter;
    }
    if ($q !== '') {
        $sql .= ' AND (title LIKE ? OR description LIKE ? OR short_description LIKE ?)';
        $like = '%' . $q . '%';
        $params[] = $like; $params[] = $like; $params[] = $like;
    }
    $sql .= ' ORDER BY is_featured DESC, id ASC';
    $st = $pdo->prepare($sql);
    $st->execute($params);
    $products = $st->fetchAll();
    require CMS_ROOT . '/views/layout/header.php';
    require CMS_ROOT . '/views/katalog.php';
    require CMS_ROOT . '/views/layout/footer.php';
    exit;
}

if (preg_match('#^/produk/([^/]+)$#', $route, $m)) {
    $slug = $m[1];
    $st = $pdo->prepare('SELECT * FROM products WHERE slug = ? AND status="publish" LIMIT 1');
    $st->execute([$slug]);
    $product = $st->fetch();
    if (!$product) {
        http_response_code(404);
        $pageTitle = 'Produk Tidak Ditemukan';
        $currentPage = 'katalog';
        require CMS_ROOT . '/views/layout/header.php';
        require CMS_ROOT . '/views/404.php';
        require CMS_ROOT . '/views/layout/footer.php';
        exit;
    }
    $pageTitle = $product['title'] . ' – ' . setting('site_name');
    $currentPage = 'katalog';
    $metaDescription = mb_substr(trim(strip_tags($product['short_description'] ?: $product['description'])), 0, 155);
    $metaImage = upload_url($product['image']);
    $ogType = 'product';
    $stRel = $pdo->prepare('SELECT * FROM products WHERE id != ? AND status="publish" ORDER BY CASE WHEN category_slug=? THEN 0 ELSE 1 END, id ASC LIMIT 4');
    $stRel->execute([$product['id'], $product['category_slug']]);
    $related = $stRel->fetchAll();
    require CMS_ROOT . '/views/layout/header.php';
    require CMS_ROOT . '/views/product.php';
    require CMS_ROOT . '/views/layout/footer.php';
    exit;
}

if ($route === '/artikel') {
    $pageTitle = 'Artikel & Informasi – ' . setting('site_name');
    $currentPage = 'artikel';
    $q = trim($_GET['q'] ?? '');
    if ($q !== '') {
        $st = $pdo->prepare('SELECT * FROM articles WHERE status="publish" AND (title LIKE ? OR content LIKE ?) ORDER BY published_at DESC');
        $st->execute(['%' . $q . '%', '%' . $q . '%']);
        $articles = $st->fetchAll();
    } else {
        $articles = $pdo->query('SELECT * FROM articles WHERE status="publish" ORDER BY published_at DESC')->fetchAll();
    }
    require CMS_ROOT . '/views/layout/header.php';
    require CMS_ROOT . '/views/artikel.php';
    require CMS_ROOT . '/views/layout/footer.php';
    exit;
}

if (preg_match('#^/artikel/([^/]+)$#', $route, $m)) {
    $slug = $m[1];
    $st = $pdo->prepare('SELECT * FROM articles WHERE slug = ? AND status="publish" LIMIT 1');
    $st->execute([$slug]);
    $article = $st->fetch();
    if (!$article) {
        http_response_code(404);
        $pageTitle = 'Artikel Tidak Ditemukan';
        $currentPage = 'artikel';
        require CMS_ROOT . '/views/layout/header.php';
        require CMS_ROOT . '/views/404.php';
        require CMS_ROOT . '/views/layout/footer.php';
        exit;
    }
    $pageTitle = $article['title'] . ' – ' . setting('site_name');
    $currentPage = 'artikel';
    $metaDescription = mb_substr(trim(strip_tags($article['excerpt'] ?: $article['content'])), 0, 155);
    $metaImage = upload_url($article['image']);
    $ogType = 'article';
    $otherArticles = $pdo->prepare('SELECT * FROM articles WHERE id != ? AND status="publish" ORDER BY published_at DESC LIMIT 3');
    $otherArticles->execute([$article['id']]);
    $others = $otherArticles->fetchAll();
    require CMS_ROOT . '/views/layout/header.php';
    require CMS_ROOT . '/views/post.php';
    require CMS_ROOT . '/views/layout/footer.php';
    exit;
}

if ($route === '/kontak') {
    $pageTitle = 'Kontak Kami – ' . setting('site_name');
    $currentPage = 'kontak';
    require CMS_ROOT . '/views/layout/header.php';
    require CMS_ROOT . '/views/kontak.php';
    require CMS_ROOT . '/views/layout/footer.php';
    exit;
}

// 404
http_response_code(404);
$pageTitle = '404 – Halaman Tidak Ditemukan';
$currentPage = '';
require CMS_ROOT . '/views/layout/header.php';
require CMS_ROOT . '/views/404.php';
require CMS_ROOT . '/views/layout/footer.php';
