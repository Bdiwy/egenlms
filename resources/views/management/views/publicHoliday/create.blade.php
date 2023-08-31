@permission('search-schedule')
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
            <form action="{{route('management.public_holiday.store')}}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6>Public holiday <span class="badge bg-label-primary">Teacher timezone</span>
                                    <p class="text-muted"> <small>Set public holiday for all teachers or part of theme</small>
                                    </p>
                                </h6>
                            </div>
                            <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-12 mb-4">
                                                    <label for="timepicker-basic" class="form-label">Date(s)</label>
                                                    <input type="text" id="timepicker-basic" value="{{ old('date') }}"
                                                        name="date" placeholder="YYYY-MM-DD" class="form-control time-picker"
                                                        autocomplete="off">
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-12">
                                            <label for="" class="form-label d-block">Select category</label>
                                            <select id="select2_course_select"
                                                class="select2 select2_course_select form-select form-conntrol"
                                                data-placeholder="Filter Categories" multiple name="category_selected[]">
                                                <option value="">Select Categories</option>
                                                <option value="all" {{ collect(old('category_selected'))->contains('all') ? 'selected' : '' }}>All teachers</option>

                                                @foreach ($teachercategory as $cate)
                                                    <option value="{{ $cate->id }}" {{ collect(old('category_selected'))->contains($cate->id) ? 'selected' : '' }}>{{ $cate->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        {{-- <div class="col-12">
                                            <label for="teacherMessage" class="form-label mt-4">Teachers message</label>
                                            <textarea rows='3' id="teacherMessage" name="teachermessage"
                                                placeholder="Teachers messages" class="form-control" autocomplete="off">{{ old('teachermessage') }}</textarea>
                                            <small>if this empty no message will send to teachers</small>
                                        </div>
                                        <div class="col-12">
                                            <label for="studentMessage" class="form-label mt-4">Students message</label>
                                            <textarea rows='3' id="studentMessage" name="studentmessage"
                                                placeholder="Students messages" class="form-control" autocomplete="off">{{ old('studentmessage') }}</textarea>
                                            <small>if this empty no message will send to students</small>

                                        </div> --}}
                                    </div>
                                    <div class="button mt-4">
                                        <button type="submit" class="btn btn-primary">Submit Public holiday</button>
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
            $('.time-picker').flatpickr({
                mode: 'range',
                minDate: 'today'
            });
            $(document).ready(function() {
                $('#select2_course_select').select2();
            });
            $('.select2_course_select').on('change', function(e) {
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
            $('.select_all_btn').on('click', function() {
                var isChecked = $(this).prop('checked'); // Get the state of the "Select All" checkbox

                // Set the state of all permission checkboxes
                $('.permision_input').prop('checked', isChecked);
            });
        </script>
    @endsection
@endpermission
