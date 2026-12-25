<?php
$waNumber = setting('whatsapp', '6289673961179');
$waDisplay = setting('whatsapp_display', '+62 896-7396-1179');
$email = setting('email', 'admin@primapasirmandiri.com');
$address = setting('address', 'Sampora, Tangerang Regency, Banten');
$flashMsg = get_flash();
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Kontak Kami</span>
        <h1>Hubungi Kami</h1>
        <p>Tanyakan mengenai produk material bangunan atau layanan pengiriman kami. Kami siap membantu Anda dengan informasi lebih lanjut.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <div>
                <div class="contact-card" style="margin-bottom:24px;">
                    <span class="eyebrow">Informasi Kontak</span>
                    <h3>Prima Pasir Mandiri</h3>
                    <p>📍 <strong>Alamat:</strong> <?= e($address) ?></p>
                    <p>🕐 <strong>Jam Operasional:</strong> <?= e(setting('hours', 'Senin-Minggu : 24 Jam')) ?></p>
                    <p>📞 <strong>WhatsApp:</strong> <a href="<?= e(wa_link($waNumber)) ?>" target="_blank" rel="noopener"><?= e($waDisplay) ?></a></p>
                    <p>✉️ <strong>Email:</strong> <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
                    <div style="margin-top:20px;">
                        <a href="<?= e(wa_link($waNumber, 'Halo Prima Pasir Mandiri, saya ingin bertanya tentang produk & pengiriman.')) ?>" target="_blank" rel="noopener" class="btn btn-wa">Chat WhatsApp Sekarang</a>
                    </div>
                </div>
                <img src="<?= e(upload_url(setting('contact_image', '2026/04/about-ppm3.png'))) ?>" alt="Kontak Prima Pasir Mandiri" style="border-radius:20px;max-height:300px;margin:0 auto;">
            </div>

            <div class="contact-card">
                <span class="eyebrow">Kirim Pesan</span>
                <h3>Formulir Pertanyaan</h3>
                <?php if ($flashMsg): ?>
                    <div class="alert alert-<?= $flashMsg['type'] === 'success' ? 'success' : 'error' ?>"><?= e($flashMsg['msg']) ?></div>
                <?php endif; ?>
                <form method="post" action="<?= e(url('kontak')) ?>">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="name">Nama Lengkap *</label>
                        <input id="name" name="name" type="text" required placeholder="Masukkan nama Anda">
                    </div>
                    <div class="form-group">
                        <label for="phone">Nomor WhatsApp / HP</label>
                        <input id="phone" name="phone" type="text" placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" placeholder="email@contoh.com">
                    </div>
                    <div class="form-group">
                        <label for="subject">Subjek</label>
                        <input id="subject" name="subject" type="text" value="Pertanyaan Produk / Penawaran">
                    </div>
                    <div class="form-group">
                        <label for="message">Pesan *</label>
                        <textarea id="message" name="message" rows="5" required placeholder="Tulis kebutuhan material, jumlah, dan lokasi pengiriman..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-accent" style="width:100%;">Kirim Pesan</button>
                </form>
            </div>
        </div>

        <div style="margin-top:40px;border-radius:20px;overflow:hidden;border:1px solid var(--ppm-border);">
            <iframe loading="lazy" width="100%" height="360" style="border:0;display:block;" src="https://maps.google.com/maps?q=<?= rawurlencode(setting('maps_query', $address)) ?>&t=m&z=14&output=embed&iwloc=near" allowfullscreen></iframe>
        </div>
    </div>
</section>
