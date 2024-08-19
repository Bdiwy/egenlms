<?php

namespace App\Models;

use App\Models\Chats;
use App\Models\Student;
use App\Models\MessageSeen;
use App\Models\ChatsMembers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChatMessage extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'chat_message';
    protected $filabble = [
      'parent_id',
      'chat_id',
      'user_type',
      'user_id',
      'content',
      'seen',
      'tempid'
    ];
    protected $casts = [
      'content' => 'json',
      'seen' => 'json'
  ];

  public function chatMembers()  {
    return $this->belongsTo(ChatsMembers::class,'member_id');
  }

  public function messageSeen()
  {
      return $this->hasMany(MessageSeen::class, 'member_id');
  }

  public function chat()
  {
      return $this->belongsTo(Chats::class, 'chat_id');
  }

  public function member()
  {
      return $this->belongsTo(ChatsMembers::class, 'member_id');
  }

  // public function user()
  // {
  //     return $this->belongsTo(User::class, 'id');
  // }

  // public function student()
  // {
  //     return $this->belongsTo(Student::class, 'id');
  // }
  
  // public function teacher()
  // {
  //     return $this->belongsTo(Teacher::class, 'id');
  // }
  
  
  
}
