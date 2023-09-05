<div class="row">
    <div class="col-12 mb-3">
        <div class="pb-10 pb-lg-15">
            <h4 class="fw-bolder text-dark">Main information</h4>
        </div>

    </div>
    <div class="col-12">
        <label class="fw-bolder mt-2">Code</label>
        {!! Form::text('code', null, [ 'id' => 'code', 'placeholder' => 'Code', 'class' => 'form-control']) !!}
    </div>

    <div class="col-12">
        <label class="fw-bolder mt-2 col-12">Name</label>
        <div class="mb-10 fv-row col-12">
            {!! Form::text('name', null, [

                'id' => 'name',
                'placeholder' => 'Name',
                'class' => 'form-control',
            ]) !!}
        </div>


    </div>
    </div>
