<?php
namespace App\Http\Controllers\Management;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Chats;

use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
      $userID = Auth::guard('web')->id();
      $memberStudent = FamilyMembers::select('id', 'name')->get();
      $memberTeacher = Teacher::select('id', 'first_name', 'last_name')->get();
      $memberStaff = User::select('id', 'name')->get();
      $chat = DB::table('chats_members')
      ->join('chats', 'chats_members.chat_id', '=', 'chats.id')
      ->select('chats.id', 'chats.name', 'chats.bio', 'chats.image', 'chats.status')
      ->where('chats_members.user_id', $userID)
      ->get();

      return view('management.views.chat.index', compact('memberStudent', 'memberTeacher', 'memberStaff', 'chat'));
    }

    public function createGroup()
    {
      return view('management.views.chat.createGroup');
    }


  public function storeGroup(Request $request)
  {
        try {
            $request->validate([
                'name' => 'required',
                'bio' => 'required',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'staff' => 'nullable|array',
                'teachers' => 'required|array',
                'students' => 'required|array',
            ]);

            DB::beginTransaction();

            $imagePath = '';

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images'), $imageName);
                $imagePath = 'images/' . $imageName;
            }

            $chat_id = DB::table('chats')->insertGetId([
                'admin_id' => $request->input('admin_id'),
                'name' => $request->input('name'),
                'bio' => $request->input('bio'),
                'image' => $imagePath,
            ]);

            $UserIdLogin = Auth::guard('web')->user()->id;

            $staffIds = $request->input('staff') ?: [];
            $staffIds[] = $UserIdLogin; // إضافة معرف المستخدم الحالي إلى القائمة
    
            foreach ($staffIds as $staffId) {
                $userId = $staffId;
                $userType = ($userId == $UserIdLogin) ? '0' : '1';
    
                DB::table('chats_members')->insert([
                    'chat_id' => $chat_id,
                    'user_id' => $userId,
                    'user_type' => $userType,
                ]);
            }
            


            foreach ($request->input('teachers') as $teacherId){
              $userId = $teacherId;
              $userType = '1';
              DB::table('chats_members')->insert([
                'chat_id' => $chat_id,
                'user_id' => $userId,
                'user_type' => $userType,
            ]);
            }
            foreach ($request->input('students') as $studentId){
              $userId = $studentId;
              $userType = '2';
              DB::table('chats_members')->insert([
                'chat_id' => $chat_id,
                'user_id' => $userId,
                'user_type' => $userType,
            ]);
            }
            DB::commit();

            return redirect()->route('management.chat');
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
        }
  }

public function storeMessage(Request $request)
{
    try {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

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
        $chatMessage->parent_id = $userId; 
        $chatMessage->chat_id = $validatedData['chat_id'];
        $chatMessage->content = $contentData;
        $chatMessage->created_at = now();

        $chatMessage->save();

        return response()->json($chatMessage, 201);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}    

}
