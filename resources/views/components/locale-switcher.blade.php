<form method="POST" action="{{ route('locale.update') }}" class="flex items-center gap-2 text-sm">
    @csrf
    <label for="locale-switcher" class="text-gray-600">{{ __('ui.locale.label') }}</label>
    <select id="locale-switcher" name="locale" onchange="this.form.submit()"
            class="rounded border border-gray-300 bg-white px-2 py-1">
        @foreach (config('app.supported_locales') as $locale)
            <option value="{{ $locale }}" lang="{{ $locale }}" @selected(app()->getLocale() === $locale)>
                {{ __('ui.locale.'.$locale) }}
            </option>
        @endforeach
    </select>
    <noscript>
        <button type="submit" class="rounded border border-gray-300 px-2 py-1">{{ __('ui.locale.label') }}</button>
    </noscript>
</form>
