@php
    use Carbon\Carbon;

    $headers = [
    $resource['header'] => $resource['route'].'.index',
    $resource['action'] => '#',
    ];
@endphp
@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/css/pages/app-calendar.css') }}" />
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/typeahead-js/typeahead.css') }}" />
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/fullcalendar/fullcalendar.css') }}" />
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/quill/editor.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/fonts/fontawesome.css') }}" />


@endsection
@section('content')
<!-- Header -->
@include('management.components.header')
@include('management.views.teachers.show_teacher_header')
<!-- /Header -->


<!-- Body -->


<!-- /Body -->


@endsection
@section('script')

<script src="{{ asset('storage/assets/js/pages-profile.js') }}"></script>
<script src="{{ asset('storage/assets/js/app-calendar-events.js') }}"></script>
<script src="{{ asset('storage/assets/js/app-calendar.js') }}"></script>
@endsection
