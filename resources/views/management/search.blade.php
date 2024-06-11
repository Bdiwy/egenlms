@php
    $headers = [
        $resource['header'] => '#',
    ];
    $counter = 1;
@endphp
@extends('management.layouts.app')
@permission('dashboard')
    @section('styles')

        <style>
            .report-list-item span {
                font-size: 14px
            }

            .report-list-item h5 {
                font-size: 14px;
                font-weight: bold;
            }

            .click-to-go {
                color: var(--bs-card-color);
            }
        </style>

    @endsection
    @section('title', 'Dashboard')

@section('content')

    @php
        $sections = ['Parents', 'Students', 'Teachers', 'Groups', 'Courses', 'Invoices'];
    @endphp
    @if (count($parents) > 0 ||
            count($students) > 0 ||
            count($teachers) > 0 ||
            count($groups) > 0 ||
            count($courses) > 0 ||
            count($invoices) > 0)
        <div class="col-12">
            <h1>Search Results:</h1>
            @foreach ($sections as $section)
                @php
                    $counter = 1;
                @endphp
                @if ($section == 'Parents')
                    @php
                        $data = $parents;
                    @endphp
                @elseif ($section == 'Students')
                    @php
                        $data = $students;
                    @endphp
                @elseif ($section == 'Teachers')
                    @php
                        $data = $teachers;
                    @endphp
                @elseif ($section == 'Groups')
                    @php
                        $data = $groups;
                    @endphp
                @elseif ($section == 'Courses')
                    @php
                        $data = $courses;
                    @endphp
                @else
                    @php
                        $data = $invoices;
                    @endphp
                @endif
                @if (count($data) > 0)
                    <div class="card card-action mb-4">
                        <div class="card-alert"></div>
                        <div class="card-header card-collapsible" style="cursor: pointer;">
                            <div class="card-action-title">{{ $section }} ({{ count($data) }})</div>
                            <div class="card-action-element">
                                <ul class="list-inline mb-0">
                                    <li class="list-inline-item">
                                        <a href="javascript:void(0);" class="card-expand"><i
                                                class="tf-icons bx bx-fullscreen"></i></a>
                                    </li>
                                    <li class="list-inline-item">
                                        <a href="javascript:void(0);" class="card-close"><i
                                                class="tf-icons bx bx-x"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="collapse card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th scope="col" width="1%"> #</th>

                                            {!! in_array($section, ['Groups', 'Courses', 'Invoices']) ? '<th >Serial</th>' : null !!}
                                            {!! !in_array($section, ['Courses', 'Invoices']) ? '<th >Name</th>' : null !!}
                                            {{-- Parents & Teachers --}}
                                            {!! in_array($section, ['Parents', 'Teachers']) ? '<th >Username</th>' : null !!}
                                            {!! in_array($section, ['Parents', 'Teachers']) ? '<th >Email</th>' : null !!}
                                            {!! in_array($section, ['Parents', 'Teachers']) ? '<th >Phone</th>' : null !!}
                                            {!! $section == 'Parents' ? '<th >Alt Phone</th>' : null !!}
                                            {!! $section == 'Parents' ? '<th >Group ID</th>' : null !!}
                                            {!! in_array($section, ['Parents', 'Teachers']) ? '<th >Timezone</th>' : null !!}
                                            {!! in_array($section, ['Parents', 'Teachers']) ? '<th >Currency</th>' : null !!}

                                            {{-- Students --}}
                                            {!! $section == 'Students' ? '<th >Parent Name</th>' : null !!}
                                            {!! $section == 'Students' ? '<th >Timezone</th>' : null !!}
                                            {!! $section == 'Students' ? '<th >Age</th>' : null !!}
                                            {!! $section == 'Students' ? '<th >Gender</th>' : null !!}

                                            {{-- Courses --}}
                                            {!! $section == 'Courses' ? '<th >Student Name</th>' : null !!}
                                            {!! $section == 'Courses' ? '<th >Teacher Name</th>' : null !!}
                                            {!! $section == 'Courses' ? '<th >Start Date</th>' : null !!}
                                            {!! $section == 'Courses' ? '<th >Hour Rate</th>' : null !!}
                                            {!! $section == 'Courses' ? '<th >Course Name/SER</th>' : null !!}

                                            {{-- Invoices --}}
                                            {!! $section == 'Invoices' ? '<th >Due Date</th>' : null !!}
                                            {!! $section == 'Invoices' ? '<th >Parent</th>' : null !!}
                                            {!! $section == 'Invoices' ? '<th >Total Price</th>' : null !!}
                                            {!! $section == 'Invoices' ? '<th >Courses</th>' : null !!}

                                            {{-- Groups --}}
                                            {!! $section == 'Groups' ? '<th >Teacher Name</th>' : null !!}
                                            {!! $section == 'Groups' ? '<th >Teacher Rate</th>' : null !!}
                                            {!! $section == 'Groups' ? '<th >Schedule</th>' : null !!}

                                            {!! in_array($section, ['Students', 'Courses', 'Invoices', 'Groups']) ? '<th >Status</th>' : null !!}
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">
                                        @foreach ($data as $item)
                                            <tr id="{{ $item->id }}">
                                                <td>{{ $counter++ }}</td>
                                                @if (in_array($section, ['Groups', 'Courses', 'Invoices']))
                                                    <td>{{ $item->serial }} </td>
                                                @endif
                                                @if (in_array($section, ['Parents', 'Teachers']))
                                                    <td>
                                                        @php
                                                            $route = $section == 'Parents' ? 'families' : 'teachers';
                                                        @endphp
                                                        <a href="{{ route('management.' . $route . '.show', $item->id) }}">
                                                            <div class="d-flex">
                                                                <div class="avatar me-2">
                                                                    <img alt="avatar" src="{{ $item->image }}"
                                                                        class="rounded-circle" />
                                                                </div>
                                                                <div class="media-body align-self-center">
                                                                    <h6 class="mb-0">
                                                                        {{ $item->first_name . ' ' . $item->last_name }}
                                                                    </h6>
                                                                    @permission('parent-email')
                                                                        <span>{{ $item->email }}</span>
                                                                    @endpermission
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        {{ $item->user_name }}
                                                    </td>
                                                    <td>
                                                        {{ $item->email }}
                                                    </td>
                                                    <td>
                                                        {{ $item->phone }}
                                                    </td>
                                                    @if ($section == 'Parents')
                                                        <td>
                                                            {{ $item->alt_phone }}
                                                        </td>
                                                        <td>
                                                            {{ $item->group_id }}
                                                        </td>
                                                    @endif
                                                    <td>
                                                        {{ $item->timezone }}
                                                    </td>
                                                    <td>
                                                        {{ $item->currency }}
                                                    </td>
                                                @endif

                                                @if ($section == 'Students')
                                                    <td>
                                                        <a class="fw-bolder"
                                                            href="{{ route('management.members.show', [$item->id]) }}">
                                                            {{ ucwords($item->name) }}
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('management.families.showy', $item->parent->id) }}"
                                                            class="fw-bolder">
                                                            {{ $item->parent->first_name . ' ' . $item->parent->last_name }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $item->parent->timezone }}</td>
                                                    <td>
                                                        {{ $item->age }}
                                                    </td>
                                                    <td>
                                                        {{ $item->gender }}
                                                    </td>
                                                    <td>
                                                        @if ($item->status == 'Active')
                                                            <span class="badge bg-label-success">{{ $item->status }}</span>
                                                        @elseif($item->status == 'Suspended')
                                                            <span class="badge bg-label-dark">{{ $item->status }}</span>
                                                        @elseif($item->status != null)
                                                            <span class="badge bg-label-dark">{{ $item->status }}</span>
                                                        @else
                                                            <span class="badge bg-label-warning">Not Defined</span>
                                                        @endif
                                                    </td>
                                                @endif

                                                @if ($section == 'Courses')
                                                    <td>
                                                        @if ($item->family_member)
                                                            <a
                                                                href="{{ route('management.members.show', $item->family_member->id) }}">
                                                                {{ $item->family_member->name }}
                                                            </a>
                                                        @else
                                                            <span>Deleted Student</span>
                                                        @endif

                                                    </td>
                                                    <td>
                                                        <a
                                                            href="{{ route('management.teachers.showy', $item->teacher_id) }}">{{ $item->teacher->first_name }}
                                                            {{ $item->teacher->last_name }}</a>
                                                    </td>
                                                    <td>
                                                        {{ $item->start_date }}
                                                    </td>
                                                    <td>
                                                        {{ $item->teacher->hour_rate }}
                                                    </td>
                                                    <td>
                                                        <a type="button" class="course_details" data-bs-toggle="modal"
                                                            data-id="{{ $item->id }}" data-bs-target="#modalTop">
                                                            {{ course_name($item->course_id) }}</a>
                                                        <p><small>({{ $item->serial }}) </small></p>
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
                                                            <span class="badge bg-label-danger">Indebt</span>
                                                        @elseif($item->status == '5')
                                                            <span class="badge bg-label-success">Completed</span>
                                                        @endif
                                                        @if ($item->has_invoice == '-1')
                                                            <span class="badge bg-label-success">Free</span>
                                                        @endif
                                                    </td>
                                                @endif
                                                @if ($section == 'Invoices')
                                                    <td>
                                                        {{ $item->due_date }}
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('management.families.showy', $item->parent_id) }}"
                                                            title="View Parent Profile">{{ $item->parent ? $item->parent->first_name . ' ' . $item->parent->last_name : ' -- ' }}</a>
                                                    </td>
                                                    <td>
                                                        {{ $item->price }} {{ $item->currency }}
                                                    </td>
                                                    <td>
                                                        @if (!is_null($item->member_course_id) and is_null($item->group_id))
                                                            @php
                                                                $courses = App\Models\MemberCourse::select(
                                                                    'id',
                                                                    'serial',
                                                                )
                                                                    ->whereIn('id', $item->member_course_id)
                                                                    ->get();
                                                            @endphp

                                                            @if (!$courses->isEmpty())
                                                                @foreach ($courses as $course)
                                                                    <a class="badge bg-label-info d-block mb-2"
                                                                        href="{{ route('management.CourseHistory', $course->id) }}">{{ $course->serial }}</a>
                                                                @endforeach
                                                            @else
                                                                <span class="badge bg-label-info d-block mb-2">None</span>
                                                            @endif
                                                        @elseif(is_null($item->member_course_id) and !is_null($item->group_id))
                                                            <a
                                                                href="{{ route('management.groups.show', $item->group_id) }}">
                                                                @php
                                                                    $group = App\Models\Group::select('name')->find(
                                                                        $item->group_id,
                                                                    );
                                                                    if (!is_null($group)) {
                                                                        echo $group->name;
                                                                    } else {
                                                                        echo 'No Group Name';
                                                                    }
                                                                @endphp
                                                            </a>
                                                        @elseif(is_null($item->member_course_id) and is_null($item->group_id))
                                                        @endif
                                                        @php
                                                            $counter = 0;
                                                            $totalPrice =
                                                                $item->price *
                                                                    (1 - $item->discount) *
                                                                    (1 + $item->fees) +
                                                                $item->additional;
                                                            foreach ($item->manual_invoices as $invoice) {
                                                                $counter += 1;
                                                                $totalPrice +=
                                                                    $invoice->price *
                                                                        (1 - $invoice->discount) *
                                                                        (1 + $invoice->fees) +
                                                                    $invoice->additional;
                                                            }
                                                        @endphp
                                                        @if ($counter > 0)
                                                            @if (!is_null($item->member_course_id) and !is_null($item->group_id))
                                                                +
                                                                @endif {{ $counter }} @if ($counter > 1)
                                                                    items
                                                                @else
                                                                    item
                                                                @endif
                                                            @endif
                                                    </td>
                                                @endif
                                                @if ($section == 'Groups')
                                                    <td>
                                                        {{ $item->name }}
                                                    </td>
                                                    <td>
                                                        <a
                                                            href="{{ route('management.teachers.showy', $item->teacher->id) }}">
                                                            {{ $item->teacher->first_name . ' ' . $item->teacher->last_name }}
                                                        </a>
                                                    </td>
                                                    <td>
                                                        {{ $item->t_hour_rate }} {{ $item->teacher->currency }}
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-label-primary show-timetable"
                                                            data-bs-toggle="modal" data-bs-target="#exampleModal"
                                                            data-schedule="10"><i
                                                                class="fa-regular fa-eye me-1"></i>Timetable
                                                        </button>
                                                    </td>
                                                @endif
                                                @if (in_array($section, ['Groups', 'Invoices']))
                                                    <td>
                                                        @if ($section == 'Groups')
                                                            @if ($item->status == 0)
                                                                <span class="badge bg-label-success"> Active
                                                                </span>
                                                            @else
                                                                <span class="badge bg-label-secondary">Completed</span>
                                                            @endif
                                                        @else
                                                            @if ($item->status == 0)
                                                                <span class="badge bg-label-danger">Not Paid</span>
                                                            @else
                                                                '<span class="badge bg-label-success">Paid</span>'
                                                            @endif
                                                        @endif
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                @endif
            @endforeach
        @else
            <div class="d-flex justify-content-center mt-5">
                <span class="badge bg-label-warning w-20">
                    No Results
                </span>
            </div>
    @endif
    </div>

    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Details</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table id="myTable" class="table" border="1">
                        <thead id="hedders">

                        </thead>
                        <tbody id="timetable-body">
                            <!-- Table body will be populated dynamically using jQuery -->
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
@endsection
@section('scripts')
    <script src="{{ asset('storage/assets/js/cards-actions.js') }}"></script>
    <script>
        $('.show-timetable').on('click', function() {
            var id = $(this).data('schedule')
            $.ajax({
                url: "{{ route('management.getGroupsTimetable') }}",
                type: 'get',
                data: {
                    "id": id,
                    "type": "1"
                },
                beforeSend: function() {
                    $('#get_teacher_in_categories').html(
                        `<tr><td colspan='3'><div class='text-center'><span class="spinner-border text-white me-2 align-self-center loader-sm"></span></div></td></tr>`
                    );
                },
                success: function(data) {
                    allCourseSchedule = data;
                    $("#hedders").html(`
                                    <tr>
                                    <th>Value</th>
                                    <th>Time</th>
                                    <th>Duration</th>
                                    </tr>
                                `);
                    $("#timetable-body").html('');

                    if (allCourseSchedule.length) {
                        allCourseSchedule.forEach((schedule) => {
                            let element = `<tr>
                            <td> ${schedule.value}</td>
                            <td> ${schedule.time}</td>
                            <td> <span class='badge bg-label-primary'>${schedule.duration} mins</span> </td>
                            </tr>`


                            $("#timetable-body").append(element);
                        });
                    } else {
                        $("#timetable-body").append(
                            '<tr> <td colspan="10"  style="font-weight: bold;font-size: x-large;color: red;"> No Schedule Found </td>  </tr>'
                        );
                    }
                }

            });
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
                            '<tr> <td colspan="10"  style="font-weight: bold;font-size: x-large;color: red;"> No Schedule Found </td>  </tr>'
                        );
                    }
                }
            });
        });
    </script>
@endsection
@endpermission
