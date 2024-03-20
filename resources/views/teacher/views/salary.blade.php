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
    <!-- Hoverable Table rows -->

    <div class="col-12">
        <div class="card">
            <div class="card-header ">
                <div class="row">
                    <div class="col-md-6"><h5>Salary</h5></div>
                    <div class="col-md-4 offset-md-2 text-end">
                        <div class="input-group">
                        <div class="input-group-text"> Date </div>
                        <input type="date" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control flatpickr-input">
                        <a href="#" type="button" class="btn btn-label-primary">Search</a>
                    </div>
                    </div>
                </div>
                    
            </div>
            <div class="card-body">
                <div class="card-body" style="font-size:12px">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Cash Number</th>
                                        <th>Fixed</th>
                                        <th>Attended</th>
                                        <th title="Student Absent">Student Absent</th>
                                        <th title="Teacher Absent">Teacher Absent</th>
                                        <th>Trials Attended</th>
                                        <th title="Trials Student Absent">Trail Student Absent</th>
                                        <th title="Trials Teacher Absent">Trail Teacher Absent</th>
                                        <th>Fine</th>
                                        <th>Gift</th>
                                        <th>TOTAL</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    @foreach ($data as $teacher_salary)
                                        <tr>
                                            <td>{{ $counter++ }}</td>
                                            <td>{{ $teacher_salary->cash_number }}</td>
                                            <td>{{ $teacher_salary->fixed }}</td>

                                            <td class="text-success">
                                                ({{ $teacher_salary->attended_number }})
                                                {{ convertFloatToHours($teacher_salary->attended_hours) }}
                                            </td>
                                            <td class="text-success">
                                                ({{ $teacher_salary->student_absent_number }})
                                                {{ convertFloatToHours($teacher_salary->student_absent_hours) }}
                                            </td>
                                            <td class="text-danger">
                                                ({{ $teacher_salary->teacher_absent_number }})
                                                {{ convertFloatToHours($teacher_salary->teacher_absent_hours) }}
                                            </td>
                                            <td class="text-success">
                                                ({{ $teacher_salary->attended_number_trial }})
                                                {{ convertFloatToHours($teacher_salary->attended_hours_trial) }}
                                            </td>
                                            <td class="text-success">
                                                ({{ $teacher_salary->student_absent_number_trial }})
                                                {{ convertFloatToHours($teacher_salary->student_absent_hours_trial) }}
                                            </td>
                                            <td class="text-danger">
                                                ({{ $teacher_salary->teacher_absent_number_trial }})
                                                {{ convertFloatToHours($teacher_salary->teacher_absent_hours_trial) }}
                                            </td>
                                            <td class="text-danger">{{ $teacher_salary->fine }}</td>
                                            <td class="text-success">{{ $teacher_salary->gift }}</td>

                                            <td class="text-nowrap">

                                                <div>
                                                    ({{ $teacher_salary->total_number_sessions }})
                                                    {{ convertFloatToHours($teacher_salary->total_paied_hours) }}
                                                </div>
                                                <div>
                                                    {{ $teacher_salary->total_paied_hours * $teacher_salary->teacher->hour_rate + $teacher_salary->gift + $teacher_salary->fixed - $teacher_salary->fine }}
                                                    {{ $teacher_salary->teacher->currency }}
                                                </div>
                                            </td>

                                            <td>
                                                @if ($teacher_salary->status == 0)
                                                    <span class="badge bg-label-info" title="Pendding"><i
                                                            class="fa-regular fa-clock"></i></span>
                                                @elseif($teacher_salary->status == 1)
                                                    <span class="badge bg-label-success" title="Paied"><i
                                                            class="fa-regular fa-circle-check"></i></span>
                                                @endif
                                                <a class="badge bg-label-primary ms-1" href="{{ route('teacher.salary.details', base64_encode($teacher_salary->id)) }}">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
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
                // mode: 'date',
            })
        })
    </script>
@endsection
