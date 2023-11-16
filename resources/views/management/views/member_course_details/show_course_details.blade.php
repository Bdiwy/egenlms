@section('styles')
@endsection
@extends('management.layouts.app')

@section('content')

    <!-- Hoverable Table rows -->
    <div class="col-12">
        <div class="card">
            <div class="d-flex justify-content-between">
                <h5 class="card-header">Course Details</h5>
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
                                    <a href="#" class="dropdown-item"><i class='bx bx-plus'></i>
                                        Add Free Classes</a>
                                </li>
                            @endpermission
                            @permission('edit-course')
                                @if ($data->status == '0')
                                    <li>
                                        <a href="{{ route('management.members.member_courses.activeunpaid', $data->id) }}"
                                            class="dropdown-item"><i class='bx bx-check'></i>
                                            Mark as Active & Unpaid</a>
                                    </li>
                                @endif

                                @if ($data->status == '2')
                                    <li>
                                        <a href="{{ route('management.members.member_courses.active', $data->id) }}"
                                            class="dropdown-item"><i class='bx bx-check'></i>
                                            Mark as Active & Paid</a>
                                    </li>
                                @endif



                                @if ($data->status == '1')
                                    <li>
                                        <a href="{{ route('management.members.member_courses.completed', $data->id) }}"
                                            class="dropdown-item"><i class='bx bx-check'></i>
                                            Mark as Completed</a>
                                    </li>
                                @endif

                                <li>
                                    <a href="{{ route('management.members.member_courses.edit', [$data->parent_id, $data->family_member_id, $data->id]) }}"
                                        class="dropdown-item"><i class="bx bx-edit-alt me-1"></i>
                                        Edit</a>
                                </li>
                            @endpermission
                        @else
                            <li>
                                <a href="{{ route('management.members.member_courses.activateCourse', [$data->parent_id, $data->family_member_id, $data->id]) }}"
                                    class="dropdown-item"><i class="bx bx-check me-1"></i>
                                    Activate course</a>
                            </li>
                        @endif
                        @permission('delete-course')
                            <li>
                                <form
                                    action="{{ route('management.members.member_courses.destroy', [$data->parent_id, $data->family_member_id, $data->id]) }}"
                                    style="display: block" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <a href="#" class="DeleteStud dropdown-item">
                                        <i class="me-2 fa-regular fa-trash-can"></i>
                                        Delete
                                    </a>
                                </form>
                                {{-- <a href="{{   }}" class="dropdown-item DeleteStud"><i class="bx bx-x"></i>
                        Delete</a> --}}
                            </li>
                        @endpermission


                    </div>

                </div>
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
                                <td>{{ $data->total_hours }}</td>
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
            <h5 class="card-header">Course History</h5>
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
                                <th>Files</th>

                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($data->member_course_details as $key=>$item)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>{{day_name($item->day)}}, {{ date('d M o ', strtotime($item->student_date)) }}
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
                                        @if (!is_null($item->files))
                                            @if ($newfiles = explode(',', $item->files))
                                                @php $lastitem = end($newfiles); @endphp
                                                @foreach ($newfiles as $key => $file)
                                                    <a class="badge mb-1 bg-primary text-white"
                                                        href="{{ asset('storage/homework/' . $file) }}"
                                                        target="_blank">File
                                                        ({{ ++$key }})
                                                    </a>
                                                    @if ($lastitem != $file)
                                                        <span class="">,</span>
                                                    @endif
                                                @endforeach
                                            @else
                                                <a class="" href="{{ asset('storage/homework/' . $file) }}"
                                                    target="_blank">File
                                                    (1)</a>
                                            @endif
                                        @else
                                            --
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('management.ClassHistory', $item->id) }}" data-status="{{ $item->id }}">
                                            {!! getStatusBadge($item->status) !!}<br>
                                            {!! !is_null($item->re_status)
                                            ?getStatusBadge($item->re_status).'<a href="'.route('management.ClassHistory', $item->reschedual_from).'">(from)</a>'
                                            :'' !!}
                                            <p><small> Show Details </small></p>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!--/ Hoverable Table rows -->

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
@endsection


@section('scripts')
    <script>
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
    </script>
@endsection
