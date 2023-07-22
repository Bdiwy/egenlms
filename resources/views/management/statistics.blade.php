@php
    $headers = [
    $resource['header'] => '#'
    ];
@endphp
@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/css/pages/card-analytics.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/fonts/fontawesome.css') }}" />
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/css/pages/app-logistics-dashboard.css') }}" />


@endsection
@section('title', "Statistics")

@section('content')

{{-- New Requests statistics --}}
<div class="mb-4">
    <div class="card h-100">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div class="card-title mb-0">
                <h5 class="m-0 me-2">New Requests statistics</h5>
            </div>
            <div class="dateRangePicker">
                <div class="input-group input-daterange" id="bs-datepicker-daterange">
                    <input type="text" id="dateRangePicker" placeholder="MM/DD/YYYY" class="form-control">
                    <span class="input-group-text">to</span>
                    <input type="text" placeholder="MM/DD/YYYY" class="form-control">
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


@endsection
@section('scripts')
<!-- Main JS -->
<script src="{{ asset('storage/assets/js/main.js') }}"></script>

<!-- Page JS -->
<script src="{{ asset('storage/assets/js/app-logistics-dashboard.js') }}"></script>
@endsection
