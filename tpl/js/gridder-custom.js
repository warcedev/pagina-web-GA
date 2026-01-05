//$(document).ready(function () {
jQuery(document).ready(function ($) {
    // Call Gridder
    $('.gridder').gridderExpander({
        scroll: true,
        scrollOffset: 320,
        scrollTo: "panel",                  // panel or listitem
        animationSpeed: 400,
        animationEasing: "easeInOutExpo",
        showNav: false,                      // Show Navigation
        nextText: "Next",                   // Next button text
        prevText: "Previous",               // Previous button text
        closeText: "Close",                 // Close button text
        onStart: function(){
            //Gridder Inititialized
        },
        onContent: function(){
            //Gridder Content Loaded
        },
        onClosed: function(){
            //Gridder Closed
        }
    });
    /*
    // Call Gridder
    $('.gridder-1').gridderExpander({
        scroll: true,
        scrollOffset: 60,
        scrollTo: "panel",                  // panel or listitem
        animationSpeed: 700,
        animationEasing: "easeInOutExpo",
        showNav: false,                      // Show Navigation
        nextText: "Next",                   // Next button text
        prevText: "Previous",               // Previous button text
        closeText: "Close",                 // Close button text
        onStart: function(){
            //Gridder Inititialized
        },
        onContent: function(){
            //Gridder Content Loaded
            $(".carousel").carousel();
            //CAROUSEL-0
            $('#carousel-0').flexslider({
              animation: "slide",
              controlNav: false,
              animationLoop: false,
              slideshow: false,
              itemWidth: 210,
              itemMargin: 5,
              asNavFor: '#slider-0'
            });

            $('#slider-0').flexslider({
              animation: "slide",
              controlNav: false,
              animationLoop: false,
              slideshow: false,
              sync: "#carousel-0"
            });
            //CAROUSEL-1
            $('#carousel-1').flexslider({
              animation: "slide",
              controlNav: false,
              animationLoop: false,
              slideshow: false,
              itemWidth: 210,
              itemMargin: 5,
              asNavFor: '#slider-1'
            });

            $('#slider-1').flexslider({
              animation: "slide",
              controlNav: false,
              animationLoop: false,
              slideshow: false,
              sync: "#carousel-1"
            });
            //CAROUSEL-2
            $('#carousel-2').flexslider({
              animation: "slide",
              controlNav: false,
              animationLoop: false,
              slideshow: false,
              itemWidth: 210,
              itemMargin: 5,
              asNavFor: '#slider-2'
            });

            $('#slider-2').flexslider({
              animation: "slide",
              controlNav: false,
              animationLoop: false,
              slideshow: false,
              sync: "#carousel-2"
            });
            //CAROUSEL-3
            $('#carousel-3').flexslider({
              animation: "slide",
              controlNav: false,
              animationLoop: false,
              slideshow: false,
              itemWidth: 210,
              itemMargin: 5,
              asNavFor: '#slider-3'
            });

            $('#slider-3').flexslider({
              animation: "slide",
              controlNav: false,
              animationLoop: false,
              slideshow: false,
              sync: "#carousel-3"
            });
        },
        onClosed: function(){
            //Gridder Closed
        }
    });
    */
});

