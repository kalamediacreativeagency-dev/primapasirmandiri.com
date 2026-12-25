<?php
$waNumber = setting('whatsapp', '6289673961179');
$waDisplay = setting('whatsapp_display', '+62 896-7396-1179');
$email = setting('email', 'admin@primapasirmandiri.com');
$address = setting('address', 'Sampora, Tangerang Regency, Banten');
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Tentang Kami</span>
        <h1>Prima Pasir Mandiri</h1>
        <p>Supplier Material Berkualitas Terpercaya untuk Kebutuhan Proyek Konstruksi Jabodetabek</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="about-grid">
            <div class="about-img-wrap">
                <img src="<?= e(upload_url('2026/03/loginpage-banner-primapasirmandiri-ppm.jpg')) ?>" alt="Tentang Prima Pasir Mandiri">
            </div>
            <div>
                <span class="eyebrow">Profil Perusahaan</span>
                <h2>Supplier Material Berkualitas Terpercaya</h2>
                <p>Prima Pasir Mandiri hadir sebagai penyedia material bangunan yang berfokus pada kualitas, kecepatan, dan kepercayaan dalam setiap layanan. Memahami berbagai tantangan di lapangan, setiap proses—mulai dari pemilihan material hingga pengiriman—dijalankan dengan standar yang terjaga serta komunikasi yang responsif.</p>
                <p>Melalui pilihan produk yang lengkap, Prima Pasir Mandiri menyediakan berbagai jenis pasir seperti Pasir Bangka, Pasir Hitam, Pasir Putih Cilegon, Pasir Putih Rangkas, Pasir Urug, Pasir Jawilan, Pasir Karungan, hingga Pasir Cuci; produk batu dan agregat seperti Abu Batu, Batu Split, Batu Belah Gunung, dan Batu Screening; serta material lainnya seperti Tanah Merah Urug dan Bata Merah.</p>
                <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap;">
                    <a href="<?= e(url('katalog')) ?>" class="btn btn-accent">Lihat Katalog</a>
                    <a href="<?= e(wa_link($waNumber, 'Halo Prima Pasir Mandiri, saya ingin berkonsultasi mengenai kebutuhan material.')) ?>" target="_blank" rel="noopener" class="btn btn-wa">Chat WhatsApp</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="features-strip">
    <div class="container">
        <div class="features-grid">
            <div class="feature-item"><div class="feature-icon">🚚</div><div><h5>Jangkauan Jabodetabek</h5><p>Gratis Ongkos Kirim se-Jabodetabek</p></div></div>
            <div class="feature-item"><div class="feature-icon">⭐</div><div><h5>Kualitas Terbaik</h5><p>Material Pilihan</p></div></div>
            <div class="feature-item"><div class="feature-icon">💰</div><div><h5>Harga Kompetitif</h5><p>Jelas &amp; sesuai</p></div></div>
            <div class="feature-item"><div class="feature-icon">📞</div><div><h5>Layanan Responsif</h5><p>Layanan 24 Jam</p></div></div>
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div style="text-align:center;margin-bottom:32px;">
            <span class="eyebrow">Informasi Penting</span>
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

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-card">
                <span class="eyebrow">Informasi Lokasi</span>
                <h3>Prima Pasir Mandiri</h3>
                <p><strong>Alamat:</strong> <?= e($address) ?></p>
                <p><strong>WhatsApp:</strong> <a href="<?= e(wa_link($waNumber)) ?>" target="_blank" rel="noopener"><?= e($waDisplay) ?></a></p>
                <p><strong>Email:</strong> <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
                <p><strong>Jam Operasional:</strong> <?= e(setting('hours', 'Senin-Minggu : 24 Jam')) ?></p>
            </div>
            <div style="border-radius:20px;overflow:hidden;border:1px solid var(--ppm-border);min-height:320px;">
                <iframe loading="lazy" width="100%" height="340" style="border:0;" src="https://maps.google.com/maps?q=<?= rawurlencode(setting('maps_query', $address)) ?>&t=m&z=14&output=embed&iwloc=near" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>
