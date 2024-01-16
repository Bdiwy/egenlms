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
                'user_id' => Auth::user()->id,

                'kind'  => '0'

            ]);
            session()->flash('success', 'Add Successfullyaa');
            return redirect()->back();
        }


        if($request->type_id == '2') {
            // is material
            $request->validate([
                'name' => 'required|string',
                "type"  => 'required|numeric',
                "category_id"  => 'required|numeric',
                "file"  => 'required',
                "thumbnail" => 'required',
            ]);
            if($request->type == 5)
            {
              $filename = $request->file;
            }
            else
            {
              $filename = $this->uploadFile($request->file, 'library');
            }
            $thumbnail = $this->uploadFile($request->thumbnail, 'library');

            // $filename = $this->uploadFile(request()->file('file'), 'library');
            // $thumbnail = $this->uploadFile(request()->file('thumbnail'), 'library');
        

            Libirary::create([
                'name' => $request->name,
                'type' => 'material',
                'category_id' => $request->category_id,
                'user_id' => Auth::user()->id,
                'file'  => $filename ,
                'thumbnail' => $thumbnail,
                'kind'  => $request->type,

            ]);
            session()->flash('success', 'Add Successfully');
            return redirect()->back();

        }

        session()->flash('danger', 'Bad enteries');
        return redirect()->back();

    }

    public function destroy ($id) {

        $lib = Libirary::find($id)->delete();
        if ($lib) {
            session()->flash('success', "Deleted successfully");
            return redirect()->back();
        } else {
            session()->flash('danger', "Error try again");
            return redirect()->back();
        }

    }

}
