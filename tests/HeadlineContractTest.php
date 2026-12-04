<?php

declare(strict_types=1);

use RoundlyConsulting\Enums\Support\Headline;

// The contract fixture the Rust twin (enums-for-rust-laravel) copies byte-identical.
it('matches the headline contract fixture', function (): void {
    $cases = json_decode(
        (string) file_get_contents(__DIR__.'/Fixtures/contract/headlines.json'),
        true,
        flags: JSON_THROW_ON_ERROR,
    );

    expect($cases)->toHaveCount(77);

    foreach ($cases as $case) {
        expect(Headline::of($case['input']))->toBe($case['headline'], "headline of [{$case['input']}]");
    }
});
