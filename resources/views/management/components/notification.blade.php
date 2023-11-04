@php
    $coursesNoInvoices_notify = App\Models\MemberCourse::where('has_invoice', '0');
    $inactive_unpaid_course_notify = App\Models\MemberCourse::where('status', '2');
    $request___notify = App\Models\Schedule_request::where('status', '1');
    $queues___notify = App\Models\Class_queue::where('status', '0');
@endphp
@permission('request-schedule')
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
                    <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip"
                        data-bs-placement="top" title="Mark all as read"><i class="bx fs-4 bx-envelope-open"></i></a>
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
                <a href="{{ route('management.trial_response') }}" class="dropdown-item d-flex justify-content-center p-3">
                    View all course
                </a>
            </li>
        </ul>
    </li>
@endpermission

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
                <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip"
                    data-bs-placement="top" title="Mark all as read"><i class="bx fs-4 bx-envelope-open"></i></a>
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
                <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip"
                    data-bs-placement="top" title="Mark all as read"><i class="bx fs-4 bx-envelope-open"></i></a>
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
                <h5 class="text-body mb-0 me-auto">Total Queues ({{$queues___notify->count()}})</h5>
                <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip"
                    data-bs-placement="top" title="Mark all as read"><i class="bx fs-4 bx-envelope-open"></i></a>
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
                                    <h6 class="mb-1">{{ \Str::limit($queue___notify->text, 20); }}</h6>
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
