<?php

namespace App\Http\Controllers\API\Student;

use App\Models\ChatMessage;
use App\Models\MessageSeen;
use App\Models\ChatsMembers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Chats;
use Illuminate\Support\Facades\Auth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;


class ChatController extends Controller
{
  public function chatStudent()
  {
    $memberChat = ChatsMembers::select('user_id', 'is_admin', 'user_type', 'created_at')->get();

    $result = [];
    foreach ($memberChat as $member) {
      $userData = [
        'userID' => $member->user_id,
        'isAdmin' => $member->is_admin,
        'userType' => $member->user_type,
        'createdAt' => $member->created_at->format('Y m d, H:m'),
      ];

      $result[] = $userData;
    }
    return response()->json($result);
  }

  public function showGroup()
  {
    try {
    $showGroup = Chats::all();
    return response()->json(['showGroup' => $showGroup]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
  }

  public function unSeenMessage($chatId)
  {
      try {
          $unSeenMessage = MessageSeen::where('status', 2)
              ->where('chat_id', $chatId)
              ->count();

          return response()->json(['unSeenMessage' => $unSeenMessage]);
      } catch (\Exception $e) {
          return response()->json(['error' => $e->getMessage()], 500);
      }
  }


  public function storeMessage(Request $request)
  {
      try {
          $student = Auth::guard('student-api')->user();
          $userId = $student->id;
          $validatedData = $request->validate([
              'chat_id' => 'required',
              'type' => 'required',
              'path' => 'nullable', 
              'body' => 'nullable', 
              'size' => 'nullable', 
          ]);
  
          $contentData = [
              'type' => $validatedData['type'],
              'path' => $validatedData['path'] ?? null,
              'body' => $validatedData['body'] ?? null,
              'size' => $validatedData['size'] ?? null,
          ];
  
          
          $chatMessage = new ChatMessage();
          $chatMessage->member_id = $userId;
          $chatMessage->chat_id = $validatedData['chat_id'];
          $chatMessage->content = $contentData;
          $chatMessage->created_at = now();
          $chatMessage->save();

          $statusMessage = new MessageSeen();
          $statusMessage->member_id = $userId;
          $statusMessage->chat_id = $validatedData['chat_id'];
          $statusMessage->messaeg_id = $chatMessage->id;
  
          $statusMessage->save();
  
          return response()->json($chatMessage, 201);
      } catch (\Exception $e) {
          return response()->json(['error' => $e->getMessage()], 500);
      }
  }
  
  public function changeStatusSeen($id)
  {
      try {
          $status = MessageSeen::where('messaeg_id', $id)->first();
          $status->status = 1;
          $status->save();

          return response()->json(['message' => 'Status updated successfully'], 200);
      } catch (\Exception $e) {
          return response()->json(['error' => $e->getMessage()], 500);
      }
  }



  public function findMessageGroup($id)
  {
      try {
          $findMessage = ChatMessage::findOrFail($id, ['member_id', 'chat_id', 'content']);
          return response()->json(['findMessage' => $findMessage]);
      } catch (\Exception $e) {
          return response()->json(['error' => $e->getMessage()], 404);
      }
  }
  



}
