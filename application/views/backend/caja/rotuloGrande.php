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
    <?php foreach($pedidos as $p): ?>
        <!-- item -->
        <div class="col-md-6 col-sm-6 col-xs-6">
            <div class="row">
                <div class="col-md-2 col-sm-6 col-xs-6">
                    <img class="img-responsive center-block" src="<?= assets() . 'cms/images/cms/logorotulo.png' ?>"/>
                </div>
                <div class="col-md-6 col-sm-2 col-xs-2"></div>
                <div class="col-md-4 col-sm-4 col-sm-4">

                    <address class="text-right">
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
                                <li class="list-group-item nutrilab-color nutrilab-border" style="background-color:#FF7B6E !important; color: white !important;">NUTRICIÓN PARENTERAL </li>
                                <li class="list-group-item list-group-item-light nutrilab-border">Paciente: <?=getNombreUsuario($pacientes,$p->cab->pid)?></li>
                                <li class="list-group-item list-group-item-light nutrilab-border">Institucion: <?=getNombreUsuario($instituciones,$p->cab->iid)?></li>
                                <li class="list-group-item list-group-item-light nutrilab-border">Sala: <?=$p->cab->sala?></li>
                                <li class="list-group-item list-group-item-light nutrilab-border">Formulacion indicada por: <?=$p->cab->indicado_por?></li>
                            </ul>
                        </div> <!-- row -->
                        <br>

                    </div> <!-- panel heading -->

                    <table class="table table-bordered table-danger nutrilab-border">
                        <thead class="nutrilab-color  nutrilab-border" style="background-color:#FF7B6E; color: white;">
                        <tr class="nutrilab-border nutrilab-color" style="background-color:#FF7B6E; color: white;">
                            <th scope="col" style="background-color:#FF7B6E; color: white;">Composicion</th>
                            <th scope="col" style="background-color:#FF7B6E; color: white;">%</th>
                            <th scope="col" style="background-color:#FF7B6E; color: white;">Vol</th>
                            <th scope="col" style="background-color:#FF7B6E; color: white;">Composicion</th>
                            <th scope="col" style="background-color:#FF7B6E; color: white;">%</th>
                            <th scope="col" style="background-color:#FF7B6E; color: white;">Vol.</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $col=0;
                        $rows = 0;
                        $row = '<tr class="nutrilab-border nutrilab-color">%s</tr>';
                        $items = '';
                        foreach($p->det as $item){
                            $cm = $item->cantidad_medida;
                            if($rows < 10):
                                $items[$col][] = '<td colspan="2">'.var_dump($cm > 0).$item->descripcion.'</td><td>'.($cm > 0)?formatoDecimal($cm,2):'-.--'.'</td>';
                            else:
                                $col++;
                                $rows=0;
                                $items[$col][] = '<td colspan="2">'.var_dump($cm > 0).$item->descripcion.'</td><td>'.($cm > 0)?formatoDecimal($cm,2):'-.--'.'</td>';
                            endif;
                            $rows++;
                        }
                        $col=0;
                        $emptyTD = '<td colspan="2">&nbsp;</td><td>&nbsp;</td>';
                        for($i=0;$i<count($items[$col]);$i++):
                            $col2 = (isset($items[$col+1][$i]))?$items[$col+1][$i]:$emptyTD;
                            echo sprintf('<tr>%s%s</tr>',$items[$col][$i],$col2);
                        endfor;
                        ?>
                        <tr>
                            <td scope="row" colspan="3">VCT</td>
                            <td colspan="3">Kcal NP</td>

                        </tr>
                        <tr>
                            <td scope="row" colspan="3">N</td>
                            <td colspan="3">Kcal NP/gr. N</td>

                        </tr>
                        </tbody>
                    </table>
                    <div class="row">
                        <div class="col-md-6 col-sm-6 col-xs-6">
                            <ul class="list-group nutrilab-border marg" style="border: 1px solid #FF7B6E !important;">
                                <li class="list-group-item ">Volumen Total: <?=$p->cab->volumen_total?> ml</li>
                            </ul>
                            <ul class="list-group nutrilab-border marg" style="border: 1px solid #FF7B6E !important;">
                                <li class="list-group-item ">Fecha de Elaboración: </li>
                                <li class="list-group-item ">Venc: </li>
                                <li class="list-group-item ">Lote: <?=$p->cab->lote?></li>
                            </ul>
                        </div>
                        <div class="col-md-6 col-sm-6 col-xs-6">
                            <ul class="list-group nutrilab-border marg" style="border: 1px solid #FF7B6E !important;">
                                <li class="list-group-item ">Goteo: <?=$p->cab->goteo?>  mL/h</li>
                            </ul>
                            <ul class="list-group nutrilab-border marg" style="border: 1px solid #FF7B6E !important;">
                                <li class="list-group-item"><img class="img-responsive center-block" src="<?= assets() . 'cms/images/cms/logorotulo.png' ?>"/></li>
                            </ul>
                        </div>
                    </div>
                </div> <!-- col -->
            </div> <!-- row -->
            <div class="row text-center orange-c" style="color:#FF7B6E;">
                <p class="orange-c" style="color:#FF7B6E !important"><b> Conservar entre 2° - 8° C°</b></p>
            </div>
            <div class="row text-center nutrilab-color " style="margin: 0px -5px !important;background-color:#FF7B6E; color: white;">
                <p class="nutrilab-color" style="padding: 8px;margin: 0px; color:white">PARA USO E. V. EXCLUSIVAMENTE</p>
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
