@php
use Carbon\Carbon;

$headers = [
$resource['header'] => $resource['route'].'.index',
$resource['action'] => '#',
];
@endphp


@extends('management.layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">
@endsection

@section('content')

<div class="col-12 mb-4">
    @include('management.components.header')
</div>



<div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">

@include('management.views.teachers.teacher_header')

</div>

<div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">

    @include('management.views.teachers.teacher_nav')


<div class="card mb-4">
    <div class="card-body">
        <h5 class="mb-4">List of students</h5>
        <div class="table-responsive text-nowrap">
            <table class="table card-table">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Status</th>
                        <th>Course</th>
                        <th>Language</th>
                        <th>Country</th>
                        <th>Gender</th>
                        <th>History</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <tr>
                        <td><a href="{{route('management.members.show', '9')}}" title="View Student Profile" target="_blank">Mohammad Fareed</a></td>
                        <td>
                            <span class="badge bg-success">Active</span>
                         </td>
                        <td>Quran Memorization</td>
                        <td>English</td>
                        <td>UK</td>
                        <td>Male</td>
                        <td><a href="#" title="View History">View</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>



<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title m-0">Profile activity</h5>
    </div>
    <div class="card-body">
        <ul class="timeline pb-0 mb-0">
            <li class="timeline-item timeline-item-transparent border-primary">
                <span class="timeline-point-wrapper"><span class="timeline-point timeline-point-primary"></span></span>
                <div class="timeline-event">
                    <div class="timeline-header">
                        <h6 class="mb-0">Order was placed (Order ID: #32543)</h6>
                        <span class="text-muted">Tuesday 11:29 AM</span>
                    </div>
                    <p class="mt-2">Your order has been placed successfully</p>
                </div>
            </li>
            <li class="timeline-item timeline-item-transparent border-transparent pb-0">
                <span class="timeline-point-wrapper"><span
                        class="timeline-point timeline-point-secondary"></span></span>
                <div class="timeline-event pb-0">
                    <div class="timeline-header">
                        <h6 class="mb-0">Delivery</h6>
                    </div>
                    <p class="mt-2 mb-0">Package will be delivered by tomorrow</p>
                </div>
            </li>
        </ul>
    </div>
</div>

</div>





@endsection

@section('script')

<script src="{{ asset('storage/assets/js/pages-profile.js') }}"></script>


@endsection
