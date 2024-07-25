<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_name',
        'teacher_name',
        'teacher_rating',
        'class_interactive',
        'see_hear',
        'like_teacher',
        'complain',
        'additional_comment',
    ];
}
