<?php

namespace App\Support;

class ReadingTime
{
    /**
     * Average reading speed, in words per minute.
     */
    public const WORDS_PER_MINUTE = 200;

    /**
     * Count words in a (possibly HTML / block markup) string.
     * Unicode-aware, so accented French words count as one word.
     */
    public static function words(string $content): int
    {
        $text = html_entity_decode(wp_strip_all_tags(strip_shortcodes($content)), ENT_QUOTES, 'UTF-8');

        return (int) preg_match_all("/[\p{L}\p{N}]+(?:['’-][\p{L}\p{N}]+)*/u", $text);
    }

    /**
     * Estimated reading time in minutes (at least 1).
     */
    public static function minutes(string $content): int
    {
        return max(1, (int) ceil(self::words($content) / self::WORDS_PER_MINUTE));
    }
}
