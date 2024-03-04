<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Conflicts;
use Illuminate\Http\Request;

class ConflictContrller extends Controller
{
    public function index($status) {
        if (!is_null($status)) {
            if ($status == 3) {
                $conflicts = Conflicts::paginate(50);
                $titleOfTable = "All Conflicts Table";
            } else {
                $conflicts = Conflicts::with('conflicting_member_course', 'existing_member_course')->where('status', $status)->orderBy('id', 'ASC')->paginate(50);
                if ($status == 0) {
                    $titleOfTable = "Unresolved Conflicts Table";
                } else if ($status == 1) {
                    $titleOfTable = "Resolved Conflicts Table";
                } else if ($status == 2) {
                    $titleOfTable = "Ingnored Conflicts Table";
                }
            }

        }

        return view('management.views.conflicts.index', compact('conflicts', 'titleOfTable'));
    }
}
