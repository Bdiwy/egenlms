<div class="row">
    <div class="col-12">
        <label for="">Full name</label>
        {!! Form::text('name', null, [
            '',
            'id' => 'name',
            'placeholder' => 'Full name',
            'class' => 'form-control ' . ($errors->has('name') ? ' is-invalid' : null),
        ]) !!}
    </div>
    <div class="col-12 mt-3">
        <label for="">Email</label>
        {!! Form::email('email', null, [
            '',
            'id' => 'email',
            'placeholder' => 'Email',
            'class' => 'form-control ' . ($errors->has('email') ? ' is-invalid' : null),
        ]) !!}
    </div>

    <div class="col-12 mt-3">
        <label for="">Username</label>
        {!! Form::text('username', null, [
            '',
            'id' => 'name',
            'placeholder' => 'Username',
            'class' => 'form-control' . ($errors->has('username') ? ' is-invalid' : null),
        ]) !!}
    </div>
    <div class="col-12 mt-3">
        <label for="">Phone</label>
        {!! Form::text('phone', null, [
            '',
            'id' => 'name',
            'placeholder' => 'Phone',
            'class' => 'form-control' . ($errors->has('phone') ? ' is-invalid' : null),
        ]) !!}
    </div>

    <div class="col-12 mt-3">
        <label for="">Password</label>
        {!! Form::password('password', [
            isset($item->password) ? '' : '',
            'id' => 'password',
            'placeholder' => 'Password',
            'class' => 'form-control ' . ($errors->has('password') ? ' is-invalid' : null),
        ]) !!}
    </div>

    <div class="col-12 mt-3">
        <label for="">Select role</label>
        <select name="role" id="" class="form-control">
            @foreach ($roles as $key => $role)
                <option {{ isset($item->roles) && $item->roles[0]->name == $role->name ? 'selected' : '' }}
                    value="{{ $role->id }}">{!! $role->display_name !!}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label for="" class="mt-3">Set Permisions for staff member</label>
        <div class="row mt-2">
            <div class="col-12 mb-3">
                <div class="input-group ">
                    <div class="input-group-text">
                        <input type="checkbox" id="selelelellld" class="select_all_btn form-check-input">
                        <label for="selelelellld" class="form-check-label mt-1 ms-1">Select all</label>
                    </div>
                </div>
            </div>


            @foreach ($permisions as $key => $permision)
                <div class="col-md-3">
                    <div class="form-group form-check">
                        <input type="checkbox"
                            @php
                            if (isset($item)&&$item->isAbleTo($permision->name)) {echo 'checked';} else {echo "";} @endphp
                            value="{{ $permision->name }}" class="permision_input form-check-input" name="permisions[]"
                            id="exampleCheck{{ $key }}">
                        <label class="form-check-label"
                            for="exampleCheck{{ $key }}">{!! $permision->display_name !!}</label>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>
