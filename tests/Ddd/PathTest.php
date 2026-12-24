<?php

declare(strict_types=1);

use Foxws\Ddd\Support\Path;

it('makes a path relative to the base', function (string $path, string $base, string $expected) {
    expect(Path::toRelative($path, $base))->toBe($expected);
})->with([
    'relative' => ['src/Domain', '/srv/site', 'src/Domain/'],
    'relative with slashes around it' => ['/src/Domain/', '/srv/site', 'src/Domain/'],
    'absolute inside the base' => ['/srv/site/src/Domain', '/srv/site', 'src/Domain/'],
    'absolute inside a Windows base' => ['C:\\site\\src\\Domain', 'C:\\site', 'src/Domain/'],
    'relative, starting with the name of the base' => ['app/Modules', '/app', 'app/Modules/'],
    'relative, starting with a longer name than the base' => ['application/Modules', '/app', 'application/Modules/'],
]);
