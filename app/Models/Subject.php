<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',

    ];

    public function exams():HasMany{
        return $this->hasMany(Exam::class);
    }

    
    public function timetable():HasMany{
        return $this->hasMany(TimeTable::class , 'subject_id');
    }

   
}
