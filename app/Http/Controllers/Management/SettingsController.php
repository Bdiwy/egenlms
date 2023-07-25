<?php

namespace App\Http\Controllers\Management;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SettingsController extends Controller
{
    private $resources = 'Settings';
    private $resource = [
        'route' => 'management.system-information',
        'view' => "settings",
        'header' => "System settings"
    ];
    public function index()
    {
        
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $resource = $this->resource;
        
        $item = Setting::first();

        return view('management.views.settings.index',compact(
            'resource','item'
        ));
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
