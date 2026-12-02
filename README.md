# Amberworks

Amberworks's Retail Backup Manager is the retail record: a customer, a job, a price, and the person who did the work.

![Dashboard of Amberworks](docs/screenshots/dashboard.svg)

Retail Backup Manager is the retail desk Amberworks runs in Madrid, Spain. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Amberworks
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `AMBE-0063`
- Three roles: owner, lead, and floor
- Sample rows that name Amberworks and are not the rows of another app
- Chat on the public site
- Spain profile: EUR, IVA 21%, timezone Europe/Madrid, locale es_ES, address 163 Calle Alcala
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Amberworks uses Retail Backup Manager to keep the day's work in Madrid: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `AMBE-0063`

This copy is seeded for Spain (EUR, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Amberworks only.

## Books

### Retail Backup Manager

Table `b0063_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Floor note** (`floor_note`, text)
- **Priority** (`priority_band`, select)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Retail Backup Manager record 1 · Elena Keller Amberworks · Amberworks · 1237.00
- Retail Backup Manager record 2 · Jonas Lind Amberworks · Amberworks · 1261.00
- Retail Backup Manager record 3 · Ines Keller Amberworks · Amberworks · 1285.00
- Retail Backup Manager record 4 · Hugo Lind Amberworks · Amberworks · 1309.00

### Accounts · Retail Backup Manager

Table `b0063_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Last visit** (`last_visit_on`, date)
- **Credit ok** (`credit_ok`, bool)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Retail Backup Manager party 1 · Greta Keller Amberworks · Amberworks · 1248.00
- Retail Backup Manager party 2 · Luca Lind Amberworks · Amberworks · 1272.00
- Retail Backup Manager party 3 · Freya Keller Amberworks · Amberworks · 1296.00
- Retail Backup Manager party 4 · Mateo Lind Amberworks · Amberworks · 1320.00

### Money · Amberworks

Table `b0063_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Retail Backup Manager cash 1 · Clara Keller Amberworks · Amberworks · 1259.00
- Retail Backup Manager cash 2 · Soren Lind Amberworks · Amberworks · 1283.00
- Retail Backup Manager cash 3 · Petra Keller Amberworks · Amberworks · 1307.00
- Retail Backup Manager cash 4 · Nolan Lind Amberworks · Amberworks · 1331.00

### Crew · Madrid

Table `b0063_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Retail Backup Manager crew 1 · Elena Keller Amberworks · Amberworks · 1270.00
- Retail Backup Manager crew 2 · Jonas Lind Amberworks · Amberworks · 1294.00
- Retail Backup Manager crew 3 · Ines Keller Amberworks · Amberworks · 1318.00
- Retail Backup Manager crew 4 · Hugo Lind Amberworks · Amberworks · 1342.00

### Suppliers · Retail Backup Manager

Table `b0063_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Retail Backup Manager supply 1 · Greta Keller Amberworks · Amberworks · 1281.00
- Retail Backup Manager supply 2 · Luca Lind Amberworks · Amberworks · 1305.00
- Retail Backup Manager supply 3 · Freya Keller Amberworks · Amberworks · 1329.00
- Retail Backup Manager supply 4 · Mateo Lind Amberworks · Amberworks · 1353.00

### Diary · Amberworks

Table `b0063_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Retail Backup Manager diary 1 · Clara Keller Amberworks · Amberworks · 1292.00
- Retail Backup Manager diary 2 · Soren Lind Amberworks · Amberworks · 1316.00
- Retail Backup Manager diary 3 · Petra Keller Amberworks · Amberworks · 1340.00
- Retail Backup Manager diary 4 · Nolan Lind Amberworks · Amberworks · 1364.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Amberworks Owner | admin@example.com | password | Every book, settings, and users |
| Elena Keller Amberworks | manager@retail-backup-manager.test | password | Money, crew, and suppliers |
| Jonas Lind Amberworks | staff@retail-backup-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Backup Manager**. The first sample already there is “Retail Backup Manager record 1 · Elena Keller Amberworks · Amberworks”.
3. The lead checks **Money · Amberworks** and marks what was paid.
4. Crew changes go on **Crew · Madrid**. Supplier changes go on **Suppliers · Retail Backup Manager**.
5. The day closes with a line on **Diary · Amberworks**.
6. Settings is where the owner changes the logo, the Spain tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Amberworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Amberworks uses it for the desk assistant: draft a reply, summarize **Diary · Amberworks**, or turn a retail note into a customer message in the language of Spain.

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

Amberworks uses it when a EUR document has to print in the script Madrid actually uses. An invoice prefix `AMBE-0063`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Backup Manager stay readable in the local script. A post, a knowledge article, or a record title from **Retail Backup Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Amberworks in Madrid
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Spain and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

