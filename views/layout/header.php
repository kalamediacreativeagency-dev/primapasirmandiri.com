<?php
$siteName = setting('site_name', 'Prima Pasir Mandiri');
$siteLogo = upload_url(setting('site_logo', '2026/04/symbolmainlogo-primapasirmandiri-ppm-white@150x.png'));
$siteIcon = upload_url(setting('site_icon', '2026/03/cropped-icon-primapasirmandiri-ppm.jpg'));
$waNumber = setting('whatsapp', '6289673961179');
$currentPage = $currentPage ?? '';
$pageTitle = $pageTitle ?? $siteName;
$metaDescription = $metaDescription ?? setting('site_description', 'Supplier material bangunan terpercaya Jabodetabek. Gratis ongkos kirim.');
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'primapasirmandiri.com';
$canonicalUrl = $canonicalUrl ?? ($scheme . '://' . $host . (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'));
$ogImage = $metaImage ?? upload_url(setting('hero_bg_image', '2026/03/loginpage-banner-primapasirmandiri-ppm.jpg'));
if (!preg_match('#^https?://#i', $ogImage)) {
    $ogImage = $scheme . '://' . $host . $ogImage;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($metaDescription) ?>">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <meta property="og:type" content="<?= e($ogType ?? 'website') ?>">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($metaDescription) ?>">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($metaDescription) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
    <link rel="icon" href="<?= e($siteIcon) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url('/')) ?>">
            <img src="<?= e($siteLogo) ?>" alt="<?= e($siteName) ?>">
        </a>
        <nav class="main-nav" aria-label="Navigasi Utama">
            <a href="<?= e(url('/')) ?>" class="<?= $currentPage === 'home' ? 'active' : '' ?>">Beranda</a>
            <a href="<?= e(url('tentang')) ?>" class="<?= $currentPage === 'tentang' ? 'active' : '' ?>">Tentang Kami</a>
            <a href="<?= e(url('katalog')) ?>" class="<?= $currentPage === 'katalog' ? 'active' : '' ?>">Katalog</a>
            <a href="<?= e(url('artikel')) ?>" class="<?= $currentPage === 'artikel' ? 'active' : '' ?>">Artikel</a>
            <a href="<?= e(url('kontak')) ?>" class="<?= $currentPage === 'kontak' ? 'active' : '' ?>">Kontak</a>
        </nav>
        <div class="header-actions">
            <div class="header-socials">
                <a href="<?= e(setting('social_facebook', '#')) ?>" target="_blank" rel="noopener" title="Facebook">f</a>
                <a href="<?= e(setting('social_instagram', '#')) ?>" target="_blank" rel="noopener" title="Instagram">ig</a>
                <a href="<?= e(setting('social_tiktok', '#')) ?>" target="_blank" rel="noopener" title="TikTok">tt</a>
            </div>
            <a href="<?= e(wa_link($waNumber, 'Halo Prima Pasir Mandiri, saya ingin bertanya tentang material bangunan.')) ?>" target="_blank" rel="noopener" class="btn btn-accent btn-sm">Hubungi WA</a>
            <button type="button" class="mobile-toggle" aria-label="Menu" onclick="document.getElementById('mobileNav').classList.toggle('open')">☰</button>
        </div>
    </div>
    <nav id="mobileNav" class="mobile-nav" aria-label="Navigasi Mobile">
        <a href="<?= e(url('/')) ?>">Beranda</a>
        <a href="<?= e(url('tentang')) ?>">Tentang Kami</a>
        <a href="<?= e(url('katalog')) ?>">Katalog</a>
        <a href="<?= e(url('artikel')) ?>">Artikel</a>
        <a href="<?= e(url('kontak')) ?>">Kontak</a>
        <a href="<?= e(wa_link($waNumber, 'Halo Prima Pasir Mandiri, saya ingin bertanya tentang material bangunan.')) ?>" target="_blank" rel="noopener">WhatsApp Kami</a>
    </nav>
</header>
<main>
