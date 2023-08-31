@extends('management.layouts.app')

@php
    $counter = 1;
@endphp

@section('styles')
@endsection

@section('content')
    {{-- ----------------------------------------- --}}
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5>Activate Student
                        <p class="text-muted">
                            <small>Activate stop student automatic or manually</small>
                        </p>
                    </h5>
                    <div class="input-group mb-3">
                        <div class="input-group-text">
                            <input class="form-check-input check_btn_click" id="flexCheckDefault0" name="request_type" checked
                                type="radio" value="2">
                            <label for="flexCheckDefault0" class="mt-1 ms-2"> Automatic return </label>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <div class="input-group-text">
                            <input class="form-check-input check_btn_click" id="flexCheckDefault1" name="request_type"
                                type="radio" value="1">
                            <label for="flexCheckDefault1" class="mt-1 ms-2"> Manual return </label>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row trial_section" style="display: none">
                        <div class="col-md-12 ">
                            {{ Form::model($item, ['method' => 'PATCH', 'route' => route('management.student.activate_return',), 'class' => 'students_form', 'files' => false]) }}
                            @include('management.views.members.return_form')
                            
                            <button type="submit" class="btn btn-label-primary mt-4 sbmit_btn"> Submit</button>

                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection

@section('scripts')
    <script>
        $(function() {

            $('.check_btn_click').on('change', function() {
                $('.trial_section').toggle();
            });
        })
    </script>
@endsection
