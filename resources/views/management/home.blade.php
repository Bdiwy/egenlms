@php
    $headers = [
       $resource['header'] => '#'
            ];
@endphp
@extends('management.layouts.app')

@section('title', "Dashboard")

@php
    $counter =1;
@endphp
@section('styles') 
    <style>
        a.card-body{
            border: 0;
            border-radius:0 
        }

        a.card-body h3{
            font-size: 16px;
            font-weight: 100
        }

        a.card-body.middle{
            border-right: 1px solid #d9dee3!important;
            border-left: 1px solid #d9dee3!important; 
        }

    </style>
@endsection

@section('content')

<div class="col-md-6 text-center">
    <div class="card">
        <div class="card-body">
            <div class="row border-bottom">

                <a href="#" class="col-md-4  card-body btn btn-outline-primary ">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Total</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-success  middle">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Taken</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-dark ">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Remaining</span>
                </a>

            </div>

            <div class="row">
                <a href="#" class="col-md-4  card-body btn btn-outline-danger ">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Absent</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-warning middle">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Cancel</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-info ">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Waiting 6, Running 10</span>
                </a>
            </div>
        </div>
    </div>
</div>


<div class="col-md-6 text-center">
    <div class="card">
        <div class="card-body">
            <div class="row border-bottom">

                <a href="#" class="col-md-4  card-body btn btn-outline-danger ">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Declined</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-danger middle">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Suspended</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-warning ">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Trial</span>
                </a>

            </div>

            <div class="row">
                <a href="#" class="col-md-4  card-body btn btn-outline-info ">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Advance</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-warning middle">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Re-Scheduled</span>
                </a>

                <a href="#" class="col-md-4  card-body btn btn-outline-info ">
                    <h3 class="card-title mb-0" style="color: inherit">120</h3>
                    <span class="d-block">Current Classes</span>
                </a>
            </div>
        </div>
    </div>
</div>


{{-- start of schedual --}}
{{-- </div> --}}
<div id='calendar'></div>

@endsection


@section('scripts')
<script src='https://cdn.jsdelivr.net/npm/fullcalendar-scheduler@6.1.4/index.global.min.js'></script>
{{-- <script>

    document.addEventListener('DOMContentLoaded', function() {
      var calendarEl = document.getElementById('calendar');
      var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth'
      });
      calendar.render();
    });

</script> --}}

<script> 
    document.addEventListener('DOMContentLoaded', function () {
        var calendarEl = document.getElementById('calendar');

        console.log( @json($events));
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'timeGridWeek',
            slotMinTime: '00:00:00',
            slotMaxTime: '23:59:00',
            events: @json($events),
        });
        calendar.render();
    });
</script>

@endsection
