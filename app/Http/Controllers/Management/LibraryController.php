<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use App\Models\Libirary;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LibraryController extends Controller
{
    public function index(Request $request){
        // Check if the 'category' parameter is provided in the URL
        $category = $request->query('filter');

        // Fetch posts based on the category if it's provided
        if ($category) {
            $posts = Libirary::where([['kind', $category],['category_id','!=',null]])->paginate(100);
        } else {
            $posts = Libirary::paginate(100);
        }

        return view('management.views.library.index',compact('posts', 'category'));
    }

    public function create(){
        return view('management.views.library.create');
    }
}
