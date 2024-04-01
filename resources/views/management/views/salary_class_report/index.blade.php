@php
    $counter = 1;
    $totalPaid=0;
@endphp

@extends('management.layouts.app')
@permission('salary-class-report')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet"
          href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}"/>
@endsection

@section('content')
    <div class="col-12">
        <div class="card mb-4">
            <form action="{{ route('management.update.result') }}">
                <div class="card-header">
                    <div class="row">
                        <div class="col-12">
                            <h5>Salary Class Report</h5>
                        </div>
                        <div class="col-md-4">
                            <div class="dateRangePicker">
                                <label for="input-daterange">Date Range</label>
                                <div class="input-group input-daterange" id="bs-datepicker-daterange">
                                    <span class="input-group-text">Range</span>
                                    <input type="date" name="date_range" placeholder="MM/DD/YYYY"
                                           class="basicFlatpickr form-control">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label for="form-select">Group By</label>
                            <select class="form-select col-3" id="filter" name="filter"
                                    aria-label="Default select example">
                                <option value="1"
                                        @if (request()->has('filter') && request()->filter == 1) selected @endif>
                                    Student
                                </option>
                                <option value="2"
                                        @if (request()->has('filter') && request()->filter == 2) selected @endif> Date
                                </option>
                                <option value="3"
                                        @if (request()->has('filter') && request()->filter == 3) selected @endif> Parent
                                </option>
                            </select>
                        </div>

                        <div class="col-md-4" id="teacher">
                            <label for="form-select">Teachers</label>
                            <select class="form-select col-3" id="select_teacher" name="teacher_id"
                                    aria-label="Default select example">
                                <option value="">Select Teacher</option>

                                @foreach ($teachers as $teacher)
                                    <option
                                        @if (request()->has('teacher_id') && request()->teacher_id == $teacher->id) selected
                                        @endif value="{{ $teacher->id }}">
                                        {{ $teacher->first_name . ' ' . $teacher->last_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body">

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>

            </form>
        </div>
        <div class="card ">
            @if ($filter == 2)
                <div class="card-header">
                    <h5>Report By Date <span class="badge bg-label-primary">{{ $from_date }} - {{ $to_date }}</span>
                    </h5>
                </div>
                @include('management.views.salary_class_report.bydate')
            @endif

            @if ($filter == 1)
                <div class="card-header">
                    <h5>Report By Student <span class="badge bg-label-primary">{{ $from_date }} -
                                {{ $to_date }}</span></h5>
                </div>
                @include('management.views.salary_class_report.bystudent')
            @endif

            @if ($filter == 3)
                <div class="card-header">
                    <h5>Report By Parent <span class="badge bg-label-primary">{{ $from_date }} -
                                {{ $to_date }}</span></h5>
                </div>
                @include('management.views.salary_class_report.byparent')
            @endif

        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script>
        $(function () {
            $('.select2').select2({
                // multiple: true,
                placeholder: "Select Teacher",
            })
            $('.basicFlatpickr').flatpickr({
                mode: 'range',
                defaultDate: {!! $today !!}
            })

            {{--document.addEventListener("DOMContentLoaded", function() {--}}
            {{--    // Assuming $teachers_selected is a JavaScript array containing the selected teacher IDs--}}
            {{--    @if(isset($teachers_selected))--}}
            {{--    let teachersSelected = @json($teachers_selected);--}}

            {{--    let selectElement = document.getElementById("select_teacher");--}}
            {{--    let options = selectElement.options;--}}

            {{--    let optionsArray = Array.from(options);--}}

            {{--    optionsArray.forEach(function(option) {--}}
            {{--        let optionValue = parseInt(option.value);--}}
            {{--        if (teachersSelected.some(teacher => teacher.id === optionValue)) {--}}
            {{--            console.log(option)--}}
            {{--            option.selected = true;--}}
            {{--        }--}}
            {{--    });--}}
            {{--    @endif--}}

            {{--});--}}


            if ($('#filter').val() == 3) {
                $('#teacher').attr('hidden', true);
            } else {
                $('#teacher').attr('hidden', false);
            }

            $('#filter').on('change', function () {
                if ($(this).val() == 3) {
                    $('#teacher').attr('hidden', true);
                } else {
                    $('#teacher').attr('hidden', false);
                }
            })

        })
    </script>
@endsection
@endpermission
