<script src="<?=base_url("assets/js/validate/dist/jquery.validate.min.js")?>"></script>
<script src="<?=base_url("assets/js/validate/dist/additional-methods.min.js")?>"></script>
<script src="<?=base_url("assets/js/validate/lib/jquery.form.js")?>"></script>
<script src="<?=base_url("assets/js/validate/dist/localization/messages_es.js")?>"></script>
<script>

    $(function(){

        // ---> CONTACTO
        $( "#frmContacto" ).validate({
            rules: {
                nombre			: "required",
                telefono		: "required",
                email			: {required:true,email:true},
                texto			: "required"
            },
            submitHandler: function(form){
                $('#resultContacto').css('display','block');
                $('#resultContacto').html('<div class="alert alert-warning">Enviando datos...</div>');
                $(form).submit();
            }
        });

        <?php if($this->session->flashdata('tipo')){ ?>
        swal({
            title: "Atención!",
            html: '<?=trim($this->session->flashdata('msg'))?>',
            timer: 3000,
            type: '<?=($this->session->flashdata('tipo') == 1) ? "warning" : "success"?>',
            showConfirmButton: false
        }).catch(swal.noop);
        <?php } ?>

        $('a[href^="#"]').on('click', function(event) {
            var target = $(this.getAttribute('href'));
            console.log($('header').height());
            if( target.length ) {
                event.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - $('header').height()
                }, 1000);
            }
        });

    });

    $.fn.clearForm = function() {
        return this.each(function() {
            var type = this.type, tag = this.tagName.toLowerCase();
            if (tag == 'form')
                return $(':input',this).clearForm();
            if (type == 'text' || type == 'password' || type == 'email' || tag == 'textarea')
                this.value = '';
            else if (type == 'checkbox' || type == 'radio')
                this.checked = false;
            else if (tag == 'select')
                this.selectedIndex = -1;
        });
    };

    $('.flexslider').flexslider({
        animation: "slide"
    });

</script>