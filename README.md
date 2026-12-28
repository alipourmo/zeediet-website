# ZeeDiet public website

Independent PHP website with Persian RTL pages and a reservation form. WordPress is not required. The clinic panel remains a separate Laravel deployment.

The public site uses PHP templates, HTML, CSS and vanilla JavaScript. No frontend build step or JavaScript framework is required. JavaScript enhances mobile navigation and reservation validation. PHP validates every submission.

## Local preview

PHP 8.3 with PDO SQLite, cURL, DOM, intl and mbstring is required.

```powershell
..\php83\php.exe -S 127.0.0.1:8765 -t public
```

Run this from `website`. Open http://127.0.0.1:8765. The site creates `storage/site.sqlite` on first reservation. Ensure the storage directory is writable by PHP. Only `public` should be exposed as the web document root.

## Reservation delivery

Configure the same long random `RESERVATION_API_TOKEN` in the panel environment and the website PHP process environment. Set `ZEEDIET_PANEL_API` on the website to the panel's HTTPS URL ending in `/api/reservation-requests`. Optionally set `ZEEDIET_SITE_DB` to an absolute SQLite path outside the document root.

Run the panel migration with `php artisan migrate` and refresh its configuration cache if used. Staff with appointment viewing permission can open «درخواست‌های رزرو سایت» in the panel. Requests are reviewed there and staff create confirmed appointments through the existing appointment workflow. Visitors enter a Persian calendar date. PHP converts it to the ISO Gregorian date used by the panel. Times use Tehran time. The site does not promise availability or automatically confirm a slot.

The website saves each request locally before attempting delivery. If delivery fails or is unconfigured, it stays queued. Schedule `php retry.php` from the website directory with the same environment variables to retry delivery. The panel deduplicates by request UUID. Back up the website database securely and restrict access to reservation data. Configure HTTPS and server-level rate limiting before production deployment.

## Content archive

`content/manifest.json` maps archived public pages to their HTML and text files and original image URLs. `content/image-inventory.json` lists additional image variants and failed downloads. Images are stored under `public/assets`. The archive contains publicly reachable pages discovered from the homepage and sitemap during extraction. Some image thumbnail URLs failed. The original HTML is retained for reference and is never served directly.

`import-zeediet.ps1` and `complete-assets.ps1` can refresh the archive. Run them in a separate copy of the project and reconcile image filenames before replacing the live assets, since the importer assigns sequential names. The public design uses the archived portrait and article images. Other pages and images remain available in the archive for editorial review.

Only the reservation workflow writes data. The remaining public sections provide information and article reading.
