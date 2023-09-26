@php
$counter = 1
@endphp
@extends('management.layouts.app')
@permission('new-requests')
@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/apex-charts/apex-charts.css') }}">
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">

<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/card-analytics.css') }}">

<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">

@endsection

@section('title', "New_Request")

@section('content')

<div class="col-12">

    <div class="card mb-4">
        <div class="card-header">
            <div class="group d-flex" style="justify-content: space-between">
                <h5>New Requests Statistics</h5>
                <div class="dateRangePicker col-md-4 ">
                    <form action="{{ route('management.new-requests.index') }}">
                        <div class="input-group input-daterange" id="bs-datepicker-daterange">
                            <span class="input-group-text">Range</span>
                            <input type="date" name="date_range" placeholder="MM/DD/YYYY"
                                class="basicFlatpickr form-control">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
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
                                        <h5 class="mb-0">{{ $stat['totalRequests'] }}</h5>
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
                                        <h5 class="mb-0">{{ $stat['onTrialRequests'] }}</h5>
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
                                        <h5 class="mb-0">{{ $stat['paidRequests'] }}</h5>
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
                                        <h5 class="mb-0">{{ $stat['unpaidRequests'] }}</h5>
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
                                        <h5 class="mb-0">{{ $stat['pendingRequests'] }}</h5>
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
                                        <h5 class="mb-0">{{ $stat['archiveRequests'] }}</h5>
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
            <div class="container">
                <div class="row">
                    <div class="col-6 h5">{{ $titleOfTable }}</div>
                    <div class="col-6 text-end">

                        <a href="{{ route($resource['route'] . '.create') }}" type="button"
                            class="my-2 btn btn-primary">
                            <i class="fa-solid fa-plus me-2"></i> Create
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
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
                        @foreach ($data as $item)
                        <tr>
                            <td> {{$counter++}} </td>
                            <td> {{date('Y-m-d',strtotime($item->created_at))}}<p>
                                    {{date('h:i A',strtotime($item->created_at))}}</p>
                            </td>
                            <td>{{ $item->first_name }} {{ $item->last_name }}</td>
                            <td>{{ $item->age }}</td>
                            <td>{{ $item->gender }}</td>
                            <td>{{ $item->country }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->phone }}</td>
                            <td>{{ $item->course_name }}</td>
                            <td>{{ $item->note }}</td>
                            <td>
                                @if($item->status==0)
                                <span class="badge bg-primary">Pending</span>
                                @elseif ($item->status==1)
                                <span class="badge bg-info">On Trial</span>
                                @elseif ($item->status==2)
                                <span class="badge bg-success">Paid</span>
                                @elseif ($item->status==3)
                                <span class="badge bg-danger">Unpaid</span>
                                @elseif ($item->status==4)
                                <span class="badge bg-warning">Archive</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        @permission('add-families')
                                        <a class="dropdown-item"
                                            href="{{ route('management.families.create_student_from_request',$item->id) }}"><i
                                                class="fa-solid fa-user-plus fa-sm"></i>
                                            Create Account
                                        </a>
                                        @endpermission
                                        @permission('on-trial')
                                        <a class="dropdown-item">
                                            <form action="{{ route($resource['route'] . '.change-status', $item->id) }}"
                                                class="d-inline-block" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input hidden name="status" value="1">
                                                <span class=" changeStauts">
                                                    <i class="fa-regular fa-star text-success"></i>
                                                    On Trial</span>
                                            </form>
                                        </a>
                                        @endpermission
                                        @permission('new-requests-paid')
                                        <a class="dropdown-item">
                                            <form action="{{ route($resource['route'] . '.change-status', $item->id) }}"
                                                class="d-inline-block" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input hidden name="status" value="2">
                                                <span class=" changeStauts">
                                                    <i class="fa-regular fa-handshake text-success"></i>
                                                    Paid</span>
                                            </form>
                                        </a>
                                        @endpermission
                                        
                                        @permission('new-requests-unpaid')
                                        <a class="dropdown-item">
                                            <form action="{{ route($resource['route'] . '.change-status', $item->id) }}"
                                                class="d-inline-block" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input hidden name="status" value="3">

                                                <span class=" changeStauts">
                                                    <i class="fa-regular fa-handshake text-warning"></i>

                                                    UnPaid</span>

                                            </form>
                                        </a>
                                        @endpermission
                                        @permission('new-requests-archive')
                                        <a class="dropdown-item">
                                            <form action="{{ route($resource['route'] . '.change-status', $item->id) }}"
                                                class="d-inline-block" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input hidden name="status" value="4">
                                                <span class="changeStauts">
                                                    <i class="fa-solid fa-box-archive text-dark"></i>

                                                    Archive</span>

                                            </form>
                                        </a>
                                        @endpermission
                                        @permission('new-requests-delete')
                                        <a href="javascript:void(0);" class="dropdown-item">
                                            <form action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                class="d-inline-block" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <span class="text-danger deleteStud">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                    Delete</span>
                                            </form>
                                        </a>
                                        @endpermission
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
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


<script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/js/extended-ui-sweetalert2') }}"></script>


<script>
$(function() {

    $('.basicFlatpickr').flatpickr({
        mode: 'range',
    })
})
</script>


<script>
// const button = document.getElementById('kt_docs_sweetalert_html');
$('.deleteStud').on('click', function(e) {
    e.preventDefault();
    var form = $(this).parents('form');
    Swal.fire({
        html: `Are you sure you want to <strong>Delete</strong> ?`,
        icon: "question",
        buttonsStyling: false,
        showCancelButton: true,
        confirmButtonText: "Yes, Delete!",
        cancelButtonText: 'Nope, cancel it',
        customClass: {
            confirmButton: "btn btn-primary mr-2",
            cancelButton: "btn btn-danger ml-3"
        }
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });

});



$('.changeStauts').on('click', function(e) {
    e.preventDefault();
    var form = $(this).parents('form');
    Swal.fire({
        html: `Are you sure you want to <strong>Change Stauts</strong> ?`,
        icon: "question",
        buttonsStyling: false,
        showCancelButton: true,
        confirmButtonText: "Yes, Change Stauts!",
        cancelButtonText: 'Nope, cancel it',
        customClass: {
            confirmButton: "btn btn-primary mr-2",
            cancelButton: "btn btn-danger ml-3"
        }
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });

});
</script>
@endsection
@endpermission