# Pharmacie Afra : website

Bilingual (French / Arabic, RTL) website for Pharmacie Afra in Nador, with a product catalogue, WhatsApp enquiries and an administration panel for the pharmacist. It runs entirely on Hostinger: PHP + MySQL, no external backend service.

- **No online payment and no checkout.** Every product has a WhatsApp button with a pre-filled message (product, price, link).
- **No stock information** is shown. Prices are labelled as indicative. A product without a price shows « Prix sur demande », and its WhatsApp message asks for the price.
- **Prescriptions are never uploaded to the site.** The visitor sends the photo directly in WhatsApp, and a disclaimer explains this.

## Documentation

| Document | For |
| --- | --- |
| [docs/DEPLOYMENT-HOSTINGER.md](docs/DEPLOYMENT-HOSTINGER.md) | Developer: database, upload, `.env`, migrations, first admin, permissions, domain, SSL, production checklist, updates, local setup |
| [docs/GUIDE-ADMINISTRATEUR.md](docs/GUIDE-ADMINISTRATEUR.md) | Pharmacist (French): products, prices, photos, categories, settings, demo data |
| [docs/INFORMATIONS-A-FOURNIR.md](docs/INFORMATIONS-A-FOURNIR.md) | Client (French): information still required before going live |

## Stack

- Laravel 13 (PHP 8.3+), Eloquent, Blade, MySQL / MariaDB
- Filament 5 administration at `/admin` (login only, no public registration)
- Tailwind CSS 4 and Alpine.js, built with Vite; self-hosted fonts (Outfit, Cairo, Caveat)
- Uploaded images stored on the local `public` disk and re-encoded to WebP with GD

## Features

- **Public site** (`/fr`, `/ar`; `/` redirects to the last language used, French by default; the choice is kept in a cookie for one year):
  - announcement bar, header with a products menu, search, language switch and WhatsApp button, mobile menu
  - hero section, the 4 categories, featured products, services, prescription section, preparations, health tips, FAQ (with FAQPage JSON-LD), about
  - hours, garde information, address and map, footer
- **Catalogue** `/{locale}/produits`: category filter, search in both languages, sort by recency, price or name; 24 products per page.
- **Product page** `/{locale}/produits/{slug}`: price, WhatsApp enquiry, related products. Administrators can preview unpublished products.
- **Health tips** `/{locale}/conseils-sante` and `/{locale}/conseils-sante/{slug}`: bilingual articles written as plain text (blank line = paragraph, `- ` = bullet list; no HTML is accepted), a medical disclaimer with the emergency numbers, a prefilled WhatsApp question, Article JSON-LD. Administrators can preview hidden tips (`noindex`).
- **Preparations** `/{locale}/preparations/{slug}`: one page per preparation made by the pharmacy (optional photo, text, prefilled WhatsApp question). The homepage lists the visible ones.
- **SEO:** per-language titles and descriptions, canonical and `hreflang` links, Open Graph, JSON-LD (Pharmacy, Product, Article, FAQPage), `/sitemap.xml`, and `/robots.txt`, which blocks crawlers outside production.
- **Admin:**
  - dashboard: statistics, a « before going live » checklist, products per category
  - products: CRUD in both languages, photo, publish and featured toggles, bulk actions, delete all demo products
  - categories: the 4 core categories are protected from deletion
  - preparations, health tips and FAQ: bilingual CRUD, visibility and homepage-featured toggles, drag-and-drop ordering
  - pharmacy settings: WhatsApp, phone, address, hours, garde, map, logo, social links, announcement, homepage photo
- **Security:**
  - authentication with `is_admin`, which cannot be mass-assigned, plus policies on every resource
  - CSRF protection, server-side validation, hashed passwords
  - uploads limited to JPEG/PNG/WebP up to 4 MB, checked from the file content and re-encoded, metadata stripped
  - security headers (nosniff, frame options, referrer policy, HSTS over HTTPS); hidden files blocked in `.htaccess`; `APP_DEBUG=false` in production

## Local development

See *Local development* in the deployment guide. In short:

```bash
composer install && cp .env.example .env && php artisan key:generate
# set APP_ENV=local, APP_DEBUG=true, APP_URL, SESSION_SECURE_COOKIE=false and DB_* in .env
php artisan migrate --seed                      # includes the pharmacy's first catalogue (ProductSeeder)
php artisan storage:link
php artisan pharmacy:create-admin
npm install && npm run dev                      # plus: php artisan serve
```

## Tests and checks

```bash
php artisan test                 # PHPUnit, in-memory SQLite
vendor/bin/pint                  # code style
npm run build                    # production assets (public/build)
composer audit
```

## Catalogue data

`ProductSeeder` (run by `db:seed`) creates the pharmacy's catalogue: 28 products, in the 4 categories, without prices (« Prix sur demande »). Their photos were sent by the pharmacy, are kept in `database/seeders/images/products` and copied to the `public` disk. Re-running it never overwrites a product that already exists. Prescription medicines and infant formula are deliberately not listed.

The former demonstration products (`is_demo = true`, « Exemple » badge) are no longer seeded. The admin's « Supprimer les produits de démonstration » button still removes any that remain on an older database.

## Project layout (main parts)

```
app/Filament/                Admin: resources (products, categories), settings page, dashboard widgets
app/Http/Controllers/        Home, catalogue, SEO (sitemap/robots), language redirect
app/Http/Middleware/         SetLocale (fr/ar + cookie), AddSecurityHeaders
app/Models/                  Category, Product, PharmacySetting (single row, cached), User
app/Support/                 WhatsApp links, ImageOptimizer (WebP), PublicImage, LocalizedUrl
config/pharmacy.php          Locales, core categories, upload limits, page size
lang/fr, lang/ar             All interface text (site.php), French validation messages
resources/views/             Blade layout, components (components/site) and pages
database/sql/                SQL import for hosting without SSH
design-reference/            The mockup chosen by the client
```

## Credits

- Icons: [Lucide](https://lucide.dev) (ISC) and [Simple Icons](https://simpleicons.org) (CC0) for brand logos; see `resources/svg/README.txt`.
- Fonts: Outfit, Cairo and Caveat (SIL Open Font License), self-hosted via Bunny Fonts at build time.
- The logo and the photos of the pharmacy (counter, shopfront, also used for the hero background and the social share image) were supplied by the pharmacy. The product photos are cropped from pictures of the pharmacy's shelves sent by the pharmacy. No stock photos are used.
