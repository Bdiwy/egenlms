<div class="row">
    <div class="col-12">
        <label for="">Full name</label>
        {!! Form::text('name', null, [
            '',
            'id' => 'name',
            'placeholder' => 'Full name',
            'class' => 'form-control '. ($errors->has('name') ? ' is-invalid' : null)
        ]) !!}
    </div>
    <div class="col-12 mt-3">
        <label for="">Email</label>
        {!! Form::email('email', null, [
            '',
            'id' => 'email',
            'placeholder' => 'Email',
            'class' => 'form-control '. ($errors->has('email') ? ' is-invalid' : null)
        ]) !!}
    </div>

    <div class="col-12 mt-3">
        <label for="">Username</label>
        {!! Form::text('username', null, [
            '',
            'id' => 'name',
            'placeholder' => 'Username',
            'class' => 'form-control'. ($errors->has('username') ? ' is-invalid' : null)
        ]) !!}
    </div>
    <div class="col-12 mt-3">
        <label for="">Phone</label>
        {!! Form::text('phone', null, [
            '',
            'id' => 'name',
            'placeholder' => 'Phone',
            'class' => 'form-control'. ($errors->has('phone') ? ' is-invalid' : null)
        ]) !!}
    </div>

    <div class="col-12 mt-3">
        <label for="">Password</label>
        {!! Form::password('password', [
            isset($item->password) ? '' : '',
            'id' => 'password',
            'placeholder' => 'Password',
            'class' => 'form-control '. ($errors->has('password') ? ' is-invalid' : null)
        ]) !!}
    </div>

    <div class="col-12 mt-3">
        @foreach ($roles as $key => $item)
            <div class="col-md-3">
                <div class="form-group form-check">
                    <input type="checkbox" value="{{ $item->name }}" class="form-check-input {{ $errors->has("role") ? "is-invalid" : null }}" name="role[]"
                        id="exampleCheck{{ $key }}">
                    <label class="form-check-label"
                        for="exampleCheck{{ $key }}">{!! $item->display_name !!}</label>
                </div>
            </div>
        @endforeach
    </div>

</div>
