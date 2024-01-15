@php
    use Carbon\Carbon;
    $headers = [];
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
    <style>
        td,
        th {
            padding: 0 !important;
            vertical-align: middle
        }
    </style>
@endsection
@section('content')
    <div class="col-12 mb-4">
        @include('management.components.header')
    </div>

    {{-- <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">

        @include('management.views.teachers.teacher_header')

    </div> --}}
    {{-- <div class="col-xl-8 col-lg-7 col-md-12 order-0 order-md-1"> --}}
    <div class="col-12">

        <div class="card">
            <div class="card-bady ms-2 mt-2 me-2 mb-2">
                <form action="{{ route('management.teachers.schedule.update', 1) }}" method="POST">
                    <div class="col-md-4">
                        <select class="select2 form-control w-10">
                            @foreach ($parents_children_data as $parent_id => $parent_children)
                                @foreach ($parent_children as $parent_name => $children)
                                    <option value="{{ $parent_id }}">{{ $parent_name }}</option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mt-3">
                        <select class="select2 form-control w-10">
                            @foreach ($parents_children_data as $parent_id => $parent_children)
                                @foreach ($parent_children as $parent_name => $children)
                                    <option value="{{ $parent_id }}">{{ $parent_name }}</option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex mt-3 mb-3 justify-content-start">
                        <div class="input-group-text">
                            <input class="form-check-input check_btn_click" id="flexCheckDefault0" name="request_type"
                                checked type="radio" value="1">
                            <label for="flexCheckDefault0" class="mt-1 ms-2"> Create New Child </label>
                        </div>
                        <div class="input-group-text ms-4">
                            <input class="form-check-input check_btn_click" id="flexCheckDefault1" name="request_type"
                                type="radio" value="2">
                            <label for="flexCheckDefault1" class="mt-1 ms-2"> Choose Existing Child
                            </label>
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-end mt-2">
                        <button class="btn btn-primary" type="submit"> Submit </button>
                    </div>
                </form>


            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Select Parent",
            });
        });
    </script>
@endsection
