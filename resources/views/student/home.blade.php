@extends('student.layouts.app')

@php
use Carbon\Carbon;
@endphp

@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">

@endsection

@section('title', 'Student Home')


@section('content')

<!-- Hoverable Table rows -->
<div class="card">
    <div class="card-header">
        <h5 class="demo-inline-spacing">Subscription: 10H / Remaining: 5H</h5>
        <h5 class="demo-inline-spacing">Today's Classes</h5>
        <div class="btn-group col-3">
            <span class="input-group-text">Date</span>
            <input type="text" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control"
                onchange="this.form.submit()">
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
                        <th>Course Detials</th>
                        <th>Progress</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <tr>
                        <td>2:00 PM</td>
                        <td>Mohammad Fareed</td>
                        <td>Mohammad Fareed</td>
                        <td>Arabic Language Course</td>
                        <td><a href="#" title="View Notes">View</a></td>
                        <td><span class="badge bg-label-primary me-1">Regular (Pending)</span></td>
                        <td>
                            <button type="button" class="btn btn-success">Enter</button>
                            <button type="button" class="btn btn-warning">Cancel</button>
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