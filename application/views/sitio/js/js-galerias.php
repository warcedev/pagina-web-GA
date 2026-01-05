
<script>

    $(function(){
        // if($(".portfolio-slider").length > 0){
        //     $(".portfolio-slider").flexslider({
        //         animation: "slide",
        //         direction: "horizontal",
        //         slideshowSpeed: 3000,
        //         // start: function () {
        //         //     imagesLoaded($(".container"), function () {
        //         //         setTimeout(function () {
        //         //             $(".portfolio-filter li:eq(0) a").trigger("click");
        //         //         }, 500);
        //         //     });
        //         // }
        //     });
        // }

        $(".portfolio-slider, .portfolio-slider-alt").each(function () { // the containers for all your galleries
            let _items = $(this).find("li > a");
            let items = [];
            for (let i = 0; i < _items.length; i++) {
                items.push({src: $(_items[i]).attr("href"), title: $(_items[i]).attr("title")});
            }
            $(this).parent().find(".action-btn").magnificPopup({
                items: items,
                type: "image",
                gallery: {
                    enabled: true
                }
            });
            $(this).parent().find(".portfolio-description").magnificPopup({
                items: items,
                type: "image",
                gallery: {
                    enabled: true
                }
            });
        });


    });

</script>