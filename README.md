# Keeldock

Open Keeldock when the desk in Sao Paulo needs Pet Shop Manager handled beside payroll, vendors, and the week's cash.

![Dashboard of Keeldock](docs/screenshots/dashboard.svg)

Pet Shop Manager is the local business desk Keeldock runs in Sao Paulo, Brazil. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BRL. Tax is seeded as ICMS at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Keeldock
- Admin at `/admin` with a dashboard that counts every book in BRL
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KEEL-0837`
- Three roles: owner, lead, and floor
- Sample rows that name Keeldock and are not the rows of another app
- Chat on the public site
- Brazil profile: BRL, ICMS 18%, timezone America/Sao_Paulo, locale pt_BR, address 937 Avenida Paulista
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Keeldock uses Pet Shop Manager to keep the day's work in Sao Paulo: the main record, the people who pay, the money in BRL, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, ICMS, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KEEL-0837`

This copy is seeded for Brazil (BRL, ICMS 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Keeldock only.

## Books

### Pet Shop Manager

Table `b0837_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Quantity** (`qty_done`, int)
- **Amount** (`money_amount`, decimal)
- **Window start** (`window_start`, datetime)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Pet Shop Manager record 1 · Mateo Almeida Keeldock · Keeldock · 1543.00
- Pet Shop Manager record 2 · Sofia Costa Keeldock · Keeldock · 1567.00
- Pet Shop Manager record 3 · Camila Almeida Keeldock · Keeldock · 1591.00
- Pet Shop Manager record 4 · Andre Costa Keeldock · Keeldock · 1615.00

### Accounts · Pet Shop Manager

Table `b0837_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Quantity** (`quantity_count`, int)
- **Window start** (`window_start`, datetime)
- **Tax** (`tax_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Pet Shop Manager party 1 · Lucia Almeida Keeldock · Keeldock · 1554.00
- Pet Shop Manager party 2 · Diego Costa Keeldock · Keeldock · 1578.00
- Pet Shop Manager party 3 · Valentina Almeida Keeldock · Keeldock · 1602.00
- Pet Shop Manager party 4 · Noah Costa Keeldock · Keeldock · 1626.00

### Money · Keeldock

Table `b0837_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)

Sample rows already loaded:

- Pet Shop Manager cash 1 · Isabella Almeida Keeldock · Keeldock · 1565.00
- Pet Shop Manager cash 2 · Leo Costa Keeldock · Keeldock · 1589.00
- Pet Shop Manager cash 3 · Maya Almeida Keeldock · Keeldock · 1613.00
- Pet Shop Manager cash 4 · Owen Costa Keeldock · Keeldock · 1637.00

### Crew · Sao Paulo

Table `b0837_crew`.

- **Phone** (`phone_no`, string)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Pet Shop Manager crew 1 · Mateo Almeida Keeldock · Keeldock · 1576.00
- Pet Shop Manager crew 2 · Sofia Costa Keeldock · Keeldock · 1600.00
- Pet Shop Manager crew 3 · Camila Almeida Keeldock · Keeldock · 1624.00
- Pet Shop Manager crew 4 · Andre Costa Keeldock · Keeldock · 1648.00

### Suppliers · Pet Shop Manager

Table `b0837_supply`.

- **Ships from** (`warehouse_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Pet Shop Manager supply 1 · Lucia Almeida Keeldock · Keeldock · 1587.00
- Pet Shop Manager supply 2 · Diego Costa Keeldock · Keeldock · 1611.00
- Pet Shop Manager supply 3 · Valentina Almeida Keeldock · Keeldock · 1635.00
- Pet Shop Manager supply 4 · Noah Costa Keeldock · Keeldock · 1659.00

### Diary · Keeldock

Table `b0837_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Pet Shop Manager diary 1 · Isabella Almeida Keeldock · Keeldock · 1598.00
- Pet Shop Manager diary 2 · Leo Costa Keeldock · Keeldock · 1622.00
- Pet Shop Manager diary 3 · Maya Almeida Keeldock · Keeldock · 1646.00
- Pet Shop Manager diary 4 · Owen Costa Keeldock · Keeldock · 1670.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Keeldock Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Almeida Keeldock | manager@pet-shop-manager.test | password | Money, crew, and suppliers |
| Sofia Costa Keeldock | staff@pet-shop-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Pet Shop Manager**. The first sample already there is “Pet Shop Manager record 1 · Mateo Almeida Keeldock · Keeldock”.
3. The lead checks **Money · Keeldock** and marks what was paid.
4. Crew changes go on **Crew · Sao Paulo**. Supplier changes go on **Suppliers · Pet Shop Manager**.
5. The day closes with a line on **Diary · Keeldock**.
6. Settings is where the owner changes the logo, the Brazil tax, or the BRL label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Keeldock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Keeldock uses it for the desk assistant: draft a reply, summarize **Diary · Keeldock**, or turn a local business note into a customer message in the language of Brazil.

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

Keeldock uses it when a BRL document has to print in the script Sao Paulo actually uses. An invoice prefix `KEEL-0837`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Pet Shop Manager stay readable in the local script. A post, a knowledge article, or a record title from **Pet Shop Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Keeldock in Sao Paulo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in BRL
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Brazil and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

