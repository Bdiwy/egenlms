<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use App\Models\Libirary;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LibraryController extends Controller
{
    public function index(Request $request){
        // Check if the 'category' parameter is provided in the URL
        $category = $request->query('filter');

        // Fetch posts based on the category if it's provided
        if ($category) {
            $posts = Libirary::where([['kind', $category],['category_id','!=',null]])->paginate(100);
        } else {
            $posts = Libirary::where('category_id', '!=', null)->paginate(100);
        }

        $categories = Libirary::select('id','name')->where('category_id', null)->get();
        return view('management.views.library.index',compact('posts', 'category','categories'));
    }

    public function create(){
        return view('management.views.library.create');
    }

    public function store (Request $request) {

        if($request->type_id == '1') {
            // is category
            $request->validate([
                'name' => 'required|string',
            ]);

            Libirary::create([
                'name' => $request->name,
                'type' => 'category',
                'user_id' => Auth::guard('admin')->user()->id,

                'kind'  => '0'

            ]);
            session()->flash('success', 'Add Successfully');
            return redirect()->back();
        }


        if($request->type_id == '2') {
            // is material
        }

        session()->flash('danger', 'Bad enteries');
        return redirect()->back();

    }

}
