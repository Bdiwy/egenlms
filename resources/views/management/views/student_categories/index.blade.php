@extends('management.layouts.app')
@section('title', __('dashboard.' . $resource['title']))


@php
    $counter = 1;
    use App\Models\Country;

@endphp
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@section('content')


    <div class="col-12">
            <div class="row">
                <div class="col-4">
                    <div class="page-meta">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-style2 mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('management.home') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Student Categories list</li>
                            </ol>
                        </nav>

                    </div>
                </div>

            </div>

            <!-- /BREADCRUMB -->

            <div class=" mt-4">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                                <div class="d-flex justify-content-between">
                                    <div class="h5 mt-2">{{ $titleOfTable }}</div>
                                    <div class="">
                                        @permission('add-families-to-category')
                                        <a href="{{ route($resource['route'].'.create') }}" type="button"
                                            class=" btn btn-label-primary">
                                            <i class="bx bx-plus"></i> Create category
                                        </a>
                                        @endpermission
                                    </div>
                                </div>
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center" scope="col" width="5%"> # </th>
                                        <th class="text-center" scope="col">Name</th>
                                        <th class="text-center" scope="col">Description</th>
                                        <th class="text-center" scope="col">Status</th>

                                        <th class="text-center" scope="col">Settings</th>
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
                                                        @permission('add-families-to-category')
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route($resource['route'] . '.createMember', $item->id) }}"><i
                                                                class="fa-solid fa-plus fa-lg me-1"></i> Assign students</a>
                                                        </li>
                                                        @endpermission
                                                        @permission('edit-families-category')
                                                        <li>
                                                            <a href="{{ route($resource['route'] . '.edit', $item->id) }}"
                                                                class="dropdown-item">
                                                                <i class="bx bx-edit-alt me-1"></i>
                                                                Edit
                                                            </a>
                                                        </li>
                                                        @endpermission
                                                        @permission('delete-families-category')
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
@endsection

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
