<div class="box-body">
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder text-dark">Main information</h4>
        </div>
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-2">Name</label>
            <div class="mb-10 fv-row col-12">
                {!!Form::text('name', null, array( 'id' => 'name', 'placeholder'=>'Course name',
                'class'=>'form-control'. ($errors->has('name') ? ' is-invalid' : null)))!!}
            </div>
        </div>
</div>



