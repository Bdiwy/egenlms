@php
    $counter = 1;
@endphp
@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@permission('email-settings')
    @section('content')
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Emails Settings</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('management.add.emails') }}" method="POST">
                        @csrf
                        <div class="row">

                            <div class="col-md-4">
                                <label for="defaultFormControlInput" class="form-label">Server</label>
                                <input type="text" name="server" class="form-control" id="defaultFormControlInput"
                                    aria-describedby="defaultFormControlHelp">
                            </div>
                            <div class="col-md-4">
                                <label for="defaultFormControlInput" class="form-label">Email</label>
                                <input type="text" class="form-control" name="email" id="defaultFormControlInput"
                                    aria-describedby="defaultFormControlHelp">
                            </div>
                            <div class="col-md-3">
                                <label for="defaultFormControlInput" class="form-label">Password</label>
                                <div class="input-group input-group-merge">
                                    <input type="password" class="form-control" name="password" id="basic-default-password32"
                                        aria-describedby="basic-default-password">
                                    <span class="input-group-text cursor-pointer" id="toggle-password"><i
                                            class="bx bx-hide"></i></span>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <label for="defaultFormControlInput" class="form-label">Port</label>
                                <input type="number" class="form-control" name="port" id="defaultFormControlInput"
                                    aria-describedby="defaultFormControlHelp">
                            </div>
                        </div>
                        <div class="">
                            <button type="submit" class="btn btn-label-primary mt-4">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card mt-4">
                <div class="card-header">
                    <h5>Emails</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Server</th>
                                <th>Email</th>
                                <th>Password</th>
                                <th>Port</th>
                                <th>Settings</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $item)
                                <tr>
                                    <td>{{ $counter++ }}</td>
                                    <td>{{ $item->server }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td>{{ $item->password }}</td>
                                    <td>{{ $item->port }}</td>
                                    <td>
                                        <a href="#" class="">
                                            <form action="{{ route( 'management.destroy.emails', $item->id) }}"
                                                class="d-inline-block" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <span class="btn btn-label-danger deleteStud">
                                                    <i class="bx bx-x"></i>
                                                    Delete
                                                </span>
                                            </form>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="alert alert-danger">No emails added</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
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
        document.addEventListener("DOMContentLoaded", function() {
            const passwordInput = document.getElementById("basic-default-password32");
            const toggleButton = document.getElementById("toggle-password");

            toggleButton.addEventListener("click", function() {
                if (passwordInput.type === "password") {
                    passwordInput.type = "text";
                    toggleButton.innerHTML = '<i class="bx bx-show"></i>';
                } else {
                    passwordInput.type = "password";
                    toggleButton.innerHTML = '<i class="bx bx-hide"></i>';
                }
            });
        });
    </script>
@endsection
@endpermission
