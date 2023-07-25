<div class="row">
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder text-dark">System information</h4>
        </div>
    </div>

    <div class="col-12">
        <label class="fw-bolder mt-2">Company Logo</label>
        <div class="mb-10 fv-row col-12">
            
            {!!Form::file('logo', null, array( 'id' => 'name',
            'class'=>'form-control'. ($errors->has('logo') ? ' is-invalid' : null)))!!}
        </div>
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-2">Company name</label>
        <div class="mb-10 fv-row col-12">
            <input type="text"  name="company_name" class='form-control {{($errors->has('company_name') ? ' is-invalid' : null)}}' placeholder='Company name' value="{{$item->company_name}}">
        </div>
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-2">System Timezone (php timezone)</label>
        <div class="mb-10 fv-row col-12">
            <input type="text"  name="timezone" class='form-control {{($errors->has('timezone') ? ' is-invalid' : null)}}' placeholder='Africa/Cairo' value="{{$item->timezone}}">

        </div>
    </div>

</div>



