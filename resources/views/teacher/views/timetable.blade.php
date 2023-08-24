@php
 $usedp = Auth::guard('teacher')->user();   
@endphp
@extends('teacher.layouts.app')



@section('styles')

@endsection

@section('title', 'Teacher Schedule')


@section('content')

    <div class="col-12">
        <div class="card">
            <h5 class="card-header">Teacher <b>{{$usedp->first_name}} {{$usedp->last_name}} </b>Time table</h5>
        </div>
        <div class="card mt-3">
            <div class="card-body">

                @foreach ($data as $key => $day)
                    <div class="mt-3 fw-bolder py-2 px-2 bg-label-primary rounded">{{ day_name(day_code($key)) }}</div>

                    <div class="row mb-2">
                    @foreach ($day as $oneday)
                            <div class="col-md-4 ">
                                <div class="card-body">
                                @foreach ($oneday as $key => $ff)
                                    <b class="me-1" style="width:108px;display:inline-block">{!! $key !!}:</b> {!! $ff !!} <br>
                                @endforeach
                                </div>
                            </div>
                        @if (!end($oneday))
                            <hr>
                        @endif
                    @endforeach
                        </div>

                    <hr>
                @endforeach
            </div>
        </div>

    </div>


@endsection


@section('scripts')

@endsection
