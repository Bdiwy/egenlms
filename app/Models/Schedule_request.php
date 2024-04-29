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

    public function parent() {
        return $this->belongsTo(Student::class, 'parent_id');
    }

    public function student() {
        return $this->belongsTo(FamilyMembers::class, 'student_id');
    }
}
