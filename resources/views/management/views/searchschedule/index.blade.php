@extends('management.layouts.app')

@php
$counter = 1;
use App\Models\Country;

@endphp

@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css')}}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css')}}" />


@endsection

@section('content')

<div class="col-12">

    <div class="card">
        <div class="card-header">
            <h6>Search Schedule <p class="text-muted"> <small>Search for an available & specific time among the
                        teacher's timetable</small> </p>
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-2 col-12 mb-4">
                    <label for="timepicker-basic" class="form-label">From</label>
                    <input type="text" id="timepicker-basic" placeholder="HH:MMam"
                        class="form-control ui-timepicker-input" autocomplete="off">
                </div>
                <div class="col-md-2 col-12 mb-4">
                    <label for="timepicker-basic" class="form-label">To</label>
                    <input type="text" id="timepicker-basic" placeholder="HH:MMam"
                        class="form-control ui-timepicker-input" autocomplete="off">
                </div>

                <div class="btn-group col-md-2 col-12" style="display: inline-block; padding-top:25px">
                    <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Gender
                    </button>
                    <ul class="dropdown-menu" style="">
                        <li><a class="dropdown-item" href="javascript:void(0);">Male</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0);">Female</a></li>
                    </ul>
                </div>
            </div>
            <div class="button">
                <button type="button" class="btn btn-success">Search</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('storage/assets/js/sweetalert.js')}}"></script>
<script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js')}}"></script>
<script src="{{ asset('storage/assets/js/forms-pickers.js')}}"></script>