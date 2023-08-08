@php
    $headers = [
    $resource['header'] => '#'
    ];
@endphp
@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/apex-charts/apex-charts.css') }}">
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.css') }}">
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">

<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/css/pages/card-analytics.css') }}">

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
    <h5>Date Range</h5>
    <div class="dateRangePicker col-md-4 mb-4">
        <div class="input-daterange d-flex" id="bs-datepicker-daterange">
            <input type="date" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control">
            <button type="button" class="btn btn-primary ms-4">Submit</button>
        </div>
    </div>
</div>

<div class="col-md-12 d-flex mb-4">
    <div class="card col-md-12">
        <div class="card-header">
            <div>
                <h5 class="card-title mb-0">New Requests</h5>
            </div>
        </div>
        <div class="card-body">
            <div class="report-list">
                <div class="row">
                    <div class="col-md-2">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2">
                                    <i class="fa-solid fa-network-wired fa-xl text-primary"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Total Request</span>
                                        <h5 class="mb-0">1000</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <div class="col-md-2">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-star fa-xl text-success"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>On Trial</span>
                                        <h5 class="mb-0">150</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <div class="col-md-2">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-handshake fa-xl text-success"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Booked & Paid</span>
                                        <h5 class="mb-0">200</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
    
                    </div>
    
                    <div class="col-md-2">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-handshake fa-xl text-warning"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Booked & UnPaid</span>
                                        <h5 class="mb-0">50</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <div class="col-md-2">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-question fa-xl text-dark"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Pending</span>
                                        <h5 class="mb-0">150</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <div class="col-md-2">
                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-box-archive text-dark fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Archive</span>
                                        <h5 class="mb-0">50</h5>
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
            <div>
                <h5 class="card-title mb-0">Regular Classes</h5>
            </div>
        </div>
        <div class="card-body">
            <div class="report-list">
                <div class="row">
                    <div class="col-md-4">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2">
                                    <i class="fa-solid fa-network-wired fa-xl text-primary"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Classes</span>
                                        <h5 class="mb-0">600</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user fa-xl text-warning"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Student Cancel</span>
                                        <h5 class="mb-0">47</h5>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user fa-xl text-warning"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Teacher Cancel</span>
                                        <h5 class="mb-0">11</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user fa-xl text-warning"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Admin Cancel</span>
                                        <h5 class="mb-0">4</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-circle-check fa-xl text-success"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Attended</span>
                                        <h5 class="mb-0">50</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2">
                                    <i class="fa-regular fa-user fa-xl text-danger"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Student Absent</span>
                                        <h5 class="mb-0">6</h5>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user fa-xl text-danger"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Teacher Absent</span>
                                        <h5 class="mb-0">1</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-network-wired fa-xl text-danger"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Unpaid class</span>
                                        <h5 class="mb-0">56</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-4">

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2">
                                    <i class="fa-solid fa-question fa-xl text-dark"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Pending</span>
                                        <h5 class="mb-0">30</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-clock-rotate-left fa-xl text-dark"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Rescheduled To</span>
                                        <h5 class="mb-0">52</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="report-list-item rounded-2 mb-3 ">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-thumbs-up fa-xl text-success"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Make-up</span>
                                        <h5 class="mb-0">12</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-rotate-left fa-xl text-success"></i>

                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Returned</span>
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

    <div class="card col-md-4 ms-1">
        <div class="card-header">
            <div>
                <h5 class="card-title mb-0">Trial Classes</h5>
            </div>
        </div>
        <div class="card-body">
            <div class="report-list">
                <div class="row">
                    <div class="col-md-6">

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-network-wired fa-xl text-primary"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Trials</span>
                                        <h5 class="mb-0">51</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user fa-xl text-warning"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Student Cancel</span>
                                        <h5 class="mb-0">0</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user fa-xl text-warning"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Teacher Cancel</span>
                                        <h5 class="mb-0">10</h5>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user fa-xl text-warning"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Admin Cancel</span>
                                        <h5 class="mb-0">21</h5>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="col-md-6">


                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-circle-check fa-xl text-success"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Attended</span>
                                        <h5 class="mb-0">85</h5>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-question fa-xl text-dark"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Pending</span>
                                        <h5 class="mb-0">745</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user fa-xl text-danger"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Student Absent</span>
                                        <h5 class="mb-0">55</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user fa-xl text-danger"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Teacher Absent</span>
                                        <h5 class="mb-0">22</h5>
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
            <div>
                <h5 class="card-title mb-0">Stopped</h5>
            </div>
        </div>
        <div class="card-body">
            <div class="report-list">
                <div class="row">
                    <div class="col-md-12">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2">
                                    <i class="fa-solid fa-users text-danger fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Stopped</span>
                                        <h5 class="mb-0">1000</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-rotate-left text-success fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Returned</span>
                                        <h5 class="mb-0">150</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-users text-warning fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Suspended</span>
                                        <h5 class="mb-0">150</h5>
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

{{-- <div class="col-md-12 d-flex mb-4">
    <div class="card col-md-6">
        <div class="card-header">
            <div>
                <h5 class="card-title mb-0">Regular Classes / Hours</h5>
            </div>
        </div>
        <div class="card-body">
            <div class="report-list">
                <div class="row">
                    <div class="col-md-4">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2">
                                    <i class="fa-brands fa-leanpub text-primary fa-xl"></i>
                                </div>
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
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user text-warning fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Teacher Cancel</span>
                                        <h5 class="mb-0">200</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user text-warning fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Student Cancel</span>
                                        <h5 class="mb-0">150</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">



                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-circle-check text-success fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Attended</span>
                                        <h5 class="mb-0">150</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user text-warning fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Admin Cancel</span>
                                        <h5 class="mb-0">50</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user text-danger fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Studet Absent</span>
                                        <h5 class="mb-0">50</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user text-danger fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Teacher Absent</span>
                                        <h5 class="mb-0">200</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-clock text-warning fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Rescheduled To</span>
                                        <h5 class="mb-0">50</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-calendar-check text-success fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Make-Up</span>
                                        <h5 class="mb-0">50</h5>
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
            <div>
                <h5 class="card-title mb-0">Trial Classes / Hours</h5>
            </div>
        </div>
        <div class="card-body">
            <div class="report-list">
                <div class="row">
                    <div class="col-md-6">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2">
                                    <i class="fa-brands fa-leanpub text-primary fa-xl"></i>
                                </div>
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
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user text-warning fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Teacher Cancel</span>
                                        <h5 class="mb-0">200</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user text-warning fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Student Cancel</span>
                                        <h5 class="mb-0">150</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-circle-check text-success fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Attended</span>
                                        <h5 class="mb-0">150</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user text-danger fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Teacher Absent</span>
                                        <h5 class="mb-0">50</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-regular fa-user text-danger fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Studet Absent</span>
                                        <h5 class="mb-0">50</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div> --}}

<div class="col-md-10 d-flex">
    <div class="card col-md-12">
        <div class="card-header">
            <div>
                <h5 class="card-title mb-0">Income Currencies</h5>
            </div>
        </div>
        <div class="card-body">
            <div class="report-list">
                <div class="row">
                    <div class="col-md-4">

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2">
                                    <i class="fa-solid fa-dollar-sign text-primary fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>USD <small>(United State Dollar)</small></span>
                                        <h5 class="mb-0">1000</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-euro-sign text-primary fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>EUR <small>(Euro)</small></span>
                                        <h5 class="mb-0">150</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-coins text-primary fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>AED <small>(United Arab Emirates Dirham)</small></span>
                                        <h5 class="mb-0">150</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-dollar-sign text-primary fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>AUD <small>(Australian Dollar)</small></span>
                                        <h5 class="mb-0">200</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-sterling-sign text-primary fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>GBP <small>(British Pound)</small></span>
                                        <h5 class="mb-0">50</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-coins text-primary fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>QR <small>(Qatari Rial)</small></span>
                                        <h5 class="mb-0">50</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-dollar-sign text-primary fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>CAD <small>(Canadian Dollar)</small></span>
                                        <h5 class="mb-0">200</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-coins text-primary fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>KD <small>(Kuwaiti Dinar)</small></span>
                                        <h5 class="mb-0">200</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-coins text-primary fa-xl"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>EGP <small>(Egyptian Pound)</small></span>
                                        <h5 class="mb-0">200</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 d-flex ms-4">
        <div class="card col-md-7">
            <div class="card-header">
                <div>
                    <h5 class="card-title mb-0">Invoices</h5>
                </div>
            </div>
            <div class="card-body">
                <div class="report-list">
                    <div class="row">
                        <div class="col-md-12">


                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="report-list-icon shadow-sm me-2">
                                        <i class="fa-solid fa-file-invoice-dollar text-primary fa-xl"></i>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Total</span>
                                            <h5 class="mb-0">1000</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="report-list-icon shadow-sm me-2"><i
                                            class="fa-solid fa-file-invoice-dollar text-success fa-xl"></i>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>Paid</span>
                                            <h5 class="mb-0">150</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="report-list-item rounded-2 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="report-list-icon shadow-sm me-2"><i
                                            class="fa-solid fa-file-invoice-dollar text-warning fa-xl"></i>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                        <div class="d-flex flex-column">
                                            <span>UnPaid</span>
                                            <h5 class="mb-0">150</h5>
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
<script
    src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}">
</script>
<script
    src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}">
</script>
<script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>

<!-- Vendors JS -->
<script src="{{ asset('storage/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>

<!-- Main JS -->
<script src="{{ asset('storage/assets/js/main.js') }}"></script>
<!-- Page JS -->
<script src="{{ asset('storage/assets/js/ui-cards-analytics.js') }}"></script>


<script>
    $(function () {

        $('.basicFlatpickr').flatpickr({
            mode: 'range',
        })
    })

</script>
@endsection
