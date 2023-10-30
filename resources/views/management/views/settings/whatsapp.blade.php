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
                    <div id="QrContainer">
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

        <script>
            $(function() {
                'use strict';

                // var serverUrl = "http://165.22.88.158";
                var serverUrl = "http://localhost:3000";
                
                // const socket = new WebSocket('ws://localhost:4000');

                // socket.onmessage = (event) => {
                //     // Handle incoming notifications
                //     // $('#notification').text(event.data);
                //     alert('com');
                //     console.log(event)
                // };

                // var serverUrl = "https://server.qurantalent.com";
                // var serverUrl = "http://165.22.88.158";

                // $('.clickConnect').on('click', function() {


                $.ajax({
                    url: serverUrl + "/is-authenticated",
                    method: 'get',
                    dataType: 'json',
                    headers: {
                        "Content-Type": "application/json"
                    },
                    beforeSend: function() {
                        $('#QrContainer').html(`<button class="btn btn-primary" type="button" disabled="">
                        <span class="spinner-border me-1" role="status" aria-hidden="true"></span>
                        Loading...
                    </button>`);
                    },
                    success: function(obj) {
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
                    error: function(xhr, status, error) {
                        $('#QrContainer').html(
                            `<span class="alert alert-danger">Error try again, or contact with developer20    </span>`
                        );

                        // alert('error');
                    }
                })

                $('.alertDone').on('click', function() {


                    $.ajax({
                        url: serverUrl + "/raw-qr-code",
                        method: 'GET',
                        headers: {
                            "Content-Type": "application/json"
                        },
                        beforeSend: function() {
                            $('#QrContainer').html(`<button class="btn btn-primary" type="button" disabled="">
                            <span class="spinner-border me-1" role="status" aria-hidden="true"></span>
                            Loading...
                        </button>`);
                        },
                        success: function(data) {
                            console.log(data)
                            $('#QrContainer').html('');

                            var qrcodeDiv = $('#QrContainer')[0];
                            var qrcode = new QRCode(qrcodeDiv, {
                                text: data, // Replace with your QR code data (URL, text, etc.)
                                width: 512, // Set the width of the QR code
                                height: 512 // Set the height of the QR code
                            });
                            $('#QrContainer').css({
                                'padding': '20px',
                                'background': '#fff',
                                'display': 'inline-block'
                            });
                            // $('#QrContainer').html('');
                            // $('#'+data+'Status').toggle();
                            // $('#'+data+'Controller').toggle();
                            // if (data != true || data != false) {
                            //     $('#QrContainer').html(`<span class="alert alert-danger">Error try again, or contact with developer1</span>`);
                            // }

                        },
                        error: function(xhr, status, error) {
                            $('#QrContainer').html(
                                `<span class="alert alert-danger">Error try again, or contact with developer2    </span>`
                            );

                            // alert('error');
                        }
                    })
                })


                $('.sendMessage').on('click', function() {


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
                        beforeSend: function() {
                            $('#QrContainer').html(`<button class="btn btn-primary" type="button" disabled="">
                                <span class="spinner-border me-1" role="status" aria-hidden="true"></span>
                                Loading...
                            </button>`);
                        },
                        success: function(data) {
                            console.log(data)


                        },
                        error: function(xhr, status, error) {
                            $('#QrContainer').html(
                                `<span class="alert alert-danger">Error try again, or contact with developer2    </span>`
                            );

                            // alert('error');
                        }
                    })
                })

                $('.disconnect').on('click', function() {
                    $.ajax({
                        url: serverUrl + "/logout",
                        method: 'GET',
                        headers: {
                            "Content-Type": "application/json"
                        },
                        beforeSend: function() {
                            $('#QrContainer').html(`<button class="btn btn-primary" type="button" disabled="">
                            <span class="spinner-border me-1" role="status" aria-hidden="true"></span>
                            Loading...
                        </button>`);
                        },
                        success: function(data) {
                            console.log(data)
                            // responce => logout done successfully
                            $('#QrContainer').html(data)

                        },
                        error: function(xhr, status, error) {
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
