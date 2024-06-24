<?php

namespace App\Http\Controllers\API\Student;

use App\Models\User;
use App\Models\Chats;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\ChatMessage;
use App\Models\ChatsMembers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoadMessagesRequest;
use App\Http\Requests\SendMessageValidate;
use App\Http\Controllers\ApiBaseController;
use App\Http\Requests\deleteMessageRequest;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ChatApiController extends ApiBaseController
{
    public function __construct()
    {
        $this->middleware('auth:student-api');
    }

public function chats(Request $request)
{
    $unreadChatsMesages = [];
    $chatData = [];
    $userID = Auth::guard('student-api')->user()->id;
    $chats = ChatsMembers::with(['lastMessage' => function ($query) {
        $query->select('id', 'chat_id', 'content', 'created_at')->latest('created_at');}])
            ->where([['user_id', $userID], ['user_type', '2']])
            ->join('chats', 'chats_members.chat_id', '=', 'chats.id')
            ->select('chats.id', 'chats.name', 'chats.bio', 'chats.image', 'chats.status')
            ->get();
        $chats_ids = ChatsMembers::where('user_id', $userID)
            ->where('user_type', '2')
            ->pluck('chat_id')
            ->toArray();

        $user_Member_id = ChatsMembers::where('user_id', $userID)
            ->where('user_type', '2')
            ->whereIn('chat_id', $chats_ids)
            ->pluck('id')
            ->toArray();
            $lastMessages = ChatMessage::select('id', 'chat_id', 'content', 'created_at')
            ->whereIn('chat_id', $chats->pluck('id'))
            ->latest('created_at')
            ->get()
            ->groupBy('chat_id');
        foreach ($chats as $chat) {
            $unreadChatsMesages[$chat->id] = ChatMessage::latest()->where('chat_id', $chat->id)
                ->where(function ($query) use ($user_Member_id) {
                    foreach ($user_Member_id as $id) {
                        $query->whereJsonDoesntContain('seen', [$id => '2']);
                    }
                })->select(['id', 'content', 'created_at', 'member_id'])
                ->get();
                $lastMessage = isset($lastMessages[$chat->id]) ? $lastMessages[$chat->id]->first() : null;  // Option 2

            $chatData[] = [
                'chat' =>[
                            'id' => $chat->id,
                            'name' => $chat->name,
                            'bio' => $chat->bio,
                            'image' => $chat->image,
                            'status' => $chat->status,
                        ] ,
                'lastMessage' => $chat->lastMessage->isEmpty() ? null : $chat->lastMessage[0],
                ];
            }
            
    return response()->json(array('chatData'=>$chatData, 'unreadChatsMesages'=>$unreadChatsMesages));
}
public function loadGroupMessages(loadMessagesRequest $req)
{
        $chatId=$req->chat_id;
        try {
            $chat = Chats::findOrFail($chatId);
        } catch (ModelNotFoundException $exception) {
            return response()->json([
                'message' => 'Chat not found!',
                'status' => 404
            ], 404);
        }
        $user_id = Auth::guard('student-api')->user();
        $chatmembers = [];
        $Messages = [];

        $MemberExisteOnChat =  ChatsMembers::where('user_id',Auth::guard('student-api')->user()->id)
        ->where('user_type','2')
        ->where('chat_id',$chatId)->exists();
        if(!$MemberExisteOnChat)
        {
            return response()->json([
                'message' => 'not member on the chat!',
                'status' => 404
            ], 404);
        }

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
            'memberid'=>$member_id , 
        ));
    
}
    public function sendMessage(SendMessageValidate $request)
    {
        try {
            

            $chat_id = $request->input('chat_id');

            $mangmentId = Auth::guard('student-api')->user();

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
            $chatMessage->member_id = $chatId->id;
            $chatMessage->chat_id = $request->input('chat_id');
            $chatMessage->content = $contentData;
            $chatMessage->user_type = 2;
            $chatMessage->user_id = Auth::guard('student-api')->user()->id;
            $chatMessage->created_at = now();
            $chatMessage->seen = $seenMessage;
            $chatMessage->save();
            return response()->json($chatMessage) ;
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage() ,
                'id'=>Auth::guard('student-api')->user()->id
            ], 500);
        }
    }
    public function deleteMessage(deleteMessageRequest $request)
        {
            $userID = Auth::guard('student-api')->user()->id;
            $messageId= $request->message_id;
            $deleteMessage = ChatMessage::where('id',$messageId)
            ->where('user_id',$userID)
            ->where('user_type','2')
            ->delete();
            if($deleteMessage == '1'){
                return response()->json([
                    'message' => 'Deleted successfully !!',
                    'message_id'=>$request->message_id ,
                    'status'=> 200
                ],200) ;
            }else 
            {
                return response()->json([
                'message'=>'not found',
                'status'=> 404                
                ],404) ;
            }
            
        }

}
