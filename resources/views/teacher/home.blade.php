@extends('teacher.layouts.app')



@section('styles')

@endsection

@section('title', 'Student Home')


@section('content')


              <!-- Hoverable Table rows -->
              <div class="card">
                <h5 class="card-header demo-inline-spacing">Today's Classes 
                    <input type="text" id="bs-datepicker-autoclose" placeholder="MM/DD/YYYY" class="form-control" onchange="this.form.submit()" style="width: 20% !important">

                </h5>
                <div class="table-responsive text-nowrap">
                  <table class="table table-hover">
                    <thead>
                      <tr>
                        <th>Class Time</th>
                        <th>Student Name</th>
                        <th>Course Detials</th>
                        <th>Progress</th>
                        <th>Status</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      <tr>
                        <td>2:00 PM</td>
                        <td>Mohammad Fareed</td>
                        <td>Arabic Language Course</td>
                        <td><a href="#" title="View Notes">View</a></td>
                        <td><span class="badge bg-label-primary me-1">Regular (Pending)</span></td>
                        <td>
                            <button type="button" class="btn btn-label-success">Start</button>
                            <button type="button" class="btn btn-label-warning">Request Cancel</button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <!--/ Hoverable Table rows -->

@endsection


@section('scripts')

@endsection
