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
        <div class="">
            <div class="middle-content container-xxl p-0">
                @include('management.components.header')
                <div class="card mt-4">
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6 h5">List of Groups</div>
                            <div class="col-md-6 text-end">
                                <a href="{{route($resource['route'].'.create')}}" class="btn btn-label-primary "><i class="bx bx-plus"></i> Create Group</a>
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
                                    <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $counter++ }}</td>
                                            <td>{{$item->start_date}}</td>
                                            <td>{{$item->name}}</td>
                                            <td>{{$item->teacher_id}}</td>
                                            <td>{{$item->t_hour_rate}}</td>	
                                            <td>{{$item->s_hour_rate}}</td>
                                            <td>{{$item->schedule}}</td>
                                            <td>{{$item->status}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="pagination-no_spacing mt-4">
            {!! $data->links() !!}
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
        </script>
    @endsection
@endpermission
