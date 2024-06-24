<li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
       data-bs-auto-close="outside" aria-expanded="false">
        <i class="fa-solid fa-sack-dollar"></i>

        @php $invovvy = App\Models\Invoice::where([['parent_id',Auth::guard('student')->user()->id],['status','0']]); @endphp

        @if ($invovvy->count() > 0)
            <span class="badge bg-danger rounded-pill badge-notifications">{{ $invovvy->count() }}</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end py-0">
        <li class="dropdown-menu-header border-bottom">
            <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">Invoices</h5>
                <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip"
                   data-bs-placement="top" title="Mark all as read"><i class="bx fs-4 bx-envelope-open"></i></a>
            </div>
        </li>
        <li class="dropdown-notifications-list scrollable-container">
            <ul class="list-group list-group-flush">
                @forelse ($invovvy->get() as $item)
                    <li class="list-group-item list-group-item-action dropdown-notifications-item">
                        <a href="{{route('student.billing')}}">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar">
                                        {{-- <span class="avatar-initial rounded-circle bg-label-danger">CF</span> --}}
                                        <img src="{{ Auth::guard('student')->user()->image }}" alt
                                             class="w-px-40 h-auto rounded-circle"/>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">New invoice</h6>
                                    <p class="mb-0">Due Date: {{ $item->due_date }}
                                        ({{ $item->price }} {{ $item->currency }})</p>
                
                                    <small class="text-muted">@if (!is_null($item->created_at)) {{ $item->created_at->diffForHumans() }} @endif</small>
                                </div>

                            </div>
                        </a>
                    </li>
                    
                @empty
                    <li class="list-group-item list-group-item-action">
                        <div class="alert alert-danger">No invoices due</div>
                    </li>
                @endforelse
            </ul>
        </li>
        <li class="dropdown-menu-footer border-top">
            <a href="{{ route('student.billing') }}" class="dropdown-item d-flex justify-content-center p-3">
                View all invoices
            </a>
        </li>
    </ul>
</li>
<li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
       data-bs-auto-close="outside" aria-expanded="false">
        <i class="bx bx-bell bx-sm"></i>
        @php

            $today = Carbon\Carbon::today(); // Use Carbon for clear date handling
            $requesty_classes = App\Models\Cancel_request::where('to_user', Auth::guard('student')->user()->id)
                ->orWhere('user_id', Auth::guard('student')->user()->id)
                ->whereExists(function ($query) use ($today) {
                    $query
                        ->selectRaw(1)
                        ->from('member_course_details')
                        ->whereColumn('member_course_details.id', 'cancel_requests.class_id');
                });
            $final_requests = [];
            foreach ($requesty_classes->get() as $request) {
                $ssy = App\Models\MemberCourseDetails::select('student_id')->find($request->class_id);
                if ((($request->status == 0) or (in_array($request->status, [1,2]) and Carbon\Carbon::parse($request->updated_at)->diffInDays($today) <= 0)) and !is_null($ssy)) {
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
{{--                <a href="javascript:void(0)" class="dropdown-notifications-all text-body" data-bs-toggle="tooltip"--}}
{{--                   data-bs-placement="top" title="Mark all as read"><i class="bx fs-4 bx-envelope-open"></i></a>--}}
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
                                    {{-- <img src="../../assets/img/avatars/2.png" alt class="w-px-40 h-auto rounded-circle" /> --}}
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">Cancel request</h6>
                                <p class="mb-0">
                                    @if($reqy->status =='0')
                                        <span class="badge bg-primary">PENDING</span>
                                    @elseif($reqy->status =='1')
                                        <span class="badge bg-success">Accepted</span>
                                    @elseif($reqy->status =='2')
                                        <span class="badge bg-danger">rejected</span>
                                        <div>{{$reqy->message}}</div>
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
