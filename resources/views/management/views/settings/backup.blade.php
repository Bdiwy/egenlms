{{-- @permission('system-settings') --}}

@extends('management.layouts.app')
@section('styles')

@endsection


@section('content')

<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5>Backup Settings</h5>
        </div>
        <div class="card-body">
            <div class="col-md-4">
                <label for="defaultFormControlInput" class="form-label">To Email</label>
                <input type="text" class="form-control" id="defaultFormControlInput"
                    aria-describedby="defaultFormControlHelp">
            </div>
            <div class="d-flex justify-content-end">
                <a href="javascript:void(0)" class="btn btn-outline-primary mt-4">Save Changes</a>
            </div>
        </div>
    </div>

    @endsection

    @section('scripts')
    @endsection
    {{-- @endpermission --}}