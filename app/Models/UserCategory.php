<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCategory extends Model
{
    use HasFactory;
    public $table = 'user_categories';
    public $guarded = ['id'];
    // public $fillable = [
    //     'title','description',
    //     'created_by','created_for','status'
    // ];

    public function scopeTeacherCategories($query)
    {
        return $query->where('type','1');
    }

    public function scopeStudentCategories($query)
    {
        return $query->where('type','2');
    }


    // to_admin

}
