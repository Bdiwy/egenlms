<div class="row">
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder text-dark">Main information</h4>
        </div>
    </div>



    <div class="col-12">
        <label class="fw-bolder mt-2">Name</label>
        <div class="mb-10 fv-row">
            {!!Form::text('name', null, array( 'id' => 'name', 'placeholder'=>'Arabic',
            'class'=>'form-control'. ($errors->has('name') ? ' is-invalid' : null)))!!}
        </div>
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-2">Name Native</label>
        <div class="mb-10 fv-row ">
            {!!Form::text('name_native', null, array( 'id' => 'name_native', 'placeholder'=>'العربية',
            'class'=>'form-control'. ($errors->has('name_native') ? ' is-invalid' : null)))!!}
        </div>
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-2">Code</label>
        <div class="mb-10 fv-row ">
            {!!Form::text('code', null, array( 'id' => 'code', 'placeholder'=>'ar',
            'class'=>'form-control'. ($errors->has('code') ? ' is-invalid' : null)))!!}
        </div>
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-2">Dir</label>
        <div class="mb-10 fv-row ">
            {!!Form::text('dir', null, array( 'id' => 'dir', 'placeholder'=>'rtl',
            'class'=>'form-control'. ($errors->has('dir') ? ' is-invalid' : null)))!!}
        </div>
    </div>

</div>




