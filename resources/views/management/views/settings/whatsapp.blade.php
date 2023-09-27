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

                    <p class="card-text fw-bolder">
                        Status: <span class="badge bg-label-danger fw-bolder">Disconnected</span>
                    </p>
                    <a href="javascript:void(0)" class="btn btn-outline-success clickConnect">Connect</a>
                    <a href="javascript:void(0)" class="btn btn-outline-danger">Disconnect</a>
                </div>
            </div>
        </div>
    @endsection

    @section('scripts')
        <script>
            $('.clickConnect').on('click',function(){

                $.ajax({
                    url: "http://104.248.128.90/is-authenticated",
                    method: 'get',
                    dataType: 'json',
                    beforeSend: function() {
                        $('#QrContainer').html('<div class="loader"></div>');
                    },
                    success: function(data) {
                        console.log(data)
                    },
                    error: function(xhr, status, error) {
                    // console.error('Error:', error);
                    alert('error');
                }
            })
        })
        </script>
    @endsection
@endpermission
