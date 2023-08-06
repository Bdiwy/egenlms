@php
$headers = [
$resource['header'] => '#'
];
@endphp
@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/apex-charts/apex-charts.css') }}">
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">

<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/card-analytics.css') }}">

@endsection

@section('title', "Reports")

@section('content')



<div class="card mb-4">
    <div class="card-widget-separator-wrapper">
        <div class="card-body card-widget-separator">
            <div class="row gy-4 gy-sm-1">
                <div class="col-sm-6 col-lg-3">
                    <div class="d-flex justify-content-between align-items-start card-widget-1 border-end pb-3 pb-sm-0">
                        <div>
                            <h3 class="mb-1">1000</h3>
                            <p class="mb-0">Total Active Families</p>
                        </div>
                        <span class="badge bg-label-secondary rounded p-2 me-sm-4">
                            <i class="fa-solid fa-circle-exclamation"></i>
                        </span>
                    </div>
                    <hr class="d-none d-sm-block d-lg-none me-4" />
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="d-flex justify-content-between align-items-start card-widget-2 border-end pb-3 pb-sm-0">
                        <div>
                            <h3 class="mb-1">165</h3>
                            <p class="mb-0">Total Active Students</p>
                        </div>
                        <span class="badge bg-label-secondary rounded p-2 me-lg-4">
                            <i class="fa-solid fa-circle-exclamation"></i>
                        </span>
                    </div>
                    <hr class="d-none d-sm-block d-lg-none" />
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="d-flex justify-content-between align-items-start border-end pb-3 pb-sm-0 card-widget-3">
                        <div>
                            <h3 class="mb-1">2.46k</h3>
                            <p class="mb-0">Total Stopped Families</p>
                        </div>
                        <span class="badge bg-label-secondary rounded p-2 me-sm-4">
                            <i class="fa-solid fa-circle-exclamation"></i>
                        </span>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h3 class="mb-1">876</h3>
                            <p class="mb-0">Total Stopped Students</p>
                        </div>
                        <span class="badge bg-label-secondary rounded p-2">
                            <i class="fa-solid fa-circle-exclamation"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <h6>Date Range</h6>
    <div class="dateRangePicker col-md-4 mb-4">
        <div class="input-daterange d-flex" id="bs-datepicker-daterange">
            <input type="date" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control">
            <button type="button" class="btn btn-primary ms-4">Submit</button>
        </div>
    </div>
</div>

<div class="col-md-12 d-flex mb-4">

    <div class="card col-md-6">
        <div class="card-header">
            <h6>New Requests</h6>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Total Requests</span>
                                            <h5 class="mb-0">1000</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Trial</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Pending</span>
                                            <h5 class="mb-0">24</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Booked & Paid</span>
                                            <h5 class="mb-0">50</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Booked & UnPaid</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Archive</span>
                                            <h5 class="mb-0">24</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card col-md-4 ms-1">
        <div class="card-header">
            <h6>Stopped</h6>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Total Stopped</span>
                                            <h5 class="mb-0">1000</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Returned</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Susbended Families</span>
                                            <h5 class="mb-0">54</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card col-md-2 ms-1">
        <div class="card-header">
            <h6>Growth Percentage</h6>
        </div>
        <div class="card-body">
            <div id="growthChart"></div>
            <div class="text-center fw-medium pt-3 mb-2">78% Company Growth</div>
        </div>
    </div>
</div>

<div class="col-md-12 d-flex mb-4">
    <div class="card col-md-6">
        <div class="card-header">
            <h6>Regular Classes</h6>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Total Classes</span>
                                            <h5 class="mb-0">1000</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Attended</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Student Cancel</span>
                                            <h5 class="mb-0">24</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Teacher Cancel</span>
                                            <h5 class="mb-0">50</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Admin Cancel</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Student Absent</span>
                                            <h5 class="mb-0">24</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Teacher Absent</span>
                                            <h5 class="mb-0">50</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Rescheduled To</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Make-up</span>
                                            <h5 class="mb-0">24</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card col-md-6 ms-1">
        <div class="card-header">
            <h6>Trial Classes</h6>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Total Trials</span>
                                            <h5 class="mb-0">1000</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Attended</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Student Cancel</span>
                                            <h5 class="mb-0">54</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Teacher Cancel</span>
                                            <h5 class="mb-0">1000</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Student Absent</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Teacher Absent</span>
                                            <h5 class="mb-0">54</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
</div>

<div class="col-md-12 d-flex mb-4">
    <div class="card col-md-6">
        <div class="card-header">
            <h6>Regular Classes/Hours</h6>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Total Hours</span>
                                            <h5 class="mb-0">1000</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Attended Hours</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Student Cancel Hours</span>
                                            <h5 class="mb-0">24</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Teacher Cancel Hours</span>
                                            <h5 class="mb-0">50</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Admin Cancel Hours</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Student Absent Hours</span>
                                            <h5 class="mb-0">24</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Teacher Absent Hours</span>
                                            <h5 class="mb-0">50</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Rescheduled To Hours</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Make-up Hours</span>
                                            <h5 class="mb-0">24</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card col-md-6 ms-1">
        <div class="card-header">
            <h6>Trial Classes/Hours</h6>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Total Trials Hours</span>
                                            <h5 class="mb-0">1000</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Attended Hours</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Student Cancel Hours</span>
                                            <h5 class="mb-0">54</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Teacher Cancel Hours</span>
                                            <h5 class="mb-0">1000</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Student Absent Hours</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Teacher Absent Hours</span>
                                            <h5 class="mb-0">54</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
</div>


<div class="col-md-12 d-flex">
    <div class="card col-md-6">
        <div class="card-header">
            <h6>Invoices</h6>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Total Invoices</span>
                                            <h5 class="mb-0">1000</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Paid</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>UnPaid</span>
                                            <h5 class="mb-0">24</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Amount</span>
                                            <h5 class="mb-0">50</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Admin Cancel Hours</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Student Absent Hours</span>
                                            <h5 class="mb-0">24</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Teacher Absent Hours</span>
                                            <h5 class="mb-0">50</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Rescheduled To Hours</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Make-up Hours</span>
                                            <h5 class="mb-0">24</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card col-md-6 ms-1">
        <div class="card-header">
            <h6>Trial Classes/Hours</h6>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Total Trials Hours</span>
                                            <h5 class="mb-0">1000</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Attended Hours</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Student Cancel Hours</span>
                                            <h5 class="mb-0">54</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="report-list">
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Teacher Cancel Hours</span>
                                            <h5 class="mb-0">1000</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Student Absent Hours</span>
                                            <h5 class="mb-0">21</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Teacher Absent Hours</span>
                                            <h5 class="mb-0">54</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
</div>

@endsection


@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>

<!-- Vendors JS -->
<script src="{{ asset('storage/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>

<!-- Main JS -->
<script src="{{ asset('storage/assets/js/main.js') }}"></script>

<!-- Page JS -->
<script src="{{ asset('storage/assets/js/ui-cards-analytics.js') }}"></script>


<script>
$(function() {

    $('.basicFlatpickr').flatpickr({
        mode: 'range',
    })
})
</script>
@endsection