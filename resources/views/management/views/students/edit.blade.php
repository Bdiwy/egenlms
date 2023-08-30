@php
    use App\Models\Admin;
        $headers = [
                $resource['header'] => $resource['route'].'.index',
                $resource['action'] => '#',
            ];
@endphp
@permission('edit-families-details')
@extends('management.layouts.app')

@section('title', __('dashboard.'.$resource['title']))

@section('content')

<div class="layout-px-spacing">
    <div class="middle-content container-xxl p-0">
    @include('management.components.header')
        <div class=" card mt-4  ">
            <div class="card-body">
                @if(@isset($resource['new_action']) &&$resource['new_action'] == 'Create Student From Request')
                {{ Form::model($item, array('method' => 'POST', 'route' => [$resource['route'] . '.store'], 'class' => 'students_form', 'files' => false)) }}

                @else
                {{ Form::model($item, array('method' => 'PATCH', 'route' => [$resource['route'] . '.update', $item->id], 'class' => 'students_form', 'files' => false)) }}
                @endif
                <div class="box-body">
                    @include('management.views.' .$resource['view']. '.form')
                </div>
                <button type="submit" class="btn btn-primary mt-4 sbmit_btn">Submit</button>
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
