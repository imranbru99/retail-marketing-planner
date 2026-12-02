# Marrowlane

Marrowlane's Retail Marketing Planner is the retail record: a customer, a job, a price, and the person who did the work.

![Dashboard of Marrowlane](docs/screenshots/dashboard.svg)

Retail Marketing Planner is the retail desk Marrowlane runs in Singapore, Singapore. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SGD. Tax is seeded as GST at 9%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Marrowlane
- Admin at `/admin` with a dashboard that counts every book in SGD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `MARR-0039`
- Three roles: owner, lead, and floor
- Sample rows that name Marrowlane and are not the rows of another app
- Chat on the public site
- Singapore profile: SGD, GST 9%, timezone Asia/Singapore, locale en_SG, address 139 Orchard Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Marrowlane uses Retail Marketing Planner to keep the day's work in Singapore: the main record, the people who pay, the money in SGD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `MARR-0039`

This copy is seeded for Singapore (SGD, GST 9%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Marrowlane only.

## Books

### Retail Marketing Planner

Table `b0039_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Sold on** (`sold_on`, date)
- **Priority** (`priority_band`, select)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Retail Marketing Planner record 1 · Hana Wong · Marrowlane · 781.00
- Retail Marketing Planner record 2 · Kenji Chen · Marrowlane · 805.00
- Retail Marketing Planner record 3 · Mei Wong · Marrowlane · 829.00
- Retail Marketing Planner record 4 · Sora Chen · Marrowlane · 853.00

### Accounts · Retail Marketing Planner

Table `b0039_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Reference** (`reference_code`, string)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Retail Marketing Planner party 1 · Minh Wong · Marrowlane · 792.00
- Retail Marketing Planner party 2 · Aya Chen · Marrowlane · 816.00
- Retail Marketing Planner party 3 · Wei Wong · Marrowlane · 840.00
- Retail Marketing Planner party 4 · Haruto Chen · Marrowlane · 864.00

### Money · Marrowlane

Table `b0039_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Retail Marketing Planner cash 1 · Linh Wong · Marrowlane · 803.00
- Retail Marketing Planner cash 2 · Jiwoo Chen · Marrowlane · 827.00
- Retail Marketing Planner cash 3 · An Wong · Marrowlane · 851.00
- Retail Marketing Planner cash 4 · Riku Chen · Marrowlane · 875.00

### Crew · Singapore

Table `b0039_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Skill** (`skill_name`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Retail Marketing Planner crew 1 · Hana Wong Marrowlane · Marrowlane · 814.00
- Retail Marketing Planner crew 2 · Kenji Chen Marrowlane · Marrowlane · 838.00
- Retail Marketing Planner crew 3 · Mei Wong Marrowlane · Marrowlane · 862.00
- Retail Marketing Planner crew 4 · Sora Chen Marrowlane · Marrowlane · 886.00

### Suppliers · Retail Marketing Planner

Table `b0039_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Retail Marketing Planner supply 1 · Minh Wong Marrowlane · Marrowlane · 825.00
- Retail Marketing Planner supply 2 · Aya Chen Marrowlane · Marrowlane · 849.00
- Retail Marketing Planner supply 3 · Wei Wong Marrowlane · Marrowlane · 873.00
- Retail Marketing Planner supply 4 · Haruto Chen Marrowlane · Marrowlane · 897.00

### Diary · Marrowlane

Table `b0039_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Retail Marketing Planner diary 1 · Linh Wong Marrowlane · Marrowlane · 836.00
- Retail Marketing Planner diary 2 · Jiwoo Chen Marrowlane · Marrowlane · 860.00
- Retail Marketing Planner diary 3 · An Wong Marrowlane · Marrowlane · 884.00
- Retail Marketing Planner diary 4 · Riku Chen Marrowlane · Marrowlane · 908.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Marrowlane Owner | admin@example.com | password | Every book, settings, and users |
| Hana Wong Marrowlane | manager@retail-marketing-planner.test | password | Money, crew, and suppliers |
| Kenji Chen Marrowlane | staff@retail-marketing-planner.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Marketing Planner**. The first sample already there is “Retail Marketing Planner record 1 · Hana Wong · Marrowlane”.
3. The lead checks **Money · Marrowlane** and marks what was paid.
4. Crew changes go on **Crew · Singapore**. Supplier changes go on **Suppliers · Retail Marketing Planner**.
5. The day closes with a line on **Diary · Marrowlane**.
6. Settings is where the owner changes the logo, the Singapore tax, or the SGD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Marrowlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Marrowlane uses it for the desk assistant: draft a reply, summarize **Diary · Marrowlane**, or turn a retail note into a customer message in the language of Singapore.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Marrowlane uses it when a SGD document has to print in the script Singapore actually uses. An invoice prefix `MARR-0039`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Marketing Planner stay readable in the local script. A post, a knowledge article, or a record title from **Retail Marketing Planner** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Marrowlane in Singapore
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in SGD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Singapore and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

