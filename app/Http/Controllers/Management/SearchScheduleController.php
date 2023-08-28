<?php

namespace App\Http\Controllers\Management;
use App\Models\UserCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Teacher;

class SearchScheduleController extends Controller
{

    public function index()
    {
        $teachercategory = UserCategory::where('type','1')->get();



        return view('management.views.searchschedule.index',compact('teachercategory'));
    }

    public function request_schedule()
    {
        return view('management.views.searchschedule.reqsched');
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
        $teachercategory = UserCategory::where('type', '1')->get();
        if(collect($category_selected)->contains('all')) {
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
        


        return view('management.views.searchschedule.result_search', compact('from','to', 'teachers','category_selected','teachercategory'));

    }


}
