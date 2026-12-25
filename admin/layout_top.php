<?php
require_admin();
$activeNav = $activeNav ?? 'dashboard';
$adminTitle = $adminTitle ?? 'Dashboard';
$unreadCount = (int)db()->query('SELECT COUNT(*) FROM messages WHERE is_read=0')->fetchColumn();
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($adminTitle) ?> – Admin CMS PPM</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Lato:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        :root{--navy:#162238;--navy2:#0f1828;--orange:#EF7416;--bg:#f3f5f8;--card:#fff;--text:#1e293b;--muted:#64748b;--border:#e2e8f0}
        *{box-sizing:border-box}
        body{margin:0;font-family:'Lato',sans-serif;background:var(--bg);color:var(--text);display:flex;min-height:100vh}
        a{color:var(--orange);text-decoration:none}
        .sidebar{width:248px;background:var(--navy);color:#fff;padding:24px 16px;display:flex;flex-direction:column;flex-shrink:0}
        .sb-logo{display:block;padding:4px 8px 20px;border-bottom:1px solid rgba(255,255,255,.1);margin-bottom:18px}
        .sb-logo img{height:38px}
        .sb-nav{display:flex;flex-direction:column;gap:4px;flex:1}
        .sb-nav a{color:rgba(255,255,255,.8);padding:11px 14px;border-radius:10px;font-size:14px;font-weight:700;display:flex;align-items:center;justify-content:space-between;transition:.15s}
        .sb-nav a:hover,.sb-nav a.active{background:rgba(239,116,22,.18);color:#fff}
        .sb-nav a.active{background:var(--orange)}
        .badge{background:#ef4444;color:#fff;font-size:11px;padding:2px 7px;border-radius:50px}
        .sb-foot{border-top:1px solid rgba(255,255,255,.1);padding-top:14px;display:flex;flex-direction:column;gap:6px}
        .sb-foot a{color:rgba(255,255,255,.72);font-size:13px;padding:8px 12px;border-radius:8px}
        .sb-foot a:hover{background:rgba(255,255,255,.08);color:#fff}
        .main{flex:1;min-width:0;padding:28px 32px}
        .topbar{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:24px}
        .topbar h1{font-family:'Bebas Neue',sans-serif;font-size:40px;letter-spacing:1.2px;color:var(--navy);margin:0}
        .card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:22px;margin-bottom:22px;overflow-x:auto}
        .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:22px}
        .stat-card{background:#fff;border:1px solid var(--border);border-radius:16px;padding:20px}
        .stat-label{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--muted)}
        .stat-val{font-family:'Bebas Neue',sans-serif;font-size:42px;color:var(--navy);line-height:1.1;margin-top:4px}
        .btn{display:inline-flex;align-items:center;gap:6px;padding:10px 18px;border-radius:50px;border:0;font-family:'Lato',sans-serif;font-size:13px;font-weight:700;cursor:pointer;text-transform:uppercase;letter-spacing:.5px}
        .btn-primary{background:var(--orange);color:#fff}
        .btn-primary:hover{background:#d4630d}
        .btn-navy{background:var(--navy);color:#fff}
        .btn-danger{background:#dc2626;color:#fff}
        .btn-ghost{background:#e2e8f0;color:var(--navy)}
        .btn-sm{padding:7px 12px;font-size:12px}
        table{width:100%;border-collapse:collapse;font-size:14px}
        th,td{text-align:left;padding:12px 10px;border-bottom:1px solid var(--border);vertical-align:middle}
        th{font-size:12px;text-transform:uppercase;letter-spacing:.6px;color:var(--muted)}
        .thumb{width:54px;height:42px;object-fit:cover;border-radius:8px;background:#f1f5f9}
        .fg{margin-bottom:15px}
        .fg label{display:block;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--navy);margin-bottom:5px}
        .fg input,.fg select,.fg textarea{width:100%;padding:11px 13px;border:1px solid #cbd5e1;border-radius:10px;font-family:'Lato',sans-serif;font-size:14px}
        .fg input:focus,.fg select:focus,.fg textarea:focus{outline:none;border-color:var(--orange)}
        .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        .alert{padding:12px 16px;border-radius:10px;font-size:14px;font-weight:700;margin-bottom:18px}
        .alert-success{background:#dcfce7;color:#166534}
        .alert-error{background:#fee2e2;color:#991b1b}
        .pill{display:inline-block;padding:3px 10px;border-radius:50px;font-size:11px;font-weight:700;text-transform:uppercase}
        .pill-ok{background:#dcfce7;color:#166534}
        .pill-warn{background:#fef3c7;color:#92400e}
        @media(max-width:900px){body{flex-direction:column}.sidebar{width:100%}.main{padding:18px 16px}.stats,.grid-2{grid-template-columns:1fr 1fr}}
        @media(max-width:520px){.stats,.grid-2{grid-template-columns:1fr}.topbar h1{font-size:32px}}
    </style>
</head>
<body>
<aside class="sidebar">
    <a class="sb-logo" href="<?= e(url('admin/index.php')) ?>">
        <img src="<?= e(upload_url(setting('site_logo'))) ?>" alt="PPM CMS">
    </a>
    <nav class="sb-nav">
        <a href="<?= e(url('admin/index.php')) ?>" class="<?= $activeNav === 'dashboard' ? 'active' : '' ?>"><span>Dashboard</span></a>
        <a href="<?= e(url('admin/products.php')) ?>" class="<?= $activeNav === 'products' ? 'active' : '' ?>"><span>Produk</span></a>
        <a href="<?= e(url('admin/articles.php')) ?>" class="<?= $activeNav === 'articles' ? 'active' : '' ?>"><span>Artikel</span></a>
        <a href="<?= e(url('admin/faqs.php')) ?>" class="<?= $activeNav === 'faqs' ? 'active' : '' ?>"><span>FAQ</span></a>
        <a href="<?= e(url('admin/messages.php')) ?>" class="<?= $activeNav === 'messages' ? 'active' : '' ?>"><span>Pesan &amp; Email</span><?php if ($unreadCount > 0): ?><span class="badge"><?= $unreadCount ?></span><?php endif; ?></a>
        <a href="<?= e(url('admin/settings.php')) ?>" class="<?= $activeNav === 'settings' ? 'active' : '' ?>"><span>Pengaturan</span></a>
    </nav>
    <div class="sb-foot">
        <a href="<?= e(url('/')) ?>" target="_blank">↗ Lihat Website</a>
        <a href="<?= e(url('admin/logout.php')) ?>">Keluar (<?= e($_SESSION['cms_admin_name'] ?? 'Admin') ?>)</a>
    </div>
</aside>
<div class="main">
    <div class="topbar">
        <h1><?= e($adminTitle) ?></h1>
        <div>
            <a href="<?= e(url('/')) ?>" target="_blank" class="btn btn-ghost btn-sm">↗ Buka Website</a>
        </div>
    </div>
    <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>"><?= e($flash['msg']) ?></div>
    <?php endif; ?>
