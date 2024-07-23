@php
    use Carbon\Carbon;
    use App\Models\MemberCourseDetails;
    $cancel_alert = 0;
@endphp
@if ($count_cancle >= $data->count && $data->count > -1)
    @php
        $cancel_alert = 1;
    @endphp
@endif
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
@endsection
@extends('management.layouts.app')
@php
    $haspermissionClassAction = false;
@endphp
@permission('class-action')
    @php $haspermissionClassAction = true; @endphp
@endpermission
@section('content')

    <!-- Hoverable Table rows -->
    <div class="col-12">
        <div class="card">
            <div class="d-flex justify-content-between">

                <h5 class="card-header">Course Details @if ($cancel_alert == 1)
                        <span class="text-danger">You have reached the number of cancellations allowed </span>
                    @endif
                </h5>
                @if (!is_null($data->deleted_at))
                    <div class="mt-3 me-3">
                        <form
                            action="{{ route('management.members.member_course.restore', [$data->parent_id, $data->family_member_id, $data->id]) }}"
                            class="btn btn-label-primary deletForm" method="POST">
                            @csrf
                            @method('PUT')
                            <a href="javascript:" class="dropdown-item restoreStud">
                                <i class="fa-solid fa-rotate-right"></i>
                                Restore
                            </a>
                        </form>

                        <form
                            action="{{ route('management.members.member_courses.destroy', [$data->parent_id, $data->family_member_id, $data->id]) }}"
                            class="btn btn-label-danger deletForm" method="POST">
                            @csrf
                            @method('DELETE')
                            <a href="javascript:" class="dropdown-item deleteStud">
                                <i class="fa-regular fa-trash-can"></i>
                                Force Delete
                            </a>
                        </form>

                    </div>
                @else
                    <div class="card-header dropdown">
                        <button type="button" class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">


                            @if (is_null($data->stop_at))
                                @permission('copy-course')
                                    <li>
                                        <a href="{{ route('management.members.member_courses.create_new_copy', [$data->parent_id, $data->family_member_id, $data->id]) }} "
                                            class="dropdown-item"><i class='bx bx-copy'></i>
                                            Copy Course Data</a>
                                    </li>
                                @endpermission
                                @permission('add-free-class')
                                    <li>
                                        <a href="#" class="dropdown-item free_course"
                                            data-free_course="{{ $data->id }}" data-bs-toggle="modal"
                                            data-bs-target="#basicModal"><i class='bx bx-plus'></i>
                                            Add Classes</a>

                                    </li>
                                @endpermission
                                @if ($data->has_invoice != -1)
                                    <li>
                                        <a href=""></a>
                                        <a href="{{ route('management.defaultCourseHistory', $data->id) }}"
                                            class="dropdown-item course_status">
                                            <i class='bx bxs-calendar'></i> Show Default Course</a>
                                    </li>
                                @endif
                                @permission('edit-course-status')
                                    <li>
                                        <a href="#" class="dropdown-item course_status"
                                            data-course_id="{{ $data->id }}" data-bs-toggle="modal"
                                            data-bs-target="#statusModal">
                                            <i class='bx bx-check'></i> Change Status</a>
                                    </li>

                                    <li>
                                        <a href="{{ route('management.members.member_courses.edit', [$data->parent_id, $data->family_member_id, $data->id]) }}"
                                            class="dropdown-item"><i class="bx bx-edit-alt me-1"></i>
                                            Edit</a>
                                    </li>
                                @endpermission
                            @endif
                            @if (!is_null($data->stop_at))
                                <li>
                                    <a href="{{ route('management.members.member_courses.activateCourse', [$data->parent_id, $data->family_member_id, $data->id]) }}"
                                        class="dropdown-item"><i class="bx bx-check me-1"></i>
                                        Activate course</a>
                                </li>
                            @endif

                            <li>

                                <form
                                    action="{{ route('management.members.member_courses.destroy', [$data->parent_id, $data->family_member_id, $data->id]) }}"
                                    style="" class="deletForm" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <a href="javascript:" class="dropdown-item deleteStud">
                                        <i class="fa-regular fa-trash-can"></i>
                                        Delete
                                    </a>
                                </form>
                            </li>
                        </div>
                    </div>
                @endif
            </div>

            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover table-bordered">
                        <tbody class="table-border-bottom-0">
                            <tr>
                                <th>Serial number</th>
                                <td>{{ $data->serial }}</td>

                                <th>Start Date</th>
                                <td>{{ $data->start_date }}</td>
                            </tr>
                            <tr>
                                <th>Student name</th>
                                <td>
                                    <a href="{{ route('management.members.show', $data->family_member_id) }}">
                                        {{ student_name($data->family_member_id) }}
                                    </a>
                                </td>

                                <th>Total hours</th>
                                <td>{{ $data->update_hours }}</td>
                            </tr>
                            <tr>
                                <th>Parent name</th>
                                <td>
                                    <a href="{{ route('management.families.showy', $data->parent_id) }}">
                                        {{ parent_name($data->parent_id) }}
                                    </a>
                                </td>

                                <th>Course name</th>
                                <td>{{ course_name($data->course_id) }}</td>
                            </tr>
                            <tr>
                                <th>Teacher name</th>
                                <td>
                                    <a href="{{ route('management.teachers.showy', $data->teacher_id) }}">
                                        {{ teacher_name($data->teacher_id) }}
                                    </a>
                                </td>

                                @permission('show-invoice')
                                    <th>Invoice</th>
                                    <td>
                                        @if ($data->has_invoice == '0')
                                            @permission('create-families-invoices')
                                                <a href="{{ route('management.invoices.createParentInvoice', $data->parent_id) }}">
                                                    Create Invoice
                                                </a>
                                            @endpermission
                                        @elseif ($data->has_invoice == '-1')
                                            <span class="badge bg-label-primary">Free course</span>
                                        @else
                                            <a href="{{ route('management.invoices.show', $data->has_invoice) }}">
                                                Show
                                            </a>
                                        @endif

                                    </td>
                                @endpermission
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if ($data->status == '0')
                                        <span class="badge bg-label-danger">Inactive</span>
                                    @elseif($data->status == '1')
                                        <span class="badge bg-label-success">Active</span>
                                    @elseif($data->status == '2')
                                        <span class="badge bg-label-warning">Active&Unpaid</span>
                                    @elseif($data->status == '3')
                                        <span class="badge bg-label-danger">Suspended</span>
                                    @elseif($data->status == '4')
                                        <span class="badge bg-label-danger">Indebted</span>
                                    @elseif($data->status == '5')
                                        <span class="badge bg-label-success">Completed</span>
                                    @endif
                                </td>

                                <th>Schedual</th>
                                <td><a href="#" class="course_details" data-bs-toggle="modal"
                                        data-id="{{ $data->id }}" data-bs-target="#modalTop">Show timetable</a></td>
                            </tr>
                            <tr>
                                <th>Price</th>
                                <td colspan="3">{{ $data->price }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card mt-4">
            <div class="d-flex justify-content-between"><h5 class="card-header">Course History</h5>
                @permission('export-classes')
                <div class="me-3 mt-4">
                    <a href="{{  route('management.export-classes',$data->id)}}" class="btn btn-success">Export Classes</a>
                </div>
                @endpermission

            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Class Date & Time <small class="badge bg-primary">Student</small></th>
                                <th>Teacher Name</th>
                                <th>Duration</th>
                                <th>Class Summary</th>
                                <th>Homework</th>
                                <th>Note</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($mergedDetails as $key => $item)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td>{{ day_name($item->day) }}, {{ date('d M o ', strtotime($item->student_date)) }}
                                        <p>
                                            {{ date('g:i A', strtotime($item->student_time)) }}
                                        </p>
                                    </td>
                                    <td>
                                        <a href="{{ route('management.teachers.showy', $item->teacher_id) }}">
                                            {{ teacher_name($item->teacher_id) }}
                                        </a>
                                    </td>
                                    <td>{{ $item->duration }} min </p>
                                    </td>
                                    <td> {{ $item->summary ?? '--' }} </td>
                                    <td> {{ $item->homework ?? '--' }} </td>
                                    <td>{{ $item->note ?? '--' }}</td>
                                    <td>

                                        <a href="{{ route('management.ClassHistory', $item->id) }}"
                                            data-status="{{ $item->id }}">
                                            {!! getStatusBadge($item->status) !!}<br>
                                            {!! !is_null($item->re_status)
                                                ? getStatusBadge($item->re_status) .
                                                    '<a href="' .
                                                    route('management.ClassHistory', $item->reschedual_from) .
                                                    '">(from)</a>'
                                                : '' !!}
                                            <p><small> Show Details </small></p>
                                        </a>
                                    </td>
                                    <td>
                                        <button type="button"
                                            class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            @if ($haspermissionClassAction)
                                                <a class="dropdown-item reverseClass"
                                                    data-csrf_token="{{ csrf_token() }}"
                                                    data-session_id="{{ $item->id }}" href="#">
                                                    <i class='bx bx-revision'></i>
                                                    Reverse Action
                                                </a>

                                                <a class="dropdown-item add-queue" data-bs-toggle="modal"
                                                    data-bs-target="#addQueueAction"
                                                    data-session_id="{{ $item->id }}" href="javascript:void(0);">
                                                    <i class='bx bx-plus'></i>
                                                    Add Queue
                                                </a>
                                                @if ($item->status == '1')
                                                    <a class="dropdown-item markAsAttended" data-bs-toggle="modal"
                                                        data-bs-target="#markAsAttended"
                                                        data-session_id="{{ $item->id }}"
                                                        href="javascript:void(0);"><i class='bx bx-check'></i>
                                                        Attend Class</a>
                                                    @php
                                                        if (is_null($item->group_id)) {
                                                            if ($item->parent->course_type == 0) {
                                                                $last_session = MemberCourseDetails::where(
                                                                    'member_course_id',
                                                                    $item->member_course_id,
                                                                )
                                                                    ->orderBy('student_date', 'DESC')
                                                                    ->first();

                                                                $student_date = Carbon::parse(
                                                                    $last_session->student_date,
                                                                );

                                                                $invoice_day = $student_date
                                                                    ->copy()
                                                                    ->setDay($item->parent->invoice_day);

                                                                if ($invoice_day->lessThan($student_date)) {
                                                                    $invoice_day->addMonth();
                                                                }
                                                            }
                                                        }
                                                    @endphp
                                                    @php
                                                        if (is_null($item->group_id)) {
                                                            if ($item->parent->course_type == 0) {
                                                                $last_session = MemberCourseDetails::where(
                                                                    'member_course_id',
                                                                    $item->member_course_id,
                                                                )
                                                                    ->orderBy('student_date', 'DESC')
                                                                    ->first();

                                                                $student_date = Carbon::parse(
                                                                    $last_session->student_date,
                                                                );

                                                                $invoice_day = $student_date
                                                                    ->copy()
                                                                    ->setDay($item->parent->invoice_day);

                                                                if ($invoice_day->lessThan($student_date)) {
                                                                    $invoice_day->addMonth();
                                                                }
                                                            }
                                                        }
                                                    @endphp
                                                    <a class="dropdown-item cancelMarkClass"
                                                        data-class_date="{{ $item->student_date }}"
                                                        data-class_time="{{ $item->student_time }}"
                                                        data-teacher_id="{{ $item->teacher_id }}"
                                                        data-duration="{{ $item->duration }}"
                                                        @if (is_null($item->group_id)) data-course_type="{{ $item->parent->course_type }}"
                                                       @if ($item->parent->course_type == 0)
                                                           data-invoice_date="{{ $invoice_day->lessThan(Carbon::now()) ? $invoice_day->addMonth()->subDay() : $invoice_day->subDay() }}" @endif
                                                        @endif
                                                        data-bs-toggle="modal" data-bs-target="#cancelClass"
                                                        data-session_id="{{ $item->id }}"
                                                        data-type="{{ $item->type }}"
                                                        href="javascript:void(0);"><i class='bx bx-x'></i>
                                                        Cancel Class</a>
                                                    @if ($item->type != 3)
                                                        <a class="dropdown-item editClass" data-bs-toggle="modal"
                                                            data-bs-target="#editClass"
                                                            data-class_date="{{ $item->teacher_date }}"
                                                            data-class_time="{{ $item->teacher_time }}"
                                                            data-teacher_id="{{ $item->teacher_id }}"
                                                            data-duration="{{ $item->duration }}"
                                                            data-session_id="{{ $item->id }}"
                                                            data-type="{{ $item->type }}" href="javascript:void(0);"><i
                                                                class='bx bx-edit-alt'></i>
                                                            Edit Class</a>
                                                    @endif
                                                    <a class="dropdown-item markAsAbsent" data-bs-toggle="modal"
                                                        data-bs-target="#markAsabsent"
                                                        data-session_id="{{ $item->id }}"
                                                        data-session_type="{{ $item->type }}"
                                                       @if (is_null($item->group_id)) data-course_type="{{ $item->parent->course_type }}"
                                                       @if ($item->parent->course_type == 0)
                                                           data-invoice_date="{{ $invoice_day->lessThan(Carbon::now()) ? $invoice_day->addMonth()->subDay() : $invoice_day->subDay() }}" @endif
                                                       @endif
                                                        href="javascript:void(0);"><i class='bx bxs-user-x'></i>
                                                        Absent Class</a>
                                                @endif
                                            @endif
                                            @if (!in_array($item->status, ['4', '8']))
                                                <li>
                                                    <form
                                                        action="{{ route('management.members.member_course_details.delete_session', $item->member_course_id) }}"
                                                        style="display: block" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <input name="member_course_id" type="hidden"
                                                            value="{{ $item->member_course_id }}" />
                                                        <input name="session_id" type="hidden"
                                                            value="{{ $item->id }}" />
                                                        <a href="#" class="deleteStud dropdown-item">
                                                            <i class="me-2 fa-regular fa-trash-can"></i>
                                                            Delete
                                                        </a>
                                                    </form>
                                                </li>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <h5 class="card-header">Course Activity</h5>
            <div class="card-body">
                <ul class="timeline">
                    @php
                        $style_of_dots = ['primary', 'success', 'warning', 'info'];
                    @endphp

                    @foreach ($timeline as $index => $timelines)
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point-wrapper"><span
                                    class="timeline-point timeline-point-{{ $style_of_dots[array_rand($style_of_dots)] }}"></span></span>
                            <div class="timeline-event">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="timeline-header mb-1">
                                            <h6 class="mb-0">{{ ucwords($timelines->description) }} </h6>
                                            <small
                                                class="text-muted">{{ Carbon::parse($timelines->created_at)->isoFormat('Do MMMM YYYY, hh:mm A') }}</small>
                                        </div>
                                        <p class="mb-2">{{ admin_name($timelines->causer_id) }}
                                            {{ ucwords($timelines->description) }} {{ ucwords($timelines->log_name) }}
                                        </p>
                                    </div>
                                    @if (ucwords($timelines->description) == 'Updated')
                                        <div>
                                            <button type="button" class="btn btn-label-primary getDetaislData"
                                                data-type="updated" data-id="{{ $timelines->id }}"
                                                data-token="{{ csrf_token() }}" data-bs-toggle="modal"
                                                data-bs-target="#logdetailsModal">
                                                Show details
                                            </button>
                                        </div>
                                    @endif
                                </div>
                                {{-- if has file like invoice --}}
                                {{--
                            <div class="d-flex">
                                <a href="javascript:void(0)" class="me-3">
                                    <img src="{{asset('storage/assets/img/icons/misc/pdf.png')}}" alt="PDF image" width="15" class="me-2">
                                    <span class="fw-medium text-body">invoices.pdf</span>
                                </a>
                            </div>
                            --}}
                                {{-- if has file like invoice --}}
                            </div>
                        </li>
                    @endforeach

                    <li class="timeline-end-indicator">
                        <i class="bx bx-check-circle"></i>
                    </li>
                </ul>
                <div class="text-end">
                    {{ $timeline->links() }}
                </div>
            </div>
        </div>
    </div>
    <!--/ Hoverable Table rows -->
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
                                    value="{{ old('date') }}" name="date" placeholder="YYYY-MM-DD" id="roleEx7">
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
                                <label for="teacher" class="form-label ">Teacher Name</label>
                                <select name="teacher" class="form-select mb-3 " id="teacher">
                                    <option value="0">Same teacher</option>
                                    @php
                                        $teachers = App\Models\Teacher::select('id', 'first_name', 'last_name')->get();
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
    <div class="modal" id="modalTop" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id=""><span class="badge bg-label-primary">Student Timetable</span>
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
    <div class="modal fade" id="logdetailsModal" tabindex="-1" aria-labelledby="logdetailsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="logdetailsModalLabel">Details</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="backData">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Change Course Status</h4>
                </div>
                <form id="statusForm" action="{{ route('management.members.member_courses.update_status') }}"
                    method="POST">
                    @csrf
                    <input type="hidden" value="{{ $data->id }}" name="member_course_id" />
                    <div class="modal-body">
                        <div class="row">
                            <div class="col mb-3">
                                <input type="hidden" name="course_id" id="course_id_form" value="">
                                <select name="status" class="form-select" id="statement">
                                    <option value="-1" @if ($data->status == -1) disabled @endif><i
                                            class='bx bx-check'></i>Mark as Stop
                                    </option>
                                    <option value="2" @if ($data->status == 2) disabled @endif><i
                                            class='bx bx-check'></i>Mark as Active & Unpaid
                                    </option>
                                    <option value="1" @if ($data->status == 1) disabled @endif><i
                                            class='bx bx-check'></i>Mark as Active & Paid
                                    </option>
                                    <option value="5" @if ($data->status == 5) disabled @endif><i
                                            class='bx bx-check'></i>Mark as Completed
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
    @php
        $lastDayOfMonth = Carbon::now()->endOfMonth();
        $currentDate = Carbon::now()
            ->startOfMonth()
            ->addDays($data->parent->invoice_day - 1);
        if ($data->parent->invoice_day < $lastDayOfMonth->day) {
            $currentDate->addMonth();
            $resultDate = $currentDate->toDateString();
        }
    @endphp

    @include('management.components.model_homepage__btn_Actions')
@endsection


@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ asset('assets/js/homepage.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>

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
                minDate: "today",
                maxDate: "{{ $resultDate }}"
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectElement = document.getElementById('countCancelSelect');
            const formElement = document.getElementById('cancelCountForm');

            // Listen for the change event on the select element
            selectElement.addEventListener('change', function() {
                // Submit the form when the select value changes
                formElement.submit();
            });
        });
    </script>
    <script>
        $('.select2').select2({
            dropdownParent: $('#editClass')
        });

        $('.course_details').on('click', function(e) {
            e.preventDefault();
            var num = $(this).data('id');
            var getCoursesUrl = ("{{ url('/management/get-course-schedule/') }}") + '/' + num;
            $.ajax({
                url: getCoursesUrl,
                type: 'get',
                success: function(data) {
                    $("#schedule-body").html('');
                    allCourseSchedule = data;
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
        $('.deleteStud').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Delete</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Delete!",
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
        $('.getDetaislData').on('click', function(e) {
            var token = $(this).data('token');
            var id = $(this).data('id');
            $.ajax({
                url: "{{ route('management.member_course.history.getdetails') }}",
                method: 'post',
                data: {
                    "_token": token,
                    "id": id,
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
    </script>
@endsection
