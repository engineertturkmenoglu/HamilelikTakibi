<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PregnancyMonth extends Model
{
    protected $fillable = [
        'month_number', 'title', 'week_range', 'summary',
        'baby_development', 'mother_changes', 'recommendations',
        'tests_and_scans', 'nutrition_focus', 'avoid_list', 'sort_order'
    ];

    public static function getForMonth(int $month)
    {
        return static::where('month_number', $month)->first();
    }

    public static function getCurrentMonth(int $week): int
    {
        return (int) ceil($week / 4.33); // ~4.33 weeks per month
    }
}
