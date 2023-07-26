@php
$headers = [
$resource['header'] => '#'
];
@endphp
@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/card-analytics.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/fonts/fontawesome.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">

@endsection
@section('title', "Dashboard")

@section('content')


<div class="col-md-6">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <div>
                <h5 class="card-title mb-0">Regular Classes Report</h5>

            </div>
        </div>
        <div class="card-body">
            <div class="report-list">
                <div class="row">
                    <div class="col-md-4">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-solid fa-sitemap fa-xl"
                                        style="color: #38ff74;"></i>

                                </div>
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
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-user fa-xl"
                                        style="color: #efe834;"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Student Cancel</span>
                                        <h5 class="mb-0">20</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-user fa-xl"
                                        style="color: #e1624c;"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Student Absent</span>
                                        <h5 class="mb-0">50</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-circle-check fa-xl"
                                        style="color: #38ff74;"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Attended</span>
                                        <h5 class="mb-0">200</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-user fa-xl"
                                        style="color: #efe834;"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Teacher Cancel</span>
                                        <h5 class="mb-0">15</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-user fa-xl"
                                        style="color: #e1624c;"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Teacher Absent</span>
                                        <h5 class="mb-0">20</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-arrow-rotate-right fa-xl" style="color: #94a1b8;"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Remaining</span>
                                        <h5 class="mb-0">50</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-user fa-xl"
                                        style="color: #efe834;"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Admin Cancel</span>
                                        <h5 class="mb-0">150</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-solid fa-calendar-check fa-xl"
                                        style="color: #38ff74;"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Rescheduled To</span>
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
<div class="col-md-6">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <div>
                <h5 class="card-title mb-0">Trial Classes Report</h5>

            </div>

        </div>
        <div class="card-body">
            <div class="report-list">
                <div class="row">
                    <div class="col-md-4">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-solid fa-sitemap fa-xl"
                                        style="color: #38ff74;"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Trials</span>
                                        <h5 class="mb-0">200</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-user fa-xl"
                                        style="color: #efe834;"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Student Cancel</span>
                                        <h5 class="mb-0">150</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-user fa-xl"
                                        style="color: #e1624c;"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Student Absent</span>
                                        <h5 class="mb-0">50</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-circle-check fa-xl"
                                        style="color: #38ff74;"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Attended</span>
                                        <h5 class="mb-0">200</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-user fa-xl"
                                        style="color: #efe834;"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Teacher Cancel</span>
                                        <h5 class="mb-0">150</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-user fa-xl"
                                        style="color: #e1624c;"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Teacher Absent</span>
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
                                        class="fa-solid fa-arrow-rotate-right fa-xl" style="color: #94a1b8;"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Remaining</span>
                                        <h5 class="mb-0">200</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-user fa-xl"
                                        style="color: #efe834;"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Admin Cancel</span>
                                        <h5 class="mb-0">150</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-solid fa-rotate-left fa-xl"
                                        style="color: #38ff74;"></i>

                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Returned Today</span>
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

<!-- Tools -->
<div class="mt-4">
    <div class="card">
        {{-- <div class="card-header"> </div> --}}
        <div class="card-body">
            <div class="dateRangePicker">
                <div class="input-group input-daterange" id="bs-datepicker-daterange"
                    style="justify-content: space-between;">
                    <div class="btn-group">
                        <span class="input-group-text">From</span>
                        <input type="date" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control">

                        <span class="input-group-text">To</span>
                        <input type="date" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control">
                    </div>
                    <div class="group">
                        <button type="button" class="btn btn-outline-primary">Search</button>

                        <button type="button" class="btn btn-outline-success dropdown-toggle"
                            data-bs-toggle="dropdown">
                            View
                        </button>
                        <ul class="dropdown-menu" data-popper-placement="top-start">
                            <li><a class="dropdown-item" href="javascript:void(0);">20</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0);">50</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0);">100</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0);">150</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0);">200</a></li>
                        </ul>

                        <button type="button" class="btn btn-outline-success dropdown-toggle"
                        data-bs-toggle="dropdown">
                        Teacher
                    </button>
                    <ul class="dropdown-menu" data-popper-placement="top-start">
                        <li><a class="dropdown-item" href="javascript:void(0);">Sayed Khaled</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0);">Fareed</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0);">Khaled</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0);">Omar</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0);">Osama</a></li>
                    </ul>
                    </div>
                </div>
            </div>

        </div>


    </div>
</div>
<!-- /Tools -->

<div class="col-12 mt-4">




    <!-- Hoverable Table rows -->
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <div>
                <h5 class="card-title mb-0">Classes Today</h5>
                <small class="card-subtitle">Classes for {{ date('Y-m-d') }}</small>
            </div>

        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Class Time</th>
                        <th>Student Name</th>
                        <th>Teacher Name</th>
                        <th>Course Details</th>
                        <th>Subscription</th>
                        <th>Class Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <tr>
                        <td>2:00 PM</td>
                        <td><a href="#">Ali Mohammad</a>
                            <p><small>12:00 PM</small></p>
                        </td>
                        <td><a href="#">Mohammad Fareed</a>
                            <p><small>12:00 PM</small></p>
                        </td>
                        <td>Arabic Language Course <a href="#">(view)</a>
                            <p><small>(30)</small></p>
                        </td>
                        <td>
                            <p class="badge bg-success">8 H</p>
                        </td>
                        <td><span class="badge bg-primary">Pending</span>
                            <p><small><a href="#">Show Details</a></small></p>
                        </td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-revision'></i>
                                        Reverse Action</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-check'></i>
                                        Mark as Attended</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-x'></i>
                                        Cancel Class</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i
                                            class="bx bx-edit-alt me-1"></i>
                                        Edit Class</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-door-open'></i>
                                        Enter Class</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bxs-send'></i>
                                        Send Teacher Login</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bxs-send'></i>
                                        Send Student Login</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>2:00 PM</td>
                        <td><a href="#">Ali Mohammad</a>
                            <p><small>12:00 PM</small></p>
                        </td>
                        <td><a href="#">Mohammad Fareed</a>
                            <p><small>12:00 PM</small></p>
                        </td>
                        <td>Arabic Language Course <a href="#">(view)</a>
                            <p><small>(30)</small></p>
                        </td>
                        <td>
                            <p class="badge bg-success">8 H</p>
                        </td>
                        <td><span class="badge bg-primary">Pending</span>
                            <p><small><a href="#">Show Details</a></small></p>
                        </td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-revision'></i>
                                        Reverse Action</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-check'></i>
                                        Mark as Attended</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-x'></i>
                                        Cancel Class</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i
                                            class="bx bx-edit-alt me-1"></i>
                                        Edit Class</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-door-open'></i>
                                        Enter Class</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bxs-send'></i>
                                        Send Teacher Login</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bxs-send'></i>
                                        Send Student Login</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>2:00 PM</td>
                        <td><a href="#">Ali Mohammad</a>
                            <p><small>12:00 PM</small></p>
                        </td>
                        <td><a href="#">Mohammad Fareed</a>
                            <p><small>12:00 PM</small></p>
                        </td>
                        <td>Arabic Language Course <a href="#">(view)</a>
                            <p><small>(30)</small></p>
                        </td>
                        <td>
                            <p class="badge bg-success">8 H</p>
                        </td>
                        <td><span class="badge bg-primary">Pending</span>
                            <p><small><a href="#">Show Details</a></small></p>
                        </td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-revision'></i>
                                        Reverse Action</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-check'></i>
                                        Mark as Attended</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-x'></i>
                                        Cancel Class</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i
                                            class="bx bx-edit-alt me-1"></i>
                                        Edit Class</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-door-open'></i>
                                        Enter Class</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bxs-send'></i>
                                        Send Teacher Login</a>
                                    <a class="dropdown-item" href="javascript:void(0);"><i class='bx bxs-send'></i>
                                        Send Student Login</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <!--/ Hoverable Table rows -->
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
        // mode: 'date',
    })
})
</script>
@endsection