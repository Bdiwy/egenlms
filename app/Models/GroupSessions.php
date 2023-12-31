<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GroupSessions extends Model
{
    use HasFactory, softDeletes;
    protected $table = 'groups';
    protected $guarded = [];

}
