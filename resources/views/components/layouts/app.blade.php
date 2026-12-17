@props(['title' => null])

@php($locale = app()->getLocale())
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ? $title.' · ' : '' }}{{ __('ui.app_name') }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
        <header class="border-b border-gray-200 bg-white">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-3">
                <a href="{{ route('home') }}" class="text-lg font-semibold">{{ __('ui.app_name') }}</a>

                <nav class="flex items-center gap-4 text-sm">
                    <a href="{{ route('home') }}" class="hover:underline">{{ __('ui.nav.home') }}</a>
                    {{-- Module links (catalog, my courses, admin) are added here by their owners. --}}
                </nav>

                <x-locale-switcher />
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-8">
            {{ $slot }}
        </main>
    </body>
</html>
