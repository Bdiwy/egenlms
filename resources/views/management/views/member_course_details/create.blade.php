@php
        $headers = [
            ];
@endphp
@extends('management.layouts.app')
@section('title', __('dashboard.'.$resource['title']))
@section('styles')

<link href="{{asset('storage/admin/src/plugins/css/light/loaders/custom-loader.css')}}" rel="stylesheet" type="text/css">
<link href="{{asset('storage/admin/src/plugins/css/dark/loaders/custom-loader.css')}}" rel="stylesheet" type="text/css">

@endsection 
@permission('add-course')

@section('content')

<div class="layout-px-spacing">
    <div class="middle-content container-xxl p-0">
    @include('management.components.header')
        <div class=" layout-top-spacing">
            <div class="widget-content widget-content-area br-8">
            {{ Form::open(array('route'=>[$resource['route']. '.store',[$parent_id,$item->id]],'files'=>false ,'class' => 'students_form')) }}
                            @include('management.views.' .$resource['view']. '.form')
                <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>
            {!!Form::close()!!}
            </div>
        </div>
    </div>
</div>
@endsection
@endpermission
@section('scripts')
    <script>
        $(function () {
            'use strict';

            $('.students_form').on('submit',function (e) {
                $('.sbmit_btn').html(`<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`);
            })

        });
    </script>
@endsection