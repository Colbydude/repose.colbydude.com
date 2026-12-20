<?php

namespace App\Support;

use Carbon\Carbon;

class ElapsedTime
{
    public static function format(?Carbon $startedAt, ?string $finishedAt): ?string
    {
        if (! $startedAt || ! $finishedAt) {
            return null;
        }

        $seconds = Carbon::parse($finishedAt)->getTimestamp() - $startedAt->getTimestamp();

        if ($seconds < 0) {
            return null;
        }

        $parts = [];
        foreach (['day' => 86400, 'hour' => 3600, 'minute' => 60, 'second' => 1] as $unit => $size) {
            $amount = intdiv($seconds, $size);
            $seconds %= $size;
            if ($amount > 0) {
                $parts[] = $amount.' '.$unit.($amount === 1 ? '' : 's');
            }
        }

        return $parts ? implode(', ', $parts) : '0 seconds';
    }
}
