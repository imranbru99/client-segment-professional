# Marrowgate

Marrowgate's Client Segment Professional is the professional services record: a customer, a job, a price, and the person who did the work.

![Dashboard of Marrowgate](docs/screenshots/dashboard.svg)

Client Segment Professional is the professional services desk Marrowgate runs in Jakarta, Indonesia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in IDR. Tax is seeded as PPN at 11%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Marrowgate
- Admin at `/admin` with a dashboard that counts every book in IDR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `MARR-0639`
- Three roles: owner, lead, and floor
- Sample rows that name Marrowgate and are not the rows of another app
- Chat on the public site
- Indonesia profile: IDR, PPN 11%, timezone Asia/Jakarta, locale id_ID, address 739 Jalan Sudirman
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Marrowgate uses Client Segment Professional to keep the day's work in Jakarta: the main record, the people who pay, the money in IDR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, PPN, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `MARR-0639`

This copy is seeded for Indonesia (IDR, PPN 11%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Marrowgate only.

## Books

### Client Segment Professional

Table `b0639_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Due** (`due_on`, date)
- **Billable** (`billable`, bool)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Client Segment Professional record 1 · Hana Wong Marrowgate · Marrowgate · 2581.00
- Client Segment Professional record 2 · Kenji Chen Marrowgate · Marrowgate · 2605.00
- Client Segment Professional record 3 · Mei Wong Marrowgate · Marrowgate · 2629.00
- Client Segment Professional record 4 · Sora Chen Marrowgate · Marrowgate · 2653.00

### Accounts · Client Segment Professional

Table `b0639_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Window start** (`window_start`, datetime)
- **Approved** (`approved_flag`, bool)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Client Segment Professional party 1 · Minh Wong Marrowgate · Marrowgate · 2592.00
- Client Segment Professional party 2 · Aya Chen Marrowgate · Marrowgate · 2616.00
- Client Segment Professional party 3 · Wei Wong Marrowgate · Marrowgate · 2640.00
- Client Segment Professional party 4 · Haruto Chen Marrowgate · Marrowgate · 2664.00

### Money · Marrowgate

Table `b0639_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Client Segment Professional cash 1 · Linh Wong Marrowgate · Marrowgate · 2603.00
- Client Segment Professional cash 2 · Jiwoo Chen Marrowgate · Marrowgate · 2627.00
- Client Segment Professional cash 3 · An Wong Marrowgate · Marrowgate · 2651.00
- Client Segment Professional cash 4 · Riku Chen Marrowgate · Marrowgate · 2675.00

### Crew · Jakarta

Table `b0639_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Client Segment Professional crew 1 · Hana Wong Marrowgate · Marrowgate · 2614.00
- Client Segment Professional crew 2 · Kenji Chen Marrowgate · Marrowgate · 2638.00
- Client Segment Professional crew 3 · Mei Wong Marrowgate · Marrowgate · 2662.00
- Client Segment Professional crew 4 · Sora Chen Marrowgate · Marrowgate · 2686.00

### Suppliers · Client Segment Professional

Table `b0639_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Client Segment Professional supply 1 · Minh Wong Marrowgate · Marrowgate · 2625.00
- Client Segment Professional supply 2 · Aya Chen Marrowgate · Marrowgate · 2649.00
- Client Segment Professional supply 3 · Wei Wong Marrowgate · Marrowgate · 2673.00
- Client Segment Professional supply 4 · Haruto Chen Marrowgate · Marrowgate · 2697.00

### Diary · Marrowgate

Table `b0639_diary`.

- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)

Sample rows already loaded:

- Client Segment Professional diary 1 · Linh Wong Marrowgate · Marrowgate · 2636.00
- Client Segment Professional diary 2 · Jiwoo Chen Marrowgate · Marrowgate · 2660.00
- Client Segment Professional diary 3 · An Wong Marrowgate · Marrowgate · 2684.00
- Client Segment Professional diary 4 · Riku Chen Marrowgate · Marrowgate · 2708.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Marrowgate Owner | admin@example.com | password | Every book, settings, and users |
| Hana Wong Marrowgate | manager@client-segment-professional.test | password | Money, crew, and suppliers |
| Kenji Chen Marrowgate | staff@client-segment-professional.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Client Segment Professional**. The first sample already there is “Client Segment Professional record 1 · Hana Wong Marrowgate · Marrowgate”.
3. The lead checks **Money · Marrowgate** and marks what was paid.
4. Crew changes go on **Crew · Jakarta**. Supplier changes go on **Suppliers · Client Segment Professional**.
5. The day closes with a line on **Diary · Marrowgate**.
6. Settings is where the owner changes the logo, the Indonesia tax, or the IDR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Marrowgate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Marrowgate uses it for the desk assistant: draft a reply, summarize **Diary · Marrowgate**, or turn a professional services note into a customer message in the language of Indonesia.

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

Marrowgate uses it when a IDR document has to print in the script Jakarta actually uses. An invoice prefix `MARR-0639`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Client Segment Professional stay readable in the local script. A post, a knowledge article, or a record title from **Client Segment Professional** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Marrowgate in Jakarta
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in IDR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Indonesia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

