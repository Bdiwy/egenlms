@php
    use App\Models\Country;
        $headers = [
                $resource['header'] => $resource['route'].'.create',
                $resource['action'] => '#',
            ];
@endphp
@extends('management.layouts.app')
@section('title', __('dashboard.'.$resource['title']))
@section('styles')

<link href="{{asset('storage/admin/src/plugins/css/light/loaders/custom-loader.css')}}" rel="stylesheet" type="text/css">
<link href="{{asset('storage/admin/src/plugins/css/dark/loaders/custom-loader.css')}}" rel="stylesheet" type="text/css">

@endsection
@section('content')
<div class="layout-px-spacing">
    <div class="middle-content container-xxl p-0">
        @include('management.components.header')
        <div class="row layout-top-spacing mt-4">
            <div class="col-xl-12 col-lg-12 col-sm-12  card">
                <div class="card-body">
                    <div class="table-responsive">
                        <div class="container">

                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center" scope="col">countrie</th>
                                    <th class="text-center" scope="col">name</th>
                                    <th class="text-center" scope="col">code</th>
                                    <th class="text-center" scope="col">symbol</th>
                                    <th class="text-center" scope="col">symbol native</th>
                                </tr>
                                <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                            </thead>
                            <tbody>
                                    <tr>
                                        <td class="text-center">{{ $data[0]->country->name }}</td>
                                        <td class="text-center">{{ $data[0]->name }} </td>
                                        <td class="text-center">{{ $data[0]->code }}</td>
                                        <td class="text-center">{{ $data[0]->symbol }}</td>
                                        <td class="text-center">{{ $data[0]->symbol_native }}</td>

                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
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
