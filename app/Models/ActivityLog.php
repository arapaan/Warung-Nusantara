<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'event',
        'subject_id',
        'subject_type',
        'payload',
    ];

    protected $casts = [
        'payload'   => 'array',
    ];
}
