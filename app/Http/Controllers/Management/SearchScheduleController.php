<?php

namespace App\Http\Controllers\Management;

use App\Models\UserCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Teacher;

class SearchScheduleController extends Controller
{

    public function index()
    {
        $teachercategory = UserCategory::where('type', '1')->get();
        return view('management.views.searchschedule.index', compact('teachercategory'));
    }

    public function request_schedule()
    {
        $courses = Course::select('id', 'name')->get();
        // $teachers = Teacher::select('id','first_name','last_name')->get();
        $teachercategory = UserCategory::where('type', '1')->get();

        return view('management.views.searchschedule.reqsched', compact('courses', 'teachercategory'));
    }

    public function search_available_teacher(Request $request)
    {
        $request->validate([
            'from' => 'required',
            'to' => 'required',
            'category_selected' => 'required|array|min:1',
        ]);

        $from = $request->from;
        $to = $request->to;
        $category_selected = $request->category_selected;
        $teachercategory = UserCategory::where([['status', 'Active'], ['type', '1']])->get();
        if (collect($category_selected)->contains('all')) {
            $teachers = Teacher::select('id', 'last_name', 'first_name')->where('status', 'Active')->get();
        } else {
            $categories_members = UserCategory::whereIn('id', $category_selected)->get();
            $uniqueMemberIds  = [];
            foreach ($categories_members as $oneCat) {
                $memberIds = json_decode($oneCat->members); // Assuming members are stored as a JSON array
                $uniqueMemberIds = array_merge($uniqueMemberIds, $memberIds);
            }
            $finalUniqueMemberIds = array_values(array_unique($uniqueMemberIds));

            $teachers = Teacher::select('id', 'last_name', 'first_name')->whereIn('id', $finalUniqueMemberIds)->get();
        }

        return view('management.views.searchschedule.result_search', compact('from', 'to', 'teachers', 'category_selected', 'teachercategory'));
    }

    public function search_in_category_teacher(Request $request)
    {
        $category_selected = $request->category;
        $teachercategory = UserCategory::where([['status', 'Active'], ['type', '1']])->get();
        if (empty($category_selected)) {
            $oo = "<tr>
                        <td colspan='3'>
                            <div class='alert alert-info'>Select categories to send request</div>
                        </td>
                    </tr>";
            return response()->json([
                'msg'       => $oo,
                'status'    => 1
            ]);
        }
        if (collect($category_selected)->contains('all')) {
            $teachers = Teacher::select('id', 'last_name', 'first_name')->where('status', 'Active')->get();
        } else {
            $categories_members = UserCategory::whereIn('id', $category_selected)->get();
            $uniqueMemberIds  = [];
            foreach ($categories_members as $oneCat) {
                $memberIds = json_decode($oneCat->members); // Assuming members are stored as a JSON array
                $uniqueMemberIds = array_merge($uniqueMemberIds, $memberIds);
            }
            $finalUniqueMemberIds = array_values(array_unique($uniqueMemberIds));

            $teachers = Teacher::select('id', 'last_name', 'first_name')->whereIn('id', $finalUniqueMemberIds)->get();
        }
        $dd = '';


        $counter = 1;
        foreach ($teachers as $key => $teacher) {

            $dd .= "<tr>
                        <td>" . $counter++ . " </td>
                        <td><input class='form-check-input permision_input me-1' id='sdasdasdas" . $key . "'
                                type='checkbox'><label for='sdasdasdas" . $key . "'> Select</label></td>
                        <td>" . $teacher['first_name'] . ' ' . $teacher['last_name'] . "</td>
                    </tr>";
        }
        return response()->json([
            'msg'       => $dd,
            'status'    => 1
        ]);
    }
}
