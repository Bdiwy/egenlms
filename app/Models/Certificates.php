<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificates extends Model
{
    use HasFactory;
    protected $table ='certificates';
    protected $fillable = [
        'student_id',
        'teacher_id',
        'teacher_name',
        'student_name',
        'description',
        'date_certificate'
    ];
}
