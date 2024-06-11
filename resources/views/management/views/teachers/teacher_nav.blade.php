<!-- User Pills -->
<ul class="nav nav-pills flex-column flex-md-row mb-3">

    <li class="nav-item">
        <a class="nav-link {{ active_route('teacher/teacher-profile') }}"
            href="{{ route('management.teachers.showy', $data->id) }}"><i class="bx bx-user me-1"></i>Basic
            information
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ active_route('teacher/teacher-salary') }}"
            href="{{ route('management.teachers.salary', $data->id) }}"><i class='bx bx-dollar  me-1'></i>
            Salaries
        </a>
    </li>
    <li>
        <a class="nav-link {{ active_route('teacher/monthly-classes') }}"
            href="{{ route('management.teachers.monthly-class', $data->id) }}"><i class='bx bx-calendar me-1'></i>
            Monthly Classes</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ active_route('teacher/teacher-timetable') }}"
            href="{{ route('management.teachers.schedule', $data->id) }}"><i class='bx bxs-calendar-alt me-1'></i>
            Schedule
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ active_route('teacher/teacher-notifications') }}"
            href="{{ route('management.teachers.notifications', $data->id) }}"><i
                class="bx bx-bell me-1"></i>Notifications
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ active_route('teacher/teacher-editTimeZoneTeacher') }}"
           href="{{ route('management.teachers.editTimeZoneTeacher', $data->id) }}"><i
                class="bx bx-bell me-1"></i>Settings
        </a>
    </li>
    <li class="nav-item d-flex ms-2">

        <div class="btn-group">
            <button type="button" class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                data-bs-toggle="dropdown" aria-expanded="false"><i class="bx bx-dots-vertical-rounded"></i></button>
            <ul class="dropdown-menu dropdown-menu-end" style="">
                <li>

                    <a href="{{ route('management.teachers.on_vacation', $data->id) }}" class="dropdown-item"><i
                            class='bx bxs-plane-alt'></i> On Vacation </a>

                </li>
                <li>

                    <a href="{{ route('management.teachers.bouns_fine', $data->id) }}" class="dropdown-item"><i
                            class='bx bx-plus'></i> Bouns & Fine </a>

                </li>
                @if ($data->status == 'Active')
                    @permission('family-status')
                        <li>
                            <form action="{{ route('management.teachers.deactivate', $data->id) }}"
                                style="display: inline-block" method="GET">
                                <a href="#" class="deactivateStud dropdown-item">
                                    @csrf
                                    @method('GET')
                                    <i class="bx bx-user-x"></i>
                                    Deactivate {{ $data->first_name }}
                                </a>
                            </form>
                        </li>
                    @endpermission
                @elseif($data->status == 'Deactive')
                    @permission('family-status')
                        <li>
                            <form action="{{ route('management.teachers.activate', $data->id) }}"
                                style="display: inline-block" method="GET">
                                <a href="#" class="activateStud dropdown-item">
                                    @csrf
                                    @method('GET')
                                    <i class="bx bx-user-x"></i>
                                    Activate {{ $data->first_name }}
                                </a>
                            </form>
                        </li>
                    @endpermission
                @elseif($data->status == null)
                    @permission('family-status')
                        <li>
                            <form action="{{ route('management.teachers.activate', $data->id) }}"
                                style="display: inline-block" method="GET">
                                <a href="#" class="activateStud dropdown-item">
                                    @csrf
                                    @method('GET')
                                    <i class="bx bx-user-x"></i>
                                    Activate {{ $data->first_name }}
                                </a>
                            </form>
                        </li>
                    @endpermission
                @endif
                @permission('family-status')
                    <li>
                        <a href="{{ route('management.teachers.schedule.update', ['id' => $data->id]) }}"
                            class="activateStud dropdown-item">

                            <i class='bx bxs-chevrons-up'></i>
                            Update Schedule
                        </a>
                    </li>
                @endpermission
                <li>
                    <a href="{{ route($resource['route'] . '.edit', $data->id) }}" class="dropdown-item"><i
                            class="fa-regular fa-pen-to-square me-1"></i> Edit profile</a>
                </li>

            </ul>
        </div>
    </li>
</ul>
