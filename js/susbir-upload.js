$(document).ready(function() {
    $("div.col-md-12.text-center.author > .pagination-here > ul > li > a").on("click", function() {

        $("#loading").show();

        var listeler = document.querySelectorAll("#urunlerliste > div.col-md-12.text-center.author > div > ul > li"),
            i;

        for (i = 0; i < listeler.length; ++i) {
            listeler[i].classList.remove("active");
        }
        $(this).parent().attr("class", "active");


        var newurl = $(this).attr("href");
        history.pushState({
            id: 'homepage'
        }, 'Home | My App', newurl + "#urunlerliste");

        $("#urunlerliste > div.row.mypage-product-list").load(newurl + " #urunlerliste > div.row.mypage-product-list", function() {
            $("#loading").hide();
            $(window).scrollTop($('.border-sayfam-here').offset().top);


        });


        return false;
    });



    $(".answer").click(function() {
        var dataid = $(this).attr("data-id");
        $(".message-write-box").hide("slow", function() {
            $("#answerform" + dataid).show("slow");;

        });

    });

    $(".markasread").click(function() {
        event.preventDefault();

        var dataid = $(this).attr("data-id");
        $("#message" + dataid).removeClass("gri-bg").addClass("white-bg");;;

        $("#loading").show();
        var formdata = new FormData();
        formdata.append("post_id", dataid);
        formdata.append("action", "markasread");
        $.ajax({
            url: sb.ajaxurl,
            type: 'POST',
            contentType: false,
            processData: false,
            data: formdata,
            success: function(response) {
                if (response.error == false) {
                    $("#loading").hide();
                    Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    if (response.permalink) {
                        window.location = response.permalink;
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                }

                $("#loading").hide();

            }
        });
        $(this).remove();;
        return false;
    });




    var totalFileBtn = 0;
    $('#addFile').click(function() {
        totalFileBtn++;
        $('#filesContainer').append(
            $('<input/>').attr('type', 'file').attr('name', 'file[]').attr('class', 'relative urun-ekle btn btn-small').attr('id', 'browse' + totalFileBtn),
            $('<input/>').attr('type', 'button').attr('class', 'deletefile').attr('data-id', totalFileBtn).attr("value", "X").attr('id', 'browsex' + totalFileBtn)
        );
    });

    $("#person-information-form").submit(function(e) {
        event.preventDefault(e);
        var formdata = new FormData(this);

        $.ajax({
            url: sb.ajaxurl,
            type: 'POST',
            contentType: false,
            processData: false,
            data: formdata,
            success: function(response) {
                if (response.error == false) {
                    $("#loading").hide();

                    Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    if (response.permalink) {
                        window.location = response.permalink;
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    $("#loading").hide();
                }
            }
        });

        return false;



    });


    $("#istek-bilgileri-formx").submit(function(e) {
        event.preventDefault(e);


        var formdata = new FormData(this);
        $("#btngonder").attr("disabled", true);;
        $("#istek-bilgileri-form-cevap").html('<img src="https://www.atakum.bel.tr/images/loading.gif" width="300" height="175" />');
        $("#loading").show();

        $.ajax({
            url: sb.ajaxurl,
            type: 'POST',
            contentType: false,
            processData: false,
            data: formdata,
            success: function(response) {
                if (response.error == false) {
                    $("#istek-bilgileri-form-cevap").html("");
                    $("#paragraphmsg").html(response.message);;
                    $("#paragraph").show("slow");;
                    $("#loading").hide();
                    Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    if (response.permalink) {
                        window.location = response.permalink;
                    }
                } else {
                    $("#istek-bilgileri-form-cevap").html("");
                    $("#btngonder").removeAttr("disabled");;

                    Swal.fire({
                        icon: 'error',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });

                }
                $("#loading").hide();
            }
        });

        return false;
    });

    $("#yeni-alim-istek-formu").submit(function(e) {
        event.preventDefault(e);
        var formdata = new FormData(this);
        $("#btngonder").attr("disabled", true);;
        $("#loading").show();
        $.ajax({
            url: sb.ajaxurl,
            type: 'POST',
            contentType: false,
            processData: false,
            data: formdata,
            success: function(response) {
                if (response.error == false) {
                    $("#yeni-alim-istek-formu-cevap").html(response.message);
                    $("#loading").hide();
                    $('form')[0].reset();
                    Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: false,
                        showCloseButton: true,
                        // timer: 1500
                    });
                    if (response.permalink) {
                        window.location = response.permalink;
                    }

                } else {
                    $("#btngonder").removeAttr("disabled");;
                    Swal.fire({
                        icon: 'error',
                        title: response.message,
                        showConfirmButton: false,
                        showCloseButton: true,
                        // timer: 1500
                    });
                }
                $("#loading").hide();
                //$("#yeni-alim-istek-formu-cevap").html(response);
            }
        });

        return false;
    });



    $("#changepasswordform").submit(function(e) {
        event.preventDefault(e);
        var formdata = new FormData(this);
        $("#btngonder").attr("disabled", true);;
        $("#changepasswordformloading").html('<img src="https://www.atakum.bel.tr/images/loading.gif" width="300" height="175" />');
        $("#loading").show();

        $.ajax({
            url: sb.ajaxurl,
            type: 'POST',
            contentType: false,
            processData: false,
            data: formdata,
            success: function(response) {
                if (response.error == false) {
                    $("#changepasswordformloading").html(response.message);
                    $("#loading").hide();

                    Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    if (response.permalink) {
                        window.location = response.permalink;
                    }
                } else {
                    $("#btngonder").removeAttr("disabled");
                    $("#changepasswordformloading").html("");
                    Swal.fire({
                        icon: 'error',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    $("#loading").hide();
                }
                //$("#yeni-alim-istek-formu-cevap").html(response);
            }
        });

        return false;
    });


    $("#changecoverform").submit(function(e) {
        event.preventDefault(e);
        var formdata = new FormData(this);
        $("#btngonder").attr("disabled", true);;
        $("#changepasswordformloading").html('<img src="https://www.atakum.bel.tr/images/loading.gif" width="300" height="175" />');
        $("#loading").show();

        $.ajax({
            url: sb.ajaxurl,
            type: 'POST',
            contentType: false,
            processData: false,
            data: formdata,
            success: function(response) {
                if (response.error == false) {
                    $("#changepasswordformloading").html(response.message);
                    $("#loading").hide();
                    Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    if (response.permalink) {
                        window.location = response.permalink;
                    }
                } else {
                    $("#btngonder").removeAttr("disabled");
                    $("#changepasswordformloading").html("");
                    Swal.fire({
                        icon: 'error',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });

                }
                $("#loading").hide();
                //$("#yeni-alim-istek-formu-cevap").html(response);
            }
        });

        return false;
    });

    $('#firstcategory').change(function() {
        var category_id = $(this).val();
        if (category_id) {
            $("#loading").show();
            $.ajax({
                url: sb.ajaxurl + "?action=getcategories&parent_id=" + category_id,
                type: 'GET',
                contentType: false,
                processData: false,
                success: function(response) {
                    $("#loading").hide();
                    $("#subcategory").empty();
                    $('#subcategory').append($("<option value='' checked>Alt Kategori Seçiniz</option>"));
                    if (response.error == false) {
                        $.each(response.categories, function(key, value) {
                            $('#subcategory')
                                .append($("<option></option>")
                                    .attr("value", value.cat_ID)
                                    .text(value.cat_name));
                        });
                        $('.selectpicker').selectpicker('refresh');

                        $(".autoresize").removeClass("col-md-12").addClass("col-md-6").removeClass("d-none");
                        $('.autoresize').slice(2).addClass("d-none");

                    } else {
                        $(".autoresize").first().removeClass("col-md-6").addClass("col-md-12").removeClass("d-none");
                        $('.autoresize').slice(1).addClass("d-none");
                        $("#subcategory").empty();
                        $('#subcategory').append($("<option value='' checked>Alt Kategori Bulunamadı</option>"));
                        $('.selectpicker').selectpicker('refresh');
                    }
                    $("#loading").hide();
                }
            });
        } else {
            //$(".subcategory").hide();
        }

        return false;
    });


    $('#subcategory').change(function() {
        var category_id = $(this).val();
        $("#loading").show();
        if (category_id) {
            $.ajax({
                url: sb.ajaxurl + "?action=getcategories&parent_id=" + category_id,
                type: 'GET',
                contentType: false,
                processData: false,
                success: function(response) {
                    $("#lastcategory").empty();
                    $('#lastcategory').append($("<option value='' checked>Alt Kategori Seçiniz</option>"));
                    if (response.error == false) {
                        $.each(response.categories, function(key, value) {
                            $('#lastcategory')
                                .append($("<option></option>")
                                    .attr("value", value.cat_ID)
                                    .text(value.cat_name));
                        });
                        $('.selectpicker').selectpicker('refresh');

                        $(".autoresize").addClass("col-md-4").removeClass("d-none").removeClass("col-md-6");


                    } else {
                        $('.autoresize').addClass("col-md-6").removeClass("d-none").removeClass("col-md-4");
                        $('.autoresize').slice(2).addClass("d-none");
                        $("#lastcategory").empty();
                        $('#lastcategory').append($("<option value='' checked>Alt Kategori Bulunamadı</option>"));
                        $('.selectpicker').selectpicker('refresh');
                    }

                }
            });
            $("#loading").hide();
        } else {
            $("#loading").show();
            $('.autoresize').addClass("col-md-6").removeClass("d-none").removeClass("col-md-4");
            $('.autoresize').slice(2).addClass("d-none");
            $("#lastcategory").empty();
            $('#lastcategory').append($("<option value='' checked>Alt Kategori Bulunamadı</option>"));
            $('.selectpicker').selectpicker('refresh');
        }
        $("#loading").hide();

        return false;
    });


    $("#flowerpot-status").change(function() {
        $("#loading").show();
        $(".flowerpotstatus").addClass("d-none");;
        var flowerpot_status = $(this).val();
        if (flowerpot_status == "Saksılı / Pot") {
            $(".flowerpotdiametercm").removeClass("d-none");;
            $(".flowerpotdiameterlt").removeClass("d-none");;
        } else if (flowerpot_status == "Sepetli / Wirebasket") {
            $(".basketdiametercm").removeClass("d-none");;
        } else if (flowerpot_status == "Tüplü(Poşetli)") {
            $(".flowerpotdiameterebat").removeClass("d-none");;
        }
        $("#loading").hide();
    });

    $("#latince_isim").change(function() {
        $("#loading").show();
        var fulllatinaname = $(this).val();
        var exp = fulllatinaname.split("|||");
        var latinaName = exp[0];
        var turkishName = exp[1];
        $("#turkce_isim").val(turkishName);

        $("#loading").hide();
    });



    $("#added-new-product").submit(function(e) {
        $("#loading").show(function() {});
        var post_status = $(this).find("input[name=post_status]:focus").val();
        var formdata = new FormData(this);
        var filesCount = $("[name=\"images[]\"]").length;;
		var totalimage = $(".upload-item").length;;
        if ((filesCount+totalimage) == 0) {
            Swal.fire({
                icon: 'error',
                title: "Lütfen Fotoğraf Seçiniz",
                showConfirmButton: false,
                timer: 1500
            });


            $("#loading").hide();

            return false
        }
		
		if ((totalimage) > 3) {
            Swal.fire({
                icon: 'error',
                title: "En fazla 3 adet fotoraf yükleyebilirsiniz",
                showConfirmButton: false,
                timer: 1500
            });


            $("#loading").hide();

            return false
        }
        formdata.append("post_status", post_status);
        $.ajax({
            url: sb.ajaxurl,
            type: 'POST',
            contentType: false,
            processData: false,
            data: formdata,
            success: function(response) {
                if (response.error == false) {
                    $("#paragraphresponse").html(response.message);;
                    $("#paragraph-2").show("slow");;
                    $("#loading").hide();

                    Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    if (response.permalink) {
                        window.location = response.permalink;
                    }
                } else {

                    Swal.fire({
                        icon: 'error',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    $("#loading").hide();
                }
            }
        });

        return false;
    });

    $(".destek").submit(function(e) {
        event.preventDefault(e);
        $("#loading").show();
        var data = new FormData(this);
        var answer_form = $(this);
        $.ajax({
            url: sb.ajaxurl,
            type: 'POST',
            contentType: false,
            processData: false,
            data: data,
            success: function(response) {
                if (response.error == true) {
                    Swal.fire({
                        icon: 'error',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                } else {
                    Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });

                }
                $("#loading").hide();
            }
        });

        return false;
        $("#loading").hide("slow");

        return false;
    });

    $(".sendmessage").submit(function(e) {
        event.preventDefault(e);
        $("#loading").show();
        var data = new FormData(this);
        var answer_form = $(this);
        if (!answer_form.find('select[name="receiver_id"]').val()) {
            if (!answer_form.find('input[name="receiver_id"]').val()) {

                Swal.fire({
                    icon: 'error',
                    title: "Gönderilecek Kullanıcıyı Seçiniz",
                    showConfirmButton: false,
                    timer: 1500
                });
                $("#loading").hide();
                return false;
            }

        }
        var message = answer_form.find('textarea[name="message"]').val();
        if (!message) {
            Swal.fire({
                icon: 'error',
                title: "Lütfen Mesaj Yazınız",
                showConfirmButton: false,
                timer: 1500
            });

            $("#loading").hide();
            return false;
        }
        if (answer_form.find('input[name="file"]').val()) {

            var file = answer_form.find('input[name="file"]')[0].files[0];

            data.delete("file");
            data.append("file", file);
            /*
			
			var file = $('input[type=file]')[0].files[0];
		  data.append("file", file);*/
        }
        $.ajax({
            url: sb.ajaxurl,
            type: 'POST',
            contentType: false,
            processData: false,
            data: data,
            success: function(response) {
                if (response.error == true) {
                    Swal.fire({
                        icon: 'error',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                } else {
                    Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
                $("#loading").hide();
            }
        });

        return false;
        $("#loading").hide("slow");
    });


    $(".message-answer").submit(function(e) {
        event.preventDefault(e);
        $("#loading").show();
        var data = new FormData(this);
        var formid = $(this).attr("id");
        var answer_form = $(this);
        if (!answer_form.find('input[name="receiver_id"]').val()) {
            Swal.fire({
                icon: 'success',
                title: "Gönderilecek Kullanıcıyı Seçiniz",
                showConfirmButton: false,
                timer: 1500
            });

            $("#loading").hide();
            return false;
        }
        var message = answer_form.find('textarea[name="message"]').val();
        if (!message) {
            Swal.fire({
                icon: 'success',
                title: "Lütfen Mesaj Yazınız",
                showConfirmButton: false,
                timer: 1500
            });

            $("#loading").hide();
            return false;
        }

        if (answer_form.find('input[name="file"]').val()) {

            var file = answer_form.find('input[name="file"]')[0].files[0];
            data.delete("file");

            data.append("file", file);

            /*
			
			var file = $('input[type=file]')[0].files[0];
		  data.append("file", file);*/
        }

        $.ajax({
            url: sb.ajaxurl,
            type: 'POST',
            contentType: false,
            processData: false,
            data: data,
            success: function(response) {
                if (response.error == true) {

                    Swal.fire({
                        icon: 'error',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                } else {
                    $("#" + formid + "status").html(response.message);;
                    Swal.fire({
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });

                }
                $("#loading").hide();
            }
        });

        return false;
        $("#loading").hide("slow");
    });
    $(".sendbuttonx").click(function() {
        event.preventDefault();
        $("#loading").toggle();



        var data = new FormData();
        data.append("action", "answermessage");
        var formid = $(this).attr("data-sendform");
        var answer_form = $("#" + formid).closest("form");
        var parent_id = 0;
        if (!answer_form.find('input[name="receiver_id"]').val()) {

            Swal.fire({
                icon: 'success',
                title: "Gönderilecek Kullanıcıyı Seçiniz",
                showConfirmButton: false,
                timer: 1500
            });

            $("#loading").hide();
            return false;
        }
        var receiver_id = answer_form.find('input[name="receiver_id"]').val();
        data.append("receiver_id", receiver_id);
        if (answer_form.find('input[name="parent_id"]').val()) {
            parent_id = answer_form.find('input[name="parent_id"]').val();
            data.append("parent_id", parent_id);
        }

        var message = answer_form.find('textarea[name="message"]').val();
        if (!message) {
            Swal.fire({
                icon: 'success',
                title: "Lütfen Mesaj Yazınız",
                showConfirmButton: false,
                timer: 1500
            });

            $("#loading").hide();
            return false;
        }
        data.append("message", message);
        if (answer_form.find('input[name="file"]').val()) {

            var file = answer_form.find('input[name="file"]')[0].files[0];
            data.delete("file");
            data.append("file", file);
            /*
			
			var file = $('input[type=file]')[0].files[0];
		  data.append("file", file);*/
        }







        $.ajax({
            url: sb.ajaxurl,
            type: 'POST',
            contentType: false,
            processData: false,
            data: data,
            success: function(response) {
                if (response.error == true) {
                    Swal.fire({
                        icon: 'error',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                } else {
                    $("#" + formid + "status").html(response.message);;

                }

            }
        });
        $("#loading").hide();
        return false;
    });

    $("#uploadImage").click(function() {
        var totalimage = $(".upload-item").length;;
        if (totalimage > 3) {
            Swal.fire({
                icon: 'success',
                title: "en fazla 4 resim yükleyebilirsiniz",
                showConfirmButton: false,
                timer: 1500
            });

            return false;
        }
    });

});
// Start upload preview image


var $uploadCrop,
    tempFilename,
    rawImg,
    imageId;

function readFile(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('.upload-cover').addClass('ready');
            $('.upload-logo').addClass('ready');
            $('#cropImagePop').modal('show');
            rawImg = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        swal("Sorry - you're browser doesn't support the FileReader API");
    }
}

$uploadCrop = $('#upload-cover').croppie({
    viewport: {
        width: 250,
        height: 50,
    },
    enforceBoundary: false,
    enableExif: true
});

$('#cropImagePop').on('shown.bs.modal', function() {
    // alert('Shown pop');
    $uploadCrop.croppie('bind', {
        url: rawImg
    }).then(function() {
        console.log('jQuery bind complete');
    });
});

$('.item-img').on('change', function() {

    $(".cabinet").removeClass("d-none");;
    imageId = $(this).data('id');
    tempFilename = $(this).val();
    $('#cancelCropBtn').data('id', imageId);
    readFile(this);
});
$('#cropImageBtn').on('click', function(ev) {
    $(".cabinet").removeClass("d-none");;
    $uploadCrop.croppie('result', {
        type: 'base64',
        format: 'jpeg',
        backgroundColor: '#fff',
        size: { width: 1144, height: 300 }
    }).then(function(resp) {
        $('#item-img-output').attr('src', resp);
        $('#coverbase64').attr('value', resp);
        $('#cropImagePop').modal('hide');
    });
});
// End upload preview image

var $uploadCropLogo,
    tempFilename,
    rawImg,
    imageId;

function readFileLogo(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('.upload-logo').addClass('ready');
            $('#cropImagePopLogo').modal('show');
            rawImg = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        swal("Sorry - you're browser doesn't support the FileReader API");
    }
}

$uploadCropLogo = $('#upload-logo').croppie({
    viewport: {
        width: 250,
        height: 250,
    },
    enforceBoundary: false,
    enableExif: true
});

$('#cropImagePopLogo').on('shown.bs.modal', function() {
    $uploadCropLogo.croppie('bind', {
        url: rawImg
    }).then(function() {
        console.log('jQuery bind complete');
    });
});

$('.item-img-logo').on('change', function() {

    $(".cabinetlogo").removeClass("d-none");;
    imageId = $(this).data('id');
    tempFilename = $(this).val();
    //$('#cancelCropBtn').data('id', imageId); 
    readFileLogo(this);
});
$('#cropImageBtnLogo').on('click', function(ev) {
    $(".cabinetlogo").removeClass("d-none");;
    $uploadCropLogo.croppie('result', {
        type: 'base64',
        format: 'jpeg',
        backgroundColor: '#fff',
        size: { width: 138, height: 138 }
    }).then(function(resp) {
        $('#item-img-output-logo').attr('src', resp);
        $('#logobase64').attr('value', resp);
        $('#cropImagePopLogo').modal('hide');
    });
});


$("#paroladegistir").submit(function(e) {
    event.preventDefault(e);
    var formdata = new FormData(this);


    $('#paroladegistir *').prop('disabled', true);

    $.ajax({
        url: sb.ajaxurl,
        type: 'POST',
        contentType: false,
        processData: false,
        data: formdata,
        success: function(response) {
            if (response.error == false) {
                $("#loading").hide();

                Swal.fire({
                    title: 'Doğrulama Kodunu Giriniz',
                    input: 'text',
                    inputAttributes: {
                        autocapitalize: 'off'
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Doğrula',
                    cancelButtonText: 'İptal Et',
                    showLoaderOnConfirm: true,
                    preConfirm: (login) => {
                        return fetch(sb.ajaxurl + "?action=smsconfirmation&smscode=" + login)
                            .then(response => {
                                console.log(response);
                                if (!response.ok) {
                                    throw new Error(response.statusText)
                                }
                                return response.json()
                            })
                            .catch(error => {
                                Swal.showValidationMessage(
                                    "İşlem Hatası: ${error}"
                                )
                            })
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                }).then((result) => {

                    Swal.fire({
                        title: result.value.message
                    })

                });


            } else {

                Swal.fire({
                    icon: 'error',
                    title: response.message,
                    showConfirmButton: false,
                    timer: 1500
                });
                $('paroladegistir *').prop('disabled', false);
            }

            $("#loading").hide();

        }
    });






});


$(".attachdelete").click(function() {
    var dataid = $(this).attr("data-id");
    var formdata = new FormData();
    formdata.append("action", "deleteattachment");
    formdata.append("attachment_id", dataid);

    Swal.queue([{
        title: 'Emin Misiniz ?',
        confirmButtonText: 'Evet, Sil',
        text: 'Eğer Silerseniz Geri Döndüremezsiniz.',
        showLoaderOnConfirm: true,
        showCancelButton: true,

        cancelButtonText: 'Hayır, İptal Et',
        preConfirm: () => {
            return ($.ajax({
                url: sb.ajaxurl,
                type: 'POST',
                contentType: false,
                processData: false,
                data: formdata,
                success: function(response) {
                    if (response.error) {
                        Swal.fire({
                            icon: 'error',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        });
                    } else {
                        $("#attachment" + dataid).remove();
                        Swal.fire({
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        });

                    }
                }
            }));
        }
    }])
});

$(".postdelete").click(function() {
    var dataid = $(this).attr("data-id");
    var formdata = new FormData();
    formdata.append("action", "deletepost");
    formdata.append("post_id", dataid);

    Swal.queue([{
        title: 'Emin Misiniz ?',
        confirmButtonText: 'Evet, Sil',
        text: 'Eğer Silerseniz Geri Döndüremezsiniz.',
        showLoaderOnConfirm: true,
        showCancelButton: true,

        cancelButtonText: 'Hayır, İptal Et',
        preConfirm: () => {
            return ($.ajax({
                url: sb.ajaxurl,
                type: 'POST',
                contentType: false,
                processData: false,
                data: formdata,
                success: function(response) {
                    if (response.error) {

                        Swal.fire({
                            icon: 'error',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        });
                    } else {
                        $("#post" + dataid).remove();
                        Swal.fire({
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        });


                    }
                }
            }));
        }
    }])
});

$(".postdelete").click(function() {
    var dataid = $(this).attr("data-id");
    var formdata = new FormData();
    formdata.append("action", "deletepost");
    formdata.append("post_id", dataid);

    Swal.queue([{
        title: 'Emin Misiniz ?',
        confirmButtonText: 'Evet, Sil',
        text: 'Eğer Silerseniz Geri Döndüremezsiniz.',
        showLoaderOnConfirm: true,
        showCancelButton: true,

        cancelButtonText: 'Hayır, İptal Et',
        preConfirm: () => {
            return ($.ajax({
                url: sb.ajaxurl,
                type: 'POST',
                contentType: false,
                processData: false,
                data: formdata,
                success: function(response) {
                    if (response.error) {
                        Swal.fire({
                            icon: 'error',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        });
                    } else {
                        $("#post" + dataid).remove();
                        Swal.fire({
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        });


                    }
                }
            }));
        }
    }])
});


$(".sweetcik").click(function() {

    Swal.queue([{
        title: 'Emin Misiniz ?',
        confirmButtonText: 'Evet, Sil',
        text: 'Eğer Silerseniz Geri Döndüremezsiniz.',
        showLoaderOnConfirm: true,
        showCancelButton: true,

        cancelButtonText: 'Hayır, İptal Et',
        preConfirm: () => {
            return ($.ajax({
                url: sb.ajaxurl,
                type: 'POST',
                contentType: false,
                processData: false,
                data: formdata,
                success: function(response) {
                    if (response.error) {
                        Swal.fire({
                            icon: 'error',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        });
                    } else {
                        $("#post" + dataid).remove();
                        Swal.fire({
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        });


                    }
                }
            }));
        }
    }])
});