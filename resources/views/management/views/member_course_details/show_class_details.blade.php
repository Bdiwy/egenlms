@section('styles')
@endsection
@extends('management.layouts.app')

@section('content')

<div class="card mb-4">
    <div class="d-flex" style="justify-content: space-between">

        <h5 class="card-header">Class History</h5>
        <div class="card-header dropdown">
            <button type="button" class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bx bx-dots-vertical-rounded"></i>
            </button>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="#">
                    <i class='bx bx-revision'></i>
                    Reverse Action
                </a>
                <a class="dropdown-item" href="javascript:void(0);">
                    <i class='bx bx-plus'></i>
                    Add Queue
                </a>
                <a class="dropdown-item" href="javascript:void(0);">
                    <i class='bx bx-check'></i>
                    Attend Class</a>
                <a class="dropdown-item" href="javascript:void(0);"><i class='bx bx-x'></i>
                    Cancel Class</a>
                <a class="dropdown-item" href="javascript:void(0);"><i class='bx bxs-user-x'></i>
                    Absent Class</a>
            </div>
        </div>

    </div>

    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <tr>
                        <td>Student Name:</td>
                        <td> <a href="#">{{student_name($data->student_id)}}</a></td>
                        <td>Class Duration: ({{$data->duration}})m</td>
                    </tr>
                    <tr>
                        <td>Teacher Name:</td>
                        <td> <a href="#">{{teacher_name($data->teacher_id)}}</a></td>
                        <td>Class Sumary: {{$data->summary}}</td>
                    </tr>
                    <tr>
                        <td>Course Name:</td>
                        <td>{{course_name($data->active_course_id)}}</td>
                        <td>Homework: {{$data->homework}}</td>
                    </tr>
                    <tr>
                        <td>Status:</td>
                        <td><span data-status="{{$data->id}}">
                                {!! getStatusBadge($data->status) !!}</span></td>

                        <td>Note: {{$data->note}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title m-0">Shipping activity</h5>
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

@endsection


@section('script')
@endsection