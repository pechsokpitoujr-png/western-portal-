<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Small formatting helpers (replaces fmtDate / fmtShort / fmtTime / relDays / initials from the JS prototype).
 */
class Fmt
{
    public static function time(?string $hhmm): string
    {
        return $hhmm ? Carbon::createFromFormat('H:i', substr($hhmm, 0, 5))->format('g:i A') : '';
    }

    public static function date(?CarbonInterface $d): string   // Mon, Nov 9
    {
        return $d ? $d->format('D, M j') : '';
    }

    public static function short(?CarbonInterface $d): string  // Nov 9
    {
        return $d ? $d->format('M j') : '';
    }

    /** Whole days from today to $d (negative = in the past). */
    public static function daysFromToday(CarbonInterface $d): int
    {
        $today = Carbon::today();
        return (int) round($today->diffInDays($d->copy()->startOfDay(), false));
    }

    public static function rel(CarbonInterface $d): string
    {
        $n = self::daysFromToday($d);
        if ($n === 0) return 'Today';
        if ($n === 1) return 'Tomorrow';
        if ($n === -1) return 'Yesterday';
        return $n > 0 ? "In {$n} days" : abs($n) . ' days ago';
    }

    public static function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name));
        $out = '';
        foreach (array_slice($parts, 0, 2) as $p) {
            $out .= mb_strtoupper(mb_substr($p, 0, 1));
        }
        return $out;
    }
}
