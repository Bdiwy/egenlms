@extends('management.layouts.app')
@permission('staff-members')
    @section('styles')
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">

    @endsection
    @section('title', 'Dashboard')

@section('content')
    <div class="col-12">
        <!-- Hoverable Table rows -->
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <form action="{{ url('management/admins/appear/' . $id) }}" method="get">
                    <input type="hidden" name="action" id="action" value="">
                    <button type="submit" onclick="setAction('all')" class="{{ request('action') == 'all' ? 'btn btn-primary me-2' : 'btn btn-label-primary me-2' }}">All Activities</button>
                    <button type="submit" onclick="setAction('course')"  class="{{ request('action') == 'course' ? 'btn btn-primary me-2' : 'btn btn-label-primary me-2' }}">Course</button>
                    <button type="submit" onclick="setAction('Teacher')"  class="{{ request('action') == 'Teacher' ? 'btn btn-primary me-2' : 'btn btn-label-primary me-2' }}">Teacher</button>
                    <button type="submit" onclick="setAction('Parent')"  class="{{ request('action') == 'Parent' ? 'btn btn-primary me-2' : 'btn btn-label-primary me-2' }}">Parent</button>
                    <button type="submit" onclick="setAction('class')"  class="{{ request('action') == 'class' ? 'btn btn-primary me-2' : 'btn btn-label-primary me-2' }}">Classes</button>
                    <button type="submit" onclick="setAction('Login')"  class="{{ request('action') == 'Login' ? 'btn btn-primary me-2' : 'btn btn-label-primary me-2' }}">Login</button>

                </form>
{{--                <span>This is  ensures the form is submitted correctly with the selected type value from the dropdown.</span>--}}
            </div>
        </div>
            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between">
                    <form action="{{ url('management/admins/appear/' . $id) }}" method="get">
                        <input type="hidden" name="type" id="type" value="">
                        <input type="hidden" name="action"  value="{{$types}}">
                        @if($types=='Login')
                        @else
                            <button type="submit" onclick="setType('all')" class="{{ request('type') == 'all' ? 'btn btn-primary me-2' : 'btn btn-label-primary me-2' }}">All Activities</button>
                            <button type="submit" onclick="setType('created')" class="{{ request('type') == 'created' ? 'btn btn-primary me-2' : 'btn btn-label-primary me-2' }}">Created</button>
                            <button type="submit" onclick="setType('updated')" class="{{ request('type') == 'updated' ? 'btn btn-primary me-2' : 'btn btn-label-primary me-2' }}">Updated</button>
                            <button type="submit" onclick="setType('deleted')" class="{{ request('type') == 'deleted' ? 'btn btn-primary me-2' : 'btn btn-label-primary me-2' }}">Deleted</button>
                        @endif

                    </form>
                </div>
                    <h5 class="card-header">{{$titlelabel}}</h5>
                    <div class="card-body">
                        <ul class="timeline">
                            @php
                                $style_of_dots = ['primary', 'success', 'warning', 'info'];
                            @endphp

                            @foreach ($timeline as $index => $timelines)
                                <li class="timeline-item timeline-item-transparent">
                        <span class="timeline-point-wrapper"><span
                                class="timeline-point timeline-point-{{ $style_of_dots[array_rand($style_of_dots)] }}"></span></span>
                                    <div class="timeline-event">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <div class="timeline-header mb-1">
                                                    <h6 class="mb-0">{{ ucwords($timelines->description) }} </h6>
                                                    <small
                                                        class="text-muted">{{ Carbon\Carbon::parse($timelines->created_at)->isoFormat('Do MMMM YYYY, hh:mm A') }}</small>
                                                </div>
                                                <p class="mb-2">{{ admin_name($timelines->causer_id) }}
                                                    {{ ucwords($timelines->description) }} {{ ucwords($timelines->log_name) }} </p>
                                            </div>
                                            @if (ucwords($timelines->description) == 'Updated')
                                                <div>
                                                    <button type="button" class="btn btn-label-primary getDetaislData"
                                                            data-type="updated" data-id="{{ $timelines->id }}"
                                                            data-link="{{ $timelines->subject_id }}"
                                                            data-token="{{ csrf_token() }}" data-bs-toggle="modal"
                                                            data-bs-target="#logdetailsModal">
                                                        Show details
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @endforeach

                            <li class="timeline-end-indicator">
                                <i class="bx bx-check-circle"></i>
                            </li>
                        </ul>
                        <div class="text-end">
                            {{ $timeline->links() }}
                        </div>
                    </div>
                </div>
    </div>
    <div class="modal" id="modalTop" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id=""><span class="badge bg-label-primary">Student Timetable</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover">
                            <thead>
                            <tr>
                                <th>Week Days</th>
                                <th>Time</th>
                                <th>Duration</th>
                            </tr>
                            </thead>
                            <tbody class="table-border-bottom-0" id="schedule-body">
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>

        </div>

    </div>
    <div class="modal fade" id="logdetailsModal" tabindex="-1" aria-labelledby="logdetailsModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="logdetailsModalLabel">Details</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="backData">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        function setAction(action) {
            document.getElementById('action').value = action;
        }
        // function setAction(type) {
        //     document.getElementById('type').value = type;
        // }
    </script>
    <script>
        $('.course_details').on('click', function (e) {
            e.preventDefault();
            var num = $(this).data('id');
            var getCoursesUrl = ("{{ url('/management/get-course-schedule/') }}") + '/' + num;
            $.ajax({
                url: getCoursesUrl,
                type: 'get',
                success: function (data) {
                    $("#schedule-body").html('');
                    allCourseSchedule = data;
                    if (allCourseSchedule.length) {
                        allCourseSchedule.forEach((schedule) => {
                            let element = `<tr>

                            <td> ${schedule.value}</td>
                            <td> ${schedule.time}</td>
                            <td> <span class='badge bg-label-primary'>${schedule.duration} mins</span> </td>
                            </tr>`

                            $("#schedule-body").append(element);
                        });
                    } else {
                        $("#schedule-body").append(
                            '<tr> <td colspan="10" class="text-center" style="font-weight: bold;font-size: x-large;color: red;"> No Schedule Found </td>  </tr>'
                        );
                    }
                }
            });
        })
        $('.deleteStud').on('click', function (e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Delete</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Delete!",
                cancelButtonText: 'Nope, cancel it',
                customClass: {
                    confirmButton: "btn btn-primary mr-2",
                    cancelButton: "btn btn-danger ml-3"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });
        $('.getDetaislData').on('click', function (e) {
            var token = $(this).data('token');
            var id = $(this).data('id');
            var link = $(this).data('link');
            $.ajax({
                url: "{{ route('management.member_course.history.getdetails') }}",
                method: 'post',
                data: {
                    "_token": token,
                    "id": id,
                    'link':link,
                },

                beforeSend: function () {
                    $('#backData').html('<div class="loader"></div>');
                },
                success: function (data) {
                    if (data.status == '1') {
                        console.log(data.msg);
                        $('#backData').html(data.msg);
                    }
                },

            })
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectElement = document.getElementById('filter_select');
            const formElement = document.getElementById('fillter_form');

            // Listen for the change event on the select element
            selectElement.addEventListener('change', function() {
                // Submit the form when the select value changes
                formElement.submit();
            });
        });
    </script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script>
        function setType(type) {
            document.getElementById('type').value = type;
        }
    </script>
    <script>
        // const button = document.getElementById('kt_docs_sweetalert_html');
        $('.deleteStud').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Delete</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Delete!",
                cancelButtonText: 'Nope, cancel it',
                customClass: {
                    confirmButton: "btn btn-primary mr-2",
                    cancelButton: "btn btn-danger ml-3"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });
    </script>
@endsection
@else
@section('content')
    @include('management.components.header')
    <div class="middle-content container-xxl p-0 d-flex justify-content-center">
        <div class="badge bg-label-warning mt-2 mb-2 ms-2 me-2">
            <span class="mt-2 mb-2">You Don't Have Permission To View This Page<br><br>Contact Your Owner For
                More Info</span>
        </div>
    </div>
@endsection
@endpermission
