<?php

namespace App\Http\Controllers;

use DateTime;
use DateTimeZone;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;

class ApiBaseController extends Controller
{
    public function sendResponse($result, $code = 200)
    {
        return response()->json(["data" => $result, "status" => $code]);
    }
    public function uploadFile($file, $path)
    {
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs($path, $fileName, 'public');
        return $path . '/' . $fileName;
    }

    function convertTimeToUTCzone($str, $userTimezone, $format = 'Y-m-d H:i')
    {

        $new_str = new DateTime($str, new DateTimeZone($userTimezone));
        $new_str->setTimeZone(new DateTimeZone('UTC'));
        return $new_str->format($format);
    }

    public function getImage($name)
    {
        $imagePath = base_path('uploads/images/' . $name);
        return response()->file($imagePath);
    }

    public function paginate($resource, Request $request, Builder $query, $num_per_page = 10)
    {
        if ($request->paginate == 'false') {
            return $resource->collection($query->get());
        } else {
            "here";
            return $collection = $query->paginate($num_per_page);
            $collection->appends($request->all());
            return $collection;
        }
    }

    protected function respondWithToken($token, $user)
    {
        return response()->json([

            'access_token' => $token,
            'token_type' => 'bearer',
            // 'expires_in' => auth()->factory()->getTTL() * 60,
            'user' => $user,
        ]);
    }
}
