<?php
namespace App\Http\Controllers\Management;
use Carbon\Carbon;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(){
      return view('management.views.chat.index');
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
        ]);

        DB::beginTransaction();

        $imagePath = '';

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
            $imagePath = 'images/' . $imageName;
        }

        DB::table('chats')->insert([
            'admin_id' => $request->input('admin_id'),
            'name' => $request->input('name'),
            'bio' => $request->input('bio'),
            'image' => $imagePath,
        ]);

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
