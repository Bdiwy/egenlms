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

<div class="col-12">

<!-- Hoverable Table rows -->
<div class="card mb-4">
    <div class="row">
        <div class="card-header d-flex" style="justify-content: space-between;">
            <h5>Salary Class Report</h5>
            <div class="btn-group" style="justify-items: space-between;">
                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown"
                    aria-expanded="false" style="margin-right: 10px;">
                    Filter By
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="javascript:void(0);">Student</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0);">Date</a></li>
                </ul>

                <div class="dateRangePicker">
                    <div class="input-group input-daterange" id="bs-datepicker-daterange">
                        <span class="input-group-text">Range</span>
                        <input type="date" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div>
            <label for="defaultFormControlInput" class="form-label">Teacher Name</label>
            <select class="form-select" id="exampleFormControlSelect1" aria-label="Default select example">
                @foreach ($teachers as $item)


                <option value="1"> {{$item->first_name ." ". $item->last_name}} </option>
                @endforeach
            </select>
        </div>
    </div>
    <button type="button" class="btn btn-primary col-md-1 mb-2 ms-2">Submit</button>
</div>



<div class="card ">
    <div class="card-header">
        <h5>By Student</h5>

    </div>
    @include('management.views.salary_class_report.bystudent')
</div>


<div class="card d-none">
    <div class="card-header">
        <h5>By Date</h5>

    </div>
    @include('management.views.salary_class_report.bydate')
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
        mode: 'range',
    })
})
</script>
@endsection