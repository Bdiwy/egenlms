@php
    use App\Models\Country;
        $headers = [
                $resource['header'] => $resource['route'].'.index',
                $resource['action'] => '#',
            ];
@endphp

@extends('management.layouts.app')
@section('title', __('dashboard.'.$resource['title']))

@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
@endsection
@section('content')
<div class="layout-px-spacing">
    <div class="middle-content container-xxl p-0">
        @include('management.components.header')
        <div class="card mt-4">
            <div class="card-body">
                {{ Form::model($item, array('method' => 'PUT', 'route' => [$resource['route'] . '.updateMember', $item->id], 'class' => 'students_form', 'files' => false)) }}
                <div class="box-body">
                    @include('management.views.' .$resource['view']. '.formMember')
                </div>
                <button type="submit" class="btn btn-primary mt-4 sbmit_btn">Submit</button>
            {!!Form::close()!!}
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script>
        $(function () {
            'use strict';

            $('.students_form').on('submit',function (e) {
                $('.sbmit_btn').html(`<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`);
            })

        });


        $(document).ready(function() {
            $('#select2_course_select').select2();
        });
    </script>
@endsection
