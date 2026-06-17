<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    protected $fillable = [
        'name',
        'course',
        'date'
    ];

    public function modules()
    {
        return $this->hasMany(Module::class);
    }
}