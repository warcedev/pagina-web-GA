<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <link rel="shortcut icon" href="img/favicon_1.ico">

    <title><?= NOMBRE_CLIENTE ?> - DEBUG</title>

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

<div class="">
    <div class="row">
        <?php foreach($usuarios as $u): ?>
            <?php $src = realpath(APPPATH . '../assets/media/usuarios/'.$u['gal'][0]->src); ?>
            <?php if(!read_file($src)): ?>
            <div class="col-xs-6 col-sm-4">
                <div class="panel">
                    <div class="panel-body">
                        <div class="media-main">
                            <div class="info center">
                                <a class="center" href="javascript:;">

                                    <img class="thumb-lg img-circle bx-s" src="<?=$media.'usuarios/'.$u['gal'][0]->src?>" alt="">
                                </a>
                                <h4><?=$u['data']->nombre." ".$u['data']->apellido?></h4>
                                <p class=""><?=$u['data']->login?></p>
                            </div>
                        </div>

                    </div> <!-- panel-body -->
                </div> <!-- panel -->
            </div>
            <?php endif; ?>
        <?php endforeach; ?>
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

<!--common script for all pages-->
<script src="<?= backend_assets() ?>js/jquery.app.js"></script>

</body>
</html>
