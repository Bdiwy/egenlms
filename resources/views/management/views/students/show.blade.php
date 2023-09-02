@extends('management.views.students.showtemplate')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@section('show_parent_content')
    <div class="card mb-4">
        <div class="card-body">
            <h5>Family Memebers</h5>
            <div class="mb-3">
                    <table class="table border-top">
                        <thead>
                            <tr>
                                <th rowspan="1" colspan="1">Student Name</th>
                                <th rowspan="1" colspan="1">Student Status</th>
                                <th class="text-nowrap" rowspan="1" colspan="1">Teacher Name</th>
                                <th class="text-nowrap" rowspan="1" colspan="1">Course Detials</th>
                                {{-- <th rowspan="1" colspan="1">Status</th> --}}
                                <th rowspan="1" colspan="1">Subscription</th>
                                <th rowspan="1" colspan="1">Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data->familyMembers as $student)
                                @forelse (getCourseDefailsOfStudent($student->id) as $course)
                                <tr>
                                    <td>
                                        <a href="{{ route('management.members.show', $student->id) }}" title="View Child Profile" target="_blank">
                                            {{ $student->name }}
                                        </a>
                                    </td>

                                    <td>

                                        @if($student->status == 'Active')
                                            <span class="badge bg-label-success">{{ $student->status }}</span>
                                        @elseif($student->status == 'Suspended')
                                            <span class="badge bg-label-dark">{{ $student->status }}</span>
                                        @elseif($student->status != null)
                                        <span class="badge bg-label-dark">{{ $student->status }}</span>
                                        @else
                                            <span class="badge bg-label-warning">Not Defined</span>
                                        @endif

                                    </td>

                                    <td >
                                        <a href="{{ route('management.teachers.show', $course->teacher_id) }}" title="View Teacher Profile" target="_blank">
                                            {{teacher_name($course->teacher_id)}}
                                        </a>
                                    </td>

                                    @php
                                    $student_courses = $student->courses()->where('teacher_id',$course->teacher_id)->get();
                                    @endphp
                                    <td>
                                    @foreach ($student_courses as $student_course)
                                        <a href="{{ route('management.CourseHistory',$student_course->id) }}" target="_blank" type="button" class="badge bg-label-primary d-block mb-1">{{ $student_course->course->name }}</a>
                                    @endforeach
                                    </td>

                                    <td>
                                        @foreach ($student_courses as $student_course)
                                            <div class="col-6">
                                                <span class="badge bg-label-primary d-block mb-1">{{ $student_course->total_hours }} H</span>
                                            </div>
            
                                        @endforeach
                                    </td>

                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button type="button"
                                                class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end" style="">
                                                @permission('edit-families-details')
                                                <li>
                                                    <a href="{{ route('management.members.show', $student->id) }}"
                                                        class="dropdown-item">
                                                        <i class="fa-regular fa-eye"></i> Show Details
                                                    </a>
                                                </li>
                                                @endpermission
                                                @permission('add-course')
                                                <li>
                                                    <a href="{{ route('management.members.member_courses.create', [$data->id, $student->id]) }}"
                                                        class="dropdown-item">
                                                        <i class="fa-solid fa-plus"></i> Add Courses

                                                    </a>
                                                </li>
                                                @endpermission
                                                @permission('request-schedule')
                                                <li>
                                                    <a href="{{ route('management.request-schedule', [$data->id, $student->id]) }}"
                                                        class="dropdown-item">
                                                        <i class="fa-solid fa-magnifying-glass"></i> Search Teacher
                                                    </a>
                                                </li>
                                                @endpermission
                                                @permission('edit-families-details')
                                                <li>
                                                    <a href="{{ route('management.members.edit', [$data->id, $student->id]) }}"
                                                        class="dropdown-item">
                                                        <i class="fa-regular fa-pen-to-square"></i> Edit {{ $student->name }}
                                                    </a>
                                                </li>
                                                @endpermission
                                                @permission('suspend')
                                                <li>
                                                    <a href="{{ route('management.members.suspend', [$data->id, $student->id]) }}"
                                                        class="dropdown-item">
                                                        <i class="fa-solid fa-circle-exclamation"></i> Suspend {{ $student->name }}
                                                    </a>
                                                </li>
                                                @endpermission
                                                @permission('delete-course')
                                                <li>

                                                    <form action="{{ route('management.members.member_courses.destroy', [$data->id,$student->id,$course->id]) }}"
                                                        style="" class="" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <a href="javascript:;" class="dropdown-item deleteStud">
                                                           <i class="fa-regular fa-trash-can"></i> Delete Course
                                                        </a>
                                                    </form>
                                                </li>
                                                @endpermission
                                                @permission('delete-students')
                                                <li>
                                                    <form action="{{ route('management.members.destroy', $student->id) }}"
                                                        style="" class="" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <a href="javascript:;" class="dropdown-item deleteStud">
                                                           <i class="fa-regular fa-trash-can"></i> Delete {{ $student->name }}
                                                        </a>
                                                    </form>
                                                </li>
                                                @endpermission
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td>
                                        <a href="{{ route('management.members.show', $student->id) }}" title="View Child Profile" target="_blank">
                                            {{ $student->name }}
                                        </a>
                                    </td>

                                    <td >
                                        @if($student->status == 'Active')
                                        <span class="badge bg-label-success">{{ $student->status }}</span>
                                    @elseif($student->status == 'Suspended')
                                        <span class="badge bg-label-dark">{{ $student->status }}</span>
                                    @elseif($student->status != null)
                                    <span class="badge bg-label-dark">{{ $student->status }}</span>
                                    @else
                                        <span class="badge bg-label-warning">Not Defined</span>
                                    @endif
                                    </td>
                                    <td >
                                        <span class="badge bg-label-danger">Not Added</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-danger">Not Added</span>
                                    </td>
                                    <td> <span class="badge bg-label-danger">Not Added</span></td>

                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button type="button"
                                                class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end" style="">
                                                @permission('edit-families-details')
                                                <li>
                                                    <a href="{{ route('management.members.show', $student->id) }}"
                                                        class="dropdown-item">
                                                        <i class="fa-regular fa-eye"></i> Show Details
                                                    </a>
                                                </li>
                                                @endpermission
                                                @permission('add-course')
                                                <li>
                                                    <a href="{{ route('management.members.member_courses.create', [$data->id, $student->id]) }}"
                                                        class="dropdown-item">
                                                        <i class="fa-solid fa-plus"></i> Add Courses

                                                    </a>
                                                </li>
                                                @endpermission
                                                @permission('request-schedule')
                                                <li>
                                                    <a href="{{ route('management.request-schedule', [$data->id, $student->id]) }}"
                                                        class="dropdown-item">
                                                        <i class="fa-solid fa-magnifying-glass"></i> Search Teacher
                                                    </a>
                                                </li>
                                                @endpermission
                                                @permission('edit-families-details')
                                                <li>
                                                    <a href="{{ route('management.members.edit', [$data->id, $student->id]) }}"
                                                        class="dropdown-item">
                                                        <i class="fa-regular fa-pen-to-square"></i> Edit {{ $student->name }}
                                                    </a>
                                                </li>
                                                @endpermission
                                                @permission('suspend')
                                                <li>
                                                    <a href="{{ route('management.members.suspend', [$data->id, $student->id]) }}"
                                                        class="dropdown-item">
                                                        <i class="fa-solid fa-circle-exclamation"></i> Suspend {{ $student->name }}
                                                    </a>
                                                </li>
                                                @endpermission
                                                @permission('delete-course')
                                                {{-- <li>

                                                    <form action="{{ route('management.members.member_courses.destroy', [$data->id,$student->id,$course->id]) }}"
                                                        style="" class="" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <a href="javascript:;" class="dropdown-item deleteStud">
                                                           <i class="fa-regular fa-trash-can"></i> Delete Course
                                                        </a>
                                                    </form>
                                                </li> --}}
                                                @endpermission
                                                @permission('delete-students')
                                                <li>
                                                    <form action="{{ route('management.members.destroy', $student->id) }}"
                                                        style="" class="" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <a href="javascript:;" class="dropdown-item deleteStud">
                                                           <i class="fa-regular fa-trash-can"></i> Delete {{ $student->name }}
                                                        </a>
                                                    </form>
                                                </li>
                                                @endpermission
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                            @endforeach


                        </tbody>
                    </table>

                {{-- </div> --}}
            </div>
        </div>
    </div>
    <!-- /Project table -->

    <!-- Activity Timeline -->
    <div class="card mb-4">
        <h5 class="card-header">Profile Activity</h5>
        <div class="card-body">
            <ul class="timeline">
                @php
                    $style_of_dots = ['primary','success','warning','info']
                @endphp

                @foreach ($timeline as $index => $timelines)
                <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point-wrapper"><span class="timeline-point timeline-point-{{$style_of_dots[array_rand($style_of_dots)]}}"></span></span>
                    <div class="timeline-event">
                        <div class="timeline-header mb-1">
                            <h6 class="mb-0">{{ucwords($timelines->description)}} </h6>
                            <small class="text-muted">{{Carbon\Carbon::parse($timelines->created_at)->isoFormat('Do MMMM YYYY, hh:mm A')}}</small>
                        </div>
                        <p class="mb-2">{{admin_name($timelines->causer_id)}} {{ucwords($timelines->description)}} {{ucwords($timelines->log_name)}} </p>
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
                {{$timeline->links()}}
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
<script>

    var check = true;
    $('.showPassword').on('click', function (e) {
        e.preventDefault();
        var password = $('.textOfPassword').data('password');
        var stars = '***********';

        if (check) {
            $('.textOfPassword').html(password);
            check = false;
        } else {
            $('.textOfPassword').html(stars);
            check = true;
        }
    });



    $('.deleteStud,.deletForm').on('click', function (e) {
        e.preventDefault();
        var form = $(this).parents('form');
        console.log('llllo');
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



    $('.deactivateStud').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Deactivate</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Deactivate!",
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
                    confirmButton: "btn btn-primary mr-2",
                    cancelButton: "btn btn-danger ml-3"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });


</script>
@endsection
