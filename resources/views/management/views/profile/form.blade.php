<hr class="my-0"/>
<div class="card-body">
    <div class="row">
        <div class="mb-3 col-md-6">
            <label for="firstName" class="form-label">Name</label>
            {!!Form::text('name', null, array( 'id' => 'name', 'placeholder'=>'Name', 'class'=>'form-control'. ($errors->has('name') ? ' is-invalid' : null), $resource['action'] != "edit" ? 'readonly' : null))!!}
        </div>
        <div class="mb-3 col-md-6">
            <label for="email" class="form-label">E-mail</label>
            {!!Form::text('email', null, array( 'id' => 'email', 'placeholder'=>'joe@egensolve.com', 'class'=>'form-control'. ($errors->has('email') ? ' is-invalid' : null), $resource['action'] != "edit" ? 'readonly' : null))!!}
        </div>
        <div class="mb-3 col-md-6">
            <label class="form-label" for="username">Username</label>
            {!!Form::text('username', null, array( 'id' => 'username', 'placeholder'=>'Hassan Ali', 'class'=>'form-control'. ($errors->has('username') ? ' is-invalid' : null), $resource['action'] != "edit" ? 'readonly' : null))!!}
        </div>
        <div class="mb-3 col-md-6">
            <label class="form-label" for="phone">Password</label>
            {!!Form::text('password', $password, array( 'id' => 'password', 'placeholder'=>'&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;', 'class'=>'form-control'. ($errors->has('password') ? ' is-invalid' : null), $resource['action'] != "edit" ? 'readonly' : null))!!}
        </div>
    </div>
</div>
