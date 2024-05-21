@php
    $headers = [
        $resource['header'] => '#',
    ];
@endphp
@extends('management.layouts.app')
@permission('staff-members')
    @section('styles')
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    @endsection
    @section('title', 'Dashboard')

@section('content')
    <div class="col-12">
        <!-- Hoverable Table rows -->
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <div>
                    <h5 class="card-title mt-2">Staff Members</h5>
                </div>
                <div class="d-flex justify-content-between">
                    <form action="" method="GET" class="me-2" id="fillter_form">
                        <select name="role" id="filter_select" class="form-control">

                            <option value="">All</option>
                            {{-- <option {{ $category == 'owner' ? 'selected' : '' }} value="owner">Owner</option> --}}
                            <option {{ $category == 'manager' ? 'selected' : '' }} value="manager">Manager</option>
                            <option {{ $category == 'accountant' ? 'selected' : '' }} value="accountant">Accountant</option>
                            <option {{ $category == 'supervisor' ? 'selected' : '' }} value="supervisor">Supervisor</option>
                            <option {{ $category == 'support' ? 'selected' : '' }} value="support">Support</option>
                        </select>

                    </form>
                    @permission('add-members')
                        <a href="{{ route('management.admins.create') }}" class="btn btn-label-primary"><i
                                class="bx bx-plus"></i>
                            Add Member
                        </a>
                    @endpermission
                </div>



            </div>
            <div class="card-body">

                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>User name</th>
                                <th>Phone</th>
                                <th>Role</th>
                                @permission('staff-actions')
                                    <th>Actions</th>
                                @endpermission
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($data as $item)
                                <tr>
                                    <td class="ps-0">
                                        <div class="d-flex">
                                            <div class="avatar me-2">
                                                <img alt="avatar" src="{{ $item->image }}" class="rounded-circle" />
                                            </div>
                                            <div class="media-body align-self-center">
                                                <h6 class="mb-0">{{ $item->name }}
                                                </h6>
                                                <span>{{ $item->email }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $item->username }}</td>
                                    <td>{{ $item->phone }}</td>
                                    <td>
                                        @if (empty($item->category))
                                            @foreach ($item->roles as $role)
                                                <span class="badge bg-label-primary">{{ $role->name }}</span>
                                            @endforeach
                                        @else
                                            <span class="badge bg-label-primary">{{ $item->category }}</span>
                                        @endif
                                    </td>
                                    @permission('staff-actions')
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                       href="{{ route('management.admins.appear', $item->id) }}">
                                                        <i class='bx bx-show'></i>
                                                        Show All Action</a>
                                                    @permission('show-member-permission')
                                                        <a class="dropdown-item"
                                                            href="{{ route('management.admins.permission', $item->id) }}">
                                                            <i class='bx bx-show'></i>
                                                            Edit permissions</a>
                                                    @endpermission
                                                    @permission('edit-member-permission')
                                                        <a class="dropdown-item"
                                                            href="{{ route($resource['route'] . '.edit', $item->id) }}"><i
                                                                class="bx bx-edit-alt me-1"></i>
                                                            Edit</a>
                                                    @endpermission
                                                    <form action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                        style="" class="deletForm" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        @permission('delete-member')
                                                            <a href="javascript:;" class="dropdown-item deleteStud">
                                                                <i class="fa-regular fa-trash-can"></i>
                                                                Delete
                                                            </a>
                                                        @endpermission
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    @endpermission
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!--/ Hoverable Table rows -->
    </div>
@endsection
@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectElement = document.getElementById('filter_select');
            const formElement = document.getElementById('fillter_form');

            // Listen for the change event on the select element
            selectElement.addEventListener('change', function() {
                // Submit the form when the select value changes
                formElement.submit();
            });
        });
    </script>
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
