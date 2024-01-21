<?php

namespace App\Http\Controllers\API\Student;

use App\Models\Country;
use App\Models\Student;
use App\Models\NewRequest;
use App\Models\ChatMessage;
use App\Models\MessageSeen;
use App\Models\ChatsMembers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\ApiBaseController;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

class AuthController extends ApiBaseController
{
  public function __construct()
  {
    $this->middleware('auth:student-api', ['except' => ['login', 'register']]);
  }


  public function me()
  {
    $user = Auth::guard('student-api')->user();
    $data = array('user' => $user);
    return $this->sendResponse($data, 200);
  }

  public function login(Request $request)
  {
    $validation = Validator::make($request->all(), [
      'user_name' => ['required', 'string'],
      'password' => ['required', 'string'],
    ]);
    if ($validation->fails()) {
      return response()->json($validation->errors(), 422);
    }

    $credentials = $request->only('user_name', 'password');

    try {
      if (!$token = Auth::guard('student-api')->attempt($credentials)) {
        return $data = $this->sendResponse('Login credentials are invalid.', 400);
        // return response()->json([
        // 	'success' => false,
        // 	'message' => 'Login credentials are invalid.',
        // ], 400);
      }
      $user = Auth::guard('student-api')->user();
    } catch (JWTException $e) {
      // return $credentials;
      return $data = $this->sendResponse('Could not create token.', 500);
      // return response()->json([
      //     	'success' => false,
      //     	'message' => 'Could not create token.',
      //     ], 500);
    }
    //Token created, return with success response and jwt token
    // $user['country'] = full_address($user['city'], $user['country']);
    $user['country'] = Country::select('name')->find($user['country'])->name;
    $user['privacy'] = route('student.privacy');
    $data =  $this->respondWithToken($token, $user);
    return $this->sendResponse($data, 200);
  }



  public function register(Request $request)
  {
    $request->validate([
      "first_name" => "required|string|max:255",
      "last_name" => "required|string|max:255",
      "country" => "required",
      "phone" => "required",
      'email' => 'required|email',
    ]);
    $inputs = $request->only(["first_name", "last_name", "country", "phone", "email"]);
    $newUser = NewRequest::create($inputs);

    if ($newUser) {

      return response()->json([
        'msg' => 'Submitted successfully, We are currently processing your information.',
        'status' => 1
      ]);
    } else {
      return response()->json([
        'msg' => 'Something is wrong, please try again later',
        'status' => 0
      ]);
    }
  }
  public function logout()
  {
    Auth::guard('student-api')->logout();
    // Auth::logout();
    return response()->json([
      'message' => 'Successfully logged out',
    ]);
  }

  public function refresh()
  {
    return response()->json([
      'user' => Auth::user(),
      'authorisation' => [
        'token' => Auth::refresh(),
        'type' => 'bearer',
      ]
    ]);
  }



  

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

          $statusMessage = new MessageSeen();
          $statusMessage->parent_id = $userId;
          $statusMessage->messaeg_id = $chatMessage->id;
  
          $statusMessage->save();
  
          return response()->json($chatMessage, 201);
      } catch (\Exception $e) {
          return response()->json(['error' => $e->getMessage()], 500);
      }
  }
  
  public function changeStatusSeen(Request $request, string $id)
  {
      try {
          $status = MessageSeen::where('messaeg_id', $id)->firstOrFail();
          $status->seen = 1;
          $status->save();

          return response()->json(['message' => 'Status updated successfully'], 200);
      } catch (\Exception $e) {
          return response()->json(['error' => $e->getMessage()], 500);
      }
  }


}
