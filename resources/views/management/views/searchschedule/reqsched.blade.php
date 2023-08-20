@extends('management.layouts.app')

@php
$counter = 1;
use App\Models\Country;

@endphp

@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
@endsection

@section('content')
<div class="col-12" style="display: none ">
    <div class="card">
        <h5 class="card-header">Request Schedule <p class="text-muted"> <small>Requset for an available & specific time
                    among the teacher's timetable</small> </p>
        </h5>
        <div class="card-body">
            <div class="mb-3" id="toastTypeGroup">
                <div class="form-check">
                    <input type="radio" id="1" name="toastsRadio" class="form-check-input" checked value="success">
                    <label class="form-check-label" for="1">Requset For Trial Class</label>
                </div>
                <div class="form-check">
                    <input type="radio" id="2" name="toastsRadio" class="form-check-input" value="success">
                    <label class="form-check-label" for="2">Requset For Regular Class</label>
                </div>
                {{-- Search for Trial  --}}
                <div class="row" style="display: none ">
                    <div class="col-md-6">
                        <label class="fw-bolder mt-3">Active course</label>
                        <select name="active_course"
                            class="form-select {{ $errors->has('active_course') ? ' is-invalid' : null }}">
                            <option selected disabled>Choose course</option>
                            {{-- @foreach ($courses as $course)
                        <option @if (isset($item) && $item->active_course_id == $course->id) selected @endif
                            value="{{ $course->id }}">{{ $course->name }}</option> --}}
                            {{-- @endforeach --}}

                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="fw-bolder mt-3">Teacher</label>
                        <select name="teacher_id" class="form-select">
                            <option selected disabled>Choose teacher</option>
                            {{-- @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->first_name }}
                            {{ $teacher->last_name }}</option>
                            @endforeach
                            --}}
                        </select>

                    </div>
                    <div class="col-md-6">

                        <label class="fw-bolder mt-3">Duration (min)</label>
                        <select name="duration" class="form-select">
                            <option value="15">15</option>
                            <option value="30" selected>30</option>
                            <option value="45">45</option>
                            <option value="60">60</option>

                        </select>


                    </div>
                    <div class="col-md-6">
                        <label class="fw-bolder mt-3">Trial statement </label><small> (According to teacher)</small>
                        <select name="accounting_statement" class="form-select">
                            <option value="1">Paid</option>
                            <option value="2" selected>Paid if continue</option>
                            <option value="3">Free</option>

                        </select>

                    </div>
                    <div class="col-md-6">
                        <label class="fw-bolder mt-3">Date </label><small> (Student date)</small>
                        <input class="form-control basicFlatpickr" name="date" type="date"
                            value="{{ date('Y-m-d', time()) }}" id="">

                    </div>
                    <div class="col-md-6">
                        <label class="fw-bolder mt-3">Time </label><small> (Student time)</small>
                        <input class="form-control timeFlatpickr" type="time" name="time"
                            value="{{ date('h:i', time()) }}">

                    </div>



                </div>
                {{-- /Search for Trial  --}}

                {{-- Search for Regular Class  --}}
                <div class="row" style="display: ">
                    <h4 style="    text-align: center;font-weight: bold;"> (here) Schedule for Student : Mohammad Fareed
                        Sayed</h4>
                    <h5 style="    text-align: center;">Available Hours Count <span
                            style="background-color: #f0ad4e;border-radius: 10px;padding: 3px 7px;"> 4 </span></h5>
                    <div class="col-md-6">


                        <label class="fw-bolder mt-3">Courses</label>
                        <select name="course_id" required="" class="form-select">
                            <option selected="" disabled="">Choose Courses</option>

                            <option value="1">Arabic Language Course </option>

                            <option value="2">Quran Memorization Course </option>

                            <option value="3">Quran Ijazzah Course </option>

                            <option value="4">5 Pillars Course </option>

                            <option value="5">Quran Reading Course </option>
                        </select>

                        <div class="col-md-12">

                            <label class="fw-bolder mt-3">Suggested Total Hours</label><small> </small>
                            <input id="age" step="0.01" required="" min="0" max="4" class="form-control"
                                name="suggested_total_hours" type="number" value="20">
                        </div>

                        <label class="fw-bolder mt-3">Schedule</label>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="schedule[0][value]" value="Sat   "
                                id="flexCheckDefault">
                            <label class="form-check-label" for="flexCheckDefault">
                                Sat
                            </label>

                            <label class="form-check-label " style="margin-left: 10%" for="flexCheckDefault">
                                from time
                            </label>
                            <input type="time" name="schedule[0][time]" value="">


                            <label class="fw-bolder " style="margin-left: 10%">Duration (min)</label>
                            <select name="schedule[0][duration]" required="" class="form-select w-25 d-inline">
                                <option value="15">15</option>
                                <option value="30">30</option>
                                <option value="45">45</option>
                                <option value="60">60</option>

                            </select>

                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="schedule[1][value]" value="Sun   "
                                id="flexCheckDefault">
                            <label class="form-check-label" for="flexCheckDefault">
                                Sun
                            </label>

                            <label class="form-check-label " style="margin-left: 10%" for="flexCheckDefault">
                                from time
                            </label>
                            <input type="time" name="schedule[1][time]" value="">


                            <label class="fw-bolder " style="margin-left: 10%">Duration (min)</label>
                            <select name="schedule[1][duration]" required="" class="form-select w-25 d-inline">
                                <option value="15">15</option>
                                <option value="30">30</option>
                                <option value="45">45</option>
                                <option value="60">60</option>

                            </select>

                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="schedule[2][value]" value="Mon   "
                                id="flexCheckDefault">
                            <label class="form-check-label" for="flexCheckDefault">
                                Mon
                            </label>

                            <label class="form-check-label " style="margin-left: 10%" for="flexCheckDefault">
                                from time
                            </label>
                            <input type="time" name="schedule[2][time]" value="">


                            <label class="fw-bolder " style="margin-left: 10%">Duration (min)</label>
                            <select name="schedule[2][duration]" required="" class="form-select w-25 d-inline">
                                <option value="15">15</option>
                                <option value="30">30</option>
                                <option value="45">45</option>
                                <option value="60">60</option>

                            </select>

                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="schedule[3][value]" value="Tue   "
                                id="flexCheckDefault">
                            <label class="form-check-label" for="flexCheckDefault">
                                Tue
                            </label>

                            <label class="form-check-label " style="margin-left: 10%" for="flexCheckDefault">
                                from time
                            </label>
                            <input type="time" name="schedule[3][time]" value="">


                            <label class="fw-bolder " style="margin-left: 10%">Duration (min)</label>
                            <select name="schedule[3][duration]" required="" class="form-select w-25 d-inline">
                                <option value="15">15</option>
                                <option value="30">30</option>
                                <option value="45">45</option>
                                <option value="60">60</option>

                            </select>

                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="schedule[4][value]" value="Wed   "
                                id="flexCheckDefault">
                            <label class="form-check-label" for="flexCheckDefault">
                                Wed
                            </label>

                            <label class="form-check-label " style="margin-left: 10%" for="flexCheckDefault">
                                from time
                            </label>
                            <input type="time" name="schedule[4][time]" value="">


                            <label class="fw-bolder " style="margin-left: 10%">Duration (min)</label>
                            <select name="schedule[4][duration]" required="" class="form-select w-25 d-inline">
                                <option value="15">15</option>
                                <option value="30">30</option>
                                <option value="45">45</option>
                                <option value="60">60</option>

                            </select>

                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="schedule[5][value]" value="Thu   "
                                id="flexCheckDefault">
                            <label class="form-check-label" for="flexCheckDefault">
                                Thu
                            </label>

                            <label class="form-check-label " style="margin-left: 10%" for="flexCheckDefault">
                                from time
                            </label>
                            <input type="time" name="schedule[5][time]" value="">


                            <label class="fw-bolder " style="margin-left: 10%">Duration (min)</label>
                            <select name="schedule[5][duration]" required="" class="form-select w-25 d-inline">
                                <option value="15">15</option>
                                <option value="30">30</option>
                                <option value="45">45</option>
                                <option value="60">60</option>

                            </select>

                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="schedule[6][value]" value="Fri   "
                                id="flexCheckDefault">
                            <label class="form-check-label" for="flexCheckDefault">
                                Fri
                            </label>

                            <label class="form-check-label " style="margin-left: 10%" for="flexCheckDefault">
                                from time
                            </label>
                            <input type="time" name="schedule[6][time]" value="">


                            <label class="fw-bolder " style="margin-left: 10%">Duration (min)</label>
                            <select name="schedule[6][duration]" required="" class="form-select w-25 d-inline">
                                <option value="15">15</option>
                                <option value="30">30</option>
                                <option value="45">45</option>
                                <option value="60">60</option>

                            </select>

                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bolder mt-3">Teacher</label>
                        <select name="teacher_id" required="" class="form-select">
                            <option selected="" disabled="">Choose teacher</option>
                            <option value="1">
                                Mohamad Fareed</option>
                            <option value="2">
                                Khaled Marwan</option>
                            <option value="3">
                                Omar Ya3coub</option>
                        </select>

                        <label class="fw-bolder mt-3">
                            <span class="required">start Date (here)</span>
                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip"
                                aria-label="Enter the Subject." data-bs-original-title="Enter the Subject."></i>
                        </label>
                        <div class="mb-10 fv-row col-12">
                            <div class="input-group date" id="datetimepicker6">
                                <input type="date" required="" name="start_date" placeholder="Date Time" id="Date_Time"
                                    value="" class="form-control  " min="2023-07-25">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                        </div>

                        <input class="form-check-input mt-3" type="checkbox" name="createInvoice" value="1"
                            id="flexCreateInvoice">
                        <label class="form-check-label mt-3" for="flexCheckDefault">
                            create Invoice
                        </label>
                    </div>
                </div>
                {{-- /Search for Regular Class  --}}

            </div>
        </div>
    </div>
</div>




{{------------------------------------------- --}}
<div class="col-12 mb-4">
    <div class="card">
        <div class="card-header">
            <h5>Request Schedule 
                <p class="text-muted">
                    <small>Send a request for a group of teachers based on a specific time on their timetable
                    </small>
                </p>
            </h5>

            <div class="form-check">
                <input type="radio" id="1" name="toastsRadio" class="form-check-input" checked value="success">
                <label class="form-check-label" for="1">Requset For Trial Class</label>
            </div>
            <div class="form-check">
                <input type="radio" id="2" name="toastsRadio" class="form-check-input" value="success">
                <label class="form-check-label" for="2">Requset For Regular Class/Course</label>
            </div>
        </div>
        <div class="card-body">
            <div class="row d-none">
                <div class="col-md-6">
                    <label class="fw-bolder mt-3">Teacher Category</label>
                    <select class="form-select">
                        <option selected disabled>Choose Category</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="fw-bolder mt-3">Course Name</label>
                    <select  class="form-select">
                        <option selected disabled>Course Name</option>
                    </select>
                </div>                
                <div class="col-md-6">
                    <label class="fw-bolder mt-3">Duration (Min)</label>
                    <select name="duration" class="form-select">
                        <option value="15">15</option>
                        <option value="30" selected>30</option>
                        <option value="45">45</option>
                        <option value="60">60</option>
                    </select>
                </div>                
                <div class="col-md-6">
                    <label class="fw-bolder mt-3">Trial Statement  <small> <span class="badge bg-primary mb-1">(According to the teacher)</span></small> </label>
                    <select name="accounting_statement" class="form-select">
                        <option value="1">Paid</option>
                        <option value="2" selected>Paid if continue</option>
                        <option value="3">Free</option>
                    </select>
                </div>                
                <div class="col-md-6">
                    <label class="fw-bolder mt-3">Date <small><span class="badge bg-primary mb-1">(Student)</span></small></label>
                    <input type="date" id="basicFlatpickr" placeholder="MM/DD/YYYY" class="form-control basicFlatpickr">                
                </div>                  
                <div class="col-md-6">
                    <label class="fw-bolder mt-3">Time <small><span class="badge bg-primary mb-1">(Student)</span></small></label>
                    <input type="time" class="form-control time-picker" placeholder="HH:MM">
                </div>
                <div class="mt-3 d-flex justify-content-end">
                    <button type="submit"  class="ms-2 btn btn-primary">Submit</button>
                </div>                
            </div>

{{------------------------------------------------}}
            <div class="col-md-12 d-flex justify-content-between  ">
                <div class="row col-md-6 ">
                    <div class="col-md-12">
                        <label class="fw-bolder mt-3">Teacher Category</label>
                        <select class="form-select">
                            <option selected disabled>Choose Category</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="fw-bolder mt-3">Course Name</label>
                        <select  class="form-select">
                            <option selected disabled>Course Name</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="fw-bolder mt-3">Suggested Total Hours</label>
                        <input type="text" class="form-control" id="defaultFormControlInput" aria-describedby="defaultFormControlHelp">
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="fw-bolder mt-3">Date <small><span class="badge bg-primary mb-1">(Student)</span></small></label>
                        <input type="date" id="basicFlatpickr" placeholder="MM/DD/YYYY" class="form-control basicFlatpickr">                
                    </div>
                    <div class="justify-content-start">
                        <button type="submit"  class="ms-2 btn btn-primary">Submit</button>
                    </div>                
                </div>

                <div class="row col-md-6">
                    <div class="col-md-12 mb-3">
                        <label class="fw-bolder">TimeTable</label>
                        <div class="input-group">
                            <div class="input-group-text">
                                <input class="form-check-input" type="checkbox" value="Sat" >
                                <label for="flexCheckDefault0" class="mt-1 ms-2"> SAT </label>
                            </div>
                            <input type="time" class="form-control time-picker" placeholder="HH:MM">
            
                            <select required="" class="form-control">
                                <option value="15"> 15 </option>
                                <option value="30"> 30 </option>
                                <option value="45"> 45 </option>
                                <option value="60"> 60 </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <input class="form-check-input" type="checkbox" value="Sun" >
                                <label for="flexCheckDefault0" class="mt-1 ms-2"> SUN </label>
                            </div>
                            <input type="time" class="form-control time-picker" placeholder="HH:MM">
            
                            <select required="" class="form-control">
                                <option value="15"> 15 </option>
                                <option value="30"> 30 </option>
                                <option value="45"> 45 </option>
                                <option value="60"> 60 </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <input class="form-check-input" type="checkbox" value="Mon" >
                                <label for="flexCheckDefault0" class="mt-1 ms-2"> MON </label>
                            </div>
                            <input type="time" class="form-control time-picker" placeholder="HH:MM">
            
                            <select required="" class="form-control">
                                <option value="15"> 15 </option>
                                <option value="30"> 30 </option>
                                <option value="45"> 45 </option>
                                <option value="60"> 60 </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <input class="form-check-input" type="checkbox" value="Tue" >
                                <label for="flexCheckDefault0" class="mt-1 ms-2"> TUE </label>
                            </div>
                            <input type="time" class="form-control time-picker" placeholder="HH:MM">
            
                            <select required="" class="form-control">
                                <option value="15"> 15 </option>
                                <option value="30"> 30 </option>
                                <option value="45"> 45 </option>
                                <option value="60"> 60 </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <input class="form-check-input" type="checkbox" value="Wed" >
                                <label for="flexCheckDefault0" class="mt-1 ms-2"> WED </label>
                            </div>
                            <input type="time" class="form-control time-picker" placeholder="HH:MM">
            
                            <select required="" class="form-control">
                                <option value="15"> 15 </option>
                                <option value="30"> 30 </option>
                                <option value="45"> 45 </option>
                                <option value="60"> 60 </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <input class="form-check-input" type="checkbox" value="Thu" >
                                <label for="flexCheckDefault0" class="mt-1 ms-2"> THU </label>
                            </div>
                            <input type="time" class="form-control time-picker" placeholder="HH:MM">
            
                            <select required="" class="form-control">
                                <option value="15"> 15 </option>
                                <option value="30"> 30 </option>
                                <option value="45"> 45 </option>
                                <option value="60"> 60 </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="input-group">
                            <div class="input-group-text">
                                <input class="form-check-input" type="checkbox" value="Fri" >
                                <label for="flexCheckDefault0" class="mt-1 ms-2"> FRI </label>
                            </div>
                            <input type="time" class="form-control time-picker" placeholder="HH:MM">
            
                            <select required="" class="form-control">
                                <option value="15"> 15 </option>
                                <option value="30"> 30 </option>
                                <option value="45"> 45 </option>
                                <option value="60"> 60 </option>
                            </select>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>



<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5>
                List of Teachers
            </h5>
            <div class="d-flex justify-content-between">
            <div class="group col-md-4">
                    <input class="form-check-input" type="checkbox"> Select All
            </div>
            <a href="#" type="button" class="btn btn-primary">Send Request</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Check</th>
                            <th>Teacher Name</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <tr>
                            <td>{{$counter++}}</td>
                            <td><input class="form-check-input" type="checkbox"></td>
                            <td>Mohamad Fareed</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('storage/assets/js/sweetalert.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>

<script src="{{ asset('storage/assets/js/moment.js') }}"></script>
<script src="{{ asset('storage/assets/js/homepage.js') }}"></script>

<script>
$(function() {

    $('.basicFlatpickr').flatpickr({
    })
    $('.time-picker').flatpickr({
        enableTime: true,
        noCalendar: true,
    })
})
</script>
@endsection