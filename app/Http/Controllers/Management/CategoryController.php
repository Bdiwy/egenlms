<?php

namespace App\Http\Controllers\Management;
use App\Http\Controllers\Controller;

use App\Models\Category; 
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    private $resources = 'category';
    private $resource = [
        'route' => 'management.category',
        'view' => "students",
        'title' => "Families Category",
        'action' => "",
        'header' => "Families Category"
    ];

    public function students()
    {
        $data = Category::orderBy('id', 'DESC')->paginate(10);
        $resource = $this->resource;
        return view('management.views.category.students',compact('data', 'resource'));
    }

    

    public function create(Request $request)
    {
        $resource = $this->resource;
        $resource['action'] = 'Create';
        $date = Category::count();
        $resource = $this->resource;
        return redirect()->back();
    }

    public function store(Request $request)
    {
        // $resource = $this->resource;
        // $resource['action'] = 'Create';
        // $date = Category::count();
        // $resource = $this->resource;
        
        return redirect()->back();
    }

    public function show($id)
    {
        $item = Category::findOrFail($id);
        return response()->json($item);
    }

    public function update(Request $request, $id)
    {
        $item = Category::findOrFail($id);
        $item->update($request->all());
        return response()->json($item, 200);
    }

    public function destroy($id)
    {
        $item = Category::findOrFail($id);
        $item->delete();
        // return redirect()->route('management.views.category.students')->with('success','Company has been deleted successfully');
        return response()->json(null, 204);
    }
}
