<!-- User Pills -->
<ul class="nav nav-pills flex-column flex-md-row mb-3">

    <li class="nav-item">
        <a class="nav-link {{active_route('teacher/teacher-profile')}}"
            href="{{route('management.teachers.show',$data->id)}}"><i class="bx bx-user me-1"></i>Basic
            information</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{active_route('teacher/teacher-salary')}}"
            href="{{route('management.teachers.salary', $data->id)}}"><i class='bx bx-dollar  me-1'></i>
            Salaries
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{active_route('teacher/teacher-timetable')}}" href="{{route('management.teachers.schedule', $data->id)}}"><i class='bx bxs-calendar  me-1'></i> Schedule</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{active_route('teacher/teacher-notifications')}}" href="{{route('management.teachers.notifications', $data->id)}}"><i
                class="bx bx-bell me-1"></i>Notifications</a>
    </li>
    <li class="nav-item d-flex ms-2">

        <div class="btn-group">
            <button type="button" class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                data-bs-toggle="dropdown" aria-expanded="false"><i class="bx bx-dots-vertical-rounded"></i></button>
            <ul class="dropdown-menu dropdown-menu-end" style="">
                <li>
                    <a href="{{ route($resource['route'].'.edit',$data->id) }}" class="dropdown-item"><i class='bx bxs-plane-alt'></i> On Vacation </a>
                </li>

                {{-- <li>
                    <a href="{{ route($resource['route'].'.edit',$data->id) }}" class="dropdown-item"><i class='bx bx-error-circle' ></i> Suspend</a>
                </li> --}}

                @if($data->status == 'Active')
                    <li>
                        {{-- <a href="{{ route('management.teachers.deactivate',$data->id) }}"
                             class="dropdown-item deactivateStud"><i class='bx bx-user-x' ></i> Deactivate</a>
                              --}}
                            <form
                                action="{{ route('management.teachers.deactivate',$data->id) }}"
                                style="display: inline-block" method="GET">
                                <a href="#" class="deactivateStud dropdown-item">
                                    @csrf
                                    @method('GET')
                                    <i class="bx bx-user-x"></i>
                                    Deactivate {{ $data->first_name }}
                                </a>
                            </form>
                    </li>
                @elseif($data->status == 'Deactive')
                    <li>
                        {{-- <a href="{{ route('management.teachers.activate',$data->id) }}"
                             class="dropdown-item activateStud"><i class='bx bx-user-x' ></i> Activate</a> --}}

                        <form
                            action="{{ route('management.teachers.activate',$data->id) }}"
                            style="display: inline-block" method="GET">
                            <a href="#" class="activateStud dropdown-item">
                                @csrf
                                @method('GET')
                                <i class="bx bx-user-x"></i>
                                Activate {{ $data->first_name }}
                            </a>
                        </form>

                    </li>
                @elseif($data->status == null)
                    <li>
                        {{-- <a href="{{ route('management.teachers.activate',$data->id) }}"
                             class="dropdown-item activateStud"><i class='bx bx-user-x' ></i> Activate</a> --}}

                        <form
                            action="{{ route('management.teachers.activate',$data->id) }}"
                            style="display: inline-block" method="GET">
                            <a href="#" class="activateStud dropdown-item">
                                @csrf
                                @method('GET')
                                <i class="bx bx-user-x"></i>
                                Activate {{ $data->first_name }}
                            </a>
                        </form>
                    </li>
                @endif



                <li>
                    <a href="{{ route($resource['route'].'.edit',$data->id) }}" class="dropdown-item"><i
                            class="fa-regular fa-pen-to-square"></i> Edit profile</a>
                </li>
            </ul>
        </div>
    </li>
</ul>
