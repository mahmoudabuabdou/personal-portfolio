# Portfolio - final development package

PHP 8.x, HTML, CSS, JavaScript and PDO/MySQL; no npm build or Composer install is required.

## Run locally (XAMPP)
1. Back up the old portfolio folder, then extract the `portfolio` folder into `C:\xampp\htdocs\`.
2. Start Apache. Visit `http://localhost/portfolio/`. MySQL is not needed in the default local development mode.
3. Visit `http://localhost/portfolio/admin/setup.php`. Create your own username and strong password (at least 12 characters, maximum 72 bytes). There is no default account.
4. Sign in at `http://localhost/portfolio/admin/login.php`. Submit a test message from the public site and open Messages in the dashboard. The messages are stored, not automatically emailed.
5. Use Profile & settings to add verified contact details, WhatsApp (international digits only), social links, public URL, profile photo, and PDF CV. Use Projects, Services, Skills, Certificates and Website text to edit content. Admin UI is in English; public UI is bilingual.

Local development mode stores data in `database/local-state.php`; it is intentionally restricted to loopback requests with a localhost host name. This file is not included in the ZIP. Do not upload local-state.php to a public server. Do not use local file storage as production storage. Local trial changes do not automatically transfer to MySQL; add real content again in the hosted dashboard or arrange migration before publishing.

## Configure MySQL for InfinityFree or another PHP shared host
1. Create a database and database user using the hosting control panel. In phpMyAdmin, select that database and import `database/portfolio.sql`. The schema does not use CREATE DATABASE or USE, so it can be imported into the host-assigned database name. The new tables have a `pf_` prefix; no existing legacy table is deleted.
2. In `database/config.php`, set `driver` to `mysql`, then enter the exact database host, database name, user, and password from the hosting control panel. Do not use local root credentials on the host.
3. Set `setup_key` to a private random string of at least 24 characters. You can generate one locally with `php -r "echo bin2hex(random_bytes(24)), PHP_EOL;"`. Never share it.
4. Upload the contents of `portfolio/` (including hidden .htaccess files) to the website's document root. Make sure `assets/uploads/` is writable by PHP. Do not upload any local-state.php or local testing backups.
5. Enable HTTPS using your host's supported method. Visit `/admin/setup.php`, enter the setup key and create the administrator. Remove the setup key from the config file after the account is created. Sign in at `/admin/login.php`.
6. Configure the actual HTTPS site URL in Profile & settings. Verify `/sitemap.xml`, `/robots.txt`, and a nonexistent path (404). Submit a real test message, verify the inbox, upload a small image and a CV, and verify the public site from a different browser. Submit the sitemap to Google Search Console if desired; indexing is not guaranteed.
7. Confirm that `/database/config.php`, `/database/portfolio.sql`, `/data/ar.json`, `/includes/bootstrap.php`, and `/database/local-state.php` cannot be accessed directly (403 or 404). Apache .htaccess and rewrite/header directives must be supported. Do not publish if sensitive paths are accessible. If the hosting environment rejects a directive, consult its documentation before changing security settings.

## Features
- Manrope and Cairo via Google Fonts, with system fallback fonts. Network access to Google Fonts is needed to see the selected fonts; no font binaries are bundled.
- Light/dark themes, English/Arabic RTL, mobile nav, project filtering and details, scroll entrance, animated gradient, spotlight, portrait tilt and progress bar; reduced motion is supported.
- Working contact form (AJAX and normal POST fallback), validation, CSRF, honeypot, throttling, stored messages, read/unread, deletion and mailto reply.
- Admin account creation and login, hashed passwords, session regeneration, 2-hour inactivity expiry, CSRF, profile and content management, image/CV uploads, visitor stats and account password change.
- Page views and daily browser-session counts are approximate and include automated traffic; no third-party analytics is required. Dates are UTC. The rate limiter retains short-lived hashed source keys. Contact data is stored until deleted by the admin.
- Uploaded images: JPEG/PNG/WebP, up to 2 MB and 5000 pixels in either dimension. Upload compressed WebP screenshots for best performance. PDF CV up to 5 MB, subject to hosting PHP and individual-file limits. Removed uploads are not automatically physically deleted; remove unused files manually after confirming no reference remains.
- Dynamic sitemap/robots and canonical/hreflang after configuring the site URL. Custom 404 uses Apache rewrite rules. Use the dashboard to replace illustrative project previews and add verified URLs, certificates, and details.

## QA and limits
- PHP/JS syntax checked; PHP local storage integration tested for setup, login, CSRF, message send/read/delete, CMS updates, sitemap, logout and 404. The browser in the test environment blocks direct navigation to the local PHP server, so visual/interaction tests used its rendered HTML, inlined local assets and a simulated fetch response for the contact UI; the actual contact endpoint was tested independently by HTTP requests. Font downloads, actual MySQL and hosting configuration were not verified here. Before public deployment, test the MySQL path and Apache protection on the real host.
- No default credentials, test messages, fake statistics, or unverified contact data are included. Make backups before updating the host. This is a complete development package, not a guarantee of security or hosting compatibility without production verification.
Copy database/config.example.php to database/config.php before running the project.