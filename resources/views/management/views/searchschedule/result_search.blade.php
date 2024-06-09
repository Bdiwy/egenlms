@extends('management.layouts.app')

@php
    $counter = 1;
    use App\Models\Country;

@endphp

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet"
          href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}"/>
@endsection

@section('content')
    <div class="col-12">

        <div class="card">
            <div class="card-header">
                <h6>Search Schedule <p class="text-muted"><small>Search for an available & specific time among the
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
                                    <input type="text" id="timepicker-basic" value="{{ $from }}" name="from"
                                           placeholder="H:M" class="form-control time-picker" autocomplete="off">
                                </div>
                                <div class="col-md-12 col-lg-6 mb-4">
                                    <label for="timepicker-basic1" class="form-label">To</label>
                                    <input type="text" id="timepicker-basic1" name="to" value="{{ $to }}"
                                           placeholder="H:M" class="form-control time-picker" autocomplete="off">
                                </div>
                            </div>
                        </div>


                        <div class="col-6">
                            <label for="" class="form-label d-block">Select category</label>
                            <select id="select2_course_select" class="select2 form-select form-conntrol"
                                    data-placeholder="Filter Categories" multiple name="category_selected[]">
                                <option value="">Select Categories</option>
                                <option
                                    value="all" {{ collect($category_selected)->contains('all') ? 'selected' : '' }}>
                                    All teachers
                                </option>

                                @foreach ($teachercategory as $cate)
                                    <option value="{{ $cate->id }}"
                                        {{ collect($category_selected)->contains($cate->id) ? 'selected' : '' }}>
                                        {{ $cate->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label d-block">Filter By</label>
                            <div>
                                <input id="filter_by_available" class="form-check-input" type="checkbox"
                                       name="filter_by_available" @if(!is_null($filter_by_available)) checked @endif>
                                <label for="filter_by_available" class="form-label">Availability</label>
                                <input id="filter_by_courses" class="form-check-input ms-5" type="checkbox"
                                       name="filter_by_courses" @if(!is_null($filter_by_courses)) checked @endif>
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

        @foreach ($teachers as $teacher)
            <div class="card mt-4">
                <div class="card-body">
                    <div class="">
                        <span class="badge bg-label-primary">Teacher</span>
                        <div class="h5"><a
                                href="{{route('management.teachers.showy',$teacher->id)}}">{{$teacher->first_name}} {{$teacher->last_name}}</a>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                            <tr>
                                <th>#</th>
                                @for ($i = 0; $i < 7; $i++)
                                    <th class="py-1 px-1">{{ day_name($i) }}</th>
                                @endfor
                            </tr>
                            </thead>
                            <tbody>
                            @php
                                $startTime = strtotime($from);
                                $endTime = strtotime($to);
                                $diff = ($endTime - $startTime) / 60 / 15;
                            @endphp
                            @for ($i = 0; $i < $diff; $i++)
                                <tr>

                                    @php
                                        $hour = date('H:i', $startTime = strtotime('+15 minutes', $startTime));
                                        $teacher_schedule = getTeacherSchadule($teacher->id);
                                    @endphp

                                    <td class="text-nowrap py-1 px-1"> {{ date('h:i A', strtotime($hour)) }}</td>
                                    <td>{!! isset($teacher_schedule['0'][$hour]) ? $teacher_schedule['0'][$hour] : null !!}</td>
                                    <td>{!! isset($teacher_schedule['1'][$hour]) ? $teacher_schedule['1'][$hour] : null !!}</td>
                                    <td>{!! isset($teacher_schedule['2'][$hour]) ? $teacher_schedule['2'][$hour] : null !!}</td>
                                    <td>{!! isset($teacher_schedule['3'][$hour]) ? $teacher_schedule['3'][$hour] : null !!}</td>
                                    <td>{!! isset($teacher_schedule['4'][$hour]) ? $teacher_schedule['4'][$hour] : null !!}</td>
                                    <td>{!! isset($teacher_schedule['5'][$hour]) ? $teacher_schedule['5'][$hour] : null !!}</td>
                                    <td>{!! isset($teacher_schedule['6'][$hour]) ? $teacher_schedule['6'][$hour] : null !!}</td>


                                    {{-- <td>{{getTeacherCalender($data->id, $hour,0)}}</td>
                                <td>{{getTeacherCalender($data->id, $hour,1)}}</td>
                                <td>{{getTeacherCalender($data->id, $hour,2)}}</td>
                                <td>{{getTeacherCalender($data->id, $hour,3)}}</td>
                                <td>{{getTeacherCalender($data->id, $hour,4)}}</td>
                                <td>{{getTeacherCalender($data->id, $hour,5)}}</td>
                                <td>{{getTeacherCalender($data->id, $hour,6)}}</td> --}}


                                </tr>
                            @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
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
            enableTime: true,
            noCalendar: true,
        })
        $(document).ready(function () {
            $('#select2_course_select').select2();
        });
    </script>
@endsection
