<?php
declare(strict_types=1);
/*
 * Shared product page template.
 * Expects $extKey (string) to be defined by the including page.
 */
require_once dirname(__DIR__) . '/config.php';
$extensions = require __DIR__ . '/data.php';

if (!isset($extKey, $extensions[$extKey])) {
    http_response_code(404);
    exit('Unknown extension.');
}

$ext             = $extensions[$extKey];
$pageTitle       = $ext['name'];
$pageDescription = $ext['description'];
$activeNav       = $extKey;
$canonicalSlug   = $ext['slug'];

require __DIR__ . '/header.php';
?>

<section class="product-hero" style="--ext-color: <?= e($ext['color']) ?>; --ext-glow: <?= e($ext['color']) ?>22">
    <div class="container">
        <div class="product-hero-inner">
            <img class="ext-icon" src="<?= e(asset($ext['icon'])) ?>" alt="<?= e($ext['name']) ?> icon" width="96" height="96">
            <div class="product-hero-text">
                <h1><?= e($ext['name']) ?> <span class="ext-version">v<?= e($ext['version']) ?></span></h1>
                <p class="tagline"><?= e($ext['tagline']) ?></p>
                <div class="product-actions">
                    <a class="btn btn-primary" href="<?= e($ext['marketplace']) ?>" rel="noopener">Install from Marketplace</a>
                    <a class="btn btn-ghost" href="<?= e($ext['openvsx']) ?>" rel="noopener">Open VSX</a>
                    <a class="btn btn-ghost" href="<?= e($ext['github']) ?>" rel="noopener">GitHub</a>
                </div>
            </div>
        </div>
        <div class="meta-row">
            <span>Shortcut chord: <strong><kbd><?= e($ext['chord']) ?></kbd></strong> (macOS <kbd><?= e($ext['chord_mac']) ?></kbd>)</span>
            <span>Publisher: <strong><?= e(GITHUB_USER) ?></strong></span>
            <span>License: <strong>Free &amp; open-source</strong></span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <h2>Features</h2>
            <p><?= e($ext['description']) ?></p>
        </div>
        <div class="feature-grid" style="--ext-color: <?= e($ext['color']) ?>">
            <?php foreach ($ext['features'] as $feature): ?>
                <div class="feature-item reveal">
                    <h3><?= e($feature[0]) ?></h3>
                    <p><?= e($feature[1]) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head reveal">
            <h2>Keyboard shortcuts</h2>
            <p>All commands are also available from the Command Palette under the “<?= e($ext['name']) ?>” category.</p>
        </div>
        <div class="reveal">
            <p class="chord-note">
                Press <kbd><?= e($ext['chord']) ?></kbd> (macOS: <kbd><?= e($ext['chord_mac']) ?></kbd>), release, then press the second key:
            </p>
            <div class="shortcut-table-wrap">
                <table class="shortcuts">
                    <thead>
                        <tr><th style="width: 220px">Shortcut</th><th>Command</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ext['shortcuts'] as $sc): ?>
                            <tr>
                                <td><kbd><?= e($ext['chord']) ?></kbd> <kbd><?= e($sc[0]) ?></kbd></td>
                                <td><?= e($sc[1]) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="two-col-grid">
            <div class="reveal">
                <div class="section-head" style="text-align:left; margin: 0 0 22px">
                    <h2 style="font-size:26px">Requirements</h2>
                </div>
                <ul class="req-list" style="--ext-color: <?= e($ext['color']) ?>">
                    <?php foreach ($ext['requirements'] as $req): ?>
                        <li><?= e($req) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="reveal">
                <div class="section-head" style="text-align:left; margin: 0 0 22px">
                    <h2 style="font-size:26px">Good to know</h2>
                </div>
                <ul class="req-list" style="--ext-color: <?= e($ext['color']) ?>">
                    <li><strong>Snippets included:</strong> <?= e($ext['snippets']) ?></li>
                    <li><strong>AI auto-fix:</strong> works with GitHub Copilot and Claude Code — configure the provider in the extension settings.</li>
                    <li><strong>Open VSX:</strong> also available for VSCodium, Gitpod, Windsurf, Cursor and other VS Code–compatible editors.</li>
                    <li><strong>Feedback:</strong> report issues or request features on <a href="<?= e($ext['github']) ?>/issues" rel="noopener">GitHub</a>, or email <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a>.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="cta-band" style="--ext-glow: <?= e($ext['color']) ?>22">
    <div class="container">
        <h2>Install <?= e($ext['name']) ?> today</h2>
        <p>Free, open-source, and ready in seconds.</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="<?= e($ext['marketplace']) ?>" rel="noopener">VS Code Marketplace</a>
            <a class="btn btn-ghost" href="<?= e($ext['openvsx']) ?>" rel="noopener">Open VSX</a>
            <a class="btn btn-ghost" href="<?= e($ext['github']) ?>" rel="noopener">Source on GitHub</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
