<?php
$waNumber = setting('whatsapp', '6289673961179');
$gallery = json_decode($product['gallery_json'] ?: '[]', true);
if (!is_array($gallery)) $gallery = [];
$allImages = array_values(array_unique(array_filter(array_merge([$product['image']], $gallery))));
?>
<section class="section">
    <div class="container">
        <div style="margin-bottom:20px;font-size:14px;color:var(--ppm-muted);">
            <a href="<?= e(url('/')) ?>">Beranda</a> / <a href="<?= e(url('katalog')) ?>">Katalog</a> / <span><?= e($product['title']) ?></span>
        </div>

        <div class="product-detail-grid">
            <div>
                <div class="detail-main-img">
                    <img id="mainProductImg" src="<?= e(upload_url($allImages[0] ?? '')) ?>" alt="<?= e($product['title']) ?>">
                </div>
                <?php if (count($allImages) > 1): ?>
                    <div class="gallery-thumbs">
                        <?php foreach ($allImages as $idx => $img): ?>
                            <img src="<?= e(upload_url($img)) ?>" alt="<?= e($product['title']) ?>" class="<?= $idx === 0 ? 'active' : '' ?>"
                                 onclick="document.getElementById('mainProductImg').src=this.src;document.querySelectorAll('.gallery-thumbs img').forEach(i=>i.classList.remove('active'));this.classList.add('active');">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div>
                <span class="eyebrow"><?= e(str_replace('-', ' ', $product['category_slug'])) ?></span>
                <h1 style="color:var(--ppm-primary);font-size:clamp(38px,4.5vw,56px);margin-bottom:8px;"><?= e($product['title']) ?></h1>
                <div class="detail-price"><?= e(format_rupiah($product['price'])) ?></div>
                <div style="font-size:14px;color:var(--ppm-muted);margin-bottom:16px;">Satuan: <strong><?= e($product['unit']) ?></strong> · Gratis Ongkir Jabodetabek</div>

                <?php if (!empty($product['short_description'])): ?>
                    <div style="background:var(--ppm-light);border-left:4px solid var(--ppm-accent);padding:14px 18px;border-radius:0 12px 12px 0;margin-bottom:18px;font-size:15px;">
                        <?= nl2br(e(strip_tags($product['short_description']))) ?>
                    </div>
                <?php endif; ?>

                <div style="display:flex;gap:12px;flex-wrap:wrap;margin:22px 0;">
                    <a href="<?= e(wa_link($waNumber, "Halo Prima Pasir Mandiri, saya ingin memesan:\nProduk: *{$product['title']}*\nHarga: " . format_rupiah($product['price']) . "\nMohon info stok & jadwal kirim.")) ?>" target="_blank" rel="noopener" class="btn btn-wa">Pesan via WhatsApp</a>
                    <a href="<?= e(url('katalog')) ?>" class="btn btn-outline-navy">Kembali ke Katalog</a>
                </div>

                <div style="padding:18px;border:1px solid var(--ppm-border);border-radius:14px;background:#fff;font-size:14px;">
                    <strong style="display:block;color:var(--ppm-primary);margin-bottom:8px;">Metode Pembayaran Tersedia:</strong>
                    <div class="payment-logos">
                        <img src="<?= e(upload_url('2026/04/bank-bca-ppm.png')) ?>" alt="BCA">
                        <img src="<?= e(upload_url('2026/04/bank-mandiri-ppm.png')) ?>" alt="Mandiri">
                        <img src="<?= e(upload_url('2026/04/bank-qris-ppm.png')) ?>" alt="QRIS">
                        <span style="font-weight:700;color:var(--ppm-primary);font-size:13px;">+ COD (Tumpah Bayar)</span>
                    </div>
                </div>

                <div class="detail-content">
                    <h3>Deskripsi Produk</h3>
                    <div><?= $product['description'] ?></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($related)): ?>
<section class="section section-light">
    <div class="container">
        <span class="eyebrow">Produk Lainnya</span>
        <h2 style="margin-bottom:28px;">Material Terkait</h2>
        <div class="product-grid">
            <?php foreach ($related as $r): ?>
                <div class="product-card">
                    <a href="<?= e(url('produk/' . $r['slug'])) ?>" class="product-thumb">
                        <img src="<?= e(upload_url($r['image'])) ?>" alt="<?= e($r['title']) ?>" loading="lazy">
                    </a>
                    <div class="product-body">
                        <span class="product-cat"><?= e(str_replace('-', ' ', $r['category_slug'])) ?></span>
                        <a href="<?= e(url('produk/' . $r['slug'])) ?>"><h3 class="product-title"><?= e($r['title']) ?></h3></a>
                        <div class="product-price"><?= e(format_rupiah($r['price'])) ?></div>
                        <div class="product-actions">
                            <a href="<?= e(url('produk/' . $r['slug'])) ?>" class="btn btn-outline-navy">Detail</a>
                            <a href="<?= e(wa_link($waNumber, "Halo Prima Pasir Mandiri, saya mau pesan *{$r['title']}*.")) ?>" target="_blank" rel="noopener" class="btn btn-wa">Pesan WA</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
