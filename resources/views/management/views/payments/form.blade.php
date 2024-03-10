<div class="row">
    <div class="col-12 mb-3">
        <div class="pb-10 pb-lg-15">
            <h4 class="fw-bolder text-dark">Main information</h4>
        </div>

    </div>
    <div class="row col-12">
        <div class="mb-10 fv-row col-6">
            <label class="fw-bolder mt-2">Name</label>
            {!! Form::text('name', null, [
                'id' => 'name',
                'placeholder' => 'Name',
                'class' => 'form-control',
            ]) !!}
        </div>
        <div class="mb-10 fv-row col-6">
            <label class="fw-bolder mt-2">Payment Method</label>
            {!! Form::select('payment_method', [
                    1 => "Paypal",
                    2 => "Stripe",
                ],null, [
                'id' => 'payment_method',
                'class' => 'form-control',
            ]) !!}
        </div>

        <div class="col-12">
            <label class="fw-bolder mt-2">Key 1 <small class="text-danger">*</small></label>
            {!! Form::text('key1',null, ['id' => 'code', 'placeholder' => 'Client ID (Paypal) Or Publishable Key (Strip)', 'class' => 'form-control']) !!}
            <label class="fw-bolder mt-2">Key 2</label>
            {!! Form::text('key2', null,['id' => 'code', 'placeholder' => 'Secret Key', 'class' => 'form-control']) !!}

        </div>

    </div>
</div>
