<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['schedule_id', 'title', 'description', 'file_path'])]
class Material extends Model
{
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }
}
