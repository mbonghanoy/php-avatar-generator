<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use Markb\Avatar\Avatar;
use Markb\Avatar\Support\Color;
use Markb\Avatar\Support\Initials;

$tests = [];

$tests['single-word initials'] = static function (): void {
    assertSame('J', Initials::make('John'));
};

$tests['two-word initials'] = static function (): void {
    assertSame('JD', Initials::make('John Doe'));
};

$tests['multibyte initials'] = static function (): void {
    assertSame('ÉD', Initials::make('Élodie Durand'));
};

$tests['empty initials fallback'] = static function (): void {
    assertSame('?', Initials::make('   '));
};

$tests['hyphenated initials'] = static function (): void {
    assertSame('MW', Initials::make('Mary-Jane Watson'));
};

$tests['underscored initials'] = static function (): void {
    assertSame('JD', Initials::make('john_doe'));
};

$tests['color generation ignores casing and padding'] = static function (): void {
    assertSame(Color::generate('john doe'), Color::generate('  JOHN DOE  '));
};

$tests['svg output escapes content and reflects options'] = static function (): void {
    $svg = Avatar::make('<Admin User>')
        ->size(120)
        ->background('#ABCDEF')
        ->color('#123456')
        ->square()
        ->svg();

    assertContains('width="120"', $svg);
    assertContains('height="120"', $svg);
    assertContains('fill="#abcdef"', $svg);
    assertContains('font-size="48"', $svg);
    assertContains('&lt;', $svg);
};

$tests['circle avatars use rounded corners'] = static function (): void {
    $svg = Avatar::make('John Doe')->circle()->svg();

    assertContains('rx="50"', $svg);
};

$tests['data uri output has the expected prefix'] = static function (): void {
    $dataUri = Avatar::make('Jane Smith')->toDataUri();

    assertStartsWith('data:image/svg+xml;base64,', $dataUri);
    assertContains('<svg', base64_decode(substr($dataUri, strlen('data:image/svg+xml;base64,')), true) ?: '');
};

$tests['invalid size throws'] = static function (): void {
    assertThrows(static fn (): string => Avatar::make('John Doe')->size(0)->svg(), InvalidArgumentException::class);
};

$tests['invalid color throws'] = static function (): void {
    assertThrows(static fn (): Avatar => Avatar::make('John Doe')->background('red'), InvalidArgumentException::class);
};

$failures = [];

foreach ($tests as $name => $test) {
    try {
        $test();
        echo "[PASS] {$name}\n";
    } catch (Throwable $exception) {
        $failures[] = sprintf('[FAIL] %s: %s', $name, $exception->getMessage());
    }
}

if ($failures !== []) {
    foreach ($failures as $failure) {
        fwrite(STDERR, $failure . PHP_EOL);
    }

    exit(1);
}

echo sprintf("%d tests passed.\n", count($tests));

function assertSame(mixed $expected, mixed $actual): void
{
    if ($expected !== $actual) {
        throw new RuntimeException(sprintf(
            'Failed asserting that %s matches %s.',
            var_export($actual, true),
            var_export($expected, true)
        ));
    }
}

function assertContains(string $needle, string $haystack): void
{
    if (! str_contains($haystack, $needle)) {
        throw new RuntimeException(sprintf('Failed asserting that "%s" contains "%s".', $haystack, $needle));
    }
}

function assertStartsWith(string $needle, string $haystack): void
{
    if (! str_starts_with($haystack, $needle)) {
        throw new RuntimeException(sprintf('Failed asserting that "%s" starts with "%s".', $haystack, $needle));
    }
}

function assertThrows(callable $callback, string $expectedException): void
{
    try {
        $callback();
    } catch (Throwable $exception) {
        if ($exception instanceof $expectedException) {
            return;
        }

        throw new RuntimeException(sprintf(
            'Failed asserting exception of type %s. Got %s instead.',
            $expectedException,
            $exception::class
        ));
    }

    throw new RuntimeException(sprintf('Failed asserting that %s was thrown.', $expectedException));
}
