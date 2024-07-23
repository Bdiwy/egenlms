$(function () {
    "use strict";

    // add form to database ajax
    function saveWithAjax(route, form, element, input) {
        var formData = new FormData($("#" + form)[0]);
        var sttstt = "0";
        $.ajax({
            url: link + route,
            method: "post",
            enctype: "multipart/form-data",
            data: formData,
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function () {
                $(".sbmit_btn_form_data").html(
                    `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                );
            }, // before
            success: function (data) {
                if (data.status == "1") {
                    Swal.fire({
                        title: "Done !",
                        text: data.msg,
                        icon: "success",
                        padding: "2em",
                    });
                    $("." + input).val("");
                    $("." + element).html("");
                    $(".sbmit_btn_form_data").html(`Save changes`);

                    $(".modalCancel").click();
                    var session_class_id = $(".class_id_form_add_queue").val();
                    var elementsWithStatus1 = $(
                        '[data-status="' + session_class_id + '"]'
                    );
                    elementsWithStatus1.find("span:first").remove();
                    if (form == "cancelClass_form") {
                        elementsWithStatus1.prepend(
                            '<span class="badge bg-danger">cancel</span>'
                        );
                    } else if (form == "markAsabsent_form") {
                        elementsWithStatus1.prepend(
                            '<span class="badge bg-danger">Absent</span>'
                        );
                    } else if (form == "markAsAttended_form") {
                        elementsWithStatus1.prepend(
                            '<span class="badge bg-success">Attended</span>'
                        );
                    }
                } else {
                    console.log("Error");
                    Swal.fire({
                        title: "Error",
                        text: data.msg,
                        icon: "error",
                        padding: "2em",
                    });
                    $(".sbmit_btn_form_data").html(`Save changes`);
                }
            }, // success
            error: function (data) {
                $("." + element).html("");
                var response = JSON.parse(data.responseText);

                Swal.fire({
                    title: "Error",
                    text: data.msg,
                    icon: "error",
                    padding: "2em",
                });
                $(".sbmit_btn_form_data").html(`Save changes`);

                $.each(response.errors, function (key, val) {
                    $("#" + key + "Errors").text(val);
                });
            },
        }); // ajax
    }


    // $(".markAsAbsent").on("click", function (e) {
    //
    //     e.preventDefault();

    //
    //     var classDate = $(this).data("class_date");
    //     var ClassTime = $(this).data("class_time");
    //     // alert(session_class_id);
    //     $(".class_id_form_add_queue").val(session_class_id);
    //     $("#reschadualDatas").val(classDate);
    //     var convertedTime = moment(ClassTime, "HH:mm").format("HH:mm");
    //     $("#reschadualTimes").val(convertedTime);
    // });

    $(".basicFlatpickr").flatpickr();
    $(".basicFlatpickr_reschedual").flatpickr();
    $(".flatbicker__reschedual").flatpickr({
        enableTime: true,
        noCalendar: true,
    });

    $(".reverseClass").on("click", function (e) {
        e.preventDefault();
        var session_class_id = $(this).data("session_id");
        var csrf_token = $(this).data("csrf_token");
        Swal.fire({
            html: `Are you sure ?`,
            icon: "question",
            buttonsStyling: false,
            showCancelButton: true,
            confirmButtonText: "Yes!",
            cancelButtonText: "Cancel",
            customClass: {
                confirmButton: "btn btn-primary mr-2",
                cancelButton: "btn btn-danger ml-3",
            },
        }).then((result) => {
            if (result.isConfirmed) {
                var routey = "/management/reverseActions";

                $.ajax({
                    url: link + routey,
                    type: "post",
                    data: {
                        id: session_class_id,
                        _token: csrf_token,
                    },
                    success: function (data) {
                        if (data.status == 1) {
                            // Swal.fire(
                            //     'Successfully',
                            //     data.msg,
                            //     'success'
                            // );
                            var elementsWithStatus1 = $(
                                '[data-status="' + session_class_id + '"]'
                            );
                            elementsWithStatus1.find("span:first").remove();
                            elementsWithStatus1.prepend(
                                '<span class="badge bg-primary">Pending</span>'
                            );
                        } else {
                            Swal.fire("Error", data.msg, "error");
                        }
                    },
                    error: function (data) {
                        console.log(data);
                    },
                });
            }
        });
    });

    // add queue for support
    $(".add-queue").on("click", function (e) {
        e.preventDefault();
        var session_class_id = $(this).data("session_id");
        // alert(session_class_id);
        $(".class_id_form_add_queue").val(session_class_id);
    });
    $("#add_queue_form").on("submit", function (e) {
        e.preventDefault();
        saveWithAjax(
            "/management/addqueueActions",
            "add_queue_form",
            "textqueue",
            "textqueue"
        );
    });
    // End add queue

    $(".sendWhatsappMessage").on("click", function (e) {
        e.preventDefault();
        var session_class_id = $(this).data("session_id");
        // alert(session_class_id);
        $(".class_id_form_wa_message").val(session_class_id);
    });

    $("#sendWhatsappMessage_form").on("submit", function (e) {
        e.preventDefault();
        saveWithAjax(
            "/management/send-whatsapp-msg",
            "sendWhatsappMessage_form",
            "textqueue",
            "textqueue"
        );
    });

    // mark session as attended
    $(".chkBestSeller").on("change", function () {
        $(".markatt_e").toggle();
    });
    $(".chkBestSellercolo").on("change", function () {
        $(".markatt_e").toggle();
    });
    $(".markAsAttended").on("click", function (e) {
        e.preventDefault();
        var session_class_id = $(this).data("session_id");
        // alert(session_class_id);
        $(".class_id_form_add_queue").val(session_class_id);
    });
    $("#markAsAttended_form").on("submit", function (e) {
        e.preventDefault();
        saveWithAjax(
            "/management/mark-as-attend",
            "markAsAttended_form",
            "textqueue",
            "textqueue"
        );
    });
    // End mark session as attended

    // mark session as absent
    $(".chkBestSellercolomessage").on("change", function () {
        if ($(this).val() === "1") {
            $(".markabsent_e").show();
        } else {
            $(".markabsent_e").hide();
        }
    });


    $(".markAsAbsent").on("click", function (e) {
        e.preventDefault(); // Prevent the default action of the click event

        // Event listener for the change event on .type_input elements
        $(".type_input").on("change", function () {
            var session_type = $(this).val();
            if (session_type == 3) {
                $(".markClassAbsent__class").show(); // Show the element
            } else {
                $(".markClassAbsent__class").hide(); // Hide the element
            }
        });

        // Initialize flatpickr based on the course type
        if ($(this).data("course_type") == 0) {
            $(".basicFlatpickr_reschedual").flatpickr({
                maxDate: $(this).data("invoice_date"), // Set maxDate
            });
        } else {
            $(".basicFlatpickr_reschedual").flatpickr();
        }

        var session_class_id = $(this).data("session_id");

        // Remove option if session type is 3
        if ($(this).data("session_type") == 3) {
            $("select[name='absent_by'] option[value='4']").remove();
        }

        // Set the value of the hidden input to session_class_id
        $(".class_id_form_add_queue").val(session_class_id);
    });

    $("#markAsabsent_form").on("submit", function (e) {
        e.preventDefault();
        saveWithAjax(
            "/management/mark-as-absent",
            "markAsabsent_form",
            "textqueue",
            "textqueue"
        );
    });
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

    $(".sendTeacherLogin").on("click", function name(e) {
        e.preventDefault();
        var user_id__to_send = $(this).data("user_id");
        var csrf_token = $(this).data("csrf_token");
        Swal.fire({
            html: `Are you sure ?`,
            icon: "question",
            buttonsStyling: false,
            showCancelButton: true,
            confirmButtonText: "Yes!",
            cancelButtonText: "Cancel",
            customClass: {
                confirmButton: "btn btn-primary mr-2",
                cancelButton: "btn btn-danger ml-3",
            },
        }).then((result) => {
            if (result.isConfirmed) {
                var routey = "/management/send-login-data";

                $.ajax({
                    url: link + routey,
                    type: "post",
                    data: {
                        type: "teacher",
                        id: user_id__to_send,
                        _token: csrf_token,
                    },
                    success: function (data) {
                        if (data.status == 1) {
                            Swal.fire("Successfully", data.msg, "success");
                        } else {
                            Swal.fire("Error", data.msg, "error");
                        }
                    },
                });
            }
        });
    });

    $(".sendParentLogin").on("click", function name(e) {
        e.preventDefault();
        var user_id__to_send = $(this).data("user_id");
        var csrf_token = $(this).data("csrf_token");
        Swal.fire({
            html: `Are you sure ?`,
            icon: "question",
            buttonsStyling: false,
            showCancelButton: true,
            confirmButtonText: "Yes!",
            cancelButtonText: "Cancel",
            customClass: {
                confirmButton: "btn btn-primary mr-2",
                cancelButton: "btn btn-danger ml-3",
            },
        }).then((result) => {
            if (result.isConfirmed) {
                var routey = "/management/send-login-data";

                $.ajax({
                    url: link + routey,
                    type: "post",
                    data: {
                        type: "parent",
                        id: user_id__to_send,
                        _token: csrf_token,
                    },
                    success: function (data) {
                        if (data.status == 1) {
                            Swal.fire("Successfully", data.msg, "success");
                        } else {
                            Swal.fire("Error", data.msg, "error");
                        }
                    },
                });
            }
        });
    });

    // mark session as cancel
    $(".markClassAbsentBtnRadio__class").on("change", function () {
        if ($(this).val() == "1") {
            $(".markClassAbsent__class").show();
        } else {
            $(".markClassAbsent__class").hide();
        }
    });

    $(".cancelMarkClass").on("click", function (e) {
        e.preventDefault();
        var session_class_id = $(this).data("session_id");
        $("#flexCheckDefault5").attr("disabled", false);
        $("#flexCheckDefault145").attr("disabled", false);

        if ($(this).data("type") == 3) {
            $("select[name='cancel_by'] option[value='6']").remove();
            $("#flexCheckDefault5").attr("disabled", true);
            $("#flexCheckDefault5").attr("checked", false);
            $("#flexCheckDefault6").attr("checked", true);
            $("#flexCheckDefault145").attr("disabled", true);
            $("#flexCheckDefault145").attr("checked", false);
            $("#flexCheckDefault5266").attr("checked", true);
            $(".markClassAbsent__class").show();
            $(".basicFlatpickr_reschedual").flatpickr({
                minDate: "today",
            });
        }
        if ($(this).data("cancel_count") >= $(this).data("count") ) {
            $("#check_cancel").attr("style", "display:block")
        } else {
            $("#check_cancel").attr("style", "display:none")
        }
        if ($(this).data("course_type") == 0) {
            $("#flexCheckDefault5").attr("disabled", true);
            $("#flexCheckDefault5").attr("checked", false);
            $("#flexCheckDefault6").attr("checked", true);
            if ($(".markClassAbsentBtnRadio__class:checked").val() == "1") {
                $(".markClassAbsent__class").show();
            } else {
                $(".markClassAbsent__class").hide();
            }
            $(".basicFlatpickr_reschedual").flatpickr({
                // minDate: "today",
                maxDate: $(this).data("invoice_date"),
            });
        }else {
            $(".basicFlatpickr_reschedual").flatpickr({
                // minDate: "today"
            });
        }

        var classDate = $(this).data("class_date");
        var ClassTime = $(this).data("class_time");
        // alert(session_class_id);
        $(".class_id_form_add_queue").val(session_class_id);
        $("#reschadualData").val(classDate);
        var convertedTime = moment(ClassTime, "HH:mm").format("HH:mm");
        $("#reschadualTime").val(convertedTime);
    });

    $(".editClass").on("click", function (e) {
        e.preventDefault();
        var session_class_id = $(this).data("session_id");
        var classDate = $(this).data("class_date");
        var ClassTime = $(this).data("class_time");
        var duration = $(this).data("duration");
        var teacher_id = $(this).data("teacher_id");
        var parent_id = $(this).data("parent_id");
        // alert(session_class_id);
        $("#reschadualData").val(classDate);
        $("#editDuration").val(duration);
        $('input[name="session_id"]').val(session_class_id);
        $("#edit_teacher_id").val(teacher_id);
        $("#parentId").val(parent_id);

        var convertedTime = moment(ClassTime, "HH:mm").format("HH:mm");
        $("#editTimeinput").val(convertedTime);
        $(".basicFlatpickr_reschedual").flatpickr({
            minDate: classDate,
            maxDate: classDate
        });
    });

    $("#editClass_sbmtBtn").on("click", function (event) {
        event.preventDefault();
        let formData = {};
        for (var pair of new FormData(
            document.getElementById("editClass_form")
        )) {
            if (pair[0] !== "_method") {
                formData[pair[0]] = pair[1];
            }
        }

        var form = $(this).parents("form");

        $.ajax({
            url: link + "/management/check-edit-class",
            method: "POST",
            data: formData,
            breforeSend: function () {},
            success: function (data) {
                if (data.status === 1) {
                    form.submit();
                } else if (data.status === -1) {
                    Swal.fire({
                        title: "Error",
                        html: `${data.msg}`,
                        icon: "error",
                        buttonsStyling: false,
                    });
                } else {
                    Swal.fire({
                        html: `Are you sure you want to <strong>Add Course</strong> ?<br><br> <span class="fs-6">${data.msg}</span>`,
                        icon: "question",
                        buttonsStyling: false,
                        showCancelButton: true,
                        confirmButtonText: "Yes!",
                        cancelButtonText: "Cancel",
                        customClass: {
                            confirmButton: "btn btn-primary mr-2",
                            cancelButton: "btn btn-danger ml-3",
                        },
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                }
            },
        });
    });

    $("#cancel_sbmt_btn").on("click", function (e) {
        e.preventDefault();
        let formData = {};

        for (var pair of new FormData(
            document.getElementById("cancelClass_form")
        )) {
            if (pair[0] !== "_method") {
                formData[pair[0]] = pair[1];
            }
        }

        $.ajax({
            url: link + "/management/check-edit-class",
            method: "POST",
            data: formData,
            breforeSend: function () {},
            success: function (data) {
                if (data.status === 1) {
                    e.preventDefault();
                    saveWithAjax(
                        "/management/cancel-classes-reschdual",
                        "cancelClass_form",
                        "textqueue",
                        "textqueue"
                    );
                } else if (data.status === -1) {
                    Swal.fire({
                        title: "Error",
                        html: `${data.msg}`,
                        icon: "error",
                        buttonsStyling: false,
                    });
                } else {
                    Swal.fire({
                        html: `Are you sure you want to <strong>Add Course</strong> ?<br><br> <span class="fs-6">${data.msg}</span>`,
                        icon: "question",
                        buttonsStyling: false,
                        showCancelButton: true,
                        confirmButtonText: "Yes!",
                        cancelButtonText: "Cancel",
                        customClass: {
                            confirmButton: "btn btn-primary mr-2",
                            cancelButton: "btn btn-danger ml-3",
                        },
                    }).then((result) => {
                        if (result.isConfirmed) {
                            e.preventDefault();
                            saveWithAjax(
                                "/management/cancel-classes-reschdual",
                                "cancelClass_form",
                                "textqueue",
                                "textqueue"
                            );
                        }
                    });
                }
            },
        });
    });
    // End mark session as attended
});
