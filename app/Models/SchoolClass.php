<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['class_name', 'academic_year'])]
class SchoolClass extends Model
{
    protected $table = 'classes';

    public function students(): HasMany
    {
        return $this->hasMany(User::class, 'class_id')->where('role', 'siswa');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'class_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'class_id');
    }
}
