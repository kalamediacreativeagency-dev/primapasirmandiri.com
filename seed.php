<?php
declare(strict_types=1);

function cms_init_and_seed(PDO $pdo): void {
    $pdo->exec('
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            email TEXT NOT NULL,
            password_hash TEXT NOT NULL,
            display_name TEXT NOT NULL,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS settings (
            `key` TEXT PRIMARY KEY,
            `value` TEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            slug TEXT UNIQUE NOT NULL,
            image TEXT DEFAULT "",
            description TEXT DEFAULT "",
            sort_order INTEGER DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            slug TEXT UNIQUE NOT NULL,
            category_slug TEXT NOT NULL,
            price REAL DEFAULT 0,
            regular_price REAL DEFAULT 0,
            sale_price REAL,
            unit TEXT DEFAULT "1 Truk / Rit",
            sku TEXT DEFAULT "",
            image TEXT DEFAULT "",
            gallery_json TEXT DEFAULT "[]",
            short_description TEXT DEFAULT "",
            description TEXT DEFAULT "",
            is_featured INTEGER DEFAULT 0,
            status TEXT DEFAULT "publish",
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS articles (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            slug TEXT UNIQUE NOT NULL,
            category TEXT DEFAULT "Artikel",
            excerpt TEXT DEFAULT "",
            content TEXT DEFAULT "",
            image TEXT DEFAULT "",
            published_at TEXT DEFAULT CURRENT_TIMESTAMP,
            status TEXT DEFAULT "publish"
        );

        CREATE TABLE IF NOT EXISTS faqs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            question TEXT NOT NULL,
            answer TEXT NOT NULL,
            sort_order INTEGER DEFAULT 0,
            show_on_home INTEGER DEFAULT 1
        );

        CREATE TABLE IF NOT EXISTS messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            phone TEXT DEFAULT "",
            email TEXT DEFAULT "",
            subject TEXT DEFAULT "",
            message TEXT NOT NULL,
            is_read INTEGER DEFAULT 0,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS subscribers (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            email TEXT UNIQUE NOT NULL,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        );
    ');

    // Default admin account (force change password in Settings)
    $stmt = $pdo->prepare('INSERT OR IGNORE INTO users (username, email, password_hash, display_name) VALUES (?, ?, ?, ?)');
    $stmt->execute([
        'admin-ppm',
        'support@primapasirmandiri.com',
        password_hash('AdminPPM2026!', PASSWORD_BCRYPT),
        'Admin PPM',
    ]);

    // Default settings matching exact live site
    $defaults = [
        'site_name' => 'Prima Pasir Mandiri',
        'site_tagline' => 'Supplier Material Berkualitas Terpercaya',
        'site_description' => 'Penyedia material bangunan yang berfokus pada kualitas, kecepatan, dan kepercayaan.',
        'site_logo' => '2026/04/symbolmainlogo-primapasirmandiri-ppm-white@150x.png',
        'site_icon' => '2026/03/cropped-icon-primapasirmandiri-ppm.jpg',
        'whatsapp' => '6289673961179',
        'whatsapp_display' => '+62 896-7396-1179',
        'email' => 'admin@primapasirmandiri.com',
        'address' => 'Sampora, Tangerang Regency, Banten',
        'hours' => 'Senin-Minggu : 24 Jam',
        'maps_query' => 'Sampora, Tangerang Regency, Banten',
        'social_facebook' => '#',
        'social_instagram' => 'https://instagram.com/primapasirmandiri.ppm',
        'social_tiktok' => '#',
        'social_ecommerce' => '#',
        'hero_badge' => 'Gratis Ongkir Jabodetabek',
        'hero_title' => 'Supplier Material Berkualitas Terpercaya',
        'hero_subtitle' => 'Dari pemilihan material hingga pengiriman, setiap proses dijalankan dengan standar kualitas yang konsisten.',
        'hero_image' => '2026/04/ppm-Category-1.png',
        'hero_bg_image' => '2026/03/loginpage-banner-primapasirmandiri-ppm.jpg',
        'about_home_image' => '2026/04/about-home-ppm4.png',
        'about_home_text' => 'Prima Pasir Mandiri hadir sebagai penyedia material bangunan yang berfokus pada kualitas, kecepatan, dan kepercayaan. Setiap proses, mulai dari pemilihan material hingga pengiriman, dilakukan secara terjaga untuk memastikan kebutuhan proyek terpenuhi dengan lancar dan tepat waktu.',
        'promo_side_image' => '2026/04/sidepromo-img.png',
        'contact_image' => '2026/04/about-ppm3.png',
        'service_areas' => 'Jakarta • Bogor • Depok • Tangerang • Bekasi',
        'footer_copyright' => '© 2026 primapasirmandiri.com – Prima Pasir Mandiri. All Rights Reserved.',
    ];
    $stSet = $pdo->prepare('INSERT OR REPLACE INTO settings (`key`, `value`) VALUES (?, ?)');
    foreach ($defaults as $k => $v) {
        $stSet->execute([$k, $v]);
    }

    // Exact 4 visual categories from Beranda
    $cats = [
        ['Pasir Konstruksi', 'pasir-konstruksi', '2026/04/new-katagori-Pasir-Konstruksi-2.png', 'Berbagai pilihan pasir berkualitas untuk cor, plester, dan pasangan.', 1],
        ['Batu & Agregat', 'batu-agregat', '2026/04/new-katagori-Batu-Agregat-Konstruksi-1.png', 'Abu batu, batu split, batu belah gunung, dan batu screening.', 2],
        ['Material Tambahan', 'material-tambahan', '2026/04/new-katagori-Material-Tambahan-Konstruksi-1.png', 'Bata merah dan kebutuhan pendukung proyek konstruksi Anda.', 3],
        ['Material Urugan', 'material-urugan', '2026/04/new-katagori-Material-Urugan-Konstruksi-1.png', 'Pasir urug dan tanah merah urug untuk pemerataan lahan.', 4],
    ];
    $stCat = $pdo->prepare('INSERT OR IGNORE INTO categories (name, slug, image, description, sort_order) VALUES (?, ?, ?, ?, ?)');
    foreach ($cats as $c) $stCat->execute($c);

    // Load exact WordPress seed JSON
    $seedFile = CMS_ROOT . '/data/wp_seed.json';
    if (file_exists($seedFile)) {
        $seed = json_decode((string)file_get_contents($seedFile), true);
        if (is_array($seed)) {
            $stProd = $pdo->prepare('INSERT OR IGNORE INTO products (title, slug, category_slug, price, regular_price, sale_price, unit, sku, image, gallery_json, short_description, description, is_featured, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            foreach (($seed['products'] ?? []) as $p) {
                $title = $p['title'];
                $tl = strtolower($title);
                if (str_contains($tl, 'urug') || str_contains($tl, 'tanah')) {
                    $catSlug = 'material-urugan';
                } elseif (str_contains($tl, 'batu') && !str_contains($tl, 'bata')) {
                    $catSlug = 'batu-agregat';
                } elseif (str_contains($tl, 'bata')) {
                    $catSlug = 'material-tambahan';
                } else {
                    $catSlug = 'pasir-konstruksi';
                }
                $unit = str_contains($tl, 'bata merah') ? 'Per Buah' : (str_contains($tl, 'karungan') ? 'Per Truk / Karungan' : '1 Truk (±5.5–6 Kubik)');
                $featured = in_array($title, ['Pasir Bangka', 'Pasir Hitam', 'Pasir Putih Cilegon', 'Batu Split']) ? 1 : 0;
                $stProd->execute([
                    $title,
                    $p['slug'],
                    $catSlug,
                    (float)($p['price'] ?? 0),
                    (float)($p['regular_price'] ?? 0),
                    $p['sale_price'],
                    $unit,
                    $p['sku'] ?? '',
                    $p['image'] ?? '',
                    json_encode($p['gallery'] ?? [], JSON_UNESCAPED_SLASHES),
                    $p['short_description'] ?? '',
                    $p['description'] ?? '',
                    $featured,
                    'publish',
                ]);
            }

            $stArt = $pdo->prepare('INSERT OR IGNORE INTO articles (title, slug, category, excerpt, content, image, published_at, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            foreach (($seed['articles'] ?? []) as $a) {
                $excerpt = $a['excerpt'] ?: mb_substr(trim(strip_tags($a['content'])), 0, 155) . '...';
                $stArt->execute([
                    $a['title'],
                    $a['slug'],
                    $a['category'] ?? 'Artikel',
                    $excerpt,
                    $a['content'] ?? '',
                    $a['image'] ?? '',
                    $a['published_at'] ?? date('Y-m-d H:i:s'),
                    'publish',
                ]);
            }
        }
    }

    // Exact FAQs from live Beranda
    $faqs = [
        ['Metode pembayaran apa saja yang diterima?', 'Kami menerima pembayaran melalui QRIS, Transfer BCA, Transfer Mandiri, dan Cash on Delivery (Pasir dikirim dulu, baru bayar / tumpah bayar).', 1],
        ['Bagaimana prosedur pengiriman pasir?', 'Pasir akan dikirim sesuai pesanan. Pembayaran bisa dilakukan setelah pasir diterima (opsi tumpah bayar) atau di awal jika menggunakan QRIS/Transfer BCA.', 2],
        ['Apakah saya bisa bertanya sebelum memesan?', 'Tentu saja! Semua pertanyaan tentang produk, stok, atau pengiriman bisa dikonsultasikan langsung melalui WhatsApp ke nomor kami.', 3],
        ['Berapa lama proses pengiriman?', 'Waktu pengiriman tergantung lokasi dan jumlah pesanan. Setelah konfirmasi, tim kami akan mengatur pengiriman secepatnya.', 4],
        ['Bagaimana jika saya ingin refund atau pembatalan?', 'Refund hanya berlaku jika terjadi kesalahan pengiriman atau kualitas produk tidak sesuai pesanan. Untuk pembatalan, harap menghubungi kami secepatnya melalui WhatsApp.', 5],
        ['Bagaimana cara cepat menghubungi PPM untuk pertanyaan?', 'Semua pertanyaan bisa langsung diajukan melalui WhatsApp. Bisa menanyakan soal stok, harga, pengiriman, atau pembayaran kapan saja.', 6],
    ];
    $stFaq = $pdo->prepare('INSERT INTO faqs (question, answer, sort_order, show_on_home) VALUES (?, ?, ?, 1)');
    foreach ($faqs as $f) $stFaq->execute($f);
}
