<?php
declare(strict_types=1);
?>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col footer-about">
            <a class="brand" href="<?= e(url()) ?>">
                <span class="brand-mark" aria-hidden="true">
                    <span class="dot dot-angular"></span><span class="dot dot-dotnet"></span><span class="dot dot-go"></span><span class="dot dot-node"></span>
                </span>
                <span class="brand-name">CLI<span class="brand-plus">Plus</span></span>
            </a>
            <p>Free, open-source VS Code extensions that bring the full power of your favorite CLIs into the editor — with AI-powered auto-fix built in.</p>
        </div>
        <div class="footer-col">
            <h3>Extensions</h3>
            <ul>
                <?php foreach ($extensions as $footExt): ?>
                    <li><a href="<?= e(url($footExt['slug'])) ?>"><?= e($footExt['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="footer-col">
            <h3>Resources</h3>
            <ul>
                <li><a href="https://github.com/<?= e(GITHUB_USER) ?>" rel="noopener">GitHub</a></li>
                <li><a href="https://marketplace.visualstudio.com/publishers/<?= e(GITHUB_USER) ?>" rel="noopener">VS Code Marketplace</a></li>
                <li><a href="https://open-vsx.org/extension/<?= e(GITHUB_USER) ?>/angular-cli-plus" rel="noopener">Open VSX</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h3>Contact</h3>
            <ul>
                <li><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></li>
            </ul>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</p>
        <p class="footer-disclaimer">Angular, .NET, Go and Node.js are trademarks of their respective owners. CLI Plus extensions are independent projects, not affiliated with or endorsed by Microsoft, Google or the OpenJS Foundation.</p>
    </div>
</footer>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
