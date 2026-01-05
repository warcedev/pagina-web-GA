<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <link rel="shortcut icon" href="img/favicon_1.ico">

    <title><?= NOMBRE_CLIENTE ?> - ACCESO</title>

    <!-- Bootstrap core CSS -->
    <link href="<?= backend_assets() ?>css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= backend_assets() ?>css/bootstrap-reset.css" rel="stylesheet">

    <!--Animation css-->
    <link href="<?= backend_assets() ?>css/animate.css" rel="stylesheet">

    <!--Icon-fonts css-->
    <link href="<?= backend_assets() ?>assets/font-awesome/css/font-awesome.css" rel="stylesheet"/>
    <link href="<?= backend_assets() ?>assets/ionicon/css/ionicons.min.css" rel="stylesheet"/>
    <link href="<?= backend_assets() ?>assets/material-design-iconic-font/css/material-design-iconic-font.min.css" rel="stylesheet"/>

    <!-- Sweet Alert -->
    <link href="<?= backend_assets() ?>assets/sweet-alert-2/sweetalert2.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="<?= backend_assets() ?>css/style.css" rel="stylesheet">
    <link href="<?= backend_assets() ?>css/helper.css" rel="stylesheet">


    <!-- HTML5 shim and Respond.js IE8 support of HTML5 tooltipss and media queries -->
    <!--[if lt IE 9]>
    <script src="<?=backend_assets()?>js/html5shiv.js"></script>
    <script src="<?=backend_assets()?>js/respond.min.js"></script>
    <![endif]-->

</head>


<body>

<div class="wrapper-page">
    <div class="panel panel-color panel-inverse">
        <div class="panel-heading" id="login_panel">
            <h1 class="text-center m-t-10"> Ingreso al sistema </h1>
        </div>

        <div class="panel-body">
            <form class="form-horizontal m-t-10 p-20 p-b-0" action="<?= base_url() ?>cms/login" method="post">

                <div class="form-group ">
                    <div class="col-xs-12">
                        <input class="form-control" type="text" name="username" placeholder="Username">
                    </div>
                </div>
                <div class="form-group ">

                    <div class="col-xs-12">
                        <input class="form-control" type="password" name="password" placeholder="Password">
                    </div>
                </div>

                <!--<div class="form-group ">
                    <div class="col-xs-12">
                        <label class="cr-styled">
                            <input type="checkbox" checked>
                            <i class="fa"></i>
                            Recordarme
                        </label>
                    </div>
                </div>-->

                <div class="form-group text-right">
                    <div class="col-xs-12">
                        <button class="btn btn-success w-md" type="submit">Ingresar</button>
                    </div>
                </div>
                <div class="form-group m-t-30">
                    <div class="col-sm-7">
                        <!--<a href="javascript:;"><i class="fa fa-lock m-r-5"></i> Recuperar acceso?</a>-->
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>

<script type="text/javascript">
    var base_url = '<?=base_url()?>';
    var uid = '<?=md5($this->session->userdata('uid'))?>';
</script>

<!-- js placed at the end of the document so the pages load faster -->
<script src="<?= backend_assets() ?>js/jquery.js"></script>
<script src="<?= backend_assets() ?>js/bootstrap.min.js"></script>
<script src="<?= backend_assets() ?>js/pace.min.js"></script>
<script src="<?= backend_assets() ?>js/wow.min.js"></script>
<script src="<?= backend_assets() ?>js/jquery.nicescroll.js" type="text/javascript"></script>
<script src="<?= backend_assets() ?>assets/sweet-alert-2/sweetalert2.min.js"></script>
<script src="<?= backend_assets() ?>assets/web-notifications/WebNotifications.js"></script>
<script src="<?= backend_assets() ?>assets/numeral/numeral.min.js"></script>
<script src="<?= backend_assets() ?>assets/numeral/languages/es-es.min.js"></script>

<!--common script for all pages-->
<script src="<?= backend_assets() ?>js/jquery.app.js"></script>
<script language="javascript">
    $(function(){
        <?php if($this->session->flashdata('tipo')){ ?>
        swal({
            title: "Atención!",
            html: '<?=trim($this->session->flashdata('msg'))?>',
            timer: 2000,
            type: '<?=($this->session->flashdata('tipo') == 1) ? "warning" : "success"?>',
            showConfirmButton: false
        }).catch(swal.noop);
        <?php } ?>
    });
</script>

</body>
</html>
