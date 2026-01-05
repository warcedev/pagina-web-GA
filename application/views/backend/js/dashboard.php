<script language="javascript">
    <?php if($this->session->flashdata('tipo')){ ?>
        swal({
            title: "",
            html: '<?=trim($this->session->flashdata('msg'))?>',
            timer: 10000,
            type: '<?=($this->session->flashdata('tipo') == 1) ? "warning" : "success"?>',
            showConfirmButton: false
        }).catch(swal.noop);
    <?php } ?>
    jQuery(document).ready(function ($) {

        /************************
         * BOX MENSAJE
         ************************/

        $(function () {
            $('.summernote').summernote({
                height: 200,                 // set editor height
                minHeight: null,             // set minimum height of editor
                maxHeight: null,             // set maximum height of editor
                focus: true,                // set focus to editable area after initializing summernote
            });
            $("#to").select2({
                ajax: {
                    url: "<?=base_url()?>cms/main/getContacts",
                    dataType: 'json',
                    method: 'post',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term, // search term
                        };
                    },
                    processResults: function (data, params) {
                        return {
                            results: $.map(data.items, function (item) {
                                var id = item.id;
                                if (item.dpto) {
                                    id = item.dpto
                                }
                                ;
                                return {
                                    text: item.nombre,
                                    id: id
                                }
                            })

                        };
                    },
                    cache: true
                },
                escapeMarkup: function (markup) {
                    return markup;
                }, // let our custom formatter work
                minimumInputLength: 1,
                width: '100%',
                language: "es",
                <?php if(isset($modulos_usuario) > 0): ?>
                tags: true
                <?php endif; ?>
            });
            $("#integrantes").select2({
                ajax: {
                    url: "<?=base_url()?>cms/main/getIntegrantes",
                    dataType: 'json',
                    method: 'post',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term, // search term
                        };
                    },
                    processResults: function (data, params) {
                        return {
                            results: $.map(data.items, function (item) {
                                var id = item.id;
                                if (item.dpto) {
                                    id = item.dpto
                                }
                                ;
                                return {
                                    text: item.nombre,
                                    id: id
                                }
                            })

                        };
                    },
                    cache: true
                },
                escapeMarkup: function (markup) {
                    return markup;
                }, // let our custom formatter work
                minimumInputLength: 1,
                width: '100%',
                language: "es",
                <?php if(isset($modulos_usuario) > 0): ?>
                tags: true
                <?php endif; ?>
            });
            $("#cc").select2({
                ajax: {
                    url: "<?=base_url()?>cms/main/getContacts",
                    dataType: 'json',
                    method: 'post',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term, // search term
                        };
                    },
                    processResults: function (data, params) {
                        return {
                            results: $.map(data.items, function (item) {
                                var id = item.id;
                                if (item.dpto) {
                                    id = item.dpto
                                }
                                ;
                                return {
                                    text: item.nombre,

                                    id: id
                                }
                            })

                        };
                    },
                    cache: true
                },
                escapeMarkup: function (markup) {
                    return markup;
                }, // let our custom formatter work
                minimumInputLength: 1,
                width: '100%',
                language: "es",
                <?php if(isset($modulos_usuario) > 0): ?>
                tags: true
                <?php endif; ?>
            });
            $("#bcc").select2({
                ajax: {
                    url: "<?=base_url()?>cms/main/getContacts",
                    dataType: 'json',
                    method: 'post',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term, // search term
                        };
                    },
                    processResults: function (data, params) {
                        return {
                            results: $.map(data.items, function (item) {
                                var id = item.id;
                                if (item.dpto) {
                                    id = item.dpto
                                }
                                ;
                                return {
                                    text: item.nombre,
                                    id: id
                                }
                            })

                        };
                    },
                    cache: true
                },
                escapeMarkup: function (markup) {
                    return markup;
                }, // let our custom formatter work
                minimumInputLength: 1,
                width: '100%',
                language: "es",
                <?php if(isset($modulos_usuario) > 0): ?>
                tags: true
                <?php endif; ?>
            });
        });

        $("#slider-eventos").owlCarousel({
            loop:true,
            items:1,
            animateOut: 'fadeOut',
            autoplay:true,
            autoplayHoverPause:true
        });

        $("#slider-cumpleanhos").owlCarousel({
            loop:true,
            items:1,
            animateOut: 'fadeOut',
            autoplay:true,
            autoplayHoverPause:true
        });

        $("#slideportada").owlCarousel({
            navigation: true,
            slideSpeed: 300,
            paginationSpeed: 400,
            singleItem: true,
            autoPlay: true,
            animateOut: 'fadeOut',
            responsive: true
        });

        $('.foto').click(function(){
            swal({
                title: "Sweet!",
                text: "Here's a custom image.",
                imageUrl: "assets/sweet-alert/thumbs-up.jpg"
            });
        });

        $("#slider-aniversarios").owlCarousel({
            loop:true,
            items:1,
            animateOut: 'fadeOut',
            autoplay:true,
            autoplayHoverPause:true
        });

        $("#slider-institucional").owlCarousel({
            loop:true,
            items:1,
            animateOut: 'fadeOut',
            autoplay:true
        });

        $('#calendar').fullCalendar({

            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'listWeek'
            },
            defaultView: 'listWeek',
            defaultDate: '<?=date('Y-m-d')?>',
            locale: 'es',
            editable: false,
            navLinks: true, // can click day/week names to navigate views
            eventLimit: true, // allow "more" link when too many events
            events: {
                url: '<?=base_url()?>cms/eventos/getEventos',
                error: function () {
                    $('#script-warning').show();
                }

            },eventClick:function(calEvent,jsEvent,view){
                swal({
                    title: calEvent.title,
                    
                    imageUrl: '<?=base_url()?>assets/media/usuarios/'+calEvent.id
                });
            },
            loading: function (bool) {
                $('#loading').toggle(bool);
            },
            height:530
        });

        askForWebNotificationPermissions();

    });
</script>
