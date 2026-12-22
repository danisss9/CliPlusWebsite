<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
$extensions = require __DIR__ . '/includes/data.php';

$pageTitle       = SITE_NAME;
$pageDescription = 'CLI Plus — free, open-source VS Code extensions for Angular, .NET, Go and Node.js. Full CLI power, smart analysis and AI-powered auto-fix inside your editor.';
$activeNav       = 'home';
$canonicalSlug   = '';

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container">
        <span class="hero-badge">Free &amp; open-source VS Code extensions</span>
        <h1>Your CLI, supercharged<br><span class="grad">inside VS Code</span></h1>
        <p class="lead">
            CLI Plus is a family of four extensions that bring the full power of the Angular, .NET, Go and Node.js
            command lines into your editor — smart analysis, one-keystroke workflows and AI-powered auto-fix included.
        </p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="#extensions">Explore the extensions</a>
            <a class="btn btn-ghost" href="https://github.com/<?= e(GITHUB_USER) ?>" rel="noopener">View on GitHub</a>
        </div>
    </div>
</section>

<section class="section" id="extensions">
    <div class="container">
        <div class="section-head reveal">
            <h2>Four extensions, one philosophy</h2>
            <p>Each CLI Plus extension is a deep, keyboard-first companion for its ecosystem — not a thin command wrapper.</p>
        </div>
        <div class="ext-grid">
            <?php foreach ($extensions as $key => $ext): ?>
                <article class="ext-card reveal" style="--ext-color: <?= e($ext['color']) ?>">
                    <div class="ext-card-head">
                        <img class="ext-icon" src="<?= e(asset($ext['icon'])) ?>" alt="<?= e($ext['name']) ?> icon" width="56" height="56" loading="lazy">
                        <div>
                            <h3><a href="<?= e(url($ext['slug'])) ?>"><?= e($ext['name']) ?></a><span class="ext-version">v<?= e($ext['version']) ?></span></h3>
                            <p class="ext-tagline"><?= e($ext['tagline']) ?></p>
                        </div>
                    </div>
                    <ul class="ext-features">
                        <?php foreach (array_slice($ext['features'], 0, 4) as $feature): ?>
                            <li><?= e($feature[0]) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="ext-chord">Shortcuts: <kbd><?= e($ext['chord']) ?></kbd> <span aria-hidden="true">·</span> macOS <kbd><?= e($ext['chord_mac']) ?></kbd></p>
                    <div class="ext-card-actions">
                        <a class="btn btn-primary btn-sm" href="<?= e($ext['marketplace']) ?>" rel="noopener">Install</a>
                        <a class="btn btn-ghost btn-sm" href="<?= e($ext['openvsx']) ?>" rel="noopener">Open VSX</a>
                        <a class="btn btn-ghost btn-sm" href="<?= e(url($ext['slug'])) ?>">Learn more →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head reveal">
            <h2>Why CLI Plus?</h2>
            <p>Shared principles across all four extensions.</p>
        </div>
        <div class="benefit-grid">
            <div class="benefit reveal">
                <div class="benefit-icon" aria-hidden="true">✨</div>
                <h3>AI-powered auto-fix</h3>
                <p>Every build error, lint problem and memory leak can be sent to GitHub Copilot or Claude Code with a ready-made, context-aware fix prompt — one click, no copy-paste.</p>
            </div>
            <div class="benefit reveal">
                <div class="benefit-icon" aria-hidden="true">⌨️</div>
                <h3>Keyboard-first workflow</h3>
                <p>Every command lives under a memorable chord (<kbd>Ctrl+Shift+A</kbd>, <kbd>D</kbd>, <kbd>G</kbd> or <kbd>N</kbd>). Serve, build, test, debug and analyze without touching the mouse.</p>
            </div>
            <div class="benefit reveal">
                <div class="benefit-icon" aria-hidden="true">🔍</div>
                <h3>Deep code analysis</h3>
                <p>AST-based memory-leak detection, performance pitfall scans, interactive dependency graphs and signal graphs — insights normally requiring external tools.</p>
            </div>
            <div class="benefit reveal">
                <div class="benefit-icon" aria-hidden="true">🛡️</div>
                <h3>Security reviews built in</h3>
                <p>Scan installed packages for known malware, registry advisories and suspicious install scripts with YARA-X — right from the editor, with exportable reports.</p>
            </div>
            <div class="benefit reveal">
                <div class="benefit-icon" aria-hidden="true">🆓</div>
                <h3>Free, no sign-in, no license</h3>
                <p>No accounts, no telemetry sign-up, no paid tiers. Workflow features that other vendors gate behind dev kits are simply included.</p>
            </div>
            <div class="benefit reveal">
                <div class="benefit-icon" aria-hidden="true">🌐</div>
                <h3>Works in VS Code forks</h3>
                <p>Published on both the VS Code Marketplace and Open VSX — use CLI Plus in VSCodium, Gitpod, Windsurf, Cursor and other compatible editors.</p>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container">
        <h2>Ready to supercharge your workflow?</h2>
        <p>Pick your ecosystem and install the extension in seconds.</p>
        <div class="hero-actions">
            <?php foreach ($extensions as $ext): ?>
                <a class="btn btn-ghost" href="<?= e(url($ext['slug'])) ?>" style="border-color: <?= e($ext['color']) ?>55">
                    <span class="dot" style="background: <?= e($ext['color']) ?>"></span>
                    <?= e($ext['short']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
