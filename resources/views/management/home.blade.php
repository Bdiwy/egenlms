@php
$headers = [
$resource['header'] => '#'
];
$counter=1;
@endphp
@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/card-analytics.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">

<style>
.report-list-item span {
    font-size: 14px
}

.report-list-item h5 {
    font-size: 14px;
    font-weight: bold
}

.click-to-go {
    color: var(--bs-card-color);
}
</style>

@endsection
@section('title', "Dashboard")

@section('content')

<div class="col-md-6">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <div>
                <h5 class="card-title mb-0">Regular Classes Report</h5>
            </div>
            <div>
                {{-- <i class="fa-solid fa-chevron-up"></i>
                <i class="fa-regular fa-circle-xmark"></i> --}}
            </div>
        </div>
        @include('management.components.regularClasses')
    </div>
</div>


<div class="col-md-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <div>
                <h5 class="card-title mb-0">Trial Classes Report</h5>
            </div>
        </div>
        @include('management.components.trialClasses')
    </div>
</div>

<div class="col-md-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <div>
                <h5 class="card-title mb-0">Helpers</h5>
            </div>
        </div>
        @include('management.components.helpers')
    </div>
</div>


<!-- Tools -->
<div class="mt-4">
    <div class="card">
        {{-- <div class="card-header"> </div> --}}
        <div class="card-body">
            <form action="{{ route('management.filters.result') }}" target="'_blank'">
                <div class="row">
                    <div class="col-12">
                        <h5>Filtter classes</h5>
                    </div>
                    <div class="col-3">

                        <div class="dateRangePicker">
                            <div class="input-group input-daterange">
                                <span class="input-group-text">Range</span>

                                <input type="date" name="date_range" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control">

                            </div>
                        </div>
                        
                        
                        
                    </div>
                    <div class="col-3 d-flex">
                        <div class="input-group">
                        <input type="time" class="form-control time-picker" placeholder="HH:MM">
                        <input type="time" class="form-control time-picker" placeholder="HH:MM">
                    </div>
                    </div>
                    <div class="group col-3">

                        <select class="form-select col-3" name="teacher_id" aria-label="Default select example">
                            <option value="">Select Teacher</option>

                            @foreach ($teachers as $teacher)
                                <option
                                @if (request()->has('teacher_id') && request()->teacher_id==$teacher->id)
                                    selected
                                @endif
                                 value="{{ $teacher->id }}">{{$teacher->first_name.' '.$teacher->last_name}}</option>
                            @endforeach
                          </select>
                        {{-- <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                            Teacher
                        </button> --}}

                        {{-- <ul class="dropdown-menu" data-popper-placement="top-start" name="teacher_id">
                            @foreach ($teachers as $teacher)
                            <li><a class="dropdown-item" href="javascript:void(0);">{{$teacher->first_name.' '.$teacher->last_name}}</a></li>
                            @endforeach

                        </ul> --}}
                    </div>
                    <div class="group col-3">
                        <select class="form-select col-3" name="student_id" aria-label="Default select example">
                            <option value="" >Select Family</option>

                            @foreach ($families as $family)
                                <option
                                @if (request()->has('student_id') && request()->student_id==$family->id)
                                    selected
                                @endif
                                 value="{{$family->id}}">{{$family->first_name.' '.$family->last_name}}</option>
                            @endforeach
                          </select>


                        {{-- <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                            Families
                        </button>

                        <ul class="dropdown-menu" data-popper-placement="top-start" name="student_id">
                            @foreach ($families as $family)
                            <li><a class="dropdown-item" href="javascript:void(0);">{{$family->first_name.' '.$family->last_name}}</a></li>
                            @endforeach

                        </ul> --}}


                    </div>
                    <div class="group d-flex justify-content-end" style="margin-top: 10px">
                        <button type="submit"  class="ms-2 btn btn-primary">Search</button>
                    </div>

                </div>
            </form>

        </div>
    </div>
</div>
<!-- /Tools -->

<div class="col-12 mt-4">
    <!-- Hoverable Table rows -->
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <div>
                <h5 class="card-title mb-0">Classes Today</h5>
            </div>

        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Class Time</th>
                        <th>Student Name</th>
                        <th>Teacher Name</th>
                        <th>Course Details</th>
                        <th>Left hours</th>
                        <th>Class Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse ($data as $item)
                    <tr>
                        <td>{{$counter++}}</td>
                        <td>{{date('h:i a',strtotime($item->admin_time))}}</td>
                        <td><a href="{{route('management.members.show', $item->student_id)}}" target="_blank">{{student_name($item->student_id)}}</a>
                            <p><small>{{date('h:i a',strtotime($item->student_time))}}</small></p>
                        </td>
                        <td><a href="{{route('management.teachers.show', $item->teacher_id)}}" target="_blank">{{teacher_name($item->teacher_id)}}</a>
                            <p><small>{{date('h:i a',strtotime($item->teacher_time))}}</small></p>
                        </td>
                        <td>{{course_name($item->active_course_id)}} <a href="{{route('management.CourseHistory',$item->student_id)}}" target="_blank">(view)</a>
                            <p><small>({{$item->duration}} mins)</small></p>
                        </td>
                        <td>
                            {!! hours_left($item->member_course_id,$item->type) !!}
                        </td>
                        <td>
                            <a href="{{route('management.ClassHistory',$item->id)}}" target="_blank" data-status="{{$item->id}}">
                            {!! getStatusBadge($item->status) !!}
                            <p><small> Show Details </small></p>
                            </a>
                        </td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item reverseClass" data-csrf_token="{{ csrf_token() }}" data-session_id="{{$item->id}}" href="#">
                                        <i class='bx bx-revision'></i>
                                        Reverse Action
                                    </a>
                                    <a class="dropdown-item add-queue" data-bs-toggle="modal" data-bs-target="#addQueueAction" data-session_id="{{$item->id}}" href="javascript:void(0);">
                                        <i class='bx bx-plus'></i>
                                        Add Queue
                                    </a>
                                    <a class="dropdown-item markAsAttended" data-bs-toggle="modal" data-bs-target="#markAsAttended" data-session_id="{{$item->id}}" href="javascript:void(0);"><i class='bx bx-check'></i>
                                        Attend Class</a>
                                    <a class="dropdown-item cancelMarkClass" data-class_date="{{$item->student_date}}" data-class_time="{{$item->student_time}}" data-bs-toggle="modal" data-bs-target="#cancelClass" data-session_id="{{$item->id}}" href="javascript:void(0);"><i class='bx bx-x'></i>
                                        Cancel Class</a>
                                    <a class="dropdown-item markAsAbsent" data-bs-toggle="modal" data-bs-target="#markAsabsent" data-session_id="{{$item->id}}" href="javascript:void(0);"><i class='bx bxs-user-x'></i>
                                        Absent Class</a>
                                        {{--
                                            make it in future as feature
                                            <a class="dropdown-item" data-session_id="{{$item->id}}" href="javascript:void(0);"><i
                                                class="bx bx-edit-alt me-1"></i>
                                                Edit Class</a>
                                        --}}
                                    <a class="dropdown-item" target="_blank" data-session_id="{{$item->id}}" href="{{meating_link($item->teacher_id)}}"><i class='bx bx-door-open'></i>
                                        Enter Class</a>
                                    <a class="dropdown-item sendTeacherLogin" data-csrf_token="{{ csrf_token() }}" data-user_id="{{$item->teacher_id}}" data-session_id="{{$item->id}}" href="javascript:void(0);"><i class='bx bxs-send'></i>
                                        Send Teacher Login</a>
                                    <a class="dropdown-item sendParentLogin" data-csrf_token="{{ csrf_token() }}" data-user_id="{{$item->parent_id}}" data-session_id="{{$item->id}}" href="javascript:void(0);"><i class='bx bxs-send'></i>
                                        Send Student Login</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8"><div class="alert alert-danger">No session today</div></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <!--/ Hoverable Table rows -->
    @include('management.components.model_homepage__btn_Actions')
</div>
@endsection
@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js')}}"></script>
<script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/js/moment.js') }}"></script>
<script src="{{ asset('storage/assets/js/homepage.js') }}"></script>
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
