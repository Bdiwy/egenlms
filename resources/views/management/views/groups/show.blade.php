@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}"/>
@endsection
@php
    $teacherName = teacher_name($data->teacher_id);
    $counter = 0;
@endphp
@extends('management.layouts.app')
@section('content')
    <div class="col-12">
        <div class="card">
            <div class="d-flex justify-content-between">
                <h5 class="card-header">Group Details</h5>
                <div class="dropdown">
                    @permission("edit-group")
                    <a href="{{route('management.groups.edit', $data->id)}}"
                       class="mt-3 me-3 btn btn-label-primary rounded-pill toggle">
                        <i class='bx bx-edit-alt me-2'></i> Edit
                    </a>
                    @endpermission
                </div>

            </div>
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover table-bordered">
                        <tbody class="table-border-bottom-0">
                        <tr>
                            <th>Serial Number</th>
                            <td>{{ $data->serial }}</td>

                            <th>Start Date</th>
                            <td>{{ $data->start_date }}</td>
                        </tr>
                        <tr>
                            <th>Group Name</th>
                            <td>{{ $data->name }}</td>

                            <th>Total Hours</th>
                            <td>{{ $data->total_hours }}</td>
                        </tr>
                        <tr>
                            <th>Teacher Name</th>
                            <td>{{ $teacherName }}</td>

                            <th>Course Name</th>
                            <td>{{ course_name($data->course_id)}}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($data->status == '0')
                                    <span class="badge bg-label-danger">Inactive</span>
                                @else
                                    <span class="badge bg-label-success">Compelete</span>
                                @endif
                            </td>

                            <th>Teacher Name</th>
                            <td>{{ $teacherName }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <form action="{{ route('management.groups.update', $data->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="col-12 mb-4">
                <div class="card mt-4">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-header">Group Students</h5>
                        <div class="dropdown">
                            @permission("add-or-remove-students-group")
                            <a href="javascript:"
                               class="btn btn-label-success mt-3 me-3" data-bs-toggle="modal"
                               data-bs-target="#addStudent">
                                <i class="fa-solid fa-plus me-2"></i> Add Student
                            </a>
                            @endpermission
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="studentsTable">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student</th>
                                    <th>Parent</th>
                                    <th>Hour Rate</th>
                                    <th>Joined In</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                @foreach ($data->students as $student_id => $student_data)
                                    @php $student = App\Models\FamilyMembers::with(['parent' => fn($query) => $query->select('id', 'first_name', 'last_name', 'currency')])->select('name', 'parent_id')->find($student_id); @endphp
                                    @if(!is_null($student))
                                        <tr id="student-{{$student_id}}">
                                            <td>{{ ++$counter }}</td>
                                            <td>
                                                <a class="fw-bolder"
                                                   href="{{ route('management.members.show', $student_id) }}">
                                                    {{ ucwords(student_name($student_id)) }}
                                                </a>
                                            </td>
                                            <td>
                                                <a href="{{ route('management.families.showy', $student->parent_id) }}"
                                                   class="fw-bolder">
                                                    {{ $student->parent->first_name . ' ' . $student->parent->last_name }}
                                                </a>
                                            </td>
                                            <td>
                                                <div class="col-md-4 d-flex align-items-center">
                                                    <span>{{$student_data['hour_rate']}}</span> <span
                                                        class="ms-1">{{$student->parent->currency}}</span>
                                                </div>
                                            </td>
                                            <td>
                                                {{ date('d M o', strtotime($student_data['joined_in'])) }}
                                                <p>
                                                    {{ date('g:i A', strtotime($student_data['joined_in'])) }}
                                                </p>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button"
                                                            class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        @permission("add-or-remove-students-group")
                                                        <li>
                                                            <a href="javascript:"
                                                               class="dropdown-item edit_hr_btn"
                                                               data-bs-target="#editHourRate"
                                                               data-bs-toggle="modal" data-token="{{csrf_token()}}"
                                                               data-student-name="{{$student->name}}"
                                                               data-student-id="{{$student_id}}"
                                                               data-hour-rate="{{$student_data['hour_rate']}}"
                                                            >
                                                                <i class='bx bx-edit-alt me-1'></i> Edit Hour Rate
                                                            </a>
                                                        </li>
                                                        @endpermission
                                                        @permission("edit-student-and-teacher-hour-rate")
                                                        <li>
                                                            <a href="javascript:" id="{{$student_id}}"
                                                               class="dropdown-item deleteStud d-flex align-items-center">
                                                                <i class="bx bx-trash me-2"></i> Delete
                                                            </a>
                                                        </li>
                                                        @endpermission
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <div class="modal fade" id="addStudent" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-simple modal-edit-user">
                <div class="modal-content p-3 p-md-5">
                    <div class="modal-body">
                        <h4 class="mb-4">Add Student To Group</h4>
                        <form action="{{route('management.groups.students.add', $data->id)}}" method="POST">
                            @csrf
                            <select class="select2 form-control mt-3" name="student_id" id="addStudentsSelect">
                                @foreach(App\Models\FamilyMembers::whereNotIn('id', array_keys($data->students))->get() as $student)
                                    <option value="{{$student->id}}">{{$student->name}}</option>
                                @endforeach
                            </select>
                            <div class="d-flex align-items-center justify-content-center mt-3">
                                <button class="btn btn-label-success" id="resolveBtn">
                                    Add
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="editHourRate" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-simple modal-edit-user">
                <div class="modal-content p-3 p-md-5">
                    <div class="modal-body">
                        <h5 class="mb-4">Student <b id="student_name"></b> Hour Rate</h5>
                        <input type="number" class="form-control mt-3" name="hour_rate" id="hour_rate">
                        <input type="hidden" id="student_id">
                        <input type="hidden" id="token">
                        <div class="d-flex align-items-center justify-content-center mt-3">
                            <button class="btn btn-label-primary" id="submitBtn">
                                Submit
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <h5 class="card-header">Group History</h5>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Course Date & Time <small class="badge bg-primary">Teacher</small></th>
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
                        @foreach ($data->teacherSessions as $key => $item)
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>
                                    {{day_name($item->day)}}, {{ date('d M o', strtotime($item->teacher_date)) }}
                                    <p>
                                        {{ date('g:i A', strtotime($item->student_time)) }}
                                    </p>
                                </td>
                                <td>
                                    <a href="{{ route('management.teachers.showy', $item->teacher_id) }}">
                                        {{ teacher_name($data->teacher_id) }}
                                    </a>
                                </td>
                                <td>{{ $item->duration }} min</td>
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
                                                >File
                                                    ({{ ++$key }})
                                                </a>
                                                @if ($lastitem != $file)
                                                    <span class="">,</span>
                                                @endif
                                            @endforeach
                                        @else
                                            <a class="" href="{{ asset('storage/homework/' . $file) }}"
                                            >File
                                                (1)</a>
                                        @endif
                                    @else
                                        --
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('management.ClassHistory', $item->id) }}"
                                       data-status="{{ $item->id }}">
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
@endsection
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>

    <script>
        $('.select2').select2({
            dropdownParent: $('#addStudent')
        });
        $('.deleteStud').on('click', function (e) {
            e.preventDefault()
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
                    const studentId = $(this).attr('id');
                    $.ajax({
                        url: link + "/management/group-details/" + {{$data->id}} + "/delete-student/" + studentId,
                        success: function (data) {
                            if (data.status == '1') {
                                let option = document.createElement('option');
                                option.text = data.name;
                                option.value = data.id;
                                document.getElementById('addStudentsSelect').appendChild(option);
                                const removedRow = $('#student-' + studentId);
                                const removedIndex = removedRow.index(); // Get index of removed row
                                removedRow.remove();
                                $('#studentsTable tbody tr').each(function () {
                                    let studentIndex = $(this).index();
                                    if (studentIndex >= removedIndex) {
                                        $(this).find('td:first').text(studentIndex + 1);
                                    }
                                });
                                Swal.fire(
                                    'Deleted Successfully',
                                    data.msg,
                                    'success'
                                );
                            } else {
                                Swal.fire(
                                    'Error',
                                    data.msg,
                                    'error'
                                )
                            }
                        }
                    })
                }
            });
        });

        $('.edit_hr_btn').on('click', function () {
            $('#student_name').html($(this).data('student-name'));
            $('#hour_rate').val($(this).data('hour-rate'));
            $('#student_id').val($(this).data('student-id'));
            $('#token').val($(this).data('token'));
        });

        $('#submitBtn').on('click', function () {
            let studentId = document.getElementById('student_id').value;
            let hour_rate = document.getElementById('hour_rate').value;
            let token = document.getElementById('token').value;
            $.ajax({
                url: link + "/management/group-details/" + {{$data->id}} + "/" + studentId + "/edit",
                method: "POST",
                data: {
                    "hour_rate": hour_rate,
                    "_token": token
                },
                success: function (data) {
                    if (data.status == '1') {
                        let row = $('#student-' + studentId);
                        let tdAtIndex = row.find('td:eq(3)');
                        let originalString = tdAtIndex.text();
                        let parts = originalString.split(" ").filter(Boolean);
                        let currency = parts[3];
                        let newString = hour_rate + " " + currency;
                        tdAtIndex.text(newString);
                        Swal.fire(
                            'Updated Successfully',
                            data.msg,
                            'success'
                        );
                    } else {
                        Swal.fire(
                            'Error',
                            data.msg,
                            'error'
                        )
                    }
                }
            })
        })
    </script>
@endsection
