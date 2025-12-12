jQuery(function ($) {

  const featureBoxs = document.querySelectorAll(".srv-apart-sec .feature-box");

  featureBoxs.forEach((item) => {
    const clampElements = item.querySelectorAll(".srv-apart-para");
    clampElements.forEach((el) => {
      const fullText = el.textContent.trim();
      const words = fullText.split(/\s+/);
      const clampedText =
        words.slice(0, 11).join(" ") + (words.length > 10 ? "..." : "");

      el.textContent = clampedText;

      item.addEventListener("mouseenter", () => {
        el.textContent = fullText;
      });

      item.addEventListener("mouseleave", () => {
        el.textContent = clampedText;
      });
    });
  });

  // Toggle Side Menu
  function toggleSideMenu() {
    $('.nav_sec').toggleClass('slidein');
    if (!$('.nav_sec .cls-btn').length) {
      $('.nav_sec').prepend('<div class="cls-btn"></div>');
    }
    $('.cls-btn').on('click', function () {
      $('.nav_sec').removeClass('slidein');
    });
  }
  $('.toggle-menu').on('click', toggleSideMenu);

  // Toggle Submenu
  $('.nav_sec ul > li > ul').parent().prepend('<i class="arw-nav"></i>');
  $('.arw-nav').on('click', function () {
    const $submenu = $(this).siblings('ul');
    $submenu.slideToggle();
    $(this).toggleClass('actv').parent().siblings().find('.arw-nav').removeClass('actv');
    $(this).parent().siblings().find('ul').slideUp();
  });

  // Sticky Header on Scroll
  $(window).on('scroll', function () {
    const scroll = $(this).scrollTop();
    if (scroll >= 50) {
      $('.header').addClass('sticky');
    } else {
      $('.header').removeClass('sticky');
    }
  });


  // back to top start
  $(window).scroll(function () {
    if ($(this).scrollTop() > 100) {
      $('#back-to-top').fadeIn();
    } else {
      $('#back-to-top').fadeOut();
    }
  });
  $('#back-to-top').click(function () {
    $('html, body').animate({ scrollTop: 0 }, 800);
    return false;
  });
    // back to top end

  $('.feature-slider').slick({
    dots: false,
    infinite: true,
    autoplay:false,
    pauseOnHover:false,
    speed: 500,
    arrows:true,
    prevArrow:"<button type='button' class='slick-prev pull-left'><i class='fa-solid fa-arrow-left' aria-hidden='true'></i></button>",
    nextArrow:"<button type='button' class='slick-next pull-right'><i class='fa-solid fa-arrow-right' aria-hidden='true'></i></button>",
    slidesToShow: 3,
    slidesToScroll: 1,
    responsive: [
      {
        breakpoint: 991,
        settings: {
          slidesToShow: 2,
        },
      },
      {
        breakpoint: 620,
        settings: {
          slidesToShow: 1,
        },
      },
    ],
  });
  $('.product-slider').slick({
    dots: false,
    infinite: true,
    autoplay:false,
    pauseOnHover:false,
    speed: 500,
    arrows:true,
    prevArrow:"<button type='button' class='slick-prev pull-left'><i class='fa-solid fa-arrow-left' aria-hidden='true'></i></button>",
    nextArrow:"<button type='button' class='slick-next pull-right'><i class='fa-solid fa-arrow-right' aria-hidden='true'></i></button>",
    slidesToShow: 3,
    slidesToScroll: 1,
    responsive: [
      {
        breakpoint: 991,
        settings: {
          slidesToShow: 2,
        },
      },
      {
        breakpoint: 767,
        settings: {
          slidesToShow: 1,
        },
      },
    ],
  });

  $('.service-slider').slick({
    dots: false,
    infinite: true,
    autoplay:false,
    pauseOnHover:false,
    speed: 500,
    arrows:true,
    prevArrow:"<button type='button' class='slick-prev pull-left'><i class='fa-solid fa-arrow-left' aria-hidden='true'></i></button>",
    nextArrow:"<button type='button' class='slick-next pull-right'><i class='fa-solid fa-arrow-right' aria-hidden='true'></i></button>",
    slidesToShow: 3,
    slidesToScroll: 1,
    responsive: [
      {
        breakpoint: 1080,
        settings: {
          slidesToShow: 2,
        },
      },
      {
        breakpoint: 767,
        settings: {
          slidesToShow: 1,
        },
      },
    ],
  });

  function updateArrowPosition() {
    var windowWidth = $(window).width();
    var $arrowHolder = $('.arw-dot-holder');
    var $prevArrow = $('.slick-prev');
    var $nextArrow = $('.slick-next');

    if (windowWidth <= 1199.98) {
      // Move arrows inside .arw-dot-holder
      if (!$arrowHolder.find('.slick-prev').length) {
        $arrowHolder.append($prevArrow);
      }
      if (!$arrowHolder.find('.slick-next').length) {
        $arrowHolder.append($nextArrow);
      }
    } else {
      // Move arrows outside .arw-dot-holder (after the holder)
      if ($arrowHolder.find('.slick-prev').length) {
        $arrowHolder.after($prevArrow);
      }
      if ($arrowHolder.find('.slick-next').length) {
        $arrowHolder.after($nextArrow);
      }
    }
  }

  $(document).ready(function () {
    updateArrowPosition(); // Run on load
    $(window).resize(updateArrowPosition); // Run on resize
  });
 
///////// (same all slider height) ///////////////

var maxHeightb = 0;
$('.feature-box').each(function() {
    var currentHeightb = $(this).outerHeight();
    console.log("currentHeight :", currentHeightb)
    if (currentHeightb > maxHeightb) {
        maxHeightb = currentHeightb;
    }
});
console.log('feature-box:', maxHeightb);
$('.feature-box').css('height', maxHeightb + 'px');

// ////////////////

if ($(window).width() <= 1080.98) {
  var maxHeighta = 0;
  $('.curve-box').each(function() {
    var currentHeighta = $(this).outerHeight();
    console.log("currentHeight :", currentHeighta);
    
    // Update maxHeight if currentHeight is greater
    if (currentHeighta > maxHeighta) {
      maxHeighta = currentHeighta;
    }
  });

  $('.curve-box').css('height', maxHeighta + 'px');
} else {
  // Reset height if window is larger than 1080px
  $('.curve-box').css('height', '');
}

////////////////// custom file type jQuery start
$('.upload-btn, .file-name').on('click', function (e) {
  e.preventDefault(); // Prevent form submission or page reload
  $('#cv-upload').click();
});

$('#cv-upload').on('change', function () {
  const file = this.files[0];
  if (file) {
    if (file.size > 2 * 1024 * 1024) {
      alert("File size exceeds 2MB!");
      this.value = '';
      $('.file-name').text("No File Chosen");
    } else {
      $('.file-name').text(file.name);
    }
  } else {
    $('.file-name').text("No File Chosen");
  }
});
////////////////// custom file type jQuery end

////////////////////////////// Accordion Start

// $(".custom_accordion").on("click", ".acc_heading", function() {
//   const $repeat = $(this).closest('.ac-repeat');

//   $(this).toggleClass("active").next().slideToggle();
//   $(".acc_contents").not($(this).next()).slideUp(300);
//   $repeat.siblings().find('.acc_heading').removeClass("active");
//   $repeat.toggleClass("open").siblings().removeClass("open");
// });

////////////////////////////// Accordion End

});


