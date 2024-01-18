@extends('management.layouts.app')
@section('title', __('dashboard.' . $resource['title']))


@php
    $counter = 1;
@endphp
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@permission('show-courses-material')
    @section('content')
        <div class="col-12">
            <div class="row">
                <div class="col-4">
                    <div class="page-meta">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-style2 mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('management.home') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Courses list</li>
                            </ol>
                        </nav>

                    </div>
                </div>

            </div>

            <!-- /BREADCRUMB -->

            <div class="row mt-4">
                <div class="col-xl-12 col-lg-12 col-sm-12  ">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-6 h5">{{ $titleOfTable }}</div>
                                        <div class="col-6 text-end">
                                            <a href="{{ route($resource['route'] . '.create') }}" type="button"
                                                class="my-2 btn btn-primary">
                                                <i class="bx bx-plus"></i> Add Course
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th class="text-center" scope="col" width="5%"> # </th>
                                            <th class="text-center" scope="col">name</th>

                                            <th class="text-center" scope="col">settings</th>
                                        </tr>
                                        <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $item)
                                            <tr>
                                                <td>{{ $counter++ }}</td>
                                                <td class="text-center">{{ $item->name }}</td>

                                                <td class="text-center" colspan="2">
                                                    <div class="btn-group">
                                                        <button type="button"
                                                            class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="bx bx-dots-vertical-rounded"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end" style="">
                                                            <li>
                                                                <a href="{{ route($resource['route'] . '.edit', $item->id) }}"
                                                                    class="dropdown-item">
                                                                    Edit
                                                                </a>
                                                            </li>
                                                            @permission('delete-course-material')
                                                                <li>
                                                                    <form
                                                                        action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                                        style="" class="deletForm" method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <a href="javascript:;" class="dropdown-item deleteStud">
                                                                            Delete
                                                                        </a>
                                                                    </form>
                                                                </li>
                                                            @endpermission
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="pagination-no_spacing mt-4">
                                {!! $data->links() !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>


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
