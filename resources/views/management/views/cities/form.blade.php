<div class="row">
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder text-dark">Main information</h4>
        </div>
    </div>

    <div class="col-12">
        <label class="fw-bolder mt-2">Name<b class="text-danger">*</b></label>
        <div class="mb-10 fv-row col-12">
            {!!Form::text('name', null, array( 'id' => 'name', 'placeholder'=>'Name',
            'class'=>'form-control'. ($errors->has('name') ? ' is-invalid' : null)))!!}
        </div>
    </div>

    <div class="col-12">
        <label class="fw-bolder mt-2">Country<b class="text-danger">*</b></label>
            <select name="country_id" id="country_select" class="form-select form-select-solid {{($errors->has('country_id') ? ' is-invalid' : null)}}" required data-token="{{csrf_token()}}" data-control="select2"
                data-hide-search="true" data-placeholder="Choose country">
                <option disabled selected>Choose Country</option>
                @foreach($country as $row)
                    <option @if(isset($item) && $item->country_id==$row->id) selected @endif value="{{ $row->id }}">{{ $row->name }}</option>
                @endforeach

            </select>
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-2">State<b class="text-danger">*</b></label>
            <select name="state_id" id="state_id" class="form-select form-select-solid {{($errors->has('state_id') ? ' is-invalid' : null)}}" required data-token="{{csrf_token()}}" data-control="select2"
                data-hide-search="true" data-placeholder="Choose state">
                <option disabled selected>Choose State</option>
                @foreach($states as $state)
                    <option @if(isset($item) && $item->state_id==$state->id) selected @endif value="{{ $state->id }}">{{ $state->name }}</option>
                @endforeach

            </select>

    </div>

</div>



