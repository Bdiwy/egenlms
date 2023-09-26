@permission('add-members')
<div class="row">
    <div class="col-12">
        <label for="">Full name</label>
        {!! Form::text('name', null, [
            '',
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
            'placeholder' => 'Username',
            'class' => 'form-control' . ($errors->has('username') ? ' is-invalid' : null),
        ]) !!}
    </div>
    <div class="col-12 mt-3">
        <label for="">Phone</label>
        {!! Form::text('phone', null, [
            '',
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
        <label for="">Salary</label>
        {!! Form::text('salary', null, [
            '',
            'id' => 'name',
            'placeholder' => 'salary',
            'class' => 'form-control' . ($errors->has('salary') ? ' is-invalid' : null),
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
        <label for="" class="mt-3">Set Permissions for staff member</label>
        <div class="row mt-2">
            @foreach ($roles as $keyRole => $role)
            <div class="col-12 mb-3">
                <div class="input-group ">
                    <div class="input-group-text">
                        <input type="checkbox" id="selelelellld{{$keyRole}}" data-role_key="{{$keyRole}}" class="select_all_btn form-check-input">
                        <label for="selelelellld{{$keyRole}}" class="form-check-label mt-1 ms-1">Select all Permissions of <b>{{$role->name}}</b></label>
                    </div>
                </div>
            </div>
            <div class="row">
            @foreach ($role->permissions as $key => $permision)
                <div class="col-md-3">
                    <div class="form-group form-check">
                        <input type="checkbox"
                            @php
                            if (isset($item)&&$item->isAbleTo($permision->name)) {echo 'checked';} else {echo "";} @endphp
                            value="{{ $permision->name }}" data-permission_role_key="{{$keyRole}}" class="form-check-input" name="permisions[]"
                            id="exampleCheck{{$keyRole}}{{ $key }}">
                        <label class="form-check-label"
                            for="exampleCheck{{$keyRole}}{{ $key }}">{!! $permision->display_name !!}</label>
                    </div>
                </div>
            @endforeach
</div>
            @endforeach



            
        </div>
    </div>

</div>
@endpermission