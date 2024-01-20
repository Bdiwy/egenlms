@extends('management.views.students.showtemplate')
@section('show_parent_content')
    <div class="card mb-4">
        <div class="card-header">
            <h5>Setting Time Zone</h5>
            <div class="col-md-6">
                <h4 class="fw-bolder text-dark">Location information</h4>
            </div>
            <form action="{{ route('management.updateTimeZoneParent', $data->id) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-10 fv-row">
                            <label class="fw-bolder" for="country_select">Student Country<b class="text-danger">*</b></label>
                            <select name="country" id="country_select"
                                class="form-select form-select-solid {{ $errors->has('country') ? ' is-invalid' : null }}"
                                required data-token="{{ csrf_token() }}" data-control="select2" data-hide-search="true"
                                data-placeholder="Choose country">
                                <option disabled selected>Choose country</option>
                                @foreach ($countries as $country)
                                    <option @if (isset($data) && $data->country == $country->id) selected @endif value="{{ $country->id }}">
                                        {{ $country->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-10 fv-row">
                            <label class="fw-bolder" for="city_select">Student city<b class="text-danger">*</b></label>
                            <select name="city" id="city_select" required
                                class="form-select form-select-solid {{ $errors->has('city') ? ' is-invalid' : null }}"
                                data-control="select2" data-hide-search="true" data-placeholder="Choose city">
                                <option disabled selected>Choose country first</option>
                                @if (isset($data))
                                    <option selected value="{{ $data->city }}">
                                        {{ App\Models\City::where('id', $data->city)->first()->name }}
                                    </option>
                                @endif
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-0 fv-row">
                            <label class="fw-bolder mt-3">Timezone<b class="text-danger">*</b></label><small> (From
                                UTC)</small>
                            <select name="timezone" id="timezone_select" data-token="{{ csrf_token() }}" required
                                class="{{ $errors->has('timezone') ? ' is-invalid' : null }} form-select form-select-solid"
                                data-control="select2" data-hide-search="true" data-placeholder="Choose city">
                                <option disabled selected>Choose country first</option>
                                @if (isset($data))
                                    <option selected value="{{ $data->timezone }}">
                                        {{ $data->timezone }}</option>
                                @endif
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
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
