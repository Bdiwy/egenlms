@php
    $headers = [
           $resource['header'] => '#'
        ];
@endphp
@extends('management.layouts.app')

@section('content')
<div class="col-12">
    <div class="layout-px-spacing">
        <div class="middle-content container-xxl p-0">
            @include('management.components.header')
            <div class="card mt-4 mb-2">
                <div class="card-body">
                {{ Form::model($item, array('method' => 'PATCH', 'route' => [$resource['route'] . '.update',$item->id], 'files' => true)) }}

                        {{-- {{ Form::open(array('route'=>[$resource['route']. '.update',$data->id],'files'=>true)) }} --}}
                    <div class="box-body">
                        @include('management.views.' .$resource['view']. '.form')
                    </div>
                    <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>
                    {!!Form::close()!!}
                </div>
            </div>
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header"></div>
    </div>
</div>



@endsection

