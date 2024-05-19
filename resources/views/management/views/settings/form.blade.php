@php
    use App\Models\Setting;
    $setting = Setting::first();
@endphp
<div class="row">
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder">System information</h4>
        </div>
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="col-12">
                <label class="fw-bolder mt-3 form-label">Company Logo</label>
                <div class="mb-10 fv-row col-12">
                    <input type="file" name="logo"
                        class="form-control {{ $errors->has('logo') ? ' is-invalid' : null }}">
                </div>
            </div>
            <div class="col-12">
                <label class="fw-bolder mt-3 form-label">Company name</label>
                <div class="mb-10 fv-row col-12">
                    {!! Form::text('company_name', null, [
                        'id' => 'name',
                        'placeholder' => 'Company name',
                        'class' => 'form-control' . ($errors->has('company_name') ? ' is-invalid' : null),
                    ]) !!}
                    {{-- <input type="text"  name="company_name" class='form-control {{($errors->has('company_name') ? ' is-invalid' : null)}}' placeholder='Company name' value="{{$item->company_name}}"> --}}
                </div>
            </div>
            <div class="col-12">
                <label class="fw-bolder mt-3 form-label">Domain name</label>
                <div class="mb-10 fv-row col-12">
                    {!! Form::text('domain', null, [
                        'id' => 'name',
                        'placeholder' => 'Domain name',
                        'class' => 'form-control' . ($errors->has('domain_name') ? ' is-invalid' : null),
                    ]) !!}
                    {{-- <input type="text"  name="company_name" class='form-control {{($errors->has('company_name') ? ' is-invalid' : null)}}' placeholder='Company name' value="{{$item->company_name}}"> --}}
                </div>
            </div>
            <div class="col-12">
                <label class="fw-bolder mt-3 form-label">Phone</label>
                <div class="mb-10 fv-row col-12">
                    {!! Form::text('phone', null, [
                        'id' => 'name',
                        'placeholder' => 'Phone',
                        'class' => 'form-control' . ($errors->has('phone') ? ' is-invalid' : null),
                    ]) !!}
                </div>
            </div>
            <div class="col-12">
                <label class="fw-bolder mt-3 form-label">Whats app number</label>
                <div class="mb-10 fv-row col-12">
                    {!! Form::text('whatsapp', null, [
                        'id' => 'name',
                        'placeholder' => 'Whats app number',
                        'class' => 'form-control' . ($errors->has('whatsapp') ? ' is-invalid' : null),
                    ]) !!}
                </div>
            </div>
            <div class="col-12">
                <label class="fw-bolder mt-3 form-label">Email info</label>
                <div class="mb-10 fv-row col-12">
                    {!! Form::text('email_info', null, [
                        'id' => 'name',
                        'placeholder' => 'info@companyname.com',
                        'class' => 'form-control' . ($errors->has('email_info') ? ' is-invalid' : null),
                    ]) !!}
                </div>
            </div>
            <div class="col-12">
                <label class="fw-bolder mt-3 form-label">Send message on whatsapp</label>
                <div class="mb-10 fv-row col-12">
                    <select name="send_group" class="form-control" id="">
                        <option value="1" {{ $item->send_group == 1 ? 'selected' : '' }}>Send All Message To Group
                        </option>
                        <option value="2" {{ $item->send_group == 2 ? 'selected' : '' }}>Send All Message Private
                        </option>
                    </select>
                </div>
            </div>
            <div class="col-12">
                <label class="fw-bolder mt-3 form-label">Management Whatsapp Group</label>
                <div class="mb-10 fv-row col-12">
                    {!! Form::text('group_name', null, [
                        'id' => 'name',
                        'placeholder' => 'Management',
                        'class' => 'form-control' . ($errors->has('group_name') ? ' is-invalid' : null),
                    ]) !!}
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Student Privacy and
                        polices</label>
                    <button type="button" class="d-block btn btn-label-info" data-bs-toggle="modal"
                        data-bs-target="#exampleModal">
                        Edit your privacy
                    </button>
                </div>
                <div class="col-md-6">
                    <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Teacher Privacy and
                        polices</label>
                    <button type="button" class="d-block btn btn-label-warning" data-bs-toggle="modal"
                        data-bs-target="#teacherModal">
                        Edit your privacy
                    </button>
                </div>
            </div>



        </div>

    </div>
    <div class="col-md-6">
        <div class="">
            <label class="fw-bolder mt-3 form-label">Full Addrees</label>
            <div class="mb-10 fv-row">
                {!! Form::text('address', null, [
                    'id' => 'name',
                    'placeholder' => '33 Mansouria st,',
                    'class' => 'form-control' . ($errors->has('addrees') ? ' is-invalid' : null),
                ]) !!}
            </div>

            <label class="fw-bolder mt-3 form-label">Country</label>
            <div class="input-group">

                {{-- <label class="input-group-text bg-label-info" for="country_select">Select Country</label> --}}
                <select name="country" id="country_select"
                    class="form-select form-select-solid {{ $errors->has('country') ? ' is-invalid' : null }}" required
                    data-token="{{ csrf_token() }}" data-control="select2" data-hide-search="true"
                    data-placeholder="Choose country">
                    <option disabled selected>Choose country</option>
                    @foreach ($countries as $country)
                        <option @if (isset($item) && $item->country == $country->name) selected @endif value="{{ $country->id }}">
                            {{ $country->name }}</option>
                    @endforeach
                </select>

            </div>

            <label class="fw-bolder mt-3 form-label">City</label>
            <div class="input-group">
                {{-- <label class="input-group-text bg-label-warning" for="city_select">Select City</label> --}}
                <select name="city" id="city_select" required
                    class="form-select form-select-solid {{ $errors->has('city') ? ' is-invalid' : null }}"
                    data-control="select2" data-hide-search="true" data-placeholder="Choose city">
                    <option disabled selected>Choose country first</option>
                    @if (isset($item))
                        @if ($item->city)
                            @php $CurrentCity = App\Models\State::where('name',$item->city)->first() @endphp
                            <option selected value="{{ $CurrentCity->id }}">{{ $CurrentCity->name }}</option>
                        @endif
                    @endif
                </select>
            </div>

        </div>

        <div class="">
            <label class="fw-bolder mt-3 form-label">System Timezone (php timezone)</label>
            <div class="mb-10 fv-row col-12">
                <select name="timezone" id="select2_fromtimezone"
                    class="select2 form-select form-conntrol {{ $errors->has('timezone') ? ' is-invalid' : null }}"
                    data-placeholder="Pick Timezone">
                    @foreach ($timezones as $itom)
                        <option value="{{ $itom->name }}" {{ $item->timezone == $itom->name ? 'selected' : '' }}>
                            {{ $itom->name }}</option>
                    @endforeach
                </select>
                {{-- {!!Form::text('timezone', null, array( 'id' => 'name', 'placeholder'=>'Africa/Cairo','class'=>'form-control' )) !!} --}}
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <label class="fw-bolder mt-3 form-label">Start Date</label>
                <div class="mb-10 fv-row col-12">
                    <select name="start_date"
                        class="select2 form-select form-conntrol {{ $errors->has('date') ? ' is-invalid' : null }}"
                        data-placeholder="Pick Timezone">
                        @for ($i = 01; $i <= 28; $i++)
                            @php
                                $formattedNumber = sprintf('%02d', $i);
                            @endphp
                            <option value="{{ $formattedNumber }}"
                                {{ $setting->start_date == $formattedNumber ? 'selected' : '' }}>
                                {{ $formattedNumber }}</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <label class="fw-bolder mt-3 form-label">End Date</label>
                <div class="mb-10 fv-row col-12">
                    <select name="end_date"
                        class="select2 form-select form-conntrol {{ $errors->has('date') ? ' is-invalid' : null }}"
                        data-placeholder="Pick Timezone">
                        @for ($i = 1; $i <= 28; $i++)
                            @php
                                $formattedNumber = sprintf('%02d', $i);
                            @endphp
                            <option value="{{ $formattedNumber }}"
                                {{ $setting->end_date == $formattedNumber ? 'selected' : '' }}>
                                {{ $formattedNumber }}
                            </option>
                        @endfor
                        <option value="{{ 0 }}" {{ $setting->end_date == 0 ? 'selected' : '' }}>
                            last Day Of Month</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

</div>
