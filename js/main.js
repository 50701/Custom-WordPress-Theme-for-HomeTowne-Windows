jQuery(document).ready(function($) {
    
    // DropDown Menu ---------------------------------
    $(".dropdown-menu").hover(function () {
        $(".dropdown").toggleClass("fixed_hover");
    });


    $(".navbar-default .navbar-nav > li").hover(function () {
        $(".dropdown").removeClass("open");
    });
    
    
    // Window Page + Door Page ---------------------------------
    $(".navbar-toggle").click(function () {
        $(".hmt_window_style_wrapper").toggleClass("ws_section_mrgn");
        $(".hmt_Door_style_wrapper").toggleClass("ws_section_mrgn");
    });
    
    
    // WOW animation ---------------------------------
    new WOW().init();
    
    
    // Home Page Slider ---------------------------------
    $(".slider_content").nerveSlider({
        slideTransitionSpeed: 1000,
        slideTransitionEasing: "easeOutExpo",
        sliderWidth: "1920px",
		sliderHeight: "680px",
		sliderResizable: true,
        showPause: false,
        showDots: false,
        sliderAutoPlay: true
        });
    
    
    // Home Page carousel brands ---------------------------------
    $('.hmt_carousel_brands').owlCarousel({
        loop: true,
        margin: 25,
        autoplay: true,
        dots: false,
        nav: true,
        navText: 
        [
            "<span class='glyphicon glyphicon-menu-left' aria-hidden='true' style='font-size: 32px; color: #f8f8f8;'></span>",
            "<span class='glyphicon glyphicon-menu-right' aria-hidden='true' style='font-size: 32px; color: #f8f8f8;'></span>"
        ],
        responsiveRefreshRate: 1,
        responsive: {
            0: {
                items: 1
            },
            600: {
                items: 2
            },
            780: {
                items: 3
            },
            1000: {
                items: 3
            }
        }
    });
    
    
    // Home Page carousel testimonials ---------------------------------
    $('.hmt_carousel_testimonials').owlCarousel({
        loop: true,
        margin: 44,
        autoplay: true,
        responsive: {
            0: {
                items: 1
            },
            600: {
                items: 2
            },
            1000: {
                items: 3
            }
        }
    });
    
    
    //fancybox initiate  ---------------------------------
    $('.fancybox').fancybox();
    
    
    //Isotope Configure  ---------------------------------
    var $container = $('.sorting_elements_wrapper');
    
    $container.imagesLoaded( function(){
        $container.isotope({
            filter: '*',
            animationOptions: {
                duration: 750,
                easing: 'linear',
                queue: false
            }
        });
    });
    
    $('.sorting_btns li').click(function(){
        $('.sorting_btns .current').removeClass('current');
        $(this).addClass('current');
 
        var selector = $(this).attr('data-filter');
        $container.isotope({
            filter: selector,
            animationOptions: {
                duration: 750,
                easing: 'linear',
                queue: false
            }
         });
         return false;
    }); 
    
    
    
    //Smooth Scroll effect in Window style template ---------------------------------
    $('.WVF_btn').smoothScroll();
    
    //Back To Top ---------------------------------
    // browser window scroll (in pixels) after which the "back to top" link is shown
	var offset = 300,
		//browser window scroll (in pixels) after which the "back to top" link opacity is reduced
		offset_opacity = 1200,
		//duration of the top scrolling animation (in ms)
		scroll_top_duration = 700,
		//grab the "back to top" link
		$back_to_top = $('.cd-top');

	//hide or show the "back to top" link
	$(window).scroll(function(){
		( $(this).scrollTop() > offset ) ? $back_to_top.addClass('cd-is-visible') : $back_to_top.removeClass('cd-is-visible cd-fade-out');
		if( $(this).scrollTop() > offset_opacity ) { 
			$back_to_top.addClass('cd-fade-out');
		}
	});

	//smooth scroll to top
	$back_to_top.on('click', function(event){
		event.preventDefault();
		$('body,html').animate({
			scrollTop: 0 ,
		 	}, scroll_top_duration
		);
	});
    
    
    // Home Page + Contact Page Google Map ---------------------------------
    function initialize() {
        var hmt_marker_pos = new google.maps.LatLng( php_vars.latitude, php_vars.longitude );
        var mapProp = {
            center: hmt_marker_pos,
            zoom: 5,
            disableDefaultUI: true,
            scrollwheel: false,
            mapTypeId: google.maps.MapTypeId.ROADMAP
        };

        var map = new google.maps.Map(document.getElementById("hmt_map"), mapProp);

        var contentString = '<div id="content">'+
            '<div id="siteNotice">'+
            '</div>'+
            '<h4 id="firstHeading" class="firstHeading">' + php_vars.header + '</h4>'+
            '<div id="bodyContent">'+
            '<p>' + php_vars.info + '</p>'+
            '</div>'+
            '</div>';

        var infowindow = new google.maps.InfoWindow({
            content: contentString,
            maxWidth: 264
        });

        var marker = new google.maps.Marker({
            position: hmt_marker_pos,
            map: map,
            title: 'HomeTowne Windows and Doors'
        });
        
        marker.addListener('click', function() {
          infowindow.open(map, marker);
        });

    }
    google.maps.event.addDomListener(window, 'load', initialize);
    
  
});