$('.slick-move-1').slick({
    slidesToShow: 4,
    slidesToScroll: 1,
    arrows: true,
    dots: false,
    autoplay: true,
    prevArrow: $('.slick-left'),
    nextArrow: $('.slick-right'),
    autoplaySpeed: 2000,
    responsive: [{
            breakpoint: 992,
            settings: {
                slidesToShow: 3,
                slidesToScroll: 1
            }
        },
        {
            breakpoint: 768,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 1
            }
        },
        {
            breakpoint: 576,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 1
            }
        }
    ]
});


$('.slick-move-2').slick({
    slidesToShow: 2,
    slidesToScroll: 1,
    arrows: true,
    dots: false,
    autoplay: true,
    prevArrow: $('.slick-left-2'),
    nextArrow: $('.slick-right-2'),
    autoplaySpeed: 2000,
    responsive: [{
            breakpoint: 992,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 1
            }
        },
        {
            breakpoint: 768,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 1
            }
        },
        {
            breakpoint: 576,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1
            }
        }
    ]
});



$('.slick-move-3').slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    arrows: true,
    dots: false,
    autoplay: true,
    prevArrow: $('.slick-left-3'),
    nextArrow: $('.slick-right-3'),
    autoplaySpeed: 342000,
    responsive: [{
            breakpoint: 992,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1
            }
        },
        {
            breakpoint: 768,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1
            }
        },
        {
            breakpoint: 576,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1
            }
        }
    ]
});
// Slıck codes here Arda 
$('.slick-move-4').slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    arrows: true,
    dots: false,
    autoplay: true,
    prevArrow: $('.slick-left-4'),
    nextArrow: $('.slick-right-4'),
    autoplaySpeed: 2000,
    responsive: [{
            breakpoint: 992,
            settings: {
                slidesToShow: 3,
                slidesToScroll: 1
            }
        },
        {
            breakpoint: 768,
            settings: {
                slidesToShow: 3,
                slidesToScroll: 1
            }
        },
        {
            breakpoint: 576,
            settings: {
                slidesToShow: 3,
                slidesToScroll: 1
            }
        }
    ]
});



$('.navigate-open').on('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    $('.page-wrapper').toggleClass('active-page-wrap-transform');
    $('body').addClass('mobile-menu-has-open');
    $('.mobile-category-menu').addClass('active-mobil-content');
    $('.mobile-wrap-fixed').addClass('active-content');
    $('html').css('overflow', 'hidden');
});


function show() {
    document.getElementById('close').style.display = ''; //shows the X button when text is entered;
}

function clean() {
    document.getElementById('close').style.display = 'none'; //hides the X button
    document.getElementById('text').value = ""; //clears the field
}


// $('.flexdatalist').flexdatalist({
// 	toggleSelected: true,
// 	minLength: 2,
// 	valueProperty: 'id',
// 	selectionRequired: true,
// 	visibleProperties: ["name", "capital", "continent"],
// 	searchIn: 'name',
// 	data: 'countries.json'
// }); 
//  For gallery chance 



$(document).ready(function() {
    $('.selectpicker').selectpicker({ language: 'TR' });

});



function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function(e) {
            $('#blah')
                .attr('src', e.target.result);
        };

        reader.readAsDataURL(input.files[0]);
    }
}


// burası tıklandıgı zaman transiton sekılde kaymasını saglıyor
var $root = $('html, body');
$('a[href^="#"]').click(function() {
    var href = $.attr(this, 'href');
    $(href).show();
    $root.animate({
        scrollTop: $(href).offset().top
    }, 500, function() {
        window.location.hash = href;
    });

    return false;
});




$(document).ready(function() {
    $(".detail-image-popup-gallery").slick({
        dots: false,
        arrows: false,
        autoplay: false,
        draggable: false,
        infinite: false
    });

    $('.detail-image-thumb-gallery li a').on('click', function() {
        var index = $(this).data('index');
        $('.detail-image-popup-gallery').slick('slickGoTo', index)
    });

    $('.detail-image-popup-gallery').magnificPopup({
        delegate: 'a',
        type: 'image',
        mainClass: 'mfp-fade',
        removalDelay: 160,
        preloader: false,
        fixedContentPos: false,
        gallery: {
            enabled: true
        }
    });
});



// $(document).ready(function(){
//     $("input").click(function(){
//         $(".urunleri-sirala-2-2").toggleClass("input-second-click-2-2");
//     });
// });



$(document).ready(function() {

    $("input.urunleri-sirala-2").focus(function() {
        $(this).addClass('input-second-click');
        $(this).parent().find('.for-product').addClass("drop-second-click");
    });



    $("input.urunleri-sirala-2").blur(function() {
        $(this).removeClass('input-second-click');
        $(this).parent().find('.for-product').removeClass("drop-second-click");
    });

});



$(':input').click(function() {
    $(this).removeAttr('disabled');
})


$(document).ready(function() {

    $("input.urunleri-sirala-2").focus(function() {
        $(this).addClass('input-second-click');
        $(this).parent().find('.for-product').addClass("drop-second-click");
    });

    $("input.urunleri-sirala-2").blur(function() {
        $(this).removeClass('input-second-click');
        $(this).parent().find('.for-product').removeClass("drop-second-click");
    });

});

// uye olun kısmında kı class ekleme yerı burası
$(document).ready(function() {
    var togglePointerId;
    $(".pointer").click(function() {
        togglePointerId = $(this).attr("id");
        $(".pointer").removeClass("toggledBorder svg-color-pink");
        $("#" + togglePointerId).toggleClass("toggledBorder svg-color-pink");
    });
});

// sayfam 3 lu baslık degıstırme yerı burası (genel bilgiler ıle baslayan)
$(document).ready(function() {
    var togglePointerId;
    $(".pointer-2").click(function() {
        togglePointerId = $(this).attr("id");
        $(".pointer-2").removeClass("GreenActive ToogleGreen-sayfam");
        $("#" + togglePointerId).toggleClass("GreenActive ToogleGreen-sayfam");
    });
});



$(document).ready(function() {
    var togglePointerId;
    $(".pointer-2").click(function(e) {
        e.preventDefault();
        togglePointerId = $(this).attr("id");
        $(".pointer-2").removeClass("toggledBorder-2");
        $("#" + togglePointerId).toggleClass("toggledBorder-2");
    });
});

$(document).ready(function() {
    var togglePointerId;
    $(".pointer").click(function() {
        togglePointerId = $(this).attr("id");
        $(".pointer").removeClass("toggledBorder svg-color-pink");
        $("#" + togglePointerId).toggleClass("toggledBorder svg-color-pink");
    });
});







// $(document).ready(function(){
// 	$("#hide").click(function(){
// 	  $(".urunlerım-aciklama").hide();
// 	}); 
//   });

//   $(document).ready(function(){
// 	$("#hide-2").click(function(){
// 	  $(".gizelenecek").hide();
// 	}); 
//   });


//  toogleclass dıv ıcersınde eger ekleen class varsa cıkarıyor yoksa classı eklıyor 
$(document).ready(function() {

    $(".service-aside-menu").click(function(event) {
        var asideMenuID = $(this).attr("id");
        $("#" + asideMenuID + " .aacordiyon-tasiyici").toggleClass("pembe");
        $("#" + asideMenuID + " .aacordiyon-tasiyici .chevron-burada").toggleClass("chevron-burada-ters");



    });
});
//   for upload img yeni ürün ekle page

const EL_browse = document.getElementById('browse');
const EL_preview = document.getElementById('preview');
var oldImgLength;
var cnt = 1;

const readImage = file => {
    if (!(/^image\/(png|jpe?g|gif)$/).test(file.type))
        return EL_preview.insertAdjacentHTML('beforeend', `Unsupported format ${file.type}: ${file.name}<br>`);

    const img = new Image();
    img.addEventListener('load', () => {
        EL_preview.appendChild(img);
        EL_preview.insertAdjacentHTML('beforeend', '');
        window.URL.revokeObjectURL(img.src); // Free some memory
        $('#preview').append('<button class="gizlen-2" id="hide-' + cnt + '"> <img src="https://susbirportal.com/wp-content/themes/susbir/images/svg/close.svg" alt=""> </button>');
        img.id = 'img' + cnt;
        cnt++;
    });
    img.src = window.URL.createObjectURL(file);
}

$(document).ready(function() {
    $(document).on('click', '.gizlen-2', function() {
        var lastCnt = $(this).attr('id').substring($(this).attr('id').length - 1, $(this).attr('id').length);
        $('#hide-' + lastCnt).hide();
        $('#img' + lastCnt).hide();
        if ($(this).parent().hasClass("upload-item")) {
            $(this).parent().remove();
        }
    })
})


var $huploadCrop;

function readFileUpload(input) {
    if (input.files && input.files[0]) {
        if (input.files[0].size < 111048576) {
            $('.crop-wrapper').show();
            var reader = new FileReader();
            reader.onload = function(e) {
                $('.crop-image').addClass('ready');
                $huploadCrop.croppie('bind', {
                    url: e.target.result
                }).then(function() {
                    console.log('jQuery bind complete');
                });
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            alert("Dosya Boyutu Maximum 1MB Olmalıdır")
        }
    } else {
        swal("Sorry - you're browser doesn't support the FileReader API");
    }
}
$huploadCrop = $('#crop-image').croppie({
    viewport: {
        width: 175,
        height: 175,
    },
    enableExif: false,
    enableOrientation: true,
    enforceBoundary: false,
});

$(".rotateimg").click(function() {
    $huploadCrop.croppie('rotate', parseInt($(this).data('deg')));
});

$('#uploadImage').on('change', function() { readFileUpload(this); });
$('.js-crop-image-btn').on('click', function(ev) {
    $huploadCrop.croppie('result', {
        type: 'canvas',
        type: 'base64',
        format: 'jpeg',
        size: { width: 600, height: 600 }
    }).then(function(resp) {
        $('#upload-image-wrapper').append('<div class="upload-item"><img src="' + resp + '" /><button class="gizlen-2" id="hide"> <img src="https://susbirportal.com/wp-content/themes/susbir/images/svg/close.svg" alt=""> </button><input type="hidden" name="images[]" value="' + resp + '"/></div>')
        $('.crop-wrapper').hide();
    });
});


function displaySong1() {
    var p = document.getElementById("paragraph");
    p.style.display = "block";
}

function displaySong2() {
    var p = document.getElementById("paragraph-2");
    p.style.display = "block";
}

// 3lü baslık altında yesıl cızgı olan yer assagıda
// $(document).ready(function() { 
//     $("#sayfam-menu").click(function() {
//         $(".chance-menu").toggleClass(".active-green-line");
//     });
// });





// Silme butonu
$(document).ready(function() {
    $('#urunEkleUyariSil').click(function() {
        $('.urunlerım-aciklama').remove();
    });

    var selectPageUrl = $('#selectPageUrl');
    selectPageUrl.on("change", function() {
        var selectValue = $(this).val();
        location.href = selectValue;
    })

    // $('#alim-istek-table').DataTable({
    // 	"searching": false,
    // 	"paging": false,
    // 	"aaSorting": [],
    // });
    // $('.dataTables_length').addClass('bs-select');
    // var spanSorting = '<span class="arrow-datatable sort-datatable">&nbsp;&nbsp;&nbsp;</span>',
    // spanAsc = '<span class="arrow-datatable asc-datatable">&nbsp;&nbsp;&nbsp;</span>',
    // spanDesc = '<span class="arrow-datatable desc-datatable">&nbsp;&nbsp;&nbsp;</span>';

    // $(".dataTable").on('click', 'th', function() {
    // 	$(".dataTable thead th").each(function(i, th) {
    // 		$(th).find('.arrow-datatable').remove();
    // 		var html = $(th).html(),
    // 			cls = $(th).attr('class');
    // 		switch (cls) {
    // 			case 'sorting_asc' : 
    // 				$(th).html(html+spanAsc); break;
    // 			case 'sorting_desc' : 
    // 				$(th).html(html+spanDesc); break;
    // 			default : 
    // 				$(th).html(html+spanSorting); break;
    // 		}
    // 	});     
    // });
    // $(".dataTable th").first().click().click();

    var slideWrapper = $('.c-full-slider');
    slideWrapper.slick({
        infinite: true,
        rows: 0,
        arrows: false,
        dots: true,
        autoplay: true,
        speed: '1000',
        responsive: [{
            breakpoint: 1025,
            settings: {
                arrows: false,
                speed: '600',
            },
        }, ],
    });

    var $accordionItem = $('.js-trigger-accordion');
    var $accordionContent = $('.c-accordion__content');
    var $accordionTitle = $('.c-accordion__title');
    var $accordionIcon = $('.c-accordion__icon svg');

    $accordionItem.on('click', function(e) {
        $accordionItem.removeClass('js-active');
        $accordionTitle.removeClass('js-active');
        $accordionIcon.removeClass('js-active');
        $accordionContent.slideUp();
        $(this).next().is(':visible') || $(this).next().slideDown() && $(this).addClass('js-active') && $(this).find($accordionTitle).addClass('js-active') && $(this).find($accordionIcon).addClass('js-active'),
            e.stopPropagation();
    });

    $('.nav-menu-button').click(function(e) {
        $(this).toggleClass("js-open");
        $('.mobile-category-menu').toggleClass('active-mobil-content');
        $('.mobile-wrap-fixed').toggleClass('active-content');
        $('html').toggleClass('style');
        $('body').toggleClass('js-fixed');
    })

    var mobileMenuItem = $('.js-open-mobile-menu');
    mobileMenuItem.on('click', function(e) {
        if ($(this).next().length > 0) {
            e.preventDefault();
            $(this).next().slideToggle();
        }
    });

    $('.tab-link').click((e) => {
        const self = e.currentTarget;

        if ($(window).innerWidth() < 768) {
            if ($(self).data("ranking")) {

                if ($(self).data("ranking") >= 2) {
                    $(self).parent().parent().scrollLeft($(self).innerWidth() * $(self).index())
                } else {
                    $(self).parent().parent().scrollLeft(0)
                }
            } else {
                if ($(self).index() >= 1) {
                    $(self).parent().scrollLeft($(self).innerWidth() * $(self).index() - 20)
                } else {
                    $(self).parent().scrollLeft(0)
                }
            }
        }
    });
    $('.tab-image-content').click((e) => {
        const self = e.currentTarget;

        if ($(window).innerWidth() < 768) {
            if ($(self).data("ranking")) {

                if ($(self).data("ranking") >= 2) {
                    $(self).parent().parent().scrollLeft($(self).innerWidth() * $(self).index())
                } else {
                    $(self).parent().parent().scrollLeft(0)
                }
            } else {
                if ($(self).index() >= 1) {
                    $(self).parent().scrollLeft($(self).innerWidth() * $(self).index() - 20)
                } else {
                    $(self).parent().scrollLeft(0)
                }
            }
        }
    });
    var is_root = location.pathname == "/";
    if (is_root == true) {
        $('.logo-title').show();
    }
    const $mainSearchButton = $('.js-open-search-wrapper');
    const $mainSearchArea = $('.main-search-wrapper');
    const $closeSearchWrapper = $('#close-search-wrapper');
    const $findSearchInput = $('#js-find-main-search');
    const $mobileSearch = $('.mobile-search');

    $mainSearchButton.on('click', function(e) {
        e.preventDefault();
        $mainSearchArea.addClass('js-active');
    });
    $closeSearchWrapper.on('click', function(e) {
        e.preventDefault();
        $mainSearchArea.removeClass('js-active');
    });
    $findSearchInput.on('click', function(e) {
        e.preventDefault();
        const inputValue = $('#allsite-search').val();
        window.location = searchactionurl + `?s=${ inputValue }`;
    });
    $mobileSearch.bind('keyup', (event) => {
        const inputValue = $('.mobile-search').val();
        const keycode = (event.keyCode ? event.keyCode : event.which).toString();

        if (keycode === '13') {
            window.location = searchactionurl + `?s=${ inputValue }`;
        }
    });

    const realFileBtn = $(".real-file-area");

    if ($(".custom-button-area")) {
        $(".custom-button-area").on("click", function() {
            $(this).parent().find(realFileBtn).click();
            console.log($(this).parent().find(realFileBtn))
        });
        realFileBtn.on("change", function() {
            if ($(this).parent().find(realFileBtn).val()) {
                var filename = $(this).parent().find(realFileBtn).val();
                var lastIndex = filename.lastIndexOf("\\");
                $(this).parent().find(".custom-text-area").html(filename.substring(lastIndex + 1));
            } else {
                $(this).parent().find(".custom-text-area").html();
            }
        })
    }

});

$('.counter-section').scrollTop

$('html').scrollTop = $('.counter-section').scrollTop