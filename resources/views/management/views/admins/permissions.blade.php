@php
    use App\Models\Admin;
    $headers = [
        $resource['header'] => $resource['route'] . '.index',
        $resource['action'] => '#',
    ];
@endphp
@extends('management.layouts.app')
@permission('show-member-permission')
    @section('content')
        <div class="col-12">
            @include('management.components.header')
            <div class="card mt-4">
                <div class="card-body">
                    {{ Form::open(['route' => [$resource['route'] . '.permession.store'], 'files' => false, 'class' => 'create']) }}
                    <input type="hidden" value="{{$item->id}}" name="userID">
                    <div class="box-body">
                        <div class="col-12">
                            <label for="" class="mt-3">Set Permissions for staff member</label>
                            <div class="row mt-2">
                                @foreach ($roles as $keyRole => $role)
                                    <div class="col-12 mb-3">
                                        <div class="input-group ">
                                            <div class="input-group-text">
                                                <input 
                                                    @php if (isset($item)&&$item->hasRole($role->name)) {echo 'checked';} else {echo "";} @endphp
                                                
                                                type="checkbox" id="selelelellld{{ $keyRole }}" data-role_key="{{ $keyRole }}" class="select_all_btn form-check-input">
                                                <label for="selelelellld{{ $keyRole }}" class="form-check-label mt-1 ms-1">Select all Permissions of <b>{{ $role->name }}</b></label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        @if ($item->permissions->isEmpty())

                                        @foreach ($role->permissions as $key => $permision)
                                            <div class="col-md-3">
                                                <div class="form-group form-check">
                                                    <input type="checkbox"
                                                        @php if (isset($item)&&$item->isAbleTo($permision->name)) {echo 'checked';} else {echo "";} @endphp
                                                        value="{{ $permision->name }}"
                                                        data-permission_role_key="{{ $keyRole }}" class="form-check-input"
                                                        name="permisions[]"
                                                        id="exampleCheck{{ $keyRole }}{{ $key }}">
                                                    <label class="form-check-label"
                                                        for="exampleCheck{{ $keyRole }}{{ $key }}">{!! $permision->display_name !!}</label>
                                                </div>
                                            </div>
                                        @endforeach
                                        @else
                                        @foreach ($role->permissions as $key => $permision)

                                            <div class="col-md-3">
                                                <div class="form-group form-check">
                                                    <input type="checkbox"
                                                        @php if ($item->permissions->contains('id',$permision->id)) {echo 'checked';} else {echo "";} @endphp
                                                        value="{{ $permision->name }}"
                                                        data-permission_role_key="{{ $keyRole }}" class="form-check-input"
                                                        name="permisions[]"
                                                        id="exampleCheck{{ $keyRole }}{{ $key }}">
                                                    <label class="form-check-label"
                                                        for="exampleCheck{{ $keyRole }}{{ $key }}">{!! $permision->display_name !!}</label>
                                                </div>
                                            </div>
                                        @endforeach

                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    @endsection
    @section('scripts')
        <script>
            // $(function() {
            // 'use strict';
            $('.select_all_btn').on('click', function() {
                // Get the current state of the checkboxes
                var keyrole = $(this).data('role_key');
                var isChecked = $('[data-permission_role_key="' + keyrole + '"]').prop('checked');

                // Toggle the checked state for all checkboxes
                $('[data-permission_role_key="' + keyrole + '"]').prop('checked', !isChecked);
            });

            // });
        </script>
    @endsection
@endpermission
