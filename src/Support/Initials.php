<?php

namespace Markb\Avatar\Support;

class Initials
{
    public static function make(string $text): string
    {
        $normalized = trim(preg_replace('/\s+/u', ' ', $text) ?? '');

        if ($normalized === '') {
            return '?';
        }

        $words = preg_split('/[\s\-_]+/u', $normalized, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if ($words === []) {
            return '?';
        }

        if (count($words) === 1) {
            return self::firstCharacter($words[0]);
        }

        return self::firstCharacter($words[0]) . self::firstCharacter($words[count($words) - 1]);
    }

    private static function firstCharacter(string $value): string
    {
        return mb_strtoupper(mb_substr($value, 0, 1));
    }
}
