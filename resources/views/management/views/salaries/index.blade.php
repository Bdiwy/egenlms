@extends('management.layouts.app')

@php
$counter = 1;
use App\Models\Country;

@endphp

@section('styles')

<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
@endsection

@section('content')

<!-- Hoverable Table rows -->
<div class="card mb-4">
    <div class="row">
        <div class="card-header d-flex" style="justify-content: space-between;">
            <h5>List of Salaries</h5>
            <div class="btn-group" style="justify-items: space-between;">
                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown"
                    aria-expanded="false" style="margin-right: 10px;">
                    Filter By
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="javascript:void(0);">Teachers</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0);">Staff</a></li>
                </ul>
                <div class="dateRangePicker">
                    <div class="input-group input-daterange" id="bs-datepicker-daterange">
                        <span class="input-group-text">Range</span>
                        <input type="date" placeholder="MM/DD/YYYY" class="basicFlatpickr form-control">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Employee Name</th>
                        <th>Cash Number</th>
                        <th>Fixed</th>
                        <th>Class</th>
                        <th>Hour</th>
                        <th>Slot</th>
                        <th>CSR</th>
                        <th>ADJ</th>
                        <th>ALW</th>
                        <th>TOTAL</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <tr>
                        <td>{{ $counter++ }}</td>
                        <td>Sayed Khaled</td>
                        <td>1140973083</td>
                        <td>1200</td>
                        <td>40</td>
                        <td>70</td>
                        <td>70</td>
                        <td>70</td>
                        <td>70</td>
                        <td>70</td>
                        <td>14000</td>
                        <td><span class="badge bg-label-danger">UnPaid</span></td>
                        <td>
                            <div class="dropdown">
                                <button type="button"
                                    class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a href="#" class="dropdown-item"><i class="bx bx-check"></i>
                                            Mark as Paid</a>
                                    </li>
                                    <li>
                                        <a href="#" class="dropdown-item"><i class="bx bx-edit-alt me-1"></i>
                                            Edit</a>
                                    </li>
                                    <li>
                                        <a href="#" class="dropdown-item"><i class="bx bx-x"></i>
                                            Delete</a>
                                    </li>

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
<script>
$(function() {

    $('.basicFlatpickr').flatpickr({
        mode: 'range',
    })
})
</script>
@endsection