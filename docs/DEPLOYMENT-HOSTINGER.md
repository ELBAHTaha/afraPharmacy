# Deploying Pharmacie Afra on Hostinger

This guide installs the site on a Hostinger **Web hosting** plan (shared) or a VPS, using MySQL and the Laravel `public` folder as the web root. No external services are used: no Supabase, Firebase, Vercel or external database.

> **Before going live:** the site must contain the pharmacy's real information (address, WhatsApp, hours, garde, products) and the client must approve it. Demo products (marked « Exemple ») must be removed or replaced first. See [INFORMATIONS-A-FOURNIR.md](INFORMATIONS-A-FOURNIR.md).

---

## 0. Requirements and plan limitations

| Need | Why | Hostinger |
| --- | --- | --- |
| PHP **8.3 or newer** with `pdo_mysql`, `mbstring`, `intl`, `gd`, `exif`, `fileinfo`, `zip` | Laravel 13 needs PHP 8.3; `gd` re-encodes uploaded photos; `intl` formats prices | All Web plans (choose the version and extensions in hPanel) |
| MySQL 8 / MariaDB 10.4+ | Database | All Web plans |
| **SSH access** | Runs `composer`, `php artisan migrate`, creates the admin account and the storage link | **Premium Web or higher only.** Not available on Single Web |
| Composer 2 | Installs PHP dependencies | Pre-installed on Premium Web, Business Web and Cloud (`composer2`) |
| Node.js | Builds CSS/JS | **Not needed on the server.** Assets are built on your computer (step 2) |
| Queue worker / Redis | — | Not used: `QUEUE_CONNECTION=sync`, `CACHE_STORE=file` |

**Recommendation: Premium Web or higher.** The rest of this guide assumes SSH. If the client is on Single Web, see [Appendix A](#appendix-a-plan-without-ssh-single-web). It works, but it is manual and harder to maintain.

On a **VPS**, the same steps apply. Point the web server's document root (Nginx `root` / Apache `DocumentRoot`) directly at `…/laravel/public` and skip step 2.4.

---

## 1. Create the MySQL database

1. hPanel → **Websites** → *Manage* (your site) → **Databases** → **Management**.
2. Create a new database. Hostinger prefixes the names: for example database `u123456789_afra`, user `u123456789_afra`.
3. Choose a long random password and keep it in a password manager. It goes into `.env` only, never into an e-mail or a chat.
4. Write down the **database name**, the **user name** and the **password**. The host is `localhost` on Web hosting.

Leave the database empty: the tables are created in step 4.

## 2. Upload the project

### 2.1 Prepare the files on your computer

```bash
npm ci
npm run build              # creates public/build (CSS, JS, fonts); required, the server has no Node.js
php artisan test           # every test must pass before you deploy
```

Make a ZIP of the project **without** these folders and files:

```
.env            node_modules/     vendor/          public/storage
storage/logs/*.log                public/hot       .phpunit.cache/
.claude/  .cursor/  AGENTS.md  CLAUDE.md  boost.json   (development tools only)
```

`public/build` **must** be in the ZIP.

### 2.2 Upload it outside `public_html`

The application must live **next to** `public_html`, not inside it. That way `.env`, the source code and `storage/` cannot be reached from the web.

1. hPanel → **Files** → **File Manager**. Open `domains/your-domain.ma/`. You will see `public_html` there.
2. Upload the ZIP to `domains/your-domain.ma/` and extract it into a folder named **`laravel`**:

```
domains/your-domain.ma/
├── laravel/          ← the project (app, config, public, storage, vendor, .env ...)
└── public_html/      ← will point to laravel/public (step 2.4)
```

### 2.3 Install the PHP dependencies (SSH)

hPanel → **Advanced** → **SSH Access**: enable SSH and copy the command it shows, then connect from a terminal:

```bash
ssh -p 65002 u123456789@<server IP shown in hPanel>
cd ~/domains/your-domain.ma/laravel
php -v                      # must show 8.3 or newer (see "PHP version" below if not)
composer2 install --no-dev --optimize-autoloader
```

`composer install` also publishes the admin panel's files into `public/js/filament`, `public/css/filament` and `public/fonts/filament`.

**PHP version:** hPanel → **Advanced** → **PHP Configuration**. Select **PHP 8.3** (or 8.4). In the *PHP extensions* tab, make sure `intl`, `gd`, `exif`, `fileinfo`, `zip`, `pdo_mysql` and `mbstring` are ticked. If `php -v` over SSH still shows an older version, call the right binary explicitly, for example `/opt/alt/php83/usr/bin/php artisan …`.

### 2.4 Make `public_html` serve `laravel/public`

Over SSH, replace `public_html` with a link to the Laravel `public` folder:

```bash
cd ~/domains/your-domain.ma
mv public_html public_html_old     # keep Hostinger's default page, delete it later
ln -s laravel/public public_html
ls -l                               # public_html -> laravel/public
```

Visitors now reach only `laravel/public` (`index.php`, `build/`, `images/`, `storage/`). Everything else stays private.

> If Hostinger support ever resets `public_html`, run these three commands again.

## 3. Configure `.env`

```bash
cd ~/domains/your-domain.ma/laravel
cp .env.example .env
php artisan key:generate --force
nano .env
```

Fill in at least:

```dotenv
APP_ENV=production
APP_DEBUG=false                 # must stay false: true would show secrets in error pages
APP_URL=https://www.your-domain.ma

DB_DATABASE=u123456789_afra
DB_USERNAME=u123456789_afra
DB_PASSWORD=the-password-from-step-1
```

Then lock the file:

```bash
chmod 600 .env
```

The other values in `.env.example` (sessions in the database, file cache, `sync` queue, public disk) are already correct for shared hosting.

## 4. Run the migrations

```bash
php artisan migrate --force          # creates the tables
php artisan db:seed --force          # the 4 categories, the settings row and the first catalogue (no users)
```

The first catalogue has no prices: products show « Prix sur demande » until the pharmacist enters prices in the admin. Run `php artisan storage:link` (step below) so the product photos are served.

## 5. Create the first administrator

There is no public registration page. Create the account over SSH:

```bash
php artisan pharmacy:create-admin
```

The command asks for the e-mail, the name and the password: at least 12 characters, with letters and numbers. Type the password into the terminal yourself; it is never stored in plain text. Running the same command with an existing e-mail **resets** that account's password, which is how you recover a lost password.

Login page: `https://www.your-domain.ma/admin`

## 6. Storage link and permissions

```bash
php artisan storage:link             # public/storage -> storage/app/public (uploaded photos)
chmod -R 775 storage bootstrap/cache
find storage bootstrap/cache -type f -exec chmod 664 {} \;
```

Then enable the production caches. Run this again after **every** update:

```bash
php artisan optimize                 # config, routes, views, events, Filament and icons
```

If you edit `.env` later, run `php artisan optimize` again; the cached config ignores `.env` until you do.

## 7. Connect the domain

**Domain bought at Hostinger:** it is connected automatically when you add the website.

**Domain bought elsewhere** (for example a `.ma` registrar). Choose one option:

- **Option A, nameservers (simplest):** at the registrar, replace the nameservers with the ones hPanel shows for the site (usually `ns1.dns-parking.com` and `ns2.dns-parking.com`). Hostinger then manages all DNS records.
- **Option B, keep the current DNS:** at the registrar, create
  - an `A` record for `@` → the website IP shown in hPanel (*Websites → Manage → Dashboard*), and
  - a `CNAME` record for `www` → `your-domain.ma`.

  If the pharmacy's e-mail is hosted at the registrar, keep its existing `MX` records.

DNS changes take from a few minutes up to 24–48 hours. Check progress at <https://dnschecker.org>.

Pick **one** main address (for example `https://www.your-domain.ma`), put it in `APP_URL`, and run `php artisan optimize`.

## 8. SSL (HTTPS)

1. hPanel → **Security** → **SSL**. Hostinger installs a free certificate automatically once the domain points to the server. If not, click *Install*.
2. Turn on **Force HTTPS** on the same page.
3. Check that `APP_URL` starts with `https://`. The application then generates only https links and sends the HSTS security header.

## 9. Test the production site

Open a private browser window and check:

- [ ] `https://www.your-domain.ma` and `https://your-domain.ma` both open the site (`/fr`), with a padlock and no certificate warning; `http://` redirects to `https://`.
- [ ] The French and Arabic versions (`/fr`, `/ar`) show correctly, with Arabic right-to-left. The language switch is remembered on the next visit.
- [ ] The address, hours, garde information and map match the real pharmacy.
- [ ] A product's **WhatsApp** button opens WhatsApp **to the pharmacy's number**, with the product name and price pre-filled. Test it on a phone.
- [ ] The prescription button opens WhatsApp. No photo is ever uploaded to the site.
- [ ] Catalogue: category filter, search and sort work.
- [ ] `/admin` shows the login page, the administrator can log in, and `/admin/register` returns « 404 ».
- [ ] In the admin, add a product with a photo. It appears on the site, and the photo loads (`/storage/products/…webp`).
- [ ] No « Exemple » badge and no yellow demo banner anywhere on the site.
- [ ] These addresses must **not** work (expect 403 or 404): `/.env`, `/composer.json`, `/storage/logs/laravel.log`, `/artisan`.
- [ ] `https://www.your-domain.ma/robots.txt` lists the sitemap, and `/sitemap.xml` loads.
- [ ] Error test: an unknown address such as `/fr/xyz` shows the site's 404 page, not a technical error.

Optional: submit `https://www.your-domain.ma/sitemap.xml` to Google Search Console.

---

## Updating the site later

```bash
# on your computer
npm run build && php artisan test
# upload the changed files (or a new ZIP) into laravel/, keeping .env and storage/app/public
# on the server
cd ~/domains/your-domain.ma/laravel
php artisan down
composer2 install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
php artisan up
```

**Backups:** hPanel → **Files** → **Backups** (daily on most plans). Before a big change, also download a database export (phpMyAdmin → *Export*) and the `storage/app/public` folder, which holds the product photos and the logo.

## Troubleshooting

| Symptom | Fix |
| --- | --- |
| « 500 Server Error » | Read `laravel/storage/logs/laravel-YYYY-MM-DD.log`. Never set `APP_DEBUG=true` on the live site. |
| Unstyled page / « Vite manifest not found » | `public/build` was not uploaded. Run `npm run build` locally and upload the folder. |
| Product photos do not show | Run `php artisan storage:link` again; check that `public/storage` exists. |
| Changes to `.env` are ignored | `php artisan optimize` (the config is cached). |
| « could not find driver » / price formatting errors | Enable `pdo_mysql` / `intl` in *PHP Configuration*. |
| Uploading an image fails | Enable `gd`. Images above 4 MB are refused by design; the hPanel `upload_max_filesize` must be at least 8M. |
| 419 « Page expired » at login | `APP_URL` does not match the address in the browser (http vs https, www vs no www). |

## Appendix A: plan without SSH (Single Web)

Without SSH you cannot run `composer` or `artisan` on the server. Prefer upgrading to Premium Web. If that is not possible:

1. **On your computer:** `composer install --no-dev --optimize-autoloader` and `npm run build`, then include `vendor/` in the ZIP. Upload it as in step 2.2.
2. **Web root:** without SSH you cannot create the `public_html` link. Instead:
   - move the **contents** of `laravel/public/` into `public_html/`;
   - edit `public_html/index.php` and replace every `__DIR__.'/../` with `__DIR__.'/../laravel/`;
   - add `$app->usePublicPath(__DIR__);` right after the line `$app = require_once …bootstrap/app.php';`.
3. **`.env`:** create it in `laravel/` with the File Manager, from `.env.example`. Generate `APP_KEY` on your computer with `php artisan key:generate --show` and paste the value.
4. **Database:** phpMyAdmin → select the empty database → *Import* → `database/sql/pharmacie_afra.sql`. It holds the tables, the 4 categories, the settings row, the FAQ and the health tips; no users and no products (step 6 adds the products).
5. **Administrator:** on your computer run
   `php artisan tinker --execute 'echo bcrypt("YOUR-PASSWORD");'`, then in phpMyAdmin run:
   ```sql
   INSERT INTO users (name, email, password, is_admin, email_verified_at, created_at, updated_at)
   VALUES ('Pharmacien', 'email@example.ma', '<the $2y$… hash>', 1, NOW(), NOW(), NOW());
   ```
6. **Photos and first catalogue:** without SSH, the storage link and the products are created by a one-off cron job.
   - Add to `laravel/.env`: `STORAGE_LINK_PATH=/home/u123456789/domains/your-domain.ma/public_html/storage` (your real home path is shown in the File Manager).
   - hPanel → **Advanced** → **Cron Jobs**: add a job running every minute:
     `cd ~/domains/your-domain.ma/laravel && php artisan storage:link && php artisan db:seed --class=ProductSeeder --force && php artisan optimize`.
   - Once `public_html/storage` appears in the File Manager and the products show on the site, **delete the cron job**. (Running it again would not duplicate products, but there is no reason to keep it.)

Every later update repeats points 1 and 4 by hand. That is why SSH is strongly recommended.

To regenerate `database/sql/pharmacie_afra.sql` after changing migrations: migrate and seed an empty local database, then
`mysqldump --skip-comments --no-tablespaces <database> > database/sql/pharmacie_afra.sql`.

---

## Local development

Requirements: PHP 8.3+ (with `intl`, `gd`, `exif`, `zip`, `pdo_mysql`), Composer, Node 20+, MySQL/MariaDB (for example XAMPP).

```bash
composer install
cp .env.example .env            # then set APP_ENV=local, APP_DEBUG=true, APP_URL=http://127.0.0.1:8000,
                                # SESSION_SECURE_COOKIE=false and your local DB_* values
php artisan key:generate
php artisan migrate --seed       # includes the first catalogue
php artisan storage:link
php artisan pharmacy:create-admin
npm install && npm run dev       # in a second terminal: php artisan serve
php artisan test                 # tests use an in-memory SQLite database
```
