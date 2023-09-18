@php
use Carbon\Carbon;

$headers = [
$resource['header'] => $resource['route'].'.index',
$resource['action'] => '#',
];
@endphp
@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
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
</div>
@endsection