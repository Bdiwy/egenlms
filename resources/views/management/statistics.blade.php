@php
$headers = [
$resource['header'] => '#'
];
@endphp
@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/card-analytics.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/app-logistics-dashboard.css') }}" />

<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">

<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/apex-charts/apex-charts.css') }}" />
<script src="{{ asset('storage/assets/vendor/js/helpers.js') }}"></script>

<script src="{{ asset('storage/assets/vendor/js/template-customizer.js') }}"></script>
<script src="{{ asset('storage/assets/js/config.js') }}"></script>
</head>
</head>


@endsection
@section('title', "Statistics")

@section('content')


{{-- New Requests statistics --}}
<div class="mb-4 col-6">
    <div class="card h-100">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div class="card-title mb-0">
                <h5 class="m-0 me-2">New Requests</h5>
            </div>
            <div class="dateRangePicker">
                <div class="input-group input-daterange" id="bs-datepicker-daterange">
                    <span class="input-group-text">Range</span>
                    <input type="date" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control">
                </div>
            </div>
        </div>
        <div class="card-body" style="position: relative;">
            <div id="shipmentStatisticsChart" style="min-height: 270px;">
                <div id="apexchartsu3mqvhf4" class="apexcharts-canvas apexchartsu3mqvhf4 apexcharts-theme-light">
                </div>
            </div>
        </div>
    </div>
</div>
{{-- END New Requests statistics --}}

<div class="mb-4 col-6">
    <div class="card h-100">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="card-title m-0 me-2">Overview</h5>
            <div class="dateRangePicker">
                <div class="input-group input-daterange" id="bs-datepicker-daterange">
                    <span class="input-group-text">Range</span>
                    <input type="date" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control">
                </div>
            </div>
        </div>
        <div class="card-body row g-3">
            <div class="col-md-6">
                <div id="horizontalBarChart"></div>
            </div>
            <div class="col-md-6 d-flex justify-content-around align-items-center">
                <div>
                    <div class="d-flex align-items-baseline">
                        <span class="text-primary me-2"><i class="bx bxs-circle"></i></span>
                        <div>
                            <p class="mb-2">Total Students</p>
                            <h5>35%</h5>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline my-3">
                        <span class="text-success me-2"><i class="bx bxs-circle"></i></span>
                        <div>
                            <p class="mb-2">Attended</p>
                            <h5>14%</h5>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <span class="text-danger me-2"><i class="bx bxs-circle"></i></span>
                        <div>
                            <p class="mb-2">Absent</p>
                            <h5>10%</h5>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="d-flex align-items-baseline">
                        <span class="text-info me-2"><i class="bx bxs-circle"></i></span>
                        <div>
                            <p class="mb-2">Trials</p>
                            <h5>20%</h5>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline my-3">
                        <span class="text-secondary me-2"><i class="bx bxs-circle"></i></span>
                        <div>
                            <p class="mb-2">Suspended</p>
                            <h5>12%</h5>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <span class="text-warning me-2"><i class="bx bxs-circle"></i></span>
                        <div>
                            <p class="mb-2">Returned</p>
                            <h5>9%</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Donut Chart -->
<div class="col-md-6 col-12 mb-4">
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="card-title mb-0">Hours Persentage</h5>
            </div>
            <div class="dateRangePicker">
                <div class="input-group input-daterange" id="bs-datepicker-daterange">
                    <span class="input-group-text">Range</span>
                    <input type="date" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control">
                </div>
            </div>
        </div>
        <div class="card-body">
            <div id="donutChart"></div>
        </div>
    </div>
</div>
<!-- /Donut Chart -->


@endsection
@section('scripts')
<!-- Vendors JS -->
<script src="{{ asset('storage/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/moment/moment.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>


<script src="{{ asset('storage/assets/js/main.js') }}"></script>

<!-- Page JS -->
<script src="{{ asset('storage/assets/js/charts-apex.js') }}"></script>
<!-- Page JS -->
<script src="{{ asset('storage/assets/js/app-logistics-dashboard.js') }}"></script>

<!-- Page JS -->
<script src="{{ asset('storage/assets/js/app-academy-dashboard.js') }}"></script>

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