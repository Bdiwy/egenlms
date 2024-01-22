<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageSeen extends Model
{
    use HasFactory;
    protected $table = 'message_seen';
    protected $fillable = [
      'chat_id',
      'messaeg_id',
      'member_id',
      'seen',
    ];
}
