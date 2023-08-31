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
    <form action="{{ route('management.update.result') }}" target="'_blank'">
    <div class="row">
        <div class="card-header d-flex" style="justify-content: space-between;">
            <h5>Salary Class Report</h5>
            <div class="btn-group" style="justify-items: space-between;">
                <div class="group col-3">

                    <select class="form-select col-3" name="filter" aria-label="Default select example">
                            <option value="1">  Student </option>
                             <option value="2"> Date   </option>
                      </select>
                </div>


                <div class="dateRangePicker">
                    <div class="input-group input-daterange" id="bs-datepicker-daterange">
                        <span class="input-group-text">Range</span>
                        <input type="date" name="date_range" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">

        <div class="group col-3">
            <select class="form-select col-3" name="teacher_id" aria-label="Default select example">
                <option value="">Select Teacher</option>

                @foreach ($teachers as $teacher)
                    <option
                    @if (request()->has('teacher_id') && request()->teacher_id==$teacher->id)
                        selected
                    @endif
                     value="{{ $teacher->id }}">{{$teacher->first_name.' '.$teacher->last_name}}</option>
                @endforeach
              </select>
        </div>

    <button type="submit" class="btn btn-primary col-md-1 mb-2 ms-2">Submit</button>
</div>

</form>

    </div>
<div class="card ">

    <div class="card-header" >
        <h5>By Date</h5>
    </div>
    @include('management.views.salary_class_report.bydate')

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
