@section('styles')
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
                    <a href="{{route('management.groups.edit', $data->id)}}"
                       class="mt-3 me-3 btn btn-label-primary rounded-pill toggle">
                        <i class='bx bx-edit-alt me-2'></i> Edit
                    </a>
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

        <div class="card mt-4">
            <div class="d-flex justify-content-between">
                <h5 class="card-header">Group Students</h5>
                <div class="dropdown">
                    <a href="{{route('management.groups.students.edit', $data->id)}}"
                       class="mt-3 me-3 btn btn-label-primary rounded-pill toggle">
                        <i class='bx bx-edit-alt me-2'></i> Edit
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Parent</th>
                            <th>Hour Rate</th>
                            <th>Joined In</th>
                        </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                        @foreach ($data->students as $student_id => $student_data)
                            <tr>
                                @php $student = App\Models\FamilyMembers::with(['parent' => fn($query) => $query->select('id', 'first_name', 'last_name', 'currency')])->select('name', 'parent_id')->find($student_id); @endphp
                                <td>{{ ++$counter }}</td>
                                <td>
                                    <a class="fw-bolder" href="{{ route('management.members.show', $student_id) }}">
                                        {{ ucwords($student->name) }}
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('management.families.showy', $student->parent_id) }}"
                                       class="fw-bolder">
                                        {{ $student->parent->first_name . ' ' . $student->parent->last_name }}
                                    </a>
                                </td>
                                <td>
                                    <span>
                                        {{$student_data['hour_rate']}} {{$student->parent->currency}}
                                    </span>
                                </td>
                                <td>
                                    {{ date('d M o', strtotime($student_data['joined_in'])) }}
                                    <p>
                                        {{ date('g:i A', strtotime($student_data['joined_in'])) }}
                                    </p>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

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
