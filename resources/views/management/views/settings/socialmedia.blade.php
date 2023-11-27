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
                        {{ Form::model($item, ['method' => 'PATCH', 'route' => [$resource['route'] . '.update', $item->id], 'files' => true]) }}

                        <div class="col-md-12">
                            <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Facebook</label>
                            {!! Form::text('facebook_link', null, [
                                'id' => 'name',
                                'placeholder' => 'https://facebook.com',
                                'class' => 'form-control' . ($errors->has('facebook_link') ? ' is-invalid' : null),
                            ]) !!}
                        </div>
                        <div class="col-md-12">
                            <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Instagram</label>
                            {!! Form::text('instagram_link', null, [
                                'id' => 'name',
                                'placeholder' => 'https://instagram.com',
                                'class' => 'form-control' . ($errors->has('instagram_link') ? ' is-invalid' : null),
                            ]) !!}
                        </div>
                        <div class="col-md-12">
                            <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label">Youtube</label>
                            {!! Form::text('youtube_link', null, [
                                'id' => 'name',
                                'placeholder' => 'https://youtube.com',
                                'class' => 'form-control' . ($errors->has('youtube_link') ? ' is-invalid' : null),
                            ]) !!}
                        </div>
                        <div class="col-md-12">
                            <label for="defaultFormControlInput" class="fw-bolder mt-3 form-label ">Twitter</label>
                            {!! Form::text('twitter_link', null, [
                                'id' => 'name',
                                'placeholder' => 'https://twitter.com',
                                'class' => 'form-control' . ($errors->has('twitter_link') ? ' is-invalid' : null),
                            ]) !!}
                        </div>
                        <div class="col-12">
                            <label class="fw-bolder mt-3">Blog link </label>
                            <div class="mb-10 fv-row col-12">
                                {!! Form::text('blog_link', null, [
                                    'id' => 'name',
                                    'placeholder' => 'https://egensolve.com/blogs',
                                    'class' => 'form-control' . ($errors->has('blog_link') ? ' is-invalid' : null),
                                ]) !!}
                            </div>
                        </div>

                    </div>
                    <div class="d-flex justify-content-start">
                        <button type="submit" class="btn btn-label-primary mt-4">Save Changes</button>
                    </div>
                    {!! Form::close() !!}

                </div>
            </div>
        </div>
    @endsection

    @section('scripts')
    @endsection
@endpermission
