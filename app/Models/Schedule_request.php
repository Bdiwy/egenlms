<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule_request extends Model
{
    use HasFactory;
    public $guarded = [];

    
    protected $casts = [
        'members' => 'array',
        'schedule' => 'array',
        'members_accepted' => 'array',
    ];
}
