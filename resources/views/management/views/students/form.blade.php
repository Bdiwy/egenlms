<div class="row">
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder">Main information</h4>
        </div>
    </div>

    <div class="col-md-6 ">
        <div class="row">
            <label class="fw-bolder col-12">Parent name<b class="text-danger">*</b></label>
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

        <div class="row">
            <div class="col-md-6">
                <label class="fw-bolder mt-3">Email<b class="text-danger">*</b></label>
                {!!Form::email('email', null, array('id' => 'email', 'placeholder'=>'Email',
                'class'=>'form-control'. ($errors->has('email') ? ' is-invalid' : null)))!!}
            </div>
            <div class="col-md-6">
                <label class="fw-bolder mt-3">Password<b class="text-danger">*</b></label>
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
        </div>
    </div>

    <div class="col-md-6">
        <label class="fw-bolder mt-3">Parent age</label><small> [optional]</small>
        {!!Form::number('age', null, array('id' => 'age', 'placeholder'=>'Age','class'=>'form-control'))!!}
    </div>

    <div class="col-md-6">
        <label class="fw-bolder mt-3">Parent gender</label><small> [optional]</small>
        <select name="gender" id="gender" class="form-select" data-mce-placeholder="Select gender" data-control="select2"
            data-hide-search="true" data-placeholder="Choose gender">
            <option disabled selected>Choose gender</option>
            <option @if(isset($item) && $item->gender =='male') selected @endif value="male">Male</option>
            <option @if(isset($item) && $item->gender =='female') selected @endif value="female">Female</option>
        </select>
    </div>

    @if (!isset($item))
        
    <div class="col-md-6">
        <label class="fw-bolder mt-3">Parent Status<b class="text-danger">*</b></label>
        <select name="status" id="status" class="form-select form-select-solid {{($errors->has('status') ? ' is-invalid' : null)}}" data-control="select2"
            data-hide-search="true" data-placeholder="Choose status">
{{--            <option disabled selected>Select status</option>--}}
            @foreach($status as $stat)
            <option
                @if(isset($item) && $stat->name == $item->status)
                selected
                @endif
                value="{{$stat->name}}"> {{$stat->name}}
            </option>
            @endforeach
        </select>
    </div>
    @endif

    <div class="col-md-6">
        <label class="fw-bolder mt-3">Whatsapp Group name<b class="text-danger">*</b></label>
        {!!Form::text('group_id', null, array( 'id' => 'group_id', 'placeholder'=>'Whatsapp Group name',
                'class'=>'form-control'. ($errors->has('group_id') ? ' is-invalid' : null)))!!}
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
            <select name="country" id="country_select" class="form-select form-select-solid {{($errors->has('country') ? ' is-invalid' : null)}}" required data-token="{{csrf_token()}}" data-control="select2"
                data-hide-search="true" data-placeholder="Choose country">
                <option disabled selected>Choose country</option>
                @foreach($countries as $country)
                    <option @if(isset($item) && $item->country == $country->id) selected @endif value="{{$country->id}}">{{$country->name}}</option>
                @endforeach

            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-10 fv-row">
            <label class="fw-bolder" for="city_select">Parent city<b class="text-danger">*</b></label>
            <select name="city" id="city_select" required class="form-select form-select-solid {{ ($errors->has('city') ? ' is-invalid' : null)}}" data-control="select2" data-hide-search="true" data-placeholder="Choose city">
                <option disabled selected>Choose country first</option>
                @if(isset($item))
                    <option selected value="{{$item->city}}">
                        @if($item->city)
                        {{App\Models\City::where('id',$item->city)->first()->name}}
                        @endif

                    </option>
                @endif
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Timezone<b class="text-danger">*</b></label><small> (From UTC)</small>
            <select name="timezone" id="timezone_select" data-token="{{csrf_token()}}" required class="{{($errors->has('timezone') ? ' is-invalid' : null)}} form-select form-select-solid" data-control="select2" data-hide-search="true" data-placeholder="Choose city">
                <option disabled selected>Choose country first</option>
                @if(isset($item))
                    <option selected value="{{$item->timezone}}">{{$item->timezone}}</option>
                @endif
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Time difference</label><small> (From localtime)</small>
            {!!Form::text('timezone_diff', null, array('id' => 'timezone_diff', 'placeholder'=>'Time difference','readonly','class'=>'form-control'. ($errors->has('timezone_diff') ? ' is-invalid' : null)))!!}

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
            <label class="fw-bolder" for="country_select">Invoice Type<b class="text-danger"></b></label>
            <select name="invoice_type"  class="form-select form-select-solid" data-control="select2">
                <option @if(isset($item) && $item->invoice_type=='2') selected @endif value="2">Recurring</option>
                <option @if(isset($item) && $item->invoice_type=='1') selected @endif value="1">Non-Recurring</option>
            </select>
        </div>
    </div>
    {{-- invoice_payment_type --}}

    <div class="col-md-6">
        <div class="mb-10 fv-row">
            <label class="fw-bolder" for="country_select">Invoice Payment Type<b class="text-danger"></b></label>
            <select name="invoice_payment_type"  class="form-select form-select-solid" data-control="select2">
                <option @if(isset($item) && $item->invoice_payment_type=='1') selected @endif value="1">For Every Student</option>
                <option @if(isset($item) && $item->invoice_payment_type=='2') selected @endif value="2">Manual</option>
            </select>
        </div>
    </div>


    <div class="col-md-6">
        <div class="mb-10 mt-3 fv-row">
            <label class="fw-bolder" for="city_select">Payment Method<b class="text-danger"></b></label>
            <select name="payment_method"  class="form-select form-select-solid" data-control="select2">
                @foreach($payment_mode as $mode)
                    <option @if(isset($item) && $item->payment_method==$mode->code) selected @endif value="{{$mode->code}}">{{$mode->name}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Currency<b class="text-danger"></b></label>
            <select name="currency" id="currancy_select" class="form-select form-select-solid" data-control="select2" data-hide-search="true" data-placeholder="Choose city">
                @foreach($currency as $cur)
                <option @if(isset($item) && $item->currency==$cur->code) selected @endif value='{{$cur->code}}'>{{$cur->name }} - {{$cur->symbol}} ({{$cur->symbol_native}})</option>\
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Hour rate<b class="text-danger"></b></label>
            {!!Form::number('hour_rate', null, array('id' => 'hour_rate',"step" => "0.01", 'placeholder'=>'Hour Rate','class'=>'form-control'))!!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Total of hours<b class="text-danger"></b> </label><small> (per month)</small>
            {!!Form::number('total_hour', null, array('id' => 'total_hour', 'placeholder'=>'Total Hours','class'=>'form-control'))!!}

        </div>
    </div>
</div>



