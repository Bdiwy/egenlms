@extends('management.layouts.app')
@section('styles')
@endsection


@permission('whatsapp-settings')
@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Whatsapp Settings</h5>
            </div>
            <div class="card-body">
                <div id="QrContainer">
                </div>
                <div class="progress" id="progressbarBox" hidden>
                    <div
                        class="progress-bar"
                        role="progressbar"
                        id="progressbar"
                        style="width: 0"
                        aria-valuenow="0"
                        aria-valuemin="0"
                        aria-valuemax="100"></div>
                </div>
                <p class="card-text fw-bolder mt-4" id="alarm-status">
                <div id="trueStatus" style="display:none">
                    Status: <span class="badge bg-label-success fw-bolder">Connected</span>
                </div>
                <div id="falseStatus" style="display:none">
                    Status: <span class="badge bg-label-danger fw-bolder">Disconnected</span>
                </div>
                </p>
                <div id="whatsapp-controllers">
                    <a href="javascript:void(0)" id="falseController" style="display: none"
                       class="btn btn-label-success alertDone">Connect</a>
                    <a href="javascript:void(0)" id="trueController" style="display: none"
                       class="btn btn-label-danger disconnect">Disconnect</a>
                    {{-- <a href="javascript:void(0)" class="btn btn-label-primary sendMessage">sendMessage</a> --}}
                </div>


            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
    <script src="https://cdn.socket.io/4.7.4/socket.io.min.js"
            integrity="sha384-Gr6Lu2Ajx28mzwyVR8CFkULdCU7kMlZ9UthllibdOSo6qAiN+yXNHqtgdTvFXMT4"
            crossorigin="anonymous"></script>

    <script>
        const serverUrl = "{{env("WHATSAPP_SERVER_URL")}}";
        const socket = io(serverUrl);
        const progressBarBox = document.getElementById('progressbarBox');
        const progressBar = document.getElementById('progressbar');
        const qr = document.getElementById('QrContainer');
        socket.on("connection");
        socket.on('status', function (data) {
            if (data.status === 'ready') {
                $('#trueStatus').prepend(
                    `Number: <span class="badge bg-label-info fw-bolder">` +
                    data.user + `</span><br>`);
                $('#trueStatus').toggle();
                $('#trueController').toggle();
                $('#falseStatus').toggle();
                $('#falseController').toggle();
            } else if (data.status === 'loading') {
                if (progressBarBox.hidden) {
                    qr.hidden = true;
                    progressBarBox.hidden = false;
                }
                progressBar.style.width = data.percent + '%';
            } else if (data.status === 'authenticated') {
                progressBarBox.hidden = true;
            } else if (data.status === 'auth_failure') {
                console.log('auth_failure');
            } else if (data.status === 'disconnected') {
                console.log('disconnected');
            } else if (data.status === 'logged_out') {
                window.location.reload();
            }
        });
    </script>

    <script>
        $(function () {
            'use strict';

            $.ajax({
                url: serverUrl + "/is-authenticated",
                method: 'get',
                dataType: 'json',
                headers: {
                    "Content-Type": "application/json"
                },
                beforeSend: function () {
                    $('#QrContainer').html(`<button class="btn btn-primary" type="button" disabled="">
                        <span class="spinner-border me-1" role="status" aria-hidden="true"></span>
                        Loading...
                    </button>`);
                },
                success: function (obj) {
                    // console.log(xhr.status)

                    var data = obj.data;
                    // var status = obj.data;
                    if (data == false) {

                        console.log(obj)
                        $('#QrContainer').html('');
                        $('#' + data + 'Status').toggle();
                        $('#' + data + 'Controller').toggle();
                    } else {
                        data = true;
                        var auther = obj.data
                        // Original string
                        var originalString = auther;

                        // Letters to be removed
                        var lettersToRemove = "@c.us";

                        // Regular expression to match letters to be removed
                        var regex = new RegExp("[" + lettersToRemove + "]", "g");

                        // Remove specified letters from the string
                        var modifiedString = originalString.replace(regex, '');

                        $('#trueStatus').prepend(
                            `Number: <span class="badge bg-label-info fw-bolder">` +
                            modifiedString + `</span><br>`);
                        console.log(obj)
                        $('#QrContainer').html('');
                        $('#' + data + 'Status').toggle();
                        $('#' + data + 'Controller').toggle();
                    }


                    // if (data != true || data != false) {
                    //     $('#QrContainer').html(`<span class="alert alert-danger">Error try again, or contact with developer1</span>`);
                    // }

                },
                error: function (xhr, status, error) {
                    $('#QrContainer').html(
                        `<span class="alert alert-danger">Error try again, or contact with developer20    </span>`
                    );

                    // alert('error');
                }
            })

            $('.alertDone').on('click', function () {

                socket.on('qrCode', function (qrCode) {
                    // Update your UI to display the new QR code
                    $('#QrContainer').html('');

                    var qrcodeDiv = $('#QrContainer')[0];
                    var qrcode = new QRCode(qrcodeDiv, {
                        text: qrCode, // Replace with your QR code data (URL, text, etc.)
                        width: 300, // Set the width of the QR code
                        height: 300 // Set the height of the QR code
                    });
                    $('#QrContainer').css({
                        'padding': '20px',
                        'background': '#fff',
                        'display': 'inline-block'
                    });
                });

                $.ajax({
                    url: serverUrl + "/raw-qr-code",
                    method: 'GET',
                    headers: {
                        "Content-Type": "application/json"
                    },
                    beforeSend: function () {
                        $('#QrContainer').html(`<button class="btn btn-primary" type="button" disabled="">
                            <span class="spinner-border me-1" role="status" aria-hidden="true"></span>
                            Loading...
                        </button>`);
                    },
                    success: function (data) {
                        console.log(data)
                        $('#QrContainer').html('');

                        var qrcodeDiv = $('#QrContainer')[0];
                        var qrcode = new QRCode(qrcodeDiv, {
                            text: data, // Replace with your QR code data (URL, text, etc.)
                            width: 300, // Set the width of the QR code
                            height: 300 // Set the height of the QR code
                        });
                        $('#QrContainer').css({
                            'padding': '20px',
                            'background': '#fff',
                            'display': 'inline-block'
                        });
                    },
                    error: function (xhr, status, error) {
                        $('#QrContainer').html(
                            `<span class="alert alert-danger">Error try again, or contact with developer2    </span>`
                        );

                        // alert('error');
                    }
                })
            })


            $('.sendMessage').on('click', function () {


                $.ajax({
                    url: serverUrl + "/grop-send-message", // group name
                    // url: serverUrl + "/send-message", // group id
                    method: 'POST',
                    headers: {
                        "Content-Type": "application/json"
                    },
                    data: JSON.stringify({
                        /*
                        Create Group
                        //"group_name": "From_laravel_system", // create new group, Will return group id
                        */
                        /* send to group using ID
                        returned Message sent successfully!
                        "number": "120363163932318259@g.us",
                        "message": "send by group id"
                        */
                        /*
                        send group name
                        */
                        "groupName": "Api",
                        "message": "send this message to Api group"


                    }),
                    beforeSend: function () {
                        $('#QrContainer').html(`<button class="btn btn-primary" type="button" disabled="">
                                <span class="spinner-border me-1" role="status" aria-hidden="true"></span>
                                Loading...
                            </button>`);
                    },
                    success: function (data) {
                        console.log(data)


                    },
                    error: function (xhr, status, error) {
                        $('#QrContainer').html(
                            `<span class="alert alert-danger">Error try again, or contact with developer2    </span>`
                        );

                        // alert('error');
                    }
                })
            })

            $('.disconnect').on('click', function () {
                $.ajax({
                    url: serverUrl + "/logout",
                    method: 'GET',
                    headers: {
                        "Content-Type": "application/json"
                    },
                    beforeSend: function () {
                        $('#QrContainer').html(`<button class="btn btn-primary" type="button" disabled="">
                            <span class="spinner-border me-1" role="status" aria-hidden="true"></span>
                            Loading...
                        </button>`);
                    },
                    success: function (data) {
                        console.log(data)
                        // responce => logout done successfully
                        $('#QrContainer').html('')

                    },
                    error: function (xhr, status, error) {
                        $('#QrContainer').html(
                            `<span class="alert alert-danger">Error try again, or contact with developer2    </span>`
                        );

                        // alert('error');
                    }
                })
            })

        })
        // })
    </script>
@endsection
@endpermission
