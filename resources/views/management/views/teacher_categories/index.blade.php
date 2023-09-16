@extends('management.layouts.app')
@section('title', __('dashboard.' . $resource['title']))

@permission('view-teacher-category')
@php
    $counter = 1;

@endphp
@section('content')


    <div class="layout-px-spacing">
        <div class="middle-content container-xxl p-0">
            <div class="row">
                <div class="col-4">
                    <div class="page-meta">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-style2 mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('management.home') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Teacher Categories list</li>
                            </ol>
                        </nav>

                    </div>
                </div>

            </div>

            <!-- /BREADCRUMB -->

            <div class="row layout-top-spacing mt-4">
                <div class="col-xl-12 col-lg-12 col-sm-12 ">
                    <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <div class="container">
                                <div class="row">
                                    <div class="col-6 h5">{{ $titleOfTable }}</div>
                                    <div class="col-6 text-end">
                                        @permission('create-teacher-category')
                                        <a href="{{ route($resource['route'].'.create') }}" type="button"
                                            class="my-2 btn btn-primary">
                                            <i class="bx bx-plus"></i> Add Category
                                        </a>
                                        @endpermission
                                    </div>
                                </div>
                            </div>
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center" scope="col" width="5%"> # </th>
                                        <th class="text-center" scope="col">name</th>
                                        <th class="text-center" scope="col">Description</th>
                                        <th class="text-center" scope="col">Status</th>

                                        <th class="text-center" scope="col">settings</th>
                                    </tr>
                                    <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $counter++ }}</td>
                                            <td class="text-center">{{ $item->name }}</td>
                                            <td class="text-center">{{ $item->description }}</td>
                                            <td class="text-center">{{ $item->status }}</td>

                                            <td class="text-center" colspan="2">
                                                <div class="dropdown">
                                                    <button type="button"
                                                        class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end" style="">
                                                        @permission('add-teachers-to-category')
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route($resource['route'] . '.createMember', $item->id) }}"><i
                                                                class="fa-solid fa-plus fa-lg"></i> Assign Teachers</a>
                                                        </li>
                                                        @endpermission
                                                        @permission('edit-teacher-category')
                                                        <li>
                                                            <a href="{{ route($resource['route'] . '.edit', $item->id) }}"
                                                                class="dropdown-item">
                                                                <i class="bx bx-edit-alt me-1"></i>
                                                                Edit
                                                            </a>
                                                        </li>
                                                        @endpermission
                                                        @permission('delete-teachers-category')
                                                        <li>
                                                            <form
                                                                action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                                style="" class="deletForm" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <a href="javascript:;" class="dropdown-item deleteStud">
                                                                    <i class="bx bx-trash me-1"></i>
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
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/js/sweetalert.js') }}"></script>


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
@endpermission
