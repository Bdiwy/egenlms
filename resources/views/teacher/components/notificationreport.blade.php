<li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
       data-bs-auto-close="outside" aria-expanded="false">
        <i class="fa-solid fa-reply"></i>
        @php
            $timezone = Auth::guard('teacher')->user()->timezone;
             // it is Gemeni Code
            $today = Carbon\Carbon::today(); // Use Carbon for clear date handling
            $requesty_classes = App\Models\StudentProgress::where('teacher_id', Auth::guard('teacher')->user()->id)->where('seen',0);
             $final_requests = [];
            foreach ($requesty_classes->get() as $request) {
                if (($request->seen == 0)) {
                    $final_requests[] = $request;
                }
            }
        @endphp
        @if (count($final_requests) > 0)
            <span class="badge bg-danger rounded-pill badge-notifications">{{ count($final_requests) }}</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end py-0">
        <li class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">Notification</h5>

            </div>
        </li>
        @foreach ($final_requests as $reqy)
            <li class="dropdown-notifications-list scrollable-container">
                    <ul class="list-group list-group-flush">

                        <li class="list-group-item list-group-item-action dropdown-notifications-item">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar">
                                        <span class="avatar-initial rounded-circle bg-label-danger">CQ</span>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Report request</h6>

                                    <p class="mb-0">Report To ({{ student_name($reqy->family_member_id) }})</p>
                                    <p class="mb-0">
                                        @if ($reqy->seen == '0')
                                            <span class="badge bg-primary">Waiting</span>
                                        @elseif($reqy->seen == '1')
                                            <span class="badge bg-success">Accepted</span>
                                        @elseif($reqy->seen == '2')
                                            <span class="badge bg-danger">rejected</span>
{{--                                            <div>{{ $reqy->message }}</div>--}}
                                        @endif
                                    </p>
                                    <small class="text-muted">{{ $reqy->updated_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </li>
                    </ul>
                </li>
        @endforeach
        <li class="dropdown-menu-footer border-top">
            <a href="javascript:void(0);" class="dropdown-item d-flex justify-content-center p-3">
                {{-- View all notifications --}}
            </a>
        </li>
    </ul>
</li>
