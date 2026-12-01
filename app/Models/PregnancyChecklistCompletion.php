<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PregnancyChecklistCompletion extends Model
{
    protected $fillable = ['pregnancy_id', 'pregnancy_checklist_item_id', 'completed_at', 'notes'];

    protected function casts(): array
    {
        return [
            'completed_at' => 'date',
        ];
    }

    public function pregnancy(): BelongsTo
    {
        return $this->belongsTo(Pregnancy::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(PregnancyChecklistItem::class, 'pregnancy_checklist_item_id');
    }
}
