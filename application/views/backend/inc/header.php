<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <link rel="shortcut icon" href="<?=backend_assets()?>img/favicon_1.ico">

    <title><?=$header?></title>

    <!-- DataTables -->
    <link href="<?=backend_assets()?>assets/datatables/jquery.dataTables.min.css" rel="stylesheet" type="text/css" />
    <link href="<?=backend_assets()?>assets/datatables/buttons.bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="<?=backend_assets()?>assets/datatables/fixedHeader.bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="<?=backend_assets()?>assets/datatables/responsive.bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="<?=backend_assets()?>assets/datatables/scroller.bootstrap.min.css" rel="stylesheet" type="text/css" />

    <!-- Bootstrap core CSS -->
    <link href="<?=backend_assets()?>css/bootstrap.min.css" rel="stylesheet">
    <link href="<?=backend_assets()?>css/bootstrap-reset.css" rel="stylesheet">

    <!--Animation css-->
    <link href="<?=backend_assets()?>css/animate.css" rel="stylesheet">

    <!--Icon-fonts css-->
    <link href="<?=backend_assets()?>assets/font-awesome/css/all.css" rel="stylesheet" />
    <link href="<?=backend_assets()?>assets/ionicon/css/ionicons.min.css" rel="stylesheet" />
    <link href="<?=backend_assets()?>assets/material-design-iconic-font/css/material-design-iconic-font.min.css" rel="stylesheet" />

    <!-- DataTables -->
    <link href="<?=backend_assets()?>assets/datatables/jquery.dataTables.min.css" rel="stylesheet" type="text/css" />

    <!-- Datepicker & Timepicker-->
    <link href="<?=backend_assets()?>assets/timepicker/bootstrap-timepicker.min.css" rel="stylesheet" />
    <link href="<?=backend_assets()?>assets/timepicker/bootstrap-datepicker.min.css" rel="stylesheet" />

    <!-- Easy Autocomplete -->
    <link href="<?=backend_assets()?>easy-autocomplete/easy-autocomplete.min.css" rel="stylesheet"  type="text/css">

    <!-- Summernote styles-->
    <link href="<?=backend_assets()?>assets/summernote/summernote.css" rel="stylesheet" />

    <!-- Tags inputs -->
    <link href="<?=backend_assets()?>assets/tagsinput/jquery.tagsinput.css" rel="stylesheet">

    <!-- Sweet Alert -->
    <link href="<?=backend_assets()?>assets/sweet-alert-2/sweetalert2.min.css" rel="stylesheet">

    <!-- Bootstrap File Input -->
    <link href="<?=backend_assets()?>assets/bootstrap-file-input/css/fileinput.min.css" rel="stylesheet">

    <!-- Select2 -->
    <link href="<?=backend_assets()?>assets/select2/css/select2.min.css" rel="stylesheet">

    <!--calendar css-->
    <link href="<?=backend_assets()?>assets/fullcalendar/fullcalendar.css" rel="stylesheet" />
    <link href="<?=backend_assets()?>css/bootstrap-reset.css" rel="stylesheet">

    <!-- Plugins css -->
    <link href="<?=backend_assets()?>assets/owl-carousel/assets/owl.carousel.css" rel="stylesheet" />

    <!-- Fancybox 3 css -->
    <link href="<?=backend_assets()?>assets/fancybox-3/dist/jquery.fancybox.min.css" rel="stylesheet" />

    <!-- X-editable css -->
    <link href="<?=backend_assets()?>assets/bootstrap3-editable/bootstrap-editable.css" rel="stylesheet">

    <!-- Plugin Css -->
    <link href="<?=backend_assets()?>assets/codemirror/codemirror.css" rel="stylesheet" />
    <link href="<?=backend_assets()?>assets/codemirror/ambiance.css" rel="stylesheet" />
    
    <!-- Toggles Css -->
    <link href="<?=backend_assets()?>assets/toggles/css/toggles.css" rel="stylesheet" />
    <link href="<?=backend_assets()?>assets/toggles/css/themes/toggles-all.css" rel="stylesheet" />

    <!-- Bootstrap Toggle -->
    <link href="<?=backend_assets()?>assets/bootstrap-toggle/css/bootstrap-toggle.min.css" rel="stylesheet" />

    <!-- Dragula Css -->
    <link href="<?=backend_assets()?>assets/dragula/dragula.min.css" rel="stylesheet" />

    <!-- Magnific Popup -->
    <link href="<?=backend_assets()?>assets/magnific-popup/magnific-popup.css" rel="stylesheet" />

    <!-- Custom styles for this template -->
    <link href="<?=backend_assets()?>css/style.css" rel="stylesheet">
    <link href="<?=backend_assets()?>css/helper.css" rel="stylesheet">

    <!-- HTML5 shim and Respond.js IE8 support of HTML5 tooltipss and media queries -->
    <!--[if lt IE 9]>
    <script src="js/html5shiv.js"></script>
    <script src="js/respond.min.js"></script>
    <![endif]-->

</head>


<body>

<!-- Aside Start-->
<aside class="left-panel collapsed">

    <!-- brand -->
    <div class="logo">
        <a href="<?=base_url()?>" class="logo-expanded">
            <span class="nav-label"><img class="img-responsive center-block" src="<?=assets().'cms/images/cms/logo_admin.png'?>" /></span>
        </a>
    </div>
    <!-- / brand -->

    <?=$sidebar?>

</aside>
<!-- Aside Ends-->


<!--Main Content Start -->
<section class="content">

    <!-- Header -->
    <header class="top-head container-fluid">
        <button type="button" class="navbar-toggle pull-left">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>

        <!-- Search -->
        <form role="search" class="navbar-left app-search pull-left hidden-xs" action="<?=base_url()?>buscar">
            <input type="text" placeholder="Buscar..." class="form-control">
            <a href=""><i class="fa fa-search"></i></a>
        </form>

        <!-- Left navbar -->
        <nav class=" navbar-default" role="navigation">
            <ul class="nav navbar-nav hidden-xs">
            </ul>

            <!-- Right navbar -->
            <ul class="nav navbar-nav navbar-right top-menu top-right-menu">
                <!-- user login dropdown start-->
                <li class="dropdown text-center">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <span class="username"><?=$this->session->userdata('nombre')?> </span> <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu pro-menu fadeInUp animated" tabindex="5003" style="overflow: hidden; outline: none;">
                        <li><a href="<?=base_url()?>admin/logout"><i class="fa fa-sign-out"></i> Salir </a></li>
                    </ul>
                </li>
                <!-- user login dropdown end -->
            </ul>
            <!-- End right navbar -->
        </nav>

    </header>
    <!-- Header Ends -->
