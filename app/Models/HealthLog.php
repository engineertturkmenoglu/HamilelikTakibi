<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'pregnancy_id',
        'log_date',
        'weight',
        'blood_pressure_systolic',
        'blood_pressure_diastolic',
        'symptoms',
        'kick_count',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'log_date' => 'date',
            'symptoms' => 'array',
        ];
    }

    public function pregnancy(): BelongsTo
    {
        return $this->belongsTo(Pregnancy::class);
    }
}
