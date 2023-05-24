<div class="row">
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder text-dark">Main information</h4>
        </div>
    </div>

    <div class="col-12">
        <label class="fw-bolder mt-2">Country<b class="text-danger">*</b></label>
            <select name="country_id" id="" class="form-select form-select-solid {{($errors->has('country_id') ? ' is-invalid' : null)}}" required data-token="{{csrf_token()}}" data-control="select2"
                data-hide-search="true" data-placeholder="Choose country">
                <option disabled selected>Choose country</option>
                @foreach($counys as $row)
                    <option @if(isset($item) && $item->country_id==$row->id) selected @endif value="{{ $row->id }}">{{ $row->name }}</option>
                @endforeach

            </select>
        </div>
        <div class="col-12">
            <label class="fw-bolder mt-2">Name<b class="text-danger">*</b></label>
            <div class="mb-10 fv-row col-12">
                {!!Form::text('name', null, array( 'id' => 'name', 'placeholder'=>'Egyptian Pound',
                'class'=>'form-control'. ($errors->has('name') ? ' is-invalid' : null)))!!}
            </div>
        </div>
        <div class="col-12">
            <label class="fw-bolder mt-2">Code<b class="text-danger">*</b></label>
            <div class="mb-10 fv-row col-12">
                {!!Form::text('code', null, array( 'id' => 'code', 'placeholder'=>'EGP',
                'class'=>'form-control'. ($errors->has('code') ? ' is-invalid' : null)))!!}
            </div>
        </div>
        <div class="col-12">
            <label class="fw-bolder mt-2">Symbol<b class="text-danger">*</b></label>
            <div class="mb-10 fv-row col-12">
                {!!Form::text('symbol', null, array( 'id' => 'symbol', 'placeholder'=>'EGP',
                'class'=>'form-control'. ($errors->has('symbol') ? ' is-invalid' : null)))!!}
            </div>
        </div>
        <div class="col-12">
            <label class="fw-bolder mt-2">Symbol native<b class="text-danger">*</b></label>
            <div class="mb-10 fv-row col-12">
                {!!Form::text('symbol_native', null, array( 'id' => 'code', 'placeholder'=>'ج.م.',
                'class'=>'form-control'. ($errors->has('symbol_native') ? ' is-invalid' : null)))!!}
            </div>
        </div>



    </div>
</div>



