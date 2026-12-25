<?php
$waNumber = setting('whatsapp', '6289673961179');
$heroBg = upload_url(setting('hero_bg_image', '2026/03/loginpage-banner-primapasirmandiri-ppm.jpg'));
$heroImg = upload_url(setting('hero_image', '2026/04/ppm-Category-1.png'));
$aboutImg = upload_url(setting('about_home_image', '2026/04/about-home-ppm4.png'));
$promoImg = upload_url(setting('promo_side_image', '2026/04/sidepromo-img.png'));
$areas = setting('service_areas', 'Jakarta • Bogor • Depok • Tangerang • Bekasi');
?>

<!-- HERO SECTION -->
<section class="hero" style="background-image:url('<?= e($heroBg) ?>');">
    <div class="container">
        <div class="hero-grid">
            <div>
                <div class="hero-badge">✓ <?= e(setting('hero_badge', 'Gratis Ongkir Jabodetabek')) ?></div>
                <h1><?= e(setting('hero_title', 'Supplier Material Berkualitas Terpercaya')) ?></h1>
                <p class="lead"><?= e(setting('hero_subtitle')) ?></p>
                <div class="hero-btns">
                    <a href="<?= e(wa_link($waNumber, 'Halo Prima Pasir Mandiri, saya ingin konsultasi & pesan material bangunan.')) ?>" target="_blank" rel="noopener" class="btn btn-accent">Hubungi Kami</a>
                    <a href="<?= e(url('katalog')) ?>" class="btn btn-outline-light">Lihat Katalog</a>
                </div>
            </div>
            <div class="hero-visual">
                <img src="<?= e($heroImg) ?>" alt="Material Bangunan Prima Pasir Mandiri">
            </div>
        </div>
    </div>
</section>

<!-- 4 FEATURES STRIP -->
<section class="features-strip">
    <div class="container">
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">🚚</div>
                <div><h5>Jangkauan Jabodetabek</h5><p>Gratis Ongkos Kirim</p></div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">⭐</div>
                <div><h5>Kualitas Terbaik</h5><p>Material Pilihan</p></div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">💰</div>
                <div><h5>Harga Kompetitif</h5><p>Jelas &amp; sesuai</p></div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📞</div>
                <div><h5>Layanan Responsif</h5><p>Layanan 24 Jam</p></div>
            </div>
        </div>
    </div>
</section>

<!-- DUAL SHOWCASE CARDS -->
<section class="section">
    <div class="container">
        <div class="dual-grid">
            <div class="showcase-card navy">
                <img class="card-bg-img" src="<?= e(upload_url('2026/04/ppm-Category-.png')) ?>" alt="Produk Material">
                <span class="eyebrow">Produk Material</span>
                <h3>Pasir &amp; Material Konstruksi</h3>
                <p>Pilihan lengkap pasir Bangka, hitam, Cilegon, batu split, hingga material urugan berkualitas.</p>
                <div><a href="<?= e(url('katalog')) ?>" class="btn btn-accent btn-sm">Lihat Produk →</a></div>
            </div>
            <div class="showcase-card accent">
                <span class="badge-hot">Hanya untuk hari ini!</span>
                <img class="card-bg-img" src="<?= e($promoImg) ?>" alt="Pengiriman Cepat">
                <span class="eyebrow" style="color:#fff;">Layanan</span>
                <h3>Pengiriman Cepat &amp; Terjadwal</h3>
                <p>Tersedia opsi pembayaran Tumpah Bayar (COD), QRIS, Transfer BCA &amp; Mandiri.</p>
                <div><a href="<?= e(wa_link($waNumber, 'Halo Prima Pasir Mandiri, saya mau tanya jadwal pengiriman hari ini.')) ?>" target="_blank" rel="noopener" class="btn btn-navy btn-sm">Hubungi Kami →</a></div>
            </div>
        </div>
    </div>
</section>

<!-- TENTANG KAMI HOME -->
<section class="section section-light">
    <div class="container">
        <div class="about-grid">
            <div class="about-img-wrap">
                <img src="<?= e($aboutImg) ?>" alt="Tentang Prima Pasir Mandiri">
            </div>
            <div>
                <span class="eyebrow">Tentang Kami</span>
                <h2>Prima Pasir Mandiri</h2>
                <p style="font-size:17px;line-height:1.75;margin:16px 0 28px;"><?= e(setting('about_home_text')) ?></p>
                <a href="<?= e(url('tentang')) ?>" class="btn btn-accent">Selengkapnya →</a>
            </div>
        </div>
    </div>
</section>

<!-- KATEGORI PRODUK -->
<section class="section">
    <div class="container">
        <div class="cat-banner">
            <div class="cat-banner-img">
                <img src="<?= e($promoImg) ?>" alt="Pilihan Material Terbaik">
            </div>
            <div>
                <span class="eyebrow">Pilihan Material Terbaik</span>
                <h2 style="color:#fff;">Butuh Material Bangunan?</h2>
                <p style="color:rgba(255,255,255,.85);margin-bottom:24px;">Kami menyediakan berbagai pilihan pasir, batu, dan material konstruksi dengan kualitas terjaga untuk proyek rumah hingga skala besar.</p>
                <a href="<?= e(wa_link($waNumber, 'Halo Prima Pasir Mandiri, saya butuh penawaran material bangunan.')) ?>" target="_blank" rel="noopener" class="btn btn-accent">Hubungi Kami</a>
            </div>
        </div>

        <div class="cat-grid">
            <?php foreach ($categories as $cat): ?>
                <a class="cat-card" href="<?= e(url('katalog?kategori=' . urlencode($cat['slug']))) ?>">
                    <img src="<?= e(upload_url($cat['image'])) ?>" alt="<?= e($cat['name']) ?>">
                    <h4><?= e($cat['name']) ?></h4>
                    <span>Lihat Produk →</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- PRODUK UNGGULAN (Dari Database CMS) -->
<section class="section section-light">
    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:16px;margin-bottom:32px;">
            <div>
                <span class="eyebrow">Katalog Pilihan</span>
                <h2 style="margin:0;">Produk Material Unggulan</h2>
            </div>
            <a href="<?= e(url('katalog')) ?>" class="btn btn-outline-navy btn-sm">Lihat Semua Produk (14) →</a>
        </div>
        <div class="product-grid">
            <?php foreach ($featuredProducts as $p): ?>
                <div class="product-card">
                    <a href="<?= e(url('produk/' . $p['slug'])) ?>" class="product-thumb">
                        <img src="<?= e(upload_url($p['image'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
                    </a>
                    <div class="product-body">
                        <span class="product-cat"><?= e(str_replace('-', ' ', $p['category_slug'])) ?></span>
                        <a href="<?= e(url('produk/' . $p['slug'])) ?>"><h3 class="product-title"><?= e($p['title']) ?></h3></a>
                        <div class="product-price"><?= e(format_rupiah($p['price'])) ?></div>
                        <div class="product-unit"><?= e($p['unit']) ?></div>
                        <div class="product-actions">
                            <a href="<?= e(url('produk/' . $p['slug'])) ?>" class="btn btn-outline-navy">Detail</a>
                            <a href="<?= e(wa_link($waNumber, "Halo Prima Pasir Mandiri, saya mau pesan *{$p['title']}* (" . format_rupiah($p['price']) . ").")) ?>" target="_blank" rel="noopener" class="btn btn-wa">Pesan WA</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- QUOTE SECTION -->
<section class="quote-section">
    <div class="container">
        <blockquote>“Prima Pasir Mandiri berkomitmen menyediakan material bangunan dengan kualitas terjaga, pengiriman tepat waktu, dan layanan yang dapat diandalkan untuk mendukung kelancaran setiap proyek.”</blockquote>
        <div class="quote-author">Prima Pasir Mandiri · Partner Material Konstruksi</div>
    </div>
</section>

<!-- FAQ SECTION -->
<section class="section">
    <div class="container">
        <div style="text-align:center;margin-bottom:36px;">
            <span class="eyebrow">Pertanyaan Umum</span>
            <h2>FAQ's</h2>
        </div>
        <div class="faq-list">
            <?php foreach ($faqs as $i => $f): ?>
                <div class="faq-item <?= $i === 0 ? 'open' : '' ?>">
                    <button type="button" class="faq-q">
                        <span><?= e($f['question']) ?></span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-a"><?= nl2br(e($f['answer'])) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ARTIKEL & INFORMASI -->
<section class="section section-light">
    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:16px;margin-bottom:32px;">
            <div>
                <span class="eyebrow">Blog &amp; Edukasi</span>
                <h2 style="margin:0;">Artikel &amp; Informasi</h2>
            </div>
            <a href="<?= e(url('artikel')) ?>" class="btn btn-outline-navy btn-sm">Semua Artikel →</a>
        </div>
        <div class="article-grid">
            <?php foreach ($latestArticles as $art): ?>
                <article class="article-card">
                    <a href="<?= e(url('artikel/' . $art['slug'])) ?>" class="article-thumb">
                        <img src="<?= e(upload_url($art['image'])) ?>" alt="<?= e($art['title']) ?>" loading="lazy">
                    </a>
                    <div class="article-body">
                        <div class="article-meta"><?= e(date('d M Y', strtotime($art['published_at']))) ?></div>
                        <a href="<?= e(url('artikel/' . $art['slug'])) ?>"><h3 class="article-title"><?= e($art['title']) ?></h3></a>
                        <p class="article-excerpt"><?= e(mb_substr($art['excerpt'], 0, 120)) ?>...</p>
                        <a class="article-link" href="<?= e(url('artikel/' . $art['slug'])) ?>">Baca Selengkapnya →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- AREA LAYANAN MARQUEE -->
<section class="marquee-band" aria-label="Area Layanan Kami">
    <div class="marquee-track">
        <span>AREA LAYANAN KAMI: • <?= e($areas) ?></span>
        <span>AREA LAYANAN KAMI: • <?= e($areas) ?></span>
        <span>AREA LAYANAN KAMI: • <?= e($areas) ?></span>
        <span>AREA LAYANAN KAMI: • <?= e($areas) ?></span>
    </div>
</section>
