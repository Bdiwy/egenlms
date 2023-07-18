@extends('teacher.layouts.app')

@section('styles')

@endsection

@section('title', 'Teacher Dashboard')


@section('content')

<div class="card">
    <div class="card-header">
        <h6><strong>Today's Classes</strong></h6>
    </div>
    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Class Time</th>
                        <th>Student Name</th>
                        <th>Course Details</th>
                        <th>Prog</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <tr>
                        <td>2:00 PM</td>
                        <td>Sayed Fareed</td>
                        <td><a href="#" title="View Course Detials" target="_blank">Arabic Language Course</a></td>
                        <td><span class="badge bg-label-primary me-1">Regular (Pending)</span></td>
                        <td>
                            <button type="button" class="btn btn-label-success">Start</button>
                            <button type="button" class="btn btn-label-success">Requset Cancel</button>
                            <button type="button" class="btn btn-label-success">Enter Class Room</button>
                        </td>
                    </tr>
            </table>
        </div>
    </div>
</div>

@endsection


@section('scripts')

@endsection
