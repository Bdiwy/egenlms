@php
//    use Carbon\Carbon;
use App\Models\Timezone;

    $headers = [
    $resource['header'] => $resource['route'].'.index',
    $resource['action'] => '#',
    ];
@endphp
@extends('management.layouts.app')
@section('styles')
<link rel="stylesheet"
    href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
@endsection
@section('content')
<div class="col-12 mb-4">
    @include('management.components.header')
</div>



<div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">

@include('management.views.teachers.teacher_header')

</div>
<div class="col-xl-8 col-lg-7 col-md-12 order-0 order-md-1">

    @include('management.views.teachers.teacher_nav')

    <div class="card mb-4">
        <div class="card-header">
            <h5>Update Timezone</h5>
            <form action="{{ route('management.teachers.updateTimeZoneTeacher', ['id' => $data->id]) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-10 fv-row">
                            <label class="fw-bolder" for="country_select">Student Country<b
                                    class="text-danger">*</b></label>
                            <select name="country" id="country_select"
                                    class="form-select form-select-solid select2 {{ $errors->has('country') ? ' is-invalid' : null }}"
                                    required data-token="{{ csrf_token() }}" data-control="select2"
                                    data-hide-search="true"
                                    data-placeholder="Choose country">
                                <option disabled selected>Choose country</option>
                                @foreach ($countries as $country)
                                    <option @if (isset($data) && $data->country == $country->id) selected
                                            @endif value="{{ $country->id }}">
                                        {{ $country->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-10 fv-row">
                            <label class="fw-bolder" for="city_select">Student city<b class="text-danger">*</b></label>
                            <select name="city" id="city_select" required
                                    class="form-select form-select-solid select2 {{ $errors->has('city') ? ' is-invalid' : null }}"
                                    data-control="select2" data-hide-search="true" data-placeholder="Choose city">
                                <option disabled selected>Choose country first</option>
                                @foreach(App\Models\State::select('id', 'name')->where('country_id', $data->country)->get() as $city)
                                    <option @if (isset($data) and $data->city == $city->id) selected
                                            @endif value="{{ $city->id }}">
                                        {{ $city->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <input name='type' value="parent" hidden>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-0 fv-row">
                            <label class="fw-bolder mt-3">Timezone<b class="text-danger">*</b></label><small> (From
                                UTC)</small>
                            <select name="timezone" id="timezone_select" data-token="{{ csrf_token() }}" required
                                    class="{{ $errors->has('timezone') ? ' is-invalid' : null }} form-select form-select-solid select2"
                                    data-control="select2" data-hide-search="true" data-placeholder="Choose city">
                                <option disabled selected>Choose country first</option>
                                @foreach(Timezone::select('id', 'name')->where('country_id', $data->country)->get() as $timezone)
                                    <option @if (isset($data) and $timezone->name == $data->timezone) selected
                                            @endif value="{{ $timezone->name }}">
                                        {{$timezone->name}} ({{ (new Carbon\CarbonTimeZone($timezone->name))->toOffsetName() }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-0 fv-row">
                            <label class="fw-bolder mt-3" for="timezone_diff">Time Difference<b
                                    class="text-danger">*</b></label>
                            {!! Form::text('timezone_diff', $data->timezone_diff, [
                                'id' => 'timezone_diff',
                                'placeholder' => 'Time difference',
                                'readonly',
                                'class' => 'form-control' . ($errors->has('timezone_diff') ? ' is-invalid' : null),
                            ]) !!}
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header">
            <h5>Update Language Notification</h5>
            <form action="{{ route('management.teachers.editLanguageNotify', ['id' => $data->id]) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-10 fv-row">
                            <label class="fw-bolder" for="country_select">Teacher Language<b
                                    class="text-danger">*</b></label>
                            <select name="lang" id="country_select"
                                    class="form-select form-select-solid {{ $errors->has('country') ? ' is-invalid' : null }}"
                                    required data-token="{{ csrf_token() }}" data-control="select2"
                                    data-hide-search="true"
                                    data-placeholder="Choose country">
                                <option value="1" {{ $data->lang == 1 ? 'selected' : '' }}> English </option>
                                <option value="2" {{ $data->lang == 2 ? 'selected' : '' }}> Arabic </option>
                                <option value="3" {{ $data->lang == 3 ? 'selected' : '' }}> French </option>
                            </select>
                        </div>
                    </div>
                </div>
                <input name='id' value={{$data->id}} hidden>
                <div class="row mt-4">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>


</div>



@endsection
@section('scripts')
<script src="{{ asset('storage/assets/vendor/libs/popper/popper.js')}}"></script>
<script src="{{ asset('storage/assets/js/ui-modals.js')}}"></script>
<script src="{{ asset('storage/assets/vendor/js/helpers.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/js/template-customizer.js') }}"></script>
<script src="{{ asset('storage/assets/js/config.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/js/extended-ui-sweetalert2') }}"></script>
<script src="{{ asset('storage/assets/js/pages-profile.js') }}"></script>
<script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>


<script>

    $('.select2').select2({});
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
                confirmButton: "btn btn-primary",
                cancelButton: "btn btn-danger"
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });

    });

$('.activateStud').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            html: `Are you sure you want to <strong>Activate</strong> ?`,
            icon: "question",
            buttonsStyling: false,
            showCancelButton: true,
            confirmButtonText: "Yes, Activate!",
            cancelButtonText: 'Nope, cancel it',
            customClass: {
                confirmButton: "btn btn-primary",
                cancelButton: "btn btn-danger"
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });

    });


    $('.deactivateStud').on('click', function(e) {
        e.preventDefault();
        var form = $(this).parents('form');
        Swal.fire({
            html: `Are you sure you want to <strong>Deactive</strong> ?`,
            icon: "question",
            buttonsStyling: false,
            showCancelButton: true,
            confirmButtonText: "Yes, Deactive!",
            cancelButtonText: 'Nope, cancel it',
            customClass: {
                confirmButton: "btn btn-primary",
                cancelButton: "btn btn-danger"
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });

    });

</script>
@endsection
