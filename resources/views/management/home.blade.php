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
            <div class="row">
                <div class="col-12">
                    <h5>Filtter classes</h5>
                </div>
                <div class="col-6">
                    <div class="input-group mb-4 ">
                        <div class="input-group-text"> From </div>
                        <input type="date" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control">
                        <div class="input-group-text"> To </div>
                        <input type="date" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control">
                    </div>
                </div>
                <div class="group col-6">
                    <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                        Teacher
                    </button>

                    <ul class="dropdown-menu" data-popper-placement="top-start">
                        @foreach ($teachers as $teacher)    
                        <li><a class="dropdown-item" href="javascript:void(0);">{{$teacher->first_name.' '.$teacher->last_name}}</a></li>
                        @endforeach
                        
                    </ul>

                    <button type="button" class="ms-2 btn btn-primary">Search</button>

                </div>
            </div>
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
                <small class="card-subtitle">Classes for {{ date('Y-m-d') }}</small>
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
                        <td><a href="#">{{student_name($item->student_id)}}</a>
                            <p><small>{{date('h:i a',strtotime($item->student_time))}}</small></p>
                        </td>
                        <td><a href="#">{{teacher_name($item->teacher_id)}}</a>
                            <p><small>{{date('h:i a',strtotime($item->teacher_time))}}</small></p>
                        </td>
                        <td>{{course_name($item->active_course_id)}} <a href="#">(view)</a>
                            <p><small>({{$item->duration}} mins)</small></p>
                        </td>
                        <td>
                            {!! hours_left($item->member_course_id,$item->type) !!}
                        </td>
                        <td>
                            <a href="#">
                            {!! $item->status !!}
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
                                    <a class="dropdown-item reverseClass" data-session_id="{{$item->id}}" href="{{route('management.reversActions.dashboard',$item->id)}}">
                                        <i class='bx bx-revision'></i>
                                        Reverse Action
                                    </a>
                                    <a class="dropdown-item" data-session_id="{{$item->id}}" href="javascript:void(0);">
                                        <i class='bx bx-plus'></i>
                                        Add Queue
                                    </a>
                                    <a class="dropdown-item" data-session_id="{{$item->id}}" href="javascript:void(0);"><i class='bx bx-check'></i>
                                        Attend Class</a>
                                    <a class="dropdown-item" data-session_id="{{$item->id}}" href="javascript:void(0);"><i class='bx bx-x'></i>
                                        Cancel Class</a>
                                    <a class="dropdown-item" data-session_id="{{$item->id}}" href="javascript:void(0);"><i class='bx bxs-user-x'></i>
                                        Absent Class</a>
                                    <a class="dropdown-item" data-session_id="{{$item->id}}" href="javascript:void(0);"><i
                                            class="bx bx-edit-alt me-1"></i>
                                        Edit Class</a>
                                    <a class="dropdown-item" data-session_id="{{$item->id}}" href="javascript:void(0);"><i class='bx bx-door-open'></i>
                                        Enter Class</a>
                                    <a class="dropdown-item" data-session_id="{{$item->id}}" href="javascript:void(0);"><i class='bx bxs-send'></i>
                                        Send Teacher Login</a>
                                    <a class="dropdown-item" data-session_id="{{$item->id}}" href="javascript:void(0);"><i class='bx bxs-send'></i>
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
</div>
@endsection
@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/js/extended-ui-sweetalert2') }}"></script>
<script>
$(function() {
    $('.basicFlatpickr').flatpickr();
    $('.reverseClass').on('click', function(e) {
            e.preventDefault();
            alert()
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
})
</script>

@endsection