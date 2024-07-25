@extends('teacher.layouts.app')

@php
    $counter = 1;

@endphp

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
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
                                <th>Course Name</th>
                                <th>History</th>
                                <th>Schedule</th>
                                <th>Report For student</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($data as $item)

                                <tr>
                                    <td> {{ $counter++ }} </td>
                                    <td> {{ student_name($item->family_member_id) }} </td>
                                    <td> {{ course_name($item->course_id) }} </td>
                                    <td><a href="{{ route('teacher.history', $item->family_member_id) }}" title="View Notes"
                                            class="btn btn-label-success"><i
                                                class="fa-regular fa-eye me-1"></i> View history</a></td>
                                    <td><a href="javascript:;" title="View Schedule" data-session_id="{{ $item->id }}"
                                            class="get_schedual_teacher btn btn-label-primary" data-bs-toggle="modal"
                                            data-bs-target="#modalTop"><i class="fa-regular fa-clock me-1"></i> Show
                                            Schedule</a></td>
                                    <td> <a href="javascript:;" title="View Form Report" data-session_id="{{ $item->id }}"
                                            data-course_name="{{course_name($item->course_id)}}"
                                            data-teacher_id="{{$item->teacher_id}}"
                                            data-family-member-id="{{ $item->family_member_id }}" class="send_report btn btn-label-primary"
                                            data-bs-toggle="modal" data-bs-target="#modalTopForm">
                                            <i class="fa-regular fa-clock me-1"></i> Monthly Report
                                        </a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!--/ Hoverable Table rows -->

    <!-- Modal -->
    <div class="modal fade" id="modalTop" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTopTitle">Student Timetable</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="show_schedual_details">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
{{--    Model Form--}}
    <div class="modal fade" id="modalTopForm" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <form class="modal-content" action="{{route('student.student_progress.store')}}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTopTitle">Send Report</h5>
                </div>
                <div class="modal-body" >
                    <div class="row">
                        <div class="col-md-6">
                            <label for="" class="fw-bolder form-label mt-3">Month</label>
                            <select class="form-control" name="month">
                                @for ($i = 1; $i <= 12; $i++)
                                    @php
                                        $monthNumber = $i; // Change this to the desired month number
                                        // Use mktime to create a timestamp with the given month number
                                        $timestamp = mktime(0, 0, 0, $monthNumber, 1, date('Y'));
                                        // Use date to format the timestamp and get the month name
                                        $monthName = date('F', $timestamp);
                                    @endphp
                                    <option
                                        value="{{ $monthName . '-' . date('Y') }}">{{ $monthName . ' ' . date('Y') }}</option>
                                @endfor
                            </select>
                            <div class="form-group">
                                <label  class="fw-bolder form-label mt-3" for="achievements">Describe student's achievement over the month (in details)</label>
                                <textarea class="form-control" id="achievements" name="achievements"></textarea>
                            </div>
                            <div class="form-group">

                                <label class="fw-bolder form-label mt-3">How would you grade the student's learning progress</label>
                                <div>
                                    <input class="form-check-input" type="radio" id="excellent" name="learning_progress" value="Excellent">
                                    <label for="excellent">Excellent</label><br>
                                    <input  class="form-check-input" type="radio" id="very_good" name="learning_progress" value="Very Good (8 out of 10)">
                                    <label for="very_good">Very Good (8 out of 10)</label><br>
                                    <input  class="form-check-input" type="radio" id="good" name="learning_progress" value="Good">
                                    <label for="good">Good</label><br>
                                    <input class="form-check-input"  type="radio" id="very_slow_progress" name="learning_progress" value="Very Slow Progress">
                                    <label for="very_slow_progress">Very Slow Progress</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="fw-bolder form-label mt-3">Does the student appear Active and Focused during the class</label>
                                <div>
                                    <input  class="form-check-input" type="radio" id="always_focus" name="focus" value="Always">
                                    <label for="always_focus">Always</label><br>
                                    <input  class="form-check-input" type="radio" id="often_focus" name="focus" value="Often">
                                    <label for="often_focus">Often</label><br>
                                    <input  class="form-check-input" type="radio" id="sometimes_focus" name="focus" value="Sometimes">
                                    <label for="sometimes_focus">Sometimes</label><br>
                                    <input  class="form-check-input" type="radio" id="rarely_focus" name="focus" value="Rarely">
                                    <label for="rarely_focus">Rarely</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="fw-bolder form-label mt-3">How often does the student complete assigned homework or tasks</label>
                                <div>
                                    <input  class="form-check-input" type="radio" id="always_homework" name="homework_completion" value="Always">
                                    <label for="always_homework">Always</label><br>
                                    <input class="form-check-input"  type="radio" id="most_homework" name="homework_completion" value="Most of the time">
                                    <label for="most_homework">Most of the time</label><br>
                                    <input  class="form-check-input" type="radio" id="sometimes_homework" name="homework_completion" value="Sometimes">
                                    <label for="sometimes_homework">Sometimes</label><br>
                                    <input class="form-check-input"  type="radio" id="rarely_homework" name="homework_completion" value="Rarely">
                                    <label for="rarely_homework">Rarely</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="fw-bolder form-label mt-3">Does Student Come to sessions schedule on time</label>
                                <div>
                                            <input class="form-check-input"  type="radio" id="always_punctual" name="punctuality" value="Always">
                                    <label for="always_punctual">Always</label><br>
                                    <input  class="form-check-input" type="radio" id="often_punctual" name="punctuality" value="Often">
                                    <label for="often_punctual">Often</label><br>
                                    <input class="form-check-input"  type="radio" id="sometimes_punctual" name="punctuality" value="Sometimes">
                                    <label for="sometimes_punctual">Sometimes</label><br>
                                    <input  class="form-check-input" type="radio" id="rarely_punctual" name="punctuality" value="Rarely">
                                    <label for="rarely_punctual">Rarely</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="fw-bolder form-label mt-3 ">How many sessions does the student re-schedule for the month</label>
                                <div>
                                    <input  class="form-check-input" type="radio" id="none_reschedule" name="rescheduled_sessions" value="None">
                                    <label for="none_reschedule">None</label><br>
                                    <input  class="form-check-input" type="radio" id="one_reschedule" name="rescheduled_sessions" value="1">
                                    <label for="one_reschedule">1</label><br>
                                    <input  class="form-check-input" type="radio" id="two_reschedule" name="rescheduled_sessions" value="2">
                                    <label for="two_reschedule">2</label><br>
                                    <input class="form-check-input"  type="radio" id="more_than_two_reschedule" name="rescheduled_sessions" value="More than 2">
                                    <label for="more_than_two_reschedule">More than 2</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="fw-bolder form-label mt-3">Are there any other particular areas where the student needs additional support</label>
                                <textarea class="form-control" id="additional_support" name="additional_support"></textarea>
                            </div>
                            <div class="form-group mt-3">
                                <label class="fw-bolder form-label ">List the key learning objectives for upcoming month (plan)</label>
                                <textarea class="form-control" id="learning_objectives" name="learning_objectives"></textarea>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" id="family_member_id" name="family_member_id" value="">
                    <input type="hidden" id="teacher_id" name="teacher_id" value="">
                    <input type="hidden" id="course_name" name="course_name" value="">




                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>

@endsection


@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script>
        $(document).on('click', '.send_report', function() {
            var familyMemberId = $(this).data('family-member-id');
            var courseName = $(this).data('course_name');
            var teacherId = $(this).data('teacher_id');
            $('#family_member_id').val(familyMemberId);
            $('#course_name').val(courseName);
            $('#teacher_id').val(teacherId);
            // Open the modal
            $('#modalTopForm').modal('show');
        });

        $('.get_schedual_teacher').on('click', function(e) {
            e.preventDefault();
            var session_class_id = $(this).data('session_id');

            $.ajax({
                url: link + '/teacher/get-schedual',
                method: 'post',
                data: {
                    "id":session_class_id,
                    "_token":"{{csrf_token()}}"
                },
                beforeSend: function() {

                    $('#show_schedual_details').html(`<div class="text-center"><span class="spinner-border text-white me-2 align-self-center loader-sm"></span></div>`);

                }, // before
                success: function(data) {
                    if (data.status == "1") {

                        $('#show_schedual_details').html('').append(``+data.daty+``);
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: data.msg,
                            icon: 'error',
                            padding: '2em'
                        })

                    }

                }, // success
                error: function(data) {
                    $('.' + element).html('');
                    var response = JSON.parse(data.responseText);

                    Swal.fire({
                        title: 'Error',
                        text: data.msg,
                        icon: 'error',
                        padding: '2em'
                    })

                    $.each(response.errors, function(key, val) {
                        $("#" + key + "Errors").text(val);
                    })

                }
            }); // ajax

        })
    </script>
@endsection
