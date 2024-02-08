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

    public function parent()
    {
        return $this->belongsTo(Student::class, 'parent_id');
    }

    public function student()
    {
        return $this->belongsTo(FamilyMembers::class, 'student_id');
    }
}
