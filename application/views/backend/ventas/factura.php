<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <link rel="shortcut icon" href="<?= backend_assets() ?>img/favicon_1.ico">

    <title>Vista previa - Impresión</title>

    <!-- Bootstrap core CSS -->
    <link href="<?= backend_assets() ?>css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= backend_assets() ?>css/bootstrap-reset.css" rel="stylesheet">
    <link href="<?= backend_assets() ?>css/print.css" rel="stylesheet">
</head>
</header>
<body>
<div class="container">
    <div class="row">
    <?php foreach($ventas as $p): ?>
        <!-- item -->
        <div class="col-md-8 col-sm-8 col-xs-8 center-block no-float">
            <div class="row">
                <div class="col-md-4 col-sm-4 col-xs-4">
                    <img class="img-responsive center-block" src="<?= assets() . 'cms/images/cms/logorotulo.png' ?>"/>
                </div>
                <div class="col-md-2 col-sm-2 col-xs-2"></div>
                <div class="col-md-6 col-sm-6 col-sm-6">

                    <address class="text-right" style="font-size: 10pt;">
                        <strong class="">Rca. Dominicana N° 133 c/ Mcal. Lopez</strong><br class="">
                        Tel/Fax: 223 103<br class="">
                        Email: nutrilab14@hotmail.com<br class="">
                        Asunción · Paraguay<br class="">
                    </address>

                </div>
            </div> <!-- row -->
            <div class="row" style="
    font-size: 11px;">
                <div class="col-md-12">
                    <div class="panel-heading">
                        <div class="row" style="background-color:#FF7B6E;">
                            <ul class="list-group">
                                <?php $serie = $p->cab->serie_comprobante; ?>
                                <?php $nro_comprobante = formatoNroComprobante($p->cab->nro_comprobante); ?>
                                <li class="list-group-item nutrilab-color nutrilab-border" style="background-color:#FF7B6E !important; color: white !important;">COMPROBANTE DE VENTA </li>
                                <li class="list-group-item list-group-item-light nutrilab-border">Cliente: <?=getNombreusuario($clientes,$p->cab->cid)?></li>
                                <li class="list-group-item list-group-item-light nutrilab-border">Nro comprobante: <?=$serie.'-'.$nro_comprobante?></li>
                                <li class="list-group-item list-group-item-light nutrilab-border">Fecha: <?=formatoFecha($p->cab->fecha,true)?></li>
                                <!--<li class="list-group-item list-group-item-light nutrilab-border">Formulacion indicada por: <?/*=$p->cab->indicado_por*/?></li>-->
                            </ul>
                        </div> <!-- row -->
                        <br>

                    </div> <!-- panel heading -->

                    <table class="table table-bordered table-danger nutrilab-border">
                        <thead class="nutrilab-color  nutrilab-border" style="background-color:#FF7B6E; color: white;">
                            <tr class="nutrilab-border nutrilab-color" style="background-color:#FF7B6E; color: white;">
                                <th scope="col" style="background-color:#FF7B6E; color: white; width: 50%">producto</th>
                                <th scope="col" style="background-color:#FF7B6E; color: white; width: 15%">Precio</th>
                                <th scope="col" style="background-color:#FF7B6E; color: white; width: 15%">Cantidad</th>
                                <th scope="col" style="background-color:#FF7B6E; color: white; width: 20%">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $rows = 0; ?>
                        <?php foreach($p->det as $item){ $medida = explode('|',$item->mid);?>
                            <tr>
                                <td scope="row"><?=$item->descripcion ?></td>
                                <td scope="row" style="text-align: right;"><?=formatoMoneda($item->precio).' x '.getUnidadMedida($unidadesMedida,$medida[0],true); ?></td>
                                <td scope="row" style="text-align: right;"><?=formatoMoneda($item->cantidad).' '.getUnidadMedida($unidadesMedida,$medida[0]); ?></td>
                                <td scope="row" style="text-align: right;"><?=formatoMoneda($item->subtotal); ?></td>
                            </tr>
                            <?php $rows++; ?>
                        <? } ?>
                        <? for($i=$rows; $i < (10-count($p->det)); $i++): ?>
                            <tr class="nutrilab-border nutrilab-color">
                                <td scope="row"></td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                        <? endfor; ?>
                        </tbody>
                    </table>
                    <div class="row m-0">
                        <div class="col-sm-12 pd-0">
                            <ul class="list-group nutrilab-border mlr-0 marg" style="border: 1px solid #FF7B6E !important;">
                                <?php $handler = new NumeroALetras(); $letras = $handler->convertir($p->cab->total,'guaranies',''); ?>
                                <li class="list-group-item "><b>Letras:</b> <?=$letras?></li>
                            </ul>
                        </div>
                    </div>
                    <div class="row m-0">
                        <div class="col-sm-4">
                            <ul class="list-group nutrilab-border mlr-0 marg" style="border: 1px solid #FF7B6E !important;">
                                <li class="list-group-item ">
                                    <span style="display:inline-block; width: 40%"><b>IVA 5:</b></span>
                                    <span style="display:inline-block; width: 58%; text-align: right;"><?=formatoMoneda($p->cab->iva_5)?></span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-sm-4">
                            <ul class="list-group nutrilab-border mlr-0 marg" style="border: 1px solid #FF7B6E !important;">
                                <li class="list-group-item ">
                                    <span style="display:inline-block; width: 40%"><b>IVA 10:</b></span>
                                    <span style="display:inline-block; width: 58%; text-align: right;"><?=formatoMoneda($p->cab->iva_10)?></span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-sm-4">
                            <ul class="list-group nutrilab-border mlr-0 marg" style="border: 1px solid #FF7B6E !important;">
                                <li class="list-group-item">
                                    <span style="display:inline-block; width: 40%"><b>Total:</b></span>
                                    <span style="display:inline-block; width: 58%; text-align: right;"><?=formatoMoneda($p->cab->total)?></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div> <!-- col -->
            </div> <!-- row -->
            <div class="row text-center orange-c" style="color:#FF7B6E;">
                <p class="orange-c" style="color:#FF7B6E !important"></p>
            </div>
        </div>
        <!-- /item -->
    <?php endforeach; ?>
    </div>
</div>    <!-- container -->
</body>
<footer>
</footer>
<!-- Page Content Ends -->
<!-- ================== -->
</html>
