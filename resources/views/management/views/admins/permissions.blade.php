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
                            <label for="" class="h5 mt-3">Set Permissions for staff member</label>
                            <div class="row mt-2">
                                <div class="row">
                                @foreach ($roles as $keyRole => $permision)
                                    @if (strpos($permision,"span"))
                                        @php
                                            $display = "col-md-12 border-top py-2";    
                                        @endphp
                                    @else
                                        @php
                                            $display = "col-md-3";    
                                        @endphp
                                    @endif
                                        @if ($item->permissions->isEmpty())

                                            <div class="{{$display}}">
                                                <div class="form-group form-check">
                                                    <input type="checkbox"
                                                        @php if (isset($item)&&$item->isAbleTo($permision->name)) {echo 'checked';} else {echo "";} @endphp
                                                        value="{{ $permision->name }}"
                                                        data-permission_role_key="{{ $keyRole }}" class="form-check-input"
                                                        name="permisions[]"
                                                        id="exampleCheck{{ $keyRole }}">
                                                    <label class="form-check-label"
                                                        for="exampleCheck{{ $keyRole }}">{!! $permision->display_name !!}</label>
                                                </div>
                                            </div>
                                        @else

                                            <div class="{{$display}}">
                                                <div class="form-group form-check" >
                                                    <input type="checkbox"
                                                        @php if ($item->permissions->contains('id',$permision->id)) {echo 'checked';} else {echo "";} @endphp
                                                        value="{{ $permision->name }}"
                                                        data-permission_role_key="{{ $keyRole }}" class="form-check-input"
                                                        name="permisions[]"
                                                        id="exampleCheck{{ $keyRole }}">
                                                    <label class="form-check-label"
                                                        for="exampleCheck{{ $keyRole }}">{!! $permision->display_name !!}</label>
                                                </div>
                                            </div>

                                        @endif
                                        @endforeach
                                    </div>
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
