<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PregnancyMilestone extends Model
{
    protected $fillable = ['week_number', 'title', 'description', 'type', 'is_critical', 'sort_order'];

    public function scopeForWeek(Builder $query, int $week): Builder
    {
        return $query->where('week_number', '<=', $week)->orderByDesc('week_number');
    }

    public function scopeUpcoming(Builder $query, int $currentWeek): Builder
    {
        return $query->where('week_number', '>', $currentWeek)->orderBy('week_number');
    }
}
