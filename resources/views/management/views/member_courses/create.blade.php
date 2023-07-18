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
@section('content')

{{-- <div class="layout-px-spacing">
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
</div> --}}


<div class="card">
    <div class="card-header" style="text-align:center">
        <h5>{{ "Adding Course To: " . $item->name ." ". $item->parent->first_name ." ". $item->parent->last_name }}
        </h5>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <label for="defaultSelect" class="form-label">Default select</label>
            <select id="defaultSelect" class="form-select">
                <option>Default select</option>
                <option value="1">One</option>
                <option value="2">Two</option>
                <option value="3">Three</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="defaultSelect" class="form-label">Default select</label>
            <select id="defaultSelect" class="form-select">
                <option>Default select</option>
                <option value="1">One</option>
                <option value="2">Two</option>
                <option value="3">Three</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="defaultSelect" class="form-label">Default select</label>
            <select id="defaultSelect" class="form-select">
                <option>Default select</option>
                <option value="1">One</option>
                <option value="2">Two</option>
                <option value="3">Three</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="defaultSelect" class="form-label">Default select</label>
            <select id="defaultSelect" class="form-select">
                <option>Default select</option>
                <option value="1">One</option>
                <option value="2">Two</option>
                <option value="3">Three</option>
            </select>
        </div>
    </div>
</div>

@endsection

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