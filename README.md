# Juniperline

Riyadh is where Juniperline put User Roles Transport. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Juniperline](docs/screenshots/dashboard.svg)

User Roles Transport is the transport desk Juniperline runs in Riyadh, Saudi Arabia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Juniperline
- Admin at `/admin` with a dashboard that counts every book in SAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `JUNI-0486`
- Three roles: owner, lead, and floor
- Sample rows that name Juniperline and are not the rows of another app
- Chat on the public site
- Saudi Arabia profile: SAR, VAT 15%, timezone Asia/Riyadh, locale ar_SA, address 586 King Fahd Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Juniperline uses User Roles Transport to keep the day's work in Riyadh: the main record, the people who pay, the money in SAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `JUNI-0486`

This copy is seeded for Saudi Arabia (SAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Juniperline only.

## Books

### User Roles Transport

Table `b0486_record`.

- **Unit** (`unit_code`, string)
- **Plate** (`plate_no`, string)
- **Delivered** (`delivered`, bool)
- **Opened** (`opened_on`, date)
- **Window start** (`window_start`, datetime)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- User Roles Transport record 1 · Omar Qureshi Juniperline · Juniperline · 4474.00
- User Roles Transport record 2 · Layla Haddad Juniperline · Juniperline · 4498.00
- User Roles Transport record 3 · Hassan Qureshi Juniperline · Juniperline · 4522.00
- User Roles Transport record 4 · Yara Haddad Juniperline · Juniperline · 4546.00

### Accounts · User Roles Transport

Table `b0486_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Due** (`due_on`, date)
- **Window end** (`window_end`, datetime)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- User Roles Transport party 1 · Karim Qureshi Juniperline · Juniperline · 4485.00
- User Roles Transport party 2 · Hiba Haddad Juniperline · Juniperline · 4509.00
- User Roles Transport party 3 · Samir Qureshi Juniperline · Juniperline · 4533.00
- User Roles Transport party 4 · Dina Haddad Juniperline · Juniperline · 4557.00

### Money · Juniperline

Table `b0486_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- User Roles Transport cash 1 · Rashid Qureshi Juniperline · Juniperline · 4496.00
- User Roles Transport cash 2 · Salma Haddad Juniperline · Juniperline · 4520.00
- User Roles Transport cash 3 · Farid Qureshi Juniperline · Juniperline · 4544.00
- User Roles Transport cash 4 · Amira Haddad Juniperline · Juniperline · 4568.00

### Crew · Riyadh

Table `b0486_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- User Roles Transport crew 1 · Omar Qureshi Juniperline · Juniperline · 4507.00
- User Roles Transport crew 2 · Layla Haddad Juniperline · Juniperline · 4531.00
- User Roles Transport crew 3 · Hassan Qureshi Juniperline · Juniperline · 4555.00
- User Roles Transport crew 4 · Yara Haddad Juniperline · Juniperline · 4579.00

### Suppliers · User Roles Transport

Table `b0486_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- User Roles Transport supply 1 · Karim Qureshi Juniperline · Juniperline · 4518.00
- User Roles Transport supply 2 · Hiba Haddad Juniperline · Juniperline · 4542.00
- User Roles Transport supply 3 · Samir Qureshi Juniperline · Juniperline · 4566.00
- User Roles Transport supply 4 · Dina Haddad Juniperline · Juniperline · 4590.00

### Diary · Juniperline

Table `b0486_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- User Roles Transport diary 1 · Rashid Qureshi Juniperline · Juniperline · 4529.00
- User Roles Transport diary 2 · Salma Haddad Juniperline · Juniperline · 4553.00
- User Roles Transport diary 3 · Farid Qureshi Juniperline · Juniperline · 4577.00
- User Roles Transport diary 4 · Amira Haddad Juniperline · Juniperline · 4601.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Juniperline Owner | admin@example.com | password | Every book, settings, and users |
| Omar Qureshi Juniperline | manager@user-roles-transport.test | password | Money, crew, and suppliers |
| Layla Haddad Juniperline | staff@user-roles-transport.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **User Roles Transport**. The first sample already there is “User Roles Transport record 1 · Omar Qureshi Juniperline · Juniperline”.
3. The lead checks **Money · Juniperline** and marks what was paid.
4. Crew changes go on **Crew · Riyadh**. Supplier changes go on **Suppliers · User Roles Transport**.
5. The day closes with a line on **Diary · Juniperline**.
6. Settings is where the owner changes the logo, the Saudi Arabia tax, or the SAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Juniperline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Juniperline uses it for the desk assistant: draft a reply, summarize **Diary · Juniperline**, or turn a transport note into a customer message in the language of Saudi Arabia.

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

Juniperline uses it when a SAR document has to print in the script Riyadh actually uses. An invoice prefix `JUNI-0486`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for User Roles Transport stay readable in the local script. A post, a knowledge article, or a record title from **User Roles Transport** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Juniperline in Riyadh
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in SAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Saudi Arabia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

