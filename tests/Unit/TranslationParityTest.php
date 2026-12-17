<?php

namespace Tests\Unit;

use Illuminate\Support\Arr;
use PHPUnit\Framework\TestCase;

class TranslationParityTest extends TestCase
{
    /**
     * A key that exists in one language but not the other shows up as a raw key
     * on screen (FR-07.1), so every lang file must have the same keys in ar and en.
     */
    public function test_every_lang_file_has_same_keys_in_ar_and_en(): void
    {
        $langPath = dirname(__DIR__, 2).'/lang';
        $files = array_unique(array_map('basename', array_merge(
            glob($langPath.'/en/*.php'),
            glob($langPath.'/ar/*.php'),
        )));

        $this->assertNotEmpty($files, 'No translation files found in lang/en or lang/ar.');

        foreach ($files as $file) {
            $this->assertFileExists("$langPath/en/$file", "lang/en/$file is missing.");
            $this->assertFileExists("$langPath/ar/$file", "lang/ar/$file is missing.");

            $enKeys = array_keys(Arr::dot(require "$langPath/en/$file"));
            $arKeys = array_keys(Arr::dot(require "$langPath/ar/$file"));
            sort($enKeys);
            sort($arKeys);

            $this->assertSame($enKeys, $arKeys, "Keys differ between lang/en/$file and lang/ar/$file.");
        }
    }
}
