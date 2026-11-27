<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['schedule_id', 'type', 'title', 'description', 'deadline_date', 'duration_minutes'])]
class Quiz extends Model
{
    protected function casts(): array
    {
        return ['deadline_date' => 'datetime'];
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'uts' => 'Ujian Tengah Semester (UTS)',
            'uas' => 'Ujian Akhir Semester (UAS)',
            default => 'Kuis',
        };
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('order');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(QuizSubmission::class);
    }
}
