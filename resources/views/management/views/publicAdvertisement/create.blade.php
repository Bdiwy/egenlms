@extends('management.layouts.app')

@php
    $counter = 1;
@endphp

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
@endsection

@section('content')
    <div class="col-12">
        <form action="{{ route('management.public_advertisement_store.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h6>Public Advertisement & Notification
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <label class="form-label">Type</label>
                                            <select class="form-control" name="type">
                                                <option value="1">Advertisement</option>
                                                <option value="2">Notification</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="teacherMessage" class="form-label">Message</label>
                                    <textarea rows='3' id="teacherMessage" name="message" placeholder="Teachers messages" class="form-control">{{ old('teachermessage') }}</textarea>
                                </div>
                                <div class="col-12 mt-3">
                                    <label for="" class="form-label d-block">Select Teacher Category</label>
                                    <select id="select2_teacher_select"
                                        class="select2 select2_teacher_select form-select form-conntrol"
                                        data-placeholder="Filter Categories" multiple name="category_selected[]">
                                        <option value="">Select Categories</option>
                                        <option value="all"
                                            {{ collect(old('category_selected'))->contains('all') ? 'selected' : '' }}>All
                                            teachers</option>

                                        @foreach ($teachercategory as $cate)
                                            <option value="{{ $cate->id }}"
                                                {{ collect(old('category_selected'))->contains($cate->id) ? 'selected' : '' }}>
                                                {{ $cate->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12 mt-3">
                                    <label for="" class="form-label d-block">Select student category</label>
                                    <select id="select2_student_select"
                                        class="select2 select2_student_select form-select form-conntrol"
                                        data-placeholder="Filter Categories" multiple name="student_category_selected[]">
                                        <option value="">Select Categories</option>
                                        <option value="all student"
                                            {{ collect(old('student_category_selected'))->contains('all student') ? 'selected' : '' }}>
                                            All
                                            students</option>

                                        @foreach ($studentcategory as $cate)
                                            <option value="{{ $cate->id }}"
                                                {{ collect(old('student_category_selected'))->contains($cate->id) ? 'selected' : '' }}>
                                                {{ $cate->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="button mt-4">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 ">
                    <div class="card">
                        <div class="card-header">
                            <h5> List of Teachers </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th><input class="form-check-input select_all_btn" id="selectall_input"
                                                    type="checkbox"> <label for="selectall_input">Select All</label></th>
                                            <th>Teacher Name</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0" id="get_teacher_in_categories">
                                        <tr>
                                            <td colspan="3">
                                                <div class="alert alert-info">Select categories to send request</div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>


                        </div>
                    </div>
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5> List of Students </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th><input class="form-check-input select_all_student_btn"
                                                    id="selectall_student_input" type="checkbox"> <label
                                                    for="selectall_student_input">Select All</label></th>
                                            <th>Student Name</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0" id="get_student_in_categories">
                                        <tr>
                                            <td colspan="3">
                                                <div class="alert alert-info">Select categories to send request</div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>



            </div>
        </form>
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
            $('#select2_teacher_select').select2();
        });
        $('.select2_teacher_select').on('change', function(e) {
            'use strict';
            var items = $(this).val();
            $.ajax({
                url: "{{ route('management.search.search_in_category_teacher') }}",
                type: 'get',
                data: {
                    "category": items,
                },
                beforeSend: function() {
                    $('#get_teacher_in_categories').html(
                        `<tr><td colspan='3'><div class='text-center'><span class="spinner-border text-white me-2 align-self-center loader-sm"></span></div></td></tr>`
                    );
                },
                success: function(data) {
                    if (data.status == '1') {
                        $('#get_teacher_in_categories').html('').append(data.msg);
                    } else {
                        $('#get_teacher_in_categories').html('').append(
                            '<div>Something wrong please try again</div>');
                    }
                }

            });

        });
        $(document).ready(function() {
            $('#select2_student_select').select2();
        });
        $('.select2_student_select').on('change', function(e) {
            'use strict';
            var items = $(this).val();
            $.ajax({
                url: "{{ route('management.search.search_in_category_student') }}",
                type: 'get',
                data: {
                    "category": items,
                },
                beforeSend: function() {
                    $('#get_student_in_categories').html(
                        `<tr><td colspan='3'><div class='text-center'><span class="spinner-border text-white me-2 align-self-center loader-sm"></span></div></td></tr>`
                    );
                },
                success: function(data) {
                    if (data.status == '1') {
                        $('#get_student_in_categories').html('').append(data.msg);
                    } else {
                        $('#get_student_in_categories').html('').append(
                            '<div>Something wrong please try again</div>');
                    }
                }

            });

        });
        $('.select_all_btn').on('click', function() {
            var isChecked = $(this).prop('checked'); // Get the state of the "Select All" checkbox

            // Set the state of all permission checkboxes
            $('.permision_input').prop('checked', isChecked);
            // $('.permision_input_').prop('checked', isChecked);
        });
        $('.select_all_student_btn').on('click', function() {
            var isChecked = $(this).prop('checked'); // Get the state of the "Select All" checkbox

            // Set the state of all permission checkboxes
            // $('.permision_input').prop('checked', isChecked);
            $('.permision_input_').prop('checked', isChecked);
        });
    </script>
@endsection
