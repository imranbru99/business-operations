# Goldenpoint

Goldenpoint keeps Business Operations on one screen so a local business team in Karachi can see jobs, stock, and cash together.

![Dashboard of Goldenpoint](docs/screenshots/dashboard.svg)

Business Operations is the local business desk Goldenpoint runs in Karachi, Pakistan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PKR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Goldenpoint
- Admin at `/admin` with a dashboard that counts every book in PKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `GOLD-0923`
- Three roles: owner, lead, and floor
- Sample rows that name Goldenpoint and are not the rows of another app
- Chat on the public site
- Pakistan profile: PKR, GST 18%, timezone Asia/Karachi, locale en_PK, address 1023 Shahrah-e-Faisal
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Goldenpoint uses Business Operations to keep the day's work in Karachi: the main record, the people who pay, the money in PKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `GOLD-0923`

This copy is seeded for Pakistan (PKR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Goldenpoint only.

## Books

### Business Operations

Table `b0923_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Location** (`location_name`, string)
- **Source** (`source_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Business Operations record 1 · Amina Chowdhury Goldenpoint · Goldenpoint · 3177.00
- Business Operations record 2 · Yusuf Ahmed Goldenpoint · Goldenpoint · 3201.00
- Business Operations record 3 · Noor Chowdhury Goldenpoint · Goldenpoint · 3225.00
- Business Operations record 4 · Farid Ahmed Goldenpoint · Goldenpoint · 3249.00

### Accounts · Business Operations

Table `b0923_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Account note** (`account_note`, text)
- **Window end** (`window_end`, datetime)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Business Operations party 1 · Hana Chowdhury Goldenpoint · Goldenpoint · 3188.00
- Business Operations party 2 · Imran Ahmed Goldenpoint · Goldenpoint · 3212.00
- Business Operations party 3 · Sadia Chowdhury Goldenpoint · Goldenpoint · 3236.00
- Business Operations party 4 · Rahim Ahmed Goldenpoint · Goldenpoint · 3260.00

### Money · Goldenpoint

Table `b0923_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Business Operations cash 1 · Lamia Chowdhury Goldenpoint · Goldenpoint · 3199.00
- Business Operations cash 2 · Kabir Ahmed Goldenpoint · Goldenpoint · 3223.00
- Business Operations cash 3 · Nusrat Chowdhury Goldenpoint · Goldenpoint · 3247.00
- Business Operations cash 4 · Tariq Ahmed Goldenpoint · Goldenpoint · 3271.00

### Crew · Karachi

Table `b0923_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Business Operations crew 1 · Amina Chowdhury Goldenpoint · Goldenpoint · 3210.00
- Business Operations crew 2 · Yusuf Ahmed Goldenpoint · Goldenpoint · 3234.00
- Business Operations crew 3 · Noor Chowdhury Goldenpoint · Goldenpoint · 3258.00
- Business Operations crew 4 · Farid Ahmed Goldenpoint · Goldenpoint · 3282.00

### Suppliers · Business Operations

Table `b0923_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Business Operations supply 1 · Hana Chowdhury Goldenpoint · Goldenpoint · 3221.00
- Business Operations supply 2 · Imran Ahmed Goldenpoint · Goldenpoint · 3245.00
- Business Operations supply 3 · Sadia Chowdhury Goldenpoint · Goldenpoint · 3269.00
- Business Operations supply 4 · Rahim Ahmed Goldenpoint · Goldenpoint · 3293.00

### Diary · Goldenpoint

Table `b0923_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)

Sample rows already loaded:

- Business Operations diary 1 · Lamia Chowdhury Goldenpoint · Goldenpoint · 3232.00
- Business Operations diary 2 · Kabir Ahmed Goldenpoint · Goldenpoint · 3256.00
- Business Operations diary 3 · Nusrat Chowdhury Goldenpoint · Goldenpoint · 3280.00
- Business Operations diary 4 · Tariq Ahmed Goldenpoint · Goldenpoint · 3304.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Goldenpoint Owner | admin@example.com | password | Every book, settings, and users |
| Amina Chowdhury Goldenpoint | manager@business-operations.test | password | Money, crew, and suppliers |
| Yusuf Ahmed Goldenpoint | staff@business-operations.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Operations**. The first sample already there is “Business Operations record 1 · Amina Chowdhury Goldenpoint · Goldenpoint”.
3. The lead checks **Money · Goldenpoint** and marks what was paid.
4. Crew changes go on **Crew · Karachi**. Supplier changes go on **Suppliers · Business Operations**.
5. The day closes with a line on **Diary · Goldenpoint**.
6. Settings is where the owner changes the logo, the Pakistan tax, or the PKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Goldenpoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Goldenpoint uses it for the desk assistant: draft a reply, summarize **Diary · Goldenpoint**, or turn a local business note into a customer message in the language of Pakistan.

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

Goldenpoint uses it when a PKR document has to print in the script Karachi actually uses. An invoice prefix `GOLD-0923`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Operations stay readable in the local script. A post, a knowledge article, or a record title from **Business Operations** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Goldenpoint in Karachi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in PKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Pakistan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

