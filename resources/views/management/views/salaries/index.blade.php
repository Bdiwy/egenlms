@permission('show-salaries')
@extends('management.layouts.app')

@php
$counter = 1;
@endphp

@section('styles')

<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('content')

<!-- Hoverable Table rows -->
<div class="col-12">
    <div class="card mb-4">
        <div class="row">

            <div class="card-body">
                {{ Form::open(array('route'=>[$resource['route']. '.store'],'files'=>false, 'class' => 'notifications_form')) }}

                <div class="d-flex justify-content-between">
                    <div class="card-header ">
                        <div class="">
                            <h5>{{ $titleOfTable }}</h5>
                        </div>

                    </div>
                    {{-- <a href="#" type="submit" class="btn btn-primary">Generate</a> --}}
                    @permission('generate-salaries')
                    <div class="dateRangePicker ms-2">
                        <div class="input-group input-daterange" id="bs-datepicker-daterange">
                            <label for="inpp" class="input-group-text">Range</label>
                            <input id="inpp" type="date" name="date_range" placeholder="MM-DD-YYYY" autocomplete="off"
                                class="basicFlatpickr form-control">
                            <button type="submit" class=" btn btn-label-primary sbmit_btn">Generate</button>
                        </div>
                    </div>
                    @endpermission
                </div>
                {{ Form::close() }}
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Teacher Name</th>
                            <th>Cash Number</th>
                            <th>Fixed</th>
                            <th>Classes</th>
                            <th>Trials</th>
                            <th>Hours</th>
                            <th>Fine</th>
                            <th>Gift</th>
                            <th>TOTAL</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($data as $teacher_salary)
                        <tr>
                            <td>{{ $counter++ }}</td>
                            <td>{{ $teacher_salary->teacher->first_name }} {{ $teacher_salary->teacher->last_name }}
                            </td>
                            <td>{{ $teacher_salary->cash_number }}</td>
                            <td>{{ $teacher_salary->fixed }}</td>
                            <td>{{ $teacher_salary->total_hours }}</td>
                            <td>{{ $teacher_salary->classes_number }}</td>
                            <td>{{ $teacher_salary->trials_number }}</td>
                            <td>{{ $teacher_salary->fine }}</td>
                            <td>{{ $teacher_salary->gift }}</td>

                            <td>
                                {{ $teacher_salary->total_salary_amount }}
                                {{ $teacher_salary->teacher->currency }} </td>

                            <td>
                                @if($teacher_salary->status==0)
                                <span class="badge bg-label-info">Pendding</span>
                                @elseif($teacher_salary->status==1)
                                <span class="badge bg-label-success">Paid</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button"
                                        class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        @permission('send-salaries')
                                        <li>
                                            <a href="#" class="dropdown-item disabled"><i class="bx bx-send"></i>
                                                Send
                                            </a>
                                        </li>
                                        @endpermission
                                        @permission('salaries-status')
                                        <li>
                                            <a href="#" class="dropdown-item"><i class="bx bx-check"></i>
                                                Mark as Paid
                                            </a>
                                        </li>
                                        @endpermission
                                        @permission('edit-salaries')
                                        <li>
                                            <a href="{{ route($resource['route'] . '.edit', $teacher_salary->id) }}"
                                                class="dropdown-item"><i class="bx bx-edit-alt me-1"></i>
                                                Edit
                                            </a>
                                        </li>
                                        @endpermission
                                        @permission('delete-salaries')
                                        <li>
                                            <form
                                                action="{{ route($resource['route'] . '.destroy', $teacher_salary->id) }}"
                                                style="display: inline-block" method="POST">
                                                <a href="#" class="deleteStud dropdown-item">
                                                    @csrf
                                                    @method('DELETE')
                                                    <i class="fa-regular fa-trash-can"></i>
                                                    Delete
                                                </a>
                                            </form>
                                        </li>
                                        @endpermission
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')

<script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/js/extended-ui-sweetalert2') }}"></script>
<script>
// const button = document.getElementById('kt_docs_sweetalert_html');
$('.deleteStud').on('click', function(e) {
    e.preventDefault();
    var form = $(this).parents('form');
    Swal.fire({
        html: `Are you sure you want to <strong>Delete</strong> ?`,
        icon: "question",
        buttonsStyling: false,
        showCancelButton: true,
        confirmButtonText: "Yes, Delete!",
        cancelButtonText: 'Nope, cancel it',
        customClass: {
            confirmButton: "btn btn-primary",
            cancelButton: "btn btn-danger"
        }
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });

});
</script>
<script>
$(function() {

    $('.basicFlatpickr').flatpickr({
        mode: 'range',
        allowInput: true,
        onChange: function(dates) {
            if (dates.length >= 28) {
                var start = dates[0];
                var end = dates[1];
                console.log(start);
                console.log(end);
                // interact with selected dates here
            } else {
                preventDefault();
            }
        },
    })
})
</script>
@endsection
@endpermission
