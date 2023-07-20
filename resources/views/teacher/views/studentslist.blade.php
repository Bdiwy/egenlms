@extends('teacher.layouts.app')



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
                        <th>Student Name</th>
                        <th>Country</th>
                        <th>Gender</th>
                        <th>Age</th>
                        <th>Course Detials</th>
                        <th>History</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      <tr>
                        <td>Albert Cook</td>
                        <td>UK</td>
                        <td>Male</td>
                        <td>10</td>
                        <td>Arabic Language Course</td>
                        <td><a href="#" title="View History">View</a></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <!--/ Hoverable Table rows -->
@endsection


@section('scripts')

@endsection
