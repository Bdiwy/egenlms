<div class="row">
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder text-dark">Main information</h4>
        </div>
    </div>

    <div class="col-12">
        <label class="fw-bolder mt-2">Country</label>
            <select name="country_id" id="" class="form-select form-select-solid {{($errors->has('country_id') ? ' is-invalid' : null)}}" required>
                <option disabled selected>Choose Country</option>
                @foreach($counys as $row)
                    <option @if(isset($item) && $item->country_id==$row->id) selected @endif value="{{ $row->id }}">{{ $row->name }}</option>
                @endforeach

            </select>
        </div>
    <div class="col-12">
        <label class="fw-bolder mt-2">Name (PHP timezone)</label>
            <div class="mb-10 fv-row col-12">
                {!!Form::text('name', null, array( 'id' => 'name', 'placeholder'=>'ex: Africa/Cairo',
                'class'=>'form-control'. ($errors->has('name') ? ' is-invalid' : null)))!!}
            </div>
        </div>

</div>



