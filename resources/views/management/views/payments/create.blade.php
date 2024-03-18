@php
$headers = [
$resource['header'] => $resource['route'].'.index',
$resource['action'] => '#',
];
@endphp
@extends('management.layouts.app')
@section('title', __('dashboard.'.$resource['title']))
@section('styles')

<link href="{{asset('storage/admin/src/plugins/css/light/loaders/custom-loader.css')}}" rel="stylesheet"
type="text/css">
<link href="{{asset('storage/admin/src/plugins/css/dark/loaders/custom-loader.css')}}" rel="stylesheet" type="text/css">

@endsection
@permission('add-payment-methods')
@section('content')
<div class="layout-px-spacing">
    <div class="middle-content container-xxl p-0">
        @include('management.components.header')
        <div class="card mt-4">
            <div class="card-body">
                {{ Form::open(array('route'=>[$resource['route']. '.store'],'files'=>false, 'class' => 'students_form')) }}
                <div class="box-body">
                    @include('management.views.' .$resource['view']. '.form')
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>
                </div>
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
            $('.students_form').on('submit', function (e) {
                $('.sbmit_btn').html(
                    `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                );
            })

            $('#payment_method').on('change', function (){
                var payva = $(this).val()
                if (payva == 1) {
                    $('#keysOfPayment').html(`
                    <label class="fw-bolder mt-2">Key 1 <small class="text-danger">*</small></label>
                    {!! Form::text('key1',null, ['id' => 'code', 'placeholder' => 'Client ID (Paypal) Or Publishable Key (Strip)', 'class' => 'form-control']) !!}
                    `)
                } else if(payva == 2) {
                    $('#keysOfPayment').html(`
                    <label class="fw-bolder mt-2">Key 1 <small class="text-danger">*</small></label>
                    {!! Form::text('key1',null, ['id' => 'code', 'placeholder' => 'Client ID (Paypal) Or Publishable Key (Strip)', 'class' => 'form-control']) !!}
                    <label class="fw-bolder mt-2">Key 2</label>
                    {!! Form::text('key2', null,['id' => 'code', 'placeholder' => 'Secret Key', 'class' => 'form-control']) !!}
                    `)
                } else {
                    $('#keysOfPayment').html(`
                    <label class="fw-bolder mt-2">Payment Details <small class="text-danger">*</small> <small>(End Each Line With \\n)</small></label>
                    <textarea name="key1" id="" class="form-control" rows="4" placeholder="Payment Details"></textarea>
                    
                    `)
                }
            })

        });
    </script>
@endsection
