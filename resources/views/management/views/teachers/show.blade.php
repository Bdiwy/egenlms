@php
use Carbon\Carbon;

$headers = [
$resource['header'] => $resource['route'].'.index',
$resource['action'] => '#',
];
@endphp


@extends('management.layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('content')

<div class="col-12 mb-4">
    @include('management.components.header')
</div>



<div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">

@include('management.views.teachers.teacher_header')

</div>

<div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">

    @include('management.views.teachers.teacher_nav')


<div class="card mb-4">
    <div class="card-body">
        <h5 class="mb-4">List of students</h5>
        <div class="table-responsive text-nowrap">
            <table class="table card-table">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Status</th>
                        <th>Course Name</th>
                        <th>COURSES STATUS</th>
                        <th>Subscription</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($list_of_teacher_students as $student)
                        <tr>
                            <td><a href="{{route('management.members.show', $student->id)}}" title="View Student Profile" target="_blank">{{ $student->name }} {{ $student->parent->first_name }} </a></td>
                            <td>
                                {{-- <span class="badge bg-success">Active</span> --}}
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
                            @php
                                $student_courses = $student->courses()->where('teacher_id',$data->id)->get();
                            @endphp
                            <td>
                            @foreach ($student_courses as $student_course)
                                <a href="{{ route('management.CourseHistory',$student_course->id) }}" target="_blank" type="button" class="badge bg-label-primary d-block mb-1">{{ $student_course->course->name }}</a>
                                {{-- <a href="#" type="button" class="badge bg-primary d-block ">Course 2</a> --}}
                            @endforeach
                            </td>
                            <td>
                            @foreach ($student_courses as $student_course)
                                <div class="col-9">
                                    @if($student_course->status==0)
                                        <span class="badge bg-label-danger d-block mb-1">Inactive</span>
                                    @elseif($student_course->status==1)
                                        <span class="badge bg-label-success d-block mb-1">Active</span>
                                    @endif

                                </div>

                            @endforeach
                            </td>
                            <td>
                            @foreach ($student_courses as $student_course)
                                <div class="col-4">
                                    <span class="badge bg-label-primary d-block mb-1">{{ $student_course->total_hours }} H</span>
                                    {{-- <span class="badge bg-primary d-block">10H</span> --}}
                                </div>

                            @endforeach
                            </td>

                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="card mb-4">
    <h5 class="card-header">Profile Activity</h5>
    <div class="card-body">
        <ul class="timeline">
            @php
                $style_of_dots = ['primary','success','warning','info'];

            @endphp

            @foreach ($timeline as $index => $timelines)
            <li class="timeline-item timeline-item-transparent">
                <span class="timeline-point-wrapper"><span class="timeline-point timeline-point-{{$style_of_dots[array_rand($style_of_dots)]}}"></span></span>
                <div class="timeline-event">
                    <div class="timeline-header mb-1">
                        <h6 class="mb-0">{{ucwords($timelines->description)}} </h6>
                        <small class="text-muted">{{Carbon::parse($timelines->created_at)->isoFormat('Do MMMM YYYY, hh:mm A')}}</small>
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

</div>

@endsection

@section('scripts')

<script src="{{ asset('storage/assets/js/pages-profile.js') }}"></script>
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


</script>

@endsection
