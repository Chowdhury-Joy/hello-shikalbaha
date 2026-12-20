# hello-shikalbaha

Website for **হ্যালো শিকলবাহা / Hello Shikalbaha** (helloshikalbaha.com), with a PHP and MySQL backend and an admin panel.

The public pages are the same as the earlier static version of this repo, now served by PHP so the forms, the fixed-problems gallery and the mosque, school and people lists come from the database.

## What it does

- **Public site**: all pages (`/`, `/about.html`, `/mosques.html` …), plus `/services.html` (Union Parishad services), `/numbers.html` (phone numbers from the database) and `/news.html` with posts at `/news/{id}`. Old `.html` links keep working.
- **SEO**: titles and descriptions per page (built in, changeable in admin → SEO), canonical links, Open Graph and Twitter tags, JSON-LD (site, organisation, place, breadcrumbs, mosque and school lists, news articles), `/sitemap.xml` with dates taken from the database, `/robots.txt`, a Google/Bing verification tag setting, and a 301 from `www.` to the main address.
- **Forms** go to `/api/form` and are stored in MySQL (they used to go to a Google Sheet):
  - missing child alert sign-ups (Bangladeshi mobile numbers, no duplicates)
  - "tell your story" (contact page and the quick form on the home page)
  - problem reports with a photo
- **Problems gallery** (`/problems.html`): a report shows publicly only after an admin marks it fixed, adds an after photo, writes the public text and ticks "show on website".
- **Admin** at `/admin` (Basecoat UI): dashboard with page views, problems, stories, alert sign-ups (CSV export), mosques with their খতিব/ইমাম, schools, people, news, phone numbers, SEO, site settings (contact email and phone, Facebook link, WhatsApp number, credit banner), admins and password change.
- **Admin roles**: the account made at `/admin/setup` is a **super-admin** (everything). **Client admins** can do everything except add or change super-admins and client admins; they manage editors. **Editors** edit content and problems only: no deleting, no alert phone numbers, no settings, no admins. Nobody can change or switch off their own account, and one active super-admin always remains.

## Layout

```
public/          web root: index.php (front controller), styles, site.js, images, fonts, videos, admin-assets
app/             PHP: bootstrap, helpers, database, images, content, pages, form API, admin
views/           page templates (views/pages), site layout, admin templates (views/admin)
database/        schema.sql, seed.sql (starting content), migrations/ (later changes)
config/          config.example.php; the real config.php is written on the server and never committed
storage/         uploaded photos and admin sessions, outside the web root (not committed)
tools/           migrate.php (database setup and upgrades), admin-css (builds the admin stylesheet)
deploy/          deploy-helloshikalbaha.sh for the OpenLiteSpeed VPS
```

Needs PHP 8.1+ with `pdo_mysql` (and `gd` for resizing photos and removing location data) and MySQL 5.7+ or MariaDB 10.4+.

## Run it locally

```bash
cp config/config.example.php config/config.php   # fill in db details, app_secret, setup_token; set debug true
php tools/migrate.php                             # creates the tables and starting content
php -S 127.0.0.1:8000 -t public public/index.php
```

Open http://127.0.0.1:8000/admin/setup and use the `setup_token` from your config to make the first admin.

## Deploy (ChamberQ VPS, OpenLiteSpeed)

As root on the server: `bash deploy/deploy-helloshikalbaha.sh` (or the copy kept with the project files). It clones this repo, creates the Linux user, database, config and vhost, and prints the setup code for `/admin/setup`. It leaves ChamberQ alone and backs up `httpd_config.conf` first.

Later updates: `update-helloshikalbaha` pulls the newest code and runs any new database migrations.

## Changing things

- **Admin styles**: edit classes in `views/admin/*.php`, then `cd tools/admin-css && npm install && npm run build` and commit `public/admin-assets/`.
- **Database changes**: add `database/migrations/YYYY_MM_DD_what.sql`; `tools/migrate.php` runs each file once.
- **Public CSS/JS**: `public/styles.css` and `public/site.js`; bump the `?v=` in `views/layout.php` so browsers fetch the new files.

## Security notes

- Config with the database password and secrets is `config/config.php` (640, not in git).
- Admin: hashed passwords, CSRF tokens on every form, sign-in throttling, session cookie is HttpOnly, Secure and SameSite=Lax.
- Forms: honeypot field and per-IP rate limits (IP stored only as a keyed hash; Cloudflare's visitor IP is used).
- Uploaded photos are re-encoded as JPEG (location data removed) and stored outside the web root. Problem photos are public only once a report is fixed and approved.
