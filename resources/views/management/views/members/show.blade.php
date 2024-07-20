@php
    use App\Models\Invoice;
    $headers = [
        $resource['action'] => '#',
    ];

@endphp
@extends('management.layouts.app')
@permission('show-students-details')

    @section('styles')
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
    @endsection
    @section('content')
        <div class="col-12">
            <div class="mb-4">
                @include('management.components.header')
            </div>
            <!-- Header -->
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="user-profile-header-banner">
                            <img src="{{ asset('storage/assets/img/pages/profile-banner.png') }}" alt="Banner image"
                                class="rounded-top" style="max-height: 100px;" />
                        </div>
                        <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-4">
                            <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
                                <img src="{{ $data->parent->image }}" alt="user image " style="border-color:transparent"
                                    class="d-block h-auto ms-0 ms-sm-4 rounded user-profile-img" />
                            </div>
                            <div class="flex-grow-1 mt-3 mt-sm-5">
                                <div
                                    class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
                                    <div class="user-profile-info">
                                        <h4 class="mb-0">{{ $data->name }}
                                            <span>
                                                <a href="{{ route('management.families.showy', $data->parent_id) }}">
                                                    {{ parent_name($data->parent_id) }}
                                                </a>
                                            </span>
                                        </h4>
                                        <p>
                                            @if ($data->status == 'Active')
                                                <small class="badge bg-label-success">{{ $data->status }}</small>
                                            @elseif($data->status == 'Suspended')
                                                <small class="badge bg-label-danger">{{ $data->status }}</small>
                                            @elseif($data->status != null)
                                                <small class="badge bg-label-danger">{{ $data->status }}</small>
                                            @else
                                                <small class="badge bg-label-warning">Not Defined</small>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="group">
                                        @if ($data->status != 'Active' && $data->parent->status != 'Trail')
                                            @permission('family-status')
                                                <form action="{{ route('management.student.activate', $data->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('PUT')
                                                    <a href="javascript:" type="button"
                                                        class="btn btn-label-primary activateStud"><i
                                                            class="fa-regular fa-circle-check me-1"></i>Activate</a>
                                                </form>
                                            @endpermission
                                        @elseif($data->parent->status == 'Trail')
                                            <div class="btn-group">
                                                <a href="{{ route('management.trials.create', $data->id) }}" type="button"
                                                    class="btn btn-label-primary"><i class="fa-solid fa-truck-fast me-1"></i>
                                                    Add
                                                    Trial</a>
                                                <a href="{{ route('management.request-schedule', [$data->parent_id, $data->id]) }}"
                                                    type="button" class="btn btn-label-primary"><i
                                                        class="fa-solid fa-magnifying-glass me-1"></i> Search Teacher</a>

                                                <button type="button"
                                                    class="btn btn-label-primary btn-icon rounded-right-pill dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class="bx bx-dots-vertical-rounded"></i></button>
                                                <ul class="dropdown-menu dropdown-menu-end">

                                                    <li>
                                                        <a href="{{ route('management.members.member_courses.free_course', [$data->id, $data->parent_id]) }}"
                                                            class="dropdown-item"><i class="fa-solid fa-plus"></i> Add Free
                                                            Course</a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('management.members.edity', [$data->parent_id, $data->id]) }}"
                                                            class="dropdown-item"><i class="fa-regular fa-pen-to-square"></i>
                                                            Edit Profile</a>
                                                    </li>

                                                    @if ($data->status == 'Active')
                                                        @permission('family-status')
                                                            <li>
                                                                {{-- {{ route('management.members.suspend', [$data->parent_id, $data->id]) }}
                            --}}
                                                                <a href="javascript:" data-bs-toggle="modal"
                                                                    data-bs-target="#suspend" class="dropdown-item"><i
                                                                        class="fa-regular fa-circle-pause"></i>
                                                                    Suspend</a>
                                                            </li>

                                                            <li>
                                                                <a href="javascript:" data-bs-toggle="modal" data-bs-target="#stop"
                                                                    class="dropdown-item">
                                                                    <i class="fa-solid fa-ban"></i> Stop
                                                                </a>
                                                            </li>
                                                        @endpermission
                                                    @elseif($data->status == 'Deactive')
                                                    @else
                                                        @permission('family-status')
                                                            <li>
                                                                <form
                                                                    action="{{ route('management.student.activate', $data->id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <a href="javascript:" class="dropdown-item activateStud"><i
                                                                            class="fa-regular fa-circle-check"></i> Activate</a>

                                                                </form>
                                                            </li>
                                                        @endpermission
                                                    @endif
                                                </ul>
                                            </div>
                                        @elseif($data->parent->status == 'Active')
                                            <div class="btn-group">
                                                <a href="{{ route('management.trials.create', $data->id) }}" type="button"
                                                    class="btn btn-label-primary"><i class="fa-solid fa-truck-fast me-1"></i>
                                                    Add
                                                    Trial</a>
                                                {{--                                                    @if ($data->status == 'Active' && $data->parent->status == 'Active') --}}
                                                <a href="{{ route('management.members.member_courses.create', [$data->parent_id, $data->id]) }}"
                                                    type="button" class="btn btn-label-primary"><i
                                                        class="fa-brands fa-discourse me-1"></i> Add Course</a>

                                                <a href="{{ route('management.request-schedule', [$data->parent_id, $data->id]) }}"
                                                    type="button" class="btn btn-label-primary"><i
                                                        class="fa-solid fa-magnifying-glass me-1"></i> Search Teacher</a>

                                                <button type="button"
                                                    class="btn btn-label-primary btn-icon rounded-right-pill dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class="bx bx-dots-vertical-rounded"></i></button>
                                                <ul class="dropdown-menu dropdown-menu-end">

                                                    <li>
                                                        <a href="{{ route('management.members.member_courses.free_course', [$data->id, $data->parent_id]) }}"
                                                            class="dropdown-item"><i class="fa-solid fa-plus"></i> Add Free
                                                            Course</a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('management.members.edity', [$data->parent_id, $data->id]) }}"
                                                            class="dropdown-item"><i class="fa-regular fa-pen-to-square"></i>
                                                            Edit Profile</a>
                                                    </li>

                                                    @if ($data->status == 'Active')
                                                        @permission('family-status')
                                                            <li>
                                                                {{-- {{ route('management.members.suspend', [$data->parent_id, $data->id]) }}
                            --}}
                                                                <a href="javascript:" data-bs-toggle="modal"
                                                                    data-bs-target="#suspend" class="dropdown-item"><i
                                                                        class="fa-regular fa-circle-pause"></i>
                                                                    Suspend</a>
                                                            </li>

                                                            <li>
                                                                <a href="javascript:" data-bs-toggle="modal"
                                                                    data-bs-target="#stop" class="dropdown-item">
                                                                    <i class="fa-solid fa-ban"></i> Stop
                                                                </a>
                                                            </li>
                                                        @endpermission
                                                    @elseif($data->status == 'Deactive')
                                                    @else
                                                        @permission('family-status')
                                                            <li>
                                                                <form
                                                                    action="{{ route('management.student.activate', $data->id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <a href="javascript:" class="dropdown-item activateStud"><i
                                                                            class="fa-regular fa-circle-check"></i> Activate</a>

                                                                </form>
                                                            </li>
                                                        @endpermission
                                                    @endif
                                                </ul>
                                            </div>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="mt-2 mb-2 ms-2 me-2 d-flex justify-content-between">
                    <button id="courses_btn" class="btn btn-primary me-4 w-30">Courses</button>
                    <button id="trials_btn" class="btn w-30">Trials</button>
                    <button id="brothers_btn" class="btn w-40">Brothers/Sister</button>
                </div>
            </div>
        </div>

        @php
            $normal_trials = [];
            foreach ($trials as $trial) {
                if (is_null($trial->deleted_at)) {
                    $normal_trials[] = $trial;
                }
            }
        @endphp

        @php
            $deleted_trials = [];
            foreach ($trials as $trial) {
                if (!is_null($trial->deleted_at)) {
                    $deleted_trials[] = $trial;
                }
            }
        @endphp

        <div id="trials_section" style="display: none;">
            @if (count($normal_trials) > 0)
                <div class="col-md-12 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>List of Trials</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive text-nowrap">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Date&Time <span class="badge bg-label-primary">student time</span></th>
                                            <th>Teacher Name</th>
                                            <th>Course Name/Dur</th>
                                            <th>Status</th>
                                            <th>History</th>
                                            <th>Setting</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">
                                        @foreach ($normal_trials as $item)
                                            <tr>
                                                <td>
                                                    {{ date('d M o ', strtotime($item->student_date)) }}
                                                    {{ date('h:i A', strtotime($item->student_time)) }}
                                                </td>
                                                <td><a
                                                        href="{{ route('management.teachers.showy', $item->teacher_id ?? 'Not Attached') }}">{{ teacher_name($item->teacher_id) }}</a>
                                                </td>
                                                <td>{{ course_name($item->active_course_id) }} ({{ $item->duration }}
                                                    m)
                                                </td>
                                                <td>{!! getStatusBadge($item->status) !!}</td>
                                                <td><a href="{{ route('management.ClassHistory', $item->id) }}">View</a>
                                                </td>
                                                <td>
                                                    <button type="button"
                                                        class="btn btn-label-primary btn-icon rounded-right-pill dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown" aria-expanded="false"><i
                                                            class="bx bx-dots-vertical-rounded"></i></button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        @if ($item->class_status == 0)
                                                            <form
                                                                action="{{ route('management.trials.edit', ['user' => $data->parent_id, 'id' => $item->id]) }}"
                                                                style="" class="deletForm" method="POST">
                                                                @csrf
                                                                <li>
                                                                    <button class="ms-1 dropdown-item">
                                                                        <i class='bx bx-check-double me-2'></i>
                                                                        Activate Trial
                                                                    </button>
                                                                </li>
                                                            </form>
                                                        @endif

                                                        <li>
                                                            <form
                                                                action="{{ route('management.trials.edit', ['user' => $data->parent_id, 'id' => $item->id]) }}"
                                                                method="POST">
                                                                @csrf
                                                        <li>
                                                            <button class="ms-1 dropdown-item">
                                                                <i class='bx bxs-edit me-2'></i> Edit Trial
                                                            </button>
                                                        </li>
                                                        </form>
                                                        </li>

                                                        <form
                                                            action="{{ route('management.trials.delete', [$item->student_id, $item->id]) }}"
                                                            style="" class="deletForm" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <li>
                                                                <button class="ms-1 dropdown-item deleteStud">
                                                                    <i class="fa-regular fa-trash-can me-2"></i> Delete
                                                                </button>
                                                            </li>
                                                        </form>

                                                    </ul>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if (count($deleted_trials) > 0)
                <div class="col-md-12 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>List of Deleted Trials</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive text-nowrap">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Date&Time <span class="badge bg-label-primary">student time</span></th>
                                            <th>Teacher Name</th>
                                            <th>Course Name/Dur</th>
                                            <th>Status</th>
                                            <th>History</th>
                                            <th>Setting</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">
                                        @foreach ($deleted_trials as $item)
                                            <tr>
                                                <td>
                                                    {{ date('d M o ', strtotime($item->student_date)) }}
                                                    {{ date('h:i A', strtotime($item->student_time)) }}
                                                </td>
                                                <td><a
                                                        href="{{ route('management.teachers.showy', $item->teacher_id ?? 'Not Attached') }}">{{ teacher_name($item->teacher_id) }}</a>
                                                </td>
                                                <td>{{ course_name($item->active_course_id) }} ({{ $item->duration }}
                                                    m)
                                                </td>
                                                <td>{!! getStatusBadge($item->status) !!}</td>
                                                <td><a href="{{ route('management.ClassHistory', $item->id) }}">View</a>
                                                </td>
                                                <td>
                                                    <button type="button"
                                                        class="btn btn-label-primary btn-icon rounded-right-pill dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown" aria-expanded="false"><i
                                                            class="bx bx-dots-vertical-rounded"></i></button>
                                                    <ul class="dropdown-menu">

                                                        <li>
                                                            <form
                                                                action="{{ route('management.trials.restore', [$item->parent_id, $item->id]) }}"
                                                                style="" class="deletForm" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <a href="javascript:" class="dropdown-item restoreStud">
                                                                    <i class="fa-solid fa-rotate-right"></i>
                                                                    Restore Trail
                                                                </a>
                                                            </form>
                                                        </li>

                                                        <form
                                                            action="{{ route('management.trials.delete', [$item->student_id, $item->id]) }}"
                                                            style="" class="deletForm" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <li>
                                                                <button class="ms-1 dropdown-item deleteStud">
                                                                    <i class="fa-regular fa-trash-can me-2"></i> ForceDelete
                                                                    Trail
                                                                </button>
                                                            </li>
                                                        </form>

                                                    </ul>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div id="brothers_section" style="display: none;">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h5 class="mb-0">Family Members</h5>
                        @permission('add-child')
                            <a href="{{ route('management.members.create', $data->id) }}" class="btn btn-primary me-3">
                                <i class="fa-solid fa-plus"></i> Add new Brothers/Sister
                            </a>
                        @endpermission
                    </div>
                    <div class="mb-3">
                        <div class="table-responsive">
                            <table class="table border-top">
                                <thead>
                                    <tr>
                                        <th rowspan="1" colspan="1">Student</th>
                                        <th rowspan="1" colspan="1">Status</th>
                                        <th class="text-nowrap" rowspan="1" colspan="1">Teacher Name</th>
                                        <th class="text-nowrap" rowspan="1" colspan="1">Course Detials</th>
                                        <th rowspan="1" colspan="1">Subscription</th>
                                        <th rowspan="1" colspan="1">Options</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($datas as $student)
                                        <tr>
                                            <td>
                                                <a href="{{ route('management.members.show', $student->id) }}"
                                                    title="View Child Profile">
                                                    {{ $student->name }}
                                                </a>
                                            </td>

                                            <td>

                                                @if ($student->status == 'Active')
                                                    <span class="badge bg-label-success">{{ $student->status }}</span>
                                                @elseif($student->status == 'Suspended')
                                                    <span class="badge bg-label-dark">{{ $student->status }}</span>
                                                @elseif($student->status != null)
                                                    <span class="badge bg-label-dark">{{ $student->status }}</span>
                                                @else
                                                    <span class="badge bg-label-warning">Not Defined</span>
                                                @endif

                                            </td>
                                            @php
                                                $courses = getCourseDefailsOfStudent($student->id);
                                                $lastcourse = end($courses);
                                            @endphp
                                            <td>
                                                @forelse ($courses as $student_course)
                                                    <a href="{{ route('management.teachers.showy', $student_course->teacher_id) }}"
                                                        class="badge bg-label-primary d-block mb-1"
                                                        title="View Teacher Profile">
                                                        {{ teacher_name($student_course->teacher_id) }}
                                                    </a>
                                                @empty
                                                    <span class="badge bg-label-danger">Not Added</span>
                                                @endforelse

                                            </td>
                                            <td>
                                                @forelse ($courses as $student_course)
                                                    <a href="{{ route('management.CourseHistory', $student_course->id) }}"
                                                        type="button"
                                                        class="badge bg-label-primary d-block mb-1">{{ $student_course->course->name }}</a>
                                                @empty
                                                    <span class="badge bg-label-danger">Not Added</span>
                                                @endforelse
                                            </td>

                                            <td>
                                                @forelse ($courses as $student_course)
                                                    <div class="col-6">
                                                        <span
                                                            class="badge bg-label-primary d-block mb-1">{{ $student_course->total_hours }}
                                                            H</span>
                                                    </div>
                                                @empty
                                                    <span class="badge bg-label-danger">Not Added</span>
                                                @endforelse
                                            </td>

                                            <td class="text-center">
                                                <div class="dropdown">
                                                    <button type="button"
                                                        class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-end" style="">
                                                        <li>
                                                            <a href="{{ route('management.members.show', $student->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa-regular fa-eye"></i> Show Details
                                                            </a>
                                                        </li>
                                                        @if ($student->status == 'Active' && $data->parent->status == 'Active')
                                                            <li>
                                                                <a href="{{ route('management.members.member_courses.create', [$data->parent_id, $student->id]) }}"
                                                                    class="dropdown-item">
                                                                    <i class="fa-solid fa-plus"></i> Add Courses

                                                                </a>
                                                            </li>

                                                            <li>
                                                                <a href="{{ route('management.trials.create', $student->id) }}"
                                                                    class="dropdown-item"> <i class="fa-solid fa-plus"></i>
                                                                    Add new
                                                                    trial</a>
                                                            </li>
                                                        @endif
                                                        @permission('request-schedule')
                                                            <li>
                                                                <a href="{{ route('management.request-schedule', [$data->parent_id, $student->id]) }}"
                                                                    class="dropdown-item">
                                                                    <i class="fa-solid fa-magnifying-glass"></i> Search Teacher
                                                                </a>
                                                            </li>
                                                        @endpermission
                                                        <li>
                                                            <a href="{{ route('management.members.edity', [$data->parent_id, $student->id]) }}"
                                                                class="dropdown-item">
                                                                <i class="fa-regular fa-pen-to-square"></i> Edit
                                                                {{ $student->name }}
                                                            </a>
                                                        </li>
                                                        @permission('delete-students')
                                                            <li>
                                                                <form
                                                                    action="{{ route('management.members.destroy', $student->id) }}"
                                                                    style="" class="" method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <a href="javascript:" class="dropdown-item deleteStud">
                                                                        <i class="fa-regular fa-trash-can"></i> Delete
                                                                        {{ $student->name }}
                                                                    </a>
                                                                </form>
                                                            </li>
                                                        @endpermission
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach


                                </tbody>
                            </table>
                        </div>
                        {{-- </div> --}}
                    </div>
                </div>
            </div>
        </div>

        @php
            $courses = [];
            foreach ($data->courses as $course) {
                if (is_null($course->deleted_at)) {
                    $courses[] = $course;
                }
            }
        @endphp

        @php
            $deletedCourses = [];
            foreach ($data->courses as $deleted_course) {
                if (!is_null($deleted_course->deleted_at)) {
                    $deletedCourses[] = $deleted_course;
                }
            }
        @endphp

        <div id="courses_section">
            @if (!empty($courses))
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>List of Courses</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive text-nowrap">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Start Date</th>
                                            <th>Teacher Name</th>
                                            <th>Course Name/SER</th>
                                            <th>Total Hours</th>
                                            <th>Courses Status</th>
                                            <th>Certificates</th>
                                            <th>History</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">
                                        @foreach ($data->courses as $item)
                                            @if (is_null($item->deleted_at))
                                                <tr>
                                                    <td>{{ $item->start_date }}</td>
                                                    <td><a
                                                            href="{{ route('management.teachers.showy', $item->teacher_id) }}">{{ teacher_name($item->teacher_id) }}</a>
                                                    </td>
                                                    <td><a type="button" class="course_details" data-bs-toggle="modal"
                                                            data-id="{{ $item->id }}" data-bs-target="#modalTop">
                                                            {{ course_name($item->course_id) }}</a>
                                                        <p><small>({{ $item->serial }}) </small></p>
                                                    </td>
                                                    <td><span class="badge bg-label-primary">{{ $item->total_hours }}H</span>
                                                    </td>
                                                    <td>
                                                        @if ($item->status == '0')
                                                            <span class="badge bg-label-danger">Inactive</span>
                                                        @elseif($item->status == '-1')
                                                            <span class="badge bg-label-danger">Stop</span>
                                                        @elseif($item->status == '1')
                                                            <span class="badge bg-label-primary">Active</span>
                                                        @elseif($item->status == '2')
                                                            <span class="badge bg-label-warning">Active&Unpaid</span>
                                                        @elseif($item->status == '3')
                                                            <span class="badge bg-label-danger">Suspended</span>
                                                        @elseif($item->status == '4')
                                                            <span class="badge bg-label-danger">Indebted</span>
                                                        @elseif($item->status == '5')
                                                            <span class="badge bg-label-success">Completed</span>
                                                        @endif
                                                        @if ($item->has_invoice == '-1')
                                                            <span class="badge bg-label-success">Free</span>
                                                        @endif
                                                    </td>
                                                    <td>

                                                        <a href="#" type="button"
                                                            class="badge bg-label-primary getDetailesCertificates"
                                                            data-id="{{ $item->id }}" data-bs-toggle="modal"
                                                            data-token="{{ csrf_token() }}" id="cer"
                                                            data-bs-target="#create-certificate">
                                                            <p class="mb-0">
                                                                {{ App\Models\Certificates::where('member_course_id', $item->id)->count() }}
                                                            </p>
                                                        </a>

                                                        <div class="dropdown d-inline-block">
                                                            <a class="badge bg-label-primary" type="button"
                                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="fa-solid fa-plus fa-lg"></i>
                                                            </a>
                                                            <ul class="dropdown-menu">
                                                                <li><a class="dropdown-item teacher_id"
                                                                        data-teacher_id="{{ $item->teacher_id }}"
                                                                        data-course_id="{{ $item->id }}"
                                                                        data-teacher_name="{{ teacher_name($item->teacher_id) }}"
                                                                        href="#" data-bs-toggle="modal"
                                                                        data-bs-target="#onboardHorizontalImageModal"><i
                                                                            class="bx bx-plus me-2"></i> Create Certificate</a>
                                                                </li>
                                                                <li>
                                                                    {{-- <a class="dropdown-item" href="#"><i class='bx bxs-file-doc me-2'></i>Upload Certificate</a> --}}

                                                                    <form
                                                                        action="{{ route('management.upload-certificate') }}"
                                                                        method="POST" id="uploadForm"
                                                                        style="position: relative;display:inline-block"
                                                                        enctype="multipart/form-data">
                                                                        <input type="file" id="fileInput" name="fileInput"
                                                                            style="position: absolute;opacity:0;width:100%;height:100%"
                                                                            class="">
                                                                        @csrf
                                                                        <input type="hidden" name="family_member_id"
                                                                            value="{{ $data->id }}">
                                                                        <input type="hidden" name="member_course_id"
                                                                            value="{{ $item->id }}">
                                                                        <a class="dropdown-item" href="#"><i
                                                                                class='bx bxs-file-doc me-2'></i>Upload
                                                                            Certificate</a>
                                                                    </form>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                    <td><a href="{{ route('management.CourseHistory', $item->id) }}">View</a>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button type="button"
                                                                class="btn btn-label-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="bx bx-dots-vertical-rounded"></i>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                @if (is_null($item->stop_at))
                                                                    @permission('copy-course')
                                                                        <li>
                                                                            <a href="{{ route('management.members.member_courses.create_new_copy', [$item->parent_id, $item->family_member_id, $item->id]) }} "
                                                                                class="dropdown-item"><i class='bx bx-copy'></i>
                                                                                Copy Course Data</a>
                                                                        </li>
                                                                    @endpermission
                                                                    @permission('add-free-class')
                                                                        <li>
                                                                            <a href="#" class="dropdown-item free_course"
                                                                                data-free_course="{{ $item->id }}"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#basicModal"><i
                                                                                    class='bx bx-plus'></i>
                                                                                Add Classes</a>
                                                                        </li>
                                                                    @endpermission
                                                                    @if ($item->has_invoice == '0')
                                                                        <li>
                                                                            <a href="#"
                                                                                class="dropdown-item course_assign_to_invoice"
                                                                                data-course_assign_id="{{ $item->id }}"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#assigninvoiceModal">
                                                                                <i class="fa-solid fa-share"></i> Assign This
                                                                                Course To Invoice
                                                                            </a>
                                                                        </li>
                                                                    @endif
                                                                    <li>
                                                                        <a href="javascript:" data-bs-toggle="modal"
                                                                            data-id="{{ $item->id }}"
                                                                            data-bs-target="#modalTop"
                                                                            class="dropdown-item course_details">
                                                                            <i class='bx bx-been-here'></i> Show TimeTable</a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="{{ route('management.CourseHistory', $item->id) }}"
                                                                            class="dropdown-item">
                                                                            <i class='bx bxs-calendar'></i> Show Current
                                                                            Course</a>
                                                                    </li>
                                                                    @if ($item->has_invoice != -1)
                                                                        <li>
                                                                            <a href="{{ route('management.defaultCourseHistory', $item->id) }}"
                                                                                class="dropdown-item">
                                                                                <i class='bx bxs-calendar'></i> Show Default
                                                                                Course</a>
                                                                        </li>
                                                                    @endif
                                                                    @permission('edit-course-status')
                                                                        <li>
                                                                            <a href="#" class="dropdown-item course_status"
                                                                                data-course_id="{{ $item->id }}"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#statusModal">
                                                                                <i class='bx bx-check'></i> Change Status</a>
                                                                        </li>

                                                                        <li>
                                                                            <a href="{{ route('management.members.member_courses.edit', [$item->parent_id, $item->family_member_id, $item->id]) }}"
                                                                                class="dropdown-item"><i
                                                                                    class="bx bx-edit-alt me-1"></i>
                                                                                Edit</a>
                                                                        </li>
                                                                    @endpermission
                                                                @endif
                                                                @if (!is_null($item->stop_at) && $item->family_member->status == 'Active')
                                                                    <li>
                                                                        <a href="{{ route('management.members.member_courses.activateCourse', [$item->parent_id, $item->family_member_id, $item->id]) }}"
                                                                            class="dropdown-item"><i
                                                                                class="bx bx-check me-1"></i>
                                                                            Activate course</a>
                                                                    </li>
                                                                @endif

                                                                {{-- @permission('delete-course') --}}
                                                                <li>

                                                                    <form
                                                                        action="{{ route('management.members.member_courses.destroy', [$item->parent_id, $item->family_member_id, $item->id]) }}"
                                                                        style="" class="deletForm" method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <a href="javascript:"
                                                                            class="dropdown-item deleteStud">
                                                                            <i class="fa-regular fa-trash-can"></i>
                                                                            Delete
                                                                        </a>
                                                                    </form>
                                                                </li>
                                                                {{-- @endpermission --}}


                                                            </div>

                                                        </div>
                                                    </td>
                                                </tr>
                                            @else
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if (!empty($deletedCourses))
                <div class="col-md-12 mt-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>List of Deleted Courses</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive text-nowrap">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Start Date</th>
                                            <th>Student Name</th>
                                            <th>Teacher Name</th>
                                            <th>Course Name/SER</th>
                                            <th>Total Hours</th>
                                            <th>Courses Status</th>
                                            <th>Certificates</th>
                                            <th>History</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">
                                        @foreach ($deletedCourses as $item)
                                            <tr>
                                                <td>{{ $item->start_date }}</td>
                                                <td>{{ $data->name }}</td>
                                                <td><a
                                                        href="{{ route('management.teachers.showy', $item->teacher_id) }}">{{ teacher_name($item->teacher_id) }}</a>
                                                </td>
                                                <td><a type="button" class="course_details" data-bs-toggle="modal"
                                                        data-id="{{ $item->id }}" data-bs-target="#modalTop">
                                                        {{ course_name($item->course_id) }}</a>
                                                    <p><small>({{ $item->serial }}) </small></p>
                                                </td>
                                                <td><span class="badge bg-label-primary">{{ $item->total_hours }}H</span>
                                                </td>
                                                <td>
                                                    @if ($item->status == '0')
                                                        <span class="badge bg-label-danger">Inactive</span>
                                                    @elseif($item->status == '1')
                                                        <span class="badge bg-label-primary">Active</span>
                                                    @elseif($item->status == '2')
                                                        <span class="badge bg-label-warning">Active&Unpaid</span>
                                                    @elseif($item->status == '3')
                                                        <span class="badge bg-label-danger">Suspended</span>
                                                    @elseif($item->status == '4')
                                                        <span class="badge bg-label-danger">Indebted</span>
                                                    @elseif($item->status == '5')
                                                        <span class="badge bg-label-success">Completed</span>
                                                    @endif
                                                    @if ($item->has_invoice == '-1')
                                                        <span class="badge bg-label-success">Free</span>
                                                    @endif
                                                </td>
                                                <td>

                                                    <a href="#" type="button"
                                                        class="badge bg-label-primary getDetailesCertificates"
                                                        data-id="{{ $item->id }}" data-bs-toggle="modal"
                                                        data-token="{{ csrf_token() }}" id="cer"
                                                        data-bs-target="#create-certificate">
                                                        <p class="mb-0">
                                                            {{ App\Models\Certificates::where('member_course_id', $item->id)->count() }}
                                                        </p>
                                                    </a>


                                                    <div class="dropdown d-inline-block">
                                                        <a class="badge bg-label-primary" type="button"
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="fa-solid fa-plus fa-lg"></i>
                                                        </a>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item teacher_id"
                                                                    data-teacher_id="{{ $item->teacher_id }}"
                                                                    data-course_id="{{ $item->id }}"
                                                                    data-teacher_name="{{ teacher_name($item->teacher_id) }}"
                                                                    href="#" data-bs-toggle="modal"
                                                                    data-bs-target="#onboardHorizontalImageModal"><i
                                                                        class="bx bx-plus me-2"></i> Create Certificate</a>
                                                            </li>
                                                            <li>
                                                                {{-- <a class="dropdown-item" href="#"><i class='bx bxs-file-doc me-2'></i>Upload Certificate</a> --}}

                                                                <form action="{{ route('management.upload-certificate') }}"
                                                                    method="POST" id="uploadForm"
                                                                    style="position: relative;display:inline-block"
                                                                    enctype="multipart/form-data">
                                                                    <input type="file" id="fileInput" name="fileInput"
                                                                        style="position: absolute;opacity:0;width:100%;height:100%"
                                                                        class="">
                                                                    @csrf
                                                                    <input type="hidden" name="family_member_id"
                                                                        value="{{ $data->id }}">
                                                                    <input type="hidden" name="member_course_id"
                                                                        value="{{ $item->id }}">
                                                                    <a class="dropdown-item" href="#"><i
                                                                            class='bx bxs-file-doc me-2'></i>Upload
                                                                        Certificate</a>
                                                                </form>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>

                                                <td><a href="{{ route('management.CourseHistory', $item->id) }}">View</a>
                                                </td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button type="button"
                                                            class="btn btn-label-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="bx bx-dots-vertical-rounded"></i>
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <li>
                                                                <form
                                                                    action="{{ route('management.members.member_course.restore', [$item->parent_id, $item->family_member_id, $item->id]) }}"
                                                                    style="" class="deletForm" method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <a href="javascript:" class="dropdown-item restoreStud">
                                                                        <i class="fa-solid fa-rotate-right"></i>
                                                                        Restore Course
                                                                    </a>
                                                                </form>
                                                            </li>
                                                            <li>
                                                                <form
                                                                    action="{{ route('management.members.member_courses.destroy', [$item->parent_id, $item->family_member_id, $item->id]) }}"
                                                                    style="" class="deletForm" method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <a href="javascript:" class="dropdown-item deleteStud">
                                                                        <i class="fa-regular fa-trash-can"></i>
                                                                        ForceDelete Course
                                                                    </a>
                                                                </form>
                                                            </li>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="modal" id="create-certificate" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id=""><span class="badge bg-label-primary">Certificate
                                Details</span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive text-nowrap">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Certificate</th>
                                        <th>Options</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0" id="backData">
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal" id="modalTop" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id=""><span class="badge bg-label-primary">Student
                                Timetable</span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive text-nowrap">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Week Days</th>
                                        <th>Time</th>
                                        <th>Duration</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0" id="schedule-body">
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                            Close
                        </button>
                    </div>
                </div>

            </div>

        </div>

        <div class="modal fade" id="assigninvoiceModal" tabindex="-1" aria-labelledby="assignInvoiceLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">All Invoice For This Parent </h5>
                    </div>

                    <form id="assigninvoiceForm" action="{{ route('management.assignInvoice') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <input type="hidden" name="course_id" id="course_id_form_assign" value="">
                            <label class="fw-bolder col-12">Assign course to invoice</label>
                            <select name="invoice" class="form-select" id="invoice_id">
                                @php
                                    $invoices = Invoice::where('parent_id', $data->parent_id)->get();
                                @endphp
                                @foreach ($invoices as $invoice)
                                    <option id="status_{{ $invoice->id }}" value="{{ $invoice->id }}">
                                        {{ $invoice->serial }} ({{ $invoice->price }} {{ $invoice->currency }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
        <div class="modal" id="suspend" tabindex="-1">
            <div class="modal-dialog">
                <form action="{{ route('management.student.stop.store', $data->id) }}" method="POST">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id=""><span class="badge bg-danger">Suspend Student</span>
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-danger">*Please note when you suspend student all courses will <b>Suspended</b>
                                if
                                invoices paid and will <b>indept</b> if invoices due </p>
                            <label for=""> Returned date</label>
                            <input type="date" class="form-control basicFlatpickr" required name="date">
                            <label for=""> Note<b class="text-danger">*</b></label>
                            <textarea name="note" rows="3" class="form-control" required placeholder="Write notes: date,notes and etc"></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-label-success">
                                Submit
                            </button>
                            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                Close
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- Original Modal -->
        <!-- Original Modal -->
        <div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4>Change Course Status</h4>
                    </div>
                    <form id="statusForm" action="{{ route('management.members.member_courses.update_status') }}"
                        method="POST">
                        @csrf
                        <input type="hidden" id="course_status_id" name="member_course_id" />
                        <div class="modal-body">
                            <div class="row">
                                <div class="col mb-3">
                                    <input type="hidden" name="course_id" id="course_id_form" value="">
                                    <select name="status" class="form-select" id="statement">
                                        <option id="status_n1" value="-1"><i class='bx bx-check'></i>Mark as Stop
                                        </option>
                                        <option id="status_2" value="2"><i class='bx bx-check'></i>Mark as Active &
                                            Unpaid
                                        </option>
                                        <option id="status_1" value="1"><i class='bx bx-check'></i>Mark as Active &
                                            Paid
                                        </option>
                                        <option id="status_5" value="5"><i class='bx bx-check'></i>Mark as Completed
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" id="submitBtn">Submit</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="stop" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form method="POST" action="{{ route('management.stop.member.store', $data->id) }}">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id=""><span class="badge bg-danger">Stop Student</span>
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-danger">*Please note when you stop student all courses will <b>Suspended</b> if
                                    invoices paid and will <b>indept</b> if invoices due </p>
                                <label for=""> Note<b class="text-danger">*</b></label>
                                <textarea name="note" rows="3" class="form-control" required placeholder="Write notes: date,notes and etc"></textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-label-primary">
                                    Submit
                                </button>
                                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                    Close
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="basicModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form method="POST" id="addClass_form" action="{{ route('management.add.classes') }}">
                        @csrf
                        <input type="hidden" name="member_course_id" class="free_course_input" value="">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel1">Add Lesson <span
                                    class="badge bg-label-primary">Student Timezone</span></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="roleEx7" class="form-label">Date</label>
                                    <input type="date" class="form-control basicFlatpickr_add_classes"
                                        value="{{ old('date') }}" name="date" placeholder="YYYY-MM-DD"
                                        id="roleEx7">
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="roleEx7w" class="form-label">Time</label>
                                    <input type="time" class="form-control timeFlatpickr" name="time"
                                        value="{{ old('time') }}" placeholder="H:m" id="roleEx7w">
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="duration" class="form-label">Duration</label>
                                    <select name="duration" class="form-select" id="duration">
                                        <option value="15" {{ old('duration') == '15' ? 'selected' : '' }}>15</option>
                                        <option value="30" {{ old('duration') == '30' ? 'selected' : '' }}
                                            {{ is_null(old('duration')) ? 'selected' : '' }}>30
                                        </option>
                                        <option value="45" {{ old('duration') == '45' ? 'selected' : '' }}>45
                                        </option>
                                        <option value="60" {{ old('duration') == '60' ? 'selected' : '' }}>60
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="teacher" class="form-label">Teacher Name</label>
                                    <select name="teacher" class="form-select select2 mb-3" id="teacher">
                                        <option value="0">Same teacher</option>
                                        @php
                                            $teachers = App\Models\Teacher::select(
                                                'id',
                                                'first_name',
                                                'last_name',
                                            )->get();
                                        @endphp
                                        @foreach ($teachers as $teacher)
                                            <option value="{{ $teacher->id }}">{{ $teacher->first_name }}
                                                {{ $teacher->last_name }} </option>
                                        @endforeach

                                    </select>

                                    <label for="statement" class="form-label">Accounting Statement <small
                                            class="badge bg-label-warning">(According to the teacher)</small>
                                    </label>
                                    <select name="accounting_statement" class="form-select" id="statement">
                                        <option value="1">Paid</option>
                                        <option value="3">Free</option>
                                    </select>

                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                Close
                            </button>
                            <button type="submit" class="btn btn-primary" id="add_classes_sbmt_btn">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Form with Image horizontal Modal -->
            <div class="modal-onboarding modal fade animate__animated" id="onboardHorizontalImageModal" tabindex="-1"
                aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content text-center">
                        <div class="modal-header border-0">
                        </div>
                        <div class="modal-body onboarding-horizontal p-0">
                            <div class="onboarding-media">
                                <img src="../../assets/img/illustrations/boy-verify-email-light.png"
                                    alt="boy-verify-email-light" width="273" class="img-fluid"
                                    data-app-dark-img="illustrations/boy-verify-email-dark.png"
                                    data-app-light-img="illustrations/boy-verify-email-light.png" />
                            </div>
                            <div class="onboarding-content mb-0">
                                <h4 class="onboarding-title text-body">Certificate information</h4>
                                <div class="onboarding-info">
                                    In this certificate, you can add additional information
                                    including description.
                                </div>
                                <form action="{{ route('management.create_certificate') }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        {{-- <input type="text" name="teacher_id" class="teacher_id_input" value=""> --}}
                                        <input type="hidden" name="teacher_id" class="teacher_id_input" value="">

                                        <input type="hidden" name="family_member_id" value="{{ $data->id }}">
                                        <input type="hidden" name="member_course_id" id="member_course_id"
                                            class="member_course_id_input" value="">
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label for="nameEx7" class="form-label">Student Name</label>
                                                <input class="form-control" type="text" name='student_name'
                                                    value="{{ student_name($data->id) }}" />
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label for="nameEx7" class="form-label">Teacher Name</label>
                                                <input class="form-control teacher_name_input" type="text"
                                                    name='teacher_name' tabindex="0" id="nameEx7" />
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label for="nameEx7" class="form-label">Description</label>
                                                <textarea class="form-control" id="exampleFormControlTextarea1" name='description' rows="1"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label for="roleEx7" class="form-label">Date</label>
                                                <input type="date" name="date_certificate"
                                                    class="form-control flatpickrdate" placeholder="YYYY-MM-DD"
                                                    id="flatpickr-date">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                            Close
                                        </button>
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!--/ Form with Image horizontal Modal -->
    @endsection
    @section('scripts')
        <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
        <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
        <script>
            $(document).ready(function() {
                $('.course_assign_to_invoice').on('click', function() {
                    var courseId = $(this).data('course_assign_id');
                    $('#course_id_form_assign').val(courseId); // Set the value of the hidden input field
                });
            });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                $('#submitBtn').on('click', function(e) {
                    e.preventDefault(); // Prevent the default form submission
                    $('#statusModal').modal('hide');
                    var form = $(this).parents('form');
                    Swal.fire({
                        html: `Are you sure you want to <strong>Change Status</strong> ?`,
                        icon: "question",
                        buttonsStyling: false,
                        showCancelButton: true,
                        confirmButtonText: "Yes!",
                        cancelButtonText: 'Cancel',
                        customClass: {
                            confirmButton: "btn btn-primary mr-2",
                            cancelButton: "btn btn-danger ml-3"
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                            $('#')
                        }
                    });
                });

            });
        </script>

        <script>
            $('#add_classes_sbmt_btn').on('click', function(event) {
                event.preventDefault()
                let formData = {};
                for (var pair of new FormData(document.getElementById('addClass_form'))) {
                    if (pair[0] !== '_method') {
                        formData[pair[0]] = pair[1];
                    }
                }

                var form = $(this).parents('form');

                $.ajax({
                    url: link + "/management/check-add-class",
                    method: "POST",
                    data: formData,
                    breforeSend: function() {},
                    success: function(data) {
                        if (data.status === 1) {
                            form.submit();
                        } else if (data.status === -1) {
                            Swal.fire({
                                title: "Error",
                                html: `Something went wrong, session was not found`,
                                icon: "error",
                                buttonsStyling: false,
                            })
                        } else {
                            Swal.fire({
                                html: `Are you sure you want to <strong>Add Course</strong> ?<br><br> <span class="fs-6">${data.msg}</span>`,
                                icon: "question",
                                buttonsStyling: false,
                                showCancelButton: true,
                                confirmButtonText: "Yes!",
                                cancelButtonText: 'Cancel',
                                customClass: {
                                    confirmButton: "btn btn-primary mr-2",
                                    cancelButton: "btn btn-danger ml-3"
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    form.submit();
                                }
                            });
                        }
                    }
                })
            })

            $('.deleteStud').on('click', function(e) {
                e.preventDefault();
                var form = $(this).parents('form');
                Swal.fire({
                    html: `Are you sure you want to <strong>Delete</strong> ?`,
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Ok!",
                    cancelButtonText: 'Nope, cancel it',
                    customClass: {
                        confirmButton: "btn btn-primary mr-2",
                        cancelButton: "btn btn-danger ml-3"
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            $('.restoreStud').on('click', function(e) {
                e.preventDefault();
                var form = $(this).parents('form');
                Swal.fire({
                    html: `Are you sure you want to <strong>Restore</strong> ?`,
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Ok!",
                    cancelButtonText: 'Nope, cancel it',
                    customClass: {
                        confirmButton: "btn btn-primary mr-2",
                        cancelButton: "btn btn-danger ml-3"
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            $('.select2').select2({
                dropdownParent: $('#basicModal')
            });

            $(function() {

                $('.free_course').on('click', function() {
                    var courseID = $(this).data('free_course');
                    $('.free_course_input').val(courseID);

                });

                $('.teacher_id').on('click', function() {
                    var teacher_id = $(this).data('teacher_id');
                    $('.teacher_id_input').val(teacher_id)
                    // alert(teacher_id);
                });

                $('.teacher_id').on('click', function() {
                    var teacher_id = $(this).data('teacher_name');
                    $('.teacher_name_input').val(teacher_id)
                    // alert(teacher_id);
                });

                $('#member_course_id').on('click', function() {
                    var member_course_id = $(this).data('course_id');
                    console.log(member_course_id);
                    $('.member_course_id_input').val(member_course_id);
                });

                $('.activateStud').on('click', function(e) {
                    e.preventDefault();
                    var form = $(this).parents('form');
                    Swal.fire({
                        html: `Are you sure you want to <strong>Activate</strong> ?`,
                        icon: "question",
                        buttonsStyling: false,
                        showCancelButton: true,
                        confirmButtonText: "Yes, Activate!",
                        cancelButtonText: 'Nope, cancel it',
                        customClass: {
                            confirmButton: "btn btn-primary",
                            cancelButton: "btn btn-danger"
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });

                    $('.deactivateStud').on('click', function(e) {
                        e.preventDefault();
                        var form = $(this).parents('form');
                        Swal.fire({
                            html: `Are you sure you want to <strong>Deactive</strong> ?`,
                            icon: "question",
                            buttonsStyling: false,
                            showCancelButton: true,
                            confirmButtonText: "Yes, Deactive!",
                            cancelButtonText: 'Nope, cancel it',
                            customClass: {
                                confirmButton: "btn btn-primary",
                                cancelButton: "btn btn-danger"
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });

                    });


                    $('.deleteTrial').on('click', function(e) {
                        e.preventDefault();
                        var form = $(this).parents('form');
                        Swal.fire({
                            html: `Are you sure you want to <strong>Delete</strong> ?`,
                            icon: "question",
                            buttonsStyling: false,
                            showCancelButton: true,
                            confirmButtonText: "Ok!",
                            cancelButtonText: 'Nope, cancel it',
                            customClass: {
                                confirmButton: "btn btn-primary mr-2",
                                cancelButton: "btn btn-danger ml-3"
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    });

                });

                $('.course_status').on('click', function() {
                    var courseId = $(this).data('course_id');
                    let course_status = $(this).data('status')
                    $('#course_status_id').val(courseId); // Set the value of the hidden input field
                    $('#status_' + course_status).attr('disabled', true);
                });

                $('#courses_btn').on('click', function() {
                    $('#courses_section').attr('style', '')
                    $('#brothers_section').attr('style', 'display: none;')
                    $('#trials_section').attr('style', 'display: none;')
                    $('#courses_btn').attr('class', 'btn btn-primary me-4 w-30')
                    $('#trials_btn').attr('class', 'btn w-30')
                    $('#brothers_btn').attr('class', 'btn w-30')
                });

                $('#trials_btn').on('click', function() {
                    $('#trials_section').attr('style', '')
                    $('#brothers_section').attr('style', 'display: none;')
                    $('#courses_section').attr('style', 'display: none;')
                    $('#trials_btn').attr('class', 'btn btn-primary w-30')
                    $('#brothers_btn').attr('class', 'btn me-4 w-30')
                    $('#courses_btn').attr('class', 'btn me-4 w-30')
                });
                $('#brothers_btn').on('click', function() {
                    $('#brothers_section').attr('style', '')
                    $('#courses_section').attr('style', 'display: none;')
                    $('#trials_section').attr('style', 'display: none;')
                    $('#brothers_btn').attr('class', 'btn btn-primary w-30')
                    $('#trials_btn').attr('class', 'btn me-4 w-30')
                    $('#courses_btn').attr('class', 'btn me-4 w-30')
                });
                $('.course_details').on('click', function(e) {
                    e.preventDefault();
                    var num = $(this).data('id');
                    var getCoursesUrl = ("{{ url('/management/get-course-schedule/') }}") + '/' + num;
                    $.ajax({
                        url: getCoursesUrl,
                        type: 'get',
                        success: function(data) {
                            allCourseSchedule = data;
                            $("#schedule-body").html('');


                            if (allCourseSchedule.length) {
                                allCourseSchedule.forEach((schedule) => {
                                    let element = `<tr>
                    <td> ${schedule.value}</td>
                    <td> ${schedule.time}</td>
                    <td> <span class='badge bg-label-primary'>${schedule.duration} mins</span> </td>
                    </tr>`
                                    $("#schedule-body").append(element);
                                });
                            } else {
                                $("#schedule-body").append(
                                    '<tr> <td colspan="10" class="text-center" style="font-weight: bold;font-size: x-large;color: red;"> No Schedule Found </td>  </tr>'
                                );
                            }
                        }
                    });
                })


                $('.timeFlatpickr').flatpickr({
                    enableTime: true,
                    noCalendar: true,
                });
                $('.basicFlatpickr').flatpickr({
                    minDate: 'today',
                });
                $('.basicFlatpickr_add_classes').flatpickr({
                    minDate: "today"
                });

                $('.flatpickrdate').flatpickr({
                    minDate: 'today',
                });

                $('#fileInput').on('change', function() {
                    $('#uploadForm').submit();
                })


                $('.getDetailesCertificates').on('click', function(e) {
                    var token = $(this).data('token')
                    var id = $(this).data('id');
                    $.ajax({
                        url: "{{ route('management.certificates-student') }}",
                        method: "POST",
                        data: {
                            "_token": token,
                            "id": id
                        },
                        beforeSend: function() {
                            $('#backData').html('<div class="loader"></div>');
                        },
                        success: function(data) {
                            if (data.status == '1') {
                                console.log(data.msg);
                                $('#backData').html(data.msg);
                            }
                        },
                    })
                });
            });
        </script>
    @endsection
@endpermission
