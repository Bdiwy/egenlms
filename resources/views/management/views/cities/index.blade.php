@extends('management.layouts.app')
@section('title', __('dashboard.' . $resource['title']))


@php
    $counter = 1;
    use App\Models\Country;

@endphp
@permission('locations')
    @section('content')
        <div class="layout-px-spacing">
            <div class="middle-content container-xxl p-0">
                <div class="row">
                    <div class="col-4">
                        <div class="page-meta">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-style2 mb-0">
                                    <li class="breadcrumb-item"><a href="{{ route('management.home') }}">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Cities list</li>
                                </ol>
                            </nav>

                        </div>
                    </div>

                </div>

                <!-- /BREADCRUMB -->

                <div class="row layout-top-spacing mt-4">
                    <div class="col-xl-12 col-lg-12 col-sm-12  card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-6 h5">{{ $titleOfTable }}</div>
                                        <div class="col-6 text-end">
                                            @permission('add-locations')
                                                <a href="{{ route($resource['route'] . '.create') }}" type="button"
                                                    class="my-2 btn btn-primary">
                                                    <i data-feather="plus"></i> create
                                                </a>
                                            @endpermission
                                        </div>
                                    </div>
                                </div>
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th scope="col" width="5%"> # </th>
                                            <th class="text-center" scope="col">name</th>

                                            <th class="text-center" scope="col">state</th>
                                            <th class="text-center" scope="col">country</th>
                                            <th class="ps-0" scope="col">country code</th>
                                            <th class="ps-0" scope="col">Settings</th>
                                        </tr>
                                        <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $item)
                                            <tr>
                                                <td>{{ $counter++ }}</td>
                                                <td class="text-center">{{ $item->name }}</td>

                                                <td class="text-center">{{ $item->state->name }} </td>
                                                <td class="text-center">{{ $item->country->name }}</td>
                                                <td class="text-center">{{ $item->country_code }}</td>
                                                <td class="text-center" colspan="2">
                                                    <div class="btn-group">
                                                        <button type="button"
                                                            class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="bx bx-dots-vertical-rounded"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end" style="">
                                                            @permission('edit-locations')
                                                                <li>
                                                                    <a href="{{ route($resource['route'] . '.edit', $item->id) }}"
                                                                        class="dropdown-item">
                                                                        Edit
                                                                    </a>
                                                                </li>
                                                            @endpermission
                                                            @permission('delete-locations')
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
