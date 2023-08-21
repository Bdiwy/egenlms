
<div class="row">
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder text-dark">Main information</h4>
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
                <label class="fw-bolder mt-3">Main Phone<b class="text-danger">*</b></label>
                {!!Form::number('phone', null, array('id' => 'phone', 'placeholder'=>'Phone',
                'class'=>'form-control'. ($errors->has('phone') ? ' is-invalid' : null)))!!}
            </div>

        </div>
    </div>



    <div class="row">

    <div class="col-md-6">
        <label class="fw-bolder mt-3">Parent gender</label><small> [optional]</small>
        <select name="gender" id="gender" class="form-select" data-mce-placeholder="Select gender" data-control="select2"
            data-hide-search="true" data-placeholder="Choose gender">
            <option disabled selected>Choose gender</option>
            <option @if(isset($item) && $item->gender =='male') selected @endif value="male">Male</option>
            <option @if(isset($item) && $item->gender =='female') selected @endif value="female">Female</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="fw-bolder mt-3">Parent age</label><small> [optional]</small>
        {!!Form::number('age', null, array('id' => 'age', 'placeholder'=>'Age','class'=>'form-control'))!!}
    </div>

    </div>


    <div class="col-12 my-2">
        <hr class="">
    </div>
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



    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder">Additional information</h4>
        </div>
    </div>
    <div class="col-md-6">
        <label class="fw-bolder mt-3">Course Name<b class="text-danger">*</b></label>
        {!!Form::text('course_name', null, array('id' => 'course_name', 'placeholder'=>'Course Name',
        'class'=>'form-control'. ($errors->has('course_name') ? ' is-invalid' : null)))!!}
    </div>


    <div class="col-md-12">
        <label class="fw-bolder mt-3">Note<b class="text-danger">*</b></label>
        {!!Form::textarea('note', null, array('id' => 'note', 'placeholder'=>'Note',
        'class'=>'form-control'. ($errors->has('note') ? ' is-invalid' : null)))!!}
    </div>









</div>




