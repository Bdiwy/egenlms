<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use HasFactory;
    protected $table = 'chat_message';
    protected $filabble = [
      'parent_id',
      'chat_id',
      'content',
      'status',
    ];
    protected $casts = [
      'content' => 'json',
  ];
}
