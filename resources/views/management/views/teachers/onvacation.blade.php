@php
    $counter = 1;
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
@endsection
@permission('vacation')
@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Teacher on vacation</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('management.teachers.teacher_on_vacation_store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="row">
                                <div class="col-12 mb-4">
                                    <label for="" class="form-label">From</label>
                                    <input type="date" id="" value="{{ old('from') }}" name="from"
                                        placeholder="YYYY-MM-DD" class="form-control basicFlatpickr" autocomplete="off">
                                </div>
                                 <input type="hidden" name='teacher_id' value="{{ request()->segment(3) }}">
                                <div class="col-12 mb-4">
                                    <label for="" class="form-label">To</label>
                                    <input type="date" id="" value="{{ old('to') }}" name="to"
                                        placeholder="YYYY-MM-DD" class="form-control basicFlatpickr" autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="button mt-4">
                        <button type="submit" class="btn btn-primary">Submit vacation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@endpermission
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script>
        $(function() {
            $('.basicFlatpickr').flatpickr();
        });
    </script>
@endsection
