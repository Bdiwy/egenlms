@extends('student.layouts.app')


@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">

@endsection



@section('content')

              <!-- Hoverable Table rows -->
              <div class="card">
                <h5 class="card-header">{{$sname}}'s History</h5>
                <div class="table-responsive text-nowrap">
                  <table class="table table-hover">
                    <thead>
                      <tr>
                        <th>Class Date & Time</th>
                        <th>Student Name</th>
                        <th>Teacher Name</th>
                        <th>Course Name</th>
                        <th>Class Summary</th>
                        <th>Homework</th>
                        <th>Note</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($data as $item)
                        <tr>
                            <td>{{date('M,m d o ',strtotime($item->student_date))}}
                                <p>
                                        {{date('g:i A',strtotime($item->student_time))}}    
                                </p>
                                </td>
                            <td>{{student_name($item->student_id)}}</td>
                            <td>{{teacher_name($item->teacher_id)}}</td>
                            <td>{{course_name($item->active_course_id)}}<p><small>Duration ({{$item->duration}})m</small> </p></td>
                            <td> {{$item->summary}} </td>
                            <td> {{$item->homework}} </td>
                            <td>{{$item->note}}</td>
                            <td><span data-status="{{$item->id}}">{!! $item->status !!}</span></td>
                        </tr>
                            
                        @endforeach
                      </tbody>
                    </table>
                   <div class="d-flex justify-content-end mt-3"> {{$data->links()}}</div>
                </div>
              </div>
              <!--/ Hoverable Table rows -->


@endsection

@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
<script>

@endsection