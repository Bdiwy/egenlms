$(function () {
    'use strict';

    // add form to database ajax
    function saveWithAjax(route, form, element, input ) {
        var formData = new FormData($('#' + form)[0]);
            
        $.ajax({
            url: link + route,
            method: 'post',
            enctype: 'multipart/form-data',
            data: formData,
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function () {
                
                $('.sbmit_btn_form_data').html(`<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`);
            
            }, // before
            success: function (data) {
                if (data.status == "1") {
                    Swal.fire({
                        title: 'Done !',
                        text: data.msg,
                        icon: 'success',
                        padding: '2em'
                    })
                    $('.' + input).val('');
                    $('.' + element).html('');
                
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: data.msg,
                        icon: 'error',
                        padding: '2em'
                    })

                }
                $('.sbmit_btn_form_data').html(`Save changes`);


            }, // success
            error: function (data) {
                $('.' + element).html('');
                var response = JSON.parse(data.responseText);

                Swal.fire({
                    title: 'Error',
                    text: data.msg,
                    icon: 'error',
                    padding: '2em'
                })
                $('.sbmit_btn_form_data').html(`Save changes`);

                $.each(response.errors, function (key, val) {
                    $("#" + key + "Errors").text(val);
                })

            }
        }); // ajax
        
        return true;
    }

    $('.basicFlatpickr').flatpickr();
    
    $('.reverseClass').on('click', function (e) {
        e.preventDefault();
        var session_class_id = $(this).data('session_id');
        var csrf_token = $(this).data('csrf_token');
        Swal.fire({
            html: `Are you sure ?`,
            icon: "question",
            buttonsStyling: false,
            showCancelButton: true,
            confirmButtonText: "Yes!",
            cancelButtonText: 'Cancel',
            customClass: {
                confirmButton: "btn btn-primary mr-2",
                cancelButton: "btn btn-danger ml-3"
            }
        }).then((result) => {
            if (result.isConfirmed) {
                var routey = "/management/reverseActions";
                
                $.ajax({
                    url: link + routey,
                    type: 'post',
                    data: {
                        id: session_class_id,
                        _token: csrf_token,
                    },
                    success: function (data) {
                        
                        if (data.status == 1) {
                            Swal.fire(
                                'Successfully',
                                data.msg,
                                'success'
                            );
                            var elementsWithStatus1 = $('[data-status="' + session_class_id + '"]');
                            elementsWithStatus1.find('span:first').remove();
                            elementsWithStatus1.prepend('<span class="badge bg-primary">Pending</span>')
                        } else {
                            Swal.fire(
                                'Error',
                                data.msg,
                                'error'
                            )
                        }
                    },
                    error: function (data) {
                        console.log(data);

                    }

                });
            }
        });

    });

    // add queue for support
    $('.add-queue').on('click', function (e) {
        e.preventDefault();
        var session_class_id = $(this).data('session_id');
        // alert(session_class_id);
        $('.class_id_form_add_queue').val(session_class_id);

    });
    $('#add_queue_form').on('submit', function (e) {
        e.preventDefault();
        saveWithAjax('/management/addqueueActions', 'add_queue_form', 'textqueue', 'textqueue');
    })
    // End add queue


    // mark session as attended
    $('.chkBestSeller').on('change', function () {
        $('.markatt_e').toggle();
    });
    $('.chkBestSellercolo').on('change', function () {
        $('.markatt_e').toggle();
    });
    $('.markAsAttended').on('click', function (e) {
        e.preventDefault();
        var session_class_id = $(this).data('session_id');
        // alert(session_class_id);
        $('.class_id_form_add_queue').val(session_class_id);

    });
    $('#markAsAttended_form').on('submit', function (e) {
        e.preventDefault();
        var session_class_id = $('.class_id_form_add_queue').val();
        saveWithAjax('/management/mark-as-attend', 'markAsAttended_form', 'textqueue', 'textqueue');
        var elementsWithStatus1 = $('[data-status="' + session_class_id + '"]');
        elementsWithStatus1.find('span:first').remove();
        elementsWithStatus1.prepend('<span class="badge bg-success">Attended</span>')
    })
    // End mark session as attended


    // mark session as absent
    $('.chkBestSellercolomessage').on('change', function () {
        $('.markabsent_e').toggle();
    });
    $('.markAsAbsent').on('click', function (e) {
        e.preventDefault();
        var session_class_id = $(this).data('session_id');
        // alert(session_class_id);
        $('.class_id_form_add_queue').val(session_class_id);

    });
    $('#markAsabsent_form').on('submit', function (e) {
        e.preventDefault();
        saveWithAjax('/management/mark-as-absent', 'markAsabsent_form', 'textqueue', 'textqueue');
        var session_class_id = $('.class_id_form_add_queue').val();
        var elementsWithStatus1 = $('[data-status="' + session_class_id + '"]');
        elementsWithStatus1.find('span:first').remove();
        elementsWithStatus1.prepend('<span class="badge bg-danger">Absent</span>')
    })
    // End mark session as attended


    // Edit sessions in fuature will added
    // $('.editClass').on('click', function (e) {
    //     e.preventDefault();
    //     var session_class_id = $(this).data('session_id');
    //     // alert(session_class_id);
    //     $('.class_id_form_add_queue').val(session_class_id);

    // });
    // $('#editClass_form').on('submit', function (e) {
    //     e.preventDefault();
    //     saveWithAjax('/management/mark-as-absent', 'editClass_form', 'textqueue', 'textqueue');
    //     var session_class_id = $('.class_id_form_add_queue').val();
    //     var elementsWithStatus1 = $('[data-status="' + session_class_id + '"]');
    //     elementsWithStatus1.find('span:first').remove();
    //     elementsWithStatus1.prepend('<span class="badge bg-danger">Absent</span>')
    // })
    // End edit sessions


    $(".sendTeacherLogin,.sendParentLogin").on('click',function name(params) {
        
    });
    
})
