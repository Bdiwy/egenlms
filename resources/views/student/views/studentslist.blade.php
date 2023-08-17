@extends('student.layouts.app')

@php
$counter = 1
@endphp

@section('styles')

@endsection

@section('title', 'Student Family Members')


@section('content')
<!-- Hoverable Table rows -->
<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5>Account Subscription:</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student Name</th>
                            <th>Teacher Name</th>
                            <th>Course Name</th>
                            <th>status</th>
                            <th>Subscription</th>
                            <th>History</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($data as $item)
                        @forelse (getCourseDefailsOfStudent($item->id) as $course)
                        <tr>
                            <td> {{$counter++}} </td>
                            <td> {{ $item->name }} </td>
                            <td> {{teacher_name($course->teacher_id)}} </td>
                            <td> {{course_name($course->course_id)}} </td>
                            <td> <span class="badge bg-label-success">Active</span> </td>
                            <td> <span class="badge bg-primary"> {{$course->total_hours}} H</span> </td>
                            <td><a href="{{route('student.history',$item->id)}}" title="View Notes" class="ms-2"
                                    target="_blank">View</a></td>
                        </tr>
                        @empty
                        <tr>

                        </tr>

                        @endforelse

                        @endforeach


                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!--/ Hoverable Table rows -->
@endsection



@section('scripts')

@endsection