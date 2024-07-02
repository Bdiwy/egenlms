
@php use App\Models\Timezone; @endphp
@extends('management.views.students.showtemplate')
@section('styles')
    <link rel="stylesheet"
          href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
@endsection
@section('show_parent_content')
    <div class="card mb-4">
        <div class="card-header">
            <h5>Update Timezone</h5>
            <form action="{{ route('management.updateTimeZoneParent', ['id' => $data->id]) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-10 fv-row">
                            <label class="fw-bolder" for="country_select">Student Country<b
                                    class="text-danger">*</b></label>
                            <select name="country" id="country_select"
                                    class="form-select form-select-solid select2{{ $errors->has('country') ? ' is-invalid' : null }}"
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
            <form action="{{ route('management.editLanguageNotify', ['id' => $data->id]) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-10 fv-row">
                            <label class="fw-bolder" for="country_select">Parent Language<b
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

@endsection

