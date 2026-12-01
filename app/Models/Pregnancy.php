<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pregnancy extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'due_date',
        'conception_date',
        'last_period_date',
        'baby_name',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'conception_date' => 'date',
            'last_period_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class)->orderBy('appointment_date');
    }

    public function healthLogs(): HasMany
    {
        return $this->hasMany(HealthLog::class)->orderByDesc('log_date');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class)->orderByDesc('note_date');
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class)->where('is_completed', false)->orderBy('remind_at');
    }

    public function checklistCompletions(): HasMany
    {
        return $this->hasMany(PregnancyChecklistCompletion::class);
    }

    /**
     * Hamilelik haftasını hesapla (son adet tarihine göre)
     */
    public function getCurrentWeekAttribute(): ?int
    {
        if ($this->last_period_date) {
            $referenceDate = Carbon::parse($this->last_period_date);
        } elseif ($this->conception_date) {
            $referenceDate = Carbon::parse($this->conception_date)->subDays(14);
        } else {
            $referenceDate = Carbon::parse($this->due_date)->subWeeks(40);
        }

        $weeks = Carbon::today()->diffInWeeks($referenceDate);

        return min(max(1, $weeks + 1), 42);
    }

    /**
     * Kalan gün sayısı
     */
    public function getDaysRemainingAttribute(): int
    {
        return max(0, Carbon::today()->diffInDays($this->due_date, false));
    }

    /**
     * Trimester (1, 2 veya 3)
     */
    public function getTrimesterAttribute(): ?int
    {
        $week = $this->current_week;
        if (! $week) return null;

        if ($week <= 13) return 1;
        if ($week <= 27) return 2;
        return 3;
    }

    /**
     * Yüzde ilerleme
     */
    public function getProgressPercentAttribute(): float
    {
        $week = $this->current_week ?? 1;
        return min(100, round(($week / 40) * 100, 1));
    }
}
