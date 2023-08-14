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

<div class="mb-4">
    @include('management.components.header')
</div>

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
                                <h4 class="mb-0">{{ $data->name . " " . $data->parent->first_name . " " . $data->parent->last_name }}
                                </h4>
                                <p>

                                    @if($data->status == 'Active')
                                        <small class="badge bg-label-success">{{ $data->status }}</small>
                                    @elseif($data->status == 'Suspended')
                                        <small class="badge bg-label-dark">{{ $data->status }}</small>
                                    @elseif($data->status != null)
                                    <small class="badge bg-label-dark">{{ $data->status }}</small>
                                    @else
                                        <small class="badge bg-label-warning">Not Defined</small>
                                    @endif

                                    {{-- <small class="badge bg-success">Active</small> --}}

                                </p>

                            </div>
                            <div class="group">
                            <div class="btn-group">
                                <a href="" type="button" class="btn btn-primary">Add Trial</a>
                                <a href="" type="button" class="btn btn-primary">Add Course</a>
                                <a href="" type="button" class="btn btn-primary">Search Teacher</a>
                                <a href="" type="button" class="btn btn-primary">Edit Profile</a>
                            </div>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="bx bx-dots-vertical-rounded"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end" style="">
                                    <li>
                                        <a href="#" class="dropdown-item"><i class='bx bx-user-check' ></i>Activate</a>
                                    </li>

                                    <li>
                                        <a href="#" class="dropdown-item"><i class="bx bx-error-circle"></i> Suspend</a>
                                    </li>

                                    <li>
                                        <a href="#" class="dropdown-item"><i class="bx bx-user-x"></i> Deactivate</a>
                                    </li>
                                </ul>
                            </div>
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
            <h5>List of Courses</h5>

        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th> Student Status</th>
                            <th>Teacher Name</th>
                            <th>Course Name/SER</th>
                            <th>Subscription</th>
                            <th>Courses Status</th>
                            <th>Certificates</th>
                            <th>Reports</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <tr>
                            <td>{{ $data->name }}</td>
                            <td>

                                @if($data->status == 'Active')
                                    <span class="badge bg-label-success">{{ $data->status }}</span>
                                @elseif($data->status == 'Suspended')
                                    <span class="badge bg-label-dark">{{ $data->status }}</span>
                                @elseif($data->status != null)
                                <span class="badge bg-label-dark">{{ $data->status }}</span>
                                @else
                                    <span class="badge bg-label-warning">Not Defined</span>
                                @endif

                            </td>
                            <td>{{ $data->parent->first_name }} {{ $data->parent->last_name}}</td>
                            <td>Couran memorization <p><small>(Serial num)</small></p> </td>
                            <td><span class="badge bg-primary">10H</span> </td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td><a href="#" type="button" class="badge bg-label-success"><h6 class="mb-0">20</h6></a>
                            <a href="" type="button" class="ms-4 badge bg-label-primary"><i class='bx bx-plus' ></i></a></td>

                            <td><a href="#">View</a></td>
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
                                                Mark as Completed</a>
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
