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
                    <option 
                    {{ isset($item->roles) && $item->roles[0]->name == $role->name ? 'selected' : '' }}
                    
                        value="{{ $role->id }}">{!! $role->display_name !!}</option>
                @endforeach
            </select>
        </div>

        <div class="col-12 mt-3">
            <label for="">Status</label>
            <select name="status" class="form-control">
                <option value="Active">Active</option>
                <option value="Deactivate">Deactivate</option>
            </select>
        </div>
        

    </div>
@endpermission
