<?php

namespace App\Http\Controllers\Management;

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
use App\Http\Requests\GroupEditRequest;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\SendMessageValidate;

class ChatController extends Controller
{
    public function index()
    {
        $userID = Auth::user()->id;
        $memberStudent = Student::select('id', 'first_name', 'last_name')->get();
        $memberTeacher = Teacher::select('id', 'first_name', 'last_name')->get();
        $memberStaff = User::select('id', 'name')->get();
        $chats = ChatsMembers::with(['lastMessage' => function ($query) {
            $query->select('id', 'chat_id', 'content', 'created_at')->latest('created_at');
        }])
            ->where([['user_id', $userID], ['user_type', '0']])
            ->join('chats', 'chats_members.chat_id', '=', 'chats.id')
            ->select('chats.id', 'chats.name', 'chats.bio', 'chats.image', 'chats.status')
            ->get();
        $unreadChatsMesages = [];
        $chatData = [];

        
        $chats_ids = ChatsMembers::where('user_id', $userID)
        ->where('user_type', '0')
        ->pluck('chat_id')
        ->toArray();
    
        $user_Member_id = ChatsMembers::where('user_id', $userID)
            ->where('user_type', '0')
            ->whereIn('chat_id', $chats_ids)
            ->pluck('id')
            ->toArray();
    
        foreach ($chats as $chat) {
            $unreadChatsMesages[$chat->id] = ChatMessage::latest()->where('chat_id', $chat->id)
                ->where(function ($query) use ($user_Member_id) {
                    foreach ($user_Member_id as $id) {
                        $query->whereJsonDoesntContain('seen', [$id => '0']);
                    }
                })->select(['id', 'content', 'created_at', 'member_id'])
                ->get();
            
            $chatData[] = [
                'chat' => $chat,
                'lastMessage' => $chat->lastMessage->isEmpty() ? null : $chat->lastMessage[0],
                ];
            }
            // return $unreadChatsMesages ;
        return view('management.views.chat.index', compact('memberStudent', 'memberTeacher', 'memberStaff', 'chatData', 'userID', 'unreadChatsMesages'));
    }

    public function storeGroup(GroupRequest $request)
    {
        // return $request;
        try {

            DB::beginTransaction();

            $imagePath = '';

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(storage_path('images'), $imageName);
                $imagePath = 'images/' . $imageName;
            }else
            {
                $imageName = 'groupphoto.jpg';
                $imagePath = public_path('storage/chats/' . $imageName);
                if (!file_exists($imagePath)) {
                    $externalImageUrl = 'https://img.freepik.com/free-vector/people-communicating-via-social-media_74855-5551.jpg?w=1060&t=st=1723255648~exp=1723256248~hmac=4c5f6b224e970b85673a7c6ea63fc4afc26552557f47318d17e9c116484ccb02';
                    $imageContent = file_get_contents($externalImageUrl);
                    file_put_contents($imagePath, $imageContent);
                }
                $imagePath = 'storage/chats/' . $imageName;
            }

            $chat_id = DB::table('chats')->insertGetId([
                'admin_id' => $request->input('admin_id'),
                'name' => $request->input('name'),
                'bio' => $request->input('bio'),
                'image' => $imagePath,
            ]);

            $UserIdLogin = Auth::user()->id;

            $staffIds = $request->input('staff') ?: [];
            $staffIds[] = $UserIdLogin;

            // Ensure system boot that have ID 1 is included
            if (!in_array(1, $staffIds)) {
                $staffIds[] = 1;
            }
    
            foreach ($staffIds as $staffId) {
                $userId = $staffId;
                $userType = '0';
                // return $userId;
                DB::table('chats_members')->insert([
                    'chat_id' => $chat_id,
                    'user_id' => $userId,
                    'user_type' => $userType,
                    'is_admin' =>  $userId == Auth::guard('web')->user()->id ? 1 : 0, 
                ]);
            }

            $teachers = $request->input('teachers');
            if (is_array($teachers) && count($teachers) > 0) {
                foreach ($teachers as $teacherId) {
                    $userId = $teacherId;
                    $userType = '1';
                    DB::table('chats_members')->insert([
                        'chat_id' => $chat_id,
                        'user_id' => $userId,
                        'user_type' => $userType,
                        'is_admin' => 0,
                        
                    ]);
                }
            }

            $student = $request->input('students');
            if (is_array($student) && count($student) > 0) {
                foreach ($request->input('students') as $studentId) {
                    $userId = $studentId;
                    $userType = '2';
                    DB::table('chats_members')->insert([
                        'chat_id' => $chat_id,
                        'user_id' => $userId,
                        'user_type' => $userType,
                        'is_admin' => 0,
                    
                    ]);
                }
            }

            DB::commit();
            return chats::where('id',$chat_id)->first();
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
            // return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function loadGroupMessages($chatId)
    {
        $chatmembers = [];
        $Messages = [];
        $user_id = Auth::user();
        $userdata = User::where('id',$user_id->id)->first();
        $member_id = ChatsMembers::where('user_id', $user_id->id)
        ->where('user_type', '0')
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
            $s = null; // Initialize $s variable
            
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
        
            if ($userData) {
                $chatmembers[] = [
                    'id' => $userData->id,
                    'name' => $userData->name ?? $userData->first_name . ' ' . $userData->last_name,
                    'image' => $userData->image,
                    'user_type' => $member->user_type,
                    'memberid' => $s // Assign the scalar value directly
                ];
            }
        }
        
        
        

        foreach ($chats->messages as $message) {
            $arrayCovet = $message->seen;
            if (is_array($arrayCovet)) {
            if (!array_key_exists($member_id, $arrayCovet)) {
                $newSeen = $arrayCovet;
                $newSeen[$member_id] = '0';
                
                ChatMessage::where('id', $message->id)->update([
                    'seen'  => $newSeen
                ]);
                } else {
                if ($arrayCovet[$member_id] != '0') {
                    $newSeen = $arrayCovet;
                    $newSeen[$member_id] = '0';
                    
                ChatMessage::where('id', $message->id)->update([
                        'seen'  => $newSeen
                        ]);
                    }
                }
            }
        }


        return  response()->json(array(
            'Chat_details' => $Chat_details, 'Chat_members' => $Chat_members,
            'Chat_messages' => $Messages, 'chatId' => $chatId, 'chatmembers' => $chatmembers ,'memberid'=>$member_id,
            'userdata'=>$userdata , 'userType'=> 0 
        ));
    }




    public function sendMessage(SendMessageValidate $request)
    {
    try {

            $chat_id = $request->input('chat_id');
            $mangmentId = Auth::user();

            $chatId = ChatsMembers::select('id')
                ->where([
                    ['user_type', '0'],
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
            $chatMessage->user_type = 0;
            $chatMessage->user_id = Auth::user()->id;
            $chatMessage->created_at = now();
            $chatMessage->seen = $seenMessage;
            $chatMessage->save();
            return $chatMessage ;
        } catch (\Exception $e) {
            // Handle the exception
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function firebaseMessaging() {
        return response()->file('management/views/chat/firebasemessageing.js');
    }
    



    public function addmemberToGroup(Request $request)
    {
        try {
            $request->validate([
                'staffMember' => 'nullable|array',
                'teachersMember' => 'nullable|array',
                'studentsMember' => 'nullable|array',
            ]);
            $message= [];

            DB::beginTransaction();
            $chatmembers = [];
            $chat_id = $request->input('chat_id');



            $staffMembers = $request->input('staffMember');

            $UserIdLogin = Auth::guard('web')->user()->id;
            $staffMembers = $request->input('staffMember') ?? [];
            $staffIds[] = $UserIdLogin;

            foreach ($staffMembers as $staffId) {
                $userId = $staffId;
                $userType = '0';
                // return $userId;
                $newMember = DB::table('chats_members')->where([
                    'chat_id'   => $chat_id,
                    'user_id'   =>$userId,
                    'user_type' => '0',
                ])->first();
                if (!$newMember) {
                    DB::table('chats_members')->insert([
                        'chat_id'   => $chat_id,
                        'user_id'   => $userId,
                        'user_type' => '0',
                        'is_admin' => '0',
                        'deleted_at' => null,
                    ]);

                } else {
                    // User exists, update deleted_at to null
                    DB::table('chats_members')
                        ->where('id', $newMember->id)
                        ->update(['deleted_at' => null]);
                        $message = '~~~ already exists ~~~';
                }
            }
            $teachersMembers = $request->input('teachersMember');
            if (is_array($teachersMembers) && !empty($teachersMembers)) {
                foreach ($teachersMembers as $memberId) {
                    $userId = $memberId;
                    $newMember = DB::table('chats_members')->where([
                        'chat_id'   => $chat_id,
                        'user_id'   => $userId,
                        'user_type' => '1',
                    ])->first();

                    if (!$newMember) {
                        DB::table('chats_members')->insert([
                            'chat_id'   => $chat_id,
                            'user_id'   => $userId,
                            'user_type' => '1',
                            'deleted_at' => null,
                        ]);
                    } else {
                        // User exists, update deleted_at to null
                        DB::table('chats_members')
                            ->where('id', $newMember->id)
                            ->update(['deleted_at' => null]);
                            $message = '~~~ already exists ~~~';
                    }
                    $dataTeacher = Teacher::select('id', 'first_name', 'last_name', 'image')->where('id', $userId)->first();
                    $dataMember = ChatsMembers::select('id', 'chat_id', 'user_id', 'user_type')->where([['user_id', $dataTeacher->id], ['user_type', '1']])->first();
                    $dataMemberDetailesTeacher = [
                        "name" => $dataTeacher->first_name . '' . $dataTeacher->last_name,
                        "user_id" => $dataMember->user_id,
                        "image" => $dataTeacher->image,
                        "user_type" => $dataMember->user_type,
                        "member_id" => $dataMember->id,
                        "chat_id" => $dataMember->chat_id,
                    ];
                }
            }

            $studentsMembers = $request->input('studentsMembers');

            if (is_array($studentsMembers) && !empty($studentsMembers)) {
                foreach ($studentsMembers as $memberId) {
                    $userId = $memberId;
                    $existingMember = DB::table('chats_members')
                        ->where([
                            'chat_id'   => $chat_id,
                            'user_id'   => $userId,
                            'user_type' => '2',
                        ])->first();

                    if (!$existingMember) {
                        // User does not exist, insert new record
                        DB::table('chats_members')->insert([
                            'chat_id'   => $chat_id,
                            'user_id'   => $userId,
                            'user_type' => '2',
                            'deleted_at' => null, // Ensure deleted_at is always null for new records
                        ]);
                    } else {
                        // User exists, update deleted_at to null
                        DB::table('chats_members')
                            ->where('id', $existingMember->id)
                            ->update(['deleted_at' => null]);
                            $message = '~~~ already exists ~~~';
                        }
                    $dataStudent = Student::select('id', 'first_name', 'last_name', 'image')->where('id', $userId)->first();
                    $dataMember = ChatsMembers::select('id', 'chat_id', 'user_id', 'user_type')->where([['user_id', $dataStudent->id], ['user_type', '2']])->first();
                    $dataMemberDetailesStudent = [
                        "name" => $dataStudent->first_name . '' . $dataStudent->last_name,
                        "user_id" => $dataMember->user_id,
                        "image" => $dataStudent->image,
                        "user_type" => $dataMember->user_type,
                        "member_id" => $dataMember->id,
                        "chat_id" => $dataMember->chat_id,
                    ];
                }
            }

            $Chat_members = ChatsMembers::where('chat_id', $chat_id)->get();
            foreach ($Chat_members as $member) {
                $userData = null;
                $chatDetails = null; 
                if ($member->user_type == 0) {
                    $userData = User::where('id', $member->user_id)->first();
                    $chatDetails = ChatsMembers::where('user_id', $member->user_id)
                        ->where('chat_id', $chat_id)
                        ->first();
                } else if ($member->user_type == 1) {
                    $userData = Teacher::where('id', $member->user_id)->first();
                    $chatDetails = ChatsMembers::where('user_id', $member->user_id)
                    ->where('chat_id', $chat_id)
                    ->first();
            } else if ($member->user_type == 2) {
                $userData = Student::where('id', $member->user_id)->first();
                $chatDetails = ChatsMembers::where('user_id', $member->user_id)
                    ->where('chat_id', $chat_id)
                    ->first();
            }
        
            if ($userData) {
                $chatmembers[] = [
                    'id' => $userData->id,
                    'name' => $userData->name ?? $userData->first_name . ' ' . $userData->last_name,
                    'image' => $userData->image,
                    'user_type' => $member->user_type,
                    'memberid' => $chatDetails->id ,
                    'is_admin' => $chatDetails->is_admin 
                ];
            }
        }
            DB::commit();
        return  response()->json(array('chatmembers' => $chatmembers , 'message'=>$message ));
            // return back() ;
        } catch (\Exception $e) {
            DB::rollBack();
            return $e->getMessage();
        }
    }
    public function deleteMember(Request $request)
    {
        $chat_id = $request->input('chat_id');
        
        list($user_id, $user_type) = explode('-', $request->input('user_data'));
    
        $isAdmin = ChatsMembers::where('chat_id', $chat_id)
            ->where('user_id', $user_id)
            ->where('user_type', $user_type)
            ->select('is_admin')
            ->first();
    
        if ($isAdmin === null) {
            return back()->with('danger', 'User not found in chat');
        }
    
        if ($isAdmin->is_admin == 1) {
            return back()->with('danger', 'Cannot delete an admin user!');
        } else {
            ChatsMembers::where('chat_id', $chat_id)
                ->where('user_id', $user_id)
                ->where('user_type', $user_type)
                ->forceDelete();
            return back()->with('success', 'Member deleted successfully');
        }
    }

    public function makeAdmin(Request $request)
    {
        $chat_id = $request->input('chat_id');
        $user_id = $request->input('user_data');
        $user_type = "0" ;
    
         $isAdmin = ChatsMembers::where('chat_id', $chat_id)
            ->where('user_type', $user_type)
            ->where('user_id', $user_id)
            ->select('is_admin')
            ->first();
    
        if ($isAdmin == null) {
            return back()->with('danger', 'User not found in chat');
        }
    
        if ($isAdmin->is_admin == 1) {
            return back()->with('danger', 'Already an Owner user!');
        }else if ($isAdmin->is_admin == 2) {
            return back()->with('danger', 'Already an admin user!');
        }else if ($isAdmin->is_admin == 0) {
            $newadmin =ChatsMembers::where('chat_id', $chat_id)
                ->where('user_id', $user_id)
                ->where('user_type', $user_type)
                ->first();
            $newadmin->update(['is_admin'=> 2]);
                return back()->with('success', 'Make Admin successfully');
        }
    }
    

    public function leave(Request $request)
{
    $chat_id = $request->chat_id;
    $user_id = Auth::user()->id;
    
    ChatsMembers::where('chat_id', $chat_id)
        ->where('user_id', $user_id)
        ->forceDelete();
    
    $new_admin = ChatsMembers::where('chat_id', $chat_id)
        ->where('user_type', "0")
        ->first();
    
    if ($new_admin) {
        $new_admin->is_admin = 1; 
        $new_admin->save(); 
    }

    return back()->with('success', 'You left successfully!');
}


    public function destroy(Request $request)
    {
        $chat_id = $request->chat_id;
        Chats::where('id', $chat_id)
        ->forceDelete();
        return back()->with('success' , 'Chat deleted successfully !!') ;
    }

    public function getGroupDetails($id)
    {
        try {
            $chatDetails = DB::table('chats')->where('id', $id)->first();
            if (!$chatDetails) {
                return response()->json(['success' => false, 'message' => 'Group not found'], 404);
            }
            return response()->json([
                'success' => true,
                'group' => [
                    'name' => $chatDetails->name,
                    'bio' => $chatDetails->bio,
                    'image' => asset($chatDetails->image),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function editDetailesGroup(GroupEditRequest $request)
    {
        try {
            $chatId = $request->input('chat_id');
            $chatDetails = DB::table('chats')->where('id', $chatId)->first();

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images'), $imageName);
                $imagePath = 'images/' . $imageName;
            } else {
                $imagePath = $chatDetails->image;
            }

            DB::table('chats')->where('id', $chatId)->update([
                'name' => $request->input('name') ?? $chatDetails->name,
                'bio' => $request->input('bio') ?? $chatDetails->bio,
                'image' => $imagePath,
            ]);

            return response()->json(['success' => true, 'message' => 'Chat details updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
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
    
        
        public function isadmin($id)
        {
            $is_admin = ChatsMembers::where('user_id', Auth::user()->id)
                ->where('chat_id', $id)
                ->select('is_admin')
                ->first();
                
            $SuperAdmin = Chats::where('id', $id)
                ->select('admin_id')
                ->first();
        
            if ($is_admin && $is_admin->is_admin === 1 || $is_admin->is_admin === 2) {
                if ($SuperAdmin && $SuperAdmin->admin_id == Auth::user()->id) {
                    return response()->json(['isAdmin' => true, 'isSuperAdmin' => true ,'chat_id' => $id ]);
                }
                return response()->json(['isAdmin' => true, 'isSuperAdmin' => false ,'chat_id' => $id]);
            }
        
            return response()->json(['isAdmin' => false, 'isSuperAdmin' => false ,'chat_id' => $id]);
        }
        

        public function messageseen(Request $request)
        {
        try {
            $chatId = $request->input('chatId');
            $user_id = $request->input('user_id');
            $chats = chats::find($chatId);
            $member_id = ChatsMembers::where('user_id', $user_id)
                        ->where('user_type', '0')
                        ->where('chat_id', $chatId)
                        ->select('id')->first()->id;
            foreach ($chats->messages as $message) {
                $arrayCovet = $message->seen;
                if (is_array($arrayCovet)) {
                if (!array_key_exists($member_id, $arrayCovet)) {
                    $newSeen = $arrayCovet;
                    $newSeen[$member_id] = '0';
                    
                    ChatMessage::where('id', $message->id)->update([
                        'seen'  => $newSeen
                    ]);
                    } else {
                    if ($arrayCovet[$member_id] != '0') {
                        $newSeen = $arrayCovet;
                        $newSeen[$member_id] = '0';
                        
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
        public function savetoken(Request $req)
        {
            $input =$req->all() ;
            return response()->json($input);
        }


}
