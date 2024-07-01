<?php

namespace App\Http\Controllers\API\Management;

use App\Models\Setting;
use App\Models\WhatsappReviews;
use App\Models\Student;
use App\Models\Teacher;
use App\Http\Controllers\ApiBaseController;

class HomeController extends ApiBaseController
{
    public function __construct()
    {
    }

    public function whatsappReviews()
    {

        $whatsapp_reviews = WhatsappReviews::select('id', 'user_id', 'user_type')->get();

        foreach ($whatsapp_reviews as $review) {
            switch ($review->user_type) {
                case 0:
                    $user = Student::select('id', 'group_id', 'group_name', 'phone')->find($review->user_id);
                    break;
                case 1:
                    $user = Teacher::select('id', 'group_id', 'group_name', 'phone')->find($review->user_id);
                    break;

                case 2:
                    $user = Setting::select('id', 'group_id', 'group_name')->find($review->user_id);
                    break;

                default:
                    $user = Student::select('id', 'group_id', 'group_name', 'phone')->find($review->user_id);
            }

            if (!is_null($user) and !($user instanceof Student)) {
                if (!is_null($user->group_name)) {
                    $groupID = $this->getGroupId($user->group_name, $user->phone);
                    $data = [
                        "group_id" => $groupID
                    ];
                } else {
                    $data = [
                        "group_id" => null
                    ];
                }
                $user->update($data);
            }
            $review->forceDelete();
        }

        return response()->json(["status" => true]);
    }
}
