
<div class="row">
    <div class="col-12 mb-3">
        <div class="pb-10 pb-lg-15">
            <h4 class="fw-bolder text-dark">Country information</h4>
        </div>

    </div>
    <div class="col-12">
        <label class="fw-bolder mt-2">Iso2</label>
        {!!Form::text('iso2', null, array('required', 'id' => 'iso2', 'placeholder'=>'Iso2', 'class'=>'form-control'))!!}
    </div>

    <div class="col-12">
        <label class="fw-bolder mt-2">Name</label>
        {!!Form::text('name', null, array('required', 'id' => 'name', 'placeholder'=>'Name', 'class'=>'form-control'))!!}
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-2">Phone code</label>
        {!!Form::text('phone_code', null, array('required', 'id' => 'phone_code', 'placeholder'=>'PhoneCode', 'class'=>'form-control'))!!}
    </div>


    <div class="col-12">
        <label class="fw-bolder mt-2">Iso3</label>
        {!!Form::text('iso3', null, array('required', 'id' => 'iso3', 'placeholder'=>'Iso3', 'class'=>'form-control'))!!}
    </div>

    <div class="col-12">
        <label class="fw-bolder mt-2">Region</label>
        {!!Form::text('region', null, array('required', 'id' => 'region', 'placeholder'=>'Region', 'class'=>'form-control'))!!}
    </div>

    <div class="col-12">
        <label class="fw-bolder mt-2 col-12">Subregion</label>
        <div class="mb-10 fv-row col-12">
            {!!Form::text('subregion', null, array('required', 'id' => 'subregion', 'placeholder'=>'Subregion', 'class'=>'form-control'))!!}
        </div>
    </div>
</div>

