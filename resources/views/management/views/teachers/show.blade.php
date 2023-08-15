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
                        <th>Course Name</th>
                        <th>COURSES STATUS</th>
                        <th>Subscription</th>
                        {{-- <th>Language</th> --}}
                        <th>Country</th>
                        {{-- <th>Gender</th> --}}
                        {{-- <th>History</th> --}}
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($list_of_teacher_students as $student)
                        <tr>
                            <td><a href="{{route('management.members.show', $student->id)}}" title="View Student Profile" target="_blank">{{ $student->name }} {{ $student->parent->first_name }} </a></td>
                            <td>
                                {{-- <span class="badge bg-success">Active</span> --}}
                                @if($student->status == 'Active')
                                    <span class="badge bg-success">{{ $student->status }}</span>
                                @elseif($student->status == 'Suspended')
                                    <span class="badge bg-dark">{{ $student->status }}</span>
                                @elseif($student->status != null)
                                <span class="badge bg-dark">{{ $student->status }}</span>
                                @else
                                    <span class="badge bg-warning">Not Defined</span>
                                @endif
                            </td>

                            <td>
                                {{-- <button type="button" class="btn btn-primary" style="display:block;">
                                    Notifications <span class="badge bg-warning">4</span>
                                </button>
                                <button type="button" class="btn btn-primary" style="display:block;">
                                    Notifications <span class="badge bg-warning">4</span>
                                </button> --}}

                                <a href="#" type="button" class="badge bg-primary d-block mb-1">Course 1</a>
                                <a href="#" type="button" class="badge bg-primary d-block ">Course 2</a>

                            </td>
                            <td>
                                <div class="col-9">
                                    <span class="badge bg-success d-block mb-1">Active</span>
                                    <span class="badge bg-danger d-block">Inactive</span>
                                </div>
                            </td>                         
                            <td>
                                <div class="col-4">
                                    <span class="badge bg-primary d-block mb-1">10H</span>
                                    <span class="badge bg-primary d-block">10H</span>
                                </div>
                            </td>

                            {{-- <td>{{ $student->languages->name }}</td> --}}
                            <td>{{ $student->parent->counrty_object->name }}</td>
                            {{-- <td>{{ $student->gender }}</td> --}}
                            {{-- <td><a href="#" title="View History">View</a></td> --}}
                        </tr>
                    @endforeach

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
<script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
<script>

    var check = true;
    $('.showPassword').on('click', function (e) {
        e.preventDefault();
        var password = $('.textOfPassword').data('password');
        var stars = '***********';

        if (check) {
            $('.textOfPassword').html(password);
            check = false;
        } else {
            $('.textOfPassword').html(stars);
            check = true;
        }
    });

</script>

@endsection
