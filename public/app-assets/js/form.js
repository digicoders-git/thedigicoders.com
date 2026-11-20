$(document).ready(function () {

    // Sync all active Summernote editors to their underlying textareas before submit
    $('form').on('submit', function () {
        $('.summernote').each(function () {
            if ($(this).siblings('.note-editor').length > 0) {
                $(this).val($(this).summernote('code'));
            }
        });
    });

    // changePass
    $('.form').parsley();
    $('#changePass').parsley();
    $("#changePass").on('submit', function (e) {
        e.preventDefault();
        var data = new FormData(this);
        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#submitBtn").attr("disabled", true);
                $('#submitSpin').show();
            },
            success: function (response) {
                var jsonres = JSON.parse(response);
                if (jsonres.status == "success") {
                    iziToast.success({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                } else {
                    $("#errorContainer").html(jsonres.msg).show();

                    iziToast.error({
                        title: jsonres.title,
                        message: "",
                        position: 'topRight'
                    });
                }
                if (jsonres.reload == "true") {
                    window.setTimeout(function () {
                        window.location.reload();
                    }, 800);
                } else if (jsonres.redirect == "true") {
                    window.setTimeout(function () {
                        window.location.href = jsonres.redirectLink;
                    }, 800);
                }
                $("#submitBtn").removeAttr("disabled");
                $('#submitSpin').hide();

            },

            error: function () {

                $("#submitBtn").removeAttr("disabled");
                $('#submitSpin').hide();
                iziToast.error({
                    title: 'Error',
                    message: 'Something Went Wrong',
                    position: 'topRight',
                });
            }
        });
    });

    //add faq
    $("#faq").on('submit', function (e) {
        e.preventDefault();
        var data = new FormData(this);
        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#submitBtn").attr("disabled", true);
                $('#submitSpin').show();
            },
            success: function (response) {
                var jsonres = JSON.parse(response);
                if (jsonres.status == "success") {

                    iziToast.success({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                    $("#faqModal").modal('hide');
                    setTimeout(function () {
                        window.location.reload();
                    }, 800);
                }

            },
            error: function (response) {
                $("#submitBtn").removeAttr("disabled", false);
                $('#submitSpin').hide();
                iziToast.error({
                    title: 'Error',
                    message: 'Something Went Wrong',
                    position: 'topRight',
                });
            }
        });
    });




    //add-certificate
    $("#add-certificate").on('submit', function (e) {
        e.preventDefault();
        var data = new FormData(this);
        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#submitBtn").attr("disabled", true);
                $('#submitSpin').show();
            },
            success: function (response) {
                var jsonres = JSON.parse(response);
                if (jsonres.status == "success") {

                    iziToast.success({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                    $("#CertificateModal").modal('hide');
                    setTimeout(function () {
                        window.location.reload();
                    }, 800);
                }

            },
            error: function (response) {
                $("#submitBtn").removeAttr("disabled", false);
                $('#submitSpin').hide();
                iziToast.error({
                    title: 'Error',
                    message: 'Something Went Wrong',
                    position: 'topRight',
                });
            }
        });
    });


    //add-mou
    $("#add-mou").on('submit', function (e) {
        e.preventDefault();
        var data = new FormData(this);
        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#submitBtn").attr("disabled", true);
                $('#submitSpin').show();
            },
            success: function (response) {
                var jsonres = JSON.parse(response);
                if (jsonres.status == "success") {

                    iziToast.success({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                    $("#MOUModal").modal('hide');
                    setTimeout(function () {
                        window.location.reload();
                    }, 800);
                } else {
                    $("#submitBtn").removeAttr("disabled");
                    $('#submitSpin').hide();
                    iziToast.error({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                }

            },
            error: function (response) {
                $("#submitBtn").removeAttr("disabled", false);
                $('#submitSpin').hide();
                iziToast.error({
                    title: 'Error',
                    message: 'Something Went Wrong',
                    position: 'topRight',
                });
            }
        });
    });

    //add-achievement
    $("#add-achievement").on('submit', function (e) {
        e.preventDefault();
        var data = new FormData(this);
        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),

            data: data,

            cache: false,

            contentType: false,

            processData: false,

            beforeSend: function () {

                $("#submitBtn").attr("disabled", true);

                $('#submitSpin').show();

            },

            success: function (response) {
                // alert(response);
                var jsonres = JSON.parse(response);
                if (jsonres.status == "success") {
                    $("#AchievementsModal").modal('hide');
                    iziToast.success({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                    setTimeout(function () {
                        window.location.reload();
                    }, 800)
                } else {
                    iziToast.error({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                }
            },
            error: function (response) {
                // alert(response)
                $("#submitBtn").removeAttr("disabled");
                $('#submitSpin').hide();
                iziToast.error({
                    title: 'Error',
                    message: 'Something Went Wrong',
                    position: 'topRight',
                });
            }
        });
    });

    //add-mou
    $("#gallery-form").on('submit', function (e) {
        e.preventDefault();
        var data = new FormData(this);
        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#submitBtn").attr("disabled", true);
                $('#submitSpin').show();
            },
            success: function (response) {
                try {
                    var jsonres = typeof response === 'object' ? response : JSON.parse(response);
                    if (jsonres.status == "success") {
                        iziToast.success({
                            title: jsonres.title,
                            message: jsonres.msg,
                            position: 'topRight'
                        });
                        $("#galleryModal").modal('hide');
                        setTimeout(function () {
                            window.location.reload();
                        }, 800);
                    } else {
                        $("#submitBtn").removeAttr("disabled");
                        $('#submitSpin').hide();
                        iziToast.error({
                            title: jsonres.title ? jsonres.title : 'Error',
                            message: jsonres.msg ? jsonres.msg : 'Failed to upload picture',
                            position: 'topRight',
                        });
                    }
                } catch (e) {
                    $("#submitBtn").removeAttr("disabled");
                    $('#submitSpin').hide();
                    iziToast.error({
                        title: 'Error',
                        message: 'Server response error: ' + response,
                        position: 'topRight',
                    });
                }
            },
            error: function (response) {
                $("#submitBtn").removeAttr("disabled", false);
                $('#submitSpin').hide();
                iziToast.error({
                    title: 'Error',
                    message: 'Something Went Wrong',
                    position: 'topRight',
                });
            }
        });
    });

    //add-review
    $("#review-form").on('submit', function (e) {
        e.preventDefault();
        var data = new FormData(this);
        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#submitBtn").attr("disabled", true);
                $('#submitSpin').show();
            },
            success: function (response) {
                try {
                    var jsonres = typeof response === 'object' ? response : JSON.parse(response);
                    if (jsonres.status == "success") {
                        iziToast.success({
                            title: jsonres.title,
                            message: jsonres.msg,
                            position: 'topRight'
                        });
                        $("#galleryModal").modal('hide');
                        setTimeout(function () {
                            window.location.reload();
                        }, 800);
                    } else {
                        $("#submitBtn").removeAttr("disabled");
                        $('#submitSpin').hide();
                        iziToast.error({
                            title: jsonres.title ? jsonres.title : 'Error',
                            message: jsonres.msg ? jsonres.msg : 'Failed to upload picture',
                            position: 'topRight',
                        });
                    }
                } catch (e) {
                    $("#submitBtn").removeAttr("disabled");
                    $('#submitSpin').hide();
                    iziToast.error({
                        title: 'Error',
                        message: 'Server response error: ' + response,
                        position: 'topRight',
                    });
                }
            },
            error: function (response) {
                $("#submitBtn").removeAttr("disabled", false);
                $('#submitSpin').hide();
                iziToast.error({
                    title: 'Error',
                    message: 'Something Went Wrong',
                    position: 'topRight',
                });
            }
        });
    });

    //add-event (Manage Modal)
    $("#add-event").on('submit', function (e) {
        e.preventDefault();
        var data = new FormData(this);
        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#submitBtn").attr("disabled", true);
                $('#submitSpin').show();
            },
            success: function (response) {
                var jsonres = JSON.parse(response);
                if (jsonres.status == "success") {
                    iziToast.success({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                    $("#EventModal").modal('hide');
                    setTimeout(function () {
                        window.location.reload();
                    }, 800);
                } else {
                    $("#submitBtn").removeAttr("disabled");
                    $('#submitSpin').hide();
                    iziToast.error({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                }

            },
            error: function (response) {
                $("#submitBtn").removeAttr("disabled", false);
                $('#submitSpin').hide();
                iziToast.error({
                    title: 'Error',
                    message: 'Something Went Wrong',
                    position: 'topRight',
                });
            }
        });
    });


    //video form
    $("#video-form").on('submit', function (e) {
        e.preventDefault();
        var data = new FormData(this);
        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#submitBtn").attr("disabled", true);
                $('#submitSpin').show();
            },
            success: function (response) {
                var jsonres = JSON.parse(response);
                if (jsonres.status == "success") {
                    iziToast.success({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                    $("#videoModal").modal('hide');
                    setTimeout(function () {
                        window.location.reload();
                    }, 800);
                }

            },
            error: function (response) {
                $("#submitBtn").removeAttr("disabled", false);
                $('#submitSpin').hide();
                iziToast.error({
                    title: 'Error',
                    message: 'Something Went Wrong',
                    position: 'topRight',
                });
            }
        });
    });



    //Admin Login
    $('#auth-form').parsley();
    $("#auth-form").on('submit', function (e) {
        e.preventDefault();
        var data = new FormData(this);
        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#submitBtn").attr("disabled", true);
                $('#submitSpin').show();
            },
            success: function (response) {
                var jsonres = JSON.parse(response);
                if (jsonres.status == "success") {
                    iziToast.success({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                } else {
                    $("#errorContainer").html(jsonres.msg).show();

                    iziToast.error({
                        title: jsonres.title,
                        message: "",
                        position: 'topRight'
                    });
                }
                if (jsonres.reload == "true") {
                    window.setTimeout(function () {
                        window.location.reload();
                    }, 800);
                } else if (jsonres.redirect == "true") {
                    window.setTimeout(function () {
                        window.location.href = jsonres.redirectLink;
                    }, 800);
                }
                $("#submitBtn").removeAttr("disabled");
                $('#submitSpin').hide();
            },
            error: function () {

                $("#submitBtn").removeAttr("disabled");
                $('#submitSpin').hide();
                iziToast.error({
                    title: 'Error',
                    message: 'Something Went Wrong',
                    position: 'topRight',
                });
            }
        });
    });

    //Add placement partner
    $("#partner-list").on('submit', function (e) {
        e.preventDefault();
        var data = new FormData(this);
        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#submitBtn").attr("disabled", true);
                $('#submitSpin').show();
            },
            success: function (response) {
                var jsonres = JSON.parse(response);
                if (jsonres.status == "success") {
                    $("#partnerModal").modal('hide');
                    iziToast.success({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                    setTimeout(function () {
                        window.location.reload();
                    }, 800)
                } else {
                    iziToast.error({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                }
            },
            error: function () {
                $("#submitBtn").removeAttr("disabled");
                $('#submitSpin').hide();
                iziToast.error({
                    title: 'Error',
                    message: 'Something Went Wrong',
                    position: 'topRight',
                });
            }
        });
    });

    //Add Advisory
    $("#advisory-list").on('submit', function (e) {
        e.preventDefault();
        var data = new FormData(this);
        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),
            data: data,
            cache: false,
            contentType: false,
            processData: false,

            beforeSend: function () {
                $("#submitBtn").attr("disabled", true);
                $('#submitSpin').show();
            },
            success: function (response) {
                var jsonres = JSON.parse(response);
                if (jsonres.status == "success") {
                    $("#advisoryModal").modal('hide');
                    iziToast.success({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                    setTimeout(function () {
                        window.location.reload();
                    }, 800)
                } else {
                    iziToast.error({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                }
            },
            error: function () {
                $("#submitBtn").removeAttr("disabled");
                $('#submitSpin').hide();
                iziToast.error({
                    title: 'Error',
                    message: 'Something Went Wrong',
                    position: 'topRight',
                });
            }
        });
    });




    //expert form submit
    //expert form submit
    // Use delegation for dynamic forms (Add and Update)
    $(document).on('submit', '#expert-form', function (e) {
        e.preventDefault();
        var form = this; // Capture form reference
        var data = new FormData(this);
        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),

            data: data,

            cache: false,

            contentType: false,

            processData: false,

            beforeSend: function () {

                $("#submitBtn").attr("disabled", true);

                $('#submitSpin').show();

            },

            success: function (response) {
                // alert(response);
                var jsonres = JSON.parse(response);
                // Clear previous errors within THIS form
                $(form).find(".text-danger").remove();

                if (jsonres.status == "success") {
                    $("#expertModal").modal('hide');
                    $("#edit-modal").modal('hide'); // Also hide edit modal if open
                    iziToast.success({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                    setTimeout(function () {
                        window.location.reload();
                    }, 800)
                } else {
                    if (jsonres.errors) {
                        $.each(jsonres.errors, function (key, val) {
                            // Find input within THIS form
                            $(form).find("[name='" + key + "']").after('<span class="text-danger">' + val + '</span>');
                        });
                    }

                    iziToast.error({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                }
            },
            error: function (response) {
                // alert(response)
                $("#submitBtn").removeAttr("disabled");
                $('#submitSpin').hide();
                iziToast.error({
                    title: 'Error',
                    message: 'Something Went Wrong',
                    position: 'topRight',
                });
            }
        });
    });


    //Event  from submit
    $('#add-event').parsley();
    $("#add-event").on('submit', function (e) {
        e.preventDefault();
        var data = new FormData(this);
        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),

            data: data,

            cache: false,

            contentType: false,

            processData: false,

            beforeSend: function () {
                $("#submitBtn").attr("disabled", true);
                $('#submitSpin').show();
            },

            success: function (response) {
                // alert(response);
                var jsonres = JSON.parse(response);
                if (jsonres.status == "success") {
                    $("#EventModal").modal('hide');
                    iziToast.success({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                    setTimeout(function () {
                        window.location.reload();
                    }, 800)
                } else {
                    iziToast.error({
                        title: jsonres.title,
                        message: jsonres.msg,
                        position: 'topRight'
                    });
                }
            },
            error: function (response) {
                // alert(response)
                $("#submitBtn").removeAttr("disabled");
                $('#submitSpin').hide();
                iziToast.error({
                    title: 'Error',
                    message: 'Something Went Wrong',
                    position: 'topRight',
                });
            }
        });
    });

})



//Change webinar Complete  Status
function CompleteStatus(id, complete_status, tablename, url) {

    var url = url;
    var data = {
        id: id,
        complete_status: complete_status,
        tablename: tablename
    };
    Swal.fire({
        title: 'Are you sure?',
        text: "You Want to change this status!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Change it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: "POST",
                url: url,
                data: data,
                success: function (response) {
                    var jsonres = JSON.parse(response);
                    if (jsonres.status == 'success') {
                        Swal.fire(
                            jsonres.title,
                            jsonres.msg,
                            'success'
                        )
                        setTimeout(function () {
                            window.location.reload();
                        })
                    }
                },
                error: function (response) {
                    Swal.fire(
                        jsonres.title,
                        jsonres.msg,
                        'error'
                    )
                }
            })


        }
    })


}



//Document Close here

function logout(url) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You want Logout!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Logout it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: "post",
                url: url,
                success: function (response) {
                    var jsonres = JSON.parse(response);
                    if (jsonres.status == 'success') {
                        Swal.fire(
                            'Logout !',
                            'Successfully Logout',
                            'success'
                        )
                    }
                    if (jsonres.redirect == "true") {
                        window.setTimeout(function () {
                            window.location.href = jsonres.redirectLink;
                        }, 800);
                    }
                },
                error: function (response) {

                }
            })

        }
    })
}

//delete job
function delData(id, table, url) {
    var url = url;
    var data = { id: id, table: table };

    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: "post",
                url: url,
                data: data,
                success: function (response) {
                    var jsonres = JSON.parse(response);
                    if (jsonres.status == 'success') {
                        iziToast.success({
                            title: jsonres.title ? jsonres.title : 'Success',
                            message: jsonres.msg ? jsonres.msg : (jsonres.message ? jsonres.message : 'Item Deleted'),
                            position: 'topRight'
                        });
                        setTimeout(function () {
                            window.location.reload();
                        }, 800)
                    } else {
                        iziToast.error({
                            title: jsonres.title ? jsonres.title : 'Error!',
                            message: jsonres.msg ? jsonres.msg : (jsonres.message ? jsonres.message : 'Something Went Wrong'),
                            position: 'topRight'
                        });
                    }
                },
                error: function (response) {
                    iziToast.error({
                        title: 'Error!',
                        message: 'Something Went Wrong',
                        position: 'topRight'
                    });
                }
            })
        }
    })

}

//delete with filename
function deleteItem(id, tablename, filename, url) {
    var url = url;
    var data = { id: id, tablename: tablename, filename: filename };

    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: "POST",
                url: url,
                data: data,
                success: function (response) {
                    var jsonres = JSON.parse(response);
                    if (jsonres.status == 'success') {
                        Swal.fire(
                            jsonres.title ? jsonres.title : 'Deleted!',
                            jsonres.msg ? jsonres.msg : 'Successfully Deleted',
                            'success'
                        ).then(() => {
                            window.location.reload();
                        });
                        setTimeout(function () {
                            window.location.reload();
                        }, 1200);
                    } else {
                        Swal.fire(
                            jsonres.title ? jsonres.title : 'Error!',
                            jsonres.msg ? jsonres.msg : 'Something Went Wrong',
                            'error'
                        );
                    }
                },
                error: function (response) {
                    Swal.fire(
                        'Error!',
                        'Something Went Wrong',
                        'error'
                    );
                }
            })
        }
    })
}

//Change Status
function ChnageStatus(id, status, tablename, url) {
    var url = url;
    var data = { id: id, status: status, tablename: tablename };
    Swal.fire({
        title: 'Are you sure?',
        text: "You Want to change this status!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Change it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: "POST",
                url: url,
                data: data,
                success: function (response) {
                    var jsonres = JSON.parse(response);
                    if (jsonres.status == 'success') {
                        Swal.fire(
                            jsonres.title ? jsonres.title : 'Success',
                            jsonres.msg ? jsonres.msg : 'Status Changed Successfully',
                            'success'
                        ).then(() => {
                            window.location.reload();
                        });
                        setTimeout(function () {
                            window.location.reload();
                        }, 1200);
                    } else {
                        Swal.fire(
                            jsonres.title ? jsonres.title : 'Error!',
                            jsonres.msg ? jsonres.msg : 'Something Went Wrong',
                            'error'
                        );
                    }
                },
                error: function (response) {
                    Swal.fire(
                        'Error!',
                        'Something Went Wrong',
                        'error'
                    );
                }
            })
        } else {
            window.location.reload();
        }
    })
}

