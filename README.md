# Women's Safety & Emergency Support Platform

A Laravel web app for reporting safety incidents, keeping emergency contacts and finding support services. Designed and built individually by Paromita Paul Katha for CSE470 at BRAC University.

## Demo

[![Watch the demo video](https://img.youtube.com/vi/eRVuUWrhGGo/hqdefault.jpg)](https://www.youtube.com/watch?v=eRVuUWrhGGo)

[Watch the demo on YouTube](https://www.youtube.com/watch?v=eRVuUWrhGGo)

## Features

**For users**
- Registration with email OTP verification
- Incident reports, with an option to submit anonymously
- Personal emergency contacts
- A directory of support services
- A weekly email listing areas with repeated incidents

**For admins**
- Dashboard for reviewing, flagging and updating reports
- Management of the support directory
- AI-assisted triage: each new report gets a category, severity, sentiment and keywords

## Screenshots

| User dashboard | Report an incident |
|---|---|
| ![User dashboard](docs/screenshots/dashboard.png) | ![Incident report form](docs/screenshots/report-incident.png) |

| Support directory | Admin dashboard |
|---|---|
| ![Support directory](docs/screenshots/support-directory.png) | ![Admin dashboard](docs/screenshots/admin-dashboard.png) |

| AI insights | Manage support contacts |
|---|---|
| ![AI classification of incident reports](docs/screenshots/ai-insights.png) | ![Admin support contact list](docs/screenshots/manage-contacts.png) |

## How the AI triage works

1. A new report triggers a queued job, so the user doesn't wait for the analysis.
2. Email addresses and phone numbers are redacted from the description.
3. `gpt-4o-mini` returns the classification as JSON.
4. If the call fails, the report gets safe default values instead.

The code is in `app/Services/AiNlpService.php` and `app/Jobs/AnalyzeIncidentReport.php`.

## Tech stack

Laravel 8, PHP 8.2+, MySQL, Blade, OpenAI API

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Set the database and mail values in `.env`, and add `OPENAI_API_KEY`. Then run:

```bash
php artisan migrate
php artisan serve
php artisan queue:work --queue=ai,default   # in a second terminal
```

To send the weekly alert manually, run `php artisan alerts:weekly`.

## My role

I built this project on my own, including the database design, user and admin pages, email OTP verification, AI triage and weekly safety alerts.

## Limitations and future work

- The AI triage hasn't been evaluated against human-labelled reports, so admins should review its results.
- Every user gets the same weekly alert. Alerts based on each user's area would be more useful.
- Locations are typed as free text, so different spellings of the same area are counted separately. A map or a fixed list of areas would fix this.
- There are no automated tests for the main features yet.
