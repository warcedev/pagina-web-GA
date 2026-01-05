/**
 *  Themes: Velonic Admin theme
 *
 **/

! function($) {
    "use strict";

    /**
    Sidebar Module
    */
    var SideBar = function() {
        this.$body = $("body"),
        this.$sideBar = $('aside.left-panel'),
        this.$navbarToggle = $(".navbar-toggle"),
        this.$navbarItem = $("aside.left-panel nav.navigation > ul > li:has(ul) > a")
    };

    //initilizing 
    SideBar.prototype.init = function() {
        //on toggle side menu bar
        var $this = this;
        $(document).on('click', '.navbar-toggle', function () {
            $this.$sideBar.toggleClass('collapsed');
        }); 

        //on menu item clicking
        this.$navbarItem.click(function () {
            if ($this.$sideBar.hasClass('collapsed') == false || $(window).width() < 769) {
                $("aside.left-panel nav.navigation > ul > li > ul").slideUp(300);
                $("aside.left-panel nav.navigation > ul > li").removeClass('active');
                if (!$(this).next().is(":visible")) {
                    $(this).next().slideToggle(300, function () {
                        $("aside.left-panel:not(.collapsed)").getNiceScroll().resize();
                    });
                    $(this).closest('li').addClass('active');
                }
                return false;
            }
        });

        //adding nicescroll to sidebar
        if ($.isFunction($.fn.niceScroll)) {
            $("aside.left-panel:not(.collapsed)").niceScroll({
                cursorcolor: '#8e909a',
                cursorborder: '0px solid #fff',
                cursoropacitymax: '0.5',
                cursorborderradius: '0px'
            });
        }
    },

    //exposing the sidebar module
    $.SideBar = new SideBar, $.SideBar.Constructor = SideBar
    
}(window.jQuery),


//portlets
function($) {
    "use strict";

    /**
    Portlet Widget
    */
    var Portlet = function() {
        this.$body = $("body"),
        this.$portletIdentifier = ".portlet",
        this.$portletCloser = '.portlet a[data-toggle="remove"]',
        this.$portletRefresher = '.portlet a[data-toggle="reload"]'
    };

    //on init
    Portlet.prototype.init = function() {
        // Panel closest
        var $this = this;
        $(document).on("click",this.$portletCloser, function (ev) {
            ev.preventDefault();
            var $portlet = $(this).closest($this.$portletIdentifier);
                var $portlet_parent = $portlet.parent();
            $portlet.remove();
            if ($portlet_parent.children().length == 0) {
                $portlet_parent.remove();
            }
        });

        // Panel Reload
        $(document).on("click",this.$portletRefresher, function (ev) {
            ev.preventDefault();
            var $portlet = $(this).closest($this.$portletIdentifier);
            // This is just a simulation, nothing is going to be reloaded
            $portlet.append('<div class="panel-disabled"><div class="loader-1"></div></div>');
            var $pd = $portlet.find('.panel-disabled');
            setTimeout(function () {
                $pd.fadeOut('fast', function () {
                    $pd.remove();
                });
            }, 500 + 300 * (Math.random() * 5));
        });
    },
    //
    $.Portlet = new Portlet, $.Portlet.Constructor = Portlet
    
}(window.jQuery),
 

//main app module
function($) {
    "use strict";
    
    var VelonicApp = function() {
        this.VERSION = "1.0.0", 
        this.AUTHOR = "Coderthemes",
        this.SUPPORT = "coderthemes@gmail.com", 
        this.pageScrollElement = "html, body", 
        this.$body = $("body")
    };

    //initializing tooltip
    VelonicApp.prototype.initTooltipPlugin = function() {
        $.fn.tooltip && $('[data-toggle="tooltip"]').tooltip()
    }, 

    //initializing popover
    VelonicApp.prototype.initPopoverPlugin = function() {
        $.fn.popover && $('[data-toggle="popover"]').popover()
    }, 

    //initializing nicescroll
    VelonicApp.prototype.initNiceScrollPlugin = function() {
        //You can change the color of scroll bar here
        $.fn.niceScroll &&  $(".nicescroll").niceScroll({ cursorcolor: '#9d9ea5', cursorborderradius: '0px'});
    },

    //initializing knob
    VelonicApp.prototype.initKnob = function() {
        if ($(".knob").length > 0) {
            $(".knob").knob();
        }
    },
    
    //initilizing 
    VelonicApp.prototype.init = function() {
        this.initTooltipPlugin(),
        this.initPopoverPlugin(),
        this.initNiceScrollPlugin(),
        this.initKnob(),
        //creating side bar
        $.SideBar.init(),
        //creating portles
        $.Portlet.init();
    },

    $.VelonicApp = new VelonicApp, $.VelonicApp.Constructor = VelonicApp

}(window.jQuery),

//initializing main application module
function($) {
    "use strict";
    $.VelonicApp.init()
}(window.jQuery);


/* ==============================================
7.WOW plugin triggers animate.css on scroll
=============================================== */
var wow = new WOW(
    {
        boxClass: 'wow', // animated element css class (default is wow)
        animateClass: 'animated', // animation css class (default is animated)
        offset: 50, // distance to the element when triggering the animation (default is 0)
        mobile: false        // trigger animations on mobile devices (true is default)
    }
);
wow.init();

/* ==============================================
 8.Parametros de plugins
 =============================================== */

var previewFileIconSettings = {
    'doc': '<i class="fa fa-file-word-o text-primary"></i>',
    'xls': '<i class="fa fa-file-excel-o text-success"></i>',
    'ppt': '<i class="fa fa-file-powerpoint-o text-danger"></i>',
    'pdf': '<i class="fa fa-file-pdf-o text-danger"></i>',
    'zip': '<i class="fa fa-file-archive-o text-muted"></i>',
    'htm': '<i class="fa fa-file-code-o text-info"></i>',
    'txt': '<i class="fa fa-file-text-o text-info"></i>',
    'mov': '<i class="fa fa-file-movie-o text-warning"></i>',
    'mp3': '<i class="fa fa-file-audio-o text-warning"></i>',
    'jpg': '<i class="fa fa-file-photo-o text-danger"></i>',
    'gif': '<i class="fa fa-file-photo-o text-warning"></i>',
    'png': '<i class="fa fa-file-photo-o text-primary"></i>'
};

var previewFileExtSettings = {
    'doc': function(ext) { return ext.match(/(doc|docx)$/i); },
    'xls': function(ext) { return ext.match(/(xls|xlsx)$/i); },
    'ppt': function(ext) { return ext.match(/(ppt|pptx)$/i); },
    'zip': function(ext) { return ext.match(/(zip|rar|tar|gzip|gz|7z)$/i); },
    'htm': function(ext) { return ext.match(/(htm|html)$/i); },
    'txt': function(ext) { return ext.match(/(txt|ini|csv|java|php|js|css)$/i); },
    'mov': function(ext) { return ext.match(/(avi|mpg|mkv|mov|mp4|3gp|webm|wmv)$/i); },
    'mp3': function(ext) { return ext.match(/(mp3|wav)$/i); }
};

/* ==============================================
 9.Notificaciones
 =============================================== */

$(function(){

    "use strict";

    var response = true;

    function showNotification(pTitle,pText,pIcon,pUrl) {
        var notif = showWebNotification(pTitle, pText, pIcon, null, pUrl, 5000);
        // handle different events
        // notif.addEventListener("show", Notification_OnEvent);
        notif.addEventListener("click", Notification_OnEvent);
        notif.addEventListener("close", Notification_OnEvent);
    }

    function Notification_OnEvent(event) {
        var notif = event.currentTarget;
        switch(event.type){
            case 'click':
                window.open(notif.data);
                break;
        }
    }

    var timer;
    function notificationsChecker() {
        window.clearTimeout(timer);
        timer = window.setTimeout(function(){
            request()
        },10000);
    }

    function request(){
        if(response == true){
            response = false;
            $.ajax({
                type:"post",
                url:base_url+"cms/main/checkNotificaciones",
                success:function(data){
                    var serverData = $.parseJSON(data);
                    if(serverData.length > 0){
                        $.each(serverData,function(idx,item){
                            if(item.hash === uid){
                                showNotification(item.titulo,item.mensaje,item.icon,item.url,null,5000);
                            }
                        });
                    }
                    response = true;
                    notificationsChecker();
                }
            });
        }

    }
    notificationsChecker();

    $('.btn-abrir').on('click',function(e){
        var id = $(this).prop('id');
        $('#item-'+id).trigger('click');
    });

});

/* ==============================================
 10.Helpers
 =============================================== */
/***********************************************
 * MTD: Metodo encargado de cargar selects
 *      con datos dinámicos
 ***********************************************/

numeral.language('es');

var populateSelect = function(obj, data, value) {
    var selected = "";
    //obj.append('<option value="0">Seleccione un valor</option>');
    $.each(data, function (idx, item) {
        selected = (item.value == value)?"selected=\"selected\"":"";
        obj.append('<option value="' + item.value + '" '+selected+' >' + item.option + '</option>');
    });
    obj.trigger('change');
}

var setFloatValue = function(number){
    var f = number;
    f = Math.floor(f * 100) / 100;
    return f;
};

var setFloatPres = function (presicion) {
    var res = '';
    if (presicion > 0) {
        res = '0,0.';
        for (var i = 0; i < presicion; i++) {
            res =res+'0';
        }
    } else {
        res = '0,0';
    }
    return res;
};

var setDecimalFormat = function(value,precision) {
    var vPre = (typeof precision !== 'undefined') ? precision : 1;
    var output = 0;
    var data = [];
    var aux = [];
    output = $.trim(value);
    data = output.split('.');
    aux = data[0].split(',');
    if(aux.length > 1){
        data[0] = data[0].replace(',','.');
    }else{
        data[0] = numeral(data[0]).format('0,0');
    }
    output  = data.join(',');
    return output;
}

var unFormatDecimal = function(value){
    return numeral().unformat(value);
}

var evtInputModal = function(event){
    var inputValue  = parseInt($(event.target).val());
    var minValue    = parseInt($(event.target).prop('min'));
    var maxValue    = parseInt($(event.target).prop('max'));
    if(inputValue < minValue){
        $(event.target).val(minValue);
    }else if(inputValue > maxValue){
        $(event.target).val(maxValue);
    }else if(!inputValue){
        $(event.target).val(minValue);
    }
};

var hasValue = function(elem) {
    return !!$.trim($(elem).val());
}

var generateInlineAlert = function(vType,message){
    var icon = 'fa';
    var result = '';
    switch(vType){
        case 'danger'   : icon+=' fa-exclamation-triangle'; break;
        case 'warning'  : icon+=' fa-exclamation-triangle'; break;
        case 'success'  : icon+=' fa-thumbs-up'; break;
        
    }
    result = '<div class="alert alert-'+vType+'"><span class="'+icon+'"></span> '+message+'</div>';
    return result; 
}

var roundNumber = function(number, decimals) {
    var newnumber = new Number(number+'').toFixed(parseInt(decimals));
    return parseFloat(newnumber);
}

var deltaDate = function(input, days, months, years) {
    var date = new Date(input);
    date.setDate(date.getDate() - days);
    date.setMonth(date.getMonth() - months);
    date.setFullYear(date.getFullYear() - years);
    return date;
};

var showAlert = function(title,msg,duration,type){
    var strType = "warning";
    switch(type){
        case 1: strType = "success"; break;
        case 2: strType = "warning"; break;
        case 3: strType = "danger"; break;
    }
    swal({
        title: title,
        html: msg,
        timer: duration,
        type: strType,
        showConfirmButton: false
    }).catch(swal.noop);
};