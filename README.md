# LMS Challenge

A training Learning Management System built with Laravel MVC by a small team over two sprints.
Scope, roles and acceptance criteria live in the PRD: [`LMS-PRD-v1.0.md`](LMS-PRD-v1.0.md).
Team and AI working rules live in [`CLAUDE.md`](CLAUDE.md).

> Status: project bootstrap (Jira LMS-13, planning task T01). No product features are implemented yet.

## Stack

| Tool | Version used at bootstrap | Required by project |
|---|---|---|
| PHP | 8.4.1 | `^8.4.1` (`composer.json`; the locked Symfony 8.2 packages need it) |
| Laravel | 13.46.0 | `^13.17` |
| Composer | 2.8.12 | 2.x |
| Node.js / npm | 24.22.1 / 11.19.1 | Vite 8 + Tailwind CSS 4 |
| MySQL server | 8.x or 9.x, running locally | Required to run the app (not the tests) |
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

A running MySQL server is required. Create a local database and user that match `DB_DATABASE`, `DB_USERNAME`
and `DB_PASSWORD` in your `.env` (defaults: `lms_challenge` / `lms_user`). Choose your own local password, put it in
`.env`, and never commit it. For example, in the `mysql` client as root:

```sql
CREATE DATABASE lms_challenge CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'lms_user'@'localhost' IDENTIFIED BY '<your-local-password>';
GRANT ALL PRIVILEGES ON lms_challenge.* TO 'lms_user'@'localhost';
```

Run the migrations before opening the app. Sessions, cache and queue use the database
(`SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION`), so even `/` fails until the tables exist:

```sh
php artisan migrate
composer run dev   # Laravel server, queue, logs and Vite together
```

If `php artisan migrate` fails with `SQLSTATE[HY000] [2002]`, MySQL is not running or `DB_HOST`/`DB_PORT` are wrong.

Never commit `.env` or real credentials. Use synthetic data only.

## Checks

```sh
php artisan test        # PHPUnit
vendor/bin/pint --test  # code style
npm run build           # front-end build
```

Locally, tests run against an in-memory SQLite database (`phpunit.xml`), so they do not need MySQL.

## Continuous integration

GitHub Actions ([`.github/workflows/ci.yml`](.github/workflows/ci.yml), Jira LMS-15) runs on every pull request
to `develop` or `main`, and on pushes to them. Three jobs must pass:

| Job | Command |
|---|---|
| Tests | `php artisan migrate` then `php artisan test`, on a throwaway MySQL 8.4 service |
| Code style | `vendor/bin/pint --test` |
| Front-end build | `npm ci` then `npm run build` |

In CI the tests use MySQL, the project database, so database constraints behave as in production.
The CI database exists only for that run; it is never staging or production. Run the three checks
locally before you push; fix code style with `vendor/bin/pint`.

## Branches

- `main`: production releases
- `develop`: integration / staging
- `feature/<JIRA-KEY>-short-name` and `fix/<JIRA-KEY>-short-name`: one task each, merged into `develop` through a reviewed PR

Use the Jira key of the task (project `LMS`), for example `feature/LMS-16-register-login`.
Commits and PR titles use the same key: `feat(LMS-16): implement student registration`.
