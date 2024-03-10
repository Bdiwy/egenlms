<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conflicts extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = "conflicts";

    public function conflicting_member_course()
    {
        return $this->belongsTo(MemberCourse::class, 'conflicting_member_course_id');
    }
    public function existing_member_course()
    {
        return $this->belongsTo(MemberCourse::class, 'existing_member_course_id');
    }
}
