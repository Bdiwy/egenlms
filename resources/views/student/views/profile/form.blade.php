<hr class="my-0"/>
<div class="card-body">
    <div class="row">
        <div class="mb-3 col-md-6">
            <label for="first_name" class="form-label">First Name</label>
            {!!Form::text('first_name', null, array( 'id' => 'first_name', 'placeholder'=>'First Name', 'class'=>'form-control'. ($errors->has('first_name') ? ' is-invalid' : null), $resource['action'] != "edit" ? 'readonly' : null))!!}
        </div>
        <div class="mb-3 col-md-6">
            <label for="last_name" class="form-label">Last Name</label>
            {!!Form::text('last_name', null, array( 'id' => 'last_name', 'placeholder'=>'Last Name', 'class'=>'form-control'. ($errors->has('last_name') ? ' is-invalid' : null), $resource['action'] != "edit" ? 'readonly' : null))!!}
        </div>
        <div class="mb-3 col-md-6">
            <label for="email" class="form-label">E-mail</label>
            {!!Form::text('email', null, array( 'id' => 'email', 'placeholder'=>'joe@egensolve.com', 'class'=>'form-control'. ($errors->has('email') ? ' is-invalid' : null), $resource['action'] != "edit" ? 'readonly' : null))!!}
        </div>
        <div class="mb-3 col-md-6">
            <label class="form-label" for="phone">Password</label>
            {!!Form::text('password', $password, array( 'id' => 'password', 'placeholder'=>'&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;', 'class'=>'form-control'. ($errors->has('password') ? ' is-invalid' : null), $resource['action'] != "edit" ? 'readonly' : null))!!}
        </div>
    </div>
</div>
