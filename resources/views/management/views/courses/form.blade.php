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

    {{-- <div class="col-12" >
        <label class="fw-bolder mt-2">Total Hours</label>
            <div class="mb-10 fv-row col-6">
                {!!Form::number('total_hours', null, array( 'id' => 'total_hours', 'placeholder'=>'Course Total Hours',
                'class'=>'form-control'. ($errors->has('total_hours') ? ' is-invalid' : null)))!!}
            </div>

        <label class="fw-bolder mt-2">Price</label>
            <div class="mb-10 fv-row col-6">
                {!!Form::number('price', null, array( 'id' => 'price', 'placeholder'=>'Course price',
                'class'=>'form-control'. ($errors->has('price') ? ' is-invalid' : null)))!!}
            </div>

    </div> --}}

    {{-- <div class="col-6">
        
    </div> --}}

</div>



