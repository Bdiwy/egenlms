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


<!-- Hoverable Table rows -->
<div class="card">
    <h5 class="card-header">Today's Classes
        For: <small>( {{ date('d-m-Y') }} )</small>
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