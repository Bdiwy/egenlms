@extends('student.layouts.app')

@php
    use Carbon\Carbon;
    $counter = 1;
@endphp
{{-- @permission('total-queues') --}}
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
                    id="uploadedAvatar"
                    style="width: 70px; height: 70px;"
                />
                <div class="button-wrapper">
                    <h3 class="mb-0">{{$user->first_name}} {{$user->last_name}}</h3>
                </div>
            </div>
        </div>
        {{ Form::model($user, ['method' => 'GET', 'route' => [$resource['route'] . '.index'], 'class' => 'ms-0 me-0', 'files' => true, 'password' => $password]) }}

        @include('student.views.' . $resource['view'] . '.form')
        <a href="{{route('student.profile.edit')}}" type="submit" class="btn btn-primary ms-2 mb-4">Edit</a>
        {!! Form::close() !!}
    </div>
    <!-- /Account -->
@endsection


@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/forms-selects.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>

@endsection
{{-- @endpermission --}}
