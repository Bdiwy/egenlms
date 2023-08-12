$(function () {
    'use strict';

    $('#country_select').on('change',function (e) {
        e.preventDefault();
        var country_id = $(this).val();
        var token = $(this).data('token');

        $.ajax({
            url: link + '/management/get-country-data',
            method: 'post',
            data: {
                "_token": token,
                "id": country_id,
            },

            beforeSend: function () {
                // $('#backData').html('<div class="loader"></div>');
            },
            success: function (data) {
                if (data.status == '1'){
                    $('#timezone_select').html('').append(data.msg[1]);
                    $('#city_select,#state_id').html('').append(data.msg[0]);
                    // $('#backData').html(data.msg);
                }
            },

        })
    })

    $('#timezone_select').on('change',function (e) {
        e.preventDefault();
        var timezone = $(this).val();
        var token = $(this).data('token');
        $.ajax({
            url: link + '/management/get-timezone',
            method: 'post',
            data: {
                "_token": token,
                "id": timezone,
            },

            beforeSend: function () {
                // $('#backData').html('<div class="loader"></div>');
            },
            success: function (data) {
                $('#timezone_diff').val(data);
            },

        })

    })

})
