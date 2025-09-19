<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'data',
        'subject_id',
    ];
    public function Subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    // public function marks(): HasMany
    // {
    //     return $this->hasMany(Mark::class);
    // }
 
}
