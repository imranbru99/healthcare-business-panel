# Nimbusandco

Healthcare Business Panel at Nimbusandco is how a Lisbon clinic opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Nimbusandco](docs/screenshots/dashboard.svg)

Healthcare Business Panel is the healthcare desk Nimbusandco runs in Lisbon, Portugal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Nimbusandco
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NIMB-0340`
- Three roles: owner, lead, and floor
- Sample rows that name Nimbusandco and are not the rows of another app
- Chat on the public site
- Portugal profile: EUR, IVA 23%, timezone Europe/Lisbon, locale pt_PT, address 440 Avenida da Liberdade
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Nimbusandco uses Healthcare Business Panel to keep the day's work in Lisbon: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NIMB-0340`

This copy is seeded for Portugal (EUR, IVA 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Nimbusandco only.

## Books

### Healthcare Business Panel

Table `b0340_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Location** (`location_name`, string)
- **Handler** (`handler_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Healthcare Business Panel record 1 · Elena Horvat Nimbusandco · Nimbusandco · 1700.00
- Healthcare Business Panel record 2 · Jonas Silva Nimbusandco · Nimbusandco · 1724.00
- Healthcare Business Panel record 3 · Ines Horvat Nimbusandco · Nimbusandco · 1748.00
- Healthcare Business Panel record 4 · Hugo Silva Nimbusandco · Nimbusandco · 1772.00

### Accounts · Healthcare Business Panel

Table `b0340_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Consent** (`consent_on_file`, bool)
- **Phone** (`phone_no`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Healthcare Business Panel party 1 · Greta Horvat Nimbusandco · Nimbusandco · 1711.00
- Healthcare Business Panel party 2 · Luca Silva Nimbusandco · Nimbusandco · 1735.00
- Healthcare Business Panel party 3 · Freya Horvat Nimbusandco · Nimbusandco · 1759.00
- Healthcare Business Panel party 4 · Mateo Silva Nimbusandco · Nimbusandco · 1783.00

### Money · Nimbusandco

Table `b0340_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Healthcare Business Panel cash 1 · Clara Horvat Nimbusandco · Nimbusandco · 1722.00
- Healthcare Business Panel cash 2 · Soren Silva Nimbusandco · Nimbusandco · 1746.00
- Healthcare Business Panel cash 3 · Petra Horvat Nimbusandco · Nimbusandco · 1770.00
- Healthcare Business Panel cash 4 · Nolan Silva Nimbusandco · Nimbusandco · 1794.00

### Crew · Lisbon

Table `b0340_crew`.

- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Healthcare Business Panel crew 1 · Elena Horvat Nimbusandco · Nimbusandco · 1733.00
- Healthcare Business Panel crew 2 · Jonas Silva Nimbusandco · Nimbusandco · 1757.00
- Healthcare Business Panel crew 3 · Ines Horvat Nimbusandco · Nimbusandco · 1781.00
- Healthcare Business Panel crew 4 · Hugo Silva Nimbusandco · Nimbusandco · 1805.00

### Suppliers · Healthcare Business Panel

Table `b0340_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Healthcare Business Panel supply 1 · Greta Horvat Nimbusandco · Nimbusandco · 1744.00
- Healthcare Business Panel supply 2 · Luca Silva Nimbusandco · Nimbusandco · 1768.00
- Healthcare Business Panel supply 3 · Freya Horvat Nimbusandco · Nimbusandco · 1792.00
- Healthcare Business Panel supply 4 · Mateo Silva Nimbusandco · Nimbusandco · 1816.00

### Diary · Nimbusandco

Table `b0340_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Healthcare Business Panel diary 1 · Clara Horvat Nimbusandco · Nimbusandco · 1755.00
- Healthcare Business Panel diary 2 · Soren Silva Nimbusandco · Nimbusandco · 1779.00
- Healthcare Business Panel diary 3 · Petra Horvat Nimbusandco · Nimbusandco · 1803.00
- Healthcare Business Panel diary 4 · Nolan Silva Nimbusandco · Nimbusandco · 1827.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Nimbusandco Owner | admin@example.com | password | Every book, settings, and users |
| Elena Horvat Nimbusandco | manager@healthcare-business-panel.test | password | Money, crew, and suppliers |
| Jonas Silva Nimbusandco | staff@healthcare-business-panel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Healthcare Business Panel**. The first sample already there is “Healthcare Business Panel record 1 · Elena Horvat Nimbusandco · Nimbusandco”.
3. The lead checks **Money · Nimbusandco** and marks what was paid.
4. Crew changes go on **Crew · Lisbon**. Supplier changes go on **Suppliers · Healthcare Business Panel**.
5. The day closes with a line on **Diary · Nimbusandco**.
6. Settings is where the owner changes the logo, the Portugal tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Nimbusandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Nimbusandco uses it for the desk assistant: draft a reply, summarize **Diary · Nimbusandco**, or turn a healthcare note into a customer message in the language of Portugal.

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

Nimbusandco uses it when a EUR document has to print in the script Lisbon actually uses. An invoice prefix `NIMB-0340`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Healthcare Business Panel stay readable in the local script. A post, a knowledge article, or a record title from **Healthcare Business Panel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Nimbusandco in Lisbon
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Portugal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

