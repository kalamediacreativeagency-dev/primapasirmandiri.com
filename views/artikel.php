<?php $waNumber = setting('whatsapp', '6289673961179'); ?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Artikel &amp; Informasi</span>
        <h1>Informasi Terbaru</h1>
        <p>Tips konstruksi, panduan memilih material bangunan, dan berita terbaru dari Prima Pasir Mandiri.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-bar">
            <h2 style="margin:0;font-size:32px;">Daftar Artikel</h2>
            <form class="search-box" method="get" action="<?= e(url('artikel')) ?>">
                <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari artikel...">
                <button type="submit" class="btn btn-navy btn-sm">Cari</button>
            </form>
        </div>

        <?php if (empty($articles)): ?>
            <div style="text-align:center;padding:60px 20px;background:var(--ppm-light);border-radius:20px;">
                <h3>Artikel tidak ditemukan</h3>
                <a href="<?= e(url('artikel')) ?>" class="btn btn-accent btn-sm">Tampilkan Semua</a>
            </div>
        <?php else: ?>
            <div class="article-grid">
                <?php foreach ($articles as $art): ?>
                    <article class="article-card">
                        <a href="<?= e(url('artikel/' . $art['slug'])) ?>" class="article-thumb">
                            <img src="<?= e(upload_url($art['image'])) ?>" alt="<?= e($art['title']) ?>" loading="lazy">
                        </a>
                        <div class="article-body">
                            <div class="article-meta"><?= e(date('d M Y', strtotime($art['published_at']))) ?></div>
                            <a href="<?= e(url('artikel/' . $art['slug'])) ?>"><h3 class="article-title"><?= e($art['title']) ?></h3></a>
                            <p class="article-excerpt"><?= e(mb_substr($art['excerpt'], 0, 140)) ?>...</p>
                            <a class="article-link" href="<?= e(url('artikel/' . $art['slug'])) ?>">Baca Selengkapnya →</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="cat-banner" style="margin-top:56px;margin-bottom:0;grid-template-columns:1.5fr 1fr;">
            <div>
                <span class="eyebrow">Punya Pertanyaan?</span>
                <h2 style="color:#fff;">Pasir Berkualitas, Pengiriman Terpercaya</h2>
                <p style="color:rgba(255,255,255,.85);">Kualitas terjamin, siap kirim untuk proyek skala kecil hingga besar.</p>
            </div>
            <div style="display:flex;gap:12px;justify-content:flex-end;flex-wrap:wrap;">
                <a href="<?= e(url('katalog')) ?>" class="btn btn-outline-light">Cek Katalog</a>
                <a href="<?= e(wa_link($waNumber, 'Halo Prima Pasir Mandiri, saya mau tanya penawaran terbaru.')) ?>" target="_blank" rel="noopener" class="btn btn-accent">Hubungi Kami</a>
            </div>
        </div>
    </div>
</section>
