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
                    <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                        <span class="d-none d-sm-block">Upload new photo</span>
                        <i class="bx bx-upload d-block d-sm-none"></i>
                        <input
                            type="file"
                            id="upload"
                            class="account-file-input"
                            hidden
                            accept="image/png, image/jpeg"/>
                    </label>
                    {{--                    <button type="button" class="btn btn-label-secondary account-image-reset mb-4">--}}
                    {{--                        <i class="bx bx-reset d-block d-sm-none"></i>--}}
                    {{--                        <span class="d-none d-sm-block">Reset</span>--}}
                    {{--                    </button>--}}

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
                {{--                        <div class="mb-3 col-md-6">--}}
                {{--                            <label for="lastName" class="form-label">Last Name</label>--}}
                {{--                            <input class="form-control" type="text" name="lastName" id="lastName" value="{{$last_name}}" />--}}
                {{--                        </div>--}}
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
                {{--                    <div class="mb-3 col-md-6">--}}
                {{--                        <label class="form-label" for="country">Country</label>--}}
                {{--                        <select id="country" name="country" class="select2 form-select">--}}
                {{--                            @foreach($countries as $country)--}}
                {{--                                <option value="{{$country->id}}">{{$country->name}}</option>--}}
                {{--                            @endforeach--}}
                {{--                        </select>--}}
                {{--                    </div>--}}
                {{--                    <div class="mb-3 col-md-6">--}}
                {{--                        <label for="language" class="form-label">Language {{$user}}</label>--}}
                {{--                        <select id="language" class="select2 form-select">--}}
                {{--                            @foreach($languages as $language)--}}
                {{--                                <option value="{{$language->id}}" @if($language->id == $user->language) selected @endif>{{$language->name}}</option>--}}
                {{--                            @endforeach--}}
                {{--                        </select>--}}
                {{--                    </div>--}}
                {{--                    <div class="mb-3 col-md-6">--}}
                {{--                        <label for="timeZones" class="form-label">Timezone</label>--}}
                {{--                        <select id="timeZones" class="select2 form-select">--}}
                {{--                            <option value="">Select Timezone</option>--}}
                {{--                            <option value="-12">(GMT-12:00) International Date Line West</option>--}}
                {{--                            <option value="-11">(GMT-11:00) Midway Island, Samoa</option>--}}
                {{--                            <option value="-10">(GMT-10:00) Hawaii</option>--}}
                {{--                            <option value="-9">(GMT-09:00) Alaska</option>--}}
                {{--                            <option value="-8">(GMT-08:00) Pacific Time (US & Canada)</option>--}}
                {{--                            <option value="-8">(GMT-08:00) Tijuana, Baja California</option>--}}
                {{--                            <option value="-7">(GMT-07:00) Arizona</option>--}}
                {{--                            <option value="-7">(GMT-07:00) Chihuahua, La Paz, Mazatlan</option>--}}
                {{--                            <option value="-7">(GMT-07:00) Mountain Time (US & Canada)</option>--}}
                {{--                            <option value="-6">(GMT-06:00) Central America</option>--}}
                {{--                            <option value="-6">(GMT-06:00) Central Time (US & Canada)</option>--}}
                {{--                            <option value="-6">(GMT-06:00) Guadalajara, Mexico City, Monterrey</option>--}}
                {{--                            <option value="-6">(GMT-06:00) Saskatchewan</option>--}}
                {{--                            <option value="-5">(GMT-05:00) Bogota, Lima, Quito, Rio Branco</option>--}}
                {{--                            <option value="-5">(GMT-05:00) Eastern Time (US & Canada)</option>--}}
                {{--                            <option value="-5">(GMT-05:00) Indiana (East)</option>--}}
                {{--                            <option value="-4">(GMT-04:00) Atlantic Time (Canada)</option>--}}
                {{--                            <option value="-4">(GMT-04:00) Caracas, La Paz</option>--}}
                {{--                        </select>--}}
                {{--                    </div>--}}
                {{--                    <div class="mb-3 col-md-6">--}}
                {{--                        <label for="currency" class="form-label">Currency</label>--}}
                {{--                        <select id="currency" class="select2 form-select">--}}
                {{--                            <option value="">Select Currency</option>--}}
                {{--                            <option value="usd">USD</option>--}}
                {{--                            <option value="euro">Euro</option>--}}
                {{--                            <option value="pound">Pound</option>--}}
                {{--                            <option value="bitcoin">Bitcoin</option>--}}
                {{--                        </select>--}}
                {{--                    </div>--}}
            </div>
            <div class="mt-2">
                <button type="submit" class="btn btn-primary me-2">Save changes</button>
                <button type="reset" class="btn btn-label-secondary">Cancel</button>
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
                    @if($action == 'edit')
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary sbmit_btn_form_data">Submit</button>
                        </div>
                    @elseif ($action == 'show')@endif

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
