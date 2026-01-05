$(function(){
    $(window).on( 'scroll', function(){
        let animatedNumbersOffset = $(".animated-numbers").offset();
        let scrollNumbers = 0;
        if(animatedNumbersOffset != undefined){
            scrollNumbers = $(".animated-numbers").offset().top - $("#mainNav").offset().top;
            if(scrollNumbers < 200){
                animateNumbers();
            }
        }

        if($("#mainNav").offset().top < 100){
            if(!$('#mainNav').hasClass('inner')){
                $("#mainNav .navbar-brand").removeClass('show');
                $("#mainNav").removeClass('goTop');
                $(".fixed-bottom button").removeClass("hide");
            }

        }else{
            if(!$('#mainNav').hasClass('inner')) {
                $("#mainNav .navbar-brand").addClass('show');
                $("#mainNav").addClass('goTop');
                $(".fixed-bottom button").addClass("hide");
            }
        }

        console.log('top:'+$("#mainNav").offset().top);

    });

    /*
    let fnCountUpCallback = function(){
        $('#ganador').text(obj.login);
        $('#comentario').text(obj.referencia);
        var modifier = Math.floor((Math.random() * 1000) + 100);
        lastID = obj.id-modifier;
    };

    let obj = $.parseJSON(data);
    let countUp = new CountUp('target-countup',lastID,obj.id,0,3,{
        useEasing: true,
        useGrouping: true,
        separator:'.',
        decimal:','
    });
    countUp.start(fnCountUpCallback);
    */

    let animateNumbers = function(){
        if($(".animated-numbers").length > 0){
            $(".animated-numbers").find("span").each(function (idx,elem) {
                let number = $(elem).data("number");
                let objID = $(elem).prop("id");
                let countUp = new CountUp(objID,0,number,0,3,{
                    useEasing: true,
                    useGrouping: true,
                    separator:'.',
                    decimal:','
                });
                countUp.start();
            });
        }
    };

});