@extends('management.layouts.app')

@php
    use Carbon\Carbon;
    $counter = 1;
@endphp
@permission('total-queues')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}"/>
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection


@section('content')
    <!-- Account -->
    <div class="card">
        <form action="{{route('management.profile.update')}}" method="POST">
            @csrf
            <div class="card-body">
                <div class="d-flex align-items-start align-items-sm-center gap-4">
                    <img
                        src="{{$user->image}}"
                        alt="user-avatar"
                        class="d-block rounded"
                        style="width: 70px; height: 70px;"
                        id="uploadedAvatar"/>
                    <div class="button-wrapper">
                        <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                            <span class="d-none d-sm-block">Upload new photo</span>
                            <i class="bx bx-upload d-block d-sm-none"></i>
                            <input
                                type="file"
                                id="upload"
                                name="image"
                                class="account-file-input"
                                hidden
                                onchange="updateImagePreview(event)"
                                accept="image/png, image/jpeg"/>
                        </label>
                        <button type="button" class="btn btn-label-secondary account-image-reset mb-4"
                                onclick="resetImagePreview()">
                            <i class="bx bx-reset d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Reset</span>
                        </button>

                        <p class="text-muted mb-0">Allowed JPG, GIF or PNG. Max size of 1MB</p>
                    </div>
                </div>
            </div>
            <hr class="my-0"/>
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label for="firstName" class="form-label">Name</label>
                        <input
                            class="form-control"
                            type="text"
                            id="name"
                            name="name"
                            required
                            value="{{$user->name}}"
                            autofocus/>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="firstName" class="form-label">Username</label>
                        <input
                            class="form-control"
                            type="text"
                            id="username"
                            name="username"
                            required
                            value="{{$user->username}}"
                            autofocus/>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="email" class="form-label">E-mail</label>
                        <input
                            class="form-control"
                            type="text"
                            id="email"
                            name="email"
                            required
                            value="{{$user->email}}"
                            placeholder="john.doe@example.com"/>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="phoneNumber">Phone Number</label>
                        <div class="input-group input-group-merge">
                            <input
                                type="text"
                                id="phoneNumber"
                                name="phone"
                                required
                                class="form-control"
                                value="{{$user->phone}}"
                                placeholder="0123456789"/>
                        </div>
                    </div>
                </div>
                <div class="mt-2">
                    <button type="submit" class="btn btn-primary me-2">Save changes</button>
                    <button type="reset" class="btn btn-label-secondary" onclick="discard()">Discard</button>
                </div>
            </div>
        </form>
    </div>

    <!-- /Account -->

@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/forms-selects.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script>
        function discard() {
            Swal.fire({
                html: `Are you sure?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes",
                cancelButtonText: 'Cancel',
                customClass: {
                    confirmButton: "btn btn-primary me-4",
                    cancelButton: "btn btn-danger ms-4"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    history.back();
                }
            });
        }

        function updateImagePreview(event) {
            const fileInput = event.target;
            const file = fileInput.files[0];
            const uploadedAvatar = document.getElementById('uploadedAvatar');
            if (file) {
                if (file.size > 1024 * 1024) {
                    Swal.fire({
                        html: `Image Exceded Max Size <b>(1 MB)</b>, please upload a smaller image.`,
                        icon: "error",
                        title: "Error",
                        buttonsStyling: false,
                        confirmButtonText: "Ok",
                        customClass: {
                            confirmButton: "btn btn-primary me-4",
                        }
                    });
                } else {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        uploadedAvatar.src = e.target.result;
                    }
                    reader.readAsDataURL(file);
                }
            }
        }

        function resetImagePreview() {
            const uploadedAvatar = document.getElementById('uploadedAvatar');
            console.log("{{$user->image}}");
            uploadedAvatar.src = "{{$user->image}}";
        }
    </script>
@endsection
@endpermission
