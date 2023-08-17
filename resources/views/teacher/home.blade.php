@extends('teacher.layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/card-analytics.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/fonts/fontawesome.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">

@endsection

@section('content') 
<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5>Today's Classes</h5>
            <div class="col-4 d-flex">
                <div class="input-group">
                    <div class="input-group-text"> Date </div>
                    <input type="date" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control flatpickr-input">
                </div>
                <a href="#" type="button" class="btn btn-label-primary ms-2">Search</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Class Time</th>
                            <th>Student Name</th>
                            <th>Teacher Name</th>
                            <th>Course Name</th>
                            <th>Subscription</th>
                            <th>Class Status</th>
                            <th>History</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($data as $item)
                        <tr>
                            <td>{{date('g:i A',strtotime($item->student_time))}}</td>
                            <td>{{student_name($item->student_id)}}</td>
                            <td>{{teacher_name($item->teacher_id)}}</td>
                            <td>{{course_name($item->active_course_id)}}<p><small>Duration
                                        ({{$item->duration}})m</small> </p>
                            </td>

                            <td><span class=" ms-4">{!! hours_left($item->member_course_id,$item->type) !!}</span></td>

                            <td><span data-status="{{$item->id}}">{!! getStatusBadge($item->status) !!}</span></td>

                            <td><a href="{{route('teacher.history',$item->student_id)}}" title="View Notes" class="ms-2"
                                    target="_blank">View</a></td>
                            <td>
                                <a type="button" class="btn btn-outline-success" target="_blank"
                                    data-session_id="{{$item->id}}" href="{{meating_link($item->teacher_id)}}">Enter</a>
                                <a type="button" class="btn btn-outline-warning text-warning">Cancel</a>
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

@endsection


@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
<script>
$(function() {

    $('.basicFlatpickr').flatpickr({
    })
})
</script>
@endsection