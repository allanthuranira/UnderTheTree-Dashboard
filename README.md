# Under the Tree Series · Story & Impact Hub

A Laravel 12 web application for the Kenya School of Government outreach series. A public site (one master home page plus one page per chapter) is driven entirely by an admin panel.

## What you control from the admin

| Area | What you can edit |
|---|---|
| **Chapters** | Title (e.g. *Chini ya Mnazi*), tagline, town / county / campus, date, status (Completed / Ongoing / Upcoming), summary, the written story, cover photo, published on/off, show-on-home on/off, order |
| **Number cards** (per chapter) | Add or remove as many as you like: label, number, suffix, icon, colour, description, visibility, order. Choose which appear on the chapter's home-page card |
| **Overall numbers** (home) | Cards that **add up the chapter cards automatically** by "Total key", or hold a hand-typed number |
| **Photo gallery** | Multi-upload, optional caption (the chapter name is always attached on hover and on the home page), per-photo "show on home", visibility, order |
| **Videos** | Upload long MP4/WebM/MOV (up to 1 GB) or paste YouTube/Vimeo links; optional cover image; "show on home" per video |
| **Stories & testimonials** | Short quotes or long reads, with name, role, photo; "show on home" per item |
| **Page layout** | For the home page and every chapter: show/hide sections, drag to reorder, rename headings and sub-headings, menu link text, item limits. The public page re-flows and re-balances its colours automatically; sections with nothing to show disappear |
| **Site texts** | Banner headline and intro, buttons, background photo, logo, partnership pathway steps, invitation button and contact email, footer line, gallery hover style (slide-up caption or flip) |
| **Account** | Name, email, password |

### The partnership pitch (soft, never "give us money")
The last home-page section shows the **upcoming chapter(s)** and a six-step pathway (*Partner → Contribution → Community intervention → Evidence → Follow-up → Impact*), taken from your vision deck. Every word is editable. A button appears only when you enter a contact email.

## Install (once)

Requirements: PHP 8.2+ (with `pdo_sqlite` or `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`, `ctype`, `tokenizer`, `xml`), Composer.

```bash
composer install
composer run setup        # creates .env, app key, database, tables, starter data, storage link
composer run serve:big    # local server with upload limits raised for big videos
```

Open http://127.0.0.1:8000 (public) and http://127.0.0.1:8000/admin (admin).

Default admin (from `.env`): **admin@ksg.ac.ke / ChangeMe-2026**. Change it under *My account* straight away, or run
`php artisan hub:admin you@ksg.ac.ke "a-strong-password" --name="Your Name"`.

### MySQL instead of SQLite
Create the database, then in `.env` set `DB_CONNECTION=mysql`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` and run `php artisan migrate --seed`.

## Big video uploads
Videos are limited by PHP, not by the app. In `php.ini` (or your host's PHP settings) set:
`upload_max_filesize = 1024M`, `post_max_size = 1100M`, `max_execution_time = 900`. `public/.htaccess` and `public/.user.ini` already try to do this on Apache/cPanel. If the host refuses, paste a YouTube/Vimeo link instead.
Behind Nginx also set `client_max_body_size 1100M;`.

## Deploying
Point the web root at `public/`, set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-domain`, run `php artisan migrate --force && php artisan storage:link`, and make `storage/` and `bootstrap/cache/` writable. Back up the database and `storage/app/public/` (all uploads).

## Starter data
Isiolo I (Oldonyiro), Isiolo II, Nandi, Chini ya Mnazi (Ganze) and Narok (upcoming), with four number cards each at **0**. Enter the real figures. Nothing is invented.

## Where things live
- `routes/web.php` public + admin routes
- `app/Models` Chapter, Card, GalleryImage, Video, Story, PageSection, Setting
- `app/Support/Impact.php` adds chapter numbers up for the home page
- `app/Http/Controllers/Admin/*` the admin
- `resources/views` Blade templates (`home`, `chapter`, `public/partials/*`, `admin/*`)
- `public/css/app.css`, `public/js/app.js` public look and behaviour; `admin.css`, `admin.js` for the admin
