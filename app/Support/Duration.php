<?php

namespace App\Support;

class Duration
{
    /**
     * Human readable duration from minutes: « 45 min », « 1 h », « 1 h 30 ».
     * Returns '' for 0 or less.
     */
    public static function format(int $minutes): string
    {
        if ($minutes <= 0) {
            return '';
        }

        $hours = intdiv($minutes, 60);
        $rest = $minutes % 60;

        if ($hours === 0) {
            return "{$rest} min";
        }

        return $rest === 0 ? "{$hours} h" : sprintf('%d h %02d', $hours, $rest);
    }

    /**
     * ISO 8601 duration (schema.org), e.g. PT1H30M. '' for 0 or less.
     */
    public static function iso(int $minutes): string
    {
        if ($minutes <= 0) {
            return '';
        }

        $hours = intdiv($minutes, 60);
        $rest = $minutes % 60;

        return 'PT' . ($hours ? "{$hours}H" : '') . ($rest ? "{$rest}M" : '');
    }
}
