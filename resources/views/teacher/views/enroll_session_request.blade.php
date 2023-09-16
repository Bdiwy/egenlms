@extends('teacher.layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/plyr/plyr.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/app-academy.css') }}" />
@endsection

@section('content')
    <div class="app-academy">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex justify-content-between align-items-center">
                    <div class="onboarding-media">
                        <div class="mx-2">
                            <img src="{{ asset('storage/assets/img/illustrations/boy-with-laptop-dark.png') }}"
                                alt="boy-with-laptop-light" width="335" class="img-fluid"
                                data-app-dark-img="illustrations/boy-with-laptop-dark.png"
                                data-app-light-img="illustrations/girl-with-laptop-light.png">
                        </div>
                    </div>
                    <div class="onboarding-content">
                        <h4 class="onboarding-title text-body">{{ $data->type == '1' ? 'Classes ' : 'Trial ' }}Request
                            Information</h4>
                        <div class="onboarding-info">In this page you can see details of request, you can accept this
                            request by submit this form you also can write note <b>Good luck</b>
                        </div>
                        @if ($data->type == '2')
                            <div class="my-3 table-responsive">
                                <table class="table table-hover table-bordered">
                                    <tbody class="table-border-bottom-0">
                                        <tr>
                                            <th>Student name</th>
                                            <td>{{ $student->name }}</td>
                                        </tr>
                                        <tr>

                                            <th>Aga</th>
                                            <td>{{ $student->age }}</td>
                                        </tr>
                                        <tr>
                                            <th>Date</th>
                                            <td>
                                                {{ date('Y-m-d', strtotime($teacherDateTime)) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Time</th>
                                            <td>
                                                {{ date('h:i A', strtotime($teacherDateTime)) }}
                                            </td>
                                        <tr>
                                        </tr>

                                        <th>Course</th>
                                        <td>
                                            {{ course_name($data->course_id) }}
                                        </td>

                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @else

                        {{-- @if ($data->type == '1') --}}
                            <div class="my-3 table-responsive">
                                <table class="table table-hover table-bordered">
                                    <tbody class="table-border-bottom-0">
                                        <tr>
                                            <th>Student name</th>
                                            <td>{{ $student->name }}</td>
                                        </tr>
                                        <tr>

                                            <th>Aga</th>
                                            <td>{{ $student->age }}</td>
                                        </tr>
                                        <tr>
                                            <th>Start Date</th>
                                            <td>
                                                {{ date('Y-m-d', strtotime($data->start_date)) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Schedual</th>
                                            <td>
                                                @php
                                                    foreach (json_decode($data->schedule,true) as $item) {
                                                        $timeParts = explode(':', $item['time']);
                                                        $currentDate = Carbon\Carbon::now($fromTimezone); // Current date and time
                                                        $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time
                                                        $convertedTime = $currentDate->setTimezone($toTimezone);
                                                        if ($convertedTime->isSameDay()) {
                                                            $day = day_name(day_code($item['value']));
                                                        } elseif ($convertedTime->isNextDay()) {
                                                            $day = day_name(day_code($item['value']) == 6 ? 0 : day_code($item['value']) + 1);
                                                        } else {
                                                            $day = day_name(day_code($item['value']) - 1);
                                                        }
                                                        echo $day.'<br>';
                                                        echo $time = $convertedTime->format('h:i A').'<br>';
                                                        echo $duration = $item['duration'] . ' min <br>========<br>';
                                                        
                                                    }
                                                @endphp
                                            </td>
                                        <tr>
                                        </tr>

                                        <th>Course</th>
                                        <td>
                                            {{ course_name($data->course_id) }}
                                        </td>

                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                        @if ($data->status == '1')
                            
                        
                        <form action="{{route('teacher.enroll_session_request.store')}}" method="POST">
                            @csrf
                            <label for="" class="fw-bold"> Any notes </label>
                            <textarea name="note" id="" rows="3" class="form-control"></textarea>
                            <input type="hidden" name="item_id" value="{{$data->id}}">
                            <button class="btn btn-label-primary mt-3" type="submit">I Accept 👍</button>
                        </form>
                        @else
                        <div class="alert bg-label-danger">Request closed 😞</div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    <!-- Helpers -->
    <script src="{{ asset('storage/assets/vendor/js/helpers.js') }}"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="{{ asset('storage/assets/vendor/js/template-customizer.js') }}"></script>
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('storage/assets/js/config.js') }}"></script>

    <!-- Vendors JS -->
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/plyr/plyr.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('storage/assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('storage/assets/js/app-academy-course.js') }}"></script>
@endsection
