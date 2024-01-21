<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageSeen extends Model
{
    use HasFactory;
    protected $table = 'message_seen';
    protected $fillable = [
      'messaeg_id',
      'parent_id',
      'seen',
    ];
}
