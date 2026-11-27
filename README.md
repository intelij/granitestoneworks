# Granitestoneworks

Premium marketing website and lead-generation platform for **Granitestoneworks** — a
Zimbabwean stone fabrication and installation business specialising in granite kitchen
tops, countertops, tombstones and memorials, serving customers in Zimbabwe and the
Zimbabwean diaspora.

## Stack

- PHP 8.3 · Laravel 13 · Inertia.js v3 · Vue 3 · Tailwind CSS 4
- Laravel Fortify (auth) · Laravel Wayfinder (typed routes) · Pest (tests)
- SQLite for local development (any supported DB in production)
- Stock imagery under `public/images/` — see `docs/IMAGE-SOURCES.md`

## Pages

| Route | Page |
|---|---|
| `/` | Home |
| `/about` | About |
| `/services` | Services overview |
| `/kitchen-countertops` | Kitchen tops SEO landing page |
| `/tombstones-memorials` | Memorial SEO landing page |
| `/portfolio`, `/portfolio/{slug}` | Portfolio index + detail |
| `/stone-collection` | Stone showcase |
| `/blog`, `/blog/{slug}` | Guides & resources |
| `/contact` | Contact |
| `/request-a-quote` | Quote request form |
| `/privacy-policy`, `/terms-and-conditions` | Legal |
| `/sitemap.xml`, `/robots.txt` | Generated SEO files |
| `/admin/*` | CMS (authenticated) |

## Local setup

```bash
composer setup          # installs deps, copies .env, key:generate, migrate, npm build
php artisan migrate:fresh --seed   # optional: seed demo content
composer dev            # serves app + vite dev + queue + logs
php artisan user:create --name="Admin" --email="you@example.com" --password="…"
```

Public registration is disabled — admin accounts are created via `user:create`.

## Configuration (`.env`)

All public business data is environment-driven; nothing is fabricated in code.

| Variable | Purpose |
|---|---|
| `SITE_WHATSAPP_NUMBER` | WhatsApp number (digits incl. country code) — enables the floating chat + CTAs |
| `SITE_PHONE` / `SITE_EMAIL` | Contact details shown on contact page & LocalBusiness schema |
| `SITE_ADDRESS_STREET` / `SITE_ADDRESS_CITY` | Postal address (schema + footer) |
| `SITE_BUSINESS_HOURS` | Opening hours for schema |
| `SITE_GOOGLE_BUSINESS_URL` | Google Business Profile link |
| `SITE_FACEBOOK_URL` / `SITE_INSTAGRAM_URL` | Social links |
| `QUOTE_NOTIFY_EMAIL` | Email that receives new quote request notifications |
| `GA_MEASUREMENT_ID` | Google Analytics 4 — loaded only when set |
| `META_PIXEL_ID` | Meta Pixel — loaded only when set |
| `MAIL_MAILER` + `MAIL_*` | Mail transport for notifications (set a real mailer in production) |

## Quote requests

- Validated server-side (`StoreQuoteRequest`) with honeypot + route throttling
- Up to 5 attachments (jpg/png/webp/heic/pdf, 10 MB each) stored on the private
  `local` disk under `quote-attachments/` — only streamable to authenticated admins
- Email notification via `QuoteRequestReceived` when `QUOTE_NOTIFY_EMAIL` is set
- Managed in the admin inbox with status workflow (new → contacted → in-progress → completed/closed)

## Admin CMS

Authenticated `/admin` area (sidebar): quote inbox, portfolio projects, stone
collection, blog posts and testimonials — full CRUD with image uploads.

## SEO

Per-page title/description/canonical/OG/Twitter via the `Seo` component; JSON-LD
(LocalBusiness, Service, FAQ, BreadcrumbList, Article) from `App\Support\StructuredData`;
dynamic sitemap + robots. See `docs/SEO.md` for the keyword/content strategy.

## Tests & checks

```bash
php artisan test            # Pest feature/unit suite
npm run types:check         # vue-tsc
composer types:check        # phpstan
npm run check               # lint + formatting (vite-plus)
vendor/bin/pint             # PHP formatting
```

CI runs `composer ci:check` (lint, vue-tsc, tests) via `.github/workflows/tests.yml`.

## Production deployment

Standard Laravel deployment (e.g. Laravel Cloud, Forge or any PHP host):

1. Point a server/vhost at `public/` with HTTPS.
2. `composer install --no-dev --optimize-autoloader`
3. `npm ci && npm run build` (or `npm run build:ssr` if SSR is enabled)
4. Set production env vars — `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, DB,
   real mailer, `QUEUE_CONNECTION`, `SITE_*`, `QUOTE_NOTIFY_EMAIL`, analytics IDs.
5. `php artisan migrate --force`
6. Run a queue worker for notifications: `php artisan queue:work` (or Horizon).
7. `php artisan storage:link` (admin image uploads are stored on the `public` disk).
8. Schedule `php artisan schedule:run` via cron if scheduled tasks are added.

Image source/licence register: `docs/IMAGE-SOURCES.md`.
Content still required from the business: WhatsApp/phone/email/address, real project
photography, testimonials, legal entity details.
