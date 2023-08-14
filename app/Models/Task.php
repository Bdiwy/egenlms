<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    public $table = 'tasks';
    public $guarded = ['id'];
    public $fillable = [
        'title','description',
        'created_by','created_for','status'
    ];


    // to_admin
    public function to_admin()
    {
        return $this->belongsTo(Admin::class, 'created_for');
    }
}
