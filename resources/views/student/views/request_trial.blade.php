@extends('student.layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">

    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bs-stepper/bs-stepper.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">

    <style>
        td {
            vertical-align: middle;
            /* You can change this value to 'top', 'bottom', 'middle', etc. */
        }
    </style>
@endsection

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <!-- Default -->
        <div class="row">
            <div class="col-12">
                <h5>Request Trial</h5>
            </div>

            <!-- Default Wizard -->
            <div class="col-12 mb-4">
                <div class="bs-stepper wizard-numbered mt-2">
                    <div class="bs-stepper-header">
                        <div class="step" data-target="#account-details">
                            <button type="button" class="step-trigger">
                                <span class="bs-stepper-circle">1</span>
                                <span class="bs-stepper-label mt-1">
                                    <span class="bs-stepper-title">Student Details</span>
                                    <span class="bs-stepper-subtitle">Setup Student Details</span>
                                </span>
                            </button>
                        </div>

                        <div class="line">
                            <i class="bx bx-chevron-right"></i>
                        </div>
                        <div class="step" data-target="#personal-info">
                            <button type="button" class="step-trigger">
                                <span class="bs-stepper-circle">2</span>
                                <span class="bs-stepper-label mt-1">
                                    <span class="bs-stepper-title">Trial Info</span>
                                    <span class="bs-stepper-subtitle">Add Trial Info</span>
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="bs-stepper-content">
                        <form action="{{ route('student.request-trial') }}" method="POST">
                            @csrf
                            <!-- Account Details -->
                            <div id="account-details" class="content">
                                <div class="content-header mb-3">
                                    <h6 class="mb-0">Student Details</h6>
                                    <small>Enter Your Child Details.</small>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-text">
                                        <input class="form-check-input check_btn_click" id="flexCheckDefault0"
                                            name="request_type" checked type="radio" value="1">
                                        <label for="flexCheckDefault0" class="mt-1 ms-2"> Create New Child </label>
                                    </div>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-text">
                                        <input class="form-check-input check_btn_click" id="flexCheckDefault1"
                                            name="request_type" type="radio" value="2">
                                        <label for="flexCheckDefault1" class="mt-1 ms-2"> Choose Existing Child
                                        </label>
                                    </div>
                                </div>
                                <div>
                                    <div class="row g-3" id="new-student">
                                        <div class="col-sm-6">
                                            <label class="form-label" for="user_name">Name</label>
                                            <input type="text" id="username" class="form-control" name="name"
                                                placeholder="johndoe" required value="{{old('name')}}" />
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label" for="age">Age</label>
                                            <input type="number" id="age" min="1" step="1"
                                                pattern="\d+" class="form-control" placeholder="25" name="age"
                                                required value="{{old('age')}}" />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Language</label>
                                            <select name="language"
                                                class="form-control {{ $errors->has('language') ? ' is-invalid' : null }} select2 w-50"
                                                data-size="5" required>
                                                @foreach ($languages as $language)
                                                    <option 
                                                    {{(old('language')==$language->id)?'selected':''}}
                                                    value="{{ $language->id }}">{{ $language->name }}
                                                        ({{ $language->name_native }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Gender</label>
                                            <select name="gender" class="basicFlatpicker form-control" required>
                                                <option {{(old('gender')=="male")?'selected':''}} value="male">Male</option>
                                                <option {{(old('gender')=="female")?'selected':''}} value="female">Female</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row g-3" id="choose-student" style="display: none;">
                                        <div class="col-md-6">
                                            <label class="form-label">Choose Child</label>
                                            <select name="student_id"
                                                class="form-control {{ $errors->has('student_id') ? ' is-invalid' : null }} select2 w-50"
                                                data-size="5">
                                                @foreach ($children as $child)
                                                    <option 
                                                    {{(old('student_id')==$child->id)?'selected':''}}
                                                    value="{{ $child->id }}">{{ $child->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 d-flex justify-content-between mt-4">
                                        <button class="btn btn-label-secondary btn-prev" id="previous1" disabled>
                                            <i class="bx bx-chevron-left bx-sm ms-sm-n2"></i>
                                            <span class="align-middle d-sm-inline-block d-none">Previous</span>
                                        </button>
                                        <button class="btn btn-primary btn-next" id="next">
                                            <span class="align-middle d-sm-inline-block d-none me-sm-1">Next</span>
                                            <i class="bx bx-chevron-right bx-sm me-sm-n2"></i>
                                        </button>
                                    </div>
                                </div>


                            </div>
                            <!-- Personal Info -->
                            <div id="personal-info" class="content">
                                <div class="content-header mb-3">
                                    <h6 class="mb-0">Trial Info</h6>
                                    <small>Add The Trial Info.</small>
                                </div>
                                <div class="row g-3">
                                    <div class="d-flex col-sm-12 justify-content-inline mb-3">
                                        <div class="input-group me-2">
                                            <div class="input-group-text"> Choose Date </div>
                                            <input type="date" name="date" placeholder="MM/DD/YYYY"
                                                class="basicFlatpicker form-control" value="{{old('date')}}" required />
                                        </div>
                                        <div class="input-group ms-2">
                                            <div class="input-group-text"> Choose Time </div>
                                            <input type="time" class="timeFlatpickr form-control" value="{{old('time')}}" name="time"
                                                value="12:00" required />
                                        </div>
                                    </div>
                                    <div class="col-sm-6 mt-2">
                                        <div class="form-label" for="duration"> Choose Duration (mins) </div>
                                        <select class="form-select" id="duration" name="duration" required>
                                            <option {{(old('duration')=="30")?'selected':''}} value="30">30</option>
                                            <option {{(old('duration')=="15")?'selected':''}} value="15">15</option>
                                            <option {{(old('duration')=="45")?'selected':''}} value="45">45</option>
                                            <option {{(old('duration')=="60")?'selected':''}} value="60">60</option>
                                        </select>
                                    </div>

                                    <div class="col-sm-6 mt-1">
                                        <label class="form-label" for="courses">Courses</label>
                                        <select class="select2" id="courses" name="course" required>
                                            @foreach ($courses as $course)
                                                <option value="{{ $course->id }}" {{(old('course')==$course->id)?'selected':''}}>{{ $course->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-sm-6">
                                        <label class="form-label" for="timezones">Timezones (UTC)</label>
                                        <select class="select2" id="timezones" name="timezone" required>
                                            @foreach ($timezones as $timezone)
                                                @php
                                                    $newTz = new Carbon\CarbonTimeZone($timezone);
                                                    $selectTz = $newTz->toOffsetName();
                                                @endphp
                                                <option value="{{ $timezone }}">{{ $timezone }}
                                                    ({{ $selectTz }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 d-flex justify-content-between">
                                        <button class="btn btn-primary btn-prev" id="previous2">
                                            <i class="bx bx-chevron-left bx-sm ms-sm-n2"></i>
                                            <span class="align-middle d-sm-inline-block d-none">Previous</span>
                                        </button>
                                        <button class="btn btn-primary" type="submit"> Submit </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- /Default Wizard -->
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>

    <script src="{{ asset('storage/assets/vendor/libs/bs-stepper/bs-stepper.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-select/bootstrap-select.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script>
        $(function() {
            $('.basicFlatpicker').flatpickr();

            $('#previous1').on("click", function(e) {
                e.preventDefault()
            })

            $('#previous2').on("click", function(e) {
                e.preventDefault()
            })

            $('#next').on("click", function(e) {
                e.preventDefault()
            })

            $('.timeFlatpickr').flatpickr({
                enableTime: true,
                noCalendar: true,
            });

            $('input[name="request_type"]').change(function() {
                var selectedValue = $('input[name="request_type"]:checked').val();

                if (selectedValue == 1) {
                    $('#new-student').show();
                    $('#choose-student').hide();
                } else if (selectedValue == 2) {
                    $('#new-student').hide();
                    $('#choose-student').show();
                }


            });
        });
    </script>
    <script src="{{ asset('storage/assets/js/main.js') }}"></script>
    <script src="{{ asset('storage/assets/js/form-wizard-numbered.js') }}"></script>
    <script src="{{ asset('storage/assets/js/form-wizard-validation.js') }}"></script>
@endsection
