@extends('teacher.layouts.app')

@php
    $counter = 1;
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
                                <th>Course Name</th>
                                <th>History</th>
                                <th>Schedule</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($data as $item)
                                <tr>
                                    <td> {{ $counter++ }} </td>
                                    <td> {{ student_name($item->family_member_id) }} </td>
                                    <td> {{ course_name($item->course_id) }} </td>
                                    <td><a href="{{ route('teacher.history', $item->id) }}" title="View Notes"
                                            class="btn btn-label-success " target="_blank"><i
                                                class="fa-regular fa-eye me-1"></i> View history</a></td>
                                    <td><a href="javascript:;" title="View Schedule" data-session_id="{{ $item->id }}"
                                            class="get_schedual_teacher btn btn-label-primary" data-bs-toggle="modal"
                                            data-bs-target="#modalTop"><i class="fa-regular fa-clock me-1"></i> Show
                                            Schedule</a></td>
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


@endsection


@section('scripts')
    <script>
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
