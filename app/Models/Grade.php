<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = [
        'student_id',
        'value'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}