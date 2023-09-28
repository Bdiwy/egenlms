@php
//     headers.append('Access-Control-Allow-Origin', 'http://localhost:3000');
// headers.append('Access-Control-Allow-Credentials', 'true');

header('Access-Control-Allow-Origin:  http://server.qurantalent.com');
header('Access-Control-Allow-Headers:  Content-Type, X-Auth-Token, Authorization, Origin');
header('Access-Control-Allow-Methods:  GET,POST, PUT');
@endphp
@extends('management.layouts.app')
@permission('whatsapp-settings')
    @section('styles')
    @endsection


    @section('content')
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Whatsapp Settings</h5>
                </div>
                <div class="card-body">
                    <div id="QrContainer"></div>

                    <p class="card-text fw-bolder mt-4">
                        Status: <span class="badge bg-label-danger fw-bolder">Disconnected</span>
                    </p>
                    <a href="javascript:void(0)" class="btn btn-label-success clickConnect">Connect</a>
                    <a href="javascript:void(0)" class="btn btn-label-danger">Disconnect</a>
                </div>
            </div>
        </div>
    @endsection

    @section('scripts')
        <script>
            $('.clickConnect').on('click',function(){

                $.ajax({
                    url: "http://server.qurantalent.com/is-authenticated",
                    method: 'get',
                    dataType: 'json',
                    beforeSend: function() {
                        $('#QrContainer').html(`<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> <span>Loading ...</span>`);
                    },
                    success: function(data) {
                        console.log(data)
                    },
                    error: function(xhr, status, error) {
                    console.log('xhr:', xhr);
                    console.log('status:', status);
                    console.log('Error:', error);
                    // alert('error');
                }
            })
        })
        </script>
    @endsection
@endpermission
