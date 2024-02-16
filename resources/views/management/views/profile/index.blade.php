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
        <div class="card-body">
            <div class="d-flex align-items-start align-items-sm-center gap-4">
                <img
                    src="{{$user->image}}"
                    alt="user-avatar"
                    class="d-block rounded"
                    id="uploadedAvatar"/>
                <div class="button-wrapper">
                    <h3 class="mb-0">{{$user->name}}</h3>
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
                            value="{{$user->name}}"
                            readonly
                            autofocus/>
                    </div><div class="mb-3 col-md-6">
                        <label for="firstName" class="form-label">Username</label>
                        <input
                            class="form-control"
                            type="text"
                            id="username"
                            name="username"
                            value="{{$user->username}}"
                            readonly
                            autofocus/>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="email" class="form-label">E-mail</label>
                        <input
                            class="form-control"
                            type="text"
                            id="email"
                            name="email"
                            readonly
                            value="{{$user->email}}"
                            placeholder="john.doe@example.com"/>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="phoneNumber">Phone Number</label>
                        <div class="input-group input-group-merge">
                            <input
                                type="text"
                                id="phoneNumber"
                                name="phoneNumber"
                                class="form-control"
                                readonly
                                value="{{$user->phone}}"
                                placeholder="0123456789"/>
                        </div>
                    </div>
                </div>
                <div class="mt-2">
                    <a href="{{route('management.profile.edit')}}" type="submit" class="btn btn-primary me-2">Edit</a>
                </div>
        </div>
    </div>

    <!-- /Account -->

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="" id="formtoreject">
                    @csrf
                    <input type="hidden" name="id" class="id" value="">
                    <input type="hidden" name="type" value="" class="type">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Reject request</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <label for="" class="form-label">Message[Optional]</label>
                        <textarea rows="3" class="form-control" name="message" placeholder="Write message"></textarea>
                    </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary sbmit_btn_form_data">Submit</button>
                        </div>
                </form>
            </div>
        </div>
    </div>
@endsection


@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/forms-selects.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>

@endsection
@endpermission
