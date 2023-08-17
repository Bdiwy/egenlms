@extends('teacher.layouts.app')

@php
$counter = 1
@endphp

@section('styles')

@endsection

@section('title', 'Teacher Student List')


@section('content')

<!-- Hoverable Table rows -->
<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5 class="demo-inline-spacing">List of Students</h5>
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
                            <th>History</th>
                            <th>Schedule</th>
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
                            <td><a href="{{route('teacher.history',$item->id)}}" title="View Notes" class="ms-2"
                                    target="_blank">View</a></td>
                            <td><a href="#" title="View Schedule" class="ms-2" data-bs-toggle="modal" data-bs-target="#modalTop">View</a></td>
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

<!-- Modal -->
<div class="modal modal-top fade" id="modalTop" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTopTitle">Student Timetable</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{--Body--}}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </form>
    </div>
</div>


@endsection


@section('scripts')

@endsection