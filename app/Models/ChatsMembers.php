<?php

namespace App\Models;

use App\Models\Chats;
use App\Models\ChatMessage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChatsMembers extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'chats_members';
    protected $fillable = [
      'chat_id',
      'user_id',
      'is_admin',
      'FCM_Token',
      'user_type'
    ];
    public $timestamps = true;


    public function chatMessage()  {
      return $this->hasMany(ChatMessage::class, 'member_id');
    }

    // public function lastMessage()
    // {
    //     return $this->hasMany(ChatMessage::class, 'chat_id')->latest();
    // }
    public function lastMessage()
    {
        return $this->hasMany(ChatMessage::class, 'chat_id')->latest('created_at');
    }


    public function chat()
    {
        return $this->belongsTo(Chats::class, 'chat_id');
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class, 'member_id');
    }
    
}
