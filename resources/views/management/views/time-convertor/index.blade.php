@php
    use Carbon\Carbon;
@endphp
@extends('management.layouts.app')
    @section('styles')
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
        {{-- <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/tagify/tagify.css') }}" /> --}}
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}" />
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    @endsection
    @section('content')
    <div>
        <div class="button d-flex justify-content-start">
           <a href="{{ route('management.timezone') }}" style="padding-right:10px ">
            <button type="button" class="my-2 btn btn-primary"> Timezone Settings</button>
        </a>
        {{-- <a href="{{ route('management.timezone.conv') }}">
            <button type="button" class="my-2 btn btn-primary">
                Timezone Settings Converter</button>
        </a> --}}
        </div>
    </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h4>Convert Timezone</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <label for="select2_fromtimezone">Time</label>
                            <input type="time" name="from_time" id="time" class="form-control time-picker"
                                placeholder="H:M">
                        </div>
                        <div class="col-6">
                            <label for="select2_fromtimezone">From timezone</label>
                            <select id="select2_fromtimezone" class="from select2 form-select form-conntrol"
                                data-placeholder="From Time zone">
                                <option value=""></option>
                                @foreach ($data as $item)
                                    <option value="{{ $item->name }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="select2_fromtimezone">To timezone</label>
                            <select id="select2_totimezone" class="to select2 form-select form-conntrol"
                                data-placeholder="To Timezone">
                                <option value=""></option>
                                @foreach ($data as $item)
                                    <option value="{{ $item->name }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12 mt-4">
                            <span>Result: <h2 id="result" class="badge bg-info">00:00</h2></span>
                        </div>
                        <div>
                            <div class="button d-flex justify-content-end">
                                <button type="button" id="convertButton" class="btn btn-label-primary"><i
                                        class="fa-solid fa-bolt me-1"></i> Convert</button>
                                <button type="button" id="convertButtonSave" class="btn btn-label-info ms-2"><i
                                        class="fa-regular fa-bookmark me-1"></i> Convert and save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-md-6">
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Saved Timezones</h4>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush" id="pending-tasks">
                                @foreach ($TimeConvertor as $Time)
                                    <li
                                        class="list-group-item drag-item cursor-move d-flex justify-content-between align-items-center">
                                        <span>{{ $Time->timezone }}</span>
                                        <span id="{{ $Time->timezone }}" class="time badge bg-label-primary">
                                            @php
                                                $currentDate = Carbon::now($Time->timezone); // Current date and time
                                                // Convert the time to the desired timezone
                                                // $convertedTime = $currentDate->setTimezone(teacher_tz($member_course->teacher_id));

                                                // Format the converted time as 'h:i a'
                                                echo $formattedTime = $currentDate->format('H:i:s');
                                            @endphp
                                        </span>
                                        <form action="{{ route('management.delete_timeConvertor', $Time->id) }}"
                                            style="display: inline-block" method="POST">
                                            <a href="#"
                                                class="deleteStud dropdown-item btn rounded-pill btn-icon btn-label-danger">
                                                @csrf
                                                @method('DELETE')
                                                <i class="fa-solid fa-trash-can"></i>
                                            </a>
                                        </form>

                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection


    @section('scripts')
        <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
        <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
        <script src="{{ asset('storage/assets/js/forms-selects.js') }}"></script>
        {{-- <script src="{{ asset('storage/assets/vendor/libs/sortablejs/sortable.js') }}"></script>
        <script src="{{ asset('storage/assets/js/extended-ui-drag-and-drop.js') }}"></script> --}}

        <script>
            $(function() {
                function updateTime() {
                    $('.time').each(function() {
                        var currentTime = $(this).text();
                        var timeArray = currentTime.split(':');
                        var hours = parseInt(timeArray[0]);
                        var minutes = parseInt(timeArray[1]);
                        var seconds = parseInt(timeArray[2].split(' ')[0]);

                        // Add one second
                        seconds++;

                        // Determine if it's AM or PM
                        var period = (hours >= 12) ? 'PM' : 'AM';

                        // Handle cases where seconds go over 59, and update minutes and hours accordingly
                        if (seconds >= 60) {
                            seconds = 0;
                            minutes++;
                            if (minutes >= 60) {
                                minutes = 0;
                                hours++;
                                if (hours >= 12) {
                                    hours = 1;
                                }
                            }
                        }

                        // Format the time and update the element text
                        var updatedTime = (hours < 10 ? '0' : '') + hours + ':' + (minutes < 10 ? '0' : '') +
                            minutes + ':' + (seconds < 10 ? '0' : '') + seconds + ' ' + period;
                        $(this).text(updatedTime);
                    });
                }

                // Call updateTime function every second
                setInterval(updateTime, 1000);

                $('.time-picker').flatpickr({
                    enableTime: true,
                    noCalendar: true,
                })

                $('.deleteStud').on('click', function(e) {
                    e.preventDefault();
                    var form = $(this).parents('form');
                    Swal.fire({
                        html: `Are you sure ?`,
                        icon: "question",
                        buttonsStyling: false,
                        showCancelButton: true,
                        confirmButtonText: "Yes !",
                        cancelButtonText: 'Nope, cancel it',
                        customClass: {
                            confirmButton: "btn btn-primary",
                            cancelButton: "btn btn-danger"
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });

                });

                $('#convertButton').on('click', function() {
                    var time = $('#time').val();
                    var from = $('.from').val();
                    var to = $('.to').val();
                    $.ajax({
                        url: link + '/management/get-timeConvertor',
                        method: 'get',
                        data: {
                            "time": time,
                            "from": from,
                            "to": to,
                            "type": '1'
                        },

                        beforeSend: function() {
                            // $('#backData').html('<div class="loader"></div>');
                            $('#convertButton').html(
                                `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                            );

                        },
                        success: function(data) {
                            $('#result').html(data.result);
                            $('#convertButton').html(
                                `<i class="fa-solid fa-bolt me-1"></i> Convert`);

                        },

                    })
                });
                $('#convertButtonSave').on('click', function() {
                    var time = $('#time').val();
                    var from = $('.from').val();
                    var to = $('.to').val();
                    $.ajax({
                        url: link + '/management/get-timeConvertor',
                        method: 'get',
                        data: {
                            "time": time,
                            "from": from,
                            "to": to,
                            "type": '2'
                        },

                        beforeSend: function() {
                            $('#convertButtonSave').html(
                                `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                            );
                            // $('#backData').html('<div class="loader"></div>');
                        },
                        success: function(data) {
                            $('#result').html(data.result);
                            $('#convertButtonSave').html(
                                `<i class="fa-regular fa-bookmark me-1"></i> Convert and save`);
                        },

                    })
                });
            })
        </script>
    @endsection
