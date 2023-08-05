@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/card-analytics.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css') }}">
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
@endsection


@section('content')


<div class="card mb-4">
    @include('management.views.accountant.header')
</div>

<ul class="nav nav-pills flex-column flex-md-row mb-3">
    @include('management.views.accountant.menue')
</ul>

<div class="card">
    @include('management.views.accountant.income')
</div>
@endsection



@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>


{{-- <script src="{{ asset('storage/assets/js/tables-datatables-basic.js') }}"></script> --}}


<script>
$(function() {

    $('.basicFlatpickr').flatpickr({
        // mode: 'date',
    })
})
</script>
@endsection