@php
    use App\Models\Support;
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
                                @foreach ($roles as $main_permission)
                                    <div class="col-md-12 border-top py-2">
                                        <div class="form-group form-check">
                                            <input type="checkbox"
                                                   @php if (isset($item) && $item->isAbleTo($main_permission->name)) { echo 'checked'; } @endphp
                                                   value="{{ $main_permission->name }}"
                                                   class="form-check-input main-permission"
                                                   id="{{$main_permission->name}}"
                                                   name="permisions[]">
                                            <label class="form-check-label" for="{{$main_permission->name}}">{!! $main_permission->display_name !!}</label>
                                        </div>
                                    </div>
                                    @foreach($main_permission->options as $permission)
                                        <div class="col-md-3">
                                            <div class="form-group form-check">
                                                <input type="checkbox"
                                                       @php if (isset($item) && $item->isAbleTo($permission->name)) { echo 'checked'; } @endphp
                                                       value="{{ $permission->name }}"
                                                       class="form-check-input permission-{{$main_permission->name}}"
                                                       name="permisions[]"
                                                       id="{{$permission->name}}">
                                                <label class="form-check-label" for="{{$permission->name}}">{!! $permission->display_name !!}</label>
                                            </div>
                                        </div>
                                    @endforeach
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
        $(document).ready(function () {
            // Check/uncheck all related permissions when main permission is checked/unchecked
            $('.main-permission').change(function () {
                var isChecked = $(this).is(':checked');
                const name = '.permission-' + $(this).attr('id');
                $(name).prop('checked', isChecked);
            });
        });
    </script>
@endsection
@endpermission
