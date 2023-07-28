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


@section('title', 'Student Billings')


@section('content')


<!-- Hoverable Table rows -->
<div class="card">
    <div class="card-header">
        <h5 class="demo-inline-spacing">Billing Detials For:
        </h5>
        <div class="btn-group col-2">
            <input type="text" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control"
                onchange="this.form.submit()">
        </div>
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Month-Year</th>
                    <th>Created at</th>
                    <th>Due Date</th>
                    <th>Paid Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                <tr>
                    <td>July-2023</td>
                    <td>Thursday, July 20, 2023
                    </td>
                    <td>Thursday, July 20, 2023
                    </td>
                    <td>Thursday, July 20, 2023
                    </td>
                    <td>0</td>
                    <td><span class="badge bg-success">Paid</span></td>
                </tr>
                <tr>
                    <td>July-2023</td>
                    <td>Thursday, July 20, 2023
                    </td>
                    <td>Thursday, July 20, 2023
                    </td>
                    <td>Thursday, July 20, 2023
                    </td>
                    <td>0</td>
                    <td> <a href="#" title="Pay Now"> <span class="badge bg-danger">Unpaid</span></a></td>
                </tr>
            </tbody>
        </table>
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

    $('.basicFlatpickr').flatpickr({})
})
</script>
@endsection