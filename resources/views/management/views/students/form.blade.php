@php
    use App\Models\State;
    use App\Models\Timezone;
@endphp
<div class="row">
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder">Main information</h4>
        </div>
    </div>

    {{--    <div class="col-md-6 ">--}}
    <div class="row">
        <label class="fw-bolder col-6">Parent name<b class="text-danger">*</b></label>
        <label class="fw-bolder col-6">Username to login<b class="text-danger">*</b></label>

        <div class="mb-10 fv-row col-3">
            {!! Form::text('first_name', null, [
                'id' => 'first_name',
                'placeholder' => 'First name',
                'class' => 'form-control' . ($errors->has('first_name') ? ' is-invalid' : null),
            ]) !!}
        </div>
        <div class="mb-10 fv-row col-3">
            {!! Form::text('last_name', null, [
                'id' => 'l_name',
                'placeholder' => 'Last name',
                'class' => 'form-control' . ($errors->has('last_name') ? ' is-invalid' : null),
            ]) !!}
        </div>
        <div class="mb-10 fv-row col-6">
            {!! Form::text('user_name', null, [
                'id' => 'user_name',
                'placeholder' => 'Username',
                'class' => 'form-control' . ($errors->has('user_name') ? ' is-invalid' : null),
            ]) !!}
        </div>
    </div>
    <div class="row">
        <label class="fw-bolder col-6">اسم الاب بالعربي<b class="text-danger">*</b></label>
        <label class="fw-bolder mt-3 col-6">Password<b class="text-danger">*</b></label>

        <div class="mb-10 fv-row col-3">
            {!!Form::text('first_name_ar', null, array( 'id' => 'first_name_ar', 'placeholder'=>'الاسم الاول',
            'class'=>'form-control'. ($errors->has('first_name') ? ' is-invalid' : null)))!!}
        </div>
        <div class="mb-10 fv-row col-3">
            {!!Form::text('l_name_ar', null, array(
                'id' => 'l_name_ar',
                'placeholder'=>'الاسم الاخير',
                'class'=>'form-control'. ($errors->has('last_name') ? ' is-invalid' : null)
                ))
            !!}
        </div>
        <div class="col-md-6">
            {!! Form::password('password', [
                'id' => 'password',
                'placeholder' => 'Password',
                'class' => 'form-control' . ($errors->has('password') ? ' is-invalid' : null),
                'value' => old('password'),
            ]) !!}
        </div>

    </div>
    <div class="row col-md-12">
        <label for="TagifyBasic1" class="fw-bolder mt-3 col-6">Email</label>
        <label class="fw-bolder mt-3 col-6">Parent age<small> [optional]</small></label>
        <div class="col-md-6">
            @php
                $mainEmail = isset($item->email) ? $item->email : '';
                $otherEmails = isset($item->emails) ? $item->emails : '';
                $emailValue = $mainEmail . ($otherEmails ? ', ' . $otherEmails : '');
            @endphp
            <input id="TagifyBasic1" class="form-control" name="email" placeholder="Press Enter To Add More  Email(s)"
                   value="{{ old('email', $emailValue) }}"/>
        </div>
        <div class="col-md-6">
            {!! Form::number('age', null, ['id' => 'age', 'placeholder' => 'Age', 'class' => 'form-control']) !!}
        </div>
    </div>
    <div class=" row col-md-12">
        <div class="col-md-3">
            <label class="fw-bolder mt-3">Parent gender</label><small> [optional]</small>
            <select name="gender" id="gender" class="form-select select2" data-mce-placeholder="Select gender"
                    data-control="select2" data-hide-search="true" data-placeholder="Choose gender">
                <option disabled selected>Choose gender</option>


                <option value="male" @if (old('gender', isset($item) ? $item->gender : '') == 'male') selected @endif>Male</option>
                <option value="female" @if (old('gender', isset($item) ? $item->gender : '') == 'female') selected @endif>Female</option>
            </select>
        </div>

        @if (!isset($item))
            <div class="col-md-3">
                <label class="fw-bolder mt-3">Parent Status<b class="text-danger">*</b></label>
                <select name="status" id="status"
                        class="form-select form-select-solid select2{{ $errors->has('status') ? ' is-invalid' : null }}"
                        data-control="select2" data-hide-search="true" data-placeholder="Choose status">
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
                    <option @if(isset($item) && $item->status == "Deactive")
                                selected
                            @endif
                            value="Deactive"> Deactive
                    </option>
                </select>
            </div>
        @else
            <div class="col-md-3">
                <label class="fw-bolder mt-3">Parent Status<b class="text-danger">*</b></label>
                <select name="status" id="status"
                        class="form-select form-select-solid {{ $errors->has('status') ? ' is-invalid' : null }}"
                        data-control="select2" data-hide-search="true" data-placeholder="Choose status">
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
                    <option @if(isset($item) && $item->status == "Deactive")
                                selected
                            @endif
                            value="Deactive"> Deactive
                    </option>
                </select>
            </div>
        @endif
        <div class="col-md-6">
            <label for="TagifyBasic" class="fw-bolde mt-3 col-6">Phone</label>
            <input id="TagifyBasic" class="form-control" name="phone" placeholder="Press Enter To Add More Phone(s)"
                   value="{{ old('phone', isset($item->phone) ? $item->phone : '') }}{{ old('alt_phone', isset($item->alt_phone) ? ', ' . $item->alt_phone : '') }}"/>
        </div>
    </div>

    <div class="col-md-6">
        <label class="fw-bolder mt-3">Whatsapp Group name<b class="text-danger"></b></label>
        {!! Form::text('group_name', null, [
            'id' => 'group_id',
            'placeholder' => 'Whatsapp Group name',
            'class' => 'form-control' . ($errors->has('group_name') ? ' is-invalid' : null),
        ]) !!}
    </div>


    <div class="col-12 my-2">
        <hr class="">
    </div>
    @if (!isset($item))

        <div class="col-12">
            <div class="">
                <h4 class="fw-bolder">Location information</h4>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-10 fv-row">
                <label class="fw-bolder" for="country_select">Parent Country<b class="text-danger">*</b></label>
                <select name="country" id="country_select"
                        class="form-select form-select-solid select2{{ $errors->has('country') ? ' is-invalid' : null }}"
                        required data-token="{{ csrf_token() }}" data-control="select2" data-hide-search="true"
                        data-placeholder="Choose country">
                    <option disabled selected>Choose country</option>
                    @foreach ($countries as $country)

                        <option @if (old('country') == $country->id) selected
                                @elseif($country->id == '235' && !old('country') && (!isset($item) || !$item->country))selected
                                @endif value="{{ $country->id }}">

                            {{ $country->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-10 fv-row">
                <label class="fw-bolder" for="city_select">Parent city<b class="text-danger">*</b></label>
                <select name="city" id="city_select" required
                        class="form-select form-select-solid select2 {{ $errors->has('city') ? ' is-invalid' : null }}"
                        data-control="select2" data-hide-search="true" data-placeholder="Choose city">
                    <option disabled selected>Choose country first</option>
                    @php
                        $cities = State::select('id', 'name')->where('country_id', old('country'))->get();
                        $citiesD = App\Models\State::select('id', 'name')->where('country_id', '235')->get();

                    @endphp
                    @if (old('country'))

                        @foreach($cities as $city)
                            <option @if($city->id == old('city')) selected @endif value="{{ $city->id }}">
                                {{ $city->name }}
                            </option>
                        @endforeach
                    @else
                        @foreach($citiesD as $city)
                            <option @if($city->id == '4447') selected @elseif(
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
                <select name="timezone" id="timezone_select" data-token="{{ csrf_token() }}" required
                        class="{{ $errors->has('timezone') ? ' is-invalid' : null }} form-select form-select-solid select2"
                        data-control="select2" data-hide-search="true" data-placeholder="Choose city">
                    <option disabled selected>Choose country first</option>
                    @php
                        $timezones = Timezone::select('id', 'name')->where('country_id', old('country'))->get();
                        $timezonesdefault = App\Models\Timezone::select('id', 'name')->where('country_id', '235')->get();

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
                    {!! Form::text('timezone_diff', null, [
                        'id' => 'timezone_diff',
                        'placeholder' => 'Time difference',
                        'readonly',
                        'class' => 'form-control' . ($errors->has('timezone_diff') ? ' is-invalid' : null),
                    ]) !!}
                @else
                    {!!Form::text('timezone_diff', -1, array('id' => 'timezone_diff', 'placeholder'=>'Time difference','readonly','class'=>'form-control'. ($errors->has('timezone_diff') ? ' is-invalid' : null)))!!}
                @endif
            </div>
        </div>

        <!-- Payment method -->
        <div class="col-12 my-2">
            <hr class="">
        </div>
    @endif

    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder">Payment information</h4>
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-10 fv-row">
            <label class="fw-bolder" for="country_select">Courses renew<b class="text-danger"></b></label>
            <select name="invoice_type" class="form-select form-select-solid" data-control="select2">
                <option @if (isset($item) && $item->invoice_type == '2') selected @endif value="2">Recurring
                </option>
                <option @if (isset($item) && $item->invoice_type == '1') selected @endif value="1">Non-Recurring
                </option>
            </select>
        </div>
    </div>
    {{-- invoice_payment_type --}}

    <div class="col-md-6">
        <div class="mb-10 fv-row">
            <label class="fw-bolder" for="country_select">Send Invoice<b class="text-danger"></b></label>
            <select name="invoice_payment_type" class="form-select form-select-solid" data-control="select2">
                <option @if (isset($item) && $item->invoice_payment_type == '1') selected @endif value="1">
                    Automatic
                </option>
                <option @if (isset($item) && $item->invoice_payment_type == '2') selected @endif value="2">Manual
                </option>
            </select>
        </div>
    </div>


    <div class="col-md-6">
        <div class="mb-10 mt-3 fv-row">
            <label class="fw-bolder" for="city_select">Payment Method<b class="text-danger"></b></label>
            <select name="payment_method" class="form-select form-select-solid" data-control="select2">
                @foreach ($payment_mode as $mode)
                    <option @if (isset($item) && $item->payment_method == $mode->id) selected
                            @endif value="{{ $mode->id }}">
                        {{ $mode->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Currency<b class="text-danger"></b></label>
            <select name="currency" id="currancy_select" class="form-select form-select-solid"
                    data-control="select2" data-hide-search="true" data-placeholder="Choose city">
                @foreach ($currency as $cur)
                    <option @if ((isset($item) && $item->currency == $cur->code) || $cur->code == 'USD') selected
                            @endif value='{{ $cur->code }}'>
                        {{ $cur->name }} - {{ $cur->symbol }} ({{ $cur->symbol_native }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-12 my-2">
        <hr class="">
    </div>

    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder">Courses information</h4>
        </div>
    </div>

    <div class="my-2">
        <span class="text-muted text-uppercase">Course Type</span>
        <div class="d-grid gap-1 mt-3 d-flex">
            <div class="form-check form-check-success me-3">
                <input name="course_type" class="form-check-input" type="radio" value="0" id="monthly"
                       @if (old('course_type') == 0 or isset($item) and $item->course_type == 0) checked @endif />
                <label class="form-check-label" for="monthly">Monthly Subscription</label>
            </div>
            <div class="form-check form-check-warning me-3">
                <input name="course_type" class="form-check-input" type="radio" value="1" id="hpc"
                       @if (old('course_type') == 1 or isset($item) and $item->course_type == 1) checked @endif />
                <label class="form-check-label" for="hpc">Hours per Course</label>
            </div>
            <div class="form-check form-check-secondary">
                <input name="course_type" class="form-check-input" type="radio" value="2" id="h_sub"
                       @if (old('course_type') == 2 or isset($item) and $item->course_type == 2) checked @endif />
                <label class="form-check-label" for="h_sub">Hours Subscription</label>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Hour rate<b class="text-danger">*</b></label>
            {!! Form::number('hour_rate', null, [
                'id' => 'hour_rate',
                'step' => 'any',
                'placeholder' => 'Hour Rate',
                'class' => 'form-control',
            ]) !!}
        </div>
    </div>
    <div class="col-md-3">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Total of hours<b class="text-danger">*</b> </label><small> (per
                month)</small>
            {!! Form::number('total_hour', null, [
                'id' => 'total_hour',
                'placeholder' => 'Total Hours',
                'step' => '.01',
                'class' => 'form-control',
            ]) !!}

        </div>
    </div>

    <div class="col-md-6">
        <label class="fw-bolder mt-3">Automatic Fees</label>
        <div class="input-group mb-0 fv-row">
            {!! Form::number('fees', isset($item->fees) ? $item->fees : 0, [
                'id' => 'fees',
                'step' => '0.01',
                'placeholder' => '0',
                'class' => 'form-control input-group-merge',
            ]) !!}
            <span class="input-group-text">%</span>
        </div>
    </div>

    <div id="monthly_form">
        <div class="col-md-6">
            <div class="mb-0 fv-row">
                <label class="fw-bolder mt-3">Invoice Day<b class="text-danger"></b></label>
                {!! Form::number('invoice_day', null, [
                    'id' => 'invoice_day',
                    'type' => 'date',
                    'placeholder' => 'Date Time',
                    'value' => old('invoice_day'),
                    'class' => 'basicFlatpickr form-control' . ($errors->has('invoice_day') ? ' is-invalid' : ''), // Fixed the class attribute
                ]) !!}
            </div>
        </div>
    </div>
    <div id="h_per_course_form" class="row">
    </div>
    <div id="h_sub_form" class="row" hidden>
    </div>


</div>
<script>
    document.getElementById('addEmailButton').addEventListener('click', function () {
        // Clone the last email input
        const lastEmailInput = document.querySelector('.tagify-email-list:last-child');
        const clonedEmailInput = lastEmailInput.cloneNode(true);

        // Clear the value of the cloned email input
        clonedEmailInput.value = '';

        // Append the cloned email input to the container
        const emailInputsContainer = document.getElementById('emailInputsContainer');
        emailInputsContainer.appendChild(clonedEmailInput);
    });
</script>
