@extends('teacher.layouts.app')

@php
$counter = 1
@endphp

@section('styles')

@endsection

@section('title', 'Teacher Student List')


@section('content')

              <!-- Hoverable Table rows -->
              <div class="card">
                <h5 class="card-header demo-inline-spacing">
                </h5>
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
                        <td><a href="{{route('teacher.history',$item->id)}}" title="View Notes" class="ms-2" target="_blank">View</a></td>
                        <td><a href="{{route('teacher.timetable')}}" title="View Schedule" class="ms-2" target="_blank">View</a></td>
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
              <!--/ Hoverable Table rows -->
@endsection


@section('scripts')

@endsection
