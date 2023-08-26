@php
    use App\Models\Admin;
        $headers = [
                $resource['header'] => $resource['route'].'.index',
                $resource['action'] => '#',
            ];
@endphp
@extends('management.layouts.app')
@section('content')
<div class="col-12">
    @include('management.components.header')
    <div class="card mt-4">
        <div class="card-body">
            {{ Form::open(['route' => [$resource['route'] . '.store'], 'files' => true, 'class' => 'create']) }}

            <div class="box-body">
                @include('management.views.' . $resource['view'] . '.form')
            </div>
            <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>
            {!! Form::close() !!}
        </div>
    </div>
</div>
@endsection
