<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocaleTest extends TestCase
{
    public function test_default_locale_is_english_and_ltr(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('dir="ltr"', false);
    }

    public function test_session_locale_arabic_renders_rtl(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->get('/')
            ->assertOk()
            ->assertSee('lang="ar"', false)
            ->assertSee('dir="rtl"', false);
    }

    public function test_unsupported_session_locale_falls_back_to_default(): void
    {
        $this->withSession(['locale' => 'fr'])
            ->get('/')
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('dir="ltr"', false);
    }

    public function test_guest_can_switch_to_arabic(): void
    {
        $this->from('/')
            ->post(route('locale.update'), ['locale' => 'ar'])
            ->assertRedirect('/')
            ->assertSessionHas('locale', 'ar');
    }

    public function test_invalid_locale_is_rejected(): void
    {
        foreach (['fr', '', ['ar']] as $invalid) {
            $this->from('/')
                ->post(route('locale.update'), ['locale' => $invalid])
                ->assertRedirect('/')
                ->assertSessionHasErrors('locale')
                ->assertSessionMissing('locale');
        }
    }

    public function test_switch_redirects_only_within_site(): void
    {
        $this->withHeader('referer', 'https://evil.example/phish')
            ->post(route('locale.update'), ['locale' => 'ar'])
            ->assertRedirect(route('home'));
    }

    public function test_home_shows_translated_heading_in_both_locales(): void
    {
        $this->get('/')->assertSee(trans('ui.home.heading', [], 'en'));

        $this->withSession(['locale' => 'ar'])
            ->get('/')
            ->assertSee(trans('ui.home.heading', [], 'ar'));

        $this->assertNotSame(trans('ui.home.heading', [], 'en'), trans('ui.home.heading', [], 'ar'));
    }

    public function test_home_shows_locale_switch_form(): void
    {
        $this->get('/')
            ->assertSee('action="'.route('locale.update').'"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('name="locale"', false);
    }
}
