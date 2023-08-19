@extends('student.layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">

@endsection

@section('content')
<!-- Hoverable Table rows -->
<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5 class="demo-inline-spacing">Today's Classes</h5>
            <form action="" method="GET">    
            <div class="col-4 d-flex">
                <div class="input-group">
                    <div class="input-group-text"> Date </div>
                    <input type="date" name="date" value="{{$today}}" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control">
                </div>
                <button type="submit" class="btn btn-label-primary ms-2">Search</button>
            </div>
            </form>

        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Class Date</th>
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
                        @foreach ($sname as $item)
                        <tr>
                            <td>{{date('Y-m-d',strtotime($item->student_date))}}</td>
                            <td>{{date('g:i A',strtotime($item->student_time))}}</td>
                            <td>{{student_name($item->student_id)}}</td>
                            <td>{{teacher_name($item->teacher_id)}}</td>
                            <td>{{course_name($item->active_course_id)}}<p><small>Duration
                                        ({{$item->duration}})m</small>
                                </p>
                            </td>

                            <td><span class=" ms-4">{!! hours_left($item->member_course_id,$item->type) !!}</span></td>

                            <td><span data-status="{{$item->id}}">{!! getStatusBadge($item->status) !!}</span></td>


                            <td><a href="{{route('student.history',$item->student_id)}}" title="View Notes" class="ms-2"
                                    target="_blank">View</a></td>
                            <td>
                                @if ($today_search == $item->student_date)
                                    
                                <a type="button" class="btn btn-label-success" target="_blank"
                                data-session_id="{{$item->id}}" href="{{meating_link($item->teacher_id)}}">Enter</a>
                                <a type="button" class="btn btn-label-secondary cancel__btn" data-bs-toggle="modal"
                                data-bs-target="#modalTop" data-class_id="{{$item->id}}">Cancel</a>
                                
                                @endif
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


<!-- Modal -->
<div class="modal modal-top fade" id="modalTop" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTopTitle">Request Cancel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <input type="hidden" name="class_id" class="class_id_form_add_queue">

            <div class="modal-body">
                <div class="d-flex justify-content-between mb-4 ">
                    <div class="input-group">
                        <div class="input-group-text"> 
                            <input name="customRadioTemp" id="reschedual" class="form-check-input changeOption" value="0" type="radio"> 
                            <label for="reschedual" class="h6 ms-2 mb-0 ">Reschedule Class</label>
                        </div>
                    </div>
                    <div class="input-group">
                        <div class="input-group-text"> 
                            <input id="automakup" name="customRadioTemp" class="form-check-input changeOption" value="1" type="radio" checked> 

                            <label for="automakup" class="h6 ms-2 mb-0 ">
                                Auto Make-up Class
                                <small class="d-block" style="font-size: 11px">This option will add new session in end of course</small>
                            </label>
                        </div>
                    </div>

                </div>
                <div style="display: none;" class="markClassClass__parent">
                <label class="fw-bolder mt-3">Select new date and time</label>
                    <div class="d-flex justify-content-between">
                        <input type="date" placeholder="MM/DD/YYYY"
                        class="form-control basicFlatpickr_scheduaal">
                        <input type="time" class="form-control our_time_picker flatpickr-input  ms-2" placeholder="HH:MM">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-label-primary" data-bs-dismiss="modal">Send</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>

<script>
$(function() {

    $('.basicFlatpickr').flatpickr({
        mode:'range',
        defaultDate: {!! $today !!}
    });
    $('.basicFlatpickr_scheduaal').flatpickr();
    $('.our_time_picker').flatpickr({
        enableTime: true,
        noCalendar: true,
    })

    $('.cancel__btn').on('click',function (e) {
        var session_class_id = $(this).data('class_id');
    })

    $('.changeOption').on('click',function (e) {
        $('.markClassClass__parent').toggle();
    });
    



})
</script>

@endsection