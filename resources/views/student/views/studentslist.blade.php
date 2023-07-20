@extends('student.layouts.app')



@section('styles')

@endsection

@section('title', 'Student Family Members')


@section('content')


              <!-- Hoverable Table rows -->
              <div class="card">
                <h5 class="card-header demo-inline-spacing">
                </h5>
                <div class="table-responsive text-nowrap">
                  <table class="table table-hover">
                    <thead>
                      <tr>
                        <th>Student Name</th>
                        <th>Teacher Name</th>
                        <th>Course</th>
                        <th>History</th>
                        <th>Schedule</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      <tr>
                        <td>Albert Cook</td>
                        <td>Albert Cook</td>
                        <td>Arabic</td>
                        <td><button type="button" class="btn btn-info">History</button></td>
                        <td><button type="button" class="btn btn-info">Schedule</button></td>
                        <td><span class="badge bg-success">ACtive</span></td>
                      </tr>                      
                      <tr>
                        <td>Albert Cook</td>
                        <td>Albert Cook</td>
                        <td>Arabic</td>
                        <td><button type="button" class="btn btn-info">History</button></td>
                        <td><button type="button" class="btn btn-info">Schedule</button></td>
                        <td><span class="badge bg-danger">Suspended</span></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <!--/ Hoverable Table rows -->
@endsection



@section('scripts')

@endsection
