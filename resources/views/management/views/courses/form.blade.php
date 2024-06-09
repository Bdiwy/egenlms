    <div class="col-12">
            <h4 class="fw-bolder text-dark">Main information</h4>
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-2">Name</label>
        <div class="mb-10 fv-row col-12">
            {!!Form::text('name', null, array( 'id' => 'name', 'placeholder'=>'Course name',
            'class'=>'form-control'. ($errors->has('name') ? ' is-invalid' : null)))!!}
        </div>
        <label class="fw-bolder mt-2">اسم الكورس </label>
        <div class="mb-10 fv-row col-12">
            {!!Form::text('name_ar', null, array( 'id' => 'name_ar', 'placeholder'=>'اسم الكورس',
            'class'=>'form-control'. ($errors->has('name') ? ' is-invalid' : null)))!!}
        </div>
    </div>
