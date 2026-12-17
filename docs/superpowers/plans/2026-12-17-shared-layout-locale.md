# Shared Layout and ar/en Locale Foundation Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** One shared Blade layout with correct `lang`/`dir`, ar/en translation files, and a session-based locale switch.

**Architecture:** `config('app.supported_locales')` is the allowlist. `SetLocale` middleware (appended to the `web` group) applies the session value. `LocaleController@update` validates and stores it. An anonymous component `x-layouts.app` renders the page shell.

**Tech Stack:** Laravel 13, Blade, Tailwind CSS 4, PHPUnit 12.

**Spec:** `docs/superpowers/specs/2026-12-17-shared-layout-locale-design.md` · Jira LMS-40

## Global Constraints
- Allowed locales exactly `['ar', 'en']`; default stays `env('APP_LOCALE', 'en')`.
- Session key: `locale`. Route: `POST /locale`, name `locale.update`, field `locale`.
- `ar` → `dir="rtl"`, `en` → `dir="ltr"`.
- No new Composer/npm dependencies, no migrations.
- Tailwind: logical utilities (`ms-`/`me-`/`ps-`/`pe-`/`text-start`), no `left`/`right`.

## Review Focus
- Tampered session value (e.g. `fr`) must fall back to the default, not set an unknown locale. → Task 1 test.
- Invalid `locale` in POST (`fr`, empty, array) must not change the session. → Task 2 test.
- Redirect after switching must stay on this site (no open redirect via `Referer`). → Task 2 test.
- Keys present in `en` but missing in `ar` would show raw keys. → Task 4 test.
- Switching must work for guests (no auth required). → Task 2 test (guest request).

---

### Task 1: Allowlist and SetLocale middleware
**Files:** Modify `config/app.php`, `bootstrap/app.php`; Create `app/Http/Middleware/SetLocale.php`; Test `tests/Feature/LocaleTest.php`
**Produces:** `config('app.supported_locales'): array<string>`; middleware `App\Http\Middleware\SetLocale` on `web`.
- [ ] Test `test_default_locale_is_english_and_ltr`: GET `/` → `assertSee('lang="en"', false)`, `assertSee('dir="ltr"', false)`.
- [ ] Test `test_session_locale_arabic_renders_rtl`: `withSession(['locale' => 'ar'])->get('/')` → `lang="ar"`, `dir="rtl"`.
- [ ] Test `test_unsupported_session_locale_falls_back_to_default`: session `fr` → `lang="en"`.
- [ ] Run → FAIL. Implement (session value applied only if in allowlist). Run → PASS (needs Task 3 layout for `dir`; tasks 1–3 verified together). Commit.

### Task 2: Locale switch route
**Files:** Create `app/Http/Controllers/LocaleController.php` (`update(Request): RedirectResponse`); Modify `routes/web.php`; Test `tests/Feature/LocaleTest.php`
- [ ] Test `test_guest_can_switch_to_arabic`: POST `locale.update` `{locale: ar}` from `/` → redirect `/`, `assertSessionHas('locale','ar')`.
- [ ] Test `test_invalid_locale_is_rejected`: `fr`, `''`, `['ar']` → `assertSessionHasErrors('locale')`, `assertSessionMissing('locale')`.
- [ ] Test `test_switch_redirects_only_within_site`: Referer `https://evil.example/x` → redirect not to evil host (to `/`).
- [ ] Implement: validate `required|string|in:` allowlist; store session; redirect to previous URL only if same host, else `/`. Commit.

### Task 3: Shared layout component and home page
**Files:** Create `resources/views/components/layouts/app.blade.php`, `resources/views/components/locale-switcher.blade.php`, `resources/views/home.blade.php`, `lang/en/ui.php`, `lang/ar/ui.php`; Modify `routes/web.php` (`/` → `home`, named `home`), `resources/css/app.css` (Arabic-capable system font stack); Delete `resources/views/welcome.blade.php`.
**Produces:** `<x-layouts.app :title="string|null">` with `$slot`; keys `ui.app_name`, `ui.nav.home`, `ui.locale.label`, `ui.locale.ar`, `ui.locale.en`, `ui.home.heading`, `ui.home.intro`.
- [ ] Test `test_home_shows_translated_heading_in_both_locales` (en string vs ar string) and `test_home_shows_locale_switch_form` (`action` = route, `@csrf` token field present).
- [ ] Implement, run Task 1–3 tests → PASS. Commit.

### Task 4: Translation key parity and student guide
**Files:** Test `tests/Unit/TranslationParityTest.php`; Create `docs/frontend.md`; Modify `README.md` (link).
- [ ] Test `test_every_lang_file_has_same_keys_in_ar_and_en`: for each file in `lang/en/*.php` the flattened (`Arr::dot`) keys equal those of `lang/ar/<same>.php`, and the file exists in both.
- [ ] Write `docs/frontend.md`: using the layout, key naming (`<module>.<screen>.<item>`, one file per module), RTL classes, and "add every key to both ar and en".
- [ ] Full checks: `php artisan test`, `vendor/bin/pint --test`, `npm run build`. Commit.
