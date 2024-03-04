<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cancel_request extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function memberCourseDetails()
    {
        return $this->hasOne(MemberCourseDetails::class, 'id', 'class_id');
    }
}
