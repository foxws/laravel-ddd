<?php

declare(strict_types=1);

namespace Foxws\Ddd\Support;

use Illuminate\Support\Str;

class Path
{
    /**
     * Normalize the given namespace to a PSR-4 style prefix.
     */
    public static function toNamespace(string $namespace): string
    {
        return Str::of($namespace)->replace('/', '\\')->trim('\\')->finish('\\')->toString();
    }

    /**
     * Normalize the given path to a composer.json relative path. Only an absolute path
     * loses the base: in a project at /app, "app/Modules" stays "app/Modules/".
     */
    public static function toRelative(string $path, ?string $base = null): string
    {
        $base = Str::of($base ?? base_path())->replace('\\', '/')->finish('/')->toString();

        return Str::of($path)
            ->replace('\\', '/')
            ->finish('/')
            ->chopStart($base)
            ->trim('/')
            ->finish('/')
            ->toString();
    }
}
