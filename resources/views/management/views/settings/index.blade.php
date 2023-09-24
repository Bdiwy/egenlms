@php
$headers = [
    $resource['header'] => '#',
];
@endphp
@extends('management.layouts.app')
@permission('basic-settings')

@section('styles')
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/tagify/tagify.css') }}" />
<link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}" />
@endsection

@section('content')
<div class="col-12">
    <div class="d-flex justify-content-between  ">
        <div class="row col-6">
            <div class="layout-px-spacing">
                <div class="middle-content container-xxl p-0">
                    @include('management.components.header')
                    <div class="card mt-4 mb-2">
                        <div class="card-body">
                            {{ Form::model($item, ['method' => 'PATCH', 'route' => [$resource['route'] . '.update', $item->id], 'files' => true]) }}

                            {{-- {{ Form::open(array('route'=>[$resource['route']. '.update',$data->id],'files'=>true)) }}
                            --}}
                            <div class="box-body">
                                @include('management.views.' . $resource['view'] . '.form')
                            </div>
                            <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>
                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row col-6">
            <div class="layout-px-spacing">
                <div class="middle-content container-xxl p-0">
                    <div class="card mt-5">
                        <div class="card-header">
                            <h4 class="fw-bolder text-dark">Social Media Information</h4>
                        </div>
                        <div class="card-body">
                            <div>
                                <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label">Youtube
                                    Link</label>
                                <input type="text" class="form-control" id="defaultFormControlInput"
                                    placeholder="https://youtube.com" aria-describedby="defaultFormControlHelp">
                            </div>
                            <div>
                                <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Facebook
                                    Link</label>
                                <input type="text" class="form-control" id="defaultFormControlInput"
                                    placeholder="https://facebook.com" aria-describedby="defaultFormControlHelp">
                            </div>
                            <div>
                                <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Twitter</label>
                                <input type="text" class="form-control" id="defaultFormControlInput"
                                    placeholder="https://twitter.com" aria-describedby="defaultFormControlHelp">
                            </div>
                            <div>
                                <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Whatsapp
                                    Number</label>
                                <input type="text" class="form-control" id="defaultFormControlInput"
                                    placeholder="+20123456789" aria-describedby="defaultFormControlHelp">
                            </div>
                            <div>
                                <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Management Group
                                    ID</label>
                                <input type="text" class="form-control" id="defaultFormControlInput" placeholder="ID"
                                    aria-describedby="defaultFormControlHelp">
                            </div>
                            <div>
                                <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Privacy and
                                    polices</label>
                                <button type="button" class="d-block btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">
                                    Edit your privacy
                                </button>
                            </div>
                            <div>
                                <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Privacy and
                                    polices for teacher</label>
                                <button type="button" class="d-block btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#teacherModal">
                                    Edit your privacy
                                </button>
                            </div>

                            
                            <div>
                                <label for="qr_code" class="fw-bolder mt-3 form-label ">Whatsapp Session</label>
                                <button type="button" class="d-block btn btn-primary mb-3">
                                    Connect
                                </button>
                                <span id="qr_code"></span>
                                <div>
                                    <img src="{{ asset('storage/uploads/1693146617_Open Quran Clipart Hd PNG, Opened Blue Quran, Blue, Navy, Quran PNG Image For Free Download.jpg') }}" style="width:300px" height="250">
                                </div>
                            </div>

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
        <form action="{{route('management.privacy.form',$item->id)}}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Write privacy</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <textarea name="privacy" id="privacy" cols="30" rows="10">{{$item->privacy}}</textarea>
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
        <form action="{{route('management.privacy.formteacher',$item->id)}}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="teacherModalLabel">Write privacy for teachers</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <textarea name="teacherprivacy" id="teacherprivacy" cols="30"
                        rows="10">{{$item->teacherprivacy}}</textarea>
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

<script src="{{asset('assets/ckeditor/ckeditor.js')}}"></script>
<script>
CKEDITOR.replace('privacy');
CKEDITOR.replace('teacherprivacy');
</script>
<script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
<script src="{{ asset('storage/assets/js/forms-selects.js') }}"></script>
@endsection
@endpermission