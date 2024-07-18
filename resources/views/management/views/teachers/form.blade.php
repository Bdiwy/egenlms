@php
    use App\Models\Timezone;
    use App\Models\Teacher;
    use App\Models\State;

@endphp
<div class="row">
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder text-dark">Main information</h4>
        </div>
    </div>

    <div class="col-md-6 ">
        <div class="row">
            <label class="fw-bolder col-12">Teacher name english<b class="text-danger">*</b></label>
            <div class="mb-10 fv-row col-6">
                {!!Form::text('first_name', null, array( 'id' => 'first_name', 'placeholder'=>'First name',
                'class'=>'form-control'. ($errors->has('first_name') ? ' is-invalid' : null)))!!}
            </div>
            <div class="mb-10 fv-row col-6">
                {!!Form::text('last_name', null, array(
                    'id' => 'l_name',
                    'placeholder'=>'Last name',
                    'class'=>'form-control'. ($errors->has('last_name') ? ' is-invalid' : null)
                    ))
                !!}
            </div>
        </div>
        <div class="row mt-3">
            <label class="fw-bolder col-12">اسم المعلم بالعربي<b class="text-danger">*</b></label>
            <div class="mb-10 fv-row col-6">
                {!!Form::text('first_name_ar', null, array( 'id' => 'first_name_ar', 'placeholder'=>'الاسم الاول',
                'class'=>'form-control'. ($errors->has('first_name') ? ' is-invalid' : null)))!!}
            </div>
            <div class="mb-10 fv-row col-6">
                {!!Form::text('l_name_ar', null, array(
                    'id' => 'l_name_ar',
                    'placeholder'=>'الاسم الاخير',
                    'class'=>'form-control'. ($errors->has('last_name') ? ' is-invalid' : null)
                    ))
                !!}
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-6">
                <label class="fw-bolder">Email<b class="text-danger">*</b></label>
                {!!Form::email('email', null, array('id' => 'email', 'placeholder'=>'Email',
                'class'=>'form-control'. ($errors->has('email') ? ' is-invalid' : null)))!!}
            </div>
            <div class="col-md-6">
                <label class="fw-bolder">Password<b class="text-danger">*</b></label>
                {!!Form::password('password', array('id' => 'password','placeholder'=>'Password', 'class'=>'form-control'. ($errors->has('password') ? ' is-invalid' : null)))!!}
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <label class="fw-bolder ">Username to login<b class="text-danger">*</b></label>
        {!!Form::text('user_name', null, array('id' => 'user_name', 'placeholder'=>'Username',
        'class'=>'form-control'. ($errors->has('user_name') ? ' is-invalid' : null)))!!}
        <div class="row">
            <div class="col-md-6">
                <label class="fw-bolder mt-3">Main Phone<b class="text-danger">*</b></label>
                {!!Form::number('phone', null, array('id' => 'phone', 'placeholder'=>'Phone',
                'class'=>'form-control'. ($errors->has('phone') ? ' is-invalid' : null)))!!}
            </div>
            <div class="col-md-6">
                <label class="fw-bolder mt-3">Alt-Phone </label><small> [optional]</small>
                {!!Form::number('alt_phone', null, array('id' => 'altphone', 'placeholder'=>'Alternative Phone',
                'class'=>'form-control'))!!}
            </div>
            <div class="col-md-12">
                <label class="fw-bolder mt-2"> Select Category Members </label>

                <select id="select2_course_select" class="select2 form-select col-md-12"
                        data-placeholder="Filter Categories"
                        name="member_id[]" multiple="multiple">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                                @if (isset($item) && $category->members != null && in_array($item->id, json_decode($category->members, true)))
                                    selected
                            @endif
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <label class="fw-bolder mt-3">Teacher age</label><small> [optional]</small>
        {!!Form::number('age', null, array('id' => 'age', 'placeholder'=>'Age','class'=>'form-control'))!!}
    </div>

    <div class="col-md-6">
        <label class="fw-bolder mt-3">Teacher gender</label><small> [optional]</small>
        <select name="gender" id="gender" class="form-select" data-mce-placeholder="Select gender"
                data-control="select2"
                data-hide-search="true" data-placeholder="Choose gender">
            <option disabled selected>Choose gender</option>
            <option @if(isset($item) && $item->gender=='male') selected @endif value="male">Male</option>
            <option @if(isset($item) && $item->gender=='female') selected @endif value="female">Female</option>
        </select>
    </div>

    <div class="col-6">
        <label class="fw-bolder mt-3">Teacher Status<b class="text-danger">*</b></label>
        <select name="status" id="status"
                class="form-select form-select-solid {{($errors->has('status') ? ' is-invalid' : null)}}"
                data-control="select2"
                data-hide-search="true" data-placeholder="Choose status">
            {{--            <option disabled selected>Select status</option>--}}

            <option @if(isset($item) && $item->status == "Active")
                        selected
                    @endif
                    value="Active"> Active
            </option>
            <option @if(isset($item) && $item->status == "Incomplete")
                        selected
                    @endif
                    value="Incomplete"> Incomplete
            </option>
            <option @if(isset($item) && $item->status == "Unconfirmed")
                        selected
                    @endif
                    value="Unconfirmed"> Unconfirmed
            </option>
            <option @if(isset($item) && $item->status == "Deactive")
                        selected
                    @endif
                    value="Deactive"> Deactive
            </option>

        </select>
    </div>
    <div class="col-md-6">
        <label class="fw-bolder mt-3">Whatsapp Group<b class="text-danger"></b></label>
        {!!Form::text('group_name', null, array( 'id' => 'group_id', 'placeholder'=>'Whatsapp Group name',
                'class'=>'form-control'. ($errors->has('group_name') ? ' is-invalid' : null)))!!}
    </div>

    @if (!isset($item))
        <div class="col-12 my-2">
            <hr class="">
        </div>
        <div class="col-12">
            <div class="">
                <h4 class="fw-bolder text-dark">Location information</h4>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-10 fv-row">
                <label class="fw-bolder" for="country_select">Teacher Country<b class="text-danger">*</b></label>
                <select name="country" id="country_select"
                        class="form-select form-select-solid select2 {{($errors->has('country') ? ' is-invalid' : null)}}"
                        required data-token="{{csrf_token()}}" data-control="select2"
                        data-hide-search="true" data-placeholder="Choose country">
                    <option disabled selected>Choose country</option>
                    @foreach($countries as $country)
                        <option value="{{$country->id}}"
                                @if( old('country') == $country->id) selected
                                @elseif(isset($item) && $item->country == $country->id)selected
                                @elseif($country->id == '67' && !old('country') && (!isset($item) || !$item->country))selected
                            @endif
                        >{{$country->name}}</option>
                    @endforeach

                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="mb-10 fv-row">
                <label class="fw-bolder" for="city_select">Teacher city<b class="text-danger">*</b></label>
                <select name="city" id="city_select" required
                        class="form-select form-select-solid select2 {{ ($errors->has('city') ? ' is-invalid' : null)}}"
                        data-control="select2" data-hide-search="true" data-placeholder="Choose city">
                    <option disabled selected>Choose country first</option>
                    @php
                        $cities = App\Models\State::select('id', 'name')->where('country_id', old('country'))->get();
                         $citiesD = App\Models\State::select('id', 'name')->where('country_id', '67')->get();
                    @endphp

                    @if (old('country'))
                        @foreach($cities as $city)
                            <option @if($city->id == old('city')) selected @elseif(
                                 isset($item) && $item->city == $city->id)
                                selected
                                    @elseif($city->name == 'Giza' && !old('city') && (!isset($item) || !$item->city))
                                        selected
                                    @endif value="{{ $city->id }}">
                                {{ $city->name }}
                            </option>
                        @endforeach
                    @else
                        @foreach($citiesD as $city)
                            <option @if($city->id == '1160') selected @elseif(
                                 isset($item) && $item->city == $city->id)
                                selected
                                    @elseif($city->name == 'Giza' && !old('city') && (!isset($item) || !$item->city))
                                        selected
                                    @endif value="{{ $city->id }}">
                                {{ $city->name }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-0 fv-row">
                <label class="fw-bolder mt-3">Timezone<b class="text-danger">*</b></label><small> (From UTC)</small>
                <select name="timezone" id="timezone_select" data-token="{{csrf_token()}}" required
                        class="select2 {{($errors->has('timezone') ? ' is-invalid' : null)}} form-select form-select-solid"
                        data-control="select2" data-hide-search="true" data-placeholder="Choose city">
                    <option disabled selected>Choose country first</option>
                    @php
                        $timezones = App\Models\Timezone::select('id', 'name')->where('country_id', old('country'))->get();
                        $timezonesdefault = App\Models\Timezone::select('id', 'name')->where('country_id', '67')->get();
                    @endphp
                    @if(old('country'))
                        @foreach($timezones as $timezone)
                            <option @if($timezone->name == old('timezone')) selected
                                    @endif value="{{ $timezone->name }}">{{ $timezone->name }}</option>
                        @endforeach
                    @else

                        @foreach($timezonesdefault as $timezone)
                            <option
                                value="{{ $timezone->name }}" selected>{{ $timezone->name }}</option>
                        @endforeach
                    @endif

                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-0 fv-row">
                <label class="fw-bolder mt-3">Time difference</label><small> (From localtime)</small>
                @if(old('country'))
                    {!!Form::text('timezone_diff', null, array('id' => 'timezone_diff', 'placeholder'=>'Time difference','readonly','class'=>'form-control'. ($errors->has('timezone_diff') ? ' is-invalid' : null)))!!}
                @else
                    {!!Form::text('timezone_diff', 0, array('id' => 'timezone_diff', 'placeholder'=>'Time difference','readonly','class'=>'form-control'. ($errors->has('timezone_diff') ? ' is-invalid' : null)))!!}
                @endif
            </div>
        </div>
    @endif
    <!-- Payment method -->
    <div class="col-12 my-2">
        <hr class="">
    </div>
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder text-dark">Salary information</h4>
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Currency<b class="text-danger"></b></label>
            <select name="currency" id="currancy_select" class="form-select form-select-solid" data-control="select2"
                    data-hide-search="true" data-placeholder="Choose city">
                @foreach($currency as $cur)
                    <option @if ((isset($item) && $item->currency == $cur->code) ||$cur->code=='USD' ) selected
                            @endif value='{{$cur->code}}'>{{$cur->name }} - {{$cur->symbol}} ({{$cur->symbol_native}})
                    </option>\
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Hour rate<b class="text-danger"></b></label>
            {!!Form::number('hour_rate', null, array('id' => 'hour_rate', 'step'=>'0.01','placeholder'=>'Hour Rate','class'=>'form-control'))!!}
        </div>
    </div>


    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Fixed Salary<b class="text-danger"></b></label>
            {!!Form::number('fixed_salary', "0", array('id' => 'fixed_salary', 'step'=>'0.01','placeholder'=>'Fixed Salary','class'=>'form-control'))!!}
        </div>
    </div>


    {{-- fine_per_hour --}}

    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Fine Per Session<b class="text-danger"></b></label>
            {!!Form::number('fine_per_hour', "0", array('id' => 'fine_per_hour', 'step'=>'0.01','placeholder'=>'Fine Per Hour','class'=>'form-control'))!!}
        </div>
    </div>


    {{-- <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Cash Number <b class="text-danger"></b></label>
            {!!Form::number('cash_number', null, array('id' => 'cash_number', 'placeholder'=>'Cash Number','class'=>'form-control'))!!}
        </div>
    </div> --}}

    <!-- Zoom information -->
    <div class="col-12 my-2">
        <hr class="">
    </div>
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder text-dark">Zoom information</h4>
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Zoom email<b class="text-danger"></b></label>
            {!!Form::text('zoom_email', null, array('id' => 'zoom_email', 'placeholder'=>'zoom email','class'=>'form-control'))!!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Zoom password<b class="text-danger"></b></label>
            {!!Form::text('zoom_password', null, array('id' => 'zoom_password', 'placeholder'=>'Zoom Password','class'=>'form-control'))!!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Zoom meeting link<b class="text-danger"></b></label>
            {!!Form::text('zoom_meeting_link', null, array('id' => 'zoom_meeting_link', 'placeholder'=>'Zoom Meeting link','class'=>'form-control'))!!}
        </div>
    </div>
    <div class="col-12 my-2">
        <hr class="">
    </div>
    <div class="col-12 ">
        <div class="">
            <h4 class="fw-bolder text-dark">Additional information</h4>
        </div>
    </div>
    <?php
    $course_ids = json_decode($item->course_id, true) ?? [];
    $levels = json_decode($item->level, true) ?? [];
    $age_student = json_decode($item->age_student, true) ?? [];
    ?>
    <div class="col-md-6">
        <div class="mb-0 fv-row">
                    <label class="fw-bolder mt-3">CV<b class="text-danger"></b></label>
                    <input class="form-control" type="file" id="cv_select" name="cv_file">
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Achievements and certificates<b class="text-danger"></b></label>
            <input class="form-control" type="file" id="cv_select" name="cv_certificates">
        </div>
    </div>
    <div class="col-md-6">
        <label class="fw-bolder mt-2"> courses </label>

        <select id="select2_course_" class="select2 form-select col-md-12" data-placeholder="Filter Categories"
                name="course_id[]" multiple="multiple">
            @foreach ($courses as $course)
                <option value="{{ $course->id }}"
                        @if (isset($item) && !is_null($course->id) && in_array($course->id, $course_ids))
                            selected
                    @endif
                >
                    {{ $course->name }}
                </option>
            @endforeach
        </select>
    </div>


    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="d-block fw-bolder mt-2">
                Teaching level
            </label>

            <div class="form-check form-check-inline">
                <input name="level[]" class="form-check-input" type="checkbox" id="inlineCheckbox1" value="1"
                       @if (isset($item) && in_array(1, $levels)) checked @endif>
                <label class="form-check-label" for="inlineCheckbox1"> preliminary</label>
            </div>
            <div class="form-check form-check-inline">
                <input name="level[]" class="form-check-input" type="checkbox" id="inlineCheckbox2" value="2"
                       @if (isset($item) && in_array(2, $levels)) checked @endif>
                <label class="form-check-label" for="inlineCheckbox2"> middle</label>
            </div>
            <div class="form-check form-check-inline">
                <input name="level[]" class="form-check-input" type="checkbox" id="inlineCheckbox3" value="3"
                       @if (isset($item) && in_array(3, $levels)) checked @endif>
                <label class="form-check-label" for="inlineCheckbox3"> advanced</label>
            </div>
        </div>
    </div>


    {{-- fine_per_hour --}}

    <div class="col-md-6">
        <div class="mb-0 fv-row ">

            <label class="d-block fw-bolder mt-2">
                He studies the ages
            </label>

            <div class="form-check form-check-inline">
                <input name="age_student[]" class="form-check-input" type="checkbox" id="Checkbox1" value="1"
                       @if (isset($item) && in_array(1, $age_student)) checked @endif>
                <label class="form-check-label" for="Checkbox1"> children (1-8)</label>
            </div>
            <div class="form-check form-check-inline">
                <input name="age_student[]" class="form-check-input" type="checkbox" id="Checkbox2" value="2"
                       @if (isset($item) && in_array(2, $age_student)) checked @endif>
                <label class="form-check-label" for="Checkbox2"> teens (9-16)</label>
            </div>
            <div class="form-check form-check-inline">
                <input name="age_student[]" class="form-check-input" type="checkbox" id="Checkbox3" value="3"
                       @if (isset($item) && in_array(3, $age_student)) checked @endif>
                <label class="form-check-label" for="Checkbox3"> adults (greater than 17)</label>
            </div>
        </div>
    </div>

</div>




