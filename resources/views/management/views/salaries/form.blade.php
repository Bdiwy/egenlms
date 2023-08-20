
<div class="row">
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder text-dark">Main information</h4>
        </div>
    </div>









    <div class="col-6">
        <label class="fw-bolder mt-3">Teacher Salary Status<b class="text-danger">*</b></label>
        <select name="status" id="status" class="form-select form-select-solid {{($errors->has('status') ? ' is-invalid' : null)}}" data-control="select2"
                data-hide-search="true" data-placeholder="Choose status">
            {{--            <option disabled selected>Select status</option>--}}

                <option @if(isset($item) && $item->status == 0)
                            selected
                        @endif
                        value="0"> Pendding
                </option>
            <option @if(isset($item) && $item->status == 1)
                            selected
                        @endif
                        value="1"> Mark as Paid
                </option>

            {{-- <option @if(isset($item) && $item->status == 2)
                            selected
                        @endif
                        value="2">  Mark as Paid
                </option> --}}

        </select>
    </div>





    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Fixed<b class="text-danger"></b></label>
            {!!Form::number('fixed', null, array('id' => 'fixed', 'step'=>'0.01','placeholder'=>'Fixed','class'=>'form-control'))!!}
        </div>
    </div>



    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Fine<b class="text-danger"></b></label>
            {!!Form::number('fine', null, array('id' => 'fine', 'step'=>'0.01','placeholder'=>'Fine','class'=>'form-control'))!!}
        </div>
    </div>



    {{-- fine_per_hour --}}

    <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Gift<b class="text-danger"></b></label>
            {!!Form::number('gift', null, array('id' => 'gift', 'step'=>'0.01','placeholder'=>'Gift','class'=>'form-control'))!!}
        </div>
    </div>


    {{-- <div class="col-md-6">
        <div class="mb-0 fv-row">
            <label class="fw-bolder mt-3">Cash Number <b class="text-danger"></b></label>
            {!!Form::number('cash_number', null, array('id' => 'cash_number', 'placeholder'=>'Cash Number','class'=>'form-control'))!!}
        </div>
    </div> --}}




</div>




