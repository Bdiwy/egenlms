@extends('management.layouts.app')

@php
    $counter = 1;
@endphp

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet"
          href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}"/>
@endsection

@permission('search-teacher')
@section('content')
    <div class="col-12">

        <div class="card">
            <div class="card-header">
                <h6>Search Schedule <span class="badge bg-label-primary">Teacher timezone</span>
                    <p class="text-muted"><small>Search for an available & specific time among the
                            teacher's timetable</small></p>
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('management.search.teacher_available') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="row">
                                <div class="col-md-12 col-lg-6 mb-4">
                                    <label for="timepicker-basic" class="form-label">From</label>
                                    <input type="text" id="timepicker-basic" value="{{ old('from') }}" name="from"
                                           placeholder="H:M" class="form-control time-picker" autocomplete="off">
                                </div>
                                <div class="col-md-12 col-lg-6 mb-4">
                                    <label for="timepicker-basic1" class="form-label">To</label>
                                    <input type="text" id="timepicker-basic1" name="to" placeholder="H:M"
                                           value="{{ old('to') }}" class="form-control time-picker" autocomplete="off">
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <label for="" class="form-label d-block">Select category</label>
                            <select id="select2_course_select" class="select2 form-select form-conntrol"
                                    data-placeholder="Filter Categories" multiple name="category_selected[]">
                                <option value="">Select Categories</option>
                                <option value="all">All teachers</option>

                                @foreach ($teachercategory as $cate)
                                    <option value="{{ $cate->id }}">{{ $cate->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label d-block">Filter By</label>
                            <div>
                                <input id="filter_by_available" class="form-check-input" type="checkbox"
                                       name="filter_by_available">
                                <label for="filter_by_available" class="form-label">Availability</label>
                                <input id="filter_by_courses" class="form-check-input ms-5" type="checkbox"
                                       name="filter_by_courses">
                                <label for="filter_by_courses" class="form-label">Courses</label>
                            </div>

                        </div>
                    </div>
                    <div class="button mt-3">
                        <button type="submit" class="btn btn-label-primary">Search</button>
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
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script>
        $('.time-picker').flatpickr({
            enableTime: true,
            noCalendar: true,
        })
        $(document).ready(function () {
            $('#select2_course_select').select2();
        });
    </script>
@endsection
