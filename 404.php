<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

http_response_code(404);

$pageTitle       = 'Page not found';
$pageDescription = 'The page you are looking for does not exist.';
$activeNav       = '';
$canonicalSlug   = '404';

require __DIR__ . '/includes/header.php';
?>

<section class="error-page">
    <div class="container">
        <div class="code">404</div>
        <h1>Page not found</h1>
        <p>The page you are looking for doesn't exist or has been moved.</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="<?= e(url()) ?>">Back to home</a>
            <a class="btn btn-ghost" href="https://github.com/<?= e(GITHUB_USER) ?>" rel="noopener">GitHub</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
