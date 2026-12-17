# Front-end conventions: layout, languages, RTL

Read this before you build any page. Jira: LMS-40 (foundation). Full localization work is LMS-30.

## 1. Use the shared layout

Every page wraps its content in the shared layout. Do not create your own `<html>` or `<head>`.

```blade
<x-layouts.app :title="__('courses.index.title')">
    <h1 class="text-2xl font-semibold">{{ __('courses.index.title') }}</h1>
    ...
</x-layouts.app>
```

The layout sets `<html lang>` and `dir` for you: Arabic is `rtl`, English is `ltr`.
It also shows the site name, the navigation and the language switch.
Add your module's navigation link in `resources/views/components/layouts/app.blade.php`
(the comment marks the place). Tell the team in your PR, because everyone shares this file.

## 2. No hard-coded text

Every visible string comes from a translation file, in **both** languages.

- One file per module, named after it: `lang/en/courses.php` and `lang/ar/courses.php`.
- Shared layout strings live in `ui.php`. Ask before changing them.
- Key names: `<screen>.<item>`, e.g. `courses.index.title`, `courses.form.price_label`.
- Use it in Blade with `{{ __('courses.index.title') }}`.

A test (`tests/Unit/TranslationParityTest.php`) fails if a file or a key exists in one language and not
the other. If it fails on your branch, add the missing key; do not delete the test.

Course, section and lesson **content** (titles, descriptions) is data, not translation keys:
it is stored in `title_ar` / `title_en` columns (FR-07.2).

## 3. Write RTL-safe Tailwind

The same page must work right-to-left. Use logical classes, never left/right:

| Use | Not |
|---|---|
| `ms-4`, `me-4` (margin start/end) | `ml-4`, `mr-4` |
| `ps-4`, `pe-4` (padding start/end) | `pl-4`, `pr-4` |
| `text-start`, `text-end` | `text-left`, `text-right` |
| `start-0`, `end-0` | `left-0`, `right-0` |
| `rounded-s`, `rounded-e` | `rounded-l`, `rounded-r` |

Flex and grid already follow the page direction. Check every page in both languages before opening a PR.

## 4. How the language is chosen

- The visitor picks Arabic or English with the switch in the header (`POST /locale`, route `locale.update`).
- The choice is kept in the session. Only `ar` and `en` are accepted (`config('app.supported_locales')`).
- Default language: `APP_LOCALE` in `.env` (`en`).
- Saving the choice on the user account (`users.locale`) comes later with the profile work (LMS-17).
