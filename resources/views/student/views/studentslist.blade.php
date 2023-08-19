@extends('student.layouts.app')

@php
    $counter = 1;
@endphp

@section('styles')

@endsection

@section('title', 'Student Family Members')


@section('content')
    <!-- Hoverable Table rows -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>All Account Subscriptions</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Name</th>
                                <th>status</th>
                                <th>Teacher Name</th>
                                <th>Course Name</th>
                                <th>Subscription</th>
                                <th>History</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">





                            @foreach ($data as $student)
                                @forelse (getCourseDefailsOfStudent__parent_dashboard($student->id) as $course)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            {{ $student->name }}
                                        </td>

                                        <td>


                                            @if ($course->status == '0')
                                                <span class="badge bg-label-dark">Inactive</span>
                                            @elseif($course->status == '1')
                                                <span class="badge bg-label-success">Active</span>
                                            @elseif($course->status == '2')
                                                <span class="badge bg-label-danger">Active & unpaid</span>
                                            @elseif($course->status == '3')
                                                <span class="badge bg-label-warning">Suspended</span>
                                            @elseif($course->status == '4')
                                                <span class="badge bg-label-danger">Indebted</span>
                                            @elseif($course->status == '5')
                                                <span class="badge bg-label-primary">Completed</span>
                                            @else
                                                <span class="badge bg-label-warning">NOT DEFINED</span>

                                            @endif

                                        </td>

                                        <td>

                                            {{ teacher_name($course->teacher_id) }}

                                        </td>
                                        <td>
                                            {{ course_name($course->course_id) }}
                                        </td>
                                        <td><span class="badge bg-primary"> {{ $course->total_hours }} H</span></td>
                                        <td><a href="{{ route('student.course_details', $course->id) }}" title="View Notes"
                                                class="ms-2" target="_blank">View</a></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td>{{ $counter++ }}</td>

                                        <td>
                                            {{ $student->name }}
                                        </td>

                                        <td>
                                            <span class="badge bg-label-warning">NOT DEFINED</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-danger">no added</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-danger">no added</span>
                                        </td>
                                        <td> <span class="badge bg-danger">no added</span></td>
                                        <td> <span class="badge bg-danger">no added</span></td>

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
