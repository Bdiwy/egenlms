@php
    use Carbon\Carbon;

    $headers = [
    $resource['header'] => $resource['route'].'.index',
    $resource['action'] => '#',
    ];
@endphp
@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">
@endsection
@section('content')

@include('management.components.header')

<div class="col-12">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">T.</span>
        {{ $data->first_name . " " . $data->last_name }}</h4>

    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="user-profile-header-banner">
                    <img src="{{ asset('storage/assets/img/pages/profile-banner.png') }}"
                        alt="Banner image" class="rounded-top" />
                </div>
                <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-4">
                    <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
                        <img src="{{ $data->image }}" alt="user image" style="border-color: transparent;"
                            class="d-block h-auto ms-0 ms-sm-4 rounded user-profile-img" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-pills flex-column flex-sm-row mb-4">
                <li class="nav-item">
                    <a class="nav-link {{active_route('teacher-profile')}}" href="{{route('management.teachers.show',$data->id)}}"><i class="bx bx-user me-1"></i>
                        Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{active_route('teacher-schedule')}}" href="{{route('management.teachers.schedule',$data->id)}}"><i class="bx bx-group me-1"></i> Schadual</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{active_route('')}}" href="{{route('management.teachers.show',$data->id)}}"><i class="bx bx-grid-alt me-1"></i>
                        Salaries</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{active_route('')}}" href="{{route('management.teachers.show',$data->id)}}"><i class="bx bx-link-alt me-1"></i>
                        Settings</a>
                </li>
            </ul>
        </div>
    </div>

    <!-- User Profile Content -->
    <div class="row">
        <div class="col-xl-4 col-lg-5 col-md-5">
            <!-- About User -->
            <div class="card mb-4">
                <div class="card-body">
                    <small class="text-muted text-uppercase">About</small>
                    <ul class="list-unstyled mb-4 mt-3">
                        <li class="d-flex align-items-center mb-3">
                            <i class="bx bx-user"></i><span class="fw-semibold mx-2">Full Name:</span>
                            <span>{{ $data->first_name . " " . $data->last_name }}</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="bx bx-check"></i><span class="fw-semibold mx-2">Status:</span>
                            <span>{{ $data->status }}</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="bx bx-star"></i><span class="fw-semibold mx-2">Gender:</span>
                            <span
                                class="{{ $data->gender == '' ? 'badge bg-danger' : '' }}">
                                {{ $data->gender ?? 'Not Added' }}
                            </span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="bx bx-star"></i><span class="fw-semibold mx-2">Age:</span>
                            <span
                                class="{{ $data->gender == '' ? 'badge bg-danger' : '' }}">
                                {{ $data->age ?? 'Not Added' }}
                            </span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="bx bx-flag"></i><span class="fw-semibold mx-2">Time Zone:</span>
                            <span>{{ $data->timezone ." ". $data->timezone_diff }}</span>
                        </li>
                    </ul>
                    <small class="text-muted text-uppercase">Contacts</small>
                    <ul class="list-unstyled mb-4 mt-3">
                        <li class="d-flex align-items-center mb-3">
                            <i class="bx bx-phone"></i><span class="fw-semibold mx-2">Phone:</span>
                            <span>{{ $data->phone }}</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="bx bx-phone"></i><span class="fw-semibold mx-2">Alt Phone:</span>
                            <span
                                class="{{ $data->alt_phone == '' ? 'badge bg-danger' : '' }}">
                                {{ $data->alt_phone ?? 'Not Added' }}
                            </span> </span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="bx bx-envelope"></i><span class="fw-semibold mx-2">Email:</span>
                            <span>{{ $data->email }}</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="bx bx-envelope"></i><span class="fw-semibold mx-2">Zoom Email:</span>
                            <span>{{ $data->zoom_email }}</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class='bx bx-lock-alt'></i><span class="fw-semibold mx-2">Password:</span>
                            <span>{{ $data->zoom_password }}</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class='bx bx-link'></i><span class="fw-semibold mx-2">Zoom Link:</span>
                            <span>{{ $data->zoom_meeting_link }}</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class='bx bx-coin-stack'></i><span class="fw-semibold mx-2">Hour Rate:</span>
                            <span
                                class="{{ ($data->hour_rate == '' or $data->currency == '') ? 'badge bg-danger' : '' }}">
                                {{ $data->hour_rate ?? 'Not Added' }}
                            </span>
                        </li>
                    </ul>
                    <div class="d-flex justify-content-start pt-3">
                        @if(
                            is_null($data->age) or
                            is_null($data->gender) or
                            is_null($data->alt_phone) or
                            is_null($data->hour_rate) or
                            is_null($data->currency)
                            )
                            <a href="javascript:;" class="btn btn-primary me-3" data-bs-toggle="modal"
                                data-bs-target="#exampleModal">Complete profile</a>
                        @endif
                        <a href="javascript:;" class="btn btn-primary me-3" data-bs-target="#editUser"
                            data-bs-toggle="modal">Edit</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-8 col-lg-7 col-md-7">
            
            @yield('teacher_template_content')

        </div>



        
    </div>


    
</div>
<!--/ User Profile Content -->
</div>

@endsection
@section('script')

<script src="{{ asset('storage/assets/js/pages-profile.js') }}"></script>
@endsection
