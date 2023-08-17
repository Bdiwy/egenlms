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

@section('content')


<!-- Hoverable Table rows -->
<div class="card">
    <div class="card-header">
        <h5>Billing Details</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>serial no</th>
                        <th>Month-Year</th>
                        <th>Due Date</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($total_invoice as $item)
                    <tr>
                        <td> {{$item->serial}} </td>
                        <td> {{date('d M, o ',strtotime($item->created_at))}} </td>
                        <td>{{date('d M, o ',strtotime($item->due_date))}}</td>
                        <td>{{$item->type_value}}</td>
                        <td> {{$item->price ." ". $item->currency}} </td>
                        <td>
                            {!! $item->status == '1' ? '<span class="badge bg-success">Paid</span>' : '<span
                                class="badge bg-danger">UnPaid</span>' !!}
                        </td>
                        <td> {!! $item->status == '1' ? : ' <a href="#" type="button"
                                class="btn rounded-pill btn-label-primary">Pay Now</a> ' !!} </td>
                    </tr>
                    @endforeach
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