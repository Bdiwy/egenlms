<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BounsFine extends Model
{
    use HasFactory;
    protected $fillable =[
        'descreption',
        'amount',
        'month',
        'teacher_id',
        'type',
    ];
    public function teacher(){
        $this->belongsTo(Teacher::class,'teacher_id');
    }
}
