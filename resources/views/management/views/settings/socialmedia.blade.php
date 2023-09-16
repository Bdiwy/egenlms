{{-- @permission('system-settings') --}}

@extends('management.layouts.app')
@section('styles')

@endsection


@section('content')

<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5>Social Media Settings</h5>
        </div>
        <div class="card-body">
            <div class="row">

                <div class="col-md-4">
                    <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Facebook</label>
                    <input type="text" class="form-control" id="defaultFormControlInput"
                        placeholder="https://facebook.com">
                </div>
                <div class="col-md-4">
                    <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Instagram</label>
                    <input type="text" class="form-control" id="defaultFormControlInput"
                        placeholder="https://instagram.com">
                </div>
                <div class="col-md-4">
                    <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label">Youtube</label>
                    <input type="text" class="form-control" id="defaultFormControlInput"
                        placeholder="https://youtube.com">
                </div>
                <div class="col-md-4">
                    <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Twitter</label>
                    <input type="text" class="form-control" id="defaultFormControlInput"
                        placeholder="https://twitter.com">
                </div>

            </div>
            <div class="d-flex justify-content-end">
                <a href="javascript:void(0)" class="btn btn-outline-primary mt-4">Save Changes</a>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
@endsection
{{-- @endpermission --}}