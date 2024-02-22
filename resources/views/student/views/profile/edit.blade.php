@extends('student.layouts.app')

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
        <form action="{{route('student.profile.update')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="d-flex align-items-start align-items-sm-center gap-4">
                    <img
                        src="{{$user->image}}"
                        alt="user-avatar"
                        class="d-block rounded"
                        style="width: 70px; height: 70px;"
                        id="uploadedAvatar"/>
                    <input
                        type="text"
                        id="onlineImage"
                        name="onlineImage"
                        hidden
                    />
                    <div class="button-wrapper">
                        <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                            <span class="d-none d-sm-block">Upload new photo</span>
                            <i class="bx bx-upload d-block d-sm-none"></i>
                            <input
                                type="file"
                                id="upload"
                                name="image"
                                class="account-file-input"
                                style="display: none;"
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
            {{ Form::model($user, ['method' => 'GET', 'route' => [$resource['route'] . '.index'], 'class' => 'ms-0 me-0', 'files' => true, 'password' => $password]) }}

            @include('student.views.' . $resource['view'] . '.form')
            <div class="mb-4 ms-2">
                <button type="submit" class="btn btn-primary me-2">Save changes</button>
                <button type="reset" class="btn btn-label-secondary" onclick="discard()">Discard</button>
            </div>
            {!! Form::close() !!}
        </form>
    </div>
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
                    location.assign("{{route('student.profile.index')}}");
                }
            });
        }

        $("#upload").on('change', function(e) {
            updateImagePreview(e);
            onlineImage.value = ''; // Clear the current value (necessary for security reasons)
        });

        function updateImagePreview(event) {
            let fileInput = event.target;
            let file = fileInput.files[0];
            let uploadedAvatar = document.getElementById('uploadedAvatar');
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
            let uploadedAvatar = document.getElementById('uploadedAvatar');
            let onlineImage = document.getElementById('onlineImage');
            $("#upload").val('');
            uploadedAvatar.src = "https://ui-avatars.com/api/?name={{$user->first_name}}+{{$user->last_name}}&background=random&rounded=true&bold=true&uppercase=true";
            onlineImage.value = ''; // Clear the current value (necessary for security reasons)
            onlineImage.files = null; // Clear the files property as well
            onlineImage.value = "https://ui-avatars.com/api/?name={{$user->first_name}}+{{$user->last_name}}&background=random&rounded=true&bold=true&uppercase=true";
        }
    </script>
@endsection
@endpermission
