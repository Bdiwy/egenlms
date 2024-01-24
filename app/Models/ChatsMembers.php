<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatsMembers extends Model
{
    use HasFactory;
    protected $table = 'chats_members';
    protected $fillable = [
      'chat_id',
      'user_id',
      'is_admin',
    ];
}
