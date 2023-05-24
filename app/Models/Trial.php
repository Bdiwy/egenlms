<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trial extends Model
{
    use HasFactory;
    protected $guarded = [];


    public function student(){
        return $this->belongsTo(FamilyMembers::class,'student_id');
    }


}
