@php
    use App\Models\Support;
    $headers = [
        $resource['header'] => $resource['route'] . '.index',
        $resource['action'] => '#',
    ];
@endphp
@extends('management.layouts.app')
@permission('edit-member-permission')
    @section('content')
        <div class="col-12">
            @include('management.components.header')
            <div class="card mt-4">
                <div class="card-body">
                    {{ Form::model($item, ['method' => 'PATCH', 'route' => ['management.ownerupdate', $item->id], 'files' => false]) }}
                    <div class="box-body">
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


                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    @endsection
@endpermission
