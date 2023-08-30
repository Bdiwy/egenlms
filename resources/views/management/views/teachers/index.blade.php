@php
    $headers = [
        $resource['header'] => '#',
    ];
    $counter = 1;
    use App\Models\Teacher;
@endphp
@permission('teachers-list')
@extends('management.layouts.app')

@section('title', __('management.' . $resource['title']))
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@section('content')


    <div class="container">
        <!-- BREADCRUMB -->

        <div class="row">
            <div class="col-12">
                @include('management.components.header')
            </div>


        </div>

        <!-- /BREADCRUMB -->
        <div class="row">

            <div class="card mt-4 col-xl-12 col-lg-12 col-sm-12">
                <div class="card-body">
                    <div class="table-responsive">
                        <div class="container">
                            <div class="row">
                                <div class="col-6 h5">{{ $titleOfTable }}</div>
                                <div class="col-6 text-end">
                                    @permission('teachers-filter')
                                    <button
                                        class="dt-button buttons-collection dropdown-toggle btn btn-label-secondary mx-3"
                                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fa-solid fa-sort me-2"></i> <span> Filtter</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('management.teachers.status', 'Active') }}">
                                                <i class="fa-solid fa-check"></i> Active Teachers
                                                ({{ Teacher::where('status', 'Active')->count() }})
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('management.teachers.status', 'Deactive') }}">
                                                <i class="fa-solid fa-xmark"></i> Deactive Teachers
                                                ({{ Teacher::where('status', 'Deactive')->count() }})
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('management.teachers.status', 'SoftDelete') }}">
                                                <i class="fa-regular fa-trash-can"></i> Deleted Teachers
                                                ({{ Teacher::onlyTrashed()->count() }})
                                            </a>
                                        </li>
                                    </ul>
                                    @endpermission
                                    @permission('add-teachers')
                                        <a href="{{ route('management.teachers.create') }}" type="button"
                                            class="my-2 btn btn-primary">
                                            <i data-feather="plus"></i> Create
                                        </a>
                                    @endpermission
                                </div>
                            </div>
                        </div>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center" scope="col"> # </th>
                                    <th class="text-center" scope="col">Teacher name</th>
                                    <th class="text-center" scope="col">Phone</th>
                                    <th class="text-center" scope="col">Zoom Email</th>
                                    <th class="text-center" scope="col">Gender</th>
                                    <th class="text-center" scope="col">Country</th>
                                    <th class="text-center" scope="col">Timezone</th>
                                    <th class="text-center" scope="col">Settings</th>
                                </tr>
                                <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                            </thead>
                            <tbody>
                                @foreach ($data['Active'] as $item)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td class="text-start">
                                            <div class="d-flex">
                                                <div class="avatar me-2">
                                                    <img alt="avatar" src="{{ $item->image }}" class="rounded-circle" />
                                                </div>
                                                <div class="media-body align-self-center">
                                                    <a href="{{ route($resource['route'] . '.show', $item->id) }}"
                                                        target="_blank">
                                                        <h6 class="mb-0">{{ $item->first_name . ' ' . $item->last_name }}
                                                        </h6>
                                                        <span>{{ $item->email }}</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center"> <span class="table-inner-text">{{ $item->phone }}</span>
                                        </td>
                                        <td class="text-center">{{ $item->zoom_email }}</td>
                                        <td class="text-center">{!! $item->gender ?? '<span class="badge rounded-pill bg-danger">empty</span>' !!}</td>
                                        <td class="text-center"> {{ App\Models\Country::where('id', $item->country)->first()->name }}</td>
                                        <td class="text-center">{{ $item->timezone }}</td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    @if ($titleOfTable == 'Deleted Teachers')
                                                        @permission('restore-teachers')
                                                        <a href="{{ route('management.members.restore', $item->id) }}"
                                                            class="dropdown-item text-success">
                                                            <i class="fa-solid fa-rotate-right"></i> Restore
                                                        </a>
                                                        @endpermission
                                                        <a href="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                            class="dropdown-item">
                                                            <form
                                                                action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                                class="d-inline-block" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                @permission('force-delete-teachers')
                                                                <span class="text-danger deleteStud"><i
                                                                        class="fa-regular fa-trash-can"></i> Force
                                                                    Delete</span>
                                                                @endpermission

                                                            </form>
                                                        </a>
                                                    @else
                                                    @permission('show-teachers-details')
                                                        <a href="{{ route($resource['route'] . '.show', $item->id) }}"
                                                            target="_blank" class="dropdown-item">
                                                            <i class="fa-regular fa-eye"></i>
                                                            Show Details
                                                        </a>
                                                        @endpermission
                                                        @permission('edit-teachers-details')
                                                        <a href="{{ route($resource['route'] . '.edit', $item->id) }}"
                                                            class="dropdown-item">
                                                            <i class="fa-regular fa-pen-to-square"></i>
                                                            Edit {{ $item->first_name }}
                                                        </a>
                                                        @endpermission
                                                        <form
                                                            action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                            style="display: inline-block" method="POST">
                                                            @permission('delete-teachers')
                                                            <a href="#" class="deleteStud dropdown-item">
                                                                @csrf
                                                                @method('DELETE')
                                                                <i class="fa-regular fa-trash-can"></i>
                                                                Delete {{ $item->first_name }}
                                                            </a>
                                                            @endpermission
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination-no_spacing mt-4">
                        {!! $data['Active']->links() !!}
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2') }}"></script>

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
@endpermission