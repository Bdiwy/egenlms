<div class="row">
    <div class="col-12">
        <div class="">
            <h4 class="fw-bolder text-dark">System information</h4>
        </div>
    </div>

    <div class="col-12">
        <label class="fw-bolder mt-3">Company Logo</label>
        <div class="mb-10 fv-row col-12">
            <input type="file" name="logo" class="form-control {{$errors->has('logo') ? ' is-invalid' : null}}"> 
            
        </div>
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-3">Company name</label>
        <div class="mb-10 fv-row col-12">
            {!!Form::text('company_name', null, array( 'id' => 'name', 'placeholder'=>'Company name',
                'class'=>'form-control'. ($errors->has('company_name') ? ' is-invalid' : null)))!!}
            {{-- <input type="text"  name="company_name" class='form-control {{($errors->has('company_name') ? ' is-invalid' : null)}}' placeholder='Company name' value="{{$item->company_name}}"> --}}
        </div>
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-3">Full Addrees</label>
        <div class="mb-10 fv-row col-12">
            {!!Form::text('address', null, array( 'id' => 'name', 'placeholder'=>'33 Mansouria st, Giza, Egypt',
                'class'=>'form-control'. ($errors->has('addrees') ? ' is-invalid' : null)))!!}
        </div>
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-3">Phone</label>
        <div class="mb-10 fv-row col-12">
            {!!Form::text('phone', null, array( 'id' => 'name', 'placeholder'=>'Phone',
                'class'=>'form-control'. ($errors->has('phone') ? ' is-invalid' : null)))!!}
        </div>
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-3">Whats app number</label>
        <div class="mb-10 fv-row col-12">
            {!!Form::text('whatsapp', null, array( 'id' => 'name', 'placeholder'=>'Whats app number',
                'class'=>'form-control'. ($errors->has('whatsapp') ? ' is-invalid' : null)))!!}
        </div>
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-3">Email info</label>
        <div class="mb-10 fv-row col-12">
            {!!Form::text('email_info', null, array( 'id' => 'name', 'placeholder'=>'info@companyname.com',
                'class'=>'form-control'. ($errors->has('email_info') ? ' is-invalid' : null)))!!}
        </div>
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-3">Management Whatsapp Group</label>
        <div class="mb-10 fv-row col-12">
            {!!Form::text('group_id', null, array( 'id' => 'name', 'placeholder'=>'Management',
                'class'=>'form-control'. ($errors->has('group_id') ? ' is-invalid' : null)))!!}
        </div>
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-3">Blog link </label>
        <div class="mb-10 fv-row col-12">
            {!!Form::text('blog_link', null, array( 'id' => 'name', 'placeholder'=>'https://egensolve.com/blogs',
                'class'=>'form-control'. ($errors->has('blog_link') ? ' is-invalid' : null)))!!}
        </div>
    </div>
    <div class="col-12">
        <label class="fw-bolder mt-3">System Timezone (php timezone)</label>
        <div class="mb-10 fv-row col-12">
            <select id="select2_fromtimezone" class="select2 form-select form-conntrol"
            data-placeholder="Pick Timezone">
            <option value=""></option>
            @foreach ($timezones as $item)
            <option value="{{ $item->name }}">{{ $item->name }}</option>
            @endforeach
            </select>
             {{-- {!!Form::text('timezone', null, array( 'id' => 'name', 'placeholder'=>'Africa/Cairo',
                'class'=>'form-control'. ($errors->has('timezone') ? ' is-invalid' : null)))!!} --}}

        </div>
    </div>

</div>



