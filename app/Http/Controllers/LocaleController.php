<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocaleController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'string', Rule::in(config('app.supported_locales'))],
        ]);

        $request->session()->put('locale', $validated['locale']);

        return redirect()->to($this->safePreviousUrl($request));
    }

    /**
     * Go back to the page the visitor came from, but never to another host
     * (the Referer header is client-controlled).
     */
    private function safePreviousUrl(Request $request): string
    {
        $previous = url()->previous();

        if (parse_url($previous, PHP_URL_HOST) === $request->getHost()) {
            return $previous;
        }

        return route('home');
    }
}
