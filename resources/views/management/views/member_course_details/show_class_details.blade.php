@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@extends('management.layouts.app')

@section('content')

<div class="card mb-4">
    <div class="d-flex" style="justify-content: space-between">

        <h5 class="card-header">Class History</h5>
        <div class="card-header dropdown">
            <button type="button" class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bx bx-dots-vertical-rounded"></i>
            </button>
            <div class="dropdown-menu">
                <a class="dropdown-item reverseClass" data-csrf_token="{{ csrf_token() }}" data-session_id="{{$data->id}}" href="#">
                    <i class='bx bx-revision'></i>
                    Reverse Action
                </a>
                <a class="dropdown-item add-queue" data-bs-toggle="modal" data-bs-target="#addQueueAction" data-session_id="{{$data->id}}" href="javascript:void(0);">
                    <i class='bx bx-plus'></i>
                    Add Queue
                </a>
                <a class="dropdown-item markAsAttended" data-bs-toggle="modal" data-bs-target="#markAsAttended" data-session_id="{{$data->id}}" href="javascript:void(0);"><i class='bx bx-check'></i>
                    Attend Class</a>
                <a class="dropdown-item cancelMarkClass" data-class_date="{{$data->student_date}}" data-class_time="{{$data->student_time}}" data-bs-toggle="modal" data-bs-target="#cancelClass" data-session_id="{{$data->id}}" href="javascript:void(0);"><i class='bx bx-x'></i>
                    Cancel Class</a>
                <a class="dropdown-item markAsAbsent" data-bs-toggle="modal" data-bs-target="#markAsabsent" data-session_id="{{$data->id}}" href="javascript:void(0);"><i class='bx bxs-user-x'></i>
                    Absent Class</a>
                    {{--
                        make it in future as feature
                        <a class="dropdown-item" data-session_id="{{$item->id}}" href="javascript:void(0);"><i
                            class="bx bx-edit-alt me-1"></i>
                            Edit Class</a>
                    --}}
                <a class="dropdown-item" target="_blank" data-session_id="{{$data->id}}" href="{{meating_link($data->teacher_id)}}"><i class='bx bx-door-open'></i>
                    Enter Class</a>
                <a class="dropdown-item sendTeacherLogin" data-csrf_token="{{ csrf_token() }}" data-user_id="{{$data->teacher_id}}" data-session_id="{{$data->id}}" href="javascript:void(0);"><i class='bx bxs-send'></i>
                    Send Teacher Login</a>
                <a class="dropdown-item sendParentLogin" data-csrf_token="{{ csrf_token() }}" data-user_id="{{$data->parent_id}}" data-session_id="{{$data->id}}" href="javascript:void(0);"><i class='bx bxs-send'></i>
                    Send Student Login</a>
            </div>
        </div>

    </div>

    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <tr>
                        <td>Student Name:</td>
                        <td> <a href="#">{{student_name($data->student_id)}}</a></td>
                        <td>Class Duration: ({{$data->duration}})m</td>
                    </tr>
                    <tr>
                        <td>Teacher Name:</td>
                        <td> <a href="#">{{teacher_name($data->teacher_id)}}</a></td>
                        <td>Class Sumary: {{$data->summary}}</td>
                    </tr>
                    <tr>
                        <td>Course Name:</td>
                        <td>{{course_name($data->active_course_id)}}</td>
                        <td>Homework: {{$data->homework}}</td>
                    </tr>
                    <tr>
                        <td>Status:</td>
                        <td><span data-status="{{$data->id}}">
                                {!! getStatusBadge($data->status) !!}</span></td>

                        <td>Note: {{$data->note}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title m-0">Shipping activity</h5>
    </div>
    <div class="card-body">
        <ul class="timeline pb-0 mb-0">
            <li class="timeline-item timeline-item-transparent border-primary">
                <span class="timeline-point-wrapper"><span class="timeline-point timeline-point-primary"></span></span>
                <div class="timeline-event">
                    <div class="timeline-header">
                        <h6 class="mb-0">Order was placed (Order ID: #32543)</h6>
                        <span class="text-muted">Tuesday 11:29 AM</span>
                    </div>
                    <p class="mt-2">Your order has been placed successfully</p>
                </div>
            </li>
            <li class="timeline-item timeline-item-transparent border-transparent pb-0">
                <span class="timeline-point-wrapper"><span
                        class="timeline-point timeline-point-secondary"></span></span>
                <div class="timeline-event pb-0">
                    <div class="timeline-header">
                        <h6 class="mb-0">Delivery</h6>
                    </div>
                    <p class="mt-2 mb-0">Package will be delivered by tomorrow</p>
                </div>
            </li>
        </ul>
    </div>
</div>
@include('management.components.model_homepage__btn_Actions')
@endsection



@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js')}}"></script>
<script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
<script src="{{ asset('assets/js/moment.js') }}"></script>
<script src="{{ asset('assets/js/homepage.js') }}"></script>
{{-- <script src="{{ asset('storage/assets/js/forms-pickers.js') }}"></script> --}}


{{-- <script src="{{ asset('storage/assets/vendor/libs/moment/moment.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.js') }}"></script> --}}


<script>
$(function() {

    $('.basicFlatpickr').flatpickr({
        mode: 'range',
    })
    $('.time-picker').flatpickr({
        enableTime: true,
        noCalendar: true,
    })
})
</script>
@endsection


@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/js/extended-ui-sweetalert2') }}"></script>

<script>
    $('.changeStauts').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            html: `Are you sure you want to <strong>Change Stauts</strong> ?`,
            icon: "question",
            buttonsStyling: false,
            showCancelButton: true,
            confirmButtonText: "Yes, Change Stauts!",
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
