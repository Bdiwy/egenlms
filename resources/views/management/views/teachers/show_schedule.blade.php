@php
    use Carbon\Carbon;
    $headers = [
        $resource['header'] => $resource['route'] . '.index',
        $resource['action'] => '#',
    ];
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/fullcalendar/fullcalendar.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/app-calendar.css') }}" />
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

        @include('management.views.teachers.teacher_nav')

        <div class="card">
            <div class="card-bady">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>

                            @for ($i = 0; $i < 7; $i++)
                                <th>{{ day_name($i) }}</th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $startTime = strtotime('00:00'); // Start at midnight
                            $endTime = strtotime('23:45'); // End at 11:45 PM
                            
                            $currentMinute = 0;
                            
                            $formattedTime = date('h:i A', $startTime);
                            echo $formattedTime . '<br>';
                            $currentMinute = 15;
                            @endphp
                            @while ($startTime <= $endTime) 
                                @php
                                    $hour = date('H:i', $startTime = strtotime("+{$currentMinute} minutes", $startTime));
                                @endphp
                                <tr>

                                    <td> {{date('h:i a',strtotime($hour))}}</td>
                                    @for ($i = 0; $i < 7; $i++)
                                    <td>{{getTeacherCalender($data->id, $hour,$i)}}</td>                                    
                                    @endfor

                                    
                                </tr>
                            @endwhile
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/fullcalendar/fullcalendar.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/moment/moment.js') }}"></script>
    <script src="{{ asset('storage/assets/js/app-calendar.js') }}"></script>
    <script src="{{ asset('storage/assets/js/app-calendar-events.js') }}"></script>
    <script>
        // let events = ;
    </script>
@endsection
