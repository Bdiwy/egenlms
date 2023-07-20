@extends('teacher.layouts.app')



@section('styles')

@endsection

@section('title', 'Teacher Salary')


@section('content')

<!-- Hoverable Table rows -->
<div class="card">
    <h5 class="card-header demo-inline-spacing">Salary Detials For:
        <input type="text" id="bs-datepicker-autoclose" placeholder="MM/DD/YYYY" class="form-control"
            onchange="this.form.submit()" style="width: 20% !important">

    </h5>
    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Month-Year</th>
                    <th>Fixed</th>
                    <th>Class</th>
                    <th>Hours</th>
                    <th>Gift</th>
                    <th>Fine</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                <tr>
                    <td>July-2023</td>
                    <td>1500</td>
                    <td>50</td>
                    <td>60</td>
                    <td>0</td>
                    <td>0</td>
                    <td>2100</td>
                    <td><span class="badge bg-label-success">Paid</span></td>
                </tr>                <tr>
                    <td>July-2023</td>
                    <td>1500</td>
                    <td>50</td>
                    <td>60</td>
                    <td>0</td>
                    <td>0</td>
                    <td>2100</td>
                    <td><span class="badge bg-label-danger">Unpaid</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<!--/ Hoverable Table rows -->



@endsection


@section('scripts')

@endsection
