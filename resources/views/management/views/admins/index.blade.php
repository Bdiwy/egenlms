@php
    $headers = [
        $resource['header'] => '#',
    ];
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/card-analytics.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/fonts/fontawesome.css') }}" />

@endsection
@section('title', 'Dashboard')

@section('content')
    <div class="col-12">
        <!-- Hoverable Table rows -->
        <div class="card">
            <div class="card-header" style="display: inline-flex; justify-content: space-between;">
                {{-- <h5 class="card-title ">Staff Members</h5> --}}
                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"
                    style="margin-left: 10px">
                    Show Role
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="javascript:void(0);">Owner</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0);">Manager</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0);">Accountant</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0);">Supervisor</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0);">Support</a></li>
                    <li>
                </ul>
                <button type="button" class="btn btn-primary">Add Member</button>


            </div>
            <div class="card-body">

            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Staff Name</th>
                            <th>User name</th>
                            <th>E-mail</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Joined Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <tr>
                            <td>Fareed</td>
                            <td>Fareed</td>
                            <td>mohamadfared06@gmail.com</td>
                            <td>1140973083</td>
                            <td>Owner</td>
                            <td>20/07/2023</td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-show'></i>
                                            Show</a>
                                        <a class="dropdown-item" href="javascript:void(0);"><i
                                                class="bx bx-edit-alt me-1"></i>
                                            Edit</a>
                                        <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-x'></i>
                                            Delete</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            </div>
        </div>
        <!--/ Hoverable Table rows -->
    </div>
@endsection
@section('scripts')

@endsection
