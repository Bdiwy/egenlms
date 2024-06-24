<?php

namespace App\Models;

use App\Models\ChatMessage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Chats extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'chats';
    protected $fillable = [
      'admin_id',
      'name',
      'bio',
      'image',
      'status'
    ];

    public function messages()
    {
        return $this->hasMany(ChatMessage::class, 'chat_id')->withTrashed();
    }

    public function member()
    {
        return $this->hasMany(ChatsMembers::class, 'chat_id');
    }
}
