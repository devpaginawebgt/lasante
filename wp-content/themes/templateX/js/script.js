jQuery(document).ready(function($) {
	
	$('.tituloPaisSelec').click(function(event) {
		$('.menuPaises').toggle(400);
	});
	
	var rellax = new Rellax('.rellax');
	$('.autoplay').slick({
	  slidesToShow: 4,
	  dots: true,
	  slidesToScroll: 1,
	  autoplay: true,
	  autoplaySpeed: 4000,
	  responsive: [
	    {
	      breakpoint: 575,
	      settings: {
	        arrows: false,
	        dots: false,
	        centerMode: true,
	        centerPadding: '40px',
	        slidesToShow: 1,
	        autoplaySpeed: 3000,
	      }
	    }
	  ]
	});

	$('.carousel').carousel({
  		interval: 6000
	})

});

