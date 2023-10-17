@php
    use Carbon\Carbon;
@endphp
@extends('management.layouts.app')
@permission('time-convertor')
    @section('styles')
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/tagify/tagify.css') }}" />
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}" />
    @endsection


    @section('content')
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h4>Convert Timezone</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <label for="select2_fromtimezone">Time</label>
                            <input type="time" name="from_time" id="time" class="form-control time-picker" placeholder="H:M">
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
                                    <span>{{$Time->timezone}}</span>
                                    <span id="{{$Time->timezone}}" class="time badge bg-label-primary"></span>
                                    <button type="button" class="btn rounded-pill btn-icon btn-label-danger">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>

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
        <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
        <script src="{{ asset('storage/assets/js/forms-selects.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/sortablejs/sortable.js') }}"></script>
        <script src="{{ asset('storage/assets/js/extended-ui-drag-and-drop.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>


        <script>
            function LondonTime() {
                var timezone = 'Europe/London';
                var currentTime = moment().tz(timezone);
                var h = currentTime.hours();
                var m = currentTime.minutes();
                var s = currentTime.seconds();
                m = checkTime(m);
                s = checkTime(s);
                var ampm = h >= 12 ? 'PM' : 'AM';
                h = h % 12;
                h = h ? h : 12;
                document.getElementById('london_time').innerHTML = h + ":" + m + ":" + s + " " + ampm;
                setTimeout(LondonTime, 1000);
            }

            function checkTime(i) {
                if (i < 10) {
                    i = "0" + i;
                }
                return i;
            }
            LondonTime();
        </script>


        <script>
            $(function() {

                $('.time-picker').flatpickr({
                    enableTime: true,
                    noCalendar: true,
                })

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
                            "type":'1'
                        },

                        beforeSend: function() {
                            // $('#backData').html('<div class="loader"></div>');
                        },
                        success: function(data) {
                            $('#result').html(data.result);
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
                            "type":'2'
                        },

                        beforeSend: function() {
                            // $('#backData').html('<div class="loader"></div>');
                        },
                        success: function(data) {
                            $('#result').html(data.result);
                        },

                    })
                });
            })
        </script>
    @endsection
@endpermission
