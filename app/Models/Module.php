<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = [
        'meeting_id',
        'name',
        'file_path'
    ];

    public function meeting()
    {
        return $this->belongsTo(Meeting::class);
    }
}