@php
$headers = [
$resource['header'] => '#'
];

$counter = 1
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

@section('title', "New_Request")

@section('content')



<div class="card mb-4">
    <div class="card-header">
        <h5>New Requests</h5>
        <h6>Date Range</h6>
        <div class="dateRangePicker col-md-4 mb-4">
            <div class="input-daterange d-flex" id="bs-datepicker-daterange">
                <input type="date" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control">
                <button type="button" class="btn btn-primary ms-4">Submit</button>
            </div>
        </div>
    </div>
    <div class="card-body">

        <div class="report-list">
            <div class="row">
                <div class="col-md-4">
                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2">
                                <i class="fa-solid fa-users text-primary fa-xl"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Total Request</span>
                                    <h5 class="mb-0">1000</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-solid fa-bookmark text-warning fa-xl"></i>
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

                <div class="col-md-4">
                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-solid fa-award text-success fa-xl"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>On Trial</span>
                                    <h5 class="mb-0">150</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-solid fa-exclamation text-warning fa-xl"></i>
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

                <div class="col-md-4">
                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-solid fa-bookmark text-success fa-xl"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Booked & Paid</span>
                                    <h5 class="mb-0">200</h5>
                                </div>
                            </div>
                        </div>
                    </div>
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


<div class="card">
    <div class="card-header">
        <h6>New Requests</h6>
    </div>

    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Student Name</th>
                  <th>Age</th>
                  <th>Gender</th>
                  <th>City</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Course</th>
                  <th>Note</th>
                  <th>STatus</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody class="table-border-bottom-0">
                <tr>
                  <td> {{$counter++}} </td>
                  <td>Albert Cook</td>
                  <td>30</td>
                  <td>Male</td>
                  <td>UK</td>
                  <td>Albert@gmail.com</td>
                  <td>+4454545</td>
                  <td>Arabic Lang</td>
                  <td>some note text</td>
                  <td><span class="badge bg-primary">Pending</span></td>
                  <td>
                    <div class="dropdown">
                      <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="bx bx-dots-vertical-rounded"></i>
                      </button>
                      <div class="dropdown-menu">
                        <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-user-plus' ></i> Create Account</a>
                        <a class="dropdown-item" href="javascript:void(0);"><i class='bx bxs-user-check' ></i> On Trial</a>
                        <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-check' ></i> Paid</a>
                        <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-x' ></i> UnPaid</a>
                        <a class="dropdown-item" href="javascript:void(0);"><i class='bx bxs-box' ></i> Archive</a>
                        <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-1"></i> Delete</a>
                      </div>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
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