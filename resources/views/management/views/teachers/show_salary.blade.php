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
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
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
                                <th>Classes</th>
                                <th>Hours</th>
                                <th>Fine</th>
                                <th>Gift</th>
                                <th>TOTAL</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($teacher_salaries as $salary)
                                <tr>
                                    <td>{{date('M, d o ',strtotime($salary->created_at))}}</td>
                                    <td>{{ $salary->fixed }}</td>
                                    <td>{{ $salary->trials_number + $salary->classes_number + $salary->attended_number_trial
                                        + $salary->attended_number + $salary->student_absent_number_trial +
                                        $salary->teacher_absent_number + $salary->student_absent_number }}
                                    </td>
                                    <td>{{ $salary->total_hours }}</td>
                                    <td>{{ $salary->fine }}</td>
                                    <td>{{ $salary->gift }}</td>
                                    <td>
                                        {{ $salary->total_amount + $salary->gift + $salary->fixed - $salary->fine }}
                                        {{ $salary->teacher->currency }} </td>
                                    <td>
                                        @if($salary->status==0)
                                            <span class="badge bg-label-primary">Pending</span>
                                        @elseif($salary->status==1)
                                            <span class="badge bg-label-success">Sent</span>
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
                                                <li>
                                                    <a href="{{ route('management.salaries' . '.edit', $salary->id) }}" class="dropdown-item"><i class="bx bx-edit-alt me-1"></i>
                                                        Edit</a>
                                                </li>
                                                @permission('delete-salaries')
                                                <li>
                                                    <form
                                                        action="{{ route('management.salaries.destroy', $salary->id) }}"
                                                        method="POST">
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


</div>

@endsection
@section('scripts')
<script src="{{ asset('storage/assets/js/pages-profile.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
<script>
var check = true;
    $('.showPassword').on('click', function (e) {
        e.preventDefault();
        var password = $('.textOfPassword').data('password');
        var stars = '***********';

        if (check) {
            $('.textOfPassword').html(password);
            check = false;
        } else {
            $('.textOfPassword').html(stars);
            check = true;
        }
    });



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


    $('.activateStud').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            html: `Are you sure you want to <strong>Activate</strong> ?`,
            icon: "question",
            buttonsStyling: false,
            showCancelButton: true,
            confirmButtonText: "Yes, Activate!",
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


    $('.deactivateStud').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            html: `Are you sure you want to <strong>Deactive</strong> ?`,
            icon: "question",
            buttonsStyling: false,
            showCancelButton: true,
            confirmButtonText: "Yes, Deactive!",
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
@endsection
