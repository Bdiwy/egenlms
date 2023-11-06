@extends('management.layouts.app')
@section('styles')

@endsection
@permission('media-settings')
@section('content')

<div class="col-md-6">
    <div class="card">
        <div class="card-header">
            <h5>Social Media Settings</h5>
        </div>
        <div class="card-body">
            <div class="row">

                <div class="col-md-12">
                    <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Facebook</label>
                    <input type="text" class="form-control" id="defaultFormControlInput"
                        placeholder="https://facebook.com">
                </div>
                <div class="col-md-12">
                    <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Instagram</label>
                    <input type="text" class="form-control" id="defaultFormControlInput"
                        placeholder="https://instagram.com">
                </div>
                <div class="col-md-12">
                    <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label">Youtube</label>
                    <input type="text" class="form-control" id="defaultFormControlInput"
                        placeholder="https://youtube.com">
                </div>
                <div class="col-md-12">
                    <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Twitter</label>
                    <input type="text" class="form-control" id="defaultFormControlInput"
                        placeholder="https://twitter.com">
                </div>
                <div class="col-12">
                    <label class="fw-bolder mt-3">Blog link </label>
                    <div class="mb-10 fv-row col-12">
                        {!!Form::text('blog_link', null, array( 'id' => 'name', 'placeholder'=>'https://egensolve.com/blogs',
                            'class'=>'form-control'. ($errors->has('blog_link') ? ' is-invalid' : null)))!!}
                    </div>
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
@endpermission