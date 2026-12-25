<section class="section">
    <div class="container" style="max-width:860px;">
        <div style="margin-bottom:18px;font-size:14px;color:var(--ppm-muted);">
            <a href="<?= e(url('/')) ?>">Beranda</a> / <a href="<?= e(url('artikel')) ?>">Artikel</a> / <span><?= e($article['category']) ?></span>
        </div>
        <span class="eyebrow"><?= e(date('d M Y', strtotime($article['published_at']))) ?></span>
        <h1 style="color:var(--ppm-primary);font-size:clamp(34px,4.2vw,52px);line-height:1.1;margin-bottom:24px;"><?= e($article['title']) ?></h1>
        <?php if (!empty($article['image'])): ?>
            <div style="border-radius:20px;overflow:hidden;margin-bottom:32px;box-shadow:0 18px 40px rgba(22,34,56,.12);">
                <img src="<?= e(upload_url($article['image'])) ?>" alt="<?= e($article['title']) ?>" style="width:100%;max-height:460px;object-fit:cover;">
            </div>
        <?php endif; ?>
        <div style="font-size:17px;line-height:1.85;color:var(--ppm-text);">
            <?= $article['content'] ?>
        </div>
        <div style="margin-top:40px;padding-top:24px;border-top:1px solid var(--ppm-border);display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <a href="<?= e(url('artikel')) ?>" class="btn btn-outline-navy btn-sm">← Kembali ke Artikel</a>
            <a href="<?= e(url('katalog')) ?>" class="btn btn-accent btn-sm">Lihat Katalog Material →</a>
        </div>
    </div>
</section>

<?php if (!empty($others)): ?>
<section class="section section-light">
    <div class="container">
        <h2 style="margin-bottom:24px;">Artikel Lainnya</h2>
        <div class="article-grid">
            <?php foreach ($others as $o): ?>
                <article class="article-card">
                    <a href="<?= e(url('artikel/' . $o['slug'])) ?>" class="article-thumb">
                        <img src="<?= e(upload_url($o['image'])) ?>" alt="<?= e($o['title']) ?>" loading="lazy">
                    </a>
                    <div class="article-body">
                        <div class="article-meta"><?= e(date('d M Y', strtotime($o['published_at']))) ?></div>
                        <a href="<?= e(url('artikel/' . $o['slug'])) ?>"><h3 class="article-title"><?= e($o['title']) ?></h3></a>
                        <a class="article-link" href="<?= e(url('artikel/' . $o['slug'])) ?>">Baca Selengkapnya →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
