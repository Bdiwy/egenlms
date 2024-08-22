<?php

namespace App\Http\Controllers\Student;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Chats;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\ChatMessage;
use App\Models\ChatsMembers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\GroupRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\SendMessageValidate;

class ChatController extends Controller
{
    public function index()
    {        
    $userID = Auth::guard('student')->user()->id;
    $chats = ChatsMembers::with(['lastMessage' => function ($query) {
    $query->select('id', 'chat_id', 'content', 'created_at')->latest('created_at');}])
    ->where([['user_id', $userID], ['user_type', '2']])
    ->join('chats', 'chats_members.chat_id', '=', 'chats.id')
    ->select('chats.id', 'chats.name', 'chats.bio', 'chats.image', 'chats.status')
    ->get();    
    $unreadChatsMesages = [];
    $chatData = [];
    
    $chats_ids = ChatsMembers::where('user_id', $userID)
    ->where('user_type', '2')
    ->pluck('chat_id')
    ->toArray();

    $user_Member_id = ChatsMembers::where('user_id', $userID)
        ->where('user_type', '2')
        ->whereIn('chat_id', $chats_ids)
        ->pluck('id')
        ->toArray();

    foreach ($chats as $chat) {
        $unreadChatsMesages[$chat->id] = ChatMessage::latest()->where('chat_id', $chat->id)
            ->where(function ($query) use ($user_Member_id) {
                foreach ($user_Member_id as $id) {
                    $query->whereJsonDoesntContain('seen', [$id => '2']);
                }
            })->select(['id', 'content', 'created_at', 'member_id'])
            ->get();
        
        $chatData[] = [
            'chat' => $chat,
            'lastMessage' => $chat->lastMessage->isEmpty() ? null : $chat->lastMessage[0],
            ];
        }
        // return $unreadChatsMesages ;

    return view('student.views.chat.index', compact('chatData', 'unreadChatsMesages'));    }
    public function loadGroupMessages($chatId)
    {
        $chatmembers = [];
        $Messages = [];
        $user_id = Auth::guard('student')->user();
        $userdata = Student::where('id',$user_id->id)->first();
        $member_id = ChatsMembers::where('user_id', $user_id->id)
        ->where('user_type', '2')
        ->where('chat_id', $chatId)
        ->select('id')->first()->id;        
        $chats = Chats::with('messages', 'member')->find($chatId);
        $Chat_Messages = ChatMessage::where('chat_id', $chatId)
        ->withTrashed()
        ->get();
        
    foreach ($Chat_Messages as $data) {
        $message = null;
    
        if ($data->user_type == 0) {
            $message = User::where('id', $data->user_id)->first();
        } else if ($data->user_type == 1) {
            $message = Teacher::where('id', $data->user_id)->first();
        } else if ($data->user_type == 2) {
            $message = Student::where('id', $data->user_id)->first();
        }
    
        if ($message) {
            $Messages[] = [
                'id' => $data->id,
                'tempid' => $data->tempid,
                'name' => $message->name ?? $message->first_name . ' ' . $message->last_name,
                'image' => $message->image,
                'user_type' => $data->user_type,
                'content' => $data->content,
                'user_id' => $data->user_id,
                'member_id' => $data->member_id,
                'seen' => $data->seen,
                'deleted_at' => $data->deleted_at,
                'created_at' => $data->created_at,
                'chat_id' => $data->chat_id,
                'updated_at' => $data->updated_at
            ];
        }
    }       
    
        
        $Chat_details = Chats::where('id', $chatId)->first();
        $Chat_members = ChatsMembers::where('chat_id', $chatId)->get();
        foreach ($Chat_members as $member) {
            $userData = null;
            $s = null;
            
            if ($member->user_type == 0) {
                $userData = User::where('id', $member->user_id)->first();
                $s = ChatsMembers::where('user_id', $member->user_id)
                    ->where('chat_id', $chatId)
                    ->select('id') 
                    ->first()->id;
            } else if ($member->user_type == 1) {
                $userData = Teacher::where('id', $member->user_id)->first();
                $s = ChatsMembers::where('user_id', $member->user_id)
                    ->where('chat_id', $chatId)
                    ->select('id')
                    ->first()->id;
            } else if ($member->user_type == 2) {
                $userData = Student::where('id', $member->user_id)->first();
                $s = ChatsMembers::where('user_id', $member->user_id)
                    ->where('chat_id', $chatId)
                    ->select('id') 
                    ->first()->id;
            }
        // return $userData;
            if ($userData) {
                $chatmembers[] = [
                    'id' => $userData->id,
                    'name' => $userData->name ?? $userData->first_name . ' ' . $userData->last_name,
                    'image' => $userData->image,
                    'user_type' => $member->user_type,
                    'memberid' => $s 
                ];
            }
        }        
        
        

        foreach ($chats->messages as $message) {
            $arrayCovet = $message->seen;
            if (is_array($arrayCovet)) {
            if (!array_key_exists($member_id, $arrayCovet)) {
                $newSeen = $arrayCovet;
                $newSeen[$member_id] = '2';
                
                ChatMessage::where('id', $message->id)->update([
                    'seen'  => $newSeen
                ]);
                } else {
                if ($arrayCovet[$member_id] != '2') {
                    $newSeen = $arrayCovet;
                    $newSeen[$member_id] = '2';
                    
                ChatMessage::where('id', $message->id)->update([
                        'seen'  => $newSeen
                        ]);
                    }
                }
            }
        }


        // return $chatmembers ;

        return  response()->json(array(
            'Chat_details' => $Chat_details, 'Chat_members' => $Chat_members,
            'Chat_messages' => $Messages, 'chatId' => $chatId, 'chatmembers' => $chatmembers ,
            'memberid'=>$member_id , 'userdata'=>$userdata ,'userType'=> 2 
        ));
    }

    public function sendMessage(SendMessageValidate $request)
    {
        try {
            

            $chat_id = $request->input('chat_id');

            $mangmentId = Auth::guard('student')->user();

            $chatId = ChatsMembers::select('id')
                ->where([
                    ['user_type', '2'],
                    ['user_id', $mangmentId->id],
                    ['chat_id', $chat_id],
                ])
                ->first();

            $contentData = [
                'type' => $request->input('type'),
                'body' => $request->input('body'),
                'size' => $request->input('size'),
            ];

            if ($request->hasFile('path')) {
                $file = $request->file('path');

                // $fileName = $file->getClientOriginalName();
                $folderName = 'chats';
                $path = $this->uploadFile($file, $folderName);  
                $contentData['body'] .= '' . $file->getClientOriginalName();
                $contentData['path'] = $path;
                $contentData['size'] = $file->getSize();

                $extension = $file->getClientOriginalExtension();

                if ($contentData['size'] < 1024) {
                    $contentData['size'] = round($file->getSize() / 1024, 2) . "byte";
                } elseif ($contentData['size'] < 1024 * 1024 * 1024) {
                    $contentData['size'] = round($file->getSize() / 1024 / 1024, 2) . "KB";
                } elseif ($contentData['size'] < 1024 * 1024 * 1024 * 1024) {
                    $contentData['size'] = round($file->getSize() / 1024 / 1024 / 1024, 2) . "GB";
                }

                if (in_array($extension, ['pdf'])) {
                    $contentData['type'] = "PDF";
                } elseif (in_array($extension, ['doc', 'docx'])) {
                    $contentData['type'] = "Word";
                } elseif (in_array($extension, ['xls', 'xlsx'])) {
                    $contentData['type'] = "Excel";
                } elseif (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                    $contentData['type'] = "Image";
                } else {
                    $contentData['type'] = "Unknown";
                }
            }

            if ($request->input('body')) {
                $contentData['type'] = "Text";
            }

            $seenMessage = [$chatId->id => '0'];

            $chatMessage = new ChatMessage();
            $chatMessage->tempid = $request->input('tempid');
            $chatMessage->member_id = $chatId->id;
            $chatMessage->chat_id = $request->input('chat_id');
            $chatMessage->content = $contentData;
            $chatMessage->user_type = 2;
            $chatMessage->user_id = Auth::guard('student')->user()->id;
            $chatMessage->created_at = now();
            $chatMessage->seen = $seenMessage;
            $chatMessage->save();
            return $chatMessage ;
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage() ,
                'id'=>Auth::guard('student')->user()->id
            ], 500);
        }
    }
    public function messageseen(Request $request)
    {
    try {
        $chatId = $request->input('chatId');
        $user_id = $request->input('user_id');
        $chats = chats::find($chatId);
        $member_id = ChatsMembers::where('user_id', $user_id)
                    ->where('user_type', '2')
                    ->where('chat_id', $chatId)
                    ->select('id')->first()->id;
        foreach ($chats->messages as $message) {
            $arrayCovet = $message->seen;
            if (is_array($arrayCovet)) {
            if (!array_key_exists($member_id, $arrayCovet)) {
                $newSeen = $arrayCovet;
                $newSeen[$member_id] = '2';
                
                ChatMessage::where('id', $message->id)->update([
                    'seen'  => $newSeen
                ]);
                } else {
                if ($arrayCovet[$member_id] != '2') {
                    $newSeen = $arrayCovet;
                    $newSeen[$member_id] = '2';
                    
                ChatMessage::where('id', $message->id)->update([
                        'seen'  => $newSeen
                        ]);
                    }
                }
            }
        }
        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
    }
    public function deleteMessage(Request $request)
    {
        $messageId = $request->message_id;
    
        if (strpos($messageId, 'msg') === 0) {
            $deleteMessage = ChatMessage::where('tempid', $messageId)->delete();
        } else {
            $deleteMessage = ChatMessage::where('id', $messageId)->delete();
        }
        return back()->with('success', 'The message was deleted successfully');
    }
    

}


