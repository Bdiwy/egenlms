@permission('add-banks')
<div class="box-body">
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder text-dark">Main information</h4>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 ">
            <label class="fw-bolder col-12">Bank name<b class="text-danger">*</b></label>
            <div class="mb-10 fv-row col-12">
                {!!Form::text('name', null, array( 'id' => 'name', 'placeholder'=>'Bank name',
                'class'=>'form-control'. ($errors->has('name') ? ' is-invalid' : null)))!!}
            </div>
        </div>
    </div>
</div>
@endpermission