@extends('student.layouts.app')

@php
    use Carbon\Carbon;
@endphp

@section('styles')

@endsection


@section('title', 'Student Billings')


@section('content')


<!-- Hoverable Table rows -->
<div class="card">
    <h5 class="card-header demo-inline-spacing">Billing Detials For:
        <input type="text" id="bs-datepicker-autoclose" placeholder="{{Carbon::now()->format('Y-m-d')}}" class="form-control"
            onchange="this.form.submit()" style="width: 20% !important">

    </h5>
    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Month-Year</th>
                    <th>Created at</th>
                    <th>Due Date</th>
                    <th>Paid Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                <tr>
                    <td>July-2023</td>
                    <td>Thursday, July 20, 2023
                    </td>
                    <td>Thursday, July 20, 2023
                    </td>
                    <td>Thursday, July 20, 2023
                    </td>
                    <td>0</td>
                    <td><span class="badge bg-success">Paid</span></td>
                </tr>                
                <tr>
                    <td>July-2023</td>
                    <td>Thursday, July 20, 2023
                    </td>
                    <td>Thursday, July 20, 2023
                    </td>
                    <td>Thursday, July 20, 2023
                    </td>
                    <td>0</td>
                    <td> <a href="#" title="Pay Now"> <span class="badge bg-danger">Unpaid</span></a></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<!--/ Hoverable Table rows -->

@endsection


@section('scripts')

@endsection
