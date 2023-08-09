@extends('teacher.layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/card-analytics.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/fonts/fontawesome.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">

@endsection

@section('title', 'Teacher Home')


@section('content')


{{-- <!-- Hoverable Table rows -->
<div class="card">
    <h5 class="card-header">Today's Classes
    </h5>
    <div class="btn-group col-3">
        <span class="input-group-text">Date</span>
        <input type="text" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control" onchange="this.form.submit()">
    </div>
    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Class Time</th>
                        <th>Student Name</th>
                        <th>Course Detials</th>
                        <th>Progress</th>
                        <th>Class Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <tr>
                        <td>2:00 PM</td>
                        <td>Mohammad Fareed</td>
                        <td>Arabic Language Course</td>
                        <td><a href="#" title="View Notes">View</a></td>
                        <td><span class="badge bg-success">Regular (Taken)</span></td>
                        <td id="pending" style="display: ">
                            <button type="button" class="btn btn-success">Start</button>
                            <button type="button" class="btn btn-warning">Cancel</button>
                        </td>
                        <td id="waiting" style="display:none ">
                            <button type="button" class="btn btn-warning">Cancel</button>
                            <button type="button" class="btn btn-danger">Mark as Absent</button>
                        </td>
                        <td id="running" style="display:none ">
                            <button type="button" class="btn btn-success">End Class</button>
                            <button type="button" class="btn btn-danger">Mark as Absent</button>
                        </td>
                        <td id="taken" style="display: none ">
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!--/ Hoverable Table rows --> --}}


<!-- Hoverable Table rows -->
<div class="card">
    <h5 class="card-header">Today's Classes
    </h5>
    <div class="row">
        <div class="col-md-3">
        <div class="input-group">
            <div class="input-group-text"> Date </div>
            <input type="text" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control flatpickr-input" readonly="readonly">
            <a href="" type="button" class="btn btn-label-primary">Search</a>
        </div>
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
                        <td>{{course_name($item->active_course_id)}}<p><small>Duration ({{$item->duration}})m</small> </p></td>

                        <td><span class=" ms-4">{!! hours_left($item->member_course_id,$item->type) !!}</span></td>
                        
                        <td><span data-status="{{$item->id}}">{!! $item->status !!}</span></td>

                        <td><a href="{{route('teacher.history',$item->student_id)}}" title="View Notes" class="ms-2" target="_blank">View</a></td>
                        <td>
                            <a type="button" class="btn rounded-pill btn-outline-success" target="_blank" data-session_id="{{$item->id}}" href="{{meating_link($item->teacher_id)}}">Enter</a>
                            <a type="button" class="btn rounded-pill btn-outline-warning text-warning">Cancel</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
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
        // mode: 'date',
    })
})
</script>
@endsection