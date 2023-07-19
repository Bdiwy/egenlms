@extends('teacher.layouts.app')



@section('styles')

@endsection

@section('title', 'Teacher Dashboard')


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
                        <th></th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      <tr>
                        <td>Albert Cook</td>
                        <td>UK</td>
                        <td>Male</td>
                        <td>10</td>
                        <td><a href="#" title="View Course Detials">Arabic Language Course <p><small>(View)</small></p></a></td>
                        <td><div class="btn-group" role="group" aria-label="Basic example">
                            <button type="button" class="btn btn-outline-success"><span><i class="fa-regular fa-square-plus fa-lg" style="color: #6290df;"></i></span></button>
                            <button type="button" class="btn btn-outline-success">Middle</button>
                            <button type="button" class="btn btn-outline-success">Right</button>
                          </div>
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
