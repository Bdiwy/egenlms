@php
    $headers = [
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
<div class="content-wrapper">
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
                        <img src="{{ $data->parent->image }}" alt="user image "
                            style="border-color:transparent"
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
<!-- /Header -->
{{-- Start Courses --}}
<div class="card mb-4">
    <div class="card-body">
        <h5>Courses</h5>
        <div class="card-datatable mt-4 table-responsive">
            <table class="datatables-basic table border-top">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Teacher Name</th>
                        <th>Course/Serial no</th>
                        <th>Course Hours</th>
                        <th>Notes</th>
                        <th>Status</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    
                    @foreach($data->courses as $course)
                    <tr>
                        <td>{{ $data->name . " " . $data->parent->first_name }}</td>
                        <td><a target="_blank" href="{{route('management.teachers.show',$course->teacher_id)}}" title="Teacher's profile"> {{ teacher_name($course->teacher_id) }} </a> </td>
                        <td><a href="
                            {{ route('management.members.member_course_details.index',[ $course->parent_id,$data->id ,$course->id]) }}
                            " title="Student Timetable">{{ course_name($course->course_id) }}<p><small>(SA431532)</small> </p></a>
                        </td>
                        <td>20 H</td>
                        <td><a href="#"
                                title="Show another page for all notes from teacher and admin about this student">View
                        </td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>
                            <div class="btn-group">
                                <button type="button"
                                    class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a href="#" class="dropdown-item">
                                            Edit
                                        </a>
                                    </li>

                                    <li>
                                        <a href="#" class="dropdown-item">
                                            Delete
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="dropdown-item">
                                            Suspend
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="dropdown-item">
                                            Deactivate
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    <tr>
                        <td>{{ $data->name . " " . $data->parent->first_name }}
                        </td>
                        <td><a href="#" title="Teacher's profile">Sayed Khaled</td>
                        <td><a href="#" title="Student Timetable">Quran Memorization Course<p><small>(SA431532)</small>
                                </p>
                        </td>
                        <td>20 H</td>
                        <td><a href="#"
                                title="Show another page for all notes from teacher and admin about this student">View
                        </td>
                        <td><span class="badge bg-danger">Suspended</span></td>
                        <td>
                            <div class="btn-group">
                                <button type="button"
                                    class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a href="#" class="dropdown-item">
                                            Edit
                                        </a>
                                    </li>

                                    <li>
                                        <a href="#" class="dropdown-item">
                                            Delete
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="dropdown-item">
                                            Suspend
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="dropdown-item">
                                            Activate
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
