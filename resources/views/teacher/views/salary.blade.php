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
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Month-Year</th>
                                <th>Cash number</th>
                                <th>Fixed</th>
                                <th>Class</th>
                                <th>Hours</th>
                                <th>Gift</th>
                                <th>Fine</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            {{-- <tr>
                            <td>July-2023</td>
                            <td>1500</td>
                            <td>50</td>
                            <td>60</td>
                            <td>0</td>
                            <td>0</td>
                            <td>2100</td>
                            <td><span class="badge bg-label-success">Paid</span></td>
                        </tr> --}}
                            @foreach ($data as $teacher_salary)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ date('F Y  ', strtotime($teacher_salary->from_date)) }}</td>
                                    <td>{{ $teacher_salary->cash_number ?? '--' }}</td>
                                    <td>{{ $teacher_salary->fixed }}</td>
                                    <td>{{ $teacher_salary->total_hours }}</td>
                                    <td>{{ $teacher_salary->classes_number }}</td>
                                    <td>{{ $teacher_salary->fine }}</td>
                                    <td>{{ $teacher_salary->gift }}</td>

                                    <td>
                                        {{ $teacher_salary->total_salary_amount }}
                                        {{ $teacher_salary->teacher->currency }} </td>

                                    <td>
                                        @if ($teacher_salary->status == 0)
                                            <span class="badge bg-label-info">Pendding</span>
                                        @elseif($teacher_salary->status == 1)
                                            <span class="badge bg-label-success">Paid</span>
                                        @endif
                                        {{-- <span class="badge bg-success">Sent</span> --}}
                                    </td>
                                    <td>
                                        <a class="btn btn-label-primary" href="{{ route('teacher.salary.details', base64_encode($teacher_salary->id)) }}">
                                            <i class="fa-regular fa-eye me-1"></i> Show salary details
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
