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
                                <th>Feedback About course</th>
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
                                                class="ms-2">View</a></td>
                                        <td> <a href="javascript:;" title="View Form Report" data-student_id="{{ $student->id }}"
                                                data-teacher_id="{{ $course->teacher_id }}" class="send_report btn btn-label-primary"
                                                data-bs-toggle="modal" data-bs-target="#modalTopForm">
                                                <i class="fa-regular fa-clock me-1"></i> Feedback
                                            </a></td>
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
{{--    model form--}}
    <div class="modal fade" id="modalTopForm" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content" action="{{route('teacher.feedback')}}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bolder mt-3" id="modalTopTitle">Feedback about your teacher</h5>
                </div>
                <div class="modal-body">
                    <input class="form-control" type="hidden" id="student_name" name="student_name" required>
                    <input class="form-control" type="hidden" id="teacher_name" name="teacher_name" required>

                    <label for="teacher_rating " class="fw-bolder mt-3">How would you rate your teacher?</label>
                    <input class="form-control" type="range" id="teacher_rating" name="teacher_rating" min="1" max="5" step="1" value="3">
                    <span class="form-control" id="rating_value">3</span>

                    <label for="class_interactive"  class="fw-bolder mt-3">To what extent is the class interactive?</label>
                    <input class="form-control" type="range" id="class_interactive" name="class_interactive" min="1" max="5" step="1" value="3">
                    <span class="form-control" id="interactive_value">3</span>

                    <label for="see_hear"  class="fw-bolder mt-3">Can you see and hear your teacher very well? *</label>
                    <select class="form-control" id="see_hear" name="see_hear" required>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>

                    <label for="like_teacher"  class="fw-bolder mt-3">What do you like about your teacher & his/her teaching style? *</label>
                    <textarea class="form-control" id="like_teacher" name="like_teacher" rows="4" cols="50" required></textarea>

                    <label for="complain"  class="fw-bolder mt-3">Do you complain about anything? (so that we work on improving it). *</label>
                    <textarea class="form-control" id="complain" name="complain" rows="4" cols="50" required></textarea>

                    <label for="additional_comment"  class="fw-bolder mt-3">Additional comment (optional):</label>
                    <textarea class="form-control" id="additional_comment" name="additional_comment" rows="4" cols="50"></textarea>
                </div>
                <div class="modal-footer">
                    <button  type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
    <!--/ Hoverable Table rows -->
@endsection



@section('scripts')
    <script>
        const rating = document.getElementById('teacher_rating');
        const ratingValue = document.getElementById('rating_value');
        rating.addEventListener('input', function() {
            ratingValue.textContent = rating.value;
        });

        const interactive = document.getElementById('class_interactive');
        const interactiveValue = document.getElementById('interactive_value');
        interactive.addEventListener('input', function() {
            interactiveValue.textContent = interactive.value;
        });
    </script>
<script>
    $(document).on('click', '.send_report', function() {
        var familyMemberId = $(this).data('student_id');
        var teacherMemberId = $(this).data('teacher_id');
        $('#student_name').val(familyMemberId);
        $('#teacher_name').val(teacherMemberId);
        // Open the modal
        $('#modalTopForm').modal('show');
    });
</script>
@endsection
