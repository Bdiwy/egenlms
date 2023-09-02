<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stopstudent extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $casts = [
        'courses_status' => 'array',
    ];
}
