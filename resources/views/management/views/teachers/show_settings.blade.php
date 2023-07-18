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
@endsection
@section('content')
<!-- Header -->
@include('management.components.header')
@include('management.views.teachers.show_teacher_header')
<!-- /Header -->




@endsection
@section('script')
<script src="{{ asset('storage/assets/js/pages-profile.js') }}"></script>
@endsection