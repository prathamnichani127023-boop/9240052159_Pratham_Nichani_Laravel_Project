<?php
namespace App\Services;

use Carbon\Carbon;

/** Helpers for day-by-day graphs (last 7 days by default). */
class GraphService
{
    /** Turn a [Y-m-d => value] map into day labels + values, filling empty days with 0. */
    public static function fill(Carbon $from, Carbon $to, $map): array
    {
        $labels = $data = [];
        for ($d = $from->copy(); $d->lte($to); $d->addDay()) {
            $labels[] = $d->format('d M');
            $data[]   = (float) ($map[$d->toDateString()] ?? 0);
        }
        return [$labels, $data];
    }

    /** Chart config consumed by public/js/charts.js */
    public static function config(string $type, string $label, Carbon $from, Carbon $to, $map, bool $money = false): array
    {
        [$labels, $data] = self::fill($from, $to, $map);
        return ['type' => $type, 'label' => $label, 'money' => $money, 'labels' => $labels, 'data' => $data];
    }
}
