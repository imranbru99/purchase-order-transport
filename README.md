# Oakline

Oakline's Purchase Order Transport is the transport record: a customer, a job, a price, and the person who did the work.

![Dashboard of Oakline](docs/screenshots/dashboard.svg)

Purchase Order Transport is the transport desk Oakline runs in Buenos Aires, Argentina. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ARS. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Oakline
- Admin at `/admin` with a dashboard that counts every book in ARS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `OAKL-0471`
- Three roles: owner, lead, and floor
- Sample rows that name Oakline and are not the rows of another app
- Chat on the public site
- Argentina profile: ARS, IVA 21%, timezone America/Argentina/Buenos_Aires, locale es_AR, address 571 Avenida Corrientes
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Oakline uses Purchase Order Transport to keep the day's work in Buenos Aires: the main record, the people who pay, the money in ARS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `OAKL-0471`

This copy is seeded for Argentina (ARS, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Oakline only.

## Books

### Purchase Order Transport

Table `b0471_record`.

- **Purchase order number** (`po_number`, string)
- **Vendor** (`vendor_name`, string)
- **Lines** (`line_count`, int)
- **Lane** (`lane_name`, string)
- **Due** (`due_on`, date)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Purchase Order Transport record 1 · Mateo Silva Oakline · Oakline · 4189.00
- Purchase Order Transport record 2 · Sofia Pereira Oakline · Oakline · 4213.00
- Purchase Order Transport record 3 · Camila Silva Oakline · Oakline · 4237.00
- Purchase Order Transport record 4 · Andre Pereira Oakline · Oakline · 4261.00

### Accounts · Purchase Order Transport

Table `b0471_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Owner** (`owner_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Purchase Order Transport party 1 · Lucia Silva Oakline · Oakline · 4200.00
- Purchase Order Transport party 2 · Diego Pereira Oakline · Oakline · 4224.00
- Purchase Order Transport party 3 · Valentina Silva Oakline · Oakline · 4248.00
- Purchase Order Transport party 4 · Noah Pereira Oakline · Oakline · 4272.00

### Money · Oakline

Table `b0471_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Purchase Order Transport cash 1 · Isabella Silva Oakline · Oakline · 4211.00
- Purchase Order Transport cash 2 · Leo Pereira Oakline · Oakline · 4235.00
- Purchase Order Transport cash 3 · Maya Silva Oakline · Oakline · 4259.00
- Purchase Order Transport cash 4 · Owen Pereira Oakline · Oakline · 4283.00

### Crew · Buenos Aires

Table `b0471_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Review** (`review_on`, date)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Purchase Order Transport crew 1 · Mateo Silva Oakline · Oakline · 4222.00
- Purchase Order Transport crew 2 · Sofia Pereira Oakline · Oakline · 4246.00
- Purchase Order Transport crew 3 · Camila Silva Oakline · Oakline · 4270.00
- Purchase Order Transport crew 4 · Andre Pereira Oakline · Oakline · 4294.00

### Suppliers · Purchase Order Transport

Table `b0471_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- Purchase Order Transport supply 1 · Lucia Silva Oakline · Oakline · 4233.00
- Purchase Order Transport supply 2 · Diego Pereira Oakline · Oakline · 4257.00
- Purchase Order Transport supply 3 · Valentina Silva Oakline · Oakline · 4281.00
- Purchase Order Transport supply 4 · Noah Pereira Oakline · Oakline · 4305.00

### Diary · Oakline

Table `b0471_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Location** (`location_name`, string)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Purchase Order Transport diary 1 · Isabella Silva Oakline · Oakline · 4244.00
- Purchase Order Transport diary 2 · Leo Pereira Oakline · Oakline · 4268.00
- Purchase Order Transport diary 3 · Maya Silva Oakline · Oakline · 4292.00
- Purchase Order Transport diary 4 · Owen Pereira Oakline · Oakline · 4316.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Oakline Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Silva Oakline | manager@purchase-order-transport.test | password | Money, crew, and suppliers |
| Sofia Pereira Oakline | staff@purchase-order-transport.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Purchase Order Transport**. The first sample already there is “Purchase Order Transport record 1 · Mateo Silva Oakline · Oakline”.
3. The lead checks **Money · Oakline** and marks what was paid.
4. Crew changes go on **Crew · Buenos Aires**. Supplier changes go on **Suppliers · Purchase Order Transport**.
5. The day closes with a line on **Diary · Oakline**.
6. Settings is where the owner changes the logo, the Argentina tax, or the ARS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Oakline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Oakline uses it for the desk assistant: draft a reply, summarize **Diary · Oakline**, or turn a transport note into a customer message in the language of Argentina.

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

Oakline uses it when a ARS document has to print in the script Buenos Aires actually uses. An invoice prefix `OAKL-0471`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Purchase Order Transport stay readable in the local script. A post, a knowledge article, or a record title from **Purchase Order Transport** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Oakline in Buenos Aires
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in ARS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Argentina and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

