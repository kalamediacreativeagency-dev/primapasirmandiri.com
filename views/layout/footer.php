<?php
$siteName = setting('site_name', 'Prima Pasir Mandiri');
$siteLogo = upload_url(setting('site_logo', '2026/04/symbolmainlogo-primapasirmandiri-ppm-white@150x.png'));
$waNumber = setting('whatsapp', '6289673961179');
$waDisplay = setting('whatsapp_display', '+62 896-7396-1179');
$flashMsg = get_flash();
?>
</main>
<footer class="site-footer" id="footer-newsletter">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-info">
                <img src="<?= e($siteLogo) ?>" alt="<?= e($siteName) ?>" class="footer-logo">
                <p style="margin-bottom:14px;"><?= e(setting('site_description')) ?></p>
                <p>📍 <?= e(setting('address', 'Sampora, Tangerang Regency, Banten')) ?></p>
                <p>🕐 <?= e(setting('hours', 'Senin-Minggu : 24 Jam')) ?></p>
                <p>📞 <a href="<?= e(wa_link($waNumber, 'Halo Prima Pasir Mandiri!')) ?>" target="_blank" rel="noopener" style="color:#fff;font-weight:700;"><?= e($waDisplay) ?></a></p>
            </div>
            <div>
                <h4 class="footer-title">Halaman Lainnya</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(url('/')) ?>">Beranda</a></li>
                    <li><a href="<?= e(url('tentang')) ?>">Tentang Kami</a></li>
                    <li><a href="<?= e(url('katalog')) ?>">Katalog / Toko</a></li>
                    <li><a href="<?= e(url('artikel')) ?>">Artikel</a></li>
                    <li><a href="<?= e(url('kontak')) ?>">Kontak Kami</a></li>
                    <li><a href="<?= e(url('admin/login.php')) ?>">Admin CMS</a></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-title">Dapatkan Informasi Terbaru</h4>
                <p style="margin:0 0 10px;font-size:14px;">Masukkan email Anda untuk info produk, promo, dan tips konstruksi.</p>
                <?php if ($flashMsg && !empty($_SERVER['REQUEST_URI'])): ?>
                    <div class="alert alert-<?= $flashMsg['type'] === 'success' ? 'success' : 'error' ?>"><?= e($flashMsg['msg']) ?></div>
                <?php endif; ?>
                <form class="newsletter-form" method="post" action="<?= e(url('newsletter')) ?>">
                    <input type="email" name="email" placeholder="Masukkan email Anda..." required>
                    <button type="submit" class="btn btn-accent btn-sm">Daftar</button>
                </form>
                <div style="font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:rgba(255,255,255,.75);">Metode Pembayaran:</div>
                <div class="payment-logos">
                    <img src="<?= e(upload_url('2026/04/bank-bca-ppm.png')) ?>" alt="Transfer BCA">
                    <img src="<?= e(upload_url('2026/04/bank-mandiri-ppm.png')) ?>" alt="Transfer Mandiri">
                    <img src="<?= e(upload_url('2026/04/bank-qris-ppm.png')) ?>" alt="QRIS">
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div><?= e(setting('footer_copyright', '© 2026 primapasirmandiri.com – Prima Pasir Mandiri. All Rights Reserved.')) ?></div>
            <div>
                <a href="<?= e(url('tentang')) ?>">Privacy</a>
                <a href="<?= e(url('tentang')) ?>">Terms</a>
                <a href="<?= e(url('kontak')) ?>">Help</a>
            </div>
        </div>
    </div>
</footer>

<a class="wa-float" href="<?= e(wa_link($waNumber, 'Halo Prima Pasir Mandiri, saya ingin memesan material bangunan.')) ?>" target="_blank" rel="noopener" title="Chat WhatsApp" aria-label="Chat WhatsApp">
    <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm0 18.15c-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.26 8.26 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.25-8.24 2.2 0 4.27.86 5.82 2.42a8.18 8.18 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.23 8.23zm4.52-6.16c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.5.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.23.25-.86.85-.86 2.07s.89 2.4 1.01 2.56c.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.23-.16-.48-.28z"/></svg>
</a>

<script>
document.querySelectorAll('.faq-q').forEach(btn => {
    btn.addEventListener('click', () => {
        const item = btn.closest('.faq-item');
        item.classList.toggle('open');
    });
});
</script>
</body>
</html>
