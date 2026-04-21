<?php

namespace Markb\Avatar\Support;

class Color
{
    public static function generate(string $text): string
    {
        $normalized = mb_strtolower(trim($text));
        $hash = md5($normalized);

        return '#' . substr($hash, 0, 6);
    }
}
