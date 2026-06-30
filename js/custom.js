$('.carousel-sync').on('slide.bs.carousel', function(ev) {
  var dir = ev.direction == 'right' ? 'prev' : 'next';
  $('.carousel-sync').not('.sliding').addClass('sliding').carousel(dir);
});
$('.carousel-sync').on('slid.bs.carousel', function(ev) {
  $('.carousel-sync').removeClass('sliding');
  var to_slide = $('#sliderText .carousel-item.active').attr('data-slide');
	$('.slider-text-dots>li').removeClass('active');
  $('.slider-text-dots>li[data-slide-to="' + to_slide + '"]').addClass('active');
  $('#sliderText .carousel-item').removeClass('active');
  $('#sliderText .carousel-item[data-slide="' + to_slide + '"]').addClass('active');
});


$('.searchbutton').on('click',function(){
  $('body').addClass('searchopen');
  $('.searchbox').slideDown();
  $('.overlay-search').fadeIn();
});
$('.overlay-search').on('click',function(){
  $('body').removeClass('searchopen');
  $('.searchbox').slideUp();
  $('.overlay-search').fadeOut();
});

$('.searchbutton').on('click',function(){
  $('body').addClass('searchopen');
  $('.searchbox').slideDown();
  $('.overlay-search').fadeIn();
});

function scrollTopFunction(){
  if ($(window).scrollTop() > 50) {
      $('header').addClass('fixed');
  }
  else {
      $('header').removeClass('fixed');
  }
}

$('.ref-slide').slick({
  slidesToShow: 5,
  slidesToScroll: 1,
  arrows : false, 
  dots : false,
  autoplay: true,
  autoplaySpeed: 2000,
  responsive: [
    {
      breakpoint: 992,
      settings: {
        slidesToShow: 4,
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
        slidesToShow: 2,
        slidesToScroll: 1
      }
    }
  ]
});
$('.last-new-slick').slick({
  slidesToShow: 1,
  slidesToScroll: 1,
  arrows : true, 
  prevArrow : $('.last-new-slick-prev'),
  nextArrow : $('.last-new-slick-next'),
  dots : false,
  autoplay: true,
  autoplaySpeed: 5000
});


$('.other-slide').slick({
  slidesToShow: 4,
  slidesToScroll: 1,
  arrows : true, 
  dots : false,
  prevArrow : $('.othersleft'),
  nextArrow : $('.othersright'),
  responsive: [
    {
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

$('.product-images .images').slick({
  slidesToShow: 1,
  slidesToScroll: 1,
  arrows : true, 
  dots : false,
  prevArrow : $('.leftbutton'),
  nextArrow : $('.rightbutton')
});

function boxFunc(){
  $('.box').each(function(){
      $(this).css('height', $(this).width()+'px');
  });
}
$(function(){
    $('.carousel').carousel();
    scrollTopFunction();
    $(window).scroll(function(){
      scrollTopFunction();
    });
    boxFunc();
    $( window ).resize(function() {
        boxFunc();
    });
});

$('.navigate-open').on('click', function(e){
  e.preventDefault();
  e.stopPropagation();
  $('.page-wrapper').toggleClass('active-page-wrap-transform');
  $('body').addClass('mobile-menu-has-open');
  $('.mobile-category-menu').addClass('active-mobil-content');
  $('.mobile-wrap-fixed').addClass('active-content');
  $('html').css('overflow','hidden');
  $(document).on('click', function closeMenu(e) {
      if ($('.mobile-category-menu').has(e.target).length === 0) {
        $('.page-wrapper').removeClass('active-page-wrap-transform');
        $('body').removeClass('mobile-menu-has-open');
        $('.mobile-category-menu').removeClass('active-mobil-content');
        $('.mobile-wrap-fixed').removeClass('active-content');
        $('.mobile-catagory-menu-wrapper .category-sub-menu').removeClass('active-sub-menu');
        $('html').removeAttr('style');
      } else {
          $(document).on('click', closeMenu);
      }
  });
});

$(window).on('load', function(){
  $('.atalay-loading').fadeOut(250,function(){
    $(this).delay(250).remove();
  });
});

$('.allcategories').on('change', function(){
  if($(this).val()!=""){
    window.location.href = $(this).val();
  }
});


$('.formgonder').on('click',function(e){
  e.preventDefault();
  e.stopPropagation();
  var formid = $(this).data('form');
  $.ajax({
    url : '/atalay/formgonder.php',
    data : 'form_id='+formid,
    type : 'POST',
    success : function(){
        $('#formModal .modal-body').html('<iframe id="iframeform" width="100%" border="0" height="100%" style="border:0; min-height:600px;" src="/atalay/form.php" />');
        $('#formModal').modal('show');
    }
  });
});

$('#formModal').on('hidden.bs.modal', function (e) {
    $('#formModal .modal-body').html('');
});

function formGonder(formid) {
   var form = $('#'+formid);
   var url = $('#'+formid).data('url');
   var thanks = $('#'+formid).data('thanks');
   $.ajax({
    url : url,
    data : form.serialize(),
    type : 'POST',
    success : function(cevap){
        if(cevap=="") {
            parent.location.href = thanks;
        }
        $('#formReturn').html(cevap);
    }
  });
}

function bulten(){
  var mail = $('#bultenmail').val();
  var adsoyad = $('#bultenadsoyad').val();
  var url = $('#bultenmail_url').val();
  $.ajax({
    type : 'POST',
    data : 'email='+mail+'&adsoyad='+adsoyad,
    url : url,
    success : function(rdata){
      item = JSON.parse(rdata);
      swal("", item.message, item.status);
      if(item.status=="success") {
        $('#bultenmail').val("");
      }
    }
  });
}

function circleHeight(){
  $('.circles .circle .inner').each(function(){
      var width = $(this).innerWidth();
      $(this).css('height', width+'px');
  });
}
$(function(){
  circleHeight();
  $( window ).resize(function() {
      circleHeight();
  });
});