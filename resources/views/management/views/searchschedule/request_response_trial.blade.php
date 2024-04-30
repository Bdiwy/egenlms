@extends('management.layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('content')
    <div class="col-12">
        <ul class="nav nav-pills flex-column flex-md-row mb-3">
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('management.trial_response') }}">
                    <i class="menu-icon fa-brands fa-resolving"></i>
                    Trial Responses
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('management.sessions_response') }}">
                    <i class="menu-icon fa-brands fa-resolving"></i>
                    Schedule Responses
                </a>
            </li>
        </ul>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>Student</th>
                            <th>Parent</th>
                            <th>Course Name</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Requests</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                        @forelse ($data as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('management.members.show', $item->student_id) }}"
                                    >{{ student_name($item->student_id) }}
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('management.families.showy', $item->parent_id) }}"
                                    >{{ parent_name($item->parent_id) }}
                                    </a>
                                </td>
                                <td>{{ course_name($item->course_id) }}</td>
                                <td>{{ $item->date }}</td>
                                <td>{{ date('h:i A', strtotime($item->time)) }}</td>
                                <td>{{ $item->duration }}</td>
                                <td>
                                    @if ($item->status == '1')
                                        <span class="badge bg-label-success">Opend</span>
                                    @else
                                        <span class="badge bg-label-danger">CLosed</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="#" class="btn btn-label-primary members" data-bs-toggle="modal"
                                       data-bs-target="#basicModal" data-id="{{ $item->id }}">Requests
                                        ({{ is_null($item->members) ? '0' : count($item->members) }})
                                    </a>
                                    <a href="#" class="btn btn-label-success accepted" data-bs-toggle="modal"
                                       data-bs-target="#acceptedModal" data-id="{{ $item->id }}">Accepted
                                        ({{ is_null($item->members_accepted) ? '0' : count($item->members_accepted) }})
                                    </a>
                                </td>
                                <td>
                                    <div class="dropdown ">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @if ($item->status == '1')
                                                <form
                                                    action="{{ route('management.request.close', $item->id) }}"
                                                    style="" class="deletForm" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <a class="dropdown-item closeStud" href="javascript:void(0);"><i
                                                            class="bx bx-x me-1"></i>
                                                        Close
                                                    </a>
                                                </form>
                                            @endif
                                            {{-- <a class="dropdown-item" href="javascript:void(0);"><i
                                                    class="bx bx-edit-alt me-1"></i>
                                                Edit
                                            </a> --}}
                                            <form
                                                action="{{ route('management.request.destroy', $item->id) }}"
                                                style="" class="deletForm" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <a class="dropdown-item deleteStud" href="javascript:void(0);"><i
                                                        class="bx bx-trash me-1"></i>
                                                    Delete
                                                </a>
                                            </form>

                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="alert alert-danger">No trial requests</div>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>




    <div class="modal fade" id="basicModal" tabindex="-1" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel1">Teachers you sent</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table-bordered table">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Teacher name</th>
                        </tr>
                        </thead>
                        <tbody id="trData">

                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="acceptedModal" tabindex="-1" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel1">Accepted Teachers</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table-bordered table">
                        <thead>

                        <tr>
                            <th>#</th>
                            <th>Teacher name</th>
                            <th>Message from teacher</th>
                            <th>Options</th>
                        </tr>
                        </thead>
                        <tbody id="trDataAccept">

                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>

    <script>
        $(function () {
            'use strict';
            $('.deleteStud').on('click', function (e) {
                e.preventDefault();
                var form = $(this).parents('form');
                Swal.fire({
                    html: `Are you sure you want to <strong>Delete</strong> ?`,
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Ok!",
                    cancelButtonText: 'Nope, cancel it',
                    customClass: {
                        confirmButton: "btn btn-primary mr-2",
                        cancelButton: "btn btn-danger ml-3"
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            $('.closeStud').on('click', function (e) {
                e.preventDefault();
                var form = $(this).parents('form');
                Swal.fire({
                    html: `Are you sure you want to <strong>Close</strong> ?`,
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Ok!",
                    cancelButtonText: 'Nope, cancel it',
                    customClass: {
                        confirmButton: "btn btn-primary mr-2",
                        cancelButton: "btn btn-danger ml-3"
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            $('.members').on('click', function () {
                var items = $(this).data('id');
                $.ajax({
                    url: "{{ route('management.request.members') }}",
                    type: 'get',
                    data: {
                        "id": items,
                        "type": "1",
                        "mode": "1"
                    },
                    beforeSend: function () {
                        $('#trData').html(
                            `<tr><td colspan='2'><div class='text-center'><span class="spinner-border text-white me-2 align-self-center loader-sm"></span></div></td></tr>`
                        );
                    },
                    success: function (data) {
                        if (data.status == '1') {
                            $('#trData').html('').append(data.msg);
                        } else {
                            $('#trData').html('').append(`
                            <tr>
                                <td colspan='2'>
                                    <div>Something wrong please try again</div>
                                </td>
                            </tr>
                            `);
                        }
                    }

                });

            });


            $('.accepted').on('click', function () {
                var items = $(this).data('id');
                $.ajax({
                    url: "{{ route('management.request.members') }}",
                    type: 'get',
                    data: {
                        "id": items,
                        "type": "2",
                        "mode": "1",
                    },
                    beforeSend: function () {
                        $('#trDataAccept').html(
                            `<tr><td colspan='2'><div class='text-center'><span class="spinner-border text-white me-2 align-self-center loader-sm"></span></div></td></tr>`
                        );
                    },
                    success: function (data) {
                        if (data.status == '1') {
                            $('#trDataAccept').html('').append(data.msg);
                        } else {
                            $('#trDataAccept').html('').append(`
                            <tr>
                                <td colspan='2'>
                                    <div>Something wrong please try again</div>
                                </td>
                            </tr>
                            `);
                        }
                    }

                });
            });

        });
    </script>
@endsection
