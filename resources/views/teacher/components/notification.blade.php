<li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
        data-bs-auto-close="outside" aria-expanded="false">
        <i class="bx bx-bell bx-sm"></i>
        @php
            $timezone = Auth::guard('teacher')->user()->timezone;
             // it is Gemeni Code
            $today = Carbon\Carbon::today(); // Use Carbon for clear date handling
            $requesty_classes = App\Models\Cancel_request::where('to_user', Auth::guard('teacher')->user()->id)
                ->orWhere('user_id', Auth::guard('teacher')->user()->id)
                ->whereExists(function ($query) use ($today) {
                    $query
                        ->selectRaw(1)
                        ->from('member_course_details')
                        ->whereColumn('member_course_details.id', 'cancel_requests.class_id');
                })
                ->where(function ($query) use ($today) {
                    // Handle both '0' and non-'0' status within the same day
                    $query->where('status', '0');
                    $query->orWhere(function ($subQuery) use ($today) {
                        $subQuery->where('status', '!=', '0')->whereDate('updated_at','>=', $today); // Filter non-'0' by created date
                    });
                });
                

        @endphp

        @if ($requesty_classes->count() > 0)
            <span class="badge bg-danger rounded-pill badge-notifications">{{ $requesty_classes->count() }}</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end py-0">
        <li class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">Notification</h5>
                <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip"
                    data-bs-placement="top" title="Mark all as read"><i class="bx fs-4 bx-envelope-open"></i></a>
            </div>
        </li>
        @foreach ($requesty_classes->get() as $reqy)
            @php
                $ssy = App\Models\MemberCourseDetails::select('student_id')->find($reqy->class_id);
            @endphp
            @if (!is_null($ssy))
                <li class="dropdown-notifications-list scrollable-container">
                    <ul class="list-group list-group-flush">

                        <li class="list-group-item list-group-item-action dropdown-notifications-item">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar">
                                        <span class="avatar-initial rounded-circle bg-label-danger">CQ</span>
                                        {{-- <img src="../../assets/img/avatars/2.png" alt class="w-px-40 h-auto rounded-circle" /> --}}
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Cancel request</h6>

                                    <p class="mb-0">Session with ({{ student_name($ssy->student_id) }})</p>
                                    <p class="mb-0">
                                        @if ($reqy->status == '0')
                                            <span class="badge bg-primary">PENDING</span>
                                        @elseif($reqy->status == '1')
                                            <span class="badge bg-success">Accepted</span>
                                        @elseif($reqy->status == '2')
                                            <span class="badge bg-danger">rejected</span>
                                            <div>{{ $reqy->message }}</div>
                                        @endif
                                    </p>
                                    <small class="text-muted">{{ $reqy->updated_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </li>
                    </ul>
                </li>
            @endif
        @endforeach
        <li class="dropdown-menu-footer border-top">
            <a href="javascript:void(0);" class="dropdown-item d-flex justify-content-center p-3">
                {{-- View all notifications --}}
            </a>
        </li>
    </ul>
</li>
