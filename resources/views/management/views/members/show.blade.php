@php
$headers = [
$resource['action'] => '#',
];
@endphp
@extends('management.layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">
@endsection
@section('content')

@include('management.components.header')
<div class="content-wrapper">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="user-profile-header-banner">
                    <img src="{{ asset('storage/assets/img/pages/profile-banner.png') }}" alt="Banner image"
                        class="rounded-top" />
                </div>
                <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-4">
                    <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
                        <img src="{{ $data->parent->image }}" alt="user image " style="border-color:transparent"
                            class="d-block h-auto ms-0 ms-sm-4 rounded user-profile-img" />
                    </div>
                    <div class="flex-grow-1 mt-3 mt-sm-5">
                        <div
                            class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
                            <div class="user-profile-info">
                                <h4>{{ $data->name . " " . $data->parent->first_name . " " . $data->parent->last_name }}
                                </h4>

                            </div>
                            <div class="card-head d-flex justify-content-end demo-inline-spacing">
                                <button href="javascript:;" class="btn btn-success">Book Course</button>
                                <button href="#" class="btn btn-warning">Edit Profile</button>
                                <button href="javascript:;" class="btn btn-warning">Suspend Student</button>
                                <button href="javascript:;" class="btn btn-danger">Delete Student</button>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-md-12">
    <div class="card">
        <div class="card-header">
            <h5>Courses</h5>

        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student Name</th>
                            <th>Teacher Name</th>
                            <th>Course/SER</th>
                            <th>Subscription</th>
                            <th>Courses Status</th>

                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <tr>
                            <td>1</td>
                            <td>Sayed Khaled</td>
                            <td>1140973083</td>
                            <td>1200</td>
                            <td>40</td>
    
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
</div>



@endsection