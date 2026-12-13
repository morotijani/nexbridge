<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
$config = site_config();
$pageTitle = $pageTitle ?? ($config['brand']['display_name'] . ' | ' . $config['brand']['tagline']);
$pageDescription = $pageDescription ?? 'Managed remote administrative, recruitment, and customer support teams for American businesses. US contracting entity with transparent Ghana-based managed delivery.';
$currentPage = $currentPage ?? 'home';
$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#102A43">
    <link rel="icon" type="image/svg+xml" href="<?= e(base_url('assets/images/nexbridge-mark.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(base_url('assets/css/styles.css')) ?>">
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>

<!-- Operational Transparency Strip (Per BD-014 & Policy F-03 / B-03) -->
<div class="top-utility-bar">
    <div class="container top-utility-inner">
        <div class="utility-left">
            <span class="utility-dot" aria-hidden="true"></span>
            <span><strong>Operating Model:</strong> <?= e($config['brand']['model_badge']) ?></span>
        </div>
        <div class="utility-right">
            <span><?= e($config['contact']['business_hours']) ?></span>
            <span class="utility-sep" aria-hidden="true">|</span>
            <a href="<?= e(base_url('security-compliance.php')) ?>">Governance &amp; Security Baseline</a>
        </div>
    </div>
</div>

<!-- Main Executive Header -->
<header class="site-header" id="siteHeader">
    <div class="container header-inner">
        <a href="<?= e(base_url('index.php')) ?>" class="header-brand" aria-label="<?= e($config['brand']['display_name']) ?> Home">
            <?= render_brand_logo('light', true) ?>
        </a>

        <nav class="primary-nav" aria-label="Main navigation">
            <ul class="nav-list">
                <li><a href="<?= e(base_url('index.php')) ?>" class="nav-link <?= nav_active('home', $currentPage) ?>">Overview</a></li>
                <li><a href="<?= e(base_url('services.php')) ?>" class="nav-link <?= nav_active('services', $currentPage) ?>">Services &amp; Pricing</a></li>
                <li><a href="<?= e(base_url('security-compliance.php')) ?>" class="nav-link <?= nav_active('security', $currentPage) ?>">Security &amp; Compliance</a></li>
                <li><a href="<?= e(base_url('about.php')) ?>" class="nav-link <?= nav_active('about', $currentPage) ?>">About</a></li>
                <li><a href="<?= e(base_url('contact.php')) ?>" class="nav-link <?= nav_active('contact', $currentPage) ?>">Contact</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            <a href="<?= e(base_url($currentPage === 'home' ? '#consultation' : 'contact.php')) ?>" class="btn btn-primary btn-sm">
                Request a Consultation
            </a>
            <button
                type="button"
                class="mobile-menu-btn"
                id="mobileMenuToggle"
                aria-expanded="false"
                aria-controls="mobileDrawer"
                aria-label="Toggle navigation menu"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div class="mobile-drawer" id="mobileDrawer" hidden>
        <div class="container mobile-drawer-inner">
            <ul class="mobile-nav-list">
                <li><a href="<?= e(base_url('index.php')) ?>" class="mobile-nav-link <?= nav_active('home', $currentPage) ?>">Overview</a></li>
                <li><a href="<?= e(base_url('services.php')) ?>" class="mobile-nav-link <?= nav_active('services', $currentPage) ?>">Services &amp; Pricing</a></li>
                <li><a href="<?= e(base_url('security-compliance.php')) ?>" class="mobile-nav-link <?= nav_active('security', $currentPage) ?>">Security &amp; Compliance</a></li>
                <li><a href="<?= e(base_url('about.php')) ?>" class="mobile-nav-link <?= nav_active('about', $currentPage) ?>">About NexBridge</a></li>
                <li><a href="<?= e(base_url('contact.php')) ?>" class="mobile-nav-link <?= nav_active('contact', $currentPage) ?>">Contact &amp; Discovery</a></li>
            </ul>
            <div class="mobile-drawer-cta">
                <a href="<?= e(base_url('contact.php')) ?>" class="btn btn-primary btn-block">Request a Consultation</a>
            </div>
        </div>
    </div>
</header>

<main id="main-content">
