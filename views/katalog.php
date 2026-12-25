<?php $waNumber = setting('whatsapp', '6289673961179'); ?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Produk Material</span>
        <h1>Katalog Prima Pasir Mandiri</h1>
        <p>Berbagai pilihan pasir, batu agregat, material urugan, dan bata merah kualitas terbaik. Gratis ongkir area Jabodetabek.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-bar">
            <div class="filter-pills">
                <a href="<?= e(url('katalog')) ?>" class="filter-pill <?= $catFilter === '' ? 'active' : '' ?>">Semua</a>
                <?php foreach ($categories as $c): ?>
                    <a href="<?= e(url('katalog?kategori=' . urlencode($c['slug']))) ?>" class="filter-pill <?= $catFilter === $c['slug'] ? 'active' : '' ?>"><?= e($c['name']) ?></a>
                <?php endforeach; ?>
            </div>
            <form class="search-box" method="get" action="<?= e(url('katalog')) ?>">
                <?php if ($catFilter !== ''): ?><input type="hidden" name="kategori" value="<?= e($catFilter) ?>"><?php endif; ?>
                <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari pasir, batu...">
                <button type="submit" class="btn btn-navy btn-sm">Cari</button>
            </form>
        </div>

        <?php if (empty($products)): ?>
            <div style="text-align:center;padding:60px 20px;background:var(--ppm-light);border-radius:20px;">
                <h3>Produk tidak ditemukan</h3>
                <p>Coba kata kunci lain atau lihat semua kategori produk kami.</p>
                <a href="<?= e(url('katalog')) ?>" class="btn btn-accent btn-sm">Reset Filter</a>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $p): ?>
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
        <?php endif; ?>
    </div>
</section>
