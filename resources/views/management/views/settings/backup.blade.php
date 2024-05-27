@permission('backup-settings')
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
                    {{ Form::model($item, ['method' => 'PATCH', 'route' => [$resource['route'] . '.update', $item->id], 'files' => true]) }}

                    <div class="col-md-4">
                        <label for="defaultFormControlInput" class="form-label">To Email</label>
                        {!! Form::text('backup_email', null, [
                            'id' => 'name',
                            'placeholder' => 'Email to send backup',
                            'class' => 'form-control' . ($errors->has('backup_email') ? ' is-invalid' : null),
                        ]) !!}
                    </div>
                    <div class="d-flex justify-content-start">
                        <button type="submit" class="btn btn-label-primary mt-4">Save Changes</button>
                        <a href="{{ route('management.backup.run') }}" class="btn btn-label-warning mt-4" style="margin-left: 6px;">Send Backup Now</a>
                    </div>
                    {!! Form::close() !!}

                </div>
            </div>
        </div>
    @endsection

    @section('scripts')
    @endsection
@endpermission
