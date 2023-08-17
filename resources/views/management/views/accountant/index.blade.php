@extends('management.layouts.app')

@php
$counter = 1;
@endphp

@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/card-analytics.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css') }}">
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
@endsection


@section('content')

<div class="col-12">

<div class="card mb-4">
    @include('management.views.accountant.header')
</div>

<ul class="nav nav-pills flex-column flex-md-row mb-3">
    <li class="nav-item">
        <a class="nav-link active" href="{{route('management.agenda.income')}}"><i
                class="menu-icon fa-regular fa-circle-down fa-lg"></i></i>Income Transactions</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{route('management.agenda.foreign')}}"><i
                class="menu-icon fa-regular fa-circle-up fa-lg"></i>Outcome Transactions</a>
    </li>
</ul>


<div class="card">
    <div class="card-header">
        <div class="nav-bar d-flex justify-content-between">
            <div class="group">
                <div class="input-group mb-4 ">
                    <div class="input-group-text"> From </div>
                    <input type="text" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control flatpickr-input"
                        readonly="readonly">
                    <div class="input-group-text"> To </div>
                    <input type="text" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control flatpickr-input"
                        readonly="readonly">
                </div>
            </div>
            <div class="group">
                <div class="btn-group">
                    <button type="button" class="btn btn-label-primary dropdown-toggle" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <span><i class="bx bx-export me-sm-1"></i></span>
                        Export
                    </button>
                    <ul class="dropdown-menu" style="">
                        <li><a class="dropdown-item" href="javascript:void(0);"> <span><i
                                        class="bx bxs-file-export me-1"></i></span>Excel</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0);"> <span><i
                                        class="bx bxs-file-pdf me-1"></i></span>PDF</a></li>
                    </ul>
                </div>
                <button type="button" id="#add-new-record" class="dt-button create-new btn btn-primary">Add
                    Transaction</button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="card-datatable table-responsive">
            <table class="datatables-basic table border-top">
                <thead>
                    <tr>
                        {{-- <th></th> --}}
                        {{-- <th></th> --}}
                        <th>#</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Basic</th>
                        <th>Additional</th>
                        <th>Taxes</th>
                        <th>Total</th>
                        <th>Currency</th>
                        <th>GateWay</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{$counter++}}</td>
                        <td>Tue, 01/08/2023 - 2:30 PM</td>
                        <td>domain purchase</td>
                        <td>domain purchase for EgenSolve System</td>
                        <td>$100</td>
                        <td>0</td>
                        <td>$20</td>
                        <td>$120</td>
                        <td>USD</td>
                        <td>PayPal</td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="javascript:void(0);"><i
                                            class="bx bx-edit-alt me-1"></i>
                                        Edit</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-1"></i>
                                        Delete</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
@endsection



@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>


{{-- <script src="{{ asset('storage/assets/js/tables-datatables-basic.js') }}"></script> --}}


<script>
$(function() {

    $('.basicFlatpickr').flatpickr({
    })
})
</script>
@endsection