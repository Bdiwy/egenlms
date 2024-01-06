@extends('student.layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}"> --}}

    <style>
        td {
            vertical-align: middle;
            /* You can change this value to 'top', 'bottom', 'middle', etc. */
        }
    </style>
@endsection

@section('content')
    <!-- Hoverable Table rows -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="demo-inline-spacing">Today's Classes</h5>
                <form action="" method="GET">
                    <div class="col-4 d-flex">
                        <div class="input-group">
                            <div class="input-group-text"> Date </div>
                            <input type="date" name="date" value="{{ $today }}" placeholder="MM/DD/YYYY"
                                class="basicFlatpickr form-control">
                        </div>
                        <button type="submit" class="btn btn-label-primary ms-2">Search</button>
                    </div>
                </form>

            </div>
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Class Date</th>
                                <th>Class Time</th>
                                <th>Student Name</th>
                                <th>Teacher Name</th>
                                <th>Course Name</th>
                                <th>Subscription</th>
                                <th>Class Status</th>
                                <th>History</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($sname as $item)
                                <tr>
                                    <td>{{ date('Y-m-d', strtotime($item->student_date)) }}</td>
                                    <td>{{ date('g:i A', strtotime($item->student_time)) }}</td>
                                    <td>{{ student_name($item->student_id) }}</td>
                                    <td>{{ teacher_name($item->teacher_id) }}</td>
                                    <td>
                                        {{ course_name($item->active_course_id) }}
                                        <div>
                                            <small>Duration <span class="badge bg-primary">({{ $item->duration }})
                                                    m</span></small>
                                        </div>
                                    </td>

                                    <td>{!! hours_left($item->member_course_id, $item->type) !!}</td>

                                    <td><span data-status="{{ $item->id }}">{!! getStatusBadge($item->status) !!}</span></td>


                                    <td><a href="{{ route('student.history', $item->student_id) }}" title="View Notes"
                                            class="ms-2">View</a></td>
                                    <td class="actions{{ $item->id }}">
                                        @if ($today_search == $item->student_date)
                                            @if ($item->status == '1')
                                                <a type="button" class="btn btn-label-primary enter_class"
                                                    data-session_id="{{ $item->id }}"
                                                    href="{{ meating_link($item->teacher_id) }}">Enter</a>
                                                <a type="button" class="btn btn-label-secondary cancel__btn"
                                                    data-bs-toggle="modal" data-bs-target="#modalTop"
                                                    data-class_date="{{ $item->student_date }}"
                                                    data-class_time="{{ $item->student_time }}"
                                                    data-teacher_id="{{ $item->teacher_id }}"
                                                    data-class_id="{{ $item->id }}">Cancel</a>
                                            @endif
                                            @if ($item->status == '2' or $item->status == '10')
                                                <a type="button" class="btn btn-label-primary enter_class"
                                                    data-session_id="{{ $item->id }}"
                                                    href="{{ meating_link($item->teacher_id) }}">Enter Again</a>
                                            @endif
                                        @endif
                                    </td>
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
    <div class="modal modal-top fade" id="modalTop" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content" id="cancel_form__request" action="" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTopTitle">Request Cancel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <input type="hidden" name="class_id" class="class_id_form_add_queue">
                <input type="hidden" name="teacher_id" class="teacher_id_form_form_cancel">

                <div class="modal-body">
                    <div class="d-flex justify-content-between mb-4 ">
                        <div class="input-group">
                            <div class="input-group-text">
                                <input name="type" id="reschedual" class="form-check-input changeOption" value="0"
                                    type="radio">
                                <label for="reschedual" class="h6 ms-2 mb-0 ">Reschedule Class</label>
                            </div>
                        </div>
                        <div class="input-group">
                            <div class="input-group-text">
                                <input id="automakup" name="type" class="form-check-input changeOption" value="1"
                                    type="radio" checked>

                                <label for="automakup" class="h6 ms-2 mb-0 ">
                                    Auto Make-up Class
                                    <small class="d-block" style="font-size: 11px">This option will add new session in end
                                        of course</small>
                                </label>
                            </div>
                        </div>

                    </div>

                    <div style="display: none;" class="markClassClass__parent">
                        <label class="fw-bolder mt-3">Select new date and time</label>
                        <div class="d-flex justify-content-between">
                            <input type="date" placeholder="MM/DD/YYYY" id="reschadualData"
                                class="form-control basicFlatpickr_scheduaal" name="date">
                            <small class="text-danger" id="dateErrors"></small>
                            <input type="time" id="reschadualTime"
                                class="form-control our_time_picker flatpickr-input  ms-2" placeholder="HH:MM"
                                name='time'>
                            <small class="text-danger" id="timeErrors"></small>

                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary modalCancel"
                        data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-label-primary">Send</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    {{-- <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script> --}}
@endsection
