# Orchardroom

Orchardroom's Education Marketing is the education record: a customer, a job, a price, and the person who did the work.

![Dashboard of Orchardroom](docs/screenshots/dashboard.svg)

Education Marketing is the education desk Orchardroom runs in Warsaw, Poland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PLN. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Orchardroom
- Admin at `/admin` with a dashboard that counts every book in PLN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ORCH-0391`
- Three roles: owner, lead, and floor
- Sample rows that name Orchardroom and are not the rows of another app
- Chat on the public site
- Poland profile: PLN, VAT 23%, timezone Europe/Warsaw, locale pl_PL, address 491 Nowy Swiat
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Orchardroom uses Education Marketing to keep the day's work in Warsaw: the main record, the people who pay, the money in PLN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ORCH-0391`

This copy is seeded for Poland (PLN, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Orchardroom only.

## Books

### Education Marketing

Table `b0391_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Session date** (`session_on`, date)
- **Reference** (`reference_code`, string)
- **Window end** (`window_end`, datetime)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Education Marketing record 1 · Elena Berg Orchardroom · Orchardroom · 2669.00
- Education Marketing record 2 · Jonas Rossi Orchardroom · Orchardroom · 2693.00
- Education Marketing record 3 · Ines Berg Orchardroom · Orchardroom · 2717.00
- Education Marketing record 4 · Hugo Rossi Orchardroom · Orchardroom · 2741.00

### Accounts · Education Marketing

Table `b0391_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Active** (`active_student`, bool)
- **Source** (`source_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Education Marketing party 1 · Greta Berg Orchardroom · Orchardroom · 2680.00
- Education Marketing party 2 · Luca Rossi Orchardroom · Orchardroom · 2704.00
- Education Marketing party 3 · Freya Berg Orchardroom · Orchardroom · 2728.00
- Education Marketing party 4 · Mateo Rossi Orchardroom · Orchardroom · 2752.00

### Money · Orchardroom

Table `b0391_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Money note** (`money_note`, text)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Education Marketing cash 1 · Clara Berg Orchardroom · Orchardroom · 2691.00
- Education Marketing cash 2 · Soren Rossi Orchardroom · Orchardroom · 2715.00
- Education Marketing cash 3 · Petra Berg Orchardroom · Orchardroom · 2739.00
- Education Marketing cash 4 · Nolan Rossi Orchardroom · Orchardroom · 2763.00

### Crew · Warsaw

Table `b0391_crew`.

- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Education Marketing crew 1 · Elena Berg Orchardroom · Orchardroom · 2702.00
- Education Marketing crew 2 · Jonas Rossi Orchardroom · Orchardroom · 2726.00
- Education Marketing crew 3 · Ines Berg Orchardroom · Orchardroom · 2750.00
- Education Marketing crew 4 · Hugo Rossi Orchardroom · Orchardroom · 2774.00

### Suppliers · Education Marketing

Table `b0391_supply`.

- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Education Marketing supply 1 · Greta Berg Orchardroom · Orchardroom · 2713.00
- Education Marketing supply 2 · Luca Rossi Orchardroom · Orchardroom · 2737.00
- Education Marketing supply 3 · Freya Berg Orchardroom · Orchardroom · 2761.00
- Education Marketing supply 4 · Mateo Rossi Orchardroom · Orchardroom · 2785.00

### Diary · Orchardroom

Table `b0391_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Education Marketing diary 1 · Clara Berg Orchardroom · Orchardroom · 2724.00
- Education Marketing diary 2 · Soren Rossi Orchardroom · Orchardroom · 2748.00
- Education Marketing diary 3 · Petra Berg Orchardroom · Orchardroom · 2772.00
- Education Marketing diary 4 · Nolan Rossi Orchardroom · Orchardroom · 2796.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Orchardroom Owner | admin@example.com | password | Every book, settings, and users |
| Elena Berg Orchardroom | manager@education-marketing.test | password | Money, crew, and suppliers |
| Jonas Rossi Orchardroom | staff@education-marketing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Education Marketing**. The first sample already there is “Education Marketing record 1 · Elena Berg Orchardroom · Orchardroom”.
3. The lead checks **Money · Orchardroom** and marks what was paid.
4. Crew changes go on **Crew · Warsaw**. Supplier changes go on **Suppliers · Education Marketing**.
5. The day closes with a line on **Diary · Orchardroom**.
6. Settings is where the owner changes the logo, the Poland tax, or the PLN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Orchardroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Orchardroom uses it for the desk assistant: draft a reply, summarize **Diary · Orchardroom**, or turn a education note into a customer message in the language of Poland.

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

Orchardroom uses it when a PLN document has to print in the script Warsaw actually uses. An invoice prefix `ORCH-0391`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Education Marketing stay readable in the local script. A post, a knowledge article, or a record title from **Education Marketing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Orchardroom in Warsaw
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in PLN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Poland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

