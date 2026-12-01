<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PregnancyWeek extends Model
{
    protected $fillable = [
        'week_number',
        'title',
        'baby_description',
        'mother_changes',
        'tips',
        'warnings',
        'when_to_call_doctor',
        'avoid_list',
        'nutrition_tips',
        'symptoms',
        'baby_size',
        'baby_weight',
    ];

    protected function casts(): array
    {
        return [];
    }

    public function scopeForWeek(Builder $query, int $week): Builder
    {
        return $query->where('week_number', $week);
    }
}
