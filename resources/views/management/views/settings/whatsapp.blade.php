@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <style>
        .btn {
            white-space: nowrap;
        }
    </style>
@endsection


@permission('whatsapp-settings')
@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-content-center justify-content-between">
                <div class="d-flex align-content-center">
                    <h4>Whatsapp Settings</h4>
                    <div class="ms-4">
                        <div id="trueStatus" style="display:none">
                            <span class="badge bg-label-success fw-bolder">Connected</span>
                        </div>
                        <div id="intermediateStatus" style="display:none">
                            <span class="badge bg-label-success fw-bolder">Connecting</span>
                        </div>
                        <div id="falseStatus" style="display:none">
                            <span class="badge bg-label-danger fw-bolder">Disconnected</span>
                        </div>
                    </div>
                    <div id="user" class="ms-4 fs-6"></div>
                </div>
                <div id="whatsapp-controllers">
                    <a href="javascript:void(0)" id="restartController"
                       class="btn btn-label-secondary">Restart</a>
                    <a href="javascript:void(0)" id="falseController" style="display: none"
                       class="btn btn-label-success alertDone">Connect</a>
                    <a href="javascript:void(0)" id="trueController" style="display: none"
                       class="btn btn-label-danger disconnect">Disconnect</a>
                    {{-- <a href="javascript:void(0)" class="btn btn-label-primary sendMessage">sendMessage</a> --}}
                </div>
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
                </p>
            </div>
            <div id="test_stage"
                 class="d-flex justify-content-center mb-3 align-items-start align-items-sm-center d-none"
                 style="max-height: fit-content;">
                <div id="group_test" class="me-5 d-flex">
                    <button id="groupTestBtn" class="btn btn-primary me-3">Test Group Activity</button>
                    <input name="number" id="groupTest" class="form-control" value="{{system_details()->group_name}}"
                           readonly/>
                </div>
                <div id="private_test" class="ms-5 d-flex col-md-5">
                    <button id="privateTestNumberBtn" class="btn btn-primary me-3">Test Private Activity</button>
                    <input name="number" id="privateTestNumber" type="number" class="form-control"/>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 mt-4 d-flex">

        <!-- English Card -->
        <div class="card me-2" style="width: 50%;">
            <p class="text-warning mt-4 ps-3" style="font-size: 18px" >In case WhatsApp stops or there is an issue with messages, please click on the word restart and wait for a few seconds:</p>

            <div class="card-header d-flex align-content-center justify-content-between">
                <div class="d-flex align-content-center">
                    <h4>WhatsApp Instructions</h4>
                    <div class="ms-4">
                        <div id="falseStatus" style="display:none">
                            <span class="badge bg-label-danger fw-bolder">Disconnected</span>
                        </div>
                    </div>
                    <div id="user" class="ms-4 fs-6"></div>
                </div>
            </div>
            <div class="card-body">
                <p>The steps are as follows:</p>
                <ol>
                    <li>Create the group on WhatsApp first.</li>
                    <li>The phone number must be written in the international format, giving an example for three international numbers 1500xxxx,44xxxxx, 2011254652.</li>
                    <li>Add or edit the family group name on WhatsApp.</li>
                    <li>It must be completely identical.</li>
                </ol>
            </div>
        </div>
        <!-- Arabic Card -->
        <div class="card ms-2" style="width: 50%; " dir="rtl">
            <p class="text-warning mt-4 pe-3 fw-bolder " style="font-size: 18px">في حالة توقف الواتس اب او تواجد مشكلة في الرسائل برجاء الضغط علي كلمة restart والانتظار لبعض الثواني :</p>
            <div class="card-header d-flex align-content-center justify-content-between">
                <div class="d-flex align-content-center">
                    <h4>تعليمات واتساب</h4>
                    <div class="ms-4">
                        <div id="falseStatus" style="display:none">
                            <span class="badge bg-label-danger fw-bolder">غير متصل</span>
                        </div>
                    </div>
                    <div id="user" class="ms-4 fs-6"></div>
                </div>
            </div>
            <div class="card-body">
                <p>الخطوات كالاتي:</p>
                <ol>
                    <li>إنشاء الجروب على الواتس أولا.</li>
                    <li>يجب أن يكون رقم الهاتف مكتوب بالطريقة الدولية، مثل,1500xxxx,44xxxxx, 2011254652.</li>
                    <li>إضافة اسم جروب الأسرة على الواتس أو تعديله.</li>
                    <li>يجب أن يكون متطابقا كليا.</li>
                </ol>
            </div>
        </div>

    </div>
@endsection

@section('scripts')
    <script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>
    <script src="https://cdn.socket.io/4.7.4/socket.io.min.js"
            integrity="sha384-Gr6Lu2Ajx28mzwyVR8CFkULdCU7kMlZ9UthllibdOSo6qAiN+yXNHqtgdTvFXMT4"
            crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/libphonenumber-js@1.10.56/bundle/libphonenumber-js.min.js"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>

    <script>
        const serverUrl = "{{env("WHATSAPP_SERVER_URL")}}";
        const socket = io(serverUrl);
        const progressBarBox = document.getElementById('progressbarBox');
        const progressBar = document.getElementById('progressbar');
        const qr = document.getElementById('QrContainer');
        socket.on("connection");
        socket.on('status', function (data) {
            if (data.status === 'ready') {
                $('#user').prepend(
                    `<span class="badge bg-label-info fw-bolder">` +
                    data.user + `</span><br>`);
                $('#intermediateStatus').hide();
                $('#trueStatus').show();
                $('#trueController').show();
                $('#test_stage').removeClass('d-none');
            } else if (data.status === 'loading') {
                if (progressBarBox.hidden) {
                    qr.hidden = true;
                    progressBarBox.hidden = false;
                }
                progressBar.style.width = data.percent + '%';
            } else if (data.status === 'authenticated') {
                progressBarBox.hidden = true;
                $('#trueController').hide();
                $('#falseController').hide();
                $('#trueStatus').hide();
                $('#falseStatus').hide();
                $('#intermediateStatus').show();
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

            const input = document.getElementById("privateTestNumber");
            const iti = window.intlTelInput(input, {
                separateDialCode: true,
                utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
            });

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
                    var data = obj.data;
                    if (!data) {
                        $('#QrContainer').html('');
                        $('#' + data + 'Status').toggle();
                        $('#' + data + 'Controller').toggle();
                    } else {
                        data = true;
                        var auther = obj.data
                        var originalString = auther;
                        var lettersToRemove = "@c.us";
                        var regex = new RegExp("[" + lettersToRemove + "]", "g");
                        var modifiedString = originalString.replace(regex, '');

                        $('#user').prepend(
                            `<span class="badge bg-label-info fw-bolder">` +
                            modifiedString + `</span><br>`);

                        $('#QrContainer').html('');
                        $('#' + data + 'Status').show();
                        $('#' + data + 'Controller').show();
                        $('#test_stage').removeClass('d-none');
                    }

                },
                error: function (xhr, status, error) {
                    $('#QrContainer').html(
                        `<span class="alert alert-danger">Error try again, or contact with developer20    </span>`
                    );

                    // alert('error');
                }
            })

            $("#restartController").on('click', function () {
                $.ajax({
                    url: serverUrl + "/restart",
                    method: 'POST',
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
                        window.location.reload();
                    },
                    error: function (xhr, status, error) {
                        $('#QrContainer').html(
                            `<span class="alert alert-danger">Error try again, or contact with developer20    </span>`
                        );

                        // alert('error');
                    }
                })
            });

            $('#groupTestBtn').on('click', function () {
                $.ajax({
                    url: link + "/management/send-whatsapp-test",
                    method: 'post',
                    dataType: 'json',
                    headers: {
                        "Content-Type": "application/json"
                    },
                    data: JSON.stringify({
                        "_token": "{{csrf_token()}}",
                        "type": 1,
                    }),
                    beforeSend: function () {
                        $('#QrContainer').html(`<button class="btn btn-primary" type="button" disabled="">
                        <span class="spinner-border me-1" role="status" aria-hidden="true"></span>
                        Loading...
                    </button>`);
                    },
                    success: function (data) {
                        if (data.status == 1) {
                            Swal.fire({
                                title: 'Success',
                                text: data.msg,
                                icon: 'success',
                                padding: '2em'
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: data.msg,
                                icon: 'error',
                                padding: '2em'
                            })
                        }
                        $('#QrContainer').html(``);
                    },
                    error: function (xhr, status, error) {
                        $('#QrContainer').html(
                            `<span class="alert alert-danger">Error try again, or contact with developer20    </span>`
                        );

                        // alert('error');
                    }
                })
            })

            $('#privateTestNumberBtn').on('click', function () {
                const number = input.value.trim();

                const countryData = iti.getSelectedCountryData();
                const countryIso = countryData.iso2.toUpperCase();

                const data = window.libphonenumber.parsePhoneNumber(window.libphonenumber.parseIncompletePhoneNumber(number), countryIso);
                if (window.libphonenumber.isValidPhoneNumber(window.libphonenumber.parseIncompletePhoneNumber(number), countryIso)) {
                    $.ajax({
                        url: link + "/management/send-whatsapp-test",
                        method: 'post',
                        dataType: 'json',
                        headers: {
                            "Content-Type": "application/json"
                        },
                        data: JSON.stringify({
                            "_token": "{{csrf_token()}}",
                            "type": 2,
                            "phone": data.countryCallingCode + data.nationalNumber
                        }),
                        beforeSend: function () {
                            $('#QrContainer').html(`<button class="btn btn-primary" type="button" disabled="">
                        <span class="spinner-border me-1" role="status" aria-hidden="true"></span>
                        Loading...
                    </button>`);
                        },
                        success: function (data ) {
                            if (data.status == 1) {
                                Swal.fire({
                                    title: 'Success',
                                    text: data.msg,
                                    icon: 'success',
                                    padding: '2em'
                                });
                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: data.msg,
                                    icon: 'error',
                                    padding: '2em'
                                })
                            }
                            $('#QrContainer').html(``);
                        },
                        error: function (xhr, status, error) {
                            $('#QrContainer').html(
                                `<span class="alert alert-danger">Error try again, or contact with developer20    </span>`
                            );
                        }
                    })

                } else {
                    Swal.fire({
                        title: 'Error',
                        text: "Please Add a Valid Phone Number",
                        icon: 'error',
                        padding: '2em'
                    })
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
                    url: serverUrl + "/grop-send-message",
                    method: 'POST',
                    headers: {
                        "Content-Type": "application/json"
                    },
                    data: JSON.stringify({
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
