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
<div class="col-12">
<div class="card mb-4">
    <div class="row">
        <div class="card-header d-flex justify-content-between">
            <div class="">
                <h5>Teachers Salaries</h5>
            </div>
            <div class="d-flex justify-content-between">

                <a href="#" type="button" class="btn btn-primary">Generate</a>

                <div class="dateRangePicker ms-2">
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
                        <th>Teacher Name</th>
                        <th>Cash Number</th>
                        <th>Fixed</th>
                        <th>Classes</th>
                        <th>Hours</th>
                        <th>Fine</th>
                        <th>Gift</th>
                        <th>TOTAL</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <tr>
                        <td>{{ $counter++ }}</td>
                        <td>Sayed Khaled</td>
                        <td>01140973083</td>
                        <td>1200</td>
                        <td>40</td>
                        <td>70</td>
                        <td>70</td>
                        <td>70</td>
                        <td>14000</td>
                        <td><span class="badge bg-success">Sent</span></td>
                        <td>
                            <div class="dropdown">
                                <button type="button"
                                    class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a href="#" class="dropdown-item disabled"><i class="bx bx-send"></i>
                                            Send</a>
                                    </li>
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