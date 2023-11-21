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
                    <h4>Total Request Cancel</h4>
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
                                    <th>From</th>
                                    <th>Session with</th>
                                    <th>Type</th>
                                    <th>Timezone</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @foreach ($queues as $item)
                                    @php
                                        $session = App\Models\MemberCourseDetails::select('student_id', 'teacher_id', 'parent_id')->find($item->class_id);
                                    @endphp
                                    <tr id="{{ $item->id }}">
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            @if ($item->user_type == 1)
                                                <span class="badge bg-label-info">Parent</span><br>
                                                <a href="{{ route('management.families.showy', $item->user_id) }}"
                                                    target="_blank" class="h6">
                                                    {{ parent_name($item->user_id) }}
                                                </a>

                                                <a href="{{ route('management.members.show', $session->student_id) }}"
                                                    target="_blank" class="h6">
                                                    ({{ student_name($session->student_id) }})
                                                </a>
                                            @elseif ($item->user_type == 2)
                                                <span class="badge bg-label-warning">Teacher</span><br>
                                                <a href="{{ route('management.teachers.showy', $item->user_id) }}"
                                                    target="_blank" class="h6">{{ teacher_name($item->user_id) }}</a>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->user_type == 2)
                                                <span class="badge bg-label-info">Parent</span><br>
                                                <a href="{{ route('management.families.showy', $session->parent_id) }}"
                                                    target="_blank" class="h6">
                                                    {{ parent_name($session->parent_id) }}
                                                </a>

                                                <a href="{{ route('management.members.show', $session->student_id) }}"
                                                    target="_blank" class="h6">
                                                    ({{ student_name($session->student_id) }})
                                                </a>
                                            @elseif ($item->user_type == 1)
                                                <span class="badge bg-label-warning">Teacher</span><br>
                                                <a href="{{ route('management.teachers.showy', $session->teacher_id) }}"
                                                    target="_blank" class="h6">{{ teacher_name($session->teacher_id) }}</a>
                                            @endif
                                        </td>

                                        <td class="">
                                            @if ($item->type == '1')
                                                {{-- 1 ->auto makup # 2-> resqudual --}}
                                                <span class="badge bg-label-primary">Auto makeup</span>
                                            @else
                                                <span class="badge bg-label-success">Reschedule</span>
                                                <p>
                                                    <b>New date:</b> {{ $item->date }} <br>
                                                    <b>New time:</b> {{ $item->time }} <br>
                                                </p>
                                            @endif
                                        </td>
                                        <td>{{ $item->timezone }}</td>
                                        <td>
                                            @if ($item->status == '2')
                                                <span class="badge bg-label-danger">Rejected</span>
                                            @elseif ($item->status == '1')
                                                <span class="badge bg-label-success">Accepted</span>
                                            @else
                                                <span class="badge bg-label-primary">Pending</span>
                                            @endif
                                        </td>
                                        <td>{{ date('d-m-Y h:i A', strtotime($item->created_at)) }}</td>
                                        <td>
                                            <div class="dropdown">
                                                
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('management.ClassHistory', $item->class_id) }}">
                                                        <i class='bx bx-show'></i> View class
                                                    </a>
                                                    @if ($item->status == '0')
                                                    <a class="dropdown-item approve" data-type="1" data-csrf_token="{{ csrf_token() }}"
                                                        data-id="{{ $item->id }}" href="javascript:void(0);"><i
                                                            class="bx bx-check"></i> Approve</a>
                                                    <a class="dropdown-item approve" data-type="2"
                                                        data-csrf_token="{{ csrf_token() }}"
                                                        data-id="{{ $item->id }}" href="javascript:void(0);"><i
                                                            class='bx bx-x'></i> Reject</a>
                                                    @endif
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
            $('.approve').on('click', function(e) {
                e.preventDefault();
                var queueID = $(this).data('id');
                var type = $(this).data('type');
                var csrf_token = $(this).data('csrf_token');
                Swal.fire({
                    html: `Are you sure <b>To Approve ?</b>`,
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
                        var routey = "/management/approve-request";

                        $.ajax({
                            url: link + routey,
                            type: 'post',
                            data: {
                                id: queueID,
                                typo: type,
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
        </script>
    @endsection
@endpermission
