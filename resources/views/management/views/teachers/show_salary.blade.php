@php
    use Carbon\Carbon;

    $headers = [
    $resource['header'] => $resource['route'].'.index',
    $resource['action'] => '#',
    ];
    $counter = 1
@endphp
@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">
@endsection
@section('content')

<div class="col-12 mb-4">
    @include('management.components.header')
</div>

<div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
@include('management.views.teachers.teacher_header')
</div>


<div class="col-xl-8 col-lg-7 col-md-12 order-0 order-md-1">

    @include('management.views.teachers.teacher_nav')

    <div class="col-md-12 order-0 order-md-1">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-4">Salary</h5>
                <div class="table-responsive text-nowrap">
                    <table class="table card-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Fixed</th>
                                <th>Gift</th>
                                <th>Fine</th>
                                <th>Total</th>
                                <th>status  </th>
                                <th>History</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <tr>
                                <td>{{date('M, d o ',strtotime('08,13 2023'))}}</td>
                                <td>1500</td>
                                <td>0</td>
                                <td>300</td>
                                <td>1200</td>
                                <td><span class="badge bg-success">Sent</span></td>
                                <td> <a href="">View</a> </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


</div>

@endsection
@section('script')

<script src="{{ asset('storage/assets/js/pages-profile.js') }}"></script>
@endsection
