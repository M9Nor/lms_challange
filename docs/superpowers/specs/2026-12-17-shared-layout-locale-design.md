# Shared Blade layout and ar/en locale foundation — short design

Date: 2026-12-17 · Owner: Tech Lead (`M9Nor`) · Requirement: FR-07.1 (foundation only) · Epic: E07 Integration (LMS-10) · Jira: LMS-40

## Why
Five students will each build pages. Without one shared layout and one place for translation keys,
every PR invents its own layout and keys, and merges conflict. This gives them a common base early.

## Goals
- One shared layout component that sets `<html lang>` and `dir` (ar → rtl, en → ltr).
- `lang/ar` and `lang/en` with a small `ui.php` file for shared navigation strings.
- A `SetLocale` middleware on the `web` group that reads the choice from the session (allowlist ar/en).
- A locale switch that stores the choice in the session (POST + CSRF, allowlisted, safe redirect back).
- A replacement home page that uses the layout (smoke check only).
- Feature tests for the above, and a test that `ar` and `en` translation files have the same keys.
- A short usage note for students (how to use the layout, key naming, RTL-safe Tailwind classes).

## Non-goals (left to the LMS-30 / LMS-32 owners)
- Translating real screens, validation/auth messages in Arabic, RTL visual polish, overflow checks.
- Error pages (403/404/500), empty states, responsive navigation menu.
- Persisting locale on `users.locale` (D01 adds the column; then the middleware prefers it).

## Approaches considered
- **A (chosen by PO):** layout + lang folders + session-based switch. Students can test both languages now;
  LMS-30 still owns the real translation and RTL work.
- B: layout + lang folders only, no switch. Leaves more to LMS-30, but students test in English only until then.

## Design decisions (Tech Lead calls, open to correction)
- Allowed locales in `config/app.php` as `supported_locales => ['ar', 'en']`; default stays `APP_LOCALE` (`en`).
- Layout is an anonymous Blade component `resources/views/components/layouts/app.blade.php`, used as
  `<x-layouts.app :title="...">`; header with app name and the locale switch, `<main>` slot.
- Switch route: `POST /locale` named `locale.update`, body field `locale`; invalid value → validation error, locale unchanged.
- Font: keep system font stack with an Arabic-capable fallback; no new font dependency.
- RTL convention: use Tailwind logical utilities (`ms-`/`me-`, `ps-`/`pe-`, `text-start`) instead of left/right.
- No new Composer or npm dependencies; no database changes.

## Builder freedom
Exact markup and styling of the header, wording of the usage note, test file names.
