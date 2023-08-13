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
<div class="col-12 mb-4">
    @include('management.components.header')
</div>



<div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">

@include('management.views.teachers.teacher_header')

</div>
<div class="col-xl-8 col-lg-7 col-md-12 order-0 order-md-1">

    @include('management.views.teachers.teacher_nav')

    <div class="col-md-12 order-0 order-md-1">

    </div>


</div>



@endsection
@section('script')

<script src="{{ asset('storage/assets/js/pages-profile.js') }}"></script>
<script src="{{ asset('storage/assets/js/app-calendar-events.js') }}"></script>
<script src="{{ asset('storage/assets/js/app-calendar.js') }}"></script>
@endsection
