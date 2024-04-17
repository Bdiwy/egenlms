@extends('management.layouts.app')

@php
    use Carbon\Carbon;
    $counter = 1;
@endphp
@permission('total-queues')
    @section('styles')
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    @endsection


    @section('content')
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Total Queues</h4>
                    <div class="d-flex justify-content-end">
                        <div class="col-2">

                            <select id="select2_level" class="select2 form-select form-conntrol">
                                <option value="">Filter by Level</option>
                                <option value="1">Urgent</option>
                                <option value="2">Medium</option>
                                <option value="3">Normal</option>
                            </select>

                        </div>
                        <div class="col-2 ms-3">
                            <select id="select2_status" class="select2 form-select form-conntrol">
                                <option value="">Filter by Status</option>
                                <option value="1">Open</option>
                                <option value="2">In progress</option>
                                <option value="3">Closed</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Added By</th>
                                    <th>Level</th>
                                    <th>Text</th>
                                    <th>Class</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @foreach ($queues as $item)
                                    <tr id="{{ $item->id }}">
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            {{ admin_name($item->user_id) }}
                                        </td>
                                        <td>
                                            @if ($item->level == '1')
                                                <span class="badge bg-label-danger">Urgent</span>
                                            @elseif ($item->level == '2')
                                                <span class="badge bg-label-warning">Medium</span>
                                            @else
                                                <span class="badge bg-label-primary">Normal</span>
                                            @endif
                                        </td>
                                        <td class="text-wrap">{{ $item->text }}</td>
                                        @if (!is_null(\App\Models\MemberCourseDetails::select('id')->find($item->class_id)))
                                            <td> <a href="{{ route('management.ClassHistory', $item->class_id) }}">View</a></td>
                                            @else
                                            <td><span class="badge bg-label-danger">Deleted Session</span></td>
                                        @endif
                                        <td>
                                            @if ($item->status == '0')
                                                <span class="badge bg-label-danger ">Still open</span>
                                            @elseif ($item->status == '1')
                                                <span class="badge bg-label-warning">In progress</span>
                                            @else
                                                <span class="badge bg-label-success">Close</span>
                                            @endif
                                            <small class="d-block">
                                                {{ !is_null($item->user_deal) ? admin_name($item->user_deal) . ' Deal with it' : ' ' }}
                                            </small>

                                        </td>
                                        <td>{{ date('d-m-Y h:i A', strtotime($item->created_at)) }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    @if ($item->status == '0')
                                                        @permission('inprogress-queues')
                                                            <a class="inProgress dropdown-item"
                                                                data-csrf_token="{{ csrf_token() }}"
                                                                data-queueID="{{ $item->id }}" href="javascript:void(0);"><i
                                                                    class="bx bx-cog"></i> In
                                                                Progress</a>
                                                        @endpermission
                                                    @else
                                                        @permission('reverse-queues')
                                                            <a class="dropdown-item reverseStatus"
                                                                data-csrf_token="{{ csrf_token() }}"
                                                                data-queueID="{{ $item->id }}" href="javascript:void(0);"><i
                                                                    class='bx bx-revision'></i>
                                                                Reverse Status</a>
                                                        @endpermission
                                                        @if ($item->status != '2')
                                                            @permission('close-queues')
                                                                <a class="dropdown-item closequeue"
                                                                    data-csrf_token="{{ csrf_token() }}"
                                                                    data-queueID="{{ $item->id }}"
                                                                    href="javascript:void(0);"><i class='bx bx-badge-check'></i>
                                                                    Close
                                                                </a>
                                                            @endpermission
                                                        @endif
                                                    @endif
                                                    @permission('delete-queues')
                                                        <a class="dropdown-item deletequeue" data-csrf_token="{{ csrf_token() }}"
                                                            data-queueID="{{ $item->id }}" href="javascript:void(0);"><i
                                                                class='bx bx-trash'></i> Delete
                                                        </a>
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
        <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
        <script src="{{ asset('storage/assets/js/forms-selects.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
        <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>

        <script>
            $('.inProgress').on('click', function(e) {
                e.preventDefault();
                var queueID = $(this).data('queueid');
                var csrf_token = $(this).data('csrf_token');
                Swal.fire({
                    html: `Are you sure <b>You will deal with this?</b>`,
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Yes !",
                    cancelButtonText: 'Nope, cancel it',
                    customClass: {
                        confirmButton: "btn btn-primary",
                        cancelButton: "btn btn-danger"
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        var routey = "/management/inprogress-queues";

                        $.ajax({
                            url: link + routey,
                            type: 'post',
                            data: {
                                id: queueID,
                                _token: csrf_token,
                            },
                            success: function(data) {

                                if (data.status == 1) {
                                    Swal.fire(
                                        'Successfully',
                                        data.msg,
                                        'success'
                                    );

                                    var elementsWithStatus1 = $('[data-status="' +
                                        session_class_id + '"]');
                                    elementsWithStatus1.find('span:first').remove();
                                    elementsWithStatus1.prepend(
                                        '<span class="badge bg-primary">Pending</span>')

                                } else {
                                    Swal.fire(
                                        'Error',
                                        data.msg,
                                        'error'
                                    )
                                }
                            },
                            error: function(data) {
                                console.log(data);

                            }

                        });
                    }
                });

            });
            $('.reverseStatus').on('click', function(e) {
                e.preventDefault();
                var queueID = $(this).data('queueid');
                var csrf_token = $(this).data('csrf_token');
                Swal.fire({
                    html: `Are you sure ?`,
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Yes !",
                    cancelButtonText: 'Nope, cancel it',
                    customClass: {
                        confirmButton: "btn btn-primary",
                        cancelButton: "btn btn-danger"
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        var routey = "/management/reverse-queues";
                        $.ajax({
                            url: link + routey,
                            type: 'post',
                            data: {
                                id: queueID,
                                _token: csrf_token,
                            },
                            success: function(data) {

                                if (data.status == 1) {
                                    Swal.fire(
                                        'Successfully',
                                        data.msg,
                                        'success'
                                    );
                                } else {
                                    Swal.fire(
                                        'Error',
                                        data.msg,
                                        'error'
                                    )
                                }
                            },
                            error: function(data) {
                                console.log(data);
                            }
                        });
                    }
                });

            });
            $('.closequeue').on('click', function(e) {
                e.preventDefault();
                var queueID = $(this).data('queueid');
                var csrf_token = $(this).data('csrf_token');
                Swal.fire({
                    html: `Are you sure ?`,
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Yes !",
                    cancelButtonText: 'Nope, cancel it',
                    customClass: {
                        confirmButton: "btn btn-primary",
                        cancelButton: "btn btn-danger"
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        var routey = "/management/close-queues";
                        $.ajax({
                            url: link + routey,
                            type: 'post',
                            data: {
                                id: queueID,
                                _token: csrf_token,
                            },
                            success: function(data) {

                                if (data.status == 1) {
                                    Swal.fire(
                                        'Successfully',
                                        data.msg,
                                        'success'
                                    );
                                } else {
                                    Swal.fire(
                                        'Error',
                                        data.msg,
                                        'error'
                                    )
                                }
                            },
                            error: function(data) {
                                console.log(data);
                            }
                        });
                    }
                });

            });
            $('.deletequeue').on('click', function(e) {
                e.preventDefault();
                var queueID = $(this).data('queueid');
                var csrf_token = $(this).data('csrf_token');
                Swal.fire({
                    html: `Are you sure ?`,
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Yes !",
                    cancelButtonText: 'Nope, cancel it',
                    customClass: {
                        confirmButton: "btn btn-primary",
                        cancelButton: "btn btn-danger"
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        var routey = "/management/delete-queues";
                        $.ajax({
                            url: link + routey,
                            type: 'post',
                            data: {
                                id: queueID,
                                _token: csrf_token,
                            },
                            success: function(data) {
                                if (data.status == 1) {
                                    Swal.fire(
                                        'Successfully',
                                        data.msg,
                                        'success'
                                    );
                                    $('#' + queueID).remove()
                                } else {
                                    Swal.fire(
                                        'Error',
                                        data.msg,
                                        'error'
                                    )
                                }
                            },
                            error: function(data) {
                                console.log(data);
                            }
                        });
                    }
                });

            });
        </script>
    @endsection
@endpermission
