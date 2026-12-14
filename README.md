# LMS Challenge

A training Learning Management System built with Laravel MVC by a small team over two sprints.
Scope, roles and acceptance criteria live in the PRD: [`LMS-PRD-v1.0.md`](LMS-PRD-v1.0.md).
Team and AI working rules live in [`CLAUDE.md`](CLAUDE.md).

> Status: project bootstrap (planning task T01). No product features are implemented yet.

## Stack

| Tool | Version used at bootstrap | Required by project |
|---|---|---|
| PHP | 8.4.1 | `^8.3` (`composer.json`) |
| Laravel | 13.46.0 | `^13.17` |
| Composer | 2.8.12 | 2.x |
| Node.js / npm | 24.22.1 / 11.19.1 | Vite 8 + Tailwind CSS 4 |
| MySQL | 9.6 client installed | MySQL is the project database |
| PHPUnit / Pint | 12.5 / 1.27 | included as dev dependencies |

Exact versions are to be pinned by the team at kickoff (PRD section 19).

## Local setup

```sh
git clone https://github.com/M9Nor/lms_challange.git
cd lms_challange
composer install
npm ci
cp .env.example .env
php artisan key:generate
```

Create a local MySQL database and user that match `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in your `.env`
(defaults: `lms_challenge` / `lms_user`; choose your own local password). Then:

```sh
php artisan migrate
composer run dev   # Laravel server, queue, logs and Vite together
```

Never commit `.env` or real credentials. Use synthetic data only.

## Checks

```sh
php artisan test        # PHPUnit
vendor/bin/pint --test  # code style
npm run build           # front-end build
```

Tests currently run against an in-memory SQLite database (`phpunit.xml`), so they do not need MySQL.
An isolated MySQL test database is planned with CI (task T03).

## Branches

- `main`: production releases
- `develop`: integration / staging
- `feature/<JIRA-KEY>-short-name` and `fix/<JIRA-KEY>-short-name`: one task each, merged into `develop` through a reviewed PR

Until the Jira project exists, branches use the PRD planning ID (for example `feature/T01-laravel-bootstrap`).
