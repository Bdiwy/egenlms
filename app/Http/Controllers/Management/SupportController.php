<?php

namespace App\Http\Controllers\Management;

use Validator;
use App\Models\Role;
use App\Models\User;
use App\Models\Attachement;
use App\Models\Support;
use App\Models\Trial;
use App\Models\Permission;
use Illuminate\Http\Request;
use App\Models\passwordsUpdate;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

use function Pest\Laravel\json;

class SupportController extends Controller
{
    private $resources = 'supports';
    private $resource = [
        'route' => 'management.supports',
        'view' => "supports",
        'icon' => "user-secret",
        'title' => "Support",
        'action' => "",
        'header' => "Supports"
    ];
    public function show_issues($id)
    {
        $support = Http::get('http://127.0.0.1:8000/api/show/' . $id);
        return view('management.views.supports.show', compact('support'));
    }
    public function index(Request $request)
    {
        $resource = $this->resource;
        try {
            $response = Http::get('http://127.0.0.1:8000/api/get_req');
            if ($response->successful()) {
                $datas = [];
                $data = $response->json();
                $domain = request()->getHttpHost();
                foreach ($data as $dat) {

                    if ($dat['domin'] == $domain) {
                        $datas[] = $dat;
                    }
                }
                return view('management.views.' . $this->resources . '.index', compact('datas', 'resource'));
            } else {
                return response()->json(['error' => 'Failed to fetch data from the other project'], $response->status());
            }
        } catch (\Exception $e) {
            // Handle exceptions
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    // public function dis_index(Request $request)
    // {
    //     $resource = $this->resource;
    //     try {
    //         $response = Http::get('http://127.0.0.1:8000/api/get_req');
    //         if ($response->successful()) {
    //             $datas = [];
    //             $data = $response->json();
    //             $domain = request()->getHttpHost();
    //             foreach ($data as $dat) {
    //                 if ($dat['domin'] == $domain) {
    //                     $datas[] = $dat;
    //                 }
    //             }
    //             return view('management.views.' . $this->resources . '.index', compact('datas', 'resource'));
    //         } else {
    //             return response()->json(['error' => 'Failed to fetch data from the other project'], $response->status());
    //         }
    //     } catch (\Exception $e) {
    //         // Handle exceptions
    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }
    public function discussion($id)
    {

        return view('management.views.supports.disccusion',compact('id'));
    }
    public function discussion_store(Request $request,$id)
    {
        $data = $request->all();
        try {
            // Create the HTTP POST request
            $response = Http::post('http://127.0.0.1:8000/api/discussion/'.$id, $data);
            // Handle the response as needed
            if ($response['status'] == 1) {
                session()->flash('success', "Data Return successfully");
                return redirect()->back();
            } else {
                session()->flash('danger', "Error Return data");
                return redirect()->back();
            }
        } catch (\Exception $e) {
            // Handle exceptions
            return response()->json([
                'Line' => $e->getLine(),
                'file' => $e->getFile(),
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function update_id($id)
    {
        // Create the HTTP POST request
        $support = Http::post('http://127.0.0.1:8000/api/update_data/' . $id);
        // return $support['id'];
        return view('management.views.supports.edit', compact('support'));
        // return 1;
    }
    public function store(Request $request)
    {
        $data = $request->all();
        // attachment_urls
        if ($request->hasFile('attachment')) {
            foreach ($request->file('attachment') as $file) {
                $filename = $file->getClientOriginalName();
                $path = $file->storeAs('issuse', $filename, 'public');
                // Save each uploaded file to the database
                $domain = request()->getSchemeAndHttpHost();
                $url = $domain . '/storage/' . $path;
                // Add the URL to the data array
                $data['attachment_urls'][] = $url; // assuming 'attachment_urls' is the key for URLs
                Attachement::create(['path' => $path]);
            }
        }
        try {
            // Create the HTTP POST request
            $response = Http::post('http://127.0.0.1:8000/api/get_data', $data);
            // Handle the response as needed
            if ($response['status'] == 1) {
                session()->flash('success', "Data sent successfully");
                return redirect()->route('management.supports.index');
            } else {
                session()->flash('danger', "Error adding data");
                return redirect()->route('management.supports.index');
            }
        } catch (\Exception $e) {
            // Handle exceptions
            return response()->json([
                'Line' => $e->getLine(),
                'file' => $e->getFile(),
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function deleteImage($id)
    {
        $support = Http::post('http://127.0.0.1:8000/api/delete_image/' . $id);
        return redirect()->back();
    }
    public function deleteMessage($id)
    {

        $support = Http::post('http://127.0.0.1:8000/api/delete_message/' . $id);
        // return $support;
        return redirect()->back();
    }
    public function forms_update(Request $request, $id)
    {
        $data = $request->all();
        // attachment_urls
        if ($request->hasFile('attachment')) {
            foreach ($request->file('attachment') as $file) {
                $filename = $file->getClientOriginalName();
                $path = $file->storeAs('issuse', $filename, 'public');
                // Save each uploaded file to the database
                $domain = request()->getSchemeAndHttpHost();
                $url = $domain . '/storage/' . $path;
                // Add the URL to the data array
                $data['attachment_urls'][] = $url; // assuming 'attachment_urls' is the key for URLs
                Attachement::create(['path' => $path]);
            }
        }
        try {
            $response = Http::post('http://127.0.0.1:8000/api/form_update/' . $id, $data);
            // return $response;
            // Handle the response as needed
            if ($response['status'] == 1) {
                session()->flash('success', "Data Updated");
                return redirect()->route('management.supports.index');
            } else {
                session()->flash('danger', "Error Updating");
                return redirect()->route('management.supports.index');
            }
        } catch (\Exception $e) {
            // Handle exceptions
            return response()->json([
                'Line' => $e->getLine(),
                'file' => $e->getFile(),
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function create()
    {
        $resource = $this->resource;
        $resource['action'] = 'Create';
        // $roles =  Role::where([['name', '!=', 'developer'], ['name', '!=', 'owner']])->with('permissions')->get();
        $roles =  Role::where([['name', '!=', 'developer'], ['name', '!=', 'owner']])->get();
        // $permisions = Permission::orderBy('id', 'ASC')->get();
        return view('management.views.' . $this->resources . '.create', compact('resource', 'roles'));
    }
    public function addpermission($id)
    {
        // return $roles =  Role::where([['name', '!=', 'developer'], ['name', '!=', 'owner']])->with('permissions')->get();
        $roles =  Permission::with('options')->whereNull('section_id')->get();
        $resource = $this->resource;
        $item = User::with('roles', 'permissions')->findOrFail($id);

        return view('management.views.' . $this->resources . '.permissions', compact('roles', 'resource', 'item'));
    }
    public function addpermissionstore(Request $request)
    {
        // return $request;
        $request->validate([
            'userID' => 'required',
            'permisions' => 'required|array|min:1'
        ]);
        $id = $request->userID;
        $item = User::find($id);
        $item->syncPermissions($request->permisions);
        session()->flash('success', "Edit permissions successfully");
        return redirect()->route($this->resource['route'] . '.index');
    }
    public function show($id)
    {
        $data = User::findOrFail($id);
        $resource = $this->resource;
        $resource['action'] = 'Show';
        return view('management.views.' . $this->resources . '.show', compact('data', 'resource'));
    }


    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $item = User::with('roles', 'permissions')->findOrFail($id);
        $roles =  Role::where([['name', '!=', 'developer'], ['name', '!=', 'owner']])->get();
        $permisions = Permission::orderBy('id', 'ASC')->get();

        return view('management.views.' . $this->resources . '.edit', compact('item', 'roles', 'permisions', 'resource'));
    }
    public function editOwner($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $item = User::findOrFail($id);
        return view('management.views.' . $this->resources . '.changeowner', compact('item', 'resource'));
    }


    public function updateOwner(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'username' => 'required|string|unique:users,username,' . $id,
            'password' => 'nullable|min:6',
            'phone' => 'required',
        ]);


        $item = User::find($id);

        $item->update([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => $request->password,
            'phone' => $request->phone,
            'image' => "https://ui-avatars.com/api/?name=" . $request->name . "&background=random&rounded=true&bold=true&uppercase=true",
            'salary' => "0",
            'ownerstatus' => '1'

        ]);

        session()->flash('success', "Update successfully");
        return redirect()->back();
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'username' => 'required|string|unique:users,username,' . $id,
            'password' => 'nullable|min:6',
            'role' => 'required',
            'phone' => 'required',
            'status' => 'required',
            'salary' => 'required',

        ]);


        $item = User::find($id);

        $item->update([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => $request->password,
            'phone' => $request->phone,
            'status' => $request->status,
            'image' => "https://ui-avatars.com/api/?name=" . $request->name . "&background=random&rounded=true&bold=true&uppercase=true",
            'salary' => $request->salary


        ]);
        $item->roles()->sync($request->role);
        // $item->syncPermissions($request->permisions);

        session()->flash('success', "Update successfully");
        return redirect()->route($this->resource['route'] . '.index');
    }


    public function destroy($id)
    {
        $item = User::findOrFail($id);
        if (strpos($item->image, '/uploads/') !== false) {
            $image = str_replace(asset('') . 'storage/', '', $item->image);
            Storage::disk('public')->delete($image);
        }
        $item->delete();
        session()->flash('success', "Deleted successfully");
        return redirect()->route($this->resource['route'] . '.index');
    }

    public function multiDelete()
    {
        foreach (\request('checked') as $id) {
            $item = User::findOrFail($id);
            if (strpos($item->image, '/uploads/') !== false) {
                $image = str_replace(asset('') . 'storage/', '', $item->image);
                Storage::disk('public')->delete($image);
            }
            $item->delete();
        }

        session()->flash('success', __('dashboard.deleted'));
        return redirect()->route($this->resource['route'] . '.index');
    }

    public function search(Request $request)
    {
        $resource = $this->resource;
        $data = User::where('name', 'LIKE', '%' . $request->text . '%')
            ->orWhere('email', 'LIKE', '%' . $request->text . '%')
            ->orWhere('role', 'LIKE', '%' . $request->text . '%')
            ->orWhere('city', 'LIKE', '%' . $request->text . '%')
            ->orWhere('country', 'LIKE', '%' . $request->text . '%')
            ->orWhere('timezone', 'LIKE', '%' . $request->text . '%')
            ->paginate(10);
        return view('management.views.' . $this->resources . '.index', compact('data', 'resource'));
    }
}
