<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dropdowncourse extends Model
{
    use HasFactory;
    protected $table = 'dropdowncourses';

    // Specify which columns can be mass-assigned
    protected $fillable = [
'columnstudent1',
'columnstudent2',
'columnstudent3','columnstudent4','columnstudent5','columnteacher1',
'columnteacher2','columnteacher3', 'columnteacher4','columnteacher5',
    ];
}
