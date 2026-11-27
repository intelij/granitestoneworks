# SEO Strategy — Granitestoneworks

## Positioning

Two commercial intents:

1. **Kitchen & interior stonework** — granite kitchen tops / countertops in Zimbabwe.
2. **Memorial stonework** — tombstones, headstones and family memorials, including
   orders coordinated by Zimbabweans living abroad.

Geographic focus: Zimbabwe — Harare first, then Bulawayo, Mutare, Gweru, Masvingo,
Chitungwiza, Marondera, Kwekwe, Kadoma and nationwide service.

## Keyword map

| Page | Primary targets | Secondary |
|---|---|---|
| `/` | granite kitchen tops Zimbabwe, tombstones Zimbabwe | stone fabrication Zimbabwe |
| `/kitchen-countertops` | granite kitchen tops Zimbabwe, granite countertops Zimbabwe, kitchen countertops Harare | granite kitchen tops prices Zimbabwe, granite kitchen islands Zimbabwe, custom granite kitchen tops, waterfall edge countertops Zimbabwe |
| `/tombstones-memorials` | tombstones Zimbabwe, granite tombstones Zimbabwe, tombstones Harare | tombstone designs Zimbabwe, tombstone prices Zimbabwe, custom tombstones Zimbabwe, granite headstones Zimbabwe, memorial stones Zimbabwe, grave stones Zimbabwe, tombstone makers Zimbabwe |
| `/stone-collection` | granite suppliers Zimbabwe, granite colours Zimbabwe | natural stone Zimbabwe |
| `/portfolio` | granite kitchen designs Zimbabwe, tombstone designs Zimbabwe | — |
| `/request-a-quote` | granite kitchen tops quote, tombstone quotation Zimbabwe | order tombstone from UK / South Africa (diaspora) |
| Blog | informational queries — see content plan below | long-tail |

Diaspora intent is addressed in body copy, FAQ and the dedicated "Living abroad"
sections rather than thin location pages: *tombstones Zimbabwe from UK/South Africa,
granite kitchen tops Zimbabwe diaspora, order tombstone Zimbabwe from overseas.*

## On-page rules

- One `h1` per page; semantic sections; breadcrumbs via `BreadcrumbList` JSON-LD.
- Unique title (≤ ~60 chars) + meta description (≤ ~155 chars) per route — see each
  controller's `seo` prop.
- Canonical URLs, OG/Twitter cards, `/images/og-default.webp` fallback.
- Descriptive `alt` text on all images; lazy loading below the fold; WebP with
  800w/1600w variants.
- No invented LocalBusiness fields — address/phone/hours appear in schema only when
  configured via env.

## Structured data

Implemented in `App\Support\StructuredData`:

- `LocalBusiness` — homepage (name, url, areaServed, image + address/phone/hours/email only when configured)
- `Service` — kitchen countertops & tombstones pages
- `BreadcrumbList` — all interior pages
- `FAQPage` — homepage
- `Article` — blog posts

## Technical

- `GET /sitemap.xml` — static pages + published portfolio projects & posts
- `GET /robots.txt` — allows all public paths, disallows `/admin`, `/settings`,
  `/login`, `/dashboard`, auth flows; references the sitemap
- Clean slugs via `HasUniqueSlug`; route-model binding by slug
- Security headers middleware; HTTPS + HSTS in production

## Content plan (blog)

Initial seeded guides cover: granite kitchen top costs, choosing granite, granite vs
other materials, popular designs in Zimbabwe, choosing a tombstone design, information
needed for a tombstone, tombstone materials, ordering from overseas, custom tombstone
timelines, granite care, single vs double tombstones, modern vs traditional memorials,
questions to ask before ordering.

Publishing cadence suggestion: 2 posts/month, each 800–1,500 words, genuinely useful,
internally linking to relevant service pages and the quote form.

## Measurement

Analytics loads only when `GA_MEASUREMENT_ID` / `META_PIXEL_ID` are set. Tracked
events (via `useAnalytics`): `quote_form_start`, `quote_submit`, `whatsapp_click`,
`phone_click`, `email_click`, `portfolio_view`, `contact_click`. Register the domain
in Google Search Console after launch and submit `/sitemap.xml`.

## Before launch checklist

- [ ] `SITE_*` env vars populated (WhatsApp, phone, email, address, hours)
- [ ] `QUOTE_NOTIFY_EMAIL` set; real mailer configured
- [ ] `GA_MEASUREMENT_ID` (and Meta Pixel if used)
- [ ] `APP_URL` to production domain → canonicals + sitemap use it
- [ ] Google Business Profile created and linked (`SITE_GOOGLE_BUSINESS_URL`)
- [ ] Replace stock imagery with real project photos where available
- [ ] Real testimonials published via admin
