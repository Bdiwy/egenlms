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


@include('management.views.teachers.show_teacher_header')

<div class="card">
    <div class="card-subhead">
        <h5 class="mb-4" style="padding-top: 30px;">List of Salaries</h5>

    </div>
    <div class="card-head d-flex justify-content-end">
        <button href="javascript:;" class="btn btn-primary me-3">Generate Salary</a></button>
    </div>
    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table card-table">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Teaching/H</th>
                        <th>Student Absent/H</th>
                        <th>Teacher Absent/H</th>
                        <th>Gift</th>
                        <th>Fine</th>
                        <th>Satus</th>
                        <th>ACtions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <tr>
                        <td>June</td>
                        <td>20 H</td>
                        <td>3 H</td>
                        <td>0.5 H</td>
                        <td>--</td>
                        <td>--</td>
                        <td>
                            <span class="badge bg-success">Sent</span>
                            <!-- <span class="badge bg-danger">Pending</span> -->
                        </td>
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
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>June</td>
                        <td>20 H</td>
                        <td>3 H</td>
                        <td>0.5 H</td>
                        <td>--</td>
                        <td>--</td>
                        <td>
                            <!-- <span class="badge bg-success">Done</span> -->
                            <span class="badge bg-danger">Pending</span>
                        </td>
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
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>June</td>
                        <td>20 H</td>
                        <td>3 H</td>
                        <td>0.5 H</td>
                        <td>--</td>
                        <td>--</td>
                        <td>
                            <!-- <span class="badge bg-success">Done</span> -->
                            <span class="badge bg-danger">Pending</span>
                        </td>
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
@section('script')

<script src="{{ asset('storage/assets/js/pages-profile.js') }}"></script>
@endsection
