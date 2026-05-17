<?php

declare(strict_types=1);

/**
 * Minimal polyfills for environments where the mbstring extension is unavailable.
 *
 * Laravel (via Illuminate\Support\Str) may call mb_split() during Blade compilation.
 * Symfony's polyfill-mbstring does not provide mb_split(), so we provide a safe fallback
 * that works for the common ASCII/UTF-8 use cases in this project.
 */

if (! function_exists('mb_split')) {
    /**
     * Split a string using a regular expression pattern.
     *
     * This is a best-effort replacement for mb_split() using preg_split() with UTF-8 mode.
     * It accepts patterns without delimiters (as commonly used with mb_split).
     *
     * @return array<int, string>|false
     */
    function mb_split(string $pattern, string $string, int $limit = -1): array|false
    {
        $delimiter = '~';
        $escapedPattern = str_replace($delimiter, '\\'.$delimiter, $pattern);
        $pregPattern = $delimiter.$escapedPattern.$delimiter.'u';

        $result = preg_split($pregPattern, $string, $limit);

        return $result === null ? false : $result;
    }
}

