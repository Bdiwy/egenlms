@php
    $headers = [
            $resource['header'] => $resource['route'].'.index',
            $resource['action'] => '#',
        ];
@endphp
@extends('management.layouts.app')
@section('title', $resource['title'])

@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .form-control[readonly] {
            background: #fff;
        }
    </style>
@endsection

@section('content')
<div class="layout-px-spacing">
    <div class="middle-content container-xxl p-0">
    @include('management.components.header')
        <div class=" card mt-4">
            <div class="card-body">
            {{ Form::open(array('route'=>[$resource['route']. '.suspend.apply',[$parent_id , $data['UserInfo']->id] ],'files'=>false, 'class' => 'students_form')) }}
                <div class="box-body">

                    {{-- @include('management.views.' .$resource['view']. '.form') --}}

                    <div class="row mt-3">
                        <div class="col-12">

                            {{-- <input type="checkbox" class="form-check-input chkBestSeller" name="hasTrial" id="exampleCheck1"> --}}
                            {{-- <label class="form-check-label addTrial" style="margin-top: 2px" for="exampleCheck1">Add trial</label> --}}

                            <div class="row" >

                                
                                <div class="col-md-6">
                                    <label class="fw-bolder mt-3">Return Date</label>
                                    <input class="form-control basicFlatpickr"  name="return_date" type="date" value="{{date('Y-m-d',time())}}" id="">

                                    {{-- <label class="fw-bolder mt-3">Time</label>
                                    <input class="form-control timeFlatpickr" type="time" name="time" value="{{date('h:i',time())}}"> --}}
                                </div>


                            </div>
                        </div>
                    </div>



                </div>
                <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>
                {!!Form::close()!!}
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        $(function () {
            'use strict';

            $('.students_form').on('submit',function (e) {
                $('.sbmit_btn').html(`<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`);
            });

            $('.basicFlatpickr').flatpickr({
                minDate:'today'
            });

            $('.timeFlatpickr').flatpickr({
                enableTime:true,
                noCalendar:true,

            });

            $('.chkBestSeller').on('change',function () {
                $('.addTrial').next().toggle();
            });


        });
    </script>
@endsection
