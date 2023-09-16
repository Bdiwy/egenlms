@php
use Carbon\Carbon;
@endphp
@extends('management.layouts.app')
@section('styles')

<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">

<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/typeahead-js/typeahead.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/tagify/tagify.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/typeahead-js/typeahead.css') }}" />

<script src="{{ asset('storage/assets/vendor/js/helpers.js') }}"></script>

<script src="{{ asset('storage/assets/vendor/js/template-customizer.js') }}"></script>
<script src="{{ asset('storage/assets/js/config.js') }}"></script>

@endsection


@section('content')

<div class="col-12 mb-4">
    <div class="card">
        <div class="card-header">
            <h4>Convert Timezone</h4>
        </div>
        <div class="card-body">
            <div class="col-md-12 mb-4">
                <div class="row">
                    <label for="select2_fromtimezone">Time</label>
                    <div class="col-md-12 mb-4 d-flex justify-content-start">
                        <div class="col-4">
                            <input type="time" name="from_time" class="form-control time-picker" placeholder="HH:MM">
                        </div>
                        <div class="col-4 ms-2">
                            <select id="select2_fromtimezone" class="select2 form-select form-conntrol"
                                data-placeholder="From Timezone">
                                <option value=""></option>
                                @foreach ($data as $item)
                                <option value="{{ $item->country_id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-4 ms-2">
                            <select id="select2_totimezone" class="select2 form-select form-conntrol"
                                data-placeholder="To Timezone">
                                <option value=""></option>
                                @foreach ($data as $item)
                                <option value="{{ $item->country_id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                    <div class="col-md-12 d-flex justify-content-start">
                        <div class="col-6">
                            <span>Result: <span id="result"></span></span>
                        </div>
                    </div>
                    <div>
                        <div class="button d-flex justify-content-end">
                            <button type="button" id="convertButton" class="btn btn-label-primary">Convert</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="col-12">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Common Timezones</h4>
                    <div class="col-md-6">
                        <div class="select2-primary">
                            <select id="select2Primary" class="select2 form-select" multiple>
                                <option value="" selected></option>
                                @foreach ($data as $item)
                                <option value="{{ $item->country_id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 col-12 mb-md-0 mb-4">
                            <ul class="list-group list-group-flush" id="pending-tasks">
                                <li
                                    class="list-group-item drag-item cursor-move d-flex justify-content-between align-items-center">
                                    <span>London</span>
                                    <span id="london_time" class="badge bg-label-primary"></span>
                                    <button type="button" class="btn rounded-pill btn-icon btn-label-danger">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>

                                </li>
                                <li
                                    class="list-group-item drag-item cursor-move d-flex justify-content-between align-items-center">
                                    <span>New York</span>
                                    <span id="new_york" class="badge bg-label-primary"></span>
                                    <button type="button" class="btn rounded-pill btn-icon btn-label-danger">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>

                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6 col-12 mb-md-0 mb-4">
                            <ul class="list-group list-group-flush" id="completed-tasks">
                                <li
                                    class="list-group-item drag-item cursor-move d-flex justify-content-between align-items-center">
                                    <span>Toronto</span>
                                    <span id="toronto" class="badge bg-label-primary"></span>
                                    <button type="button" class="btn rounded-pill btn-icon btn-label-danger">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </li>
                                {{-- <li
                                    class="list-group-item drag-item cursor-move d-flex justify-content-between align-items-center">
                                    <span> Fix validation bugs and commit.</span>
                                    <img class="rounded-circle" src="../../assets/img/avatars/2.png" alt="avatar"
                                        height="32" width="32" />
                                </li> --}}
                            </ul>
                        </div>
                    </div>
                    <div class="button d-flex justify-content-end">
                        <button type="button" id="save" class="btn btn-label-primary">Save Changes</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection


@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js')}}"></script>
<script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
<script src="{{ asset('storage/assets/js/forms-selects.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/sortablejs/sortable.js') }}"></script>
<script src="{{ asset('storage/assets/js/extended-ui-drag-and-drop.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js">
</script>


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

function New_York() {
    var timezone = 'America/New_York';
    var currentTime = moment().tz(timezone);
    var h = currentTime.hours();
    var m = currentTime.minutes();
    var s = currentTime.seconds();
    m = checkTime(m);
    s = checkTime(s);
    var ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12;
    h = h ? h : 12;
    document.getElementById('new_york').innerHTML = h + ":" + m + ":" + s + " " + ampm;
    setTimeout(New_York, 1000);
}

function checkTime(i) {
    if (i < 10) {
        i = "0" + i;
    }
    return i;
}
New_York();

function Toronto() {
    var timezone = 'America/Toronto';
    var currentTime = moment().tz(timezone);
    var h = currentTime.hours();
    var m = currentTime.minutes();
    var s = currentTime.seconds();
    m = checkTime(m);
    s = checkTime(s);
    var ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12;
    h = h ? h : 12;
    document.getElementById('toronto').innerHTML = h + ":" + m + ":" + s + " " + ampm;
    setTimeout(Toronto, 1000);
}

function checkTime(i) {
    if (i < 10) {
        i = "0" + i;
    }
    return i;
}
Toronto();
</script>


<script>
$(function() {

    $('.time-picker').flatpickr({
        enableTime: true,
        noCalendar: true,
    })
})
</script>

@endsection