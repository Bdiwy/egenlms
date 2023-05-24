@php
    $headers = [
       $resource['header'] => '#'
            ];
@endphp
@extends('management.layouts.app')

@section('title', "Dashboard")

@php
    $counter =1;

@endphp

@section('content')
{{--
<div class="col-md-6">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <span class="fw-semibold d-block mb-1">Profit</span>
                    <h3 class="card-title mb-2">120</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <span class="fw-semibold d-block mb-1">Profit</span>
                    <h3 class="card-title mb-2">1260</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <span class="fw-semibold d-block mb-1">Profit</span>
                    <h3 class="card-title mb-2">50</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <span class="fw-semibold d-block mb-1">Profit</span>
                    <h3 class="card-title mb-2">120</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <span class="fw-semibold d-block mb-1">Profit</span>
                    <h3 class="card-title mb-2">1260</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <span class="fw-semibold d-block mb-1">Profit</span>
                    <h3 class="card-title mb-2">50</h3>
                </div>
            </div>
        </div>
    </div>
</div>
--}}
<div class="col-md-6 text-center">
    <div class="card">
        <div class="card-body">
            <div class="row border-bottom">

                <a href="#" class="col-md-4  card-body btn btn-outline-primary border-0">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Total</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-success border-0" style="border-right: 1px solid #d9dee3!important;border-left: 1px solid #d9dee3!important; ">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Taken</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-dark border-0">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Remaining</span>
                </a>

            </div>

            <div class="row">
                <a href="#" class="col-md-4  card-body btn btn-outline-danger border-0">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Absent</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-warning border-0">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Cancel</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-info border-0">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Waiting 6, Running 10</span>
                </a>
            </div>
        </div>
    </div>
</div>


<div class="col-md-6 text-center">
    <div class="card">
        <div class="card-body">
            <div class="row border-bottom">

                <a href="#" class="col-md-4  card-body btn btn-outline-danger border-0">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Declined</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-danger border-0">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Suspended</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-warning border-0">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Trial</span>
                </a>

            </div>

            <div class="row">
                <a href="#" class="col-md-4  card-body btn btn-outline-info border-0">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Advance</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-warning border-0">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Re-Scheduled</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-info border-0">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Current Classes 10</span>
                </a>
            </div>
        </div>
    </div>
</div>


@endsection

