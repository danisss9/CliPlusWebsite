# CLI Plus Website — cliplus.dev

Marketing website for the four CLI Plus VS Code extensions (Angular, .NET, Go, Node).
Pure PHP — no framework, no database, no build step. Targets **OVH shared hosting** (Web Cloud / Perso / Pro / Performance).

## Site structure

```
├── index.php                  # Home page
├── angular-cli-plus.php       # Product pages (thin wrappers around the shared template)
├── dotnet-cli-plus.php
├── go-cli-plus.php
├── node-cli-plus.php
├── 404.php                    # Custom 404 page
├── config.php                 # ⚙️ Site settings (domain, email, clean URLs)
├── includes/
│   ├── data.php               # 📦 Extension catalogue — edit versions/features here
│   ├── header.php / footer.php
│   └── product-page.php       # Shared product page template
├── assets/                    # CSS, JS, icons
├── .htaccess                  # HTTPS redirect, clean URLs, caching, security headers
├── .ovhconfig                 # OVH PHP version configuration
├── robots.txt / sitemap.xml
├── dev-router.php             # Local dev only (inert on Apache — do not need to upload)
└── README.md
```

## Local development

Requires PHP 8.0+ (developed/tested on PHP 8.6).

```bash
cd C:/Repos/CliPlusWebsite
php -S 127.0.0.1:8097 dev-router.php
# open http://127.0.0.1:8097/
```

`dev-router.php` emulates the `.htaccess` clean-URL rewrites for PHP's built-in server.

## Deploying to OVH

1. **Get your FTP credentials** from the OVH Manager → *Web Cloud → Hosting → your hosting → FTP/SSH*.
2. **Upload the site** with any FTP client (FileZilla, WinSCP…) or `lftp`.
   Upload **all files** (including `.htaccess` and `.ovhconfig` — hidden files!) into the **`www/`** folder.
   - Make sure your FTP client shows hidden files, otherwise `.htaccess` won't be uploaded and clean URLs / HTTPS redirect won't work.
   - `dev-router.php` and `README.md` don't need to be uploaded (they're inert/harmless if they are).
3. **PHP version**: the included `.ovhconfig` sets PHP 8.3. You can also change the version anytime in
   *OVH Manager → Web Cloud → Hosting → General information → Configuration → PHP version*.
   The code runs on PHP 8.0+.
4. **Domain & DNS**: point `cliplus.dev` (A/AAAA/CNAME records) to your OVH hosting — see
   *OVH Manager → Web Cloud → Domain names → cliplus.dev → DNS zone*. OVH hosting usually uses a
   `CNAME` to the hosting cluster address shown in *General information → IPv4/IPv6*.
5. **SSL**: enable the free Let's Encrypt SSL certificate in
   *OVH Manager → Web Cloud → Hosting → General information → SSL certificate*.
   The `.htaccess` already forces HTTPS (with a loop-safe check for OVH's SSL gateway).
6. **Email**: the contact page links to `info@cliplus.dev` via a `mailto:` link — no form, no `mail()` needed.
   Create the mailbox in *OVH Manager → Emails → your domain* so messages don't bounce.

### After deployment — verify

- [ ] `https://cliplus.dev/` loads and `http://` redirects to `https://`
- [ ] Clean URLs work: `https://cliplus.dev/angular-cli-plus` (no `.php`)
- [ ] All four product pages show the correct extension data
- [ ] A random URL (e.g. `/xyz`) shows the custom 404 page
- [ ] Submit `https://cliplus.dev/sitemap.xml` to Google Search Console & Bing Webmaster

## Updating content

- **Versions, features, shortcuts** → edit `includes/data.php` (single source of truth for all pages).
- **Domain, contact email** → edit `config.php`.
- **Sitemap dates** → update `<lastmod>` in `sitemap.xml` when content changes.

## Notes

- If your host ever lacks `mod_rewrite`, set `CLEAN_URLS` to `false` in `config.php` — links will use `.php` URLs.
