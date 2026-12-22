<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';

/** @var array $extensions */
$extensions = require __DIR__ . '/data.php';

$pageTitle       = $pageTitle       ?? SITE_NAME;
$pageDescription = $pageDescription ?? 'CLI Plus — a family of free VS Code extensions that supercharge Angular, .NET, Go and Node.js development.';
$activeNav       = $activeNav       ?? '';
$fullTitle       = $pageTitle === SITE_NAME ? SITE_NAME . ' — VS Code extensions for Angular, .NET, Go & Node.js' : $pageTitle . ' — ' . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($fullTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <link rel="canonical" href="<?= e(abs_url($canonicalSlug ?? '')) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
    <meta property="og:title" content="<?= e($fullTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:url" content="<?= e(abs_url($canonicalSlug ?? '')) ?>">
    <meta property="og:image" content="<?= e(SITE_URL . asset('img/favicon.png')) ?>">
    <meta name="twitter:card" content="summary">
    <link rel="icon" type="image/png" sizes="128x128" href="<?= e(asset('img/favicon.png')) ?>">
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('img/favicon.svg')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url()) ?>">
            <span class="brand-mark" aria-hidden="true">
                <span class="dot dot-angular"></span><span class="dot dot-dotnet"></span><span class="dot dot-go"></span><span class="dot dot-node"></span>
            </span>
            <span class="brand-name">CLI<span class="brand-plus">Plus</span></span>
        </a>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
        <nav class="site-nav" id="siteNav" aria-label="Main navigation">
            <a href="<?= e(url()) ?>"<?= $activeNav === 'home' ? ' class="active"' : '' ?>>Home</a>
            <?php foreach ($extensions as $navKey => $navExt): ?>
                <a href="<?= e(url($navExt['slug'])) ?>"<?= $activeNav === $navKey ? ' class="active"' : '' ?>><?= e($navExt['short']) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main>
