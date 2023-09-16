{{-- @permission('system-settings') --}}

@extends('management.layouts.app')
@section('styles')

@endsection


@section('content')

<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5>Whatsapp Settings</h5>
        </div>
        <div class="card-body">
            <img class="card-img-top mb-3" src="{{ asset('storage/uploads/1693146617_Open Quran Clipart Hd PNG, Opened Blue Quran, Blue, Navy, Quran PNG Image For Free Download.jpg') }}" alt="Whatsapp QR Code" style="width:400px" height="350"/>

            <p class="card-text fw-bolder">
               Status: <span class="badge bg-label-danger fw-bolder">Disconnected</span>
            </p>
            <a href="javascript:void(0)" class="btn btn-outline-success">Connect</a>
            <a href="javascript:void(0)" class="btn btn-outline-danger">Disconnect</a>
        </div>
    </div>
</div>

@endsection

@section('scripts')
@endsection
{{-- @endpermission --}}