@php
    use Carbon\Carbon;

    $headers = [
    $resource['header'] => $resource['route'].'.index',
    $resource['action'] => '#',
    ];
    $counter = 1
@endphp
@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">
@endsection
@section('content')

<div class="col-12 mb-4">
    @include('management.components.header')
</div>

<div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
@include('management.views.teachers.teacher_header')
</div>


<div class="col-xl-8 col-lg-7 col-md-12 order-0 order-md-1">

    @include('management.views.teachers.teacher_nav')

    <div class="col-md-12 order-0 order-md-1">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-4">Salary</h5>
                <div class="table-responsive text-nowrap">
                    <table class="table card-table">
                        <thead>
                            <tr>
                                <th>Date</th>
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
                                <td>{{date('M, d o ',strtotime('08,13 2023'))}}</td>
                                <td>1500</td>
                                <td>0</td>
                                <td>300</td>
                                <td>1200</td>
                                <td>1200</td>
                                <td>1200</td>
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


</div>

@endsection
@section('script')

<script src="{{ asset('storage/assets/js/pages-profile.js') }}"></script>
@endsection
