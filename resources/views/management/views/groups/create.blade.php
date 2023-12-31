|@extends('management.layouts.app')

@php
    $counter = 1;
@endphp

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
@endsection

@permission('search-teacher')
    @section('content')
        {{-- ----------------------------------------- --}}
        <form action="{{ route('management.groups.store') }}" method="POST">
            @csrf
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Create Group
                            <p class="text-muted">
                                <small>Create group sessions between one teacher and many of students</small>
                            </p>
                        </h5>
                    </div>
                    <div class="card-body">
                        {{-- ------------------- classes ------------------------- --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-12">
                                        <label for="" class="fw-bolder">Group Name</label>
                                            {!!Form::text('name', null, array( 'id' => 'name', 'placeholder'=>'name','class'=>'form-control'. ($errors->has('name') ? ' is-invalid' : null)))!!}
                                    </div>
                                    <div class="col-12 mt-3">
                                        <label for="" class="fw-bolder">Strat Date <small>(Frist session
                                                Date)</small></label>
                                            {!!Form::date('start_date', null, array( 'id' => 'start_date', 'placeholder'=>'Y-m-d','class'=>'basicFlatpickr form-control'. ($errors->has('start_date') ? ' is-invalid' : null)))!!}

                                    </div>
                                    <div class="col-12 mt-3">
                                        <label for="" class="fw-bolder">Teacher</label>
                                        <select name="teacher" id="" class="form-control {{($errors->has('teacher') ? ' is-invalid' : null)}}">
                                            @foreach ($teachers as $teacher)
                                                <option value="{{ $teacher->id }}">
                                                    {{ $teacher->first_name . ' ' . $teacher->last_name }}</option>
                                            @endforeach
                                        </select>

                                    </div>
                                    <div class="col-12 mt-3">
                                        <label for="t_hour_rate" class="fw-bolder">Teacher hour rate</label>
                                            {!!Form::number('t_hour_rate', null, array('step'=>"0.01", 'id' => 't_hour_rate', 'placeholder'=>'Teacher rate per hour','class'=>'form-control'. ($errors->has('t_hour_rate') ? ' is-invalid' : null)))!!}

                                    </div>
                                    
                                    <div class="col-12 mt-3">
                                        <label for="" class="fw-bolder">Students</label>
                                        <select class="select2_course_select select2 form-select form-conntrol {{($errors->has('students') ? ' is-invalid' : null)}}"
                                            data-placeholder="Choose students" name="students[]" multiple>

                                            @foreach ($students as $student)
                                                <option value="{{ $student->id }}" 
                                                    @if (is_array(old('students')) && in_array($student->id, old('students'))) {{ 'selected' }} @endif >
                                                    {{ $student->name }} ({{ $student->parent->first_name . ' ' . $student->parent->last_name }})
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <label for="" class="fw-bolder">Student hour rate</label>
                                            {!!Form::number('s_hour_rate', null, array('step'=>"0.01", 'id' => 's_hour_rate', 'placeholder'=>'Student rate per hour','class'=>'form-control'. ($errors->has('s_hour_rate') ? ' is-invalid' : null)))!!}
                                    </div>
                                    <div class="col-md-12">
                                        <label class="fw-bolder mt-3">Course Name</label>
                                        <select class="form-select {{($errors->has('course_id') ? ' is-invalid' : null)}}" name="course_id" >
                                            <option selected value="disable" disabled>Course Name</option>
                                            @foreach ($courses as $item)
                                                <option value="{{ $item->id }}" {{(old('course_id')==$item->id)?'selected':''}}>{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="total_hours" class="fw-bolder mt-3">Total hours</label>
                                            {!!Form::number('suggested_total_hours', null, array('step'=>"0.01", 'id' => 'total_hours', 'placeholder'=>'Total hours of course','class'=>'form-control'. ($errors->has('suggested_total_hours') ? ' is-invalid' : null)))!!}

                                    </div>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <label class="fw-bolder">TimeTable</label>
                                    @for ($i = 0; $i < 7; $i++)
                                        <div class="col-md-12 mb-2">
                                            <div class="input-group d-flex justify-space-between">
                                                <div class="input-group-text">
                                                    <input class="form-check-input" id="schedule{{ $i }}"
                                                        type="checkbox" name="schedule[{{ $i }}][value]"
                                                        value="{{ day_name($i, 'short') }}">
                                                    <label for="schedule{{ $i }}" class="mt-1 ms-2">
                                                        {{ day_name($i) }} </label>
                                                </div>
                                                <input type="time" class="form-control time-picker"
                                                    name="schedule[{{ $i }}][time]" placeholder="H:M">

                                                <select required="" name="schedule[{{ $i }}][duration]"
                                                    class="form-control">
                                                    <option value="15"> 15 </option>
                                                    <option value="30"> 30 </option>
                                                    <option value="45"> 45 </option>
                                                    <option value="60"> 60 </option>
                                                </select>
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button class="btn btn-primary" type="submit">Submit </button>
                        </div>
                    </div>
                </div>

            </div>

        </form>
    @endsection
@endpermission

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>


    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>

    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ asset('assets/js/homepage.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>


    <script>
        $(function() {

            $('.basicFlatpickr').flatpickr({})
            $('.time-picker').flatpickr({
                enableTime: true,
                noCalendar: true,
            })
        })
        $(document).ready(function() {
            $('.select2_course_select').select2();
        });
    </script>
@endsection
