@php
    $headers = [
    $resource['header'] => '#'
    ];
@endphp
@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">
@endsection
@section('title', "Dashboard")

@section('styles')
<style>
    a.card-body {
        border: 0;
        border-radius: 0
    }

    a.card-body h3 {
        font-size: 16px;
        font-weight: 100
    }

    a.card-body.middle {
        border-right: 1px solid #d9dee3 !important;
        border-left: 1px solid #d9dee3 !important;
    }

    a i.i-size-own {
        font-size: 29px;
        margin-top: -5px;
        margin-right: 8px;
    }

</style>
@endsection

@section('content')

<div class="card mb-1">
    <div class="card-header">
        <div class="dt-action-buttons text-end pt-3 pt-md-0">
            <div class="dt-buttons btn-group flex-wrap">
                <div class="btn-group"><button
                        class="btn btn-secondary buttons-collection dropdown-toggle btn-label-primary me-2" tabindex="0"
                        type="button" aria-haspopup="dialog" aria-expanded="false"><span><i
                                class="bx bx-export me-sm-1"></i> <span>Export</span></span><span
                            class="dt-down-arrow"></span></button></div>
            </div>
        </div>
        <div class="d-md-inline-block" style="display: inline-flex;">
            <div>
                <label for="flatpickr-human-friendly" class="form-label">From</label>
                <input type="hidden" class="form-control flatpickr-input" placeholder="Month DD, YYYY"
                    id="flatpickr-human-friendly"><input class="form-control input active" placeholder="Month DD, YYYY"
                    tabindex="0" type="text" readonly="readonly">
            </div>
            <div>
                <label for="flatpickr-human-friendly" class="form-label">To Date</label>
                <input type="hidden" class="form-control flatpickr-input" placeholder="Month DD, YYYY"
                    id="flatpickr-human-friendly"><input class="form-control input active" placeholder="Month DD, YYYY"
                    tabindex="0" type="text" readonly="readonly">
            </div>

        </div>
    </div>
</div>



<!-- Hoverable Table rows -->
<div class="card">
    <div class="card-header">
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
                    <th>Action</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><span class="badge bg-label-primary me-1">Active</span></td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu" style="">
                                <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-edit-alt me-1"></i>
                                    Attend Class</a>
                                <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-1"></i>
                                    Cancel Class</a>
                                <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-1"></i>
                                    Edit Class</a>
                                <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-edit-alt me-1"></i>
                                    Send Class Reminder</a>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><span class="badge bg-label-primary me-1">Active</span></td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-edit-alt me-1"></i>
                                    Edit</a>
                                <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-1"></i>
                                    Delete</a>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><span class="badge bg-label-primary me-1">Active</span></td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-edit-alt me-1"></i>
                                    Edit</a>
                                <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-1"></i>
                                    Delete</a>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><span class="badge bg-label-primary me-1">Active</span></td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-edit-alt me-1"></i>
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
<!--/ Hoverable Table rows -->

{{-- <div class="col-md-6 text-center">

    <div class="card">
        <div class="card-body">
            <div class="row border-bottom">

                <a href="#" class="col-md-4  card-body btn btn-outline-primary ">
                    <i class="i-size-own bx bx-home-circle"></i>                    
                    <span class="d-block">Total (120)</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-success  middle">
                    <i class="i-size-own bx bx-book-add"></i>
                    <span class="d-block">Taken (10)</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-dark ">
                    <i class="i-size-own bx bx-reset"></i>
                    <span class="d-block">Remaining (10)</span>
                </a>

            </div>

            <div class="row">
                <a href="#" class="col-md-4  card-body btn btn-outline-danger ">
                    <i class="i-size-own bx bx-user-x"></i>
                    <span class="d-block">Absent (10)</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-warning middle">
                    <i class="i-size-own bx bx-x"></i>
                    <span class="d-block">Cancel (10)</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-info ">
                    <i class="i-size-own bx bx-alarm-snooze"></i>
                    <span class="d-block">Waiting (10)</span>
                </a>
            </div>
        </div>
    </div>
</div>
<div class="col-md-6 text-center">
    <div class="card">
        <div class="card-body">
            <div class="row border-bottom">

                <a href="#" class="col-md-4  card-body btn btn-outline-danger ">
                    <i class="i-size-own bx bx-home-circle"></i>
                    <span class="d-block">Declined (10)</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-danger middle">
                    <i class="i-size-own bx bx-home-circle"></i>
                    <span class="d-block">Suspended (10)</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-warning ">
                    <i class="i-size-own bx bx-home-circle"></i>
                    <span class="d-block">Trial (10)</span>
                </a>

            </div>

            <div class="row">
                <a href="#" class="col-md-4  card-body btn btn-outline-info ">
                    <i class="i-size-own bx bx-home-circle"></i>
                    <span class="d-block">Advance (10)</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-warning middle">
                    <i class="i-size-own bx bx-home-circle"></i>
                    <span class="d-block">Re (10)-Scheduled</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-info ">
                    <i class="i-size-own bx bx-home-circle"></i>
                    <span class="d-block">Current (10) Classes</span>
                </a>
            </div>
        </div>
    </div>
</div> --}}

@endsection


@section('scripts')
<script src="{{ asset('storage/assets/js/pages-profile.js') }}"></script>
@endsection
