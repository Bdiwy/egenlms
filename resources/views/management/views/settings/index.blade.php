@php
    $headers = [
        $resource['header'] => '#',
    ];
@endphp
@extends('management.layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/tagify/tagify.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet"
          href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}"/>
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}" />
@endsection

@permission('basic-settings')
    @section('content')
        <div class="col-12">
            @include('management.components.header')
            <div class="d-flex justify-content-between  ">
                <div class="row ">
                    <div class="col-12">
                        <div class="middle-content container-xxl p-0">

                            <div class="card mt-4 mb-2">
                                <div class="card-body">
                                    {{ Form::model($item, ['method' => 'PATCH', 'route' => [$resource['route'] . '.update', $item->id], 'files' => true]) }}

                                    {{-- {{ Form::open(array('route'=>[$resource['route']. '.update',$data->id],'files'=>true)) }}
                            --}}
                                    <div class="box-body mb-4">
                                        @include('management.views.' . $resource['view'] . '.form')
                                    </div>
                                    <br>
                                    <button type="submit" class="btn btn-primary mt-4 sbmit_btn"><i class="fa-regular fa-floppy-disk me-1"></i> Submit</button>
                                    {!! Form::close() !!}
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>


        <!-- Button trigger modal -->


        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <form action="{{ route('management.privacy.form', $item->id) }}" method="POST">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Write privacy</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <textarea name="privacy" id="privacy" cols="30" rows="10">{{ $item->privacy }}</textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="teacherModal" tabindex="-1" aria-labelledby="teacherModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <form action="{{ route('management.privacy.formteacher', $item->id) }}" method="POST">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="teacherModalLabel">Write privacy for teachers</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <textarea name="teacherprivacy" id="teacherprivacy" cols="30" rows="10">{{ $item->teacherprivacy }}</textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endsection

    @section('scripts')
        <script src="{{ asset('assets/ckeditor/ckeditor.js') }}"></script>
        <script>
            CKEDITOR.replace('privacy');
            CKEDITOR.replace('teacherprivacy');
        </script>
        <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
        <script src="{{ asset('storage/assets/js/forms-selects.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
        <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    @endsection
@endpermission
