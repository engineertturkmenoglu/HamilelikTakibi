<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PregnancyChecklistItem extends Model
{
    protected $fillable = ['trimester', 'title', 'description', 'category', 'sort_order'];

    public function completions(): HasMany
    {
        return $this->hasMany(PregnancyChecklistCompletion::class);
    }

    public static function getForTrimester(int $trimester)
    {
        return static::where('trimester', $trimester)->orderBy('sort_order')->get();
    }
}
