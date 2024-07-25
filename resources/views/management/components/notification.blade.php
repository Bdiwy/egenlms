@php
    use Carbon\Carbon;$coursesNoInvoices_notify = App\Models\MemberCourse::where('has_invoice', '0');
    $inactive_unpaid_course_notify = App\Models\MemberCourse::where('status', '2');
    $request___notify = App\Models\Schedule_request::where('status', '1');
    $queues___notify = App\Models\Class_queue::where('status', '0');
    $requesty_classes = App\Models\Cancel_request::where('status', '0')->whereHas('memberCourseDetails', function ($query) {
        $query->whereNull('deleted_at');
    });
    $requesty_progress = App\Models\StudentProgress::where('seen', '0');
    $trial_requests = App\Models\MemberCourseDetails::where([['class_status', '0'], ['type', '2']]);
    $teacher_requests = App\Models\Teacher::where('status', 'Unconfirmed');
    $conflicts = App\Models\Conflicts::with('conflicting_member_course', 'existing_member_course')->where('status', 0)->orderBy('id', 'ASC');
    $returning = App\Http\Controllers\Controller::getReturningStundents()->with(['parent' => fn($query) => $query->withTrashed()->select('id', 'first_name', 'last_name','deleted_at')]);
@endphp

{{-- Returning --}}
<li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
       data-bs-auto-close="outside" aria-expanded="false">
        <i class='bx bx-redo bx-sm'></i>

        @if ($returning->count() > 0)
            <span class="badge bg-danger rounded-pill badge-notifications">{{ $returning->count() }}</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end py-0">
        <li class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">Returning ({{ $returning->count() }})</h5>
{{--                <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip"--}}
{{--                   data-bs-placement="top" title="Mark all as read"><i class="bx fs-4 bx-envelope-open"></i></a>--}}
            </div>
        </li>
        @foreach ($returning->limit(3)->get() as $reqy)
            <li class="dropdown-notifications-list scrollable-container">
                <ul class="list-group list-group-flush">
                    <a href="{{ route('management.families.show', $reqy->parent_id) }}">
                        <li class="list-group-item list-group-item-action dropdown-notifications-item">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar">
                                        <span class="avatar-initial rounded-circle bg-label-success">RE</span>
                                        {{-- <img src="../../assets/img/avatars/2.png" alt class="w-px-40 h-auto rounded-circle" /> --}}
                                    </div>
                                </div>
                                <div class="flex-grow-1">

                                    <h6 class="mb-1">

                                        @if($reqy->parent)
                                            @if($reqy->parent->deleted_at)
                                                {{ $reqy->parent->first_name }} {{ $reqy->parent->last_name }} (Deleted Parent)
                                            @else
                                                {{ $reqy->parent->first_name }} {{ $reqy->parent->last_name }}
                                            @endif
                                        @else
                                            No Parent Assigned
                                        @endif
{{--                                        {{ $reqy->parent->first_name??'' }} {{ $reqy->parent->last_name??'Deleted Parent' }}--}}
                                    </h6>
                                    <span class="badge bg-primary"></span>
                                    <small class="text-muted">
                                        @php
                                            $today = Carbon::parse(now(system_tz()));
                                            $returned_date = Carbon::parse($reqy->returned_at);
                                            if ($returned_date->isSameDay($today)) {
//                                                echo $displayDate = 'Today';
                                            } elseif ($returned_date->isNextDay($today)) {
                                                echo $displayDate = 'Tomorrow';
                                            } else {
                                                echo $displayDate = $returned_date->format('Y-m-d');
                                            }
                                        @endphp
                                    </small>
                                </div>
                            </div>
                        </li>
                    </a>
                </ul>
            </li>
        @endforeach

        <li class="dropdown-menu-footer border-top">
            <a href="{{ route('management.returning-students') }}"
               class="dropdown-item d-flex justify-content-center p-3">
                View all requests
            </a>
        </li>
    </ul>
</li>
{{-- New Trial Requests --}}
<li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
       data-bs-auto-close="outside" aria-expanded="false">
        <i class='bx bx-bookmark-plus bx-sm'></i>

        @if ($trial_requests->count() > 0)
            <span class="badge bg-danger rounded-pill badge-notifications">{{ $trial_requests->count() }}</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end py-0">
        <li class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">Trial requests ({{ $trial_requests->count() }})</h5>
{{--                <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip"--}}
{{--                   data-bs-placement="top" title="Mark all as read"><i class="bx fs-4 bx-envelope-open"></i></a>--}}
            </div>
        </li>
        @foreach ($trial_requests->limit(3)->get() as $reqy)
            <li class="dropdown-notifications-list scrollable-container">
                <ul class="list-group list-group-flush">
                    <a href="{{ route('management.total-trial-requests') }}">
                        <li class="list-group-item list-group-item-action dropdown-notifications-item">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar">
                                        <span class="avatar-initial rounded-circle bg-label-warning">TQ</span>
                                        {{-- <img src="../../assets/img/avatars/2.png" alt class="w-px-40 h-auto rounded-circle" /> --}}
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">New Trial request</h6>
                                    <p class="mb-0">
                                        @if ($reqy->class_status == '0')
                                            <span class="badge bg-primary">PENDING</span>
                                        @elseif($reqy->class_status == '1')
                                            <span class="badge bg-success">Accepted</span>
                                        @endif
                                    </p>
                                    <small class="text-muted">{{ $reqy->updated_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </li>
                    </a>
                </ul>
            </li>
        @endforeach
        <li class="dropdown-menu-footer border-top">
            <a href="{{ route('management.total-trial-requests') }}"
               class="dropdown-item d-flex justify-content-center p-3">
                View all requests
            </a>
        </li>
    </ul>
</li>

{{--Conflicts--}}
<li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
       data-bs-auto-close="outside" aria-expanded="false">
        <i class='bx bx-calendar-x' style="font-size: 25px;"></i>
        @if ($conflicts->count() > 0)
            <span class="badge bg-danger rounded-pill badge-notifications">{{ $conflicts->count() }}</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end py-0">
        <li class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">Conflicts ({{ $conflicts->count() }})</h5>
{{--                <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip"--}}
{{--                   data-bs-placement="top" title="Mark all as read"><i class="bx fs-4 bx-envelope-open"></i></a>--}}
            </div>
        </li>
        @foreach ($conflicts->limit(3)->get() as $reqy)
            <li class="dropdown-notifications-list scrollable-container">
                <ul class="list-group list-group-flush">
                    <a href="{{ route('management.conflicts.index') }}">
                        <li class="list-group-item list-group-item-action dropdown-notifications-item">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar">
                                        <span class="avatar-initial rounded-circle bg-label-danger"><i
                                                class='bx bx-x' style="font-size: 25px;"></i></span>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center">
                                        <h6 class="mb-1">Conflict</h6>
                                        <div class="ms-3 mb-2">
                                            <span
                                                class="badge bg-label-info">{{App\Models\MemberCourse::select('serial')->find($reqy->existing_member_course_id)->serial}}</span>
                                            <span
                                                class="badge bg-label-info">{{App\Models\MemberCourse::select('serial')->find($reqy->conflicting_member_course_id)->serial}}</span>
                                        </div>
                                    </div>
                                    <p class="mb-0">
                                        <span class="badge bg-label-danger">Unresolved</span>
                                    </p>
                                    <small class="text-muted">{{ $reqy->updated_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </li>
                    </a>
                </ul>
            </li>
        @endforeach
        <li class="dropdown-menu-footer border-top">
            <a href="{{ route('management.conflicts.index') }}"
               class="dropdown-item d-flex justify-content-center p-3">
                View all Conflicts
            </a>
        </li>
    </ul>
</li>

{{-- New Teacher Requests --}}
<li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
       data-bs-auto-close="outside" aria-expanded="false">
        <i class="fa-solid fa-chalkboard-user"></i>

        @if ($teacher_requests->count() > 0)
            <span class="badge bg-danger rounded-pill badge-notifications">{{ $teacher_requests->count() }}</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end py-0">
        <li class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">Teacher requests ({{ $teacher_requests->count() }})</h5>
{{--                <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip"--}}
{{--                   data-bs-placement="top" title="Mark all as read"><i class="bx fs-4 bx-envelope-open"></i></a>--}}
            </div>
        </li>
        @foreach ($teacher_requests->limit(3)->get() as $reqy)
            <li class="dropdown-notifications-list scrollable-container">
                <ul class="list-group list-group-flush">
                    <a href="{{ route('management.teacher-requests') }}">
                        <li class="list-group-item list-group-item-action dropdown-notifications-item">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar">
                                        <span class="avatar-initial rounded-circle bg-label-info">TQ</span>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">New Teacher request</h6>
                                    <small class="text-muted">{{ $reqy->updated_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </li>
                    </a>
                </ul>
            </li>
        @endforeach
        <li class="dropdown-menu-footer border-top">
            <a href="{{ route('management.teacher-requests') }}"
               class="dropdown-item d-flex justify-content-center p-3">
                View all requests
            </a>
        </li>
    </ul>
</li>

<li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
       data-bs-auto-close="outside" aria-expanded="false">
        <i class='bx bx-briefcase-alt-2 bx-sm'></i>

        @if ($requesty_classes->count() > 0)
            <span class="badge bg-danger rounded-pill badge-notifications">{{ $requesty_classes->count() }}</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end py-0">
        <li class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">Cancel request ({{ $requesty_classes->count() }})</h5>
{{--                <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip"--}}
{{--                   data-bs-placement="top" title="Mark all as read"><i class="bx fs-4 bx-envelope-open"></i></a>--}}
            </div>
        </li>
        @foreach ($requesty_classes->limit(3)->get() as $reqy)
            @php
                $ssy = App\Models\MemberCourseDetails::select('student_id')->where('id',$reqy->class_id)->first();
            @endphp
            @if (!is_null($ssy))
                <li class="dropdown-notifications-list scrollable-container">
                    <ul class="list-group list-group-flush">
                        <a href="{{ route('management.total-cancel-request') }}">
                            <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <span class="avatar-initial rounded-circle bg-label-danger">CQ</span>
                                            {{-- <img src="../../assets/img/avatars/2.png" alt class="w-px-40 h-auto rounded-circle" /> --}}
                                        </div>
                                    </div>

                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">New Cancel request</h6>
                                        <p class="mb-0">Session with ({{student_name($ssy->student_id)}})</p>
                                        <p class="mb-0">
                                            @if ($reqy->status == '0')
                                                <span class="badge bg-primary">PENDING</span>
                                            @elseif($reqy->status == '1')
                                                <span class="badge bg-success">Accepted</span>
                                            @elseif($reqy->status == '2')
                                                <span class="badge bg-danger">rejected</span>
                                            @endif
                                        </p>
                                        <div>{{ $reqy->message }}</div>
                                        <small class="text-muted">{{ $reqy->updated_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </li>
                        </a>
                    </ul>
                </li>
            @endif
        @endforeach
        <li class="dropdown-menu-footer border-top">
            <a href="{{ route('management.total-cancel-request') }}"
               class="dropdown-item d-flex justify-content-center p-3">
                View all requests
            </a>
        </li>
    </ul>
</li>
<li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
       data-bs-auto-close="outside" aria-expanded="false">
        <i class="fa-solid fa-reply"></i>

        @if ($requesty_progress->count() > 0)
            <span class="badge bg-danger rounded-pill badge-notifications">{{ $requesty_progress->count() }}</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end py-0">
        <li class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">Report request ({{ $requesty_progress->count() }})</h5>
            </div>
        </li>
        @foreach ($requesty_progress->get() as $reqy)
                <li class="dropdown-notifications-list scrollable-container">
                    <ul class="list-group list-group-flush">
                        <a href="{{ route('management.total-report-request') }}">
                            <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <span class="avatar-initial rounded-circle bg-label-danger">CQ</span>
                                        </div>
                                    </div>

                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">New Report request</h6>
                                        <p class="mb-0">Report From ({{teacher_name($reqy->teacher_id)}})</p>
                                        <p class="mb-0">
                                            @if ($reqy->seen == '0')
                                                <span class="badge bg-primary">Waiting</span>
                                            @elseif($reqy->seen == '1')
                                                <span class="badge bg-success">Accepted</span>
                                            @elseif($reqy->seen == '2')
                                                <span class="badge bg-danger">rejected</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </li>
                        </a>
                    </ul>
                </li>
        @endforeach
        <li class="dropdown-menu-footer border-top">
            <a href="{{ route('management.total-report-request') }}"
               class="dropdown-item d-flex justify-content-center p-3">
                View all requests
            </a>
        </li>
    </ul>
</li>

<li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
       data-bs-auto-close="outside" aria-expanded="false">
        {{-- <i class="fa-solid fa-file-invoice-dollar fa-lg"></i> --}}
        <i class='bx bx-universal-access bx-sm'></i>
        @if ($request___notify->count() > 0)
            <span class="badge bg-danger rounded-pill badge-notifications">{{ $request___notify->count() }}</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end py-0">
        <li class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">Open Schedule Request</h5>
{{--                <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip"--}}
{{--                   data-bs-placement="top" title="Mark all as read"><i class="bx fs-4 bx-envelope-open"></i></a>--}}
            </div>
        </li>
        <li class="dropdown-notifications-list scrollable-container">
            <ul class="list-group list-group-flush">
                @foreach ($request___notify->limit(3)->get() as $inactive_course_unpaid_noty)
                    <li class="list-group-item list-group-item-action dropdown-notifications-item">
                        <a href="{{ route('management.trial_response') }}">

                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar">
                                        <i class="avatar-initial bx bx-check rounded-circle bg-label-success"></i>
                                        {{-- <span class="avatar-initial rounded-circle bg-label-danger">$</span> --}}
                                        {{-- <img src="../../assets/img/avatars/2.png" alt class="w-px-40 h-auto rounded-circle" /> --}}
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ parent_name($inactive_course_unpaid_noty->parent_id) }}
                                        ({{ student_name($inactive_course_unpaid_noty->student_id) }})
                                    </h6>
                                    <p class="mb-0">{{ course_name($inactive_course_unpaid_noty->course_id) }}</p>
                                    <small
                                        class="text-muted">{{ $inactive_course_unpaid_noty->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>
        <li class="dropdown-menu-footer border-top">
            <a href="{{ route('management.trial_response') }}"
               class="dropdown-item d-flex justify-content-center p-3">
                View all course
            </a>
        </li>
    </ul>
</li>


<li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
       data-bs-auto-close="outside" aria-expanded="false">
        <i class='bx bx-money-withdraw bx-sm'></i>
        {{-- <i class="fa-solid fa-file-invoice-dollar fa-lg"></i> --}}
        @if ($inactive_unpaid_course_notify->count() > 0)
            <span
                class="badge bg-danger rounded-pill badge-notifications">{{ $inactive_unpaid_course_notify->count() }}</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end py-0">
        <li class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">Active&unpaid Courses</h5>
{{--                <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip"--}}
{{--                   data-bs-placement="top" title="Mark all as read"><i class="bx fs-4 bx-envelope-open"></i></a>--}}
            </div>
        </li>
        <li class="dropdown-notifications-list scrollable-container">
            <ul class="list-group list-group-flush">
                @foreach ($inactive_unpaid_course_notify->limit(3)->get() as $inactive_course_unpaid_noty)
                    <li class="list-group-item list-group-item-action dropdown-notifications-item">
                        <a href="{{ route('management.CourseHistory', $inactive_course_unpaid_noty->id) }}">

                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar">
                                        <span class="avatar-initial rounded-circle bg-label-danger">$</span>
                                        {{-- <img src="../../assets/img/avatars/2.png" alt class="w-px-40 h-auto rounded-circle" /> --}}
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ parent_name($inactive_course_unpaid_noty->parent_id) }}
                                        ({{ student_name($inactive_course_unpaid_noty->family_member_id) }})
                                    </h6>
                                    <p class="mb-0">{{ course_name($inactive_course_unpaid_noty->course_id) }} with
                                        T.{{ teacher_name($inactive_course_unpaid_noty->teacher_id) }}</p>
                                    <small
                                        class="text-muted">{{ $inactive_course_unpaid_noty->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>
        <li class="dropdown-menu-footer border-top">
            <a href="{{ route('management.family_member_courses.index') }}"
               class="dropdown-item d-flex justify-content-center p-3">
                View all course
            </a>
        </li>
    </ul>
</li>

<li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
       data-bs-auto-close="outside" aria-expanded="false">
        <i class="fa-regular fa-circle-question fa-lg"></i>
        @if ($coursesNoInvoices_notify->count() > 0)
            <span
                class="badge bg-danger rounded-pill badge-notifications">{{ $coursesNoInvoices_notify->count() }}</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end py-0">
        <li class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">Courses no invoice</h5>
{{--                <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip"--}}
{{--                   data-bs-placement="top" title="Mark all as read"><i class="bx fs-4 bx-envelope-open"></i></a>--}}
            </div>
        </li>
        <li class="dropdown-notifications-list scrollable-container">
            <ul class="list-group list-group-flush">
                @foreach ($coursesNoInvoices_notify->limit(3)->get() as $couInvNoty)
                    <li class="list-group-item list-group-item-action dropdown-notifications-item">
                        <a href="{{ route('management.CourseHistory', $couInvNoty->id) }}">

                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar">
                                        <span class="avatar-initial rounded-circle bg-label-danger">$</span>
                                        {{-- <img src="../../assets/img/avatars/2.png" alt class="w-px-40 h-auto rounded-circle" /> --}}
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ parent_name($couInvNoty->parent_id) }}
                                        ({{ student_name($couInvNoty->family_member_id) }})
                                    </h6>
                                    <p class="mb-0">{{ course_name($couInvNoty->course_id) }} with
                                        T.{{ teacher_name($couInvNoty->teacher_id) }}</p>
                                    <small class="text-muted">{{ $couInvNoty->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>
        <li class="dropdown-menu-footer border-top">
            <a href="{{ route('management.family_member_courses.index') }}"
               class="dropdown-item d-flex justify-content-center p-3">
                View all course
            </a>
        </li>
    </ul>
</li>

<li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
       data-bs-auto-close="outside" aria-expanded="false">
        <i class="bx bx-bell bx-sm"></i>
        @if ($queues___notify->count() > 0)
            <span class="badge bg-danger rounded-pill badge-notifications">{{ $queues___notify->count() }}</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end py-0">
        <li class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">Total Queues ({{ $queues___notify->count() }})</h5>
{{--                <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip"--}}
{{--                   data-bs-placement="top" title="Mark all as read"><i class="bx fs-4 bx-envelope-open"></i></a>--}}
            </div>
        </li>
        <li class="dropdown-notifications-list scrollable-container">
            <ul class="list-group list-group-flush">
                @foreach ($queues___notify->orderBy('level')->limit(3)->get() as $queue___notify)
                    <li class="list-group-item list-group-item-action dropdown-notifications-item">
                        <a href="{{ route('management.total-queues') }}">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar">
                                        <span class="avatar-initial rounded-circle bg-label-danger">Q</span>
                                        {{-- <img src="../../assets/img/avatars/2.png" alt class="w-px-40 h-auto rounded-circle" /> --}}
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ Str::limit($queue___notify->text, 20) }}</h6>
                                    <p class="mb-0">
                                        @if ($queue___notify->level == '1')
                                            <span class="badge bg-label-danger">Urgent</span>
                                        @elseif ($queue___notify->level == '2')
                                            <span class="badge bg-label-warning">Medium</span>
                                        @else
                                            <span class="badge bg-label-primary">Normal</span>
                                        @endif

                                    </p>
                                    <small
                                        class="text-muted">{{ $queue___notify->created_at->diffForHumans() }}</small>
                                </div>
                                <div class="flex-shrink-0 dropdown-notifications-actions">
                                    {{-- <a href="javascript:void(0)" class="dropdown-notifications-read"><span
                                    class="badge badge-dot"></span></a>
                            <a href="javascript:void(0)" class="dropdown-notifications-archive"><span
                                    class="bx bx-x"></span></a> --}}
                                </div>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>
        <li class="dropdown-menu-footer border-top">
            <a href="{{ route('management.total-queues') }}" class="dropdown-item d-flex justify-content-center p-3">
                View all queues
            </a>
        </li>
    </ul>
</li>
