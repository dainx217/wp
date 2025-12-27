;(function($, w){
  'use strict';

  function setBgSrc($scope){
    $scope.find('[data-bg-src]').each(function(){
      var $el = $(this);
      var src = $el.attr('data-bg-src');
      if (src) {
        $el.css('background-image', 'url(' + src + ')');
      }
    });
  }

  function initSlick($scope){
    if (typeof $.fn.slick !== 'function') return;
    $scope.find('.vs-carousel').each(function(){
      var $carousel = $(this);
      if ($carousel.hasClass('slick-initialized')) return;
      var opts = {
        slidesToShow: parseInt($carousel.data('slide-show')) || 1,
        arrows: String($carousel.data('arrows')) === 'true',
        autoplay: String($carousel.data('autoplay')) === 'true',
        dots: false,
        responsive: [
          { breakpoint: 1400, settings: { slidesToShow: parseInt($carousel.data('ml-slide-show')) || 1 } },
          { breakpoint: 1200, settings: { slidesToShow: parseInt($carousel.data('lg-slide-show')) || 1 } },
          { breakpoint: 992,  settings: { slidesToShow: parseInt($carousel.data('md-slide-show')) || 1 } },
          { breakpoint: 768,  settings: { slidesToShow: parseInt($carousel.data('sm-slide-show')) || 1 } }
        ]
      };
      $carousel.slick(opts);
    });
  }

  function initPopups($scope){
    if (typeof $.fn.magnificPopup !== 'function') return;
    $scope.find('.popup-video').magnificPopup({ type: 'iframe' });
    $scope.find('.popup-image').magnificPopup({ type: 'image', gallery: { enabled: true } });
  }

  function initWow(){
    if (typeof w.WOW === 'function') { try { new w.WOW().init(); } catch(e){} }
  }

  function dgInit($scope){
    setBgSrc($scope);
    initSlick($scope);
    initPopups($scope);
    initWow();
  }

  // Init on normal page load
  $(function(){ dgInit($(document)); });

  // Init inside Elementor editor preview
  w.addEventListener('elementor/frontend/init', function(){
    try {
      elementorFrontend.hooks.addAction('frontend/element_ready/global', function($scope){ dgInit($scope); });
    } catch(e){}
  });

})(jQuery, window);

