@extends('teacher.layouts.app')

@section('styles')
@endsection

@section('title', 'Report')
@section('content')

<div class="card">
    <div class="card-header">
        <h6>Class Report For: </h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div>
                    <label for="defaultFormControlInput" class="form-label">Class Summary:</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="2"></textarea>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div>
                    <label for="defaultFormControlInput" class="form-label">Homework Details:</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="2"></textarea>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <label for="defaultFormControlInput" class="form-label">Upload File:</label>
                <div class="input-group">
                    <input type="file" class="form-control" id="inputGroupFile01">
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <label for="defaultFormControlInput" class="form-label">Notes:</label>
                <textarea class="form-control" id="exampleFormControlTextarea1" rows="2"></textarea>
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-primary" method='POST'>Submit</button>
            </div>
        </div>
    </div>
</div>


@endsection

@section('scripts')
@endsection