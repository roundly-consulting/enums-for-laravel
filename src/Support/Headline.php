<?php

declare(strict_types=1);

namespace RoundlyConsulting\Enums\Support;

use Illuminate\Support\Str;

/**
 * The untranslated label of a string value or case name: Str::headline() with its '0' parts
 * kept ('level-0' is 'Level 0').
 *
 * Str::headline() drops any part that is exactly '0' ('level-0' became 'Level'). A private-use
 * code point stands in for '0' during the call: like a digit it is uncased, no capital and no
 * separator, so the framework splits and title-cases exactly as before and only the lost '0'
 * parts come back. A value already holding that code point keeps the plain headline.
 *
 * tests/Fixtures/contract/headlines.json pins the result; the Rust twin
 * (enums-for-rust-laravel) asserts the same file.
 *
 * @internal
 */
final class Headline
{
    private const string ZERO = "\u{E000}";

    public static function of(string $value): string
    {
        if (str_contains($value, self::ZERO)) {
            return Str::headline($value);
        }

        return str_replace(self::ZERO, '0', Str::headline(str_replace('0', self::ZERO, $value)));
    }
}
