<?php
declare(strict_types=1);

/*
 * CLI Plus website — global configuration.
 * Edit the constants below before deploying.
 */

const SITE_NAME    = 'CLI Plus';
const SITE_URL     = 'https://cliplus.dev';   // No trailing slash
const CONTACT_EMAIL = 'info@cliplus.dev';
const GITHUB_USER  = 'danisss9';

// Set to false if your host does not support mod_rewrite (URLs will use .php)
const CLEAN_URLS   = true;

// ---------- Helpers ----------

/** Escape a string for safe HTML output. */
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

/** Multibyte-safe string length (falls back to strlen when mbstring is absent). */
function text_len(string $s): int
{
    return function_exists('mb_strlen') ? mb_strlen($s) : strlen($s);
}

/** Build a site URL for a page slug ('' = home). */
function url(string $slug = ''): string
{
    if ($slug === '') {
        return '/';
    }
    return '/' . $slug . (CLEAN_URLS ? '' : '.php');
}

/** Absolute URL (for canonical / Open Graph / sitemap). */
function abs_url(string $slug = ''): string
{
    return SITE_URL . url($slug);
}

/** Asset URL. */
function asset(string $path): string
{
    return '/assets/' . ltrim($path, '/');
}
