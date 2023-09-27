@php
    use App\Models\Admin;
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
                {{ Form::model($item, ['method' => 'PATCH', 'route' => [$resource['route'] . '.update', $item->id], 'files' => false]) }}
                <div class="box-body">
                    @include('management.views.' . $resource['view'] . '.form')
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
        $('.select_all_btn').on('click',function(){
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