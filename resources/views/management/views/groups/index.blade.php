@php
    $headers = [
        $resource['header'] => '#',
    ];
    $counter = 1;

@endphp
@extends('management.layouts.app')
@section('title', $resource['title'])
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@permission('show-students-list')
    @section('content')
        <div>
            <div class="middle-content container-xxl p-0">
                @include('management.components.header')
                <div class="card mt-4">
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6 h5">List of Groups</div>
                            <div class="col-md-6 text-end">
                                <a href="{{ route($resource['route'] . '.create') }}" class="btn btn-label-primary "><i
                                        class="bx bx-plus"></i> Create Group</a>
                            </div>
                        </div>
                        <div class="widget-content widget-content-area br-8">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th> # </th>
                                        <th>Start Date</th>
                                        <th>Group name</th>
                                        <th>Teacher name</th>
                                        <th>Teacher rate</th>
                                        <th>Student rate</th>
                                        <th>Schedual</th>
                                        <th>Status</th>
                                        <th>Options</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $counter++ }}</td>
                                            <td>{{ $item->start_date }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td>
                                                <a href="{{ route('management.teachers.showy', $item->teacher->id) }}">
                                                    {{ $item->teacher->first_name . ' ' . $item->teacher->last_name }}
                                                </a>
                                            </td>
                                            <td>{{ $item->t_hour_rate . ' ' . $item->teacher->currency }}</td>
                                            <td>{{ $item->s_hour_rate }} <small>(As parent rate)</small></td>
                                            <td>
                                                <button class="btn btn-label-primary show-timetable" data-bs-toggle="modal"
                                                    data-bs-target='#exampleModal' data-schedule='{{ $item->id }}'><i
                                                        class="fa-regular fa-eye me-1"></i> Time table</button>
                                            </td>
                                            <td>{!! $item->status == '0'
                                                ? '<span class="badge bg-label-success">Active</span>'
                                                : '<span class="badge bg-label-dark">Complate</span>' !!}</td>
                                            <td>

                                                <div class="dropdown">
                                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a href="{{ route('management.GroupDetailes', ['id' => $item->id]) }}"
                                                            class="dropdown-item show-students">
                                                            <i class="fa-regular fa-eye"></i> Show Groups
                                                        </a>
                                                        <a href="" class="dropdown-item show-students"
                                                            data-bs-toggle="modal" data-bs-target='#exampleModal'
                                                            data-id="{{ $item->id }}">
                                                            <i class="fa-regular fa-eye"></i> Show Students
                                                        </a>
                                                        <form action="{{ route('management.groups.destroy', $item->id) }}"
                                                            style="" class="deletForm" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <a href="javascript:;" class="dropdown-item deleteStud">
                                                                <i class="fa-regular fa-trash-can"></i> Delete Group
                                                            </a>
                                                        </form>
                                                    </div>
                                                </div>

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="pagination-no_spacing mt-4">
                                {!! $data->links() !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Details</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <table id="myTable" class="table" border="1">
                            <thead id="hedders">

                            </thead>
                            <tbody id="schedule-body">
                                <!-- Table body will be populated dynamically using jQuery -->
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @section('scripts')
        <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
        <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>

        <script>
            $('.deleteStud').on('click', function(e) {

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

            $('.show-timetable').on('click', function() {
                var id = $(this).data('schedule')
                $.ajax({
                    url: "{{ route('management.getGroupsTimetable') }}",
                    type: 'get',
                    data: {
                        "id": id,
                        "type": "1"
                    },
                    beforeSend: function() {
                        $('#get_teacher_in_categories').html(
                            `<tr><td colspan='3'><div class='text-center'><span class="spinner-border text-white me-2 align-self-center loader-sm"></span></div></td></tr>`
                        );
                    },
                    success: function(data) {
                        allCourseSchedule = data;
                        $("#hedders").html(`
                                    <tr>
                                    <th>Value</th>
                                    <th>Time</th>
                                    <th>Duration</th>
                                    </tr>
                                `);
                        $("#schedule-body").html('');

                        if (allCourseSchedule.length) {
                            allCourseSchedule.forEach((schedule) => {
                                let element = `<tr>
                            <td> ${schedule.value}</td>
                            <td> ${schedule.time}</td>
                            <td> <span class='badge bg-label-primary'>${schedule.duration} mins</span> </td>
                            </tr>`


                                $("#schedule-body").append(element);
                            });
                        } else {
                            $("#schedule-body").append(
                                '<tr> <td colspan="10" class="text-center" style="font-weight: bold;font-size: x-large;color: red;"> No Schedule Found </td>  </tr>'
                            );
                        }
                    }

                });
            });
            $('.show-students').on('click', function() {
                var id = $(this).data('id')
                $.ajax({
                    url: "{{ route('management.getGroupsTimetable') }}",
                    type: 'get',
                    data: {
                        "id": id,
                        "type": "2"
                    },
                    beforeSend: function() {
                        $('#get_teacher_in_categories').html(
                            `<tr><td colspan='3'><div class='text-center'><span class="spinner-border text-white me-2 align-self-center loader-sm"></span></div></td></tr>`
                        );
                    },
                    success: function(data) {
                        $("#hedders").html(`
                                    <tr>
                                        <th>#</th>
                                        <th>Student Name</th>
                                    <th>Parent Name</th>
                                    </tr>
                                `);
                        $("#schedule-body").html(data.msg);
                    }

                });
            });
            $('.deleteStud').on('click', function(e) {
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
        </script>
    @endsection
@else
    @section('content')
        @include('management.components.header')
        <div class="middle-content container-xxl p-0 d-flex justify-content-center">
            <div class="badge bg-label-warning mt-2 mb-2 ms-2 me-2">
                <span class="mt-2 mb-2">You Don't Have Permission To View This Page<br><br>Contact Your Owner For
                    More Info</span>
            </div>
        </div>
    @endsection
@endpermission
